<?php

namespace App\Http\Controllers\Api\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Integrations\WebhookDispatcherService;
use App\Jobs\ProcessBookingComWebhook;
use Illuminate\Support\Facades\Log;

class BookingComWebhookController extends Controller
{
    protected WebhookDispatcherService $dispatcher;

    public function __construct(WebhookDispatcherService $dispatcher)
    {
        $this->dispatcher = $dispatcher;
    }

    public function handle(Request $request): JsonResponse
    {
        // 1. Resolve Tenant (Resolved & Injected by VerifyWebhookSignature Middleware)
        $hotelId = $request->input('hotel_id'); 
        
        $payload = $request->all();
        
        // 2. Extract Event Details
        // Booking.com payloads have distinct identifiers
        $referenceId = $payload['reservation_id'] ?? uniqid('bk_');
        $eventType = $payload['status'] ?? 'unknown'; // e.g., 'created', 'modified', 'cancelled'

        // 3. Dispatch to System (Async logging & queued processing)
        $webhook = $this->dispatcher->dispatch(
            source: 'booking.com',
            eventType: $eventType,
            payload: $payload,
            referenceId: $referenceId,
            hotelId: $hotelId,
            jobClass: ProcessBookingComWebhook::class
        );

        if (!$webhook) {
            // Dispatcher failed (e.g. DB error), return 500 so Booking.com retries later
            return response()->json(['error' => 'Internal Server Error'], 500);
        }

        // 4. Return 202 Accepted immediately so Booking.com doesn't timeout
        return response()->json([
            'status' => 'accepted',
            'message' => 'Webhook received and queued for processing.'
        ], 202);
    }
}
