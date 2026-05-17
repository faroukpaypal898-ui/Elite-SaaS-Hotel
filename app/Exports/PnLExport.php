<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class PnLExport implements FromCollection, WithHeadings, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = collect();

        $rows->push(['INCOME']);
        foreach ($this->data['income'] as $item) {
            $rows->push([$item['name'], $item['amount']]);
        }
        $rows->push(['TOTAL INCOME', $this->data['income']->sum('amount')]);
        $rows->push(['']);

        $rows->push(['EXPENSES']);
        foreach ($this->data['expenses'] as $item) {
            $rows->push([$item['name'], $item['amount']]);
        }
        $rows->push(['TOTAL EXPENSES', $this->data['expenses']->sum('amount')]);
        $rows->push(['']);

        $net = $this->data['income']->sum('amount') - $this->data['expenses']->sum('amount');
        $rows->push(['NET INCOME', $net]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Description',
            'Amount'
        ];
    }

    public function title(): string
    {
        return 'Profit and Loss';
    }
}
