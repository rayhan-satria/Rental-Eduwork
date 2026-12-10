<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    // Hanya ada halaman daftar. Sengaja tidak ada edit dan hapus.
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $logs = ActivityLog::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('description', 'like', '%' . $q . '%')
                    ->orWhere('user_name', 'like', '%' . $q . '%');
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity-logs.index', compact('logs', 'q'));
    }
}
