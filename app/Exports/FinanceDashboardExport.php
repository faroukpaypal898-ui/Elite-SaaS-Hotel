<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FinanceDashboardExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect([
            ['Total Revenue', $this->data['totalRevenue']],
            ['Total Expenses', $this->data['totalExpenses']],
            ['Net Profit', $this->data['profit']],
            ['Profit Margin (%)', $this->data['profitMargin']],
            ['GOP', $this->data['accountingKpis']['gop']],
            ['DSO', $this->data['accountingKpis']['dso']],
            ['Current Ratio', $this->data['accountingKpis']['current_ratio']],
        ]);
    }

    public function headings(): array
    {
        return ['Metric', 'Value'];
    }
}
