<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mata_kuliah')->insert([
            [
                'nama' => 'Pemrograman Web',
                'kode' => 'PW101',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Basis Data',
                'kode' => 'BD102',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Jaringan Komputer',
                'kode' => 'JK103',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
