const CACHE_NAME = 'kkg-saaj-v2';
const OFFLINE_URL = '/';

// Only cache static assets, never dynamic pages
const STATIC_ASSETS = [];

self.addEventListener('install', function(e) {
    self.skipWaiting();
});

self.addEventListener('activate', function(e) {
    e.waitUntil(
        caches.keys().then(function(names) {
            return Promise.all(names.map(function(name) {
                return caches.delete(name);
            }));
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', function(e) {
    // Only handle GET requests
    if (e.request.method !== 'GET') return;

    // Never cache HTML pages — always fetch from network
    if (e.request.mode === 'navigate' || e.request.destination === 'document') {
        e.respondWith(fetch(e.request));
        return;
    }

    // For static assets, try cache first, then network
    e.respondWith(
        caches.match(e.request).then(function(cached) {
            return cached || fetch(e.request).then(function(response) {
                return response;
            }).catch(function() {
                return cached;
            });
        })
    );
});
