<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Balance Sheet') }}</title>
    {{ __('<style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #1e293b; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #64748b; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f8fafc; text-align: left; padding: 10px; border-bottom: 2px solid #e2e8f0; font-size: 12px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
        .section-header { background: #1e293b; color: white; padding: 8px 10px; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .total-row { background: #f1f5f9; font-weight: bold; }
        .footer { margin-top: 50px; border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: 10px; color: #94a3b8; text-align: center; }
        .signatures { margin-top: 50px; }
        .signatures table { border: none; }
        .signatures td { border: none; text-align: center; }
        .sign-line { border-top: 1px solid #ccc; width: 150px; margin: 0 auto 5px auto; }
    </style>') }}
</head>
<body>
    <div class="header">
        <h1>{{ __('Balance Sheet') }}</h1>
        <p>{{ branch_or_hotel('name') }}</p>
        <p>As of {{ now()->format('M d, Y') }}</p>
    </div>

    <div class="section-header">{{ __('Assets') }}</div>
    <table>
        <tbody>
            @foreach($data['assets'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>{{ __('TOTAL ASSETS') }}</td>
                <td style="text-align: right;">{{ number_format($data['assets']->sum('balance'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-header">{{ __('Liabilities') }}</div>
    <table>
        <tbody>
            @foreach($data['liabilities'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>{{ __('TOTAL LIABILITIES') }}</td>
                <td style="text-align: right;">{{ number_format($data['liabilities']->sum('balance'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-header">{{ __('Equity') }}</div>
    <table>
        <tbody>
            @foreach($data['equity'] as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['balance'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>{{ __('TOTAL EQUITY') }}</td>
                <td style="text-align: right;">{{ number_format($data['equity']->sum('balance'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="background: #f8fafc; padding: 15px; border: 1px dashed #cbd5e1; text-align: center; margin-top: 20px;">
        <span style="font-weight: bold; font-size: 14px;">
            Assets ({{ number_format($data['assets']->sum('balance'), 2) }}) = 
            Liabilities & Equity ({{ number_format($data['liabilities']->sum('balance') + $data['equity']->sum('balance'), 2) }})
        </span>
    </div>

    <div class="signatures">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="sign-line"></div>
                    {{ __('CFO') }}
                </td>
                <td>
                    <div class="sign-line"></div>
                    {{ __('External Auditor') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }} | Elite Hotel SaaS Financial Module
    </div>
</body>
</html>
