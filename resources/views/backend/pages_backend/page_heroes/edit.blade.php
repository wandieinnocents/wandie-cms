@extends('backend.layouts_backend.master2')

@section('title')
    Hero Section - {{ $pageLabel }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Hero Section</h4>
            <p class="text-muted mb-0">The banner at the top of the <strong>{{ $pageLabel }}</strong> page</p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('cms.page_heroes.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="list"></i>
                All Pages
            </a>
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.page_heroes.update', $for) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="title" class="form-label required">Title</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
                            <small class="text-muted">On the website the last word of the title is highlighted.</small>
                            @error('title')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="subtitle" class="form-label">Subtitle</label>
                            <textarea id="subtitle" name="subtitle" rows="2" class="form-control">{{ old('subtitle', $record->subtitle ?? '') }}</textarea>
                            @error('subtitle')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                        </div>

                        @if ($for === 'home')
                            <div class="form-group mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $record->description ?? '') }}</textarea>
                                @error('description')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="highlight_words" class="form-label">Rotating Words</label>
                                <input type="text" id="highlight_words" name="highlight_words" value="{{ old('highlight_words', $record->highlight_words ?? '') }}" class="form-control">
                                <small class="text-muted">Shown one after another after the title, separated by commas.</small>
                                @error('highlight_words')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                            </div>

                            @foreach ([1, 2] as $n)
                                <fieldset class="border rounded p-3 mb-3">
                                    <legend class="float-none w-auto px-2 fs-6 mb-0">Button {{ $n }}</legend>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="button{{ $n }}_text" class="form-label">Title</label>
                                            <input type="text" id="button{{ $n }}_text" name="button{{ $n }}_text" value="{{ old('button'.$n.'_text', $record->{'button'.$n.'_text'} ?? '') }}" class="form-control">
                                            @error('button'.$n.'_text')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label for="button{{ $n }}_url" class="form-label">Link</label>
                                            <input type="text" id="button{{ $n }}_url" name="button{{ $n }}_url" value="{{ old('button'.$n.'_url', $record->{'button'.$n.'_url'} ?? '') }}" class="form-control">
                                            <small class="text-muted">A page on this site (starting with /) or a full link.</small>
                                            @error('button'.$n.'_url')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </fieldset>
                            @endforeach
                        @endif

                        <div class="form-group mb-3">
                            <label for="image" class="form-label">Background Image</label>
                            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                            <small class="text-muted">A wide photo works best (about 1600 × 500). Without one, the plain banner is used.</small>
                            @if (!empty($record->image))
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img src="{{ $record->image }}" alt="" style="max-height:80px;border-radius:4px;">
                                    <div class="form-check">
                                        <input type="checkbox" id="remove_image" name="remove_image" value="1" class="form-check-input">
                                        <label for="remove_image" class="form-check-label small">Remove image</label>
                                    </div>
                                </div>
                            @endif
                            @error('image')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                        </div>

                        @if ($for === 'home')
                            @php
                                $adjust = $record ? $record->imageSettings() : collect(\App\Models\PageHero::IMAGE_ADJUSTMENTS)->map(fn ($a) => $a[3])->all();
                                $adjust = array_merge($adjust, array_map('intval', array_filter((array) old('image_settings', []), 'is_numeric')));
                            @endphp
                            <fieldset class="border rounded p-3 mb-3" id="hero-photo-editor">
                                <legend class="float-none w-auto px-2 fs-6 mb-0">Background Photo Adjustments</legend>

                                <div class="hp-preview mb-3" id="hp-preview"
                                    style="--hero-photo:url('{{ !empty($record->image) ? asset($record->image) : frontend_asset('img/about-home.jpg') }}')">
                                    <div class="hp-photo"></div>
                                    <div class="hp-shade"></div>
                                    <div class="hp-text">
                                        <strong>{{ $record->title ?? 'Hero title' }}</strong>
                                        <span>Live preview: text stays readable on the left</span>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    @foreach (\App\Models\PageHero::IMAGE_ADJUSTMENTS as $key => [$label, $min, $max, $default, $unit])
                                        <div class="col-md-6">
                                            <label for="hp_{{ $key }}" class="form-label d-flex justify-content-between mb-1">
                                                <span>{{ $label }}</span>
                                                <span class="badge bg-light text-dark" id="hp_{{ $key }}_val">{{ $adjust[$key] }}{{ $unit }}</span>
                                            </label>
                                            <input type="range" class="form-range hp-range" id="hp_{{ $key }}" name="image_settings[{{ $key }}]"
                                                min="{{ $min }}" max="{{ $max }}" step="1" value="{{ $adjust[$key] }}"
                                                data-key="{{ $key }}" data-unit="{{ $unit }}" data-default="{{ $default }}">
                                            @error('image_settings.'.$key)<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
                                        </div>
                                    @endforeach
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">Changes show on the website after you save.</small>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="hp-reset">Reset to default</button>
                                </div>
                            </fieldset>
                        @endif

                        <div class="form-group mb-3">
                            <label for="is_active" class="form-label">Active</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
                            </div>
                            <small class="text-muted">When off, the page shows its built-in banner.</small>
                        </div>

                        @can('page-hero-edit')
                            <button type="submit" class="btn btn-primary btn-icon-text">
                                <i class="btn-icon-prepend" data-feather="save"></i>
                                Save
                            </button>
                        @endcan
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    @include('partials.form_saving_state', ['formSelector' => '#cms-form'])

    @if ($for === 'home')
        <style>
            /* Mirrors .hero-photo in the website's style.css so the preview matches the live hero. */
            .hp-preview { position: relative; height: 220px; border-radius: 8px; overflow: hidden; background: #1b2027; }
            .hp-preview .hp-photo { position: absolute; inset: calc(var(--hp-blur, 0px) * -2);
                background: var(--hero-photo) var(--hp-x, 50%) var(--hp-y, 50%) / cover no-repeat;
                filter: brightness(var(--hp-bright, 1)) contrast(var(--hp-contrast, 1)) saturate(var(--hp-sat, 1)) blur(var(--hp-blur, 0px));
                transform: scale(var(--hp-zoom, 1)); transform-origin: var(--hp-x, 50%) var(--hp-y, 50%); }
            .hp-preview .hp-shade { position: absolute; inset: 0;
                background: linear-gradient(100deg, rgba(12,15,20,var(--hp-shade-a,.72)) 0%, rgba(12,15,20,var(--hp-shade-b,.5)) 45%, rgba(12,15,20,var(--hp-shade-c,.22)) 100%); }
            .hp-preview .hp-text { position: absolute; left: 1.25rem; bottom: 1.25rem; right: 40%; color: #fff; display: flex; flex-direction: column; gap: .25rem; }
            .hp-preview .hp-text strong { font-size: 1.35rem; line-height: 1.2; }
            .hp-preview .hp-text span { font-size: .8rem; opacity: .85; }
        </style>
        <script>
            (function () {
                var preview = document.getElementById('hp-preview');
                if (!preview) return;
                var ranges = document.querySelectorAll('.hp-range');

                function val(key) { return Number(document.getElementById('hp_' + key).value); }

                function apply() {
                    var shade = val('shade') / 100, s = preview.style;
                    s.setProperty('--hp-shade-a', shade);
                    s.setProperty('--hp-shade-b', shade * 0.694);
                    s.setProperty('--hp-shade-c', shade * 0.306);
                    s.setProperty('--hp-bright', val('brightness') / 100);
                    s.setProperty('--hp-contrast', val('contrast') / 100);
                    s.setProperty('--hp-sat', val('saturation') / 100);
                    s.setProperty('--hp-blur', val('blur') + 'px');
                    s.setProperty('--hp-zoom', val('zoom') / 100);
                    s.setProperty('--hp-x', val('focus_x') + '%');
                    s.setProperty('--hp-y', val('focus_y') + '%');
                    ranges.forEach(function (r) {
                        document.getElementById(r.id + '_val').textContent = r.value + r.dataset.unit;
                    });
                }

                ranges.forEach(function (r) { r.addEventListener('input', apply); });

                document.getElementById('hp-reset').addEventListener('click', function () {
                    ranges.forEach(function (r) { r.value = r.dataset.default; });
                    apply();
                });

                // Preview a newly chosen photo before it is saved.
                var file = document.getElementById('image');
                if (file) file.addEventListener('change', function () {
                    if (file.files && file.files[0]) {
                        preview.style.setProperty('--hero-photo', 'url("' + URL.createObjectURL(file.files[0]) + '")');
                    }
                });

                apply();
            })();
        </script>
    @endif
@endsection
