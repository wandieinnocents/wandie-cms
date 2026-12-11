<?php

namespace App\Services\Admin\Projects;

use App\Models\Project;
use App\Models\ProjectExpense;
use App\Models\ProjectPaymentDeposits;
use App\Models\ProjectStaffPayment;
use App\Models\ProjectStaffPaymentBudget;
use App\Models\ProjectTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

/**
 * Projects > Analytics dashboard. Shared by the admin screen (ProjectDashboardController,
 * which renders data()) and GET /api/v1/admin/projects/dashboard (summary()).
 * Permission "projects-dashboard"; the API token needs "projects:read" or "admin:read".
 */
class ProjectDashboardService
{
    public const PERMISSION = 'projects-dashboard';

    /** Permission category (module) of the Projects section, as ProjectRecordService. */
    public const MODULE = 17;

    public function authorize(User $user): void
    {
        abort_unless(is_module_active(self::MODULE), 404);

        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can('projects:read') || $token->can('admin:read') || $token->can('reports:read');
        abort_unless($abilityOk, 403, 'This token may not read the projects dashboard.');
        abort_unless(Gate::forUser($user)->allows(self::PERMISSION), 403, 'You do not have permission to view the projects dashboard.');
    }

    /** Every figure, collection and list the admin dashboard view uses (same variable names). */
    public function data(): array
    {
        $projects = Project::with(['project_category', 'client', 'branch', 'project_manager'])->get();

        // Project overview
        $totalProjects = $projects->count();
        $completedProjects = $projects->where('completed', 1)->count();
        $inProgressProjects = $projects->where('completed', 0)->count();
        $overdueProjects = $projects->where('end_date', '<', now())->where('completed', 0)->count();

        // Finance
        $totalProjectValue = $projects->sum('project_full_amount');
        $totalAmountPaid = $projects->sum('amount_paid');
        $totalBalance = $projects->sum('balance');
        $totalProjectProfit = $projects->sum('project_profit');

        $allProjectExpenses = ProjectExpense::with('project_expense_category')->get();
        $totalExpenses = $allProjectExpenses->sum('expense_amount');

        $allProjectTasks = ProjectTask::with('project_task_category')->get();
        $totalTasks = $allProjectTasks->count();
        $completedTasks = $allProjectTasks->where('status', 1)->whereNotNull('completed_at')->count();
        $overdueTasks = $allProjectTasks->where('due_date', '<', now())->whereNull('completed_at')->count();

        $allProjectPaymentDeposits = ProjectPaymentDeposits::all();
        $totalPaymentDeposits = $allProjectPaymentDeposits->sum('deposit_amount');

        $allProjectStaffPayments = ProjectStaffPayment::all();
        $totalStaffPayments = $allProjectStaffPayments->sum('amount_paid');

        $allProjectStaffPaymentBudgets = ProjectStaffPaymentBudget::with('staff_member')->get();
        $totalStaffPaymentBudgets = $allProjectStaffPaymentBudgets->sum('allocated_amount');

        $averageCompletionProgress = $projects->avg('completion_progress');

        // Distributions
        $projectStatusDistribution = $projects->groupBy('project_status')->map->count();
        $priorityDistribution = $projects->groupBy('priority')->map->count();
        $categoryDistribution = $projects->groupBy('project_category.name')->map->count();
        $branchDistribution = $projects->groupBy('branch.branch_name')->map->count();
        $clientDistribution = $projects->groupBy(fn ($project) => $project->client?->display_name ?? 'No client')->map->count();
        $taskPriorityDistribution = $allProjectTasks->groupBy('priority')->map->count();
        $expenseCategoryDistribution = $allProjectExpenses->groupBy('project_expense_category.project_expense_category_name')->map->count();

        // Monthly project trends (last 12 months)
        $monthlyProjectTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyProjectTrends[] = [
                'month' => $month->format('M Y'),
                'created' => Project::whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->count(),
                'completed' => Project::whereYear('completed_date', $month->year)->whereMonth('completed_date', $month->month)->count(),
            ];
        }

        $topPerformingProjects = $projects->sortByDesc('project_profit')->take(5);
        $recentProjects = $projects->sortByDesc('created_at')->take(5);

