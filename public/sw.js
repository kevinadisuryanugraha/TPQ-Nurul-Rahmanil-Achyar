const CACHE_NAME = 'lms-tpq-cache-v3';
const OFFLINE_URL = '/offline';

// Assets to precache
const PRECACHE_ASSETS = [
  '/',
  OFFLINE_URL,
  '/manifest.webmanifest',
  '/images/icon-192.png',
  '/images/icon-512.png',
  '/favicon.ico',
];

// Install Event - Precache fallback and core assets
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(PRECACHE_ASSETS);
    }).then(() => self.skipWaiting())
  );
});

// Activate Event - Clean old caches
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
    }).then(() => self.clients.claim())
  );
});

// Fetch Event - Routing strategies
self.addEventListener('fetch', (event) => {
  // Only handle GET requests and exclude Laravel dev tools / hot reload
  if (event.request.method !== 'GET' || event.request.url.includes('/@vite/') || event.request.url.includes('/hot')) {
    return;
  }

  // Exclude unsupported schemes (like chrome-extension)
  if (!event.request.url.startsWith('http://') && !event.request.url.startsWith('https://')) {
    return;
  }

  const url = new URL(event.request.url);

  // 1. NAVIGATION REQUESTS (HTML page loads)
  if (event.request.mode === 'navigate') {
    // Network-First for dynamic portals
    if (
      url.pathname.includes('/murid/dashboard') ||
      url.pathname.includes('/murid/nilai') ||
      url.pathname.includes('/murid/absensi') ||
      url.pathname.includes('/murid/pengumuman')
    ) {
      event.respondWith(
        fetch(event.request)
          .then((response) => {
            if (response && response.ok) {
              const copy = response.clone();
              caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
            }
            return response;
          })
          .catch(() => {
            return caches.match(event.request).then((cachedResponse) => {
              return cachedResponse || caches.match(OFFLINE_URL);
            });
          })
      );
      return;
    }

    // Stale-While-Revalidate for libraries (Quran, Doa, Hadist, Cerita, Panduan)
    if (
      url.pathname.includes('/murid/quran') ||
      url.pathname.includes('/murid/doa') ||
      url.pathname.includes('/murid/hadist') ||
      url.pathname.includes('/murid/cerita') ||
      url.pathname.includes('/murid/panduan')
    ) {
      event.respondWith(
        caches.match(event.request).then((cachedResponse) => {
          const fetchPromise = fetch(event.request)
            .then((networkResponse) => {
              if (networkResponse && networkResponse.ok) {
                const copy = networkResponse.clone();
                caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
              }
              return networkResponse;
            })
            .catch(() => cachedResponse || caches.match(OFFLINE_URL));

          return cachedResponse || fetchPromise;
        })
      );
      return;
    }

    // Default Network-First with cache + offline fallback
    event.respondWith(
      fetch(event.request)
        .then((response) => {
          if (response && response.ok && (url.pathname === '/' || url.pathname === '/login')) {
            const copy = response.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
          }
          return response;
        })
        .catch(() => {
          return caches.match(event.request).then((cachedResponse) => {
            return cachedResponse || caches.match(OFFLINE_URL);
          });
        })
    );
    return;
  }

  // 1b. CDN / API EKSTERNAL (fonts, FontAwesome, Chart.js, audio adzan, jadwal sholat)
  // Stale-While-Revalidate: tampil instan dari cache, refresh di belakang; tetap terpakai saat offline.
  const EXTERNAL_HOSTS = [
    'fonts.googleapis.com',
    'fonts.gstatic.com',
    'cdnjs.cloudflare.com',
    'www.islamcan.com',
    'api.aladhan.com',
  ];
  if (EXTERNAL_HOSTS.includes(url.hostname)) {
    event.respondWith(
      caches.match(event.request).then((cachedResponse) => {
        const fetchPromise = fetch(event.request)
          .then((networkResponse) => {
            if (networkResponse && (networkResponse.ok || networkResponse.type === 'opaque')) {
              const copy = networkResponse.clone();
              caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
            }
            return networkResponse;
          })
          .catch(() => cachedResponse || new Response('', { status: 408, statusText: 'Offline' }));

        return cachedResponse || fetchPromise;
      })
    );
    return;
  }

  // 2. STATIC ASSETS (Vite build, 3D models, images, fonts, styles, scripts)
  if (
    url.pathname.includes('/build/assets/') ||
    url.pathname.includes('/models/') ||
    url.pathname.includes('/images/') ||
    url.pathname.includes('/fonts/') ||
    event.request.destination === 'font' ||
    event.request.destination === 'image' ||
    event.request.destination === 'style' ||
    event.request.destination === 'script'
  ) {
    event.respondWith(
      caches.match(event.request).then((cachedResponse) => {
        if (cachedResponse) {
          return cachedResponse;
        }

        return fetch(event.request).then((networkResponse) => {
          if (!networkResponse || !networkResponse.ok || networkResponse.type !== 'basic') {
            return networkResponse;
          }

          const copy = networkResponse.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
          return networkResponse;
        }).catch(() => {
          return new Response('', { status: 408, statusText: 'Offline' });
        });
      })
    );
  }
});
