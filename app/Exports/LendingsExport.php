<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LendingsExport implements FromCollection, WithHeadings
{
    public function collection ()
    {
        return Lending::with('item', 'user')->orderByDesc('id')->get()->map(function ($lend) {
            return [
                $lend->item->name ?? '-',
                $lend->total,
                $lend->name,
                $lend->ket,
                $lend->created_at ? $lend->created_at->format('d F, Y') : '-',
                $lend->returned_at ? $lend->returned_at->format('d F, Y') : '-',
                $lend->user->name ?? 'operator',
            ];
        });
    }

    public function headings(): array
    {
        return ['Item', 'Total', 'Name', 'Ket', 'Date', 'Return Date', 'Edited By'];
    }
}
