// No fetch handler, no CacheStorage, no case data persisted offline.
self.addEventListener('install',()=>self.skipWaiting());self.addEventListener('activate',e=>e.waitUntil(self.clients.claim()));
