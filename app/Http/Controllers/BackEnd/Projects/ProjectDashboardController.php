<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectExpense;
use App\Models\ProjectTask;
use App\Models\ProjectPaymentDeposits;
use App\Models\ProjectStaffPayment;
use App\Models\ProjectStaffPaymentBudget;
use App\Models\User;
use App\Models\Client;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProjectDashboardController extends Controller
{
    public function projects_dashboard()
    {
        // Get all projects with relationships
        $projects = Project::with(['project_category', 'client', 'branch', 'project_manager'])->get();
        
        // Project Overview Analytics
        $totalProjects = $projects->count();
        $completedProjects = $projects->where('completed', 1)->count();
        $inProgressProjects = $projects->where('completed', 0)->count();
        $overdueProjects = $projects->where('end_date', '<', now())->where('completed', 0)->count();
        
        // Financial Analytics
        $totalProjectValue = $projects->sum('project_full_amount');
        $totalAmountPaid = $projects->sum('amount_paid');
        $totalBalance = $projects->sum('balance');
        $totalProjectProfit = $projects->sum('project_profit');
        
        // Get all project expenses
        $allProjectExpenses = ProjectExpense::with('project_expense_category')->get();
        $totalExpenses = $allProjectExpenses->sum('expense_amount');
        
        // Get all project tasks
        $allProjectTasks = ProjectTask::with('project_task_category')->get();
        $totalTasks = $allProjectTasks->count();
        $completedTasks = $allProjectTasks->where('status', 1)->whereNotNull('completed_at')->count();
        $overdueTasks = $allProjectTasks->where('due_date', '<', now())->whereNull('completed_at')->count();
        
        // Get all project payment deposits
        $allProjectPaymentDeposits = ProjectPaymentDeposits::all();
        $totalPaymentDeposits = $allProjectPaymentDeposits->sum('deposit_amount');
        
        // Get all project staff payments
        $allProjectStaffPayments = ProjectStaffPayment::all();
        $totalStaffPayments = $allProjectStaffPayments->sum('amount_paid');
        
        // Get all project staff payment budgets
        $allProjectStaffPaymentBudgets = ProjectStaffPaymentBudget::with('staff_member')->get();
        $totalStaffPaymentBudgets = $allProjectStaffPaymentBudgets->sum('allocated_amount');
        
        // Calculate average completion progress
        $averageCompletionProgress = $projects->avg('completion_progress');
        
        // Project Status Distribution
        $projectStatusDistribution = $projects->groupBy('project_status')->map->count();
        
        // Priority Distribution
        $priorityDistribution = $projects->groupBy('priority')->map->count();
        
        // Monthly Project Trends (last 12 months)
        $monthlyProjectTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyProjectTrends[] = [
                'month' => $month->format('M Y'),
                'created' => Project::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'completed' => Project::whereYear('completed_date', $month->year)
                    ->whereMonth('completed_date', $month->month)
                    ->count()
            ];
        }
        
        // Top Performing Projects (by profit)
        $topPerformingProjects = $projects->sortByDesc('project_profit')->take(5);
        
        // Recent Projects (last 5)
        $recentProjects = $projects->sortByDesc('created_at')->take(5);
        
        // Project Categories Distribution
        $categoryDistribution = $projects->groupBy('project_category.name')->map->count();
        
        // Branch Distribution
        $branchDistribution = $projects->groupBy('branch.branch_name')->map->count();
        
        // Client Distribution
        $clientDistribution = $projects->groupBy(function($project) {
            return $project->client->display_name;
        })->map->count();
        
        // Task Priority Distribution
        $taskPriorityDistribution = $allProjectTasks->groupBy('priority')->map->count();
        
        // Expense Categories Distribution
        $expenseCategoryDistribution = $allProjectExpenses->groupBy('project_expense_category.project_expense_category_name')->map->count();
        
        // Project Managers Performance
        $projectManagerPerformance = $projects->groupBy(function($project) {
            return $project->project_manager->first_name . ' ' . $project->project_manager->last_name;
        })->map(function($managerProjects) {
            return [
                'count' => $managerProjects->count(),
                'total_value' => $managerProjects->sum('project_full_amount'),
                'avg_completion' => $managerProjects->avg('completion_progress')
            ];
        });
        
        // Upcoming Deadlines (next 30 days)
        $upcomingDeadlines = $projects->where('end_date', '>=', now())
            ->where('end_date', '<=', now()->addDays(30))
            ->where('completed', 0)
            ->sortBy('end_date');
        
        // Overdue Tasks by Project
        $overdueTasksByProject = $allProjectTasks->where('due_date', '<', now())
            ->whereNull('completed_at')
            ->groupBy('project_id')
            ->map->count();
        
        // Payment Analytics
        $paymentMethodDistribution = $allProjectPaymentDeposits->groupBy('payment_method')->map->count();
        $recentPaymentDeposits = $allProjectPaymentDeposits->sortByDesc('payment_date')->take(5);
        
        // Staff Payment Analytics
        $staffPaymentDistribution = $allProjectStaffPayments->groupBy('staff_id')->map(function($payments) {
            return $payments->sum('amount_paid');
        });
        $topPaidStaff = $staffPaymentDistribution->sortDesc()->take(5);
        
        // Staff Budget Analytics
        $staffBudgetDistribution = $allProjectStaffPaymentBudgets->groupBy('staff_id')->map(function($budgets) {
            return $budgets->sum('allocated_amount');
        });
        
        // Financial Health Metrics
        $totalRevenue = $totalAmountPaid + $totalPaymentDeposits;
        $totalCosts = $totalExpenses + $totalStaffPayments;
        $netProfit = $totalRevenue - $totalCosts;
        $profitMargin = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;
        
        // Project Efficiency Metrics
        $averageProjectDuration = $projects->whereNotNull('start_date')->whereNotNull('end_date')
            ->map(function($project) {
                return \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date));
            })->avg();
        
        $projectsCompletedOnTime = $projects->where('completed', 1)
            ->where('completed_date', '<=', \DB::raw('end_date'))
            ->count();
        
        $onTimeCompletionRate = $completedProjects > 0 ? ($projectsCompletedOnTime / $completedProjects) * 100 : 0;
        
        // Expense Category Analytics
        $expenseCategoryTotals = $allProjectExpenses->groupBy('project_expense_category.project_expense_category_name')
            ->map(function($expenses) {
                return $expenses->sum('expense_amount');
            });
        
        // Task Category Analytics
        $taskCategoryDistribution = $allProjectTasks->groupBy('project_task_category.project_task_category_name')->map->count();
        
        // Monthly Financial Trends
        $monthlyFinancialTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyFinancialTrends[] = [
                'month' => $month->format('M Y'),
                'revenue' => $allProjectPaymentDeposits->where('payment_date', '>=', $month->startOfMonth())
                    ->where('payment_date', '<=', $month->endOfMonth())
                    ->sum('deposit_amount'),
                'expenses' => $allProjectExpenses->where('expense_date', '>=', $month->startOfMonth())
                    ->where('expense_date', '<=', $month->endOfMonth())
                    ->sum('expense_amount'),
                'staff_payments' => $allProjectStaffPayments->where('payment_date', '>=', $month->startOfMonth())
                    ->where('payment_date', '<=', $month->endOfMonth())
                    ->sum('amount_paid')
            ];
        }
        
        // Risk Analysis
        $highRiskProjects = $projects->where('completion_progress', '<', 30)
            ->where('end_date', '<', now()->addDays(30))
            ->where('completed', 0);
        
        $budgetVarianceProjects = $projects->filter(function($project) use ($allProjectExpenses) {
            $projectExpenses = $allProjectExpenses->where('project_id', $project->id)->sum('expense_amount');
            $budgetVariance = $projectExpenses - ($project->project_full_amount * 0.8); // 80% budget threshold
            return $budgetVariance > 0;
        })->map(function($project) use ($allProjectExpenses) {
            $projectExpenses = $allProjectExpenses->where('project_id', $project->id)->sum('expense_amount');
            $project->budget_variance = $projectExpenses - ($project->project_full_amount * 0.8);
            return $project;
        });
        
        return view('backend.pages_backend.projects.dashboard.index', compact(
            'projects',
            'totalProjects',
            'completedProjects',
            'inProgressProjects',
            'overdueProjects',
            'totalProjectValue',
            'totalAmountPaid',
            'totalBalance',
            'totalProjectProfit',
            'totalExpenses',
            'totalTasks',
            'completedTasks',
            'overdueTasks',
            'averageCompletionProgress',
            'projectStatusDistribution',
            'priorityDistribution',
            'monthlyProjectTrends',
            'topPerformingProjects',
            'recentProjects',
            'categoryDistribution',
            'branchDistribution',
            'clientDistribution',
            'taskPriorityDistribution',
            'expenseCategoryDistribution',
            'projectManagerPerformance',
            'upcomingDeadlines',
            'overdueTasksByProject',
            'totalPaymentDeposits',
            'totalStaffPayments',
            'totalStaffPaymentBudgets',
            'paymentMethodDistribution',
            'recentPaymentDeposits',
            'staffPaymentDistribution',
            'topPaidStaff',
            'staffBudgetDistribution',
            'totalRevenue',
            'totalCosts',
            'netProfit',
            'profitMargin',
            'averageProjectDuration',
            'projectsCompletedOnTime',
            'onTimeCompletionRate',
            'expenseCategoryTotals',
            'taskCategoryDistribution',
            'monthlyFinancialTrends',
            'highRiskProjects',
            'budgetVarianceProjects',
            'allProjectExpenses',
            'allProjectTasks',
            'allProjectPaymentDeposits',
            'allProjectStaffPayments',
            'allProjectStaffPaymentBudgets'
        ));
    }
}
