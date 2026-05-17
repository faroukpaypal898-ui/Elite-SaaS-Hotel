<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Financial Executive Summary') }}</title>
    {{ __('<style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .kpi-grid { width: 100%; margin-bottom: 30px; }
        .kpi-card { background: #f8fafc; padding: 20px; border: 1px solid #e2e8f0; text-align: center; width: 45%; display: inline-block; margin: 2%; vertical-align: top; }
        .kpi-value { font-size: 24px; font-weight: bold; color: #1e293b; margin-top: 5px; }
        .kpi-label { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f1f5f9; text-align: left; padding: 8px; font-size: 12px; }
        td { padding: 8px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
    </style>') }}
</head>
<body>
    <div class="header">
        <h1 style="margin:0;">{{ __('Executive Financial Summary') }}</h1>
        <p style="color:#64748b;">{{ branch_or_hotel('name') }} - Generated on {{ now()->format('M d, Y') }}</p>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">{{ __('Gross Revenue') }}</div>
            <div class="kpi-value">{{ $baseCurrency }} {{ number_format($totalRevenue, 2) }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">{{ __('Net Profit') }}</div>
            <div class="kpi-value">{{ $baseCurrency }} {{ number_format($profit, 2) }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">{{ __('Profit Margin') }}</div>
            <div class="kpi-value">{{ number_format($profitMargin, 1) }}%</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">{{ __('GOP') }}</div>
            <div class="kpi-value">{{ number_format($accountingKpis['gop'], 2) }}</div>
        </div>
    </div>

    <h3>{{ __('Recent Expenses') }}</h3>
    <table>
        <thead>
            <tr>
                <th>{{ __('Date') }}</th>
                <th>{{ __('Category') }}</th>
                <th>{{ __('Description') }}</th>
                <th style="text-align:right;">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentExpenses as $expense)
            <tr>
                <td>{{ $expense->expense_date->format('Y-m-d</td>
                <td>{{ $expense->category }}</td>
                <td>{{ $expense->description }}</td>
                <td style="text-align:right;">{{ $expense->currency_code }} {{ number_format($expense->amount, 2) }}</td>
            </tr>
            @endforeach') }}
        </tbody>
    </table>

    <div style="margin-top:50px; text-align:center; font-size:10px; color:#94a3b8;">
        {{ __('Elite Hotel SaaS Financial Engine - Confidential Business Data') }}
    </div>
</body>
</html>
