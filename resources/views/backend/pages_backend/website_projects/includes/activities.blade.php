<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="card-title mb-0">Project Activities</h6>
            @if ($record->activities->isNotEmpty())
                <span class="activity-count">{{ $record->activities->count() }} {{ \Illuminate\Support\Str::plural('activity', $record->activities->count()) }}</span>
            @endif
        </div>

        @if ($record->activities->isEmpty())
            <div class="activity-none">
                <i data-feather="list" aria-hidden="true"></i>
                <p class="mb-0">This project has no activities yet.</p>
            </div>
        @else
            <ol class="activity-timeline">
                @foreach ($record->activities as $activity)
                    <li class="activity-timeline-item">
                        <span class="activity-timeline-dot" aria-hidden="true">{{ $loop->iteration }}</span>
                        <div class="activity-timeline-body">
                            <div class="activity-timeline-heading">
                                <h6 class="mb-0">{{ $activity->title }}</h6>
                                @if ($activity->activity_date)
                                    <time class="activity-timeline-date" datetime="{{ $activity->activity_date->format('Y-m-d') }}">
                                        <i data-feather="calendar" aria-hidden="true"></i>
                                        {{ $activity->activity_date->format('d M Y') }}
                                    </time>
                                @endif
                            </div>
                            @if ($activity->description)
                                <p class="activity-timeline-text">{!! nl2br(e($activity->description)) !!}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</div>
