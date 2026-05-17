<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Setting;

class InvoiceController extends Controller
{
    public function download(Booking $booking)
    {
        $booking->load(['serviceRequests', 'upsells', 'user', 'variant.room']);
        $hotel = $booking->hotel;
        
        // Fetch platform branding settings
        $platform_branding = Setting::withoutGlobalScope('tenant')
            ->whereNull('hotel_id')
            ->where('group', 'branding')
            ->get()
            ->pluck('value', 'key');

        $pdf = Pdf::loadView('admin.invoices.pdf', compact('booking', 'hotel', 'platform_branding'));
        
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Invoice-' . $booking->booking_number . '.pdf');
    }
}
