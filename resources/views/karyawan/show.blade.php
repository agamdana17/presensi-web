@extends('layouts.app')

@section('title', 'Detail Karyawan')
@section('subtitle', 'Profil dan riwayat presensi karyawan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-md overflow-hidden sticky top-6">
            <!-- Header dengan gradient -->
            <div class="bg-gradient-to-br from-rose-500 to-rose-700 h-32"></div>
            
            <!-- Foto Profil -->
            <div class="relative px-6 -mt-16 mb-6">
                <div class="w-32 h-32 mx-auto">
                    @if($karyawan->foto_profil)
                        <img src="{{ Storage::url($karyawan->foto_profil) }}" 
                             alt="{{ $karyawan->nama }}" 
                             class="w-full h-full rounded-full object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-rose-400 to-rose-600 rounded-full flex items-center justify-center text-white font-bold text-5xl border-4 border-white shadow-lg">
                            {{ substr($karyawan->nama, 0, 1) }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Karyawan -->
            <div class="px-6 pb-6 text-center">
                <h2 class="text-2xl font-bold text-gray-800 mb-1">{{ $karyawan->nama }}</h2>
                <p class="text-gray-600 mb-4">{{ $karyawan->jabatan }}</p>
                
                <!-- Status Badge -->
                @if($karyawan->status == 'aktif')
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        Nonaktif
                    </span>
                @endif

                <!-- Detail Info -->
                <div class="mt-6 space-y-3 text-left">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Kode</p>
                            <p class="font-mono font-semibold">{{ $karyawan->kode_karyawan }}</p>
                        </div>
                    </div>

                    @if($karyawan->email)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div class="overflow-hidden">
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm truncate">{{ $karyawan->email }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Terdaftar</p>
                            <p class="text-sm">{{ $karyawan->created_at->isoFormat('DD MMM Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 space-y-2">
                    <a href="{{ route('karyawan.edit', $karyawan->kode_karyawan) }}" 
                       class="block w-full bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg transition text-center">
                        Edit Profil
                    </a>
                    <a href="{{ route('karyawan.index') }}" 
                       class="block w-full border border-gray-300 hover:bg-gray-50 px-4 py-2 rounded-lg transition text-center">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Presensi -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800">Riwayat Presensi</h3>
                <p class="text-sm text-gray-600 mt-1">Total: {{ $presensi->total() }} record</p>
            </div>

            @if($presensi->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($presensi as $item)
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start gap-4">
                        <!-- Tanggal Badge -->
                        <div class="flex-shrink-0 text-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-rose-600 rounded-lg flex flex-col items-center justify-center text-white">
                                <span class="text-2xl font-bold">{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</span>
                                <span class="text-xs">{{ \Carbon\Carbon::parse($item->tanggal)->format('M') }}</span>
                            </div>
                        </div>

                        <!-- Info Presensi -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h4 class="font-semibold text-gray-800">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}
                                </h4>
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
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="text-gray-600">Masuk:</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="text-gray-600">Keluar:</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ $item->jam_keluar ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i') : '-' }}
                                    </span>
                                </div>
                            </div>

                            @if($item->jam_masuk && $item->jam_keluar)
                            @php
                                $masuk = \Carbon\Carbon::parse($item->jam_masuk);
                                $keluar = \Carbon\Carbon::parse($item->jam_keluar);
                                $diff = $masuk->diff($keluar);
                                $totalJam = $diff->format('%H jam %I menit');
                            @endphp
                            <div class="mt-2 flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-gray-600">Total Jam Kerja:</span>
                                <span class="font-semibold text-rose-600">{{ $totalJam }}</span>
                            </div>
                            @endif

                            @if($item->confidence)
                            <div class="mt-2 flex items-center gap-2 text-sm">
                                <span class="text-gray-600">Confidence:</span>
                                <div class="flex-1 max-w-xs">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div class="bg-rose-600 h-2 rounded-full" style="width: {{ max(0, 100 - ($item->confidence / 1.2)) }}%"></div>
                                        </div>
                                        <span class="text-xs font-mono">{{ $item->confidence }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($item->keterangan)
                            <div class="mt-2 p-2 bg-yellow-50 rounded text-sm text-gray-700">
                                <strong>Keterangan:</strong> {{ $item->keterangan }}
                            </div>
                            @endif
                        </div>

                        <!-- Foto Bukti -->
                        @if($item->foto_bukti)
                        <div class="flex-shrink-0">
                            <img src="{{ asset('foto/' . $item->foto_bukti) }}" 
                                 alt="Bukti" 
                                 class="w-20 h-20 rounded-lg object-cover cursor-pointer hover:scale-110 transition"
                                 onclick="showImageModal('{{ asset('foto/' . $item->foto_bukti) }}')">
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $presensi->links() }}
            </div>
            @else
            <div class="p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Riwayat</h3>
                <p class="text-gray-500">Karyawan ini belum memiliki riwayat presensi</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Image -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50" onclick="closeImageModal()">
    <div class="max-w-4xl max-h-screen p-4">
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-full rounded-lg">
    </div>
</div>

<script>
function showImageModal(src) {
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('imageModal').classList.add('flex');
    document.getElementById('modalImage').src = src;
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.getElementById('imageModal').classList.remove('flex');
}
</script>
@endsection