        $projectManagerPerformance = $projects->groupBy(fn ($project) => $this->managerName($project))
            ->map(fn ($managerProjects) => [
                'count' => $managerProjects->count(),
                'total_value' => $managerProjects->sum('project_full_amount'),
                'avg_completion' => $managerProjects->avg('completion_progress'),
            ]);

        // Upcoming deadlines (next 30 days)
        $upcomingDeadlines = $projects->where('end_date', '>=', now())
            ->where('end_date', '<=', now()->addDays(30))
            ->where('completed', 0)
            ->sortBy('end_date');

        $overdueTasksByProject = $allProjectTasks->where('due_date', '<', now())
            ->whereNull('completed_at')
            ->groupBy('project_id')
            ->map->count();

        // Payments
        $paymentMethodDistribution = $allProjectPaymentDeposits->groupBy('payment_method')->map->count();
        $recentPaymentDeposits = $allProjectPaymentDeposits->sortByDesc('payment_date')->take(5);

        $staffPaymentDistribution = $allProjectStaffPayments->groupBy('staff_id')->map(fn ($payments) => $payments->sum('amount_paid'));
        $topPaidStaff = $staffPaymentDistribution->sortDesc()->take(5);
        $staffBudgetDistribution = $allProjectStaffPaymentBudgets->groupBy('staff_id')->map(fn ($budgets) => $budgets->sum('allocated_amount'));

        // Financial health
        $totalRevenue = $totalAmountPaid + $totalPaymentDeposits;
        $totalCosts = $totalExpenses + $totalStaffPayments;
        $netProfit = $totalRevenue - $totalCosts;
        $profitMargin = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;

        // Efficiency
        $averageProjectDuration = $projects->whereNotNull('start_date')->whereNotNull('end_date')
            ->map(fn ($project) => Carbon::parse($project->start_date)->diffInDays(Carbon::parse($project->end_date)))
            ->avg();

        $projectsCompletedOnTime = $projects->where('completed', 1)
            ->filter(fn ($project) => $project->completed_date && $project->end_date
                && Carbon::parse($project->completed_date)->startOfDay()->lte(Carbon::parse($project->end_date)->startOfDay()))
            ->count();
        $onTimeCompletionRate = $completedProjects > 0 ? ($projectsCompletedOnTime / $completedProjects) * 100 : 0;

        $expenseCategoryTotals = $allProjectExpenses->groupBy('project_expense_category.project_expense_category_name')
            ->map(fn ($expenses) => $expenses->sum('expense_amount'));
        $taskCategoryDistribution = $allProjectTasks->groupBy('project_task_category.project_task_category_name')->map->count();

