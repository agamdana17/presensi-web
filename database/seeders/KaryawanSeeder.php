<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    public function run()
    {
        Karyawan::create([
            'kode_karyawan' => '001',
            'nama' => 'Biyanz',
            'jabatan' => 'Staff Produksi',
            'email' => 'biyanz@example.com',
            'status' => 'aktif'
        ]);
    }
}