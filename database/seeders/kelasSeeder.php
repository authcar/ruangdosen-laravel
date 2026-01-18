<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class kelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'dosen_id' => 1,
                'mata_kuliah_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '10:00',
                'jam_selesai' => '12:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'dosen_id' => 2,
                'mata_kuliah_id' => 2,
                'hari' => 'Rabu',
                'jam_mulai' => '13:00',
                'jam_selesai' => '15:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
