<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Menampilkan daftar jejak audit aktivitas sistem secara read-only.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $activity = trim((string) $request->query('activity', ''));

        $logsQuery = AuditLog::with('user')->orderByDesc('id');

        if ($search !== '') {
            $logsQuery->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhere('activity', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($activity !== '') {
            $logsQuery->where('activity', $activity);
        }

        $logs = $logsQuery->paginate(20)->withQueryString();

        $activityTypes = AuditLog::select('activity')
            ->distinct()
            ->orderBy('activity')
            ->pluck('activity');

        return view('admin.audit-logs.index', compact(
            'logs',
            'activityTypes',
            'search',
            'activity'
        ));
    }
}