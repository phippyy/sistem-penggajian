<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_karyawan',
        'id_cabang',
        'tanggal',
        'jam_masuk',
        'jam_istirahat',
        'jam_kembali',
        'jam_pulang',
    ];

    // relasi ke karyawan
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    // relasi ke cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }
}