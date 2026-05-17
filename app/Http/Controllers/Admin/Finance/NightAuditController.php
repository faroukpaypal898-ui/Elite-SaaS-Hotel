<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NightAuditLog;
use App\Models\Hotel;
use App\Services\NightAuditService;
use Carbon\Carbon;

class NightAuditController extends Controller
{
    public function index()
    {
        $this->authorize('manage finance');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $logs = NightAuditLog::with('runBy')
            ->where('hotel_id', $hotelId)
            ->latest('audit_date')
            ->paginate(15);
            
        // Check if today's audit has already been run
        $today = now()->format('Y-m-d');
        $todayAudit = NightAuditLog::where('hotel_id', $hotelId)
            ->whereDate('audit_date', $today)
            ->where('status', 'completed')
            ->first();

        return view('admin.finance.night-audit.index', compact('logs', 'todayAudit', 'today'));
    }

    public function run(Request $request, NightAuditService $auditService)
    {
        $this->authorize('manage finance');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $hotel = Hotel::findOrFail($hotelId);
        
        $date = now()->format('Y-m-d');
        
        // Prevent double running
        $existing = NightAuditLog::where('hotel_id', $hotelId)
            ->whereDate('audit_date', $date)
            ->where('status', 'completed')
            ->first();
            
        if ($existing) {
            return back()->with('error', "Night Audit for {$date} has already been completed.");
        }

        try {
            $summary = $auditService->run($hotel, $date);
            return back()->with('success', "Night Audit completed successfully. Revenue Posted: $" . number_format($summary['revenue_posted'] ?? 0, 2));
        } catch (\Exception $e) {
            \Log::error("Night Audit Failed: " . $e->getMessage());
            return back()->with('error', "Night Audit failed to complete. Please check the system logs.");
        }
    }
}
