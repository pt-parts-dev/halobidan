const STATIC_CACHE = 'halo-bidan-static-v5';
const PAGE_CACHE = 'halo-bidan-page-v1';
const DATA_CACHE = 'halo-bidan-data-v1';
const STATIC_ASSETS = [
    '/manifest.webmanifest',
    '/favicon.ico',
    '/assets/img/logo.png',
    '/assets/img/pwa/halobidan-192-v3.png',
    '/assets/img/pwa/halobidan-512-v3.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => ![STATIC_CACHE, PAGE_CACHE, DATA_CACHE].includes(key))
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

async function cacheFirst(request, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);
    if (cached) {
        fetch(request)
            .then((response) => {
                if (response && response.status === 200 && response.type === 'basic') {
                    cache.put(request, response.clone());
                }
            })
            .catch(() => {});
        return cached;
    }

    const response = await fetch(request);
    if (response && response.status === 200 && response.type === 'basic') {
        cache.put(request, response.clone());
    }
    return response;
}

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    const accept = request.headers.get('accept') || '';
    const isStaticAsset =
        request.destination === 'script' ||
        request.destination === 'style' ||
        request.destination === 'image' ||
        request.destination === 'font' ||
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/assets/');
    const isDocument =
        request.mode === 'navigate' ||
        accept.includes('text/html');
    const isGetJson = accept.includes('application/json');

    if (isStaticAsset) {
        event.respondWith(cacheFirst(request, STATIC_CACHE));
        return;
    }

    if (isDocument) {
        event.respondWith(cacheFirst(request, PAGE_CACHE));
        return;
    }

    if (isGetJson && url.pathname.startsWith('/pasien/')) {
        event.respondWith(cacheFirst(request, DATA_CACHE));
    }
});

self.addEventListener('message', (event) => {
    const data = event.data || {};
    if (data.type !== 'hb-cache-invalidate') return;

    const targets = Array.isArray(data.targets) ? data.targets : [];
    const jobs = [];

    if (targets.includes('data')) {
        jobs.push(caches.delete(DATA_CACHE));
    }
    if (targets.includes('pages')) {
        jobs.push(caches.delete(PAGE_CACHE));
    }
    if (targets.includes('static')) {
        jobs.push(caches.delete(STATIC_CACHE));
    }

    if (jobs.length > 0) {
        event.waitUntil(Promise.all(jobs));
    }
});
