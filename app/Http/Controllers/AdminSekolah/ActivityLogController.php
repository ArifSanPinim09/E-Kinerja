<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;

        $query = ActivityLog::with('user')
            ->where(function ($q) use ($sekolahId) {
                $q->whereHas('user', function ($subQ) use ($sekolahId) {
                    $subQ->where('sekolah_id', $sekolahId);
                })->orWhereNull('user_id');
            });

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get users for filter dropdown
        $users = \App\Models\User::where('sekolah_id', $sekolahId)
            ->orderBy('name')
            ->get();

        // Get unique actions for filter
        $actions = ActivityLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin-sekolah.activity-log.index', [
            'title' => 'Log Aktivitas',
            'logs' => $logs,
            'users' => $users,
            'actions' => $actions,
        ]);
    }
}
