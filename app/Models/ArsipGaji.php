<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipGaji extends Model
{
    use HasFactory;
    
    protected $table = 'arsip_gaji';
    
    protected $fillable = [
        'bulan',
        'tahun',
        'catatan',
        'data_gaji',
        'total_karyawan',
        'total_gaji',
        'total_potongan',
        'created_by'
    ];
    
    protected $casts = [
        'data_gaji' => 'array',
    ];
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}