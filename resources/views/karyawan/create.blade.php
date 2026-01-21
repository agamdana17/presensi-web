@extends('layouts.app')

@section('title', 'Tambah Karyawan')
@section('subtitle', 'Tambah data karyawan baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Form Tambah Karyawan</h3>
            <p class="text-sm text-gray-600 mt-1">Lengkapi data karyawan di bawah ini</p>
        </div>

        <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <!-- Kode Karyawan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Karyawan <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="kode_karyawan" 
                       value="{{ old('kode_karyawan') }}"
                       placeholder="Contoh: 001, 002, 003"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('kode_karyawan') border-red-500 @enderror"
                       required>
                @error('kode_karyawan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Format: 3 digit angka (001, 002, dst)</p>
            </div>

            <!-- Nama -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="nama" 
                       value="{{ old('nama') }}"
                       placeholder="Nama lengkap karyawan"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('nama') border-red-500 @enderror"
                       required>
                @error('nama')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jabatan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jabatan <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="jabatan" 
                       value="{{ old('jabatan') }}"
                       placeholder="Contoh: Staff Produksi, Manager, Supervisor"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('jabatan') border-red-500 @enderror"
                       required>
                @error('jabatan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="email@example.com"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto Profil -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Foto Profil
                </label>
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0">
                        <div id="preview" class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" 
                               name="foto_profil" 
                               id="foto_profil"
                               accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent @error('foto_profil') border-red-500 @enderror"
                               onchange="previewImage(event)">
                        @error('foto_profil')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, max 2MB</p>
                    </div>
                </div>
            </div>

            <!-- Instruksi Face Recognition -->
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-rose-900 mb-2">Langkah Selanjutnya: Enroll Wajah</h4>
                        <ol class="text-sm text-rose-800 space-y-1 list-decimal list-inside">
                            <li>Setelah menyimpan data karyawan, buat folder <code class="bg-rose-100 px-1 rounded">dataset/{{ old('kode_karyawan', 'XXX') }}/</code></li>
                            <li>Jalankan script <code class="bg-rose-100 px-1 rounded">capture_face.py</code></li>
                            <li>Sesuaikan kode karyawan di script dengan kode yang baru dibuat</li>
                            <li>Capture wajah dan simpan sebagai <code class="bg-rose-100 px-1 rounded">wajah.jpg</code></li>
                            <li>Jalankan <code class="bg-rose-100 px-1 rounded">train_model.py</code> untuk update model</li>
                        </ol>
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
                    Simpan
                </button>
                <a href="{{ route('karyawan.index') }}" 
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
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection