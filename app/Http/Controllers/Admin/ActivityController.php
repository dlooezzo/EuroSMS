<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::query()
            ->with('user')
            ->when($request->search, fn ($query) => $query->where('action', 'like', "%{$request->search}%"))
            ->when($request->module, fn ($query) => $query->where('subject_type', 'like', "%{$request->module}%"))
            ->when($request->action, fn ($query) => $query->where('action', $request->action))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity', compact('logs'));
    }
}
