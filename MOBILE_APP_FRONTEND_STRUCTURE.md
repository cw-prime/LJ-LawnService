# Mobile App - PWA Frontend Structure

## Overview

This document outlines the folder structure, components, and technology stack for the mobile PWA app.

**Technologies:**
- HTML5 (semantic markup)
- CSS3 (responsive, mobile-first)
- JavaScript ES6+ (vanilla JS, no framework overhead)
- Leaflet 1.9.4 (maps)
- IndexedDB (offline storage)
- Service Workers (offline capability)

---

## Folder Structure

```
/public/mobile/
├── index.html                  # PWA entry point
├── manifest.json               # App configuration (icon, name, etc.)
├── service-worker.js           # Offline support & caching
├── offline.html                # Offline fallback page
│
├── css/
│   ├── base.css               # Reset, typography, variables
│   ├── layout.css             # Grid, flexbox, responsive
│   ├── components.css         # Buttons, forms, cards
│   ├── screens.css            # Screen-specific styles
│   └── mobile.css             # Mobile-first optimizations
│
├── js/
│   ├── app.js                 # Main app initialization
│   ├── auth.js                # Login, logout, token management
│   ├── api.js                 # API communication, HTTP requests
│   ├── storage.js             # IndexedDB wrapper for offline data
│   ├── sync.js                # Offline queue & sync logic
│   │
│   ├── screens/               # Screen components (one per file)
│   │   ├── login.js           # Login screen
│   │   ├── dashboard.js       # Today's jobs dashboard
│   │   ├── navigation.js      # Job navigation map
│   │   ├── check-in.js        # Check-in screen
│   │   ├── in-progress.js     # During job (photos, notes)
│   │   ├── job-complete.js    # Job completion & invoice
│   │   ├── send-invoice.js    # SMS/Email delivery
│   │   ├── unpaid-invoices.js # Payment tracking
│   │   └── daily-summary.js   # End of day report
│   │
│   ├── features/              # Feature modules
│   │   ├── camera.js          # Photo capture
│   │   ├── gps.js             # Location tracking
│   │   ├── map.js             # Leaflet map integration
│   │   ├── payments.js        # Stripe integration
│   │   ├── notifications.js   # Browser notifications
│   │   └── geolocation.js     # GPS proximity detection
│   │
│   ├── utils/
│   │   ├── format.js          # Date, currency, string formatting
│   │   ├── validate.js        # Input validation
│   │   ├── events.js          # Custom event system
│   │   └── helpers.js         # General utility functions
│   │
│   └── vendor/                # Third-party libraries
│       └── leaflet/           # (or CDN reference)
│
├── html/                      # Screen templates (HTML fragments)
│   ├── login.html
│   ├── dashboard.html
│   ├── navigation.html
│   ├── check-in.html
│   ├── in-progress.html
│   ├── job-complete.html
│   ├── send-invoice.html
│   ├── unpaid-invoices.html
│   └── daily-summary.html
│
└── assets/
    ├── icons/
    │   ├── app-icon-192x192.png
    │   ├── app-icon-512x512.png
    │   ├── favicon.ico
    │   └── [other icons]
    │
    └── images/
        ├── spinner.svg
        ├── camera-icon.svg
        ├── location-icon.svg
        └── [other assets]
```

---

## Core Technologies & Libraries

### **HTML5 Features**
- Semantic tags (`<main>`, `<section>`, `<nav>`)
- Form inputs with validation
- File input for camera capture
- Data attributes for component state

### **CSS3**
- CSS Grid & Flexbox
- CSS Variables for theming
- Media queries (mobile-first)
- Animations & transitions
- Safe area insets (notch support)

### **JavaScript (No Framework)**
- ES6 Classes for components
- Async/await for async operations
- Fetch API for HTTP
- IndexedDB for offline storage
- Service Workers for offline support

### **Leaflet**
- Already in your codebase
- Used for job location maps
- GPS tracking visualization

### **Stripe.js**
- Payment link generation (server-side, not client SDK)
- Client-side validation

---

## Component Architecture

### **Screen Components** (each has 3 parts)

