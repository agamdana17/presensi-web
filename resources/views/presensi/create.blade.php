@extends('layouts.app')

@section('title', 'Tambah Presensi Manual')
@section('subtitle', 'Input presensi izin, sakit, atau manual')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Form Presensi Manual</h3>
            <p class="text-sm text-gray-600 mt-1">Untuk input izin, sakit, atau koreksi presensi</p>
        </div>

        <form action="{{ route('presensi.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <!-- Karyawan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Karyawan <span class="text-red-500">*</span>
                </label>
                <select name="kode_karyawan" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 @error('kode_karyawan') border-red-500 @enderror"
                        required>
                    <option value="">Pilih Karyawan</option>
                    @foreach($karyawan as $k)
                        <option value="{{ $k->kode_karyawan }}" {{ old('kode_karyawan') == $k->kode_karyawan ? 'selected' : '' }}>
                            {{ $k->kode_karyawan }} - {{ $k->nama }} ({{ $k->jabatan }})
                        </option>
                    @endforeach
                </select>
                @error('kode_karyawan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       name="tanggal" 
                       value="{{ old('tanggal', date('Y-m-d')) }}"
                       max="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 @error('tanggal') border-red-500 @enderror"
                       required>
                @error('tanggal')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-green-500 transition">
                        <input type="radio" name="status" value="hadir" {{ old('status') == 'hadir' ? 'checked' : '' }} class="sr-only" onchange="toggleJamFields(this.value)">
                        <div class="text-center status-option">
                            <svg class="w-8 h-8 mx-auto mb-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Hadir</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-yellow-500 transition">
                        <input type="radio" name="status" value="terlambat" {{ old('status') == 'terlambat' ? 'checked' : '' }} class="sr-only" onchange="toggleJamFields(this.value)">
                        <div class="text-center status-option">
                            <svg class="w-8 h-8 mx-auto mb-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Terlambat</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-rose-500 transition">
                        <input type="radio" name="status" value="izin" {{ old('status') == 'izin' ? 'checked' : '' }} class="sr-only" onchange="toggleJamFields(this.value)">
                        <div class="text-center status-option">
                            <svg class="w-8 h-8 mx-auto mb-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="text-sm font-semibold">Izin</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-purple-500 transition">
                        <input type="radio" name="status" value="sakit" {{ old('status') == 'sakit' ? 'checked' : '' }} class="sr-only" onchange="toggleJamFields(this.value)">
                        <div class="text-center status-option">
                            <svg class="w-8 h-8 mx-auto mb-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="text-sm font-semibold">Sakit</span>
                        </div>
                    </label>

                    <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-red-500 transition">
                        <input type="radio" name="status" value="alpha" {{ old('status') == 'alpha' ? 'checked' : '' }} class="sr-only" onchange="toggleJamFields(this.value)">
                        <div class="text-center status-option">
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

            <!-- Jam Masuk & Keluar (Opsional untuk Izin/Sakit) -->
            <div id="jamFields" class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jam Masuk <span class="text-gray-400">(Opsional)</span>
                    </label>
                    <input type="time" 
                           name="jam_masuk" 
                           value="{{ old('jam_masuk') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jam Keluar <span class="text-gray-400">(Opsional)</span>
                    </label>
                    <input type="time" 
                           name="jam_keluar" 
                           value="{{ old('jam_keluar') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <!-- Keterangan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan <span class="text-red-500" id="keteranganRequired">*</span>
                </label>
                <textarea name="keterangan" 
                          rows="4"
                          placeholder="Alasan izin, sakit, atau keterangan lainnya..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 @error('keterangan') border-red-500 @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Wajib diisi untuk status Izin, Sakit, atau Alpha</p>
            </div>

            <!-- Upload Bukti -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Upload Bukti (Surat Keterangan)
                </label>
                <input type="file" 
                       name="foto_bukti" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500"
                       onchange="previewImage(event)">
                <p class="mt-1 text-xs text-gray-500">Upload surat izin, surat sakit, atau foto bukti lainnya (Max 2MB)</p>
                
                <div id="preview" class="mt-3 hidden">
                    <img id="previewImg" src="" class="max-w-xs rounded-lg border">
                </div>
            </div>

            <!-- Info -->
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-sm text-rose-800">
                        <p class="font-semibold mb-1">Panduan Pengisian:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Hadir/Terlambat:</strong> Isi jam masuk dan keluar</li>
                            <li><strong>Izin/Sakit:</strong> Wajib isi keterangan dan upload bukti jika ada</li>
                            <li><strong>Alpha:</strong> Untuk karyawan yang tidak hadir tanpa keterangan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-3 pt-6 border-t border-gray-200">
                <button type="submit" 
                        class="bg-rose-600 hover:bg-rose-700 text-white px-6 py-2 rounded-lg flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Presensi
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
function toggleJamFields(status) {
    const jamFields = document.getElementById('jamFields');
    const keteranganRequired = document.getElementById('keteranganRequired');
    
    if (status === 'izin' || status === 'sakit' || status === 'alpha') {
        jamFields.style.opacity = '0.5';
        keteranganRequired.style.display = 'inline';
    } else {
        jamFields.style.opacity = '1';
        keteranganRequired.style.display = 'none';
    }
}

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
        document.querySelectorAll('.status-option').forEach(option => {
            option.parentElement.parentElement.classList.remove('border-rose-500', 'bg-rose-50');
        });
        if (this.checked) {
            this.parentElement.querySelector('.status-option').parentElement.parentElement.classList.add('border-rose-500', 'bg-rose-50');
        }
    });
});
</script>

<style>
input[type="radio"]:checked ~ .status-option {
    transform: scale(1.05);
}
</style>
@endsection