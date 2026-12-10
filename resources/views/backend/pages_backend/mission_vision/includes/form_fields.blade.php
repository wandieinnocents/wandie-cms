@php
    $sectionDetails = [
        'mission' => ['hint' => 'What we do and who we do it for.', 'icon' => 'target'],
        'vision' => ['hint' => 'The future we are working towards.', 'icon' => 'eye'],
        'purpose_statement' => ['hint' => 'Why the organisation exists.', 'icon' => 'compass'],
    ];
@endphp

<div class="row g-4">
    @foreach (\App\Http\Controllers\BackEnd\MissionVision\MissionVisionController::SECTIONS as $key => $label)
        @php
            $details = $sectionDetails[$key] ?? ['hint' => '', 'icon' => 'circle'];
            $image = $settings[$key.'_image'] ?? null;
        @endphp
        <div class="col-xl-4 col-12">
            <div class="card mv-card h-100" data-mv-section>
                <div class="card-header bg-transparent d-flex align-items-center gap-3 py-3">
                    <span class="mv-badge" data-mv-badge data-fallback="{{ $details['icon'] }}" aria-hidden="true"></span>
                    <div>
                        <h5 class="mb-0">{{ $label }}</h5>
                        <small class="text-muted">{{ $details['hint'] }}</small>
                    </div>
                </div>

                <div class="card-body d-flex flex-column gap-4">
                    <div>
                        <label for="{{ $key }}" class="mv-section-label d-block">Text</label>
                        <textarea id="{{ $key }}" name="{{ $key }}" rows="6" class="form-control" placeholder="Write the {{ strtolower($label) }}…">{{ old($key, $settings[$key] ?? '') }}</textarea>
                        @error($key)
                            <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="{{ $key }}_icon" class="mv-section-label d-block">Icon</label>
                        @include('partials.cms.icon_picker', ['name' => $key.'_icon', 'value' => old($key.'_icon', $settings[$key.'_icon'] ?? '')])
                        @error($key.'_icon')
                            <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="{{ $key }}_image" class="mv-section-label d-block">Image</label>
                        <div class="mv-image-frame mb-2" data-mv-frame data-saved="{{ $image }}">
                            @if ($image)
                                <img src="{{ $image }}" alt="">
                            @endif
                            <div class="mv-image-empty {{ $image ? 'd-none' : '' }}" data-mv-empty>
                                <i data-feather="image"></i>
                                No image yet
                            </div>
                        </div>
                        <input type="file" id="{{ $key }}_image" name="{{ $key }}_image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control form-control-sm" data-mv-file>
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                            <small class="text-muted">JPG, PNG, WebP or GIF, up to 4 MB.</small>
                            @if ($image)
                                <div class="form-check mb-0">
                                    <input type="checkbox" id="remove_{{ $key }}_image" name="remove_{{ $key }}_image" value="1" class="form-check-input" data-mv-remove>
                                    <label for="remove_{{ $key }}_image" class="form-check-label small">Remove image</label>
                                </div>
                            @endif
                        </div>
                        @error($key.'_image')
                            <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
