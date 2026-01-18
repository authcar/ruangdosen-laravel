<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class matkulSeeder extends Seeder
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
            ],
            [
                'nama' => 'Basis Data',
                'kode' => 'BD102',
                'sks' => 3,
            ],
        ]);
    }
}
