<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AnalyticsExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = collect($data);
    }

    public function collection()
    {
        return $this->data->map(function($item) {
            return [
                'Date' => $item['date'],
                'Total Revenue' => $item['total_revenue'],
                'Restaurant Revenue' => $item['restaurant_revenue'],
                'Rooms Sold' => $item['rooms_sold'],
                'Occupancy Rate' => $item['occupancy_rate'] . '%',
                'ADR' => $item['adr'],
                'RevPAR' => $item['revpar'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date',
            'Total Revenue ($)',
            'Restaurant Revenue ($)',
            'Rooms Sold',
            'Occupancy Rate (%)',
            'ADR ($)',
            'RevPAR ($)',
        ];
    }
}
