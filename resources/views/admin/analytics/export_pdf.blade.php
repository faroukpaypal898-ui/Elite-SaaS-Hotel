<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hotel Analytics Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; }
        .summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-grid td { padding: 15px; border: 1px solid #eee; text-align: center; }
        .metric-label { font-size: 10px; color: #777; text-transform: uppercase; font-weight: bold; }
        .metric-value { font-size: 18px; font-weight: bold; color: #1e293b; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { background: #f8f9fa; padding: 10px; border: 1px solid #eee; font-size: 11px; text-align: left; }
        .table td { padding: 10px; border: 1px solid #eee; font-size: 11px; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Analytics Performance Report</h1>
        <p>Period: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="metric-label">Total Revenue</div>
                <div class="metric-value">${{ number_format(array_sum(array_column($data, 'total_revenue')), 2) }}</div>
            </td>
            <td>
                <div class="metric-label">Avg Occupancy</div>
                <div class="metric-value">{{ count($data) > 0 ? round(array_sum(array_column($data, 'occupancy_rate')) / count($data), 1) : 0 }}%</div>
            </td>
            <td>
                <div class="metric-label">Avg ADR</div>
                <div class="metric-value">${{ count($data) > 0 ? number_format(array_sum(array_column($data, 'adr')) / count($data), 2) : 0 }}</div>
            </td>
        </tr>
    </table>

    <h3>Daily Performance Breakdown</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Rooms Sold</th>
                <th>Room Revenue</th>
                <th>Restaurant</th>
                <th>Occupancy</th>
                <th>RevPAR</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $day)
            <tr>
                <td>{{ $day['date'] }}</td>
                <td>{{ $day['rooms_sold'] }} / {{ $day['available_rooms'] }}</td>
                <td>${{ number_format($day['total_revenue'] - $day['restaurant_revenue'], 2) }}</td>
                <td>${{ number_format($day['restaurant_revenue'], 2) }}</td>
                <td>{{ round($day['occupancy_rate'], 1) }}%</td>
                <td>${{ number_format($day['revpar'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ date('d M Y H:i') }} | Elite Hotel SaaS Analytics Engine
    </div>
</body>
</html>
