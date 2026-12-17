const CACHE_NAME = 'radio-erasmus-v98';
const ASSETS = ['./', './index.html', './manifest.webmanifest', './icon.svg', './radio-erasmus-logo.png', './splash-rotterdam.png'];
self.addEventListener('install', event => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(ASSETS)).then(() => self.skipWaiting()));
});
self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(key => key.startsWith('radio-erasmus-') && key !== CACHE_NAME).map(key => caches.delete(key)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);
  if (url.pathname.endsWith("programmering-proxy.php")) return;
  if (url.origin !== self.location.origin || url.pathname.toLowerCase().endsWith('.pdf')) return;
  event.respondWith(fetch(event.request).then(response => {
    if (response.ok && event.request.method === 'GET') {
      const copy = response.clone();
      caches.open(CACHE_NAME).then(cache => cache.put(event.request, copy));
    }
    return response;
  }).catch(() => caches.match(event.request)));
});
