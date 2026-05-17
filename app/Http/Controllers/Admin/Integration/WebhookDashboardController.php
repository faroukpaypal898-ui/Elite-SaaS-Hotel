<?php

namespace App\Http\Controllers\Admin\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Webhook;
use App\Models\IntegrationAudit;
use App\Jobs\ProcessBookingComWebhook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebhookDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Webhook::latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('source')) {
            $query->where('source', $request->source);
        }

        $webhooks = $query->paginate(15);

        // Metrics (calculated within HotelScope context automatically)
        $metrics = [
            'total' => Webhook::count(),
            'success_rate' => Webhook::count() > 0 
                ? round((Webhook::where('status', 'processed')->count() / Webhook::count()) * 100, 1) 
                : 0,
            'avg_latency' => round(Webhook::whereNotNull('processing_time_ms')->avg('processing_time_ms') ?? 0),
            'failed_count' => Webhook::where('status', 'failed')->count(),
        ];

        return view('admin.integrations.webhooks.index', compact('webhooks', 'metrics'));
    }

    public function show(Webhook $webhook)
    {
        $audits = IntegrationAudit::where('webhook_id', $webhook->id)
            ->with('user')
            ->latest()
            ->get();

        return view('admin.integrations.webhooks.show', compact('webhook', 'audits'));
    }

    public function retry(Webhook $webhook)
    {
        // 1. Audit Trail
        IntegrationAudit::create([
            'webhook_id' => $webhook->id,
            'user_id' => Auth::id(),
            'action' => 'manual_retry',
            'result' => 'Pending Re-execution',
        ]);

        // 2. Reset Status
        $webhook->update([
            'status' => 'pending',
            'retries' => 0,
        ]);

        // 3. Re-dispatch (Determine Job by source)
        if ($webhook->source === 'booking.com') {
            ProcessBookingComWebhook::dispatch($webhook)->onQueue('webhooks');
        }

        return redirect()->back()->with('success', 'Webhook re-dispatched successfully.');
    }
}
