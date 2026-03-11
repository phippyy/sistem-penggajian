<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlipGaji extends Model
{
    protected $table = 'slip_gajis';

    protected $fillable = [
        'penggajian_id',
        'karyawan_id',
        'tanggal_cetak',
        'total_gaji',
        'keterangan',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}