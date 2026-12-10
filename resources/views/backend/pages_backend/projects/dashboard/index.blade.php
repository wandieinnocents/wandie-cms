@extends('backend.layouts_backend.master2')

@section('title')
    Projects Dashboard
@endsection

@section('extra_styles')
    <style>
        .dashboard-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .metric-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .metric-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .metric-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .metric-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .metric-card.danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .progress-ring-circle {
            transition: stroke-dasharray 0.3s ease;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .trend-up {
            color: #28a745;
        }

        .trend-down {
            color: #dc3545;
        }

        .project-item {
            border-left: 4px solid #007bff;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 0 10px 10px 0;
        }

        .priority-high {
            border-left-color: #dc3545;
        }

        .priority-medium {
            border-left-color: #ffc107;
        }

        .priority-low {
            border-left-color: #28a745;
        }
    </style>
@endsection

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Projects Dashboard</h4>
            <p class="text-muted">Comprehensive overview of all project activities and analytics</p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('project-create')
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Add Project
            </a>
            @endcan
            <a href="{{ route('projects.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="list"></i>
                All Projects
            </a>
        </div>
    </div>
    <hr>

    {{-- Key Metrics Cards --}}
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body metric-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $totalProjects }}</div>
                            <div class="stat-label">Total Projects</div>
                        </div>
                        <div class="icon-lg">
                            <i data-feather="folder" class="text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body metric-card success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $completedProjects }}</div>
                            <div class="stat-label">Completed</div>
                        </div>
                        <div class="icon-lg">
                            <i data-feather="check-circle" class="text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body metric-card warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $inProgressProjects }}</div>
                            <div class="stat-label">In Progress</div>
                        </div>
                        <div class="icon-lg">
                            <i data-feather="clock" class="text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body metric-card danger">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $overdueProjects }}</div>
                            <div class="stat-label">Overdue</div>
                        </div>
                        <div class="icon-lg">
                            <i data-feather="alert-triangle" class="text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Financial Overview --}}
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Total Project Value</h6>
                            <h3 class="text-primary">UGX {{ number_format($totalProjectValue) }}</h3>
                        </div>
                        <div class="icon-lg text-primary">
                            <i data-feather="dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Total Revenue</h6>
                            <h3 class="text-success">UGX {{ number_format($totalRevenue) }}</h3>
                        </div>
                        <div class="icon-lg text-success">
                            <i data-feather="credit-card"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Total Costs</h6>
                            <h3 class="text-warning">UGX {{ number_format($totalCosts) }}</h3>
                        </div>
                        <div class="icon-lg text-warning">
                            <i data-feather="trending-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Net Profit</h6>
                            <h3 class="text-info">UGX {{ number_format($netProfit) }}</h3>
                            <small class="text-muted">Margin: {{ number_format($profitMargin, 1) }}%</small>
                        </div>
                        <div class="icon-lg text-info">
                            <i data-feather="trending-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment & Staff Analytics --}}
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Payment Deposits</h6>
                            <h3 class="text-primary">UGX {{ number_format($totalPaymentDeposits) }}</h3>
                        </div>
                        <div class="icon-lg text-primary">
                            <i data-feather="download"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Staff Payments</h6>
                            <h3 class="text-success">UGX {{ number_format($totalStaffPayments) }}</h3>
                        </div>
                        <div class="icon-lg text-success">
                            <i data-feather="users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Staff Budgets</h6>
                            <h3 class="text-warning">UGX {{ number_format($totalStaffPaymentBudgets) }}</h3>
                        </div>
                        <div class="icon-lg text-warning">
                            <i data-feather="dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">On-Time Completion</h6>
                            <h3 class="text-info">{{ number_format($onTimeCompletionRate, 1) }}%</h3>
                            <small class="text-muted">{{ $projectsCompletedOnTime }}/{{ $completedProjects }}
                                projects</small>
                        </div>
                        <div class="icon-lg text-info">
                            <i data-feather="clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts and Analytics --}}
    <div class="row">
        {{-- Project Status Chart --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Project Status Distribution</h6>
                    <div class="chart-container">
                        <canvas id="projectStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monthly Trends Chart --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Monthly Project Trends</h6>
                    <div class="chart-container">
                        <canvas id="monthlyTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Task Analytics --}}
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Total Tasks</h6>
                            <h3 class="text-primary">{{ $totalTasks }}</h3>
                        </div>
                        <div class="icon-lg text-primary">
                            <i data-feather="list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Completed Tasks</h6>
                            <h3 class="text-success">{{ $completedTasks }}</h3>
                        </div>
                        <div class="icon-lg text-success">
                            <i data-feather="check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-muted">Overdue Tasks</h6>
                            <h3 class="text-danger">{{ $overdueTasks }}</h3>
                        </div>
                        <div class="icon-lg text-danger">
                            <i data-feather="alert-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Projects and Top Performers --}}
    <div class="row">
        {{-- Recent Projects --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Recent Projects</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project Name</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentProjects as $project)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <div
                                                        class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                                        <i data-feather="folder" class="text-white"
                                                            style="width: 16px; height: 16px;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                    <small class="text-muted">{{ $project->client->first_name ?? '' }}
                                                        {{ $project->client->last_name ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($project->completed)
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-warning">In Progress</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width: {{ $project->completion_progress }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $project->completion_progress }}%</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Performing Projects --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Top Performing Projects</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project Name</th>
                                    <th>Profit</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($topPerformingProjects as $project)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <div
                                                        class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center">
                                                        <i data-feather="trending-up" class="text-white"
                                                            style="width: 16px; height: 16px;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                    <small class="text-muted">{{ $project->client->first_name ?? '' }}
                                                        {{ $project->client->last_name ?? '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-success fw-bold">UGX
                                                {{ number_format($project->project_profit) }}</span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: {{ $project->completion_progress }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $project->completion_progress }}%</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Upcoming Deadlines --}}
    @if ($upcomingDeadlines->count() > 0)
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <h6 class="card-title">Upcoming Deadlines (Next 30 Days)</h6>
                        <div class="row">
                            @foreach ($upcomingDeadlines as $project)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="project-item">
                                        <h6 class="mb-1">{{ $project->project_name }}</h6>
                                        <p class="text-muted mb-1">{{ $project->client->first_name ?? '' }}
                                            {{ $project->client->last_name ?? '' }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">Due:
                                                {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}</small>
                                            <span class="badge bg-warning">{{ $project->completion_progress }}%</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Financial Trends Chart --}}
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Monthly Financial Trends</h6>
                    <div class="chart-container">
                        <canvas id="financialTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribution Charts --}}
    <div class="row">
        {{-- Category Distribution --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Projects by Category</h6>
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Branch Distribution --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Projects by Branch</h6>
                    <div class="chart-container">
                        <canvas id="branchChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Expense Analytics --}}
    <div class="row">
        {{-- Expense Categories --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Expense Categories</h6>
                    <div class="chart-container">
                        <canvas id="expenseCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Task Categories --}}
        <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="card-title">Task Categories</h6>
                    <div class="chart-container">
                        <canvas id="taskCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Risk Analysis --}}
    @if ($highRiskProjects->count() > 0 || $budgetVarianceProjects->count() > 0)
        <div class="row">
            {{-- High Risk Projects --}}
            @if ($highRiskProjects->count() > 0)
                <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6 class="card-title text-danger">High Risk Projects</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Project Name</th>
                                            <th>Progress</th>
                                            <th>Days Left</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($highRiskProjects as $project)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2">
                                                            <div
                                                                class="avatar-sm bg-danger rounded-circle d-flex align-items-center justify-content-center">
                                                                <i data-feather="alert-triangle" class="text-white"
                                                                    style="width: 16px; height: 16px;"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                            <small
                                                                class="text-muted">{{ $project->client->first_name ?? '' }}
                                                                {{ $project->client->last_name ?? '' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-danger" role="progressbar"
                                                            style="width: {{ $project->completion_progress }}%"></div>
                                                    </div>
                                                    <small class="text-muted">{{ $project->completion_progress }}%</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-danger">
                                                        {{ \Carbon\Carbon::parse($project->end_date)->diffInDays(now()) }}
                                                        days
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Budget Variance Projects --}}
            @if ($budgetVarianceProjects->count() > 0)
                <div class="col-xl-6 col-lg-6 grid-margin stretch-card">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6 class="card-title text-warning">Budget Variance Projects</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Project Name</th>
                                            <th>Budget</th>
                                            <th>Variance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($budgetVarianceProjects as $project)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2">
                                                            <div
                                                                class="avatar-sm bg-warning rounded-circle d-flex align-items-center justify-content-center">
                                                                <i data-feather="alert-circle" class="text-white"
                                                                    style="width: 16px; height: 16px;"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                            <small
                                                                class="text-muted">{{ $project->client->first_name ?? '' }}
                                                                {{ $project->client->last_name ?? '' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-muted">UGX
                                                        {{ number_format($project->project_full_amount) }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-warning fw-bold">
                                                        UGX {{ number_format($project->budget_variance) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endsection

@section('extra_scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Project Status Chart
        const projectStatusCtx = document.getElementById('projectStatusChart').getContext('2d');
        new Chart(projectStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Overdue'],
                datasets: [{
                    data: [{{ $completedProjects }}, {{ $inProgressProjects }}, {{ $overdueProjects }}],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Monthly Trends Chart
        const monthlyTrendsCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        new Chart(monthlyTrendsCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyProjectTrends, 'month')) !!},
                datasets: [{
                    label: 'Projects Created',
                    data: {!! json_encode(array_column($monthlyProjectTrends, 'created')) !!},
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Projects Completed',
                    data: {!! json_encode(array_column($monthlyProjectTrends, 'completed')) !!},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Category Distribution Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($categoryDistribution->toArray())) !!},
                datasets: [{
                    label: 'Projects',
                    data: {!! json_encode(array_values($categoryDistribution->toArray())) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.8)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Branch Distribution Chart
        const branchCtx = document.getElementById('branchChart').getContext('2d');
        new Chart(branchCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($branchDistribution->toArray())) !!},
                datasets: [{
                    label: 'Projects',
                    data: {!! json_encode(array_values($branchDistribution->toArray())) !!},
                    backgroundColor: 'rgba(255, 99, 132, 0.8)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Financial Trends Chart
        const financialTrendsCtx = document.getElementById('financialTrendsChart').getContext('2d');
        new Chart(financialTrendsCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyFinancialTrends, 'month')) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode(array_column($monthlyFinancialTrends, 'revenue')) !!},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Expenses',
                    data: {!! json_encode(array_column($monthlyFinancialTrends, 'expenses')) !!},
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Staff Payments',
                    data: {!! json_encode(array_column($monthlyFinancialTrends, 'staff_payments')) !!},
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Expense Category Chart
        const expenseCategoryCtx = document.getElementById('expenseCategoryChart').getContext('2d');
        new Chart(expenseCategoryCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($expenseCategoryTotals->toArray())) !!},
                datasets: [{
                    data: {!! json_encode(array_values($expenseCategoryTotals->toArray())) !!},
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Task Category Chart
        const taskCategoryCtx = document.getElementById('taskCategoryChart').getContext('2d');
        new Chart(taskCategoryCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($taskCategoryDistribution->toArray())) !!},
                datasets: [{
                    label: 'Tasks',
                    data: {!! json_encode(array_values($taskCategoryDistribution->toArray())) !!},
                    backgroundColor: 'rgba(75, 192, 192, 0.8)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
