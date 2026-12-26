<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'totalEmployees' => Employee::count(),
            'totalDepartments' => Department::count(),
            'totalProjects' => Project::count(),
            'totalTasks' => Task::count(),
            'pendingTasks' => Task::where('status', '!=', TaskStatus::Done)->count(),
            'recentActivities' => ActivityLog::with('user', 'subject')
                ->unless($user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
                ->latest()
                ->take(8)
                ->get(),
            'recentEmployees' => Employee::with('department')->latest()->take(5)->get(),
            'recentProjects' => Project::latest()->take(5)->get(),
            'tasksByStatus' => Task::query()
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }
}
