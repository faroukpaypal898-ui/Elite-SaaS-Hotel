<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\HotelChannelSetting;
use App\Models\RoomMapping;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Support\Facades\Log;

class BookingComWebhookController extends Controller
{
    /**
     * Handle incoming XML reservation requests from Booking.com.
     * This follows the standard Connectivity XML specification.
     */
    public function handle(Request $request)
    {
        $xmlContent = $request->getContent();
        Log::info("Booking.com Webhook Received: " . $xmlContent);

        try {
            $xml = simplexml_load_string($xmlContent);
            if (!$xml) {
                return $this->xmlResponse('Error', 'Invalid XML format');
            }

            // 1. Identify Hotel via channel_hotel_id
            $externalHotelId = (string) $xml->hotel_id;
            $setting = HotelChannelSetting::where('channel_hotel_id', $externalHotelId)
                ->where('is_connected', true)
                ->first();

            if (!$setting) {
                return $this->xmlResponse('Error', 'Hotel ID ' . $externalHotelId . ' not recognized or connected.');
            }

            // 2. Process Reservations
            $results = [];
            foreach ($xml->reservations->reservation as $res) {
                $externalRoomId = (string) $res->room_id;
                $mapping = RoomMapping::where('external_room_id', $externalRoomId)
                    ->where('hotel_id', $setting->hotel_id)
                    ->first();

                if (!$mapping) {
                    $results[] = "Room ID {$externalRoomId} not mapped.";
                    continue;
                }

                // Use the atomic service to prevent overbooking
                $booking = app(AvailabilityService::class)->lockAndBook(
                    $mapping->room_variant_id,
                    (string) $res->arrival_date,
                    (string) $res->departure_date,
                    function ($variant) use ($res, $setting) {
                        return Booking::create([
                            'booking_number'  => 'BCOM-' . (string) $res->id,
                            'hotel_id'        => $setting->hotel_id,
                            'user_id'         => User::where('role', 'Customer')->first()->id ?? 1, // Fallback to a system user
                            'room_variant_id' => $variant->id,
                            'check_in'        => (string) $res->arrival_date,
                            'check_out'       => (string) $res->departure_date,
                            'total_amount'    => (float) $res->total_price,
                            'base_amount'     => (float) $res->total_price,
                            'currency_code'   => (string) $res->currency_code ?? 'USD',
                            'status'          => 'confirmed',
                            'payment_status'  => 'paid',
                            'source'          => 'Booking.com',
                            'price_breakdown' => ['source' => 'Booking.com API']
                        ]);
                    }
                );

                if ($booking) {
                    $results[] = "Reservation {$res->id} ingested successfully.";
                } else {
                    $results[] = "Reservation {$res->id} failed: No availability.";
                }
            }

            return $this->xmlResponse('Success', implode(' ', $results));

        } catch (\Exception $e) {
            Log::error("Booking.com Webhook Error: " . $e->getMessage());
            return $this->xmlResponse('Error', 'Internal Server Error');
        }
    }

    private function xmlResponse($status, $message)
    {
        $xml = new \SimpleXMLElement('<response/>');
        $xml->addChild('status', $status);
        $xml->addChild('message', $message);
        
        return response($xml->asXML(), 200)->header('Content-Type', 'text/xml');
    }
}
