@extends('layouts.app')

@section('title', 'Laporan Presensi')
@section('subtitle', 'Rekap dan analisa data presensi')

@section('content')
<!-- Filter -->
<div class="bg-white rounded-xl shadow-md p-6 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
            <input type="month" 
                   name="bulan" 
                   value="{{ $bulan }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Karyawan</label>
            <select name="kode_karyawan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
                <option value="">Semua Karyawan</option>
                @foreach($karyawan as $k)
                    <option value="{{ $k->kode_karyawan }}" {{ request('kode_karyawan') == $k->kode_karyawan ? 'selected' : '' }}>
                        {{ $k->kode_karyawan }} - {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg transition">
                Tampilkan
            </button>
            <a href="{{ route('presensi.export', request()->all()) }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                Export
            </a>
        </div>
    </form>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-6 rounded-xl shadow-md text-center">
        <p class="text-gray-500 text-sm mb-2">Hari Kerja</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_hari_kerja'] }}</h3>
    </div>
    <div class="bg-green-50 p-6 rounded-xl shadow-md text-center border-l-4 border-green-500">
        <p class="text-gray-500 text-sm mb-2">Hadir</p>
        <h3 class="text-3xl font-bold text-green-600">{{ $stats['total_hadir'] }}</h3>
    </div>
    <div class="bg-yellow-50 p-6 rounded-xl shadow-md text-center border-l-4 border-yellow-500">
        <p class="text-gray-500 text-sm mb-2">Terlambat</p>
        <h3 class="text-3xl font-bold text-yellow-600">{{ $stats['total_terlambat'] }}</h3>
    </div>
    <div class="bg-rose-50 p-6 rounded-xl shadow-md text-center border-l-4 border-rose-500">
        <p class="text-gray-500 text-sm mb-2">Izin</p>
        <h3 class="text-3xl font-bold text-rose-600">{{ $stats['total_izin'] }}</h3>
    </div>
    <div class="bg-purple-50 p-6 rounded-xl shadow-md text-center border-l-4 border-purple-500">
        <p class="text-gray-500 text-sm mb-2">Sakit</p>
        <h3 class="text-3xl font-bold text-purple-600">{{ $stats['total_sakit'] }}</h3>
    </div>
</div>

<!-- Data Table -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6 border-b">
        <h3 class="text-lg font-bold">Detail Presensi - {{ \Carbon\Carbon::parse($bulan)->isoFormat('MMMM Y') }}</h3>
    </div>

    @if($presensi->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Keluar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($presensi as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm">
                        <div class="font-medium">{{ $item->karyawan->nama ?? '-' }}</div>
                        <div class="text-xs text-gray-500">{{ $item->kode_karyawan }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->jam_keluar ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i') : '-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($item->jam_masuk && $item->jam_keluar)
                            @php
                                $masuk = \Carbon\Carbon::parse($item->jam_masuk);
                                $keluar = \Carbon\Carbon::parse($item->jam_keluar);
                                $diff = $masuk->diff($keluar);
                            @endphp
                            {{ $diff->format('%H:%I') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @php
                            $statusClasses = [
                                'hadir' => 'bg-green-100 text-green-800',
                                'terlambat' => 'bg-yellow-100 text-yellow-800',
                                'izin' => 'bg-rose-100 text-rose-800',
                                'sakit' => 'bg-purple-100 text-purple-800',
                                'alpha' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="p-12 text-center">
        <p class="text-gray-500">Tidak ada data presensi</p>
    </div>
    @endif
</div>
@endsection
