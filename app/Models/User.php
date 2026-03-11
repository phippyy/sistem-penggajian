<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔥 PENTING: auth pakai username
    public function getAuthIdentifierName()
    {
        return 'username';
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }
}