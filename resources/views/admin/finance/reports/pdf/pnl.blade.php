<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Profit & Loss Statement') }}</title>
    {{ __('<style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #1e293b; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #64748b; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f8fafc; text-align: left; padding: 10px; border-bottom: 2px solid #e2e8f0; font-size: 12px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
        .total-row { background: #f1f5f9; font-weight: bold; }
        .net-income { background: #1e293b; color: white; padding: 15px; margin-top: 20px; text-align: right; }
        .net-income h2 { margin: 0; font-size: 18px; }
        .footer { margin-top: 50px; border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 10px; color: #94a3b8; text-align: center; }
        .signatures { margin-top: 50px; }
        .signatures table { border: none; }
        .signatures td { border: none; text-align: center; }
        .sign-line { border-top: 1px solid #ccc; width: 150px; margin: 0 auto 5px auto; }
    </style>') }}
</head>
<body>
    <div class="header">
        <h1>{{ __('Profit & Loss Statement') }}</h1>
        <p>{{ branch_or_hotel('name') }}</p>
        <p>Period: {{ $startDate }} to {{ $endDate }}</p>
    </div>

    <h3>{{ __('Operating Income') }}</h3>
    <table>
        <thead>
            <tr>
                <th>{{ __('Description') }}</th>
                <th style="text-align: right;">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['income'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['amount'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>{{ __('Total Revenue') }}</td>
                <td style="text-align: right;">{{ number_format($data['income']->sum('amount'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h3>{{ __('Operating Expenses') }}</h3>
    <table>
        <thead>
            <tr>
                <th>{{ __('Description') }}</th>
                <th style="text-align: right;">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['expenses'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['amount'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>{{ __('Total Expenses') }}</td>
                <td style="text-align: right;">{{ number_format($data['expenses']->sum('amount'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    @php
        $netIncome = $data['income']->sum('amount') - $data['expenses']->sum('amount');
    @endphp
    <div class="net-income">
        <p style="margin: 0; font-size: 10px; opacity: 0.7;">{{ __('NET INCOME (PROFIT/LOSS)') }}</p>
        <h2>{{ branch_or_hotel('currency', 'USD') }} {{ number_format($netIncome, 2) }}</h2>
    </div>

    <div class="signatures">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="sign-line"></div>
                    {{ __('Financial Controller') }}
                </td>
                <td>
                    <div class="sign-line"></div>
                    {{ __('General Manager') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }} | Elite Hotel SaaS Financial Module
    </div>
</body>
</html>