        // Monthly financial trends
        $monthlyFinancialTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $inMonth = fn (Collection $rows, string $column) => $rows->filter(function ($row) use ($column, $start, $end) {
                return $row->{$column} && Carbon::parse($row->{$column})->between($start, $end);
            });
            $monthlyFinancialTrends[] = [
                'month' => $start->format('M Y'),
                'revenue' => $inMonth($allProjectPaymentDeposits, 'payment_date')->sum('deposit_amount'),
                'expenses' => $inMonth($allProjectExpenses, 'expense_date')->sum('expense_amount'),
                'staff_payments' => $inMonth($allProjectStaffPayments, 'payment_date')->sum('amount_paid'),
            ];
        }

        // Risk
        $highRiskProjects = $projects->where('completion_progress', '<', 30)
            ->where('end_date', '<', now()->addDays(30))
            ->where('completed', 0);

        $budgetVarianceProjects = $projects->filter(function ($project) use ($allProjectExpenses) {
            return $this->budgetVariance($project, $allProjectExpenses) > 0;
        })->map(function ($project) use ($allProjectExpenses) {
            $project->budget_variance = $this->budgetVariance($project, $allProjectExpenses);

            return $project;
        });

        return compact(
            'projects', 'totalProjects', 'completedProjects', 'inProgressProjects', 'overdueProjects',
            'totalProjectValue', 'totalAmountPaid', 'totalBalance', 'totalProjectProfit', 'totalExpenses',
            'totalTasks', 'completedTasks', 'overdueTasks', 'averageCompletionProgress',
            'projectStatusDistribution', 'priorityDistribution', 'monthlyProjectTrends', 'topPerformingProjects',
            'recentProjects', 'categoryDistribution', 'branchDistribution', 'clientDistribution',
            'taskPriorityDistribution', 'expenseCategoryDistribution', 'projectManagerPerformance',
            'upcomingDeadlines', 'overdueTasksByProject', 'totalPaymentDeposits', 'totalStaffPayments',
            'totalStaffPaymentBudgets', 'paymentMethodDistribution', 'recentPaymentDeposits',
            'staffPaymentDistribution', 'topPaidStaff', 'staffBudgetDistribution', 'totalRevenue', 'totalCosts',
            'netProfit', 'profitMargin', 'averageProjectDuration', 'projectsCompletedOnTime', 'onTimeCompletionRate',
            'expenseCategoryTotals', 'taskCategoryDistribution', 'monthlyFinancialTrends', 'highRiskProjects',
            'budgetVarianceProjects', 'allProjectExpenses', 'allProjectTasks', 'allProjectPaymentDeposits',
            'allProjectStaffPayments', 'allProjectStaffPaymentBudgets'
        );
    }

    /** The same dashboard as plain JSON for the API: figures, distributions, trends and short lists. */
    public function summary(): array
    {
        $d = $this->data();
        $staffNames = User::whereIn('id', $d['topPaidStaff']->keys()->merge($d['staffBudgetDistribution']->keys())->filter()->unique())
            ->get()->mapWithKeys(fn (User $u) => [$u->id => trim($u->first_name.' '.$u->last_name)]);
        $projectNames = $d['projects']->pluck('project_name', 'id');
        $amount = fn ($value) => round((float) $value, 2);
        $pairs = fn (Collection $c, string $key = 'label', string $value = 'count') => $c
            ->map(fn ($v, $k) => [$key => ($k === '' || $k === null) ? null : $k, $value => is_numeric($v) ? $v + 0 : $v])
            ->values()->all();

        return [
            'overview' => [
                'total_projects' => $d['totalProjects'],
                'completed' => $d['completedProjects'],
                'in_progress' => $d['inProgressProjects'],
                'overdue' => $d['overdueProjects'],
                'average_completion_progress' => $amount($d['averageCompletionProgress']),
                'average_duration_days' => $amount($d['averageProjectDuration']),
                'completed_on_time' => $d['projectsCompletedOnTime'],
                'on_time_completion_rate' => $amount($d['onTimeCompletionRate']),
            ],
            'tasks' => [
                'total' => $d['totalTasks'],
                'completed' => $d['completedTasks'],
                'overdue' => $d['overdueTasks'],
                'by_priority' => $pairs($d['taskPriorityDistribution'], 'priority'),
                'by_category' => $pairs($d['taskCategoryDistribution'], 'category'),
                'overdue_by_project' => $d['overdueTasksByProject']
                    ->map(fn ($count, $id) => ['project_id' => (int) $id, 'project_name' => $projectNames[$id] ?? null, 'count' => $count])
                    ->values()->all(),
            ],
            'finance' => [
                'project_value' => $amount($d['totalProjectValue']),
                'amount_paid' => $amount($d['totalAmountPaid']),
                'balance' => $amount($d['totalBalance']),
                'project_profit' => $amount($d['totalProjectProfit']),
                'expenses' => $amount($d['totalExpenses']),
                'payment_deposits' => $amount($d['totalPaymentDeposits']),
                'staff_payments' => $amount($d['totalStaffPayments']),
                'staff_payment_budgets' => $amount($d['totalStaffPaymentBudgets']),
                'revenue' => $amount($d['totalRevenue']),
                'costs' => $amount($d['totalCosts']),
                'net_profit' => $amount($d['netProfit']),
                'profit_margin' => $amount($d['profitMargin']),
            ],
            'distribution' => [
                'status' => $pairs($d['projectStatusDistribution'], 'status'),
                'priority' => $pairs($d['priorityDistribution'], 'priority'),
                'category' => $pairs($d['categoryDistribution'], 'category'),
                'branch' => $pairs($d['branchDistribution'], 'branch'),
                'client' => $pairs($d['clientDistribution'], 'client'),
                'expense_category' => $d['expenseCategoryDistribution']->map(fn ($count, $name) => [
                    'category' => $name === '' ? null : $name,
                    'count' => $count,
                    'total' => $amount($d['expenseCategoryTotals'][$name] ?? 0),
                ])->values()->all(),
                'payment_method' => $pairs($d['paymentMethodDistribution'], 'payment_method'),
            ],
            'trends' => [
                'projects' => $d['monthlyProjectTrends'],
                'finance' => collect($d['monthlyFinancialTrends'])->map(fn ($row) => [
                    'month' => $row['month'],
                    'revenue' => $amount($row['revenue']),
                    'expenses' => $amount($row['expenses']),
                    'staff_payments' => $amount($row['staff_payments']),
                ])->all(),
            ],
            'project_managers' => $d['projectManagerPerformance']->map(fn ($row, $name) => [
                'name' => $name,
                'projects' => $row['count'],
                'total_value' => $amount($row['total_value']),
                'average_completion' => $amount($row['avg_completion']),
            ])->values()->all(),
            'staff' => [
                'top_paid' => $d['topPaidStaff']->map(fn ($total, $id) => ['staff_id' => (int) $id, 'name' => $staffNames[$id] ?? null, 'amount_paid' => $amount($total)])->values()->all(),
                'budgets' => $d['staffBudgetDistribution']->map(fn ($total, $id) => ['staff_id' => (int) $id, 'name' => $staffNames[$id] ?? null, 'allocated' => $amount($total)])->values()->all(),
            ],
            'lists' => [
                'top_performing' => $d['topPerformingProjects']->map(fn ($p) => $this->projectRow($p))->values()->all(),
                'recent' => $d['recentProjects']->map(fn ($p) => $this->projectRow($p))->values()->all(),
                'upcoming_deadlines' => $d['upcomingDeadlines']->map(fn ($p) => $this->projectRow($p))->values()->all(),
                'high_risk' => $d['highRiskProjects']->map(fn ($p) => $this->projectRow($p))->values()->all(),
                'over_budget' => $d['budgetVarianceProjects']->map(fn ($p) => $this->projectRow($p) + ['budget_variance' => $amount($p->budget_variance)])->values()->all(),
                'recent_payment_deposits' => $d['recentPaymentDeposits']->map(fn ($deposit) => [
                    'id' => $deposit->id,
                    'project_id' => $deposit->project_id,
                    'project_name' => $projectNames[$deposit->project_id] ?? null,
                    'amount' => $amount($deposit->deposit_amount),
                    'payment_method' => $deposit->payment_method,
                    'payment_date' => $this->date($deposit->payment_date),
                ])->values()->all(),
            ],
            'generated_at' => now()->toIso8601String(),
        ];
    }

    private function projectRow(Project $project): array
    {
        return [
            'id' => $project->id,
            'name' => $project->project_name,
            'category' => $project->project_category?->name,
            'client' => $project->client?->display_name,
            'branch' => $project->branch?->branch_name,
            'manager' => $project->project_manager ? $this->managerName($project) : null,
            'priority' => $project->priority,
            'status' => $project->project_status,
            'completion_progress' => (float) $project->completion_progress,
            'completed' => (bool) $project->completed,
            'project_full_amount' => round((float) $project->project_full_amount, 2),
            'amount_paid' => round((float) $project->amount_paid, 2),
            'balance' => round((float) $project->balance, 2),
            'project_profit' => round((float) $project->project_profit, 2),
            'start_date' => $this->date($project->start_date),
            'end_date' => $this->date($project->end_date),
        ];
    }

    private function managerName(Project $project): string
    {
        $manager = $project->project_manager;

        return $manager ? trim($manager->first_name.' '.$manager->last_name) : 'No manager';
    }

    private function budgetVariance(Project $project, Collection $expenses): float
    {
        return $expenses->where('project_id', $project->id)->sum('expense_amount') - ($project->project_full_amount * 0.8); // 80% budget threshold
    }

    private function date($value): ?string
    {
        return $value ? Carbon::parse($value)->toDateString() : null;
    }
}
