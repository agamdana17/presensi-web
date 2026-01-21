<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::latest()->paginate(10);
        return view('karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_karyawan' => 'required|unique:karyawan|max:10',
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'email' => 'nullable|email|unique:karyawan',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request
                ->file('foto_profil')
                ->store('profil', 'public');
        }

        Karyawan::create($validated);

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function show(Karyawan $karyawan)
    {
        $presensi = $karyawan
            ->presensi()
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        return view('karyawan.show', compact('karyawan', 'presensi'));
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'email' => 'nullable|email|unique:karyawan,email,' . $karyawan->kode_karyawan . ',kode_karyawan',
            'status' => 'required|in:aktif,nonaktif',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($karyawan->foto_profil) {
                Storage::disk('public')->delete($karyawan->foto_profil);
            }
            $validated['foto_profil'] = $request
                ->file('foto_profil')
                ->store('profil', 'public');
        }

        $karyawan->update($validated);

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diupdate');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->foto_profil) {
            Storage::disk('public')->delete($karyawan->foto_profil);
        }

        $karyawan->delete();

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }

    public function enrollFace($kode_karyawan)
    {
        $karyawan = Karyawan::findOrFail($kode_karyawan);
        return view('karyawan.enroll-face', compact('karyawan'));
    }
}
