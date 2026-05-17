<x-mail::message>
# Booking Confirmation

Dear {{ $booking->user->name ?? 'Guest' }},

Your booking at **{{ $booking->hotel->name ?? 'Our Hotel' }}** has been confirmed. 
Here are the details of your stay:

**Booking Reference:** {{ $booking->booking_number }}

<x-mail::panel>
**Check-in:** {{ \Carbon\Carbon::parse($booking->check_in)->format('F j, Y') }}  
**Check-out:** {{ \Carbon\Carbon::parse($booking->check_out)->format('F j, Y') }}  
**Room:** {{ $booking->variant->name ?? 'Standard Room' }}  
**Total Amount:** {{ $booking->currency_code }} {{ number_format($booking->total_amount, 2) }}
</x-mail::panel>

We look forward to welcoming you!

<x-mail::button :url="url('/guest/bookings/' . $booking->id)">
View Booking Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
