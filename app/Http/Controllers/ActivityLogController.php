<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()->latest();

        // Filter pengguna
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter jenis aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter modul
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter tanggal awal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->paginate(15)->withQueryString();

        $users = ActivityLog::query()
            ->select('user_id', 'user_name', 'user_role')
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_name', 'user_role')
            ->orderBy('user_name')
            ->get();

        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $modules = ActivityLog::query()
            ->select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        return view('activity-logs.index', compact(
            'activities',
            'users',
            'actions',
            'modules'
        ));
    }
}