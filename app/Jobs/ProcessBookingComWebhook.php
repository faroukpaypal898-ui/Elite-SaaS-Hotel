<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Webhook;
use App\Handlers\Webhooks\BookingComWebhookHandler;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessBookingComWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Webhook $webhook;
    
    // Explicitly run on the 'webhooks' queue
    public $queue = 'webhooks';

    /**
     * Create a new job instance.
     */
    public function __construct(Webhook $webhook)
    {
        $this->webhook = $webhook;
    }

    /**
     * Execute the job.
     */
    public function handle(BookingComWebhookHandler $handler): void
    {
        $startTime = microtime(true);

        try {
            // Processing logic
            $handler->handle($this->webhook);

            $executionTimeMs = (int) round((microtime(true) - $startTime) * 1000);

            $this->webhook->update([
                'status' => 'processed',
                'error_message' => null,
                'processed_at' => now(),
                'processing_time_ms' => $executionTimeMs,
            ]);

        } catch (Throwable $e) {
            $executionTimeMs = (int) round((microtime(true) - $startTime) * 1000);
            
            $this->webhook->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'processing_time_ms' => $executionTimeMs,
            ]);

            Log::error("Job failed for Webhook #{$this->webhook->id}: " . $e->getMessage());
            
            throw $e;
        }
    }
}
