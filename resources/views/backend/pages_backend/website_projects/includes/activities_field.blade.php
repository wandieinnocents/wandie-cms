@php
    $activityRows = old('activities');

    if ($activityRows === null) {
        $activityRows = ! empty($record)
            ? $record->activities->map(fn ($activity) => [
                'id' => $activity->id,
                'title' => $activity->title,
                'description' => $activity->description,
                'activity_date' => optional($activity->activity_date)->format('Y-m-d'),
            ])->all()
            : [];
    }

    // Start with one empty row. A row left completely blank is not saved.
    if ($activityRows === []) {
        $activityRows = [[]];
    }
@endphp

<section class="activity-section mb-3" data-activities aria-labelledby="activitySectionTitle">
    <div class="activity-section-header">
        <div>
            <h6 class="mb-1" id="activitySectionTitle">Project Activities</h6>
            <p class="text-muted mb-0">List what is being done on this project. Rows left blank are not saved.</p>
        </div>
        <span class="activity-count" data-activity-count aria-live="polite"></span>
    </div>

    @error('activities')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <div data-activity-list>
        @foreach (array_values($activityRows) as $index => $row)
            @include('backend.pages_backend.website_projects.includes.activity_row', ['index' => $index, 'row' => $row])
        @endforeach
    </div>

    <p class="activity-empty text-muted d-none" data-activity-empty>No activities added. Use the button below to add one.</p>

    <button type="button" class="activity-add" data-activity-add>
        <i data-feather="plus"></i>
        Add Row
    </button>

    <template data-activity-template>
        @include('backend.pages_backend.website_projects.includes.activity_row', ['index' => '__INDEX__', 'row' => []])
    </template>
</section>

<script>
    (function () {
        var section = document.querySelector('[data-activities]');
        var list = section.querySelector('[data-activity-list]');
        var template = section.querySelector('[data-activity-template]');
        var count = section.querySelector('[data-activity-count]');
        var empty = section.querySelector('[data-activity-empty]');
        var nextIndex = list.querySelectorAll('[data-activity-row]').length;

        function refresh() {
            var rows = list.querySelectorAll('[data-activity-row]');

            rows.forEach(function (row, position) {
                row.querySelector('[data-activity-number]').textContent = position + 1;
            });

            count.textContent = rows.length + (rows.length === 1 ? ' row' : ' rows');
            empty.classList.toggle('d-none', rows.length > 0);
        }

        section.querySelector('[data-activity-add]').addEventListener('click', function () {
            var holder = document.createElement('div');
            holder.innerHTML = template.innerHTML.replace(/__INDEX__/g, nextIndex++);

            var row = holder.firstElementChild;
            list.appendChild(row);

            if (window.feather) {
                feather.replace();
            }

            refresh();
            row.querySelector('input[type="text"]').focus();
        });

        list.addEventListener('click', function (event) {
            var button = event.target.closest('[data-activity-remove]');

            if (button) {
                button.closest('[data-activity-row]').remove();
                refresh();
                section.querySelector('[data-activity-add]').focus();
            }
        });

        refresh();
    })();
</script>
