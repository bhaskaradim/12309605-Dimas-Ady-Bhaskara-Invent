<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Lending;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LendingSeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first();
        $items = Item::all();

        if ($items->isEmpty()) {
            $this->command->warn('No items found. Please seed items first.');
            return;
        }

        $lastMonth = Carbon::now()->subMonth();

        $dummies = [
            ['name' => 'Diyaul',   'ket' => 'Keperluan praktikum', 'total' => 2],
            ['name' => 'Delvin',    'ket' => 'Pinjam untuk acara',  'total' => 1],
            ['name' => 'Fauzan',    'ket' => 'Kegiatan ekskul',     'total' => 3],
            ['name' => 'Dimas',   'ket' => 'Tugas kelompok',      'total' => 1],
            ['name' => 'Bhaskara',  'ket' => 'Keperluan lab',       'total' => 2],
        ];

        foreach ($dummies as $i => $dummy) {
            $item = $items[$i % $items->count()];

            Lending::create([
                'item_id'     => $item->id,
                'name'        => $dummy['name'],
                'ket'         => $dummy['ket'],
                'total'       => $dummy['total'],
                'user_id'     => $operator?->id,
                'returned_at' => $lastMonth->copy()->addDays(rand(3, 10)),
                'created_at'  => $lastMonth->copy()->addDays(rand(1, 5)),
                'updated_at'  => $lastMonth->copy()->addDays(rand(1, 5)),
            ]);
        }
    }
}
