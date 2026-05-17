<?php

namespace App\Exports;

use App\Models\LedgerEntry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FinanceExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return LedgerEntry::with(['journalEntry', 'account'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Date',
            'Description',
            'Account Name',
            'Account Type',
            'Debit ($)',
            'Credit ($)',
        ];
    }

    public function map($ledger): array
    {
        $amount = number_format($ledger->amount / 100, 2, '.', '');
        return [
            $ledger->id,
            $ledger->journalEntry->date->format('Y-m-d'),
            $ledger->journalEntry->description,
            $ledger->account->name,
            ucfirst($ledger->account->type),
            $ledger->direction === 'debit' ? $amount : '',
            $ledger->direction === 'credit' ? $amount : '',
        ];
    }
}
