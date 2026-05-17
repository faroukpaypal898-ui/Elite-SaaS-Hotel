<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('finance.financial_report') }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 10px; }
        .header { text-align: center; border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; color: #1e293b; text-transform: uppercase; letter-spacing: 1px; }
        .header p { color: #64748b; font-size: 14px; margin-top: 5px; }
        
        .grid { width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 20px; }
        .box { border: 1px solid #e2e8f0; padding: 20px; background-color: #fafafa; margin-bottom: 15px;}
        .summary-title { font-size: 12px; text-transform: uppercase; color: #64748b; margin: 0 0 5px 0; font-weight: bold; }
        .summary-value { font-size: 28px; font-weight: bold; color: #0f172a; margin: 0; }
        
        .profit { background-color: #eef2ff; border-left: 6px solid #4f46e5; border-color: #4f46e5 #e2e8f0 #e2e8f0 #e2e8f0;}
        .expenses { border-left: 6px solid #e11d48; }
        .ar { border-left: 6px solid #d97706; }
        
        .footer { margin-top: 50px; border-top: 1px dashed #cbd5e1; padding-top: 15px; font-size: 11px; text-align: center; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $hotel->name }}</h1>
        <h2>{{ __('finance.financial_overview_report') }}</h2>
        <p>{{ __('finance.generated_on', ['date' => date('F j, Y'), 'time' => date('H:i')]) }}</p>
    </div>

    <div class="box">
        <p class="summary-title">{{ __('finance.total_revenue') }}</p>
        <p class="summary-value">${{ number_format($totalRevenue, 2) }}</p>
    </div>
    
    <div class="box ar">
        <p class="summary-title">{{ __('finance.accounts_receivable') }} ({{ __('finance.receivable_desc') }})</p>
        <p class="summary-value" style="color: #d97706;">${{ number_format($totalReceivables, 2) }}</p>
    </div>

    <div class="box expenses">
        <p class="summary-title">{{ __('finance.total_expenses') }}</p>
        <p class="summary-value" style="color: #e11d48;">${{ number_format($totalExpenses, 2) }}</p>
    </div>

    <div class="box profit">
        <p class="summary-title">{{ __('finance.net_profit') }} ({{ __('finance.net_profit_desc') }})</p>
        <p class="summary-value" style="color: #4f46e5;">${{ number_format($profit, 2) }}</p>
    </div>

    <div class="footer">
        {{ __('finance.confidential') }} <br>
        © {{ date('Y') }} {{ $hotel->name }}. {{ __('finance.rights_reserved', ['platform' => $platform_branding['platform_site_name'] ?? 'Elite Management System']) }}
    </div>
</body>
</html>
