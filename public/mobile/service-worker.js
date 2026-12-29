/**
 * Service Worker for LJ Lawn Service Mobile App
 * Provides offline functionality and caching
 */

const CACHE_NAME = 'lj-lawn-mobile-v7';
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
        // The host keeps HTML for a week and JS for a month. Refresh assets
        // during upgrades so a previous shell cannot populate the new cache.
        return cache.addAll(STATIC_CACHE.map(url => new Request(url, { cache: 'reload' })));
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

// Keep only release assets in this cache. API, photos and account responses
// pass through to the network without being saved for subsequent users.
self.addEventListener('fetch', event => {
  const { request } = event;
  const url = new URL(request.url);
  if (request.method !== 'GET' || url.origin !== self.location.origin) return;

  const path = url.pathname + url.search;
  const isShell = STATIC_CACHE.includes(path);
  if (!isShell && !(request.mode === 'navigate' && url.pathname.startsWith('/mobile/'))) return;

  event.respondWith((async () => {
    const cache = await caches.open(CACHE_NAME);
    // Apache varies responses by browser and encoding. Navigation sends
    // different headers than precaching. Only the allowlisted, static shell
    // may ignore those differences, never API or user-specific requests.
    const cached = isShell && await cache.match(request, { ignoreVary: true });
    if (cached) return cached;
    try {
      return await fetch(request);
    } catch (error) {
      if (request.mode === 'navigate') return cache.match(OFFLINE_URL);
      throw error;
    }
  })());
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
