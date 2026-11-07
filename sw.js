// GolGol servis çalışanı: uygulama olarak yüklenebilmesi ve internet kısa kesilince sayfanın açılması için.
// Önce ağ: güncelleme her zaman hemen gelir; ağ yoksa son kopya önbellekten verilir. PHP (oda listesi, röle) hiç önbelleğe girmez.
const C = 'golgol-v1';
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(self.clients.claim()));
self.addEventListener('fetch', e => {
  const r = e.request, u = new URL(r.url);
  if (r.method != 'GET' || u.origin != location.origin || u.pathname.endsWith('.php')) return;
  e.respondWith(fetch(r).then(res => {
    if (res.ok) { const c = res.clone(); caches.open(C).then(x => x.put(r, c)) }
    return res;
  }).catch(() => caches.match(r).then(m => m || Response.error())));
});
