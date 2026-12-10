@extends('backend.layouts_backend.master2')

@section('title')
    Project Tasks
@endsection

@section('extra_styles')
    <style>
        .filter-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 26, 40, 0.08);
        }
        .filter-card .form-label {
            font-size: 0.76rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #6c7a89;
        }

        .kanban-scroll {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding: 0.25rem 0.25rem 1rem;
            align-items: flex-start;
        }
        .kanban-column {
            flex: 0 0 310px;
            width: 310px;
            background: #f4f6f9;
            border-radius: 12px;
            padding: 0.85rem;
            border-top: 4px solid var(--col-accent, #8a94a3);
        }
        .kanban-column-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.85rem;
            padding: 0 0.15rem;
        }
        .kanban-column-header .col-title {
            font-weight: 650;
            font-size: 0.88rem;
            color: #243448;
        }
        .kanban-column-header .col-count {
            background: #fff;
            border: 1px solid rgba(15, 26, 40, 0.08);
            color: #4a5568;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.15rem 0.55rem;
            border-radius: 20px;
        }

        .kanban-card {
            background: #fff;
            border-radius: 10px;
            padding: 0.9rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 26, 40, 0.08);
            border: 1px solid rgba(15, 26, 40, 0.04);
            transition: box-shadow 0.15s ease, transform 0.15s ease;
        }
        .kanban-card:hover {
            box-shadow: 0 6px 16px rgba(15, 26, 40, 0.12);
            transform: translateY(-2px);
        }
        .kanban-card .task-name {
            font-weight: 650;
            color: #1a2436;
            margin-bottom: 0.55rem;
            display: block;
            line-height: 1.3;
        }
        .kanban-card .task-project {
            font-size: 0.76rem;
            color: #8a94a3;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .kanban-card .task-meta-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-bottom: 0.5rem;
            font-size: 0.78rem;
        }
        .kanban-card .task-due {
            color: #6c7a89;
        }
        .kanban-card .task-overdue {
            color: #c0392b;
            font-weight: 650;
        }
        .kanban-card .task-assignees {
            display: flex;
            gap: 0.25rem;
            flex-wrap: wrap;
            margin-bottom: 0.6rem;
        }
        .avatar-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #dde7f3;
            color: #1a4f7a;
            font-size: 0.68rem;
            font-weight: 700;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px rgba(15, 26, 40, 0.06);
        }
        .kanban-card-actions {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            border-top: 1px solid rgba(15, 26, 40, 0.06);
            padding-top: 0.55rem;
            margin-top: 0.15rem;
        }
        .kanban-card-actions .status-move {
            font-size: 0.75rem;
            padding-top: 0.2rem;
            padding-bottom: 0.2rem;
        }
        .kanban-icon-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #6c7a89;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease, color 0.15s ease;
            flex: 0 0 auto;
        }
        .kanban-icon-btn:hover { background: #eef1f6; color: #1a2436; }
        .kanban-icon-btn.danger:hover { background: #fbe6e6; color: #c0392b; }

        .kanban-empty {
            text-align: center;
            color: #a3adba;
            font-size: 0.8rem;
            padding: 1.25rem 0.5rem;
            border: 1px dashed rgba(15, 26, 40, 0.12);
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-0"> Project Tasks</h4>
            <div class="text-muted" style="font-size:0.85rem;">All tasks across your projects, grouped by status.</div>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.index') }}">
                    <button type="button" class="btn btn-outline-secondary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                        All Projects
                    </button>
                </a>
            @endif
            @if (Auth::user()->can('project-task-create'))
                <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0" data-bs-toggle="modal"
                    data-bs-target="#addTaskModal">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Task
                </button>
            @endif
        </div>
    </div>
    <hr>

    {{-- alerts --}}
    @if (session('messagesave'))
        <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            {{ session('messagesave') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('messageupdate'))
        <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            {{ session('messageupdate') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('messagedelete'))
        <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
            {{ session('messagedelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- filter --}}
    <div class="card filter-card mb-3">
        <div class="card-body py-3">
            <form action="{{ route('project_tasks.index') }}" method="GET" id="taskFilterForm">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-2 align-items-end">
                    <div class="col">
                        <label class="form-label mb-1">Project</label>
                        <select name="project_id" class="form-select select_searchable">
                            <option value="">All Projects</option>
                            @foreach ($all_projects as $p)
                                <option value="{{ $p->id }}" @selected(($filters['project_id'] ?? null) == $p->id)>{{ $p->project_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label class="form-label mb-1">Assigned To</label>
                        <select name="assigned_to" class="form-select select_searchable">
                            <option value="">Anyone</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(($filters['assigned_to'] ?? null) == $user->id)>
                                    {{ $user->first_name }} {{ $user->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label class="form-label mb-1">Status</label>
                        <select name="status_id" class="form-select select_searchable">
                            <option value="">Any Status</option>
                            @foreach ($task_statuses as $s)
                                <option value="{{ $s->id }}" @selected(($filters['status_id'] ?? null) == $s->id)>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col" id="dates_group">
                        <label class="form-label mb-1">Due Date</label>
                        <select name="dates" id="dates" class="form-select select_searchable">
                            <option value="">Any Time</option>
                            <option value="today" @selected(($filters['dates'] ?? null) == 'today')>Today</option>
                            <option value="yesterday" @selected(($filters['dates'] ?? null) == 'yesterday')>Yesterday</option>
                            <option value="custom_date" @selected(($filters['dates'] ?? null) == 'custom_date')>Custom Date</option>
                            <option value="custom_date_range" @selected(($filters['dates'] ?? null) == 'custom_date_range')>Date Range</option>
                        </select>
                    </div>

                    <div class="col" id="custom_date_group" style="display: none;">
                        <label class="form-label mb-1">Custom Date</label>
                        <input type="date" name="custom_date" id="custom_date" class="form-control"
                            value="{{ $filters['custom_date'] ?? '' }}">
                    </div>

                    <div class="col" id="start_date_group" style="display: none;">
                        <label class="form-label mb-1">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control"
                            value="{{ $filters['start_date'] ?? '' }}">
                    </div>

                    <div class="col" id="end_date_group" style="display: none;">
                        <label class="form-label mb-1">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control"
                            value="{{ $filters['end_date'] ?? '' }}">
                    </div>

                    <div class="col d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="btn-icon-prepend" data-feather="filter"></i>
                            Apply Filters
                        </button>
                        @if (array_filter($filters))
                            <a href="{{ route('project_tasks.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    @php
        $statusColorMap = [
            'secondary' => '#8a94a3', 'success' => '#1d6b45', 'warning' => '#b5590f',
            'danger' => '#c0392b', 'info' => '#0d7a72', 'primary' => '#1a4f7a', 'dark' => '#1a2436',
        ];
    @endphp

    {{-- kanban board --}}
    <div class="kanban-scroll">
        @foreach ($task_statuses as $status)
            @php
                $column_tasks = $tasks_by_status->get($status->id, collect());
                $accent = $statusColorMap[$status->color] ?? '#8a94a3';
            @endphp
            <div class="kanban-column" style="--col-accent: {{ $accent }};">
                <div class="kanban-column-header">
                    <span class="col-title">{{ $status->name }}</span>
                    <span class="col-count">{{ $column_tasks->count() }}</span>
                </div>

                @forelse ($column_tasks as $task)
                    <div class="kanban-card">
                        <span class="task-name">{{ $task->project_task_name }}</span>
                        <div class="task-project">
                            <i data-feather="briefcase" style="width:12px;height:12px;"></i>
                            {{ $task->project->project_name ?? 'N/A' }}
                        </div>
                        <div class="task-meta-row">
                            {!! get_priority_badge($task->priority) ?? '' !!}
                            @if ($task->due_date)
                                @php $isOverdue = \Carbon\Carbon::parse($task->due_date)->isPast() && !$status->is_terminal; @endphp
                                <span class="{{ $isOverdue ? 'task-overdue' : 'task-due' }}">
                                    <i data-feather="{{ $isOverdue ? 'alert-circle' : 'calendar' }}" style="width:12px;height:12px;"></i>
                                    {{ short_date($task->due_date) }}
                                </span>
                            @endif
                        </div>
                        @if ($task->assignees->count())
                            <div class="task-assignees">
                                @foreach ($task->assignees as $assignee)
                                    <span class="avatar-chip" title="{{ $assignee->first_name }} {{ $assignee->last_name }}">
                                        {{ strtoupper(substr($assignee->first_name ?? '?', 0, 1)) }}{{ strtoupper(substr($assignee->last_name ?? '', 0, 1)) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="kanban-card-actions">
                            @if (Auth::user()->can('project-task-edit'))
                                <form action="{{ route('project_tasks.update_status', $task->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="redirect_query" value="{{ $redirect_query }}">
                                    <select name="status_id" class="form-select form-select-sm status-move" onchange="this.form.submit()">
                                        @foreach ($task_statuses as $moveStatus)
                                            <option value="{{ $moveStatus->id }}" @selected($moveStatus->id == $task->status_id)>
                                                Move to: {{ $moveStatus->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif

                            @if (Auth::user()->can('project-task-edit'))
                                <button type="button" class="kanban-icon-btn" data-bs-toggle="modal"
                                    data-bs-target="#editTaskModal{{ $task->id }}" title="Edit">
                                    <i data-feather="edit-2" style="width:14px;height:14px;"></i>
                                </button>
                            @endif

                            @if (Auth::user()->can('project-task-delete'))
                                <form action="{{ route('project_tasks.destroy', $task->id) }}" method="POST"
                                    class="js-swal-confirm" data-swal-title="Delete this task?"
                                    data-swal-text="{{ $task->project_task_name }} will be permanently removed.">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="redirect_query" value="{{ $redirect_query }}">
                                    <button type="submit" class="kanban-icon-btn danger" title="Delete">
                                        <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    {{-- edit task modal --}}
                    <div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Task</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                </div>
                                <form action="{{ route('project_tasks.update', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="redirect_query" value="{{ $redirect_query }}">
                                    <div class="modal-body">
                                        <div class="row row-cols-1 row-cols-md-2 g-2">
                                            <div class="col">
                                                <label class="form-label"> Project </label>
                                                <select name="project_id" class="form-select select_searchable" required>
                                                    @foreach ($all_projects as $p)
                                                        <option value="{{ $p->id }}" @selected($p->id == $task->project_id)>{{ $p->project_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label class="form-label"> Category </label>
                                                <select name="project_task_category_id" class="form-select select_searchable" required>
                                                    @foreach ($project_task_categories as $cat)
                                                        <option value="{{ $cat->id }}" @selected($cat->id == $task->project_task_category_id)>
                                                            {{ $cat->project_task_category_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label"> Task Name </label>
                                                <input type="text" name="project_task_name" class="form-control"
                                                    value="{{ $task->project_task_name }}" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label"> Assigned To </label>
                                                @php $current_assignee_ids = $task->assignees->pluck('id')->toArray(); @endphp
                                                <select name="assigned_to[]" class="form-select select_searchable" multiple>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" @selected(in_array($user->id, $current_assignee_ids))>
                                                            {{ $user->first_name }} {{ $user->last_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label class="form-label"> Start Date </label>
                                                <input type="date" name="start_date" class="form-control"
                                                    value="{{ carbon_date_format($task->start_date) ?? '' }}">
                                            </div>
                                            <div class="col">
                                                <label class="form-label"> Due Date </label>
                                                <input type="date" name="due_date" class="form-control"
                                                    value="{{ carbon_date_format($task->due_date) ?? '' }}">
                                            </div>
                                            <div class="col">
                                                <label class="form-label"> Priority </label>
                                                <select name="priority" class="form-select select_searchable" required>
                                                    <option value="1" @selected($task->priority == 1)>Low</option>
                                                    <option value="2" @selected($task->priority == 2)>Medium</option>
                                                    <option value="3" @selected($task->priority == 3)>High</option>
                                                    <option value="4" @selected($task->priority == 4)>Urgent</option>
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label class="form-label"> Status </label>
                                                <select name="status_id" class="form-select select_searchable">
                                                    @foreach ($task_statuses as $s)
                                                        <option value="{{ $s->id }}" @selected($s->id == $task->status_id)>{{ $s->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label"> Description </label>
                                                <textarea name="description" class="form-control">{{ $task->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update Task</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="kanban-empty">
                        <i data-feather="inbox" style="width:20px;height:20px;"></i>
                        <div class="mt-1">No tasks</div>
                    </div>
                @endforelse
            </div>
        @endforeach
    </div>

    {{-- add task modal --}}
    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <form action="{{ route('project_tasks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="redirect_query" value="{{ $redirect_query }}">
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-2">
                            <div class="col">
                                <label class="form-label"> Project </label>
                                <select name="project_id" class="form-select select_searchable" required>
                                    <option value=""> -- Select --</option>
                                    @foreach ($all_projects as $p)
                                        <option value="{{ $p->id }}" @selected($selected_project_id == $p->id)>{{ $p->project_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label"> Category </label>
                                <select name="project_task_category_id" class="form-select select_searchable" required>
                                    <option value=""> -- Select --</option>
                                    @foreach ($project_task_categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->project_task_category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label"> Task Name </label>
                                <input type="text" name="project_task_name" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label"> Assigned To </label>
                                <select name="assigned_to[]" class="form-select select_searchable" multiple>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label"> Start Date </label>
                                <input type="date" name="start_date" class="form-control" value="{{ $now }}">
                            </div>
                            <div class="col">
                                <label class="form-label"> Due Date </label>
                                <input type="date" name="due_date" class="form-control">
                            </div>
                            <div class="col">
                                <label class="form-label"> Priority </label>
                                <select name="priority" class="form-select select_searchable" required>
                                    <option value="1">Low</option>
                                    <option value="2" selected>Medium</option>
                                    <option value="3">High</option>
                                    <option value="4">Urgent</option>
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label"> Status </label>
                                <select name="status_id" class="form-select select_searchable">
                                    @foreach ($task_statuses as $s)
                                        <option value="{{ $s->id }}" @selected($s->is_default)>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label"> Description </label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Task</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    <script>if (typeof feather !== 'undefined') { feather.replace(); }</script>

    {{-- due date filter show/hide, mirroring the products search filter pattern --}}
    <script>
        $(document).ready(function() {
            function updateDateFilterGroups() {
                var selectedDate = $('#dates').val();
                $('#custom_date_group').hide();
                $('#start_date_group').hide();
                $('#end_date_group').hide();

                if (selectedDate === 'custom_date') {
                    $('#custom_date_group').show();
                } else if (selectedDate === 'custom_date_range') {
                    $('#start_date_group').show();
                    $('#end_date_group').show();
                }
            }

            $('#dates').on('change', updateDateFilterGroups);
            updateDateFilterGroups();
        });
    </script>
@endsection
