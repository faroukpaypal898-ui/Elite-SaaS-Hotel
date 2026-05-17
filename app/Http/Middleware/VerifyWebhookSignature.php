<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\WebhookToken;
use Illuminate\Support\Facades\Log;

class VerifyWebhookSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Resolve Tenant via Token
        $tokenStr = $request->query('token') ?? $request->header('X-Hotel-Token');

        if (!$tokenStr) {
            return response()->json(['error' => 'Missing security token'], 401);
        }

        // We use withoutGlobalScopes because we are searching across all hotels
        $webhookToken = WebhookToken::withoutGlobalScopes()
            ->where('token', $tokenStr)
            ->where('is_active', true)
            ->first();

        if (!$webhookToken) {
            return response()->json(['error' => 'Invalid or inactive token'], 401);
        }

        // 2. Verify Signature (HMAC SHA-256)
        $signature = $request->header('X-Booking-Signature');
        $secret = config('services.booking_com.webhook_secret');

        if ($signature && $secret) {
            $computedSignature = hash_hmac('sha256', $request->getContent(), $secret);
            if (!hash_equals($computedSignature, $signature)) {
                Log::warning("Invalid webhook signature for token: {$tokenStr}");
                return response()->json(['error' => 'Invalid signature'], 403);
            }
        }

        // 3. Inject resolved hotel_id into the request
        $request->merge(['hotel_id' => $webhookToken->hotel_id]);

        return $next($request);
    }
}
