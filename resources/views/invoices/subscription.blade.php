<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #334155; margin: 0; padding: 0; font-size: 14px; line-height: 1.5; }
        .container { padding: 40px; }
        .header { border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 30px; }
        .flex { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo { font-size: 24px; font-weight: 800; color: #4f46e5; letter-spacing: -1px; }
        .invoice-title { font-size: 28px; font-weight: 900; text-transform: uppercase; color: #1e293b; margin: 0; }
        .text-right { text-align: right; }
        .mb-10 { margin-bottom: 40px; }
        .section-title { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8fafc; text-align: left; padding: 12px; font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 12px; border-bottom: 1px solid #f1f5f9; }
        .total-box { margin-top: 30px; background: #4f46e5; color: white; padding: 20px; border-radius: 12px; text-align: right; }
        .total-label { font-size: 12px; font-weight: 600; opacity: 0.8; }
        .total-amount { font-size: 24px; font-weight: 900; }
        .footer { margin-top: 50px; text-align: center; color: #94a3b8; font-size: 11px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 10px; font-weight: 800; text-transform: uppercase; }
        .badge-paid { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div style="float: left;">
                <div class="logo">ELITE SAAS</div>
                <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Hotel Management Revolution</p>
            </div>
            <div style="float: right;" class="text-right">
                <h1 class="invoice-title">Invoice</h1>
                <p style="font-weight: 700; color: #4f46e5; margin: 5px 0;">#{{ $invoice->invoice_number }}</p>
                <div class="badge badge-paid">Paid</div>
            </div>
            <div style="clear: both;"></div>
        </div>

        <div class="mb-10" style="overflow: hidden;">
            <div style="float: left; width: 50%;">
                <div class="section-title">Bill To</div>
                <div style="font-weight: 800; font-size: 16px; color: #1e293b;">{{ $hotel->name }}</div>
                <div style="color: #64748b;">
                    Attn: {{ $user->name }}<br>
                    {{ $hotel->address ?? 'No address provided' }}<br>
                    {{ $hotel->city ?? '' }} {{ $hotel->country ?? '' }}
                </div>
            </div>
            <div style="float: right; width: 40%;" class="text-right">
                <div class="section-title">Invoice Details</div>
                <div style="color: #64748b;">
                    Date: <strong>{{ $invoice->invoice_date->format('M d, Y') }}</strong><br>
                    Frequency: <strong>Monthly</strong><br>
                    Payment Method: <strong>Card / Platform Balance</strong>
                </div>
            </div>
            <div style="clear: both;"></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: 700; color: #1e293b;">{{ $plan->name }} Subscription</div>
                        <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Access to all elite features for one month.</div>
                    </td>
                    <td class="text-right">1</td>
                    <td class="text-right">${{ number_format($plan->price_monthly, 2) }}</td>
                    <td class="text-right">${{ number_format($plan->price_monthly, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            <span class="total-label">Grand Total (USD)</span><br>
            <span class="total-amount">${{ number_format($invoice->amount / 100, 2) }}</span>
        </div>

        <div class="footer">
            <p>Thank you for choosing Elite SaaS. We are proud to power {{ $hotel->name }}.</p>
            <p style="margin-top: 10px;">&copy; {{ date('Y') }} Elite SaaS Platform. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
