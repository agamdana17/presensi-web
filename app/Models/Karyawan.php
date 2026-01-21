<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'kode_karyawan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_karyawan',
        'nama',
        'jabatan',
        'email',
        'foto_profil',
        'status'
    ];

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'kode_karyawan', 'kode_karyawan');
    }
}