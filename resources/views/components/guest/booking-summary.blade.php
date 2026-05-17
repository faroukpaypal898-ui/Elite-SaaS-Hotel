@props([
    'booking' => null,
    'room' => null,
    'checkIn' => null,
    'checkOut' => null,
    'guests' => 1,
    'nights' => null,
    'pricePerNight' => null,
    'subtotal' => null,
    'taxes' => 0,
    'fees' => 0,
    'discount' => 0,
    'total' => null,
    'currency' => null,
    'addons' => [],
    'sticky' => true,
])

@php
    // Derive from booking if passed
    if ($booking) {
        $room          ??= $booking->room ?? null;
        $checkIn       ??= $booking->check_in_date ?? null;
        $checkOut      ??= $booking->check_out_date ?? null;
        $guests        = $booking->guests_count ?? $guests;
        $pricePerNight ??= $booking->price_per_night ?? null;
        $subtotal      ??= $booking->subtotal ?? null;
        $taxes         = $booking->tax_amount ?? $taxes;
        $fees          = $booking->fees_amount ?? $fees;
        $discount      = $booking->discount_amount ?? $discount;
        $total         ??= $booking->total_amount ?? null;
        $currency      ??= $booking->currency ?? null;
    }

    $currency ??= optional(current_branch() ?? null)->currency
        ?? optional(app()->bound('tenant') ? app('tenant') : null)->currency
        ?? config('app.currency', 'USD');

    if ($checkIn && $checkOut) {
        try {
            $in  = \Carbon\Carbon::parse($checkIn);
            $out = \Carbon\Carbon::parse($checkOut);
            $nights ??= max(1, $in->diffInDays($out));
        } catch (\Throwable $e) {
            $nights ??= 1;
        }
    }

    if ($subtotal === null && $pricePerNight !== null && $nights !== null) {
        $subtotal = $pricePerNight * $nights;
    }
    if ($total === null) {
        $total = ($subtotal ?? 0) + ($taxes ?? 0) + ($fees ?? 0) - ($discount ?? 0);
    }

    $fmt = fn($n) => number_format((float) $n, 2);
@endphp

<aside {{ $attributes->merge(['class' => ($sticky ? 'lg:sticky lg:top-24 ' : '') . 'bg-white rounded-2xl shadow-lg border border-gray-100 p-6 space-y-5']) }}>
    <h3 class="text-xl font-bold text-gray-900" style="font-family: var(--font-heading, inherit);">
        {{ __('frontend.booking_summary') }}
    </h3>

    @if($room)
        <div class="flex gap-3 items-start">
            @if(!empty($room->primary_image_url ?? $room->image ?? null))
                <img src="{{ $room->primary_image_url ?? $room->image }}"
                     alt="{{ $room->name }}"
                     class="w-20 h-20 rounded-lg object-cover flex-shrink-0">
            @endif
            <div class="min-w-0">
                <div class="font-semibold text-gray-900 truncate">{{ $room->name }}</div>
                @if(!empty($room->room_type))
                    <div class="text-sm text-gray-500">{{ $room->room_type }}</div>
                @endif
            </div>
        </div>
    @endif

    <div class="border-t border-gray-100 pt-4 space-y-3 text-sm">
        @if($checkIn && $checkOut)
            <div class="flex justify-between">
                <span class="text-gray-500">{{ __('frontend.check_in') }}</span>
                <span class="font-medium">{{ \Carbon\Carbon::parse($checkIn)->isoFormat('ddd, D MMM YYYY') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">{{ __('frontend.check_out') }}</span>
                <span class="font-medium">{{ \Carbon\Carbon::parse($checkOut)->isoFormat('ddd, D MMM YYYY') }}</span>
            </div>
        @endif

        @if($nights)
            <div class="flex justify-between">
                <span class="text-gray-500">{{ __('frontend.nights') }}</span>
                <span class="font-medium">{{ $nights }}</span>
            </div>
        @endif

        <div class="flex justify-between">
            <span class="text-gray-500">{{ __('frontend.guests') }}</span>
            <span class="font-medium">{{ $guests }}</span>
        </div>
    </div>

    <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
        @if($pricePerNight && $nights)
            <div class="flex justify-between">
                <span>{{ $currency }} {{ $fmt($pricePerNight) }} × {{ $nights }}</span>
                <span>{{ $currency }} {{ $fmt($subtotal) }}</span>
            </div>
        @elseif($subtotal !== null)
            <div class="flex justify-between">
                <span>{{ __('frontend.subtotal') }}</span>
                <span>{{ $currency }} {{ $fmt($subtotal) }}</span>
            </div>
        @endif

        @foreach($addons as $addon)
            <div class="flex justify-between text-gray-600">
                <span>+ {{ $addon['name'] ?? '' }}</span>
                <span>{{ $currency }} {{ $fmt($addon['price'] ?? 0) }}</span>
            </div>
        @endforeach

        @if($taxes > 0)
            <div class="flex justify-between text-gray-600">
                <span>{{ __('frontend.taxes') }}</span>
                <span>{{ $currency }} {{ $fmt($taxes) }}</span>
            </div>
        @endif

        @if($fees > 0)
            <div class="flex justify-between text-gray-600">
                <span>{{ __('frontend.fees') }}</span>
                <span>{{ $currency }} {{ $fmt($fees) }}</span>
            </div>
        @endif

        @if($discount > 0)
            <div class="flex justify-between text-emerald-600">
                <span>{{ __('frontend.discount') }}</span>
                <span>− {{ $currency }} {{ $fmt($discount) }}</span>
            </div>
        @endif
    </div>

    <div class="border-t-2 border-gray-900 pt-4 flex justify-between items-baseline">
        <span class="text-lg font-bold text-gray-900">{{ __('frontend.total') }}</span>
        <span class="text-2xl font-bold text-[var(--primary-color)]">{{ $currency }} {{ $fmt($total) }}</span>
    </div>

    {{ $slot ?? '' }}
</aside>
