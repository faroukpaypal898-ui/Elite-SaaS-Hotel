<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with(['user', 'hotel'])
            ->search($request->search)
            ->latest('id')
            ->paginate(25)
            ->withQueryString();
        $hotels = \App\Models\Hotel::orderBy('name')->get();

        return view('admin.superadmin.activity-log.index', compact('logs', 'hotels'));
    }
}