```javascript
// Example: /js/screens/dashboard.js

class DashboardScreen {
  constructor() {
    this.container = null;
    this.data = null;
    this.listeners = [];
  }

  async init() {
    // Load HTML template
    const html = await fetch('/mobile/html/dashboard.html');
    this.container = html.querySelector('[data-screen="dashboard"]');

    // Load data from API
    this.data = await api.get('/jobs/today');

    // Render
    this.render();

    // Attach event listeners
    this.attachListeners();
  }

  render() {
    // Update DOM with data
    // This is where the template gets populated
  }

  attachListeners() {
    // Click handlers, form submissions, etc.
    this.listeners = [
      { el: '.job-card', event: 'click', handler: this.onJobClick },
      { el: '[data-action="check-in"]', event: 'click', handler: this.onCheckIn }
    ];

    this.listeners.forEach(({ el, event, handler }) => {
      document.querySelectorAll(el).forEach(element => {
        element.addEventListener(event, handler.bind(this));
      });
    });
  }

  destroy() {
    // Clean up event listeners
    this.listeners.forEach(({ el, event, handler }) => {
      document.querySelectorAll(el).forEach(element => {
        element.removeEventListener(event, handler.bind(this));
      });
    });
  }

  async onCheckIn(event) {
    const appointmentId = event.target.dataset.appointmentId;
    // Handle check-in
  }
}

export default DashboardScreen;
```

### **API Module**

```javascript
// /js/api.js

class APIClient {
  constructor(baseURL = '/api/mobile') {
    this.baseURL = baseURL;
    this.token = localStorage.getItem('auth_token');
  }

  setToken(token) {
    this.token = token;
    localStorage.setItem('auth_token', token);
  }

  async request(method, endpoint, data = null) {
    const url = `${this.baseURL}${endpoint}`;
    const options = {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${this.token}`
      }
    };

    if (data) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(url, options);

      if (!response.ok) {
        if (response.status === 401) {
          // Token expired, redirect to login
          this.logout();
        }
        throw new Error(`API Error: ${response.status}`);
      }

      return await response.json();
    } catch (error) {
      console.error('API request failed:', error);
      throw error;
    }
  }

  get(endpoint) {
    return this.request('GET', endpoint);
  }

  post(endpoint, data) {
    return this.request('POST', endpoint, data);
  }

  put(endpoint, data) {
    return this.request('PUT', endpoint, data);
  }

  delete(endpoint) {
    return this.request('DELETE', endpoint);
  }

  logout() {
    localStorage.removeItem('auth_token');
    window.location.href = '/mobile/?screen=login';
  }
}

export const api = new APIClient();
```

### **Storage Module (IndexedDB)**

```javascript
// /js/storage.js

class OfflineStorage {
  constructor(dbName = 'lj-lawn-mobile', version = 1) {
    this.dbName = dbName;
    this.version = version;
    this.db = null;
  }

  async init() {
    return new Promise((resolve, reject) => {
      const request = indexedDB.open(this.dbName, this.version);

      request.onerror = () => reject(request.error);
      request.onsuccess = () => {
        this.db = request.result;
        resolve();
      };

      request.onupgradeneeded = (event) => {
        const db = event.target.result;

        // Create object stores for offline data
        if (!db.objectStoreNames.contains('jobs')) {
          db.createObjectStore('jobs', { keyPath: 'id' });
        }
        if (!db.objectStoreNames.contains('photos')) {
          db.createObjectStore('photos', { keyPath: 'id' });
        }
        if (!db.objectStoreNames.contains('queue')) {
          db.createObjectStore('queue', { keyPath: 'id', autoIncrement: true });
        }
      };
    });
  }

