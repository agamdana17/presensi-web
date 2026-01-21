@extends('layouts.app')

@section('title', 'Detail Presensi')
@section('subtitle', 'Informasi lengkap presensi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Detail Presensi</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ \Carbon\Carbon::parse($presensi->tanggal)->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                <a href="{{ route('presensi.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Kembali
                </a>
            </div>
        </div>

        <div class="p-6">
            <!-- Info Karyawan -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-3">Informasi Karyawan</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Kode Karyawan</p>
                        <p class="font-semibold">{{ $presensi->kode_karyawan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="font-semibold">{{ $presensi->karyawan->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jabatan</p>
                        <p class="font-semibold">{{ $presensi->karyawan->jabatan ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Info Presensi -->
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-3">Informasi Presensi</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($presensi->tanggal)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Hari</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($presensi->tanggal)->isoFormat('dddd') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jam Masuk</p>
                        <p class="font-semibold text-green-600">{{ $presensi->jam_masuk ? \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i:s') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jam Keluar</p>
                        <p class="font-semibold text-red-600">{{ $presensi->jam_keluar ? \Carbon\Carbon::parse($presensi->jam_keluar)->format('H:i:s') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        @php
                            $statusClasses = [
                                'hadir' => 'bg-green-100 text-green-800',
                                'terlambat' => 'bg-yellow-100 text-yellow-800',
                                'izin' => 'bg-blue-100 text-blue-800',
                                'sakit' => 'bg-purple-100 text-purple-800',
                                'alpha' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses[$presensi->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($presensi->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Confidence</p>
                        <p class="font-semibold">{{ $presensi->confidence ?? '-' }}</p>
                    </div>
                </div>

                @if($presensi->jam_masuk && $presensi->jam_keluar)
                @php
                    $masuk = \Carbon\Carbon::parse($presensi->jam_masuk);
                    $keluar = \Carbon\Carbon::parse($presensi->jam_keluar);
                    $diff = $masuk->diff($keluar);
                    $totalJam = $diff->format('%H jam %I menit');
                @endphp
                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-sm text-gray-600">Total Jam Kerja</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $totalJam }}</p>
                </div>
                @endif
            </div>

            <!-- Foto Bukti -->
            @if($presensi->foto_bukti)
            <div class="mb-6">
                <h4 class="font-semibold text-gray-800 mb-3">Foto Bukti</h4>
                <img src="{{ asset('foto/' . $presensi->foto_bukti) }}" 
                     alt="Bukti Presensi" 
                     class="w-full max-w-md rounded-lg shadow-md">
            </div>
            @endif

            <!-- Keterangan -->
            @if($presensi->keterangan)
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-2">Keterangan</h4>
                <p class="text-gray-700">{{ $presensi->keterangan }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection