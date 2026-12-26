<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * List all recorded activity log entries.
     */
    public function index(): View
    {
        return view('activity-logs.index', [
            'logs' => ActivityLog::with('user', 'subject')
                ->latest()
                ->paginate(20),
        ]);
    }
}
