<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('billing.invoice') }} #{{ $booking->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 16px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid {{ $hotel->primary_color ?? '#C9A96E' }};
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .logo {
            height: 60px;
        }
        .company-info {
            text-align: right;
        }
        .invoice-details {
            margin-bottom: 40px;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            background: #f8f9fa;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #eee;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .totals {
            text-align: right;
            margin-top: 20px;
        }
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: {{ $hotel->primary_color ?? '#C9A96E' }};
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <div>
                @if($hotel->logo)
                    <img src="{{ public_path($hotel->logo) }}" class="logo">
                @else
                    <h2>{{ $hotel->name }}</h2>
                @endif
            </div>
            <div class="company-info">
                <strong>{{ $hotel->name }}</strong><br>
                {{ $hotel->address }}<br>
                {{ $hotel->city }}, {{ $hotel->country }}<br>
                {{ $hotel->phone }}
            </div>
        </div>

        <div class="invoice-details">
            <h1 style="color: {{ $hotel->primary_color ?? '#C9A96E' }}">{{ __('billing.invoice') }}</h1>
            <div class="details-row">
                <span>{{ __('billing.invoice_no') }}:</span>
                <strong>INV-{{ $booking->id }}-{{ date('Y') }}</strong>
            </div>
            <div class="details-row">
                <span>{{ __('common.date') }}:</span>
                <strong>{{ date('d M Y') }}</strong>
            </div>
            <div class="details-row">
                <span>{{ __('billing.customer') }}:</span>
                <strong>{{ $booking->user->name ?? $booking->customer_name }}</strong>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th colspan="4" style="background: {{ $hotel->primary_color ?? '#C9A96E' }}; color: white;">{{ __('billing.room_charges') ?? 'Room Charges' }}</th>
                </tr>
                <tr>
                    <th>{{ __('billing.description') }}</th>
                    <th>{{ __('billing.date_item') }}</th>
                    <th>{{ __('billing.rate') }}</th>
                    <th>{{ __('billing.amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $isDetailed = $booking->price_breakdown && is_array($booking->price_breakdown) && isset($booking->price_breakdown[0]) && is_array($booking->price_breakdown[0]);
                    $roomTotal = 0;
                @endphp

                @if($isDetailed)
                    @foreach($booking->price_breakdown as $night)
                        @php $roomTotal += $night['final'] ?? 0; @endphp
                        <tr>
                            <td>{{ __('billing.room_night') }}</td>
                            <td>{{ $night['date'] ?? __('billing.not_available') }}</td>
                            <td>{{ $booking->currency_code }} {{ number_format($night['base'] ?? 0, 2) }}</td>
                            <td>{{ $booking->currency_code }} {{ number_format($night['final'] ?? 0, 2) }}</td>
                        </tr>
                        @if(!empty($night['rules']))
                            @foreach($night['rules'] as $rule)
                                <tr style="font-size: 11px; color: #666;">
                                    <td colspan="3" style="padding-left: 30px;">└─ {{ __('billing.applied') }}: {{ $rule['name'] ?? __('common.info') }}</td>
                                    <td>{{ ($rule['adjustment'] ?? 0) > 0 ? '+' : '' }}{{ number_format($rule['adjustment'] ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @endforeach
                @else
                    @php $roomTotal = $booking->total_amount; /* Fallback */ @endphp
                    <tr>
                        <td>{{ __('billing.room_booking') }}: {{ $booking->variant?->room?->name ?? __('billing.standard_room') }} ({{ $booking->source }})</td>
                        <td>{{ $booking->check_in }} to {{ $booking->check_out }}</td>
                        <td>-</td>
                        <td>{{ $booking->currency_code }} {{ number_format($booking->total_amount, 2) }}</td>
                    </tr>
                @endif
            </tbody>
            
            @if($booking->upsells->count() > 0)
            <thead>
                <tr>
                    <th colspan="4" style="background: {{ $hotel->primary_color ?? '#C9A96E' }}; color: white; margin-top: 20px;">{{ __('billing.additional_services') ?? 'Additional Services' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->upsells as $upsell)
                    <tr>
                        <td>
                            {{ $upsell->name }}
                            <div style="font-size: 10px; color: #777;">
                                @if($upsell->pricing_type == 'per_night')
                                    ({{ __('upsells.per_night') ?? 'Per Night' }})
                                @elseif($upsell->pricing_type == 'per_person')
                                    ({{ __('upsells.per_person') ?? 'Per Person' }})
                                @else
                                    ({{ __('upsells.once') ?? 'One Time' }})
                                @endif
                            </div>
                        </td>
                        <td>{{ __('billing.qty') }}: {{ $upsell->pivot->quantity }}</td>
                        <td>{{ $booking->currency_code }} {{ number_format($upsell->pivot->price_at_booking, 2) }}</td>
                        <td>{{ $booking->currency_code }} {{ number_format($upsell->pivot->price_at_booking * $upsell->pivot->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            @endif
            @if($booking->serviceRequests->where('actual_cost', '>', 0)->count() > 0)
            <thead>
                <tr>
                    <th colspan="4" style="background: {{ $hotel->primary_color ?? '#C9A96E' }}; color: white; margin-top: 20px;">{{ __('billing.extra_charges') ?? 'Extra Charges & Folio' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->serviceRequests->where('actual_cost', '>', 0) as $charge)
                    <tr>
                        <td>
                            {{ $charge->title }}
                            <div style="font-size: 10px; color: #777;">
                                {{ ucfirst($charge->type) }}
                            </div>
                        </td>
                        <td>{{ $charge->created_at->format('d M Y') }}</td>
                        <td>-</td>
                        <td>{{ $booking->currency_code }} {{ number_format($charge->actual_cost, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            @endif
        </table>

        <div class="totals">
            @php
                $upsellsTotal = $booking->upsells->sum(function($item) {
                    return $item->pivot->quantity * $item->pivot->price_at_booking;
                });
                $serviceTotal = $booking->serviceRequests->sum('actual_cost');
                
                // Grand Total = Room + Upsells + Services - Discount
                $grandTotal = $booking->total_amount + $serviceTotal;
                
                // Subtotal for display (before discount)
                $invoiceSubtotal = $grandTotal + $booking->discount_amount;
            @endphp

            <p>
                {{ __('billing.subtotal') }}: 
                <strong>{{ $booking->currency_code }} {{ number_format($invoiceSubtotal, 2) }}</strong>
            </p>

            @if($booking->discount_amount > 0)
                <p style="color: #ef4444;">
                    {{ __('billing.discount') ?? 'Discount' }}: 
                    -{{ $booking->currency_code }} {{ number_format($booking->discount_amount, 2) }}
                </p>
            @endif

            <p>{{ __('billing.tax') }} (0%): {{ $booking->currency_code }} 0.00</p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 10px 0;">
            <p class="total-amount">
                {{ __('billing.total_payable') }}: 
                {{ $booking->currency_code }} {{ number_format($grandTotal, 2) }}
            </p>
        </div>

        <div class="footer">
            {{ __('billing.thanks_choosing', ['hotel' => $hotel->name]) }}!<br>
            {{ __('billing.platform_invoice', ['platform' => $platform_branding['platform_site_name'] ?? 'Elite SaaS']) }}
        </div>
    </div>
</body>
</html>
