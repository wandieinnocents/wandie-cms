{{--
    A list edited row by row: one text input per item, a remove button, and "Add Row".
    Saved as $name[] (blank rows are ignored by the controller).

    @include('partials.cms.text_list_field', [
        'name' => 'areas_of_focus',          // input name, sent as areas_of_focus[]
        'items' => ['First', 'Second'],      // current values
        'itemLabel' => 'Area of focus',      // used for each row's accessible name
        'placeholder' => 'e.g. Safe water access',
    ])
--}}
@php
    $rows = old($name, $items ?? []);
    $rows = array_values(is_array($rows) ? $rows : []);
    if ($rows === []) {
        $rows = [''];   // start with one empty row
    }
@endphp

<div class="text-list" data-text-list>
    <div class="text-list-rows" data-text-list-rows>
        @foreach ($rows as $i => $value)
            <div class="text-list-row" data-text-list-row>
                <span class="text-list-number" data-text-list-number aria-hidden="true">{{ $i + 1 }}</span>
                <input type="text" name="{{ $name }}[]" value="{{ $value }}" class="form-control{{ $errors->has($name.'.'.$i) ? ' is-invalid' : '' }}"
                    placeholder="{{ $placeholder ?? '' }}" aria-label="{{ $itemLabel }} {{ $i + 1 }}" maxlength="1000">
                <button type="button" class="btn btn-outline-danger btn-icon text-list-remove" title="Remove row" aria-label="Remove {{ strtolower($itemLabel) }} {{ $i + 1 }}" data-text-list-remove>
                    <i data-feather="trash-2"></i>
                </button>
                @error($name.'.'.$i)
                    <div class="invalid-feedback d-block text-list-error">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-outline-primary btn-icon-text mt-2" data-text-list-add>
        <i class="btn-icon-prepend" data-feather="plus"></i>
        Add Row
    </button>

    <template data-text-list-template>
        <div class="text-list-row" data-text-list-row>
            <span class="text-list-number" data-text-list-number aria-hidden="true"></span>
            <input type="text" name="{{ $name }}[]" value="" class="form-control" placeholder="{{ $placeholder ?? '' }}" aria-label="{{ $itemLabel }}" maxlength="1000">
            <button type="button" class="btn btn-outline-danger btn-icon text-list-remove" title="Remove row" aria-label="Remove {{ strtolower($itemLabel) }}" data-text-list-remove>
                <i data-feather="trash-2"></i>
            </button>
        </div>
    </template>
</div>

@once
    <style>
        .text-list-row { display: grid; grid-template-columns: 28px minmax(0, 1fr) auto; align-items: center; gap: 8px; margin-bottom: 8px; }
        .text-list-row .text-list-error { grid-column: 2 / -1; margin-top: -2px; }
        .text-list-number { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 600; background: rgba(0, 193, 148, .12); color: #00a376; }
        .text-list-remove { width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; }
        .text-list-remove svg { width: 16px; height: 16px; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-text-list]').forEach(function (list) {
                var rows = list.querySelector('[data-text-list-rows]');
                var template = list.querySelector('[data-text-list-template]');

                function renumber() {
                    var all = rows.querySelectorAll('[data-text-list-row]');
                    all.forEach(function (row, i) {
                        row.querySelector('[data-text-list-number]').textContent = i + 1;
                    });
                    // keep the last row's remove button from emptying the list completely
                    all.forEach(function (row) {
                        row.querySelector('[data-text-list-remove]').disabled = all.length === 1;
                    });
                    list.dispatchEvent(new CustomEvent('text-list:change', { bubbles: true, detail: { count: all.length } }));
                }

                list.querySelector('[data-text-list-add]').addEventListener('click', function () {
                    rows.insertAdjacentHTML('beforeend', template.innerHTML.trim());
                    if (window.feather) feather.replace();
                    renumber();
                    rows.lastElementChild.querySelector('input').focus();
                });

                rows.addEventListener('click', function (event) {
                    var button = event.target.closest('[data-text-list-remove]');
                    if (!button || button.disabled) return;
                    var row = button.closest('[data-text-list-row]');
                    var focusTarget = row.previousElementSibling || row.nextElementSibling;
                    row.remove();
                    renumber();
                    if (focusTarget) focusTarget.querySelector('input').focus();
                });

                renumber();
            });
        });
    </script>
@endonce
