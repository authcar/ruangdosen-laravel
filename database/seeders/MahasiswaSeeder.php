<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('mahasiswa')->updateOrInsert(
        ['nim' => '1234567890'],
        [
            'nama' => 'Andi Wijaya',
            'angkatan' => 2021,
            'updated_at' => now(),
            'created_at' => now(),
            'email' => 'andiwijaya@kkg.co.id'
        ]
    );

    DB::table('mahasiswa')->updateOrInsert(
        ['nim' => '0987654321'],
        [
            'nama' => 'Rina Susanti',
            'angkatan' => 2020,
            'updated_at' => now(),
            'created_at' => now(),
            'email' => 'rinasusanti@kkg.co.id'
        ]
    );

    }
}   
