<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class materiSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = \App\Models\Kelas::take(2)->pluck('id');
        DB::table('materi_kuliah')->insert([
            [
                'kelas_id' => $kelas[0],
                'judul' => 'Pemrograman Web Dasar',
                'deskripsi' => 'Pengantar pemrograman web menggunakan HTML, CSS, dan JavaScript.',
                'file_path' => 'http://example.com/materi/pemrograman_web_dasar.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kelas_id' => $kelas[1],
                'judul' => 'Basis Data Relasional',
                'deskripsi' => 'Konsep dasar basis data relasional dan SQL.',
                'file_path' => 'http://example.com/materi/basis_data_relational.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
