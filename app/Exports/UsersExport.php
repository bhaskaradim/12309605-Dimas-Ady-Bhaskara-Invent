<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    protected $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function collection()
    {
        return $this->users->map(function ($u) {
            return [
                $u->name,
                $u->email,
                $u->plain_password ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Password'];
    }
}
