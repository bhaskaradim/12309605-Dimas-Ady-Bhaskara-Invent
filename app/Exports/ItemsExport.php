<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ItemsExport implements FromCollection, WithHeadings
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    public function collection()
    {
        return $this->items->map(function ($item) {
            return [
                optional($item->category)->name ?? '-',
                $item->name,
                $item->total,
                $item->repair && $item->repair > 0 ? $item->repair : '-',
                $item->updated_at ? $item->updated_at->format('M d, Y') : '-',
            ];
        });
    }

    public function headings (): array
    {
        return ['Category', 'Name Item', 'Total', 'Repair Total', 'Last Updated'];
    }

}
