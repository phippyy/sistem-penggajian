<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'user_id',
        'id_karyawan',
        'nama',
        'jabatan',
        'id_cabang',
        'gaji_pokok',
        'no_rekening',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

    public function slipGajis()
{
    return $this->hasMany(SlipGaji::class);
}
}