@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('subtitle', 'Konfigurasi jam kerja dan sistem presensi')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Jam Kerja Settings -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-rose-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Pengaturan Jam Kerja</h3>
                    <p class="text-sm text-gray-600">Atur jam masuk, pulang, dan toleransi keterlambatan</p>
                </div>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Jam Masuk -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Jam Masuk <span class="text-red-500">*</span>
                        </div>
                    </label>
                    <input type="time" 
                           name="jam_masuk" 
                           value="{{ old('jam_masuk', $settings->get('jam_masuk')->value ?? '08:00') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('jam_masuk') border-red-500 @enderror"
                           required>
                    @error('jam_masuk')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Waktu mulai jam kerja</p>
                </div>

                <!-- Jam Pulang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Jam Pulang <span class="text-red-500">*</span>
                        </div>
                    </label>
                    <input type="time" 
                           name="jam_pulang" 
                           value="{{ old('jam_pulang', $settings->get('jam_pulang')->value ?? '17:00') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('jam_pulang') border-red-500 @enderror"
                           required>
                    @error('jam_pulang')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Waktu selesai jam kerja</p>
                </div>

                <!-- Toleransi Terlambat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Toleransi Terlambat <span class="text-red-500">*</span>
                        </div>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               name="toleransi_terlambat" 
                               value="{{ old('toleransi_terlambat', $settings->get('toleransi_terlambat')->value ?? '15') }}"
                               min="0" 
                               max="60"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('toleransi_terlambat') border-red-500 @enderror"
                               required>
                        <span class="absolute right-4 top-3 text-gray-500 text-sm">menit</span>
                    </div>
                    @error('toleransi_terlambat')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Batas waktu keterlambatan</p>
                </div>
            </div>

            <!-- Preview Jam Kerja -->
            <div class="mb-6 p-4 bg-gradient-to-r from-rose-50 to-indigo-50 rounded-lg border border-rose-200">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Preview Jadwal Kerja
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                    <div class="bg-white rounded-lg p-4 border border-rose-100">
                        <p class="text-sm text-gray-600 mb-1">Jam Masuk</p>
                        <p id="previewJamMasuk" class="text-2xl font-bold text-green-600">08:00</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-rose-100">
                        <p class="text-sm text-gray-600 mb-1">Toleransi s/d</p>
                        <p id="previewToleransi" class="text-2xl font-bold text-yellow-600">08:15</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-rose-100">
                        <p class="text-sm text-gray-600 mb-1">Jam Pulang</p>
                        <p id="previewJamPulang" class="text-2xl font-bold text-red-600">17:00</p>
                    </div>
                </div>
                <div class="mt-4 text-center text-sm text-gray-600">
                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-white rounded-full">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Total Jam Kerja: <strong id="totalJamKerja">9 jam</strong>
                    </span>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-sm text-rose-800">
                        <p class="font-semibold mb-2">Informasi Pengaturan:</p>
                        <ul class="space-y-1 list-disc list-inside">
                            <li>Jam Masuk: Waktu mulai jam kerja normal</li>
                            <li>Jam Pulang: Waktu selesai jam kerja normal</li>
                            <li>Toleransi: Batas waktu keterlambatan sebelum status berubah menjadi "Terlambat"</li>
                            <li>Contoh: Jika jam masuk 08:00 dengan toleransi 15 menit, maka absen masuk jam 08:14 masih dianggap tepat waktu</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 pt-6 border-t border-gray-200">
                <button type="submit" 
                        class="bg-rose-600 hover:bg-rose-700 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Pengaturan
                </button>
                <button type="reset" 
                        class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-semibold"
                        onclick="resetPreview()">
                    Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Informasi Tambahan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Aturan Presensi -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Aturan Presensi
            </h4>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full mt-1.5"></div>
                    <div>
                        <strong class="text-gray-800">Hadir:</strong> Absen masuk dalam batas toleransi
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full mt-1.5"></div>
                    <div>
                        <strong class="text-gray-800">Terlambat:</strong> Absen masuk melewati batas toleransi
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-rose-500 rounded-full mt-1.5"></div>
                    <div>
                        <strong class="text-gray-800">Izin:</strong> Tidak masuk dengan izin resmi
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-purple-500 rounded-full mt-1.5"></div>
                    <div>
                        <strong class="text-gray-800">Sakit:</strong> Tidak masuk karena sakit
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-red-500 rounded-full mt-1.5"></div>
                    <div>
                        <strong class="text-gray-800">Alpha:</strong> Tidak masuk tanpa keterangan
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Hari Ini -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Status Presensi Hari Ini
            </h4>
            <div class="space-y-3">
                @php
                    $today = \Carbon\Carbon::today();
                    $totalKaryawan = \App\Models\Karyawan::where('status', 'aktif')->count();
                    $hadir = \App\Models\Presensi::whereDate('tanggal', $today)->where('status', 'hadir')->count();
                    $terlambat = \App\Models\Presensi::whereDate('tanggal', $today)->where('status', 'terlambat')->count();
                    $belumAbsen = $totalKaryawan - \App\Models\Presensi::whereDate('tanggal', $today)->count();
                @endphp
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Hadir Tepat Waktu</span>
                    <span class="text-lg font-bold text-green-600">{{ $hadir }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Terlambat</span>
                    <span class="text-lg font-bold text-yellow-600">{{ $terlambat }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Belum Absen</span>
                    <span class="text-lg font-bold text-red-600">{{ $belumAbsen }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update preview saat input berubah
document.addEventListener('DOMContentLoaded', function() {
    const jamMasukInput = document.querySelector('input[name="jam_masuk"]');
    const jamPulangInput = document.querySelector('input[name="jam_pulang"]');
    const toleransiInput = document.querySelector('input[name="toleransi_terlambat"]');
    
    function updatePreview() {
        const jamMasuk = jamMasukInput.value;
        const jamPulang = jamPulangInput.value;
        const toleransi = parseInt(toleransiInput.value) || 0;
        
        // Update preview
        document.getElementById('previewJamMasuk').textContent = jamMasuk;
        document.getElementById('previewJamPulang').textContent = jamPulang;
        
        // Hitung jam masuk + toleransi
        if (jamMasuk) {
            const [hours, minutes] = jamMasuk.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes + toleransi;
            const toleransiHours = Math.floor(totalMinutes / 60);
            const toleransiMinutes = totalMinutes % 60;
            document.getElementById('previewToleransi').textContent = 
                `${String(toleransiHours).padStart(2, '0')}:${String(toleransiMinutes).padStart(2, '0')}`;
        }
        
        // Hitung total jam kerja
        if (jamMasuk && jamPulang) {
            const [startH, startM] = jamMasuk.split(':').map(Number);
            const [endH, endM] = jamPulang.split(':').map(Number);
            const startTotal = startH * 60 + startM;
            const endTotal = endH * 60 + endM;
            const diffMinutes = endTotal - startTotal;
            const totalHours = Math.floor(diffMinutes / 60);
            const totalMinutes = diffMinutes % 60;
            
            if (totalMinutes > 0) {
                document.getElementById('totalJamKerja').textContent = `${totalHours} jam ${totalMinutes} menit`;
            } else {
                document.getElementById('totalJamKerja').textContent = `${totalHours} jam`;
            }
        }
    }
    
    jamMasukInput.addEventListener('change', updatePreview);
    jamPulangInput.addEventListener('change', updatePreview);
    toleransiInput.addEventListener('input', updatePreview);
    
    // Initial update
    updatePreview();
});

function resetPreview() {
    setTimeout(() => {
        document.querySelectorAll('input[type="time"], input[type="number"]').forEach(input => {
            input.dispatchEvent(new Event('change'));
        });
    }, 10);
}
</script>
@endsection