{{--
    Removes the old service worker and its caches from browsers that installed
    the app before PWA support was dropped. Without this they would keep it,
    because deleting sw.js does not unregister it. Safe to delete this partial
    once every device has signed in at least once since the removal.
--}}
<script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then(function (registrations) {
            registrations.forEach(function (registration) {
                registration.unregister();
            });
        });
    }

    if ('caches' in window) {
        caches.keys().then(function (names) {
            names.filter(function (name) {
                return name.indexOf('wanranbi-') === 0;
            }).forEach(function (name) {
                caches.delete(name);
            });
        });
    }
</script>
