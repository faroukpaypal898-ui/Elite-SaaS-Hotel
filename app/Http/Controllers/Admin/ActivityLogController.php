<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs for the current hotel.
     */
    public function index(Request $request)
    {
        // HotelScope handles the tenant filtering automatically
        $query = ActivityLog::with('user')
            ->search($request->search)
            ->latest('id');

        if ($request->has('export')) {
            $logs = $query->get();
            $csvData = "ID,User,Action,Subject,IP Address,Date\n";
            foreach ($logs as $log) {
                $userName = $log->user ? $log->user->name : 'System';
                $subject = $log->subject_type ? class_basename($log->subject_type) . " ({$log->subject_id})" : 'N/A';
                $csvData .= "{$log->id},{$userName},{$log->action},{$subject},{$log->ip_address},{$log->created_at}\n";
            }
            return response($csvData)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="activity_logs.csv"');
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.activity-log.index', compact('logs'));
    }
}
