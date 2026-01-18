<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ruangKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ruang_kuliah')->insert([
            [
                'kode_ruang' => 'Ruang A101',
                'nama_ruang' => 'Ruang Melati',
                'gedung' => 'Gedung A Lantai 1',
                'kapasitas' => 40,
                'status' => 'Tersedia',
                'fasilitas' => 'Proyektor, AC',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_ruang' => 'Ruang B202',
                'nama_ruang' => 'Ruang Mawar',
                'gedung' => 'Gedung B Lantai 2',
                'kapasitas' => 60,
                'status' => 'Tersedia',
                'fasilitas' => 'Proyektor, AC, Whiteboard',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
