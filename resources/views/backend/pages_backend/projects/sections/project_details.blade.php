@php
    $timeline = $project->timeline_progress;
    $taskCompletion = $project->task_completion_progress;
    $daysElapsed = $project->start_date ? \Carbon\Carbon::parse($project->start_date)->diffInDays(now(), false) : null;
    $daysElapsed = $daysElapsed !== null ? max(0, (int) $daysElapsed) : null;
    $daysRemaining = $project->end_date ? (int) now()->diffInDays(\Carbon\Carbon::parse($project->end_date), false) : null;
@endphp

<div class="project-header-card card border-0 mb-3" style="background: linear-gradient(135deg, #0f2a4a 0%, #16406e 100%); color: #fff; border-radius: 14px;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                    <h3 class="mb-0" style="font-weight: 650;">{{ $project->project_name }}</h3>
                    @if ($project->project_code)
                        <span class="badge bg-light text-dark">{{ $project->project_code }}</span>
                    @endif
                </div>
                <div class="text-white-50" style="font-size:0.9rem;">
                    {{ $project->project_category->name ?? '' }} &middot; Managed by
                    {{ $project->project_manager->first_name ?? '' }} {{ $project->project_manager->last_name ?? '' }}
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                {!! get_dynamic_status_badge($project->status) !!}
                @if ($project->health_status)
                    {!! get_health_badge($project->health_status) !!}
                @endif
            </div>
        </div>

        <div class="row mt-4 g-3">
            <div class="col-6 col-md-3">
                <div class="text-white-50" style="font-size:0.78rem;">TIMELINE PROGRESS</div>
                <div class="fw-bold" style="font-size:1.15rem;">{{ $timeline !== null ? $timeline.'%' : 'N/A' }}</div>
                @if ($timeline !== null)
                    <div class="progress mt-1" style="height:6px; background-color: rgba(255,255,255,0.2);">
                        <div class="progress-bar bg-info" style="width: {{ $timeline }}%"></div>
                    </div>
                @endif
            </div>
            <div class="col-6 col-md-3">
                <div class="text-white-50" style="font-size:0.78rem;">TASK COMPLETION</div>
                <div class="fw-bold" style="font-size:1.15rem;">{{ $taskCompletion !== null ? $taskCompletion.'%' : 'No tasks yet' }}</div>
                @if ($taskCompletion !== null)
                    <div class="progress mt-1" style="height:6px; background-color: rgba(255,255,255,0.2);">
                        <div class="progress-bar bg-success" style="width: {{ $taskCompletion }}%"></div>
                    </div>
                @endif
            </div>
            <div class="col-6 col-md-3">
                <div class="text-white-50" style="font-size:0.78rem;">DAYS ELAPSED</div>
                <div class="fw-bold" style="font-size:1.15rem;">{{ $daysElapsed !== null ? $daysElapsed : 'N/A' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-white-50" style="font-size:0.78rem;">DAYS REMAINING</div>
                <div class="fw-bold" style="font-size:1.15rem;">
                    {{ $daysRemaining !== null ? ($daysRemaining >= 0 ? $daysRemaining : 'Overdue') : 'N/A' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Overview</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Category</span>
                        <span>{{ $project->project_category->name ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Branch</span>
                        <span>{{ $project->branch->branch_name ?? '' }}</span>
                    </li>
                    @if (is_project_client_enabled())
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Client</span>
                            <span>{{ $project->client->first_name ?? '' }} {{ $project->client->last_name ?? '' }}</span>
                        </li>
                    @endif
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Project Manager</span>
                        <span>{{ $project->project_manager->first_name ?? '' }} {{ $project->project_manager->last_name ?? '' }}</span>
                    </li>
                    <li class="list-group-item px-0">
                        <span class="text-muted d-block mb-1">Team Members</span>
                        @forelse ($project_staff_members as $staff_member)
                            <span class="badge bg-primary me-1 mb-1">{{ $staff_member->first_name ?? '' }} {{ $staff_member->last_name ?? '' }}</span>
                        @empty
                            <span class="text-muted">None assigned</span>
                        @endforelse
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-3">Schedule &amp; Financials</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Start Date</span>
                        <span>{{ short_date_time($project['start_date']) ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">End Date</span>
                        <span>{{ short_date_time($project['end_date']) ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Priority</span>
                        <span>{!! get_priority_badge($project['priority']) ?? '' !!}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Project Full Amount</span>
                        <span>{{ $project['project_full_amount'] ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Amount Paid</span>
                        <span>{{ $project['amount_paid'] ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Balance</span>
                        <span>{{ $project['balance'] ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Total Expenses</span>
                        <span>{{ $total_project_expenses_amount ?? '' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Completed</span>
                        <span>{!! get_yes_or_no_badge($project['completed']) ?? '' !!}</span>
                    </li>
                    @if ($project['completed_date'])
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Completed Date</span>
                            <span>{{ short_date_time($project['completed_date']) }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
