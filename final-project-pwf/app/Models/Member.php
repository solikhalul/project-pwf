<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'kode_anggota',
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
        'tanggal_daftar'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
