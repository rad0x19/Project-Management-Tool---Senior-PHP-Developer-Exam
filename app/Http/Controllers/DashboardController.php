<?php

/**
 * Dashboard Controller
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $cacheKey = "dashboard_data_user_{$user->id}";
        
        // Cache dashboard data for 5 minutes
        $dashboardData = cache()->remember($cacheKey, 300, function () use ($user) {
            // Get user's recent projects
            $recentProjects = Project::forUser($user)
                ->with(['tasks' => function ($query) {
                    $query->select('id', 'project_id', 'status');
                }])
                ->latest()
                ->take(5)
                ->get();

            // Get user's recent tasks
            $recentTasks = Task::forUser($user)
                ->with(['project:id,title', 'assignedUser:id,name'])
                ->latest()
                ->take(10)
                ->get();

            // Get overdue tasks (optimized with index)
            $overdueTasks = Task::forUser($user)
                ->with(['project:id,title'])
                ->where('due_date', '<', now()->startOfDay())
                ->where('status', '!=', 'done')
                ->get();

            // Get statistics with optimized queries
            $stats = [
                'total_projects' => Project::forUser($user)->count(),
                'total_tasks' => Task::forUser($user)->count(),
                'completed_tasks' => Task::forUser($user)->where('status', 'done')->count(),
                'in_progress_tasks' => Task::forUser($user)->where('status', 'in_progress')->count(),
                'overdue_tasks' => $overdueTasks->count(),
            ];

            return compact('recentProjects', 'recentTasks', 'overdueTasks', 'stats');
        });

        return view('dashboard', $dashboardData);
    }
}