<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')
            ->when(request('action'), function ($q) {
                $q->where('action', request('action'));
            })
            ->when(request('user'), function ($q) {
                $q->where('user_id', request('user'));
            })
            ->latest()
            ->paginate(20);
        $users = \App\Models\User::where('is_active', true)->get();
        return view('activity-logs.index', compact('logs', 'users'));
    }
}
