<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuditLogController extends Controller
{
    /**
     * List all audit logs (Admin only)
     */
    public function index()
    {
        $logs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return Inertia::render('Admin/AuditLogs/Index', ['logs' => $logs]);
    }

    /**
     * Show audit log details
     */
    public function show(AuditLog $log)
    {
        $log->load('user');
        return Inertia::render('Admin/AuditLogs/Show', ['log' => $log]);
    }
}
