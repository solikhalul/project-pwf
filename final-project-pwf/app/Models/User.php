<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi pengguna dengan transaksi peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Memeriksa apakah pengguna adalah Admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Memeriksa apakah pengguna adalah Petugas
    public function isPetugas()
    {
        return $this->role === 'petugas';
    }
}
