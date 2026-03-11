<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    protected $table = 'penggajians';
    protected $fillable = [
        'karyawan_id','year','month','days_present','total_work_minutes',
        'total_late_minutes','total_overtime_minutes','gaji_pokok',
        'potongan_late','tunjangan_lembur','netto'
    ];
}
