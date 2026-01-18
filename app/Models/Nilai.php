<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    
    protected $fillable = [
        'mahasiswa_id',
        'kelas_id',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'nilai_huruf',
        'status'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Hitung nilai akhir otomatis
    public function hitungNilaiAkhir()
    {
        $tugas = $this->nilai_tugas ?? 0;
        $uts   = $this->nilai_uts ?? 0;
        $uas   = $this->nilai_uas ?? 0;

        $this->nilai_akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

        if ($this->nilai_akhir >= 85) {
            $this->nilai_huruf = 'A';
        } elseif ($this->nilai_akhir >= 75) {
            $this->nilai_huruf = 'B';
        } elseif ($this->nilai_akhir >= 65) {
            $this->nilai_huruf = 'C';
        } elseif ($this->nilai_akhir >= 50) {
            $this->nilai_huruf = 'D';
        } else {
            $this->nilai_huruf = 'E';
        }
    }

}