@extends('layouts.app')

@section('title', 'Edit Presensi')
@section('subtitle', 'Update data presensi karyawan')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Form Edit Presensi</h3>
            <p class="text-sm text-gray-600 mt-1">
                {{ $presensi->karyawan->nama ?? '-' }} - {{ \Carbon\Carbon::parse($presensi->tanggal)->isoFormat('DD MMMM Y') }}
            </p>
        </div>

        <form action="{{ route('presensi.update', $presensi->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <!-- Info Karyawan -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Kode Karyawan:</span>
                        <span class="font-semibold ml-2">{{ $presensi->kode_karyawan }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Nama:</span>
                        <span class="font-semibold ml-2">{{ $presensi->karyawan->nama ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold ml-2">{{ \Carbon\Carbon::parse($presensi->tanggal)->format('d/m/Y') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Jabatan:</span>
                        <span class="font-semibold ml-2">{{ $presensi->karyawan->jabatan ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-green-500 transition {{ $presensi->status == 'hadir' ? 'border-green-500 bg-green-50' : '' }}">
                        <input type="radio" name="status" value="hadir" {{ old('status', $presensi->status) == 'hadir' ? 'checked' : '' }} class="sr-only">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Hadir</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-yellow-500 transition {{ $presensi->status == 'terlambat' ? 'border-yellow-500 bg-yellow-50' : '' }}">
                        <input type="radio" name="status" value="terlambat" {{ old('status', $presensi->status) == 'terlambat' ? 'checked' : '' }} class="sr-only">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Terlambat</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-blue-500 transition {{ $presensi->status == 'izin' ? 'border-blue-500 bg-blue-50' : '' }}">
                        <input type="radio" name="status" value="izin" {{ old('status', $presensi->status) == 'izin' ? 'checked' : '' }} class="sr-only">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="text-sm font-semibold">Izin</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-purple-500 transition {{ $presensi->status == 'sakit' ? 'border-purple-500 bg-purple-50' : '' }}">
                        <input type="radio" name="status" value="sakit" {{ old('status', $presensi->status) == 'sakit' ? 'checked' : '' }} class="sr-only">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Sakit</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-red-500 transition {{ $presensi->status == 'alpha' ? 'border-red-500 bg-red-50' : '' }}">
                        <input type="radio" name="status" value="alpha" {{ old('status', $presensi->status) == 'alpha' ? 'checked' : '' }} class="sr-only">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto mb-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span class="text-sm font-semibold">Alpha</span>
                        </div>
                    </label>
                </div>
                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam Masuk & Keluar -->
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jam Masuk
                    </label>
                    <input type="time" 
                           name="jam_masuk" 
                           value="{{ old('jam_masuk', $presensi->jam_masuk ? \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i') : '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jam Keluar
                    </label>
                    <input type="time" 
                           name="jam_keluar" 
                           value="{{ old('jam_keluar', $presensi->jam_keluar ? \Carbon\Carbon::parse($presensi->jam_keluar)->format('H:i') : '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Keterangan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan
                </label>
                <textarea name="keterangan" 
                          rows="4"
                          placeholder="Alasan izin, sakit, atau keterangan lainnya..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('keterangan', $presensi->keterangan) }}</textarea>
            </div>

            <!-- Foto Bukti Current -->
            @if($presensi->foto_bukti)
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Bukti Saat Ini</label>
                <img src="{{ asset('foto/' . $presensi->foto_bukti) }}" 
                     alt="Bukti" 
                     class="max-w-xs rounded-lg border">
            </div>
            @endif

            <!-- Upload Foto Baru -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Upload Foto Bukti Baru (Opsional)
                </label>
                <input type="file" 
                       name="foto_bukti" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       onchange="previewImage(event)">
                <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah foto</p>
                
                <div id="preview" class="mt-3 hidden">
                    <img id="previewImg" src="" class="max-w-xs rounded-lg border">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-3 pt-6 border-t border-gray-200">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Presensi
                </button>
                <a href="{{ route('presensi.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const previewImg = document.getElementById('previewImg');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

// Style for selected radio button
document.querySelectorAll('input[type="radio"][name="status"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('label:has(input[name="status"])').forEach(label => {
            label.classList.remove('border-green-500', 'bg-green-50', 'border-yellow-500', 'bg-yellow-50', 'border-blue-500', 'bg-blue-50', 'border-purple-500', 'bg-purple-50', 'border-red-500', 'bg-red-50');
        });
        if (this.checked) {
            const value = this.value;
            const colors = {
                'hadir': ['border-green-500', 'bg-green-50'],
                'terlambat': ['border-yellow-500', 'bg-yellow-50'],
                'izin': ['border-blue-500', 'bg-blue-50'],
                'sakit': ['border-purple-500', 'bg-purple-50'],
                'alpha': ['border-red-500', 'bg-red-50']
            };
            this.closest('label').classList.add(...colors[value]);
        }
    });
});
</script>
@endsection