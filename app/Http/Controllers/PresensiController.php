<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Karyawan;
use App\Exports\PresensiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Presensi::with('karyawan');

        // Filter berdasarkan tanggal
        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }

        // Filter berdasarkan karyawan
        if ($request->kode_karyawan) {
            $query->where('kode_karyawan', $request->kode_karyawan);
        }

        // Filter berdasarkan status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $presensi = $query->orderBy('jam_masuk', 'desc')->paginate(15);
        $karyawan = Karyawan::where('status', 'aktif')->get();

        return view('presensi.index', compact('presensi', 'karyawan'));
    }

    // TAMBAHKAN METHOD INI (untuk halaman kamera)
    public function camera()
    {
        return view('presensi.camera');
    }

    public function create()
    {
        $karyawan = Karyawan::where('status', 'aktif')->get();
        return view('presensi.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_karyawan' => 'required|exists:karyawan,kode_karyawan',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,terlambat,izin,sakit,alpha',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:500',
            'foto_bukti' => 'nullable|image|max:2048',
        ]);

        // Cek duplikasi
        $exists = Presensi::where('kode_karyawan', $validated['kode_karyawan'])
                          ->whereDate('tanggal', $validated['tanggal'])
                          ->first();

        if ($exists) {
            return back()->withErrors(['tanggal' => 'Karyawan sudah melakukan presensi pada tanggal ini.'])->withInput();
        }

        // Upload foto
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = $validated['kode_karyawan'] . '_' . date('Ymd_His') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('foto'), $filename);
            $validated['foto_bukti'] = $filename;
        }

        Presensi::create($validated);

        return redirect()->route('presensi.index')
                        ->with('success', 'Data presensi berhasil ditambahkan');
    }

    public function show(Presensi $presensi)
    {
        $presensi->load('karyawan');
        return view('presensi.show', compact('presensi'));
    }

    public function edit(Presensi $presensi)
    {
        $karyawan = Karyawan::where('status', 'aktif')->get();
        return view('presensi.edit', compact('presensi', 'karyawan'));
    }

    public function update(Request $request, Presensi $presensi)
    {
        $validated = $request->validate([
            'status' => 'required|in:hadir,terlambat,izin,sakit,alpha',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:500',
            'foto_bukti' => 'nullable|image|max:2048',
        ]);

        // Upload foto baru
        if ($request->hasFile('foto_bukti')) {
            if ($presensi->foto_bukti && file_exists(public_path('foto/' . $presensi->foto_bukti))) {
                unlink(public_path('foto/' . $presensi->foto_bukti));
            }

            $file = $request->file('foto_bukti');
            $filename = $presensi->kode_karyawan . '_' . date('Ymd_His') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('foto'), $filename);
            $validated['foto_bukti'] = $filename;
        }

        $presensi->update($validated);

        return redirect()->route('presensi.index')
                        ->with('success', 'Data presensi berhasil diupdate');
    }

    public function destroy(Presensi $presensi)
    {
        if ($presensi->foto_bukti && file_exists(public_path('foto/' . $presensi->foto_bukti))) {
            unlink(public_path('foto/' . $presensi->foto_bukti));
        }

        $presensi->delete();

        return redirect()->route('presensi.index')
                        ->with('success', 'Data presensi berhasil dihapus');
    }

    public function laporan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('Y-m');
        $kode_karyawan = $request->kode_karyawan;

        $query = Presensi::with('karyawan');

        if ($bulan) {
            $query->whereYear('tanggal', Carbon::parse($bulan)->year)
                  ->whereMonth('tanggal', Carbon::parse($bulan)->month);
        }

        if ($kode_karyawan) {
            $query->where('kode_karyawan', $kode_karyawan);
        }

        $presensi = $query->orderBy('tanggal', 'desc')->get();
        $karyawan = Karyawan::where('status', 'aktif')->get();

        $stats = [
            'total_hari_kerja' => $presensi->groupBy('tanggal')->count(),
            'total_hadir' => $presensi->where('status', 'hadir')->count(),
            'total_terlambat' => $presensi->where('status', 'terlambat')->count(),
            'total_izin' => $presensi->where('status', 'izin')->count(),
            'total_sakit' => $presensi->where('status', 'sakit')->count(),
        ];

        return view('presensi.laporan', compact('presensi', 'karyawan', 'stats', 'bulan'));
    }

    public function exportExcel(Request $request)
    {
        $filename = 'Presensi_' . date('Y-m-d_His') . '.xlsx';
        
        return Excel::download(new PresensiExport($request), $filename);
    }
}