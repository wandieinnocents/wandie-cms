@extends('backend.layouts_backend.master2')

@section('title')
    Projects
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">Projects</h4>
        </div>
    </div>

    <div class="row">
        @if (is_module_active(17))
            @if (Auth::user()->can('projects-dashboard'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="layout"></i> Overview</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('projects.dashboard'), 'label' => 'Projects Dashboard', 'icon' => 'bar-chart-2'])
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('project-category-create') || Auth::user()->can('project-category-list'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="folder"></i> Project Categories</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @if (Auth::user()->can('project-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_categories/create', 'label' => 'Add Project Category', 'icon' => 'plus'])
                                @endif
                                @if (Auth::user()->can('project-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_categories', 'label' => 'View Project Categories', 'icon' => 'list'])
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('project-task-category-create') || Auth::user()->can('project-task-category-list'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="check-square"></i> Project Tasks / Activities</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @if (Auth::user()->can('project-task-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_task_categories/create', 'label' => 'Add Task Category', 'icon' => 'plus'])
                                @endif
                                @if (Auth::user()->can('project-task-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_task_categories', 'label' => 'View Task Categories', 'icon' => 'list'])
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('project-expense-category-create') || Auth::user()->can('project-expense-category-list'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="dollar-sign"></i> Project Expenses</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @if (Auth::user()->can('project-expense-category-create'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_expense_categories/create', 'label' => 'Add Expense Category', 'icon' => 'plus'])
                                @endif
                                @if (Auth::user()->can('project-expense-category-list'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/project_expense_categories', 'label' => 'View Expense Categories', 'icon' => 'list'])
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('project-create') || Auth::user()->can('project-list'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="briefcase"></i> Projects</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @if (Auth::user()->can('project-create'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/projects/create', 'label' => 'Add Project', 'icon' => 'plus'])
                                @endif
                                @if (Auth::user()->can('project-list'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/projects', 'label' => 'View Projects', 'icon' => 'list'])
                                    @include('backend.pages_backend.menu.partials.link', ['href' => route('projects.mine'), 'label' => 'My Projects', 'icon' => 'user'])
                                    @include('backend.pages_backend.menu.partials.link', ['href' => route('project_tasks.index'), 'label' => 'Project Tasks', 'icon' => 'check-square'])
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('project-status-manage') || Auth::user()->can('project-manage-settings'))
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="link-icon" data-feather="settings"></i> Project Configuration</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row g-2">
                                @if (Auth::user()->can('project-status-manage'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => route('statuses.index'), 'label' => 'Manage Statuses', 'icon' => 'list'])
                                @endif
                                @if (Auth::user()->can('project-manage-settings'))
                                    @include('backend.pages_backend.menu.partials.link', ['href' => route('general_settings.create').'#project_settings_tab', 'label' => 'Project Settings', 'icon' => 'sliders'])
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection

@section('extra_styles')
<style>
    .hover-shadow { transition: all 0.2s ease; cursor: pointer; }
    .hover-shadow:hover { box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important; transform: translateY(-1px); }
    .card-header h6 { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; }
</style>
@endsection

@section('extra_scripts')
<script>if (typeof feather !== 'undefined') { feather.replace(); }</script>
@endsection
