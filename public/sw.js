/*
 * Retires the service worker from the old app.
 *
 * Browsers that installed it keep serving its cached pages (an old home page that
 * links to template files which no longer exist). They re-check this file on their
 * own; this version deletes the old caches, unregisters itself and reloads open
 * tabs so they get the live site. Safe to remove once no visitor still has it.
 */
self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys()
            .then(function (names) {
                return Promise.all(names.map(function (name) {
                    return caches.delete(name);
                }));
            })
            .then(function () {
                return self.registration.unregister();
            })
            .then(function () {
                return self.clients.matchAll({ type: 'window' });
            })
            .then(function (clients) {
                clients.forEach(function (client) {
                    client.navigate(client.url);
                });
            })
    );
});

// Never answer from a cache: always go to the network.
self.addEventListener('fetch', function () {});
