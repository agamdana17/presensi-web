<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $data = [
            'total_karyawan' => Karyawan::where('status', 'aktif')->count(),
            'hadir_hari_ini' => Presensi::whereDate('tanggal', $today)->count(),
            'terlambat_hari_ini' => Presensi::whereDate('tanggal', $today)
                                            ->where('status', 'terlambat')
                                            ->count(),
            'alpha_hari_ini' => Karyawan::where('status', 'aktif')->count() - 
                               Presensi::whereDate('tanggal', $today)->count(),
            
            'presensi_terbaru' => Presensi::with('karyawan')
                                          ->whereDate('tanggal', $today)
                                          ->orderBy('jam_masuk', 'desc')
                                          ->take(10)
                                          ->get(),
        ];
        
        return view('dashboard', $data);
    }
}