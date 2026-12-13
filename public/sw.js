/* Service worker. HTML pages are never cached (logins, CSRF tokens and exams stay live);
   if the network is down the offline page is shown. Static files load from cache and refresh in the background. */
const VERSION = '20261213103909';
const CACHE = 'static-' + VERSION;
const PRECACHE = ['/offline.html', '/icons/icon-192.png', '/icons/icon-512.png', '/images/favicon.png'];
const MAX_ENTRIES = 200;
const IMMUTABLE = /^\/(vendor|fonts|icons)\//;

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((c) => c.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') { return; }

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) { return; }

    if (req.mode === 'navigate') {
        event.respondWith(fetch(req).catch(() => caches.match('/offline.html')));
        return;
    }

    if (['style', 'script', 'font', 'image'].indexOf(req.destination) === -1) { return; }

    event.respondWith(staticResponse(req, url));
});

async function staticResponse(req, url) {
    const cache = await caches.open(CACHE);
    const hit = await cache.match(req);

    if (hit && IMMUTABLE.test(url.pathname)) { return hit; }

    const network = fetch(req).then((res) => {
        const cc = res.headers.get('Cache-Control') || '';
        if (res.ok && res.type === 'basic' && !/no-store|private/i.test(cc)) {
            cache.put(req, res.clone()).then(() => trim(cache));
        }
        return res;
    });

    if (hit) { network.catch(() => {}); return hit; }
    return network;
}

async function trim(cache) {
    const keys = await cache.keys();
    const extra = keys.filter((k) => !PRECACHE.includes(new URL(k.url).pathname));
    if (extra.length > MAX_ENTRIES) {
        await Promise.all(extra.slice(0, extra.length - MAX_ENTRIES).map((k) => cache.delete(k)));
    }
}
