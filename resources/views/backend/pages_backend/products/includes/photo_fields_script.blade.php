{{-- Styles and behaviour for featured_image_field and gallery_field. Include once per page. --}}
<style>
    .photo-drop { display:flex; flex-direction:column; align-items:center; gap:.25rem; padding:1rem; border:2px dashed #c9d1e1; border-radius:8px; cursor:pointer; text-align:center; transition:background .15s, border-color .15s; margin:0; }
    .photo-drop:hover, .photo-drop.is-dragover { background:#f3f6fb; border-color:#6571ff; }
    .photo-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:.6rem; }
    .photo-tile { position:relative; border:1px solid #dfe3eb; border-radius:8px; overflow:hidden; background:#fff; aspect-ratio:1/1; }
    .photo-tile img { width:100%; height:100%; object-fit:cover; display:block; }
    .photo-tile .photo-name { position:absolute; left:0; right:0; bottom:0; padding:.15rem .35rem; font-size:.7rem; color:#fff; background:rgba(0,0,0,.55); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .photo-remove { position:absolute; top:4px; right:4px; width:26px; height:26px; border:0; border-radius:50%; background:rgba(220,53,69,.92); color:#fff; font-size:18px; line-height:26px; padding:0; cursor:pointer; }
    .photo-remove:hover { background:#b02a37; }
    .photo-undo { display:none; position:absolute; inset:auto 0 0 0; border:0; background:#212529; color:#fff; font-size:.75rem; padding:.3rem; cursor:pointer; }
    .photo-tile.is-removed img { opacity:.25; filter:grayscale(1); }
    .photo-tile.is-removed .photo-remove { display:none; }
    .photo-tile.is-removed .photo-undo { display:block; }
    .photo-tile.is-removed::after { content:'Will be removed'; position:absolute; top:40%; left:0; right:0; text-align:center; font-size:.75rem; font-weight:600; color:#b02a37; }
    .photo-badge { position:absolute; top:4px; left:4px; font-size:.65rem; padding:.1rem .4rem; border-radius:4px; background:rgba(0,0,0,.6); color:#fff; }
    .photo-badge-new { background:#198754; }
</style>
<script>
(function () {
    function sizeLabel(bytes) {
        return bytes > 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }
    function isImage(file) { return /^image\//.test(file.type); }
    function wireDrop(label, onFiles) {
        ['dragenter', 'dragover'].forEach(function (ev) {
            label.addEventListener(ev, function (e) { e.preventDefault(); label.classList.add('is-dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            label.addEventListener(ev, function (e) { e.preventDefault(); label.classList.remove('is-dragover'); });
        });
        label.addEventListener('drop', function (e) { onFiles(e.dataTransfer.files); });
    }

    // Featured image: preview the chosen file, and let it be cleared again.
    document.querySelectorAll('[data-photo-single]').forEach(function (box) {
        var input = box.querySelector('input[type=file]');
        var tile = box.querySelector('[data-new-preview]');
        var current = box.querySelector('[data-current]');
        var url = null;

        function show(file) {
            if (url) URL.revokeObjectURL(url);
            if (!file) {
                input.value = '';
                tile.classList.add('d-none');
                if (current) current.classList.remove('d-none');
                return;
            }
            url = URL.createObjectURL(file);
            tile.querySelector('img').src = url;
            tile.classList.remove('d-none');
            if (current) current.classList.add('d-none');
        }

        input.addEventListener('change', function () { show(input.files[0] || null); });
        box.querySelector('[data-clear-single]').addEventListener('click', function () { show(null); });
        wireDrop(box.querySelector('.photo-drop'), function (files) {
            var file = Array.prototype.find.call(files, isImage);
            if (!file) return;
            var dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            show(file);
        });
    });

    // Gallery: saved photos are marked for removal (undo-able); new photos build up a list with previews.
    document.querySelectorAll('[data-photo-gallery]').forEach(function (box) {
        var input = box.querySelector('input[type=file]');
        var grid = box.querySelector('[data-new-grid]');
        var newCount = box.querySelector('[data-new-count]');
        var clearNew = box.querySelector('[data-clear-new]');
        var removedCount = box.querySelector('[data-removed-count]');
        var chosen = [];
        var urls = [];

        function sync() {
            var dt = new DataTransfer();
            chosen.forEach(function (f) { dt.items.add(f); });
            input.files = dt.files;

            urls.forEach(URL.revokeObjectURL);
            urls = [];
            grid.innerHTML = '';
            chosen.forEach(function (file, i) {
                var u = URL.createObjectURL(file);
                urls.push(u);
                var tile = document.createElement('div');
                tile.className = 'photo-tile';
                tile.innerHTML = '<img alt=""><span class="photo-badge photo-badge-new">New</span>'
                    + '<button type="button" class="photo-remove" title="Remove this photo" aria-label="Remove this photo">&times;</button>'
                    + '<span class="photo-name"></span>';
                tile.querySelector('img').src = u;
                tile.querySelector('.photo-name').textContent = file.name + ' · ' + sizeLabel(file.size);
                tile.querySelector('.photo-remove').addEventListener('click', function () {
                    chosen.splice(i, 1);
                    sync();
                });
                grid.appendChild(tile);
            });
            newCount.textContent = chosen.length ? chosen.length + ' new photo' + (chosen.length > 1 ? 's' : '') + ' will be added when you save.' : '';
            clearNew.classList.toggle('d-none', chosen.length === 0);
        }

        function add(files) {
            Array.prototype.forEach.call(files, function (file) {
                if (!isImage(file)) return;
                var dup = chosen.some(function (f) { return f.name === file.name && f.size === file.size && f.lastModified === file.lastModified; });
                if (!dup) chosen.push(file);
            });
            sync();
        }

        // The input is rebuilt from `chosen` each time, so picking again adds instead of replacing.
        input.addEventListener('change', function () {
            var picked = Array.prototype.slice.call(input.files);
            input.value = '';
            add(picked);
        });
        wireDrop(box.querySelector('.photo-drop'), add);
        clearNew.addEventListener('click', function () { chosen = []; sync(); });

        box.querySelectorAll('[data-toggle-remove]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var tile = btn.closest('[data-existing]');
                var hidden = tile.querySelector('input[type=hidden]');
                var removing = !tile.classList.contains('is-removed');
                tile.classList.toggle('is-removed', removing);
                hidden.disabled = !removing;
                var n = box.querySelectorAll('[data-existing].is-removed').length;
                if (removedCount) removedCount.textContent = n ? n + ' will be removed when you save' : '';
            });
        });
    });

    if (window.feather) feather.replace();
})();
</script>
