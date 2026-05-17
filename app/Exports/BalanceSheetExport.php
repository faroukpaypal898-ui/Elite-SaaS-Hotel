<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class BalanceSheetExport implements FromCollection, WithHeadings, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = collect();

        $rows->push(['ASSETS']);
        foreach ($this->data['assets'] as $item) {
            $rows->push([$item['name'], $item['balance']]);
        }
        $rows->push(['TOTAL ASSETS', $this->data['assets']->sum('balance')]);
        $rows->push(['']);

        $rows->push(['LIABILITIES']);
        foreach ($this->data['liabilities'] as $item) {
            $rows->push([$item['name'], $item['balance']]);
        }
        $rows->push(['TOTAL LIABILITIES', $this->data['liabilities']->sum('balance')]);
        $rows->push(['']);

        $rows->push(['EQUITY']);
        foreach ($this->data['equity'] as $item) {
            $rows->push([$item['name'], $item['balance']]);
        }
        $rows->push(['TOTAL EQUITY', $this->data['equity']->sum('balance')]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Account',
            'Balance'
        ];
    }

    public function title(): string
    {
        return 'Balance Sheet';
    }
}
