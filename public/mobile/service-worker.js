/**
 * Service Worker for LJ Lawn Service Mobile App
 * Provides offline functionality and caching
 */

const CACHE_NAME = 'lj-lawn-mobile-v4';
const OFFLINE_URL = '/mobile/offline.html';

// Files to cache on install
const STATIC_CACHE = [
  '/mobile/',
  '/mobile/index.html',
  '/mobile/offline.html',
  '/mobile/css/styles.css',
  '/mobile/css/icons.css',
  '/mobile/images/icon-192.png',
  '/mobile/images/icon-512.png',
  '/redesign/portal.css?v=arch',
  '/redesign/crest.svg',
  '/redesign/1.ttf',
  '/redesign/2.ttf',
  '/redesign/5.ttf',
  '/redesign/campaign.webp',
  '/mobile/js/app.js',
  '/mobile/js/api.js',
  '/mobile/js/auth.js',
  '/mobile/js/utils.js',
  '/mobile/manifest.json'
];

// Install event - cache static assets
self.addEventListener('install', (event) => {
  console.log('[ServiceWorker] Install');

  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('[ServiceWorker] Caching static assets');
        return cache.addAll(STATIC_CACHE);
      })
      .then(() => self.skipWaiting())
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  console.log('[ServiceWorker] Activate');

  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName.startsWith('lj-lawn-mobile-') && cacheName !== CACHE_NAME) {
            console.log('[ServiceWorker] Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
    .then(() => self.clients.claim())
  );
});

// Fetch event - serve from cache, fallback to network
self.addEventListener('fetch', (event) => {
  const { request } = event;

  // Skip non-GET requests
  if (request.method !== 'GET') {
    return;
  }

  // Skip API requests from caching
  if (request.url.includes('/api/')) {
    return;
  }

  event.respondWith(
    caches.match(request)
      .then((response) => {
        // Return cached version if available
        if (response) {
          console.log('[ServiceWorker] Serving from cache:', request.url);
          return response;
        }

        // Otherwise fetch from network
        return fetch(request)
          .then((response) => {
            // Don't cache non-successful responses
            if (!response || response.status !== 200 || response.type !== 'basic') {
              return response;
            }

            // Clone the response
            const responseToCache = response.clone();

            // Cache the fetched resource
            caches.open(CACHE_NAME)
              .then((cache) => {
                cache.put(request, responseToCache);
              });

            return response;
          })
          .catch(() => {
            // If both cache and network fail, show offline page
            if (request.destination === 'document') {
              return caches.match(OFFLINE_URL);
            }
          });
      })
  );
});

// Background sync for offline photo uploads
self.addEventListener('sync', (event) => {
  console.log('[ServiceWorker] Background sync:', event.tag);

  if (event.tag === 'sync-photos') {
    event.waitUntil(syncPhotos());
  }
});

// Sync photos that were taken offline
async function syncPhotos() {
  console.log('[ServiceWorker] Syncing offline photos...');

  try {
    // Open IndexedDB to get pending uploads
    const db = await openDB();
    const photos = await getPendingPhotos(db);

    for (const photo of photos) {
      try {
        // Upload photo to server
        await uploadPhoto(photo);

        // Remove from pending queue
        await removePendingPhoto(db, photo.id);

        console.log('[ServiceWorker] Photo synced:', photo.id);
      } catch (error) {
        console.error('[ServiceWorker] Photo sync failed:', photo.id, error);
      }
    }
  } catch (error) {
    console.error('[ServiceWorker] Sync failed:', error);
    throw error;
  }
}

// Helper functions for IndexedDB (simplified)
function openDB() {
  return new Promise((resolve, reject) => {
    const request = indexedDB.open('LJLawnMobile', 1);
    request.onsuccess = () => resolve(request.result);
    request.onerror = () => reject(request.error);
  });
}

function getPendingPhotos(db) {
  return new Promise((resolve, reject) => {
    const transaction = db.transaction(['pendingPhotos'], 'readonly');
    const store = transaction.objectStore('pendingPhotos');
    const request = store.getAll();
    request.onsuccess = () => resolve(request.result || []);
    request.onerror = () => reject(request.error);
  });
}

function removePendingPhoto(db, photoId) {
  return new Promise((resolve, reject) => {
    const transaction = db.transaction(['pendingPhotos'], 'readwrite');
    const store = transaction.objectStore('pendingPhotos');
    const request = store.delete(photoId);
    request.onsuccess = () => resolve();
    request.onerror = () => reject(request.error);
  });
}

async function uploadPhoto(photo) {
  const formData = new FormData();
  formData.append('photo', photo.blob);
  formData.append('caption', photo.caption);
  formData.append('photo_type', photo.type);
  formData.append('latitude', photo.latitude);
  formData.append('longitude', photo.longitude);

  const response = await fetch(`/api/mobile/jobs/${photo.jobId}/photos`, {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${photo.token}`
    },
    body: formData
  });

  if (!response.ok) {
    throw new Error('Upload failed');
  }

  return response.json();
}