  async save(storeName, data) {
    const transaction = this.db.transaction([storeName], 'readwrite');
    const store = transaction.objectStore(storeName);
    return new Promise((resolve, reject) => {
      const request = store.put(data);
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  async get(storeName, key) {
    const transaction = this.db.transaction([storeName], 'readonly');
    const store = transaction.objectStore(storeName);
    return new Promise((resolve, reject) => {
      const request = store.get(key);
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  async getAll(storeName) {
    const transaction = this.db.transaction([storeName], 'readonly');
    const store = transaction.objectStore(storeName);
    return new Promise((resolve, reject) => {
      const request = store.getAll();
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }
}

export const storage = new OfflineStorage();
```

### **GPS Module**

```javascript
// /js/features/gps.js

class GPSTracker {
  constructor(options = {}) {
    this.proximityThreshold = options.proximityThreshold || 200; // meters
    this.watchId = null;
    this.lastLocation = null;
  }

  async getCurrentLocation() {
    return new Promise((resolve, reject) => {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.lastLocation = {
            latitude: position.coords.latitude,
            longitude: position.coords.longitude,
            accuracy: position.coords.accuracy,
            timestamp: new Date().toISOString()
          };
          resolve(this.lastLocation);
        },
        (error) => reject(error),
        { enableHighAccuracy: true, timeout: 5000 }
      );
    });
  }

  startContinuousTracking(callback) {
    this.watchId = navigator.geolocation.watchPosition(
      (position) => {
        this.lastLocation = {
          latitude: position.coords.latitude,
          longitude: position.coords.longitude,
          accuracy: position.coords.accuracy,
          timestamp: new Date().toISOString()
        };
        callback(this.lastLocation);
      },
      (error) => console.error('GPS error:', error),
      { enableHighAccuracy: true, maximumAge: 5000 }
    );
  }

  stopTracking() {
    if (this.watchId !== null) {
      navigator.geolocation.clearWatch(this.watchId);
      this.watchId = null;
    }
  }

  // Calculate distance between two coordinates (Haversine formula)
  calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371000; // Earth's radius in meters
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
      Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c; // Distance in meters
  }

  isNearby(targetLat, targetLon) {
    if (!this.lastLocation) return false;

    const distance = this.calculateDistance(
      this.lastLocation.latitude,
      this.lastLocation.longitude,
      targetLat,
      targetLon
    );

    return distance <= this.proximityThreshold;
  }
}

export const gpsTracker = new GPSTracker();
```

### **Camera Module**

```javascript
// /js/features/camera.js

class CameraManager {
  constructor() {
    this.stream = null;
  }

  async capturePhoto() {
    // On Android, use native file input
    return new Promise((resolve, reject) => {
      const input = document.createElement('input');
      input.type = 'file';
      input.accept = 'image/*';
      input.capture = 'environment'; // Use rear camera

      input.onchange = async (event) => {
        const file = event.target.files[0];

        // Get GPS location
        const location = gpsTracker.lastLocation || await gpsTracker.getCurrentLocation();

        resolve({
          file,
          latitude: location.latitude,
          longitude: location.longitude,
          timestamp: new Date().toISOString()
        });
      };

      input.onerror = () => reject(new Error('Camera access denied'));

      input.click();
    });
  }

  async uploadPhoto(appointmentId, photo, caption, photoType = 'documentation') {
    const formData = new FormData();
    formData.append('photo', photo.file);
    formData.append('caption', caption);
    formData.append('photo_type', photoType);
    formData.append('latitude', photo.latitude);
    formData.append('longitude', photo.longitude);
    formData.append('timestamp', photo.timestamp);

    const response = await fetch(
      `/api/mobile/jobs/${appointmentId}/upload-photo`,
      {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${api.token}`
        },
        body: formData
      }
    );

    if (!response.ok) {
      throw new Error('Photo upload failed');
    }

    return await response.json();
  }
}

export const cameraManager = new CameraManager();
```

---

## Service Worker (Offline Support)

```javascript
// /service-worker.js

const CACHE_NAME = 'lj-lawn-v1';
const ASSETS_TO_CACHE = [
  '/',
  '/mobile/index.html',
  '/mobile/offline.html',
  '/mobile/css/base.css',
  '/mobile/css/layout.css',
  '/mobile/css/components.css',
  '/mobile/js/app.js',
  '/mobile/js/api.js',
  '/mobile/assets/icons/app-icon-192x192.png'
];

// Install event - cache assets
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(ASSETS_TO_CACHE);
    })
  );
});

// Fetch event - serve from cache, fallback to network
self.addEventListener('fetch', (event) => {
  // Skip API calls - let them go to network
  if (event.request.url.includes('/api/')) {
    return;
  }

  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request).catch(() => {
        return caches.match('/mobile/offline.html');
      });
    })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});
```

---

## Manifest.json (PWA Configuration)

```json
{
  "name": "LJ Lawn Service Mobile",
  "short_name": "LJ Lawn",
  "description": "Mobile app for Lawrence Jackson Lawn Service field operations",
  "start_url": "/mobile/",
  "scope": "/mobile/",
  "display": "standalone",
  "orientation": "portrait-primary",
  "background_color": "#ffffff",
  "theme_color": "#2d5016",
  "icons": [
    {
      "src": "/mobile/assets/icons/app-icon-192x192.png",
      "sizes": "192x192",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "/mobile/assets/icons/app-icon-512x512.png",
      "sizes": "512x512",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "/mobile/assets/icons/app-icon-maskable.png",
      "sizes": "192x192",
      "type": "image/png",
      "purpose": "maskable"
    }
  ],
  "categories": ["business"],
  "screenshots": [
    {
      "src": "/mobile/assets/screenshots/screenshot1.png",
      "sizes": "540x720",
      "type": "image/png"
    }
  ]
}
```

---

## Main App Initialization

```javascript
// /js/app.js

class MobileApp {
  constructor() {
    this.currentScreen = null;
    this.screens = {};
  }

  async init() {
    // Initialize offline storage
    await storage.init();

    // Register service worker
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/mobile/service-worker.js')
        .catch(err => console.warn('SW registration failed:', err));
    }

    // Check authentication
    const token = localStorage.getItem('auth_token');
    if (!token) {
      this.showScreen('login');
      return;
    }

    api.setToken(token);

    // Show dashboard
    this.showScreen('dashboard');
  }

  async showScreen(screenName) {
    // Cleanup previous screen
    if (this.currentScreen) {
      this.currentScreen.destroy();
    }

    // Load new screen
    const ScreenClass = await import(`/mobile/js/screens/${screenName}.js`);
    this.currentScreen = new ScreenClass.default();
    await this.currentScreen.init();
  }

  // Listen for URL changes (back button, etc.)
  setupRouting() {
    window.addEventListener('popstate', (event) => {
      if (event.state && event.state.screen) {
        this.showScreen(event.state.screen);
      }
    });
  }
}

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  const app = new MobileApp();
  app.init();
  app.setupRouting();
});
```

---

## Key Features

### **Responsive Design**
- Mobile-first CSS
- Flexbox for layouts
- Touch-friendly buttons (44px minimum)
- Safe area support (notches)

### **Offline Capability**
- Service Worker caches assets
- IndexedDB stores offline data
- Sync queue for failed requests
- Auto-retry when online

### **Performance**
- Minimal dependencies
- No framework overhead
- Lazy loading screens
- Image optimization

### **Accessibility**
- Semantic HTML
- ARIA labels
- Keyboard navigation
- Color contrast compliance

### **Security**
- HTTPS enforced
- JWT token management
- CSRF protection
- Input validation

---

## Development Workflow

```bash
# Development server (PHP built-in)
cd /var/www/html/LJ-LawnService
php -S localhost:8000

# Access mobile app
http://localhost:8000/mobile/

# To test on Android device:
# 1. Connect to same WiFi
# 2. Visit: http://[your-computer-ip]:8000/mobile/
# 3. Tap menu → "Add to Home Screen"
```

---

## File Size Budget

Target for fast mobile loads:

| Type | Target |
|------|--------|
| HTML | < 50KB |
| CSS | < 100KB |
| JavaScript | < 200KB |
| Images | < 500KB |
| Total | < 1MB |

---

## Browser Support

✅ **Supported:**
- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Samsung Internet 14+

**Required Features:**
- Service Workers
- IndexedDB
- Fetch API
- Geolocation API
- File API
- MediaDevices (camera)

