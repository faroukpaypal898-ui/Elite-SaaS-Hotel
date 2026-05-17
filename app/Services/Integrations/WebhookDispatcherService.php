<?php

namespace App\Services\Integrations;

use App\Models\Webhook;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebhookDispatcherService
{
    /**
     * Dispatch an incoming webhook to the system securely and idempotently.
     *
     * @param string $source
     * @param string $eventType
     * @param array $payload
     * @param string $referenceId
     * @param int|null $hotelId
     * @param string $jobClass
     * @return Webhook|null
     */
    public function dispatch(
        string $source,
        string $eventType,
        array $payload,
        string $referenceId,
        ?int $hotelId,
        string $jobClass
    ): ?Webhook {
        try {
            // Save webhook log. DB unique constraint on [source, reference_id] ensures idempotency.
            $webhook = Webhook::create([
                'hotel_id' => $hotelId,
                'source' => $source,
                'event_type' => $eventType,
                'payload' => $payload,
                'reference_id' => $referenceId,
                'status' => 'pending',
                'retries' => 0,
            ]);

            // Dispatch Job
            if (class_exists($jobClass)) {
                $jobClass::dispatch($webhook)->onQueue('webhooks');
            } else {
                throw new \Exception("Job class {$jobClass} does not exist.");
            }

            return $webhook;

        } catch (\Illuminate\Database\QueryException $e) {
            // Error code 23000 indicates a unique constraint violation.
            if ($e->getCode() === '23000') {
                Log::info("Webhook idempotency hit for reference: {$referenceId}");
                return Webhook::withoutGlobalScopes()->where('reference_id', $referenceId)->where('source', $source)->first();
            }
            Log::error("Database error while dispatching webhook {$referenceId}: " . $e->getMessage());
            return null;
        } catch (Throwable $e) {
            Log::error("Failed to dispatch webhook {$referenceId}: " . $e->getMessage());
            return null;
        }
    }
}
