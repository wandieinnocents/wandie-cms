{{-- Shows a saved Feather icon next to its name, and says so when the name is not a real icon. --}}
@if ($name)
    <span class="d-inline-flex align-items-center" data-icon-preview="{{ $name }}">
        <i data-feather="{{ $name }}" style="width:28px;height:28px;" class="me-2 text-primary" aria-hidden="true"></i>
        <span>{{ $name }}</span>
        <small class="text-danger ms-2 d-none" data-icon-invalid>Not a valid Feather icon, so no preview is available.</small>
    </span>

    @once
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-icon-preview]').forEach(function (preview) {
                    if (window.feather && !feather.icons[preview.dataset.iconPreview]) {
                        preview.querySelector('[data-icon-invalid]').classList.remove('d-none');
                    }
                });
            });
        </script>
    @endonce
@endif
