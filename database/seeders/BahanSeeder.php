<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_bahan' => 'Asam Sulfat (H2SO4)',
                'stok' => 10,
                'satuan' => 'Liter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Etanol (C2H5OH)',
                'stok' => 20,
                'satuan' => 'Liter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Natrium Hidroksida (NaOH)',
                'stok' => 15,
                'satuan' => 'Kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('bahan_kimias')->insert($data);
    }
}