<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = [
        'siswa_id', 'mapel_id', 'guru_id',
        'tugas', 'uts', 'uas', 'nilai_akhir', 'predikat',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Nilai akhir = Tugas 30% + UTS 30% + UAS 40%
    public static function hitung(float $tugas, float $uts, float $uas): float
    {
        return round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
    }

    // A >= 80, B >= 70, C >= 60, selain itu D
    public static function predikat(float $nilaiAkhir): string
    {
        return match (true) {
            $nilaiAkhir >= 80 => 'A',
            $nilaiAkhir >= 70 => 'B',
            $nilaiAkhir >= 60 => 'C',
            default => 'D',
        };
    }
}