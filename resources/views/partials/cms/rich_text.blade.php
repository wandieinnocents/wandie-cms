{{-- Turns every textarea.rich-text on the page into a TinyMCE editor. --}}
<script src="{{ asset('assets/backend_assets/bower_components/tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: 'textarea.rich-text',
        base_url: @json(asset('assets/backend_assets/bower_components/tinymce')),
        suffix: '.min',
        height: 320,
        menubar: false,
        branding: false,
        plugins: 'link lists table code',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link table | removeformat code',
    });
</script>
