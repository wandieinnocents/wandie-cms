{{--
    Lets staff choose an icon by looking at it instead of typing its name.
    Saves the Feather icon name in a hidden field, called "icon" unless a name is given.
    Several pickers can sit on one page; they share one icon dialog.

    Usage: @include('partials.cms.icon_picker', ['value' => old('icon', $record->icon ?? '')])
           @include('partials.cms.icon_picker', ['name' => 'mission_icon', 'value' => old('mission_icon', $settings['mission_icon'] ?? '')])
--}}
@php
    $pickerName = $name ?? 'icon';
    $pickerId = $id ?? $pickerName;
@endphp

@once
    <style>
        .icon-picker-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(92px, 1fr)); gap: 8px; }
        .icon-picker-option { display: flex; flex-direction: column; align-items: center; gap: 6px; min-height: 76px; padding: 10px 4px; border: 1px solid #e9ecef; border-radius: 6px; background: #fff; color: #212529; font-size: .72rem; line-height: 1.2; overflow-wrap: anywhere; }
        .icon-picker-option:hover, .icon-picker-option:focus-visible { border-color: var(--bs-primary); color: var(--bs-primary); }
        .icon-picker-option.is-selected { border-color: var(--bs-primary); background: var(--bs-primary); color: #fff; }
        .icon-picker-option svg { width: 24px; height: 24px; }
        .icon-picker-preview svg { width: 28px; height: 28px; color: var(--bs-primary); }
        .icon-picker-body { height: 60vh; overflow-y: auto; }
    </style>
@endonce

<div data-icon-picker>
    <input type="hidden" name="{{ $pickerName }}" value="{{ $value }}" data-icon-value>

    <div class="d-flex align-items-center flex-wrap gap-2">
        <span class="icon-picker-preview d-inline-flex align-items-center me-1" data-icon-preview-area>
            <span class="text-muted" data-icon-preview-text>No icon chosen</span>
        </span>
        <button type="button" id="{{ $pickerId }}" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#iconPickerModal" data-icon-open>Choose icon</button>
        <button type="button" class="btn btn-outline-secondary btn-sm d-none" data-icon-clear>Remove</button>
    </div>
</div>

@once
    <div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="iconPickerTitle">Choose an icon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" data-icon-close></button>
                </div>
                <div class="modal-body">
                    <input type="search" class="form-control mb-3" placeholder="Search, for example heart, money or people" aria-label="Search icons" data-icon-search>
                    <div class="icon-picker-body">
                        <div class="icon-picker-grid" data-icon-grid></div>
                        <p class="text-center text-muted py-4 mb-0 d-none" data-icon-empty>No icons match that search.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var pickers = Array.prototype.slice.call(document.querySelectorAll('[data-icon-picker]'));
            var modal = document.getElementById('iconPickerModal');

            if (!pickers.length || !modal || !window.feather) {
                return;
            }

            // Outside the form, so pressing Enter in the search box cannot submit it.
            document.body.appendChild(modal);

            var grid = modal.querySelector('[data-icon-grid]');
            var search = modal.querySelector('[data-icon-search]');
            var empty = modal.querySelector('[data-icon-empty]');
            var closeButton = modal.querySelector('[data-icon-close]');
            var active = pickers[0];

            function markGrid() {
                var name = active.querySelector('[data-icon-value]').value;

                grid.querySelectorAll('.icon-picker-option').forEach(function (option) {
                    var selected = option.dataset.icon === name;
                    option.classList.toggle('is-selected', selected);
                    option.setAttribute('aria-pressed', selected ? 'true' : 'false');
                });
            }

            function showSelection(picker) {
                var input = picker.querySelector('[data-icon-value]');
                var previewArea = picker.querySelector('[data-icon-preview-area]');
                var previewText = picker.querySelector('[data-icon-preview-text]');
                var clearButton = picker.querySelector('[data-icon-clear]');
                var name = input.value;
                var icon = feather.icons[name];
                var svg = previewArea.querySelector('svg');

                if (svg) {
                    svg.remove();
                }

                previewText.classList.remove('ms-2', 'text-muted', 'text-danger');

                if (icon) {
                    previewArea.insertAdjacentHTML('afterbegin', icon.toSvg());
                    previewText.textContent = name;
                    previewText.classList.add('ms-2');
                } else if (name) {
                    previewText.textContent = name + ' is not a valid icon. Please choose another.';
                    previewText.classList.add('text-danger');
                } else {
                    previewText.textContent = 'No icon chosen';
                    previewText.classList.add('text-muted');
                }

                clearButton.classList.toggle('d-none', !name);
            }

            // Everyday words the icon library's own keywords miss.
            var extraTerms = {
                users: 'people team community group staff members',
                user: 'person people member staff',
                'user-check': 'volunteer member approved',
                'user-plus': 'volunteer join register',
                book: 'education school learning training',
                'book-open': 'education school learning training reading',
                award: 'education certificate achievement',
                activity: 'health medical hospital clinic',
                heart: 'health care love charity',
                'plus-square': 'health medical hospital clinic',
                gift: 'donation donate charity giving',
                'dollar-sign': 'donation donate finance payment',
                droplet: 'water sanitation',
                globe: 'world international global',
                'map-pin': 'place address office',
                tool: 'service repair maintenance',
                briefcase: 'business work consulting jobs',
                home: 'house shelter housing',
                sun: 'energy solar',
                feather: 'nature environment',
                calendar: 'event date schedule',
                shield: 'security safety protection',
                'message-circle': 'chat talk counselling support',
                'phone-call': 'contact call support',
                mail: 'email contact'
            };

            Object.keys(feather.icons).sort().forEach(function (name) {
                var option = document.createElement('button');
                option.type = 'button';
                option.className = 'icon-picker-option';
                option.dataset.icon = name;
                option.dataset.terms = [name].concat(feather.icons[name].tags || [], extraTerms[name] || []).join(' ').toLowerCase();
                option.innerHTML = feather.icons[name].toSvg();
                option.appendChild(document.createTextNode(name));
                option.addEventListener('click', function () {
                    var input = active.querySelector('[data-icon-value]');
                    input.value = name;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    showSelection(active);
                    closeButton.click();
                });
                grid.appendChild(option);
            });

            search.addEventListener('input', function () {
                var term = search.value.trim().toLowerCase();
                var matches = 0;

                grid.querySelectorAll('.icon-picker-option').forEach(function (option) {
                    var match = option.dataset.terms.indexOf(term) !== -1;
                    option.classList.toggle('d-none', !match);
                    matches += match ? 1 : 0;
                });

                empty.classList.toggle('d-none', matches !== 0);
            });

            modal.addEventListener('shown.bs.modal', function () {
                search.focus();
            });

            modal.addEventListener('hidden.bs.modal', function () {
                search.value = '';
                search.dispatchEvent(new Event('input'));
            });

            pickers.forEach(function (picker) {
                picker.querySelector('[data-icon-open]').addEventListener('click', function () {
                    active = picker;
                    markGrid();
                });

                picker.querySelector('[data-icon-clear]').addEventListener('click', function () {
                    var input = picker.querySelector('[data-icon-value]');
                    input.value = '';
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    showSelection(picker);
                });

                showSelection(picker);
            });
        });
    </script>
@endonce
