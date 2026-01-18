<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = \App\Models\Kelas::first();
        $mahasiswa = \App\Models\Mahasiswa::get();

        DB::table('nilai')->insert([
            [
                'mahasiswa_id' => $mahasiswa[0]->id,
                'kelas_id' => $kelas->id,
                'nilai_tugas' => 85,
                'nilai_uts' => 80,
                'nilai_uas' => 90,
                'nilai_akhir' => 85,
                'nilai_huruf' => 'A',
                'status' => 'Lulus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mahasiswa_id' => $mahasiswa[1]->id,
                'kelas_id' => $kelas->id,
                'nilai_tugas' => 70,
                'nilai_uts' => 75,
                'nilai_uas' => 80,
                'nilai_akhir' => 75,
                'nilai_huruf' => 'B',
                'status' => 'Lulus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]); 
    }
}
