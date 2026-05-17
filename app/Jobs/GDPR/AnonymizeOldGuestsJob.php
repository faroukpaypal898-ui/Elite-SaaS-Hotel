<?php

namespace App\Jobs\GDPR;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Booking;
use Carbon\Carbon;

class AnonymizeOldGuestsJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        // Anonymize guest data for bookings older than 3 years
        $threshold = Carbon::now()->subYears(3);

        Booking::where('check_out', '<', $threshold)
            ->whereNotNull('customer_id')
            ->chunk(100, function ($bookings) {
                foreach ($bookings as $booking) {
                    $customer = $booking->customer;
                    if ($customer) {
                        $customer->update([
                            'name' => 'Anonymized Guest',
                            'email' => 'anon-' . $customer->id . '@elitehotel.internal',
                            'phone' => '0000000000',
                            'address' => 'Anonymized',
                            'is_anonymized' => true,
                        ]);
                    }
                }
            });
    }
}
