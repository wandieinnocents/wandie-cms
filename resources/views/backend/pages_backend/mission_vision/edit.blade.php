@extends('backend.layouts_backend.master2')

@section('title')
    Mission & Vision
@endsection

@section('extra_styles')
    <style>
        .mv-card { border: 1px solid rgba(0, 0, 0, .06); box-shadow: 0 1px 3px rgba(0, 0, 0, .04); }
        .mv-card .card-header { border-bottom: 1px solid rgba(0, 0, 0, .06); }
        .mv-badge { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; width: 42px; height: 42px; border-radius: 10px; background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary); }
        .mv-badge svg { width: 22px; height: 22px; }
        .mv-section-label { font-size: .72rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--bs-secondary-color, #6c757d); margin-bottom: .5rem; }
        .mv-image-frame { position: relative; aspect-ratio: 16 / 9; border: 1px dashed rgba(0, 0, 0, .18); border-radius: 8px; background: rgba(0, 0, 0, .02); overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .mv-image-frame img { width: 100%; height: 100%; object-fit: cover; transition: opacity .15s ease; }
        .mv-image-frame.is-removing img { opacity: .3; }
        .mv-image-empty { display: flex; flex-direction: column; align-items: center; gap: 6px; color: var(--bs-secondary-color, #6c757d); font-size: .8rem; }
        .mv-image-empty svg { width: 28px; height: 28px; opacity: .6; }
        .mv-save-bar { position: sticky; bottom: 0; z-index: 5; }
        .mv-save-bar .card { box-shadow: 0 -4px 16px rgba(0, 0, 0, .06); }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1">Mission & Vision</h4>
            <p class="text-muted mb-0">What the organisation stands for. Each section has its own text, icon and image.</p>
        </div>
    </div>

    @include('partials.cms.alerts')

    <form id="cms-form" action="{{ route('cms.mission_vision.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('backend.pages_backend.mission_vision.includes.form_fields')

        @can('mission-vision-edit')
            <div class="mv-save-bar mt-4">
                <div class="card">
                    <div class="card-body py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <span class="text-muted small">Saving updates all three sections at once.</span>
                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="btn-icon-prepend" data-feather="save"></i>
                            Save changes
                        </button>
                    </div>
                </div>
            </div>
        @endcan
    </form>
@endsection

@section('extra_scripts')
    @include('partials.form_saving_state', ['formSelector' => '#cms-form'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-mv-section]').forEach(function (section) {
                var badge = section.querySelector('[data-mv-badge]');
                var iconInput = section.querySelector('[data-icon-value]');
                var fallbackIcon = badge.dataset.fallback;
                var frame = section.querySelector('[data-mv-frame]');
                var fileInput = section.querySelector('[data-mv-file]');
                var removeBox = section.querySelector('[data-mv-remove]');
                var savedSrc = frame.dataset.saved || '';

                // The header badge follows the chosen icon.
                function showBadge() {
                    var name = iconInput && window.feather && feather.icons[iconInput.value] ? iconInput.value : fallbackIcon;
                    if (window.feather && feather.icons[name]) {
                        badge.innerHTML = feather.icons[name].toSvg();
                    }
                }

                function showImage(src) {
                    frame.querySelector('img')?.remove();
                    frame.querySelector('[data-mv-empty]').classList.toggle('d-none', !!src);
                    if (src) {
                        var img = document.createElement('img');
                        img.src = src;
                        img.alt = '';
                        frame.prepend(img);
                    }
                }

                if (iconInput) {
                    iconInput.addEventListener('change', showBadge);
                }
                showBadge();

                fileInput.addEventListener('change', function () {
                    var file = fileInput.files && fileInput.files[0];
                    showImage(file ? URL.createObjectURL(file) : savedSrc);
                    if (removeBox) {
                        removeBox.checked = false;
                        frame.classList.remove('is-removing');
                    }
                });

                if (removeBox) {
                    removeBox.addEventListener('change', function () {
                        frame.classList.toggle('is-removing', removeBox.checked);
                    });
                }
            });
        });
    </script>
@endsection
