<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query();

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by module
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by user
        if ($request->filled('user_name')) {
            $query->where('user_name', 'like', '%' . $request->user_name . '%');
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(50);

        $data = [
            'title' => 'Log Aktivitas',
            'menuAdminLog' => 'active',
            'logs' => $logs,
            'actions' => ['create', 'update', 'delete', 'view', 'login', 'logout'],
            'modules' => ['alat', 'kategori', 'pengguna', 'peminjaman', 'pengembalian'],
        ];

        return view('admin.log-aktivitas.index', $data);
    }

    public function show($id)
    {
        $log = ActivityLog::findOrFail($id);

        $data = [
            'title' => 'Detail Log Aktivitas',
            'menuAdminLog' => 'active',
            'log' => $log,
        ];

        return view('admin.log-aktivitas.show', $data);
    }

    public function export(Request $request)
    {
        $query = ActivityLog::query();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderBy('created_at', 'desc')->get();

        $filename = 'log-aktivitas-' . date('Y-m-d-H-i-s') . '.csv';
        $headers = array(
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0",
        );

        $columns = array('ID', 'User', 'Aksi', 'Module', 'Deskripsi', 'IP Address', 'Waktu');

        $callback = function () use ($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                fputcsv($file, array(
                    $log->id,
                    $log->user_name,
                    $log->action,
                    $log->module,
                    $log->description,
                    $log->ip_address,
                    $log->created_at->format('Y-m-d H:i:s'),
                ));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
