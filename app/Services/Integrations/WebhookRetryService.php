<?php

namespace App\Services\Integrations;

use App\Models\Webhook;
use Illuminate\Support\Facades\Log;

class WebhookRetryService
{
    /**
     * Retry failed webhooks up to a certain maximum.
     *
     * @param int $maxRetries
     */
    public function retryFailed(int $maxRetries = 3): void
    {
        $failedWebhooks = Webhook::withoutGlobalScopes()
            ->where('status', 'failed')
            ->where('retries', '<', $maxRetries)
            ->get();

        foreach ($failedWebhooks as $webhook) {
            $webhook->increment('retries');
            $webhook->update(['status' => 'pending']);
            
            // Re-dispatch logic based on source
            $jobClass = $this->determineJobClass($webhook->source);
            
            if ($jobClass && class_exists($jobClass)) {
                // Exponential Backoff Strategy: 2, 4, 8, 16... minutes
                $delayMinutes = pow(2, $webhook->retries);
                
                $jobClass::dispatch($webhook)
                    ->onQueue('webhooks')
                    ->delay(now()->addMinutes($delayMinutes));

                Log::info("Re-dispatched webhook {$webhook->reference_id} (Retry {$webhook->retries}) with {$delayMinutes}min delay.");
            } else {
                Log::error("Cannot retry webhook {$webhook->reference_id}: Job class unknown.");
            }
        }
    }

    protected function determineJobClass(string $source): ?string
    {
        return match ($source) {
            'booking.com' => \App\Jobs\ProcessBookingComWebhook::class,
            // Add other sources here as needed
            default => null,
        };
    }
}
