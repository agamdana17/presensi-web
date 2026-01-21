@extends('layouts.app')

@section('title', 'Edit Karyawan')
@section('subtitle', 'Update data karyawan')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Form Edit Karyawan</h3>
            <p class="text-sm text-gray-600 mt-1">Update data karyawan: {{ $karyawan->nama }}</p>
        </div>

        <form action="{{ route('karyawan.update', $karyawan->kode_karyawan) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <!-- Kode Karyawan (Read-only) -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Karyawan
                </label>
                <input type="text" 
                       value="{{ $karyawan->kode_karyawan }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                       readonly>
                <p class="mt-1 text-xs text-gray-500">Kode karyawan tidak dapat diubah</p>
            </div>

            <!-- Nama -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="nama" 
                       value="{{ old('nama', $karyawan->nama) }}"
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
                       value="{{ old('jabatan', $karyawan->jabatan) }}"
                       placeholder="Contoh: Staff Produksi, Manager, Supervisor"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jabatan') border-red-500 @enderror"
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
                       value="{{ old('email', $karyawan->email) }}"
                       placeholder="email@example.com"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('status') border-red-500 @enderror"
                        required>
                    <option value="aktif" {{ old('status', $karyawan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $karyawan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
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
                            @if($karyawan->foto_profil)
                                <img src="{{ Storage::url($karyawan->foto_profil) }}" 
                                     alt="{{ $karyawan->nama }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold text-2xl">
                                    {{ substr($karyawan->nama, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" 
                               name="foto_profil" 
                               id="foto_profil"
                               accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('foto_profil') border-red-500 @enderror"
                               onchange="previewImage(event)">
                        @error('foto_profil')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, max 2MB. Kosongkan jika tidak ingin mengubah.</p>
                    </div>
                </div>
            </div>

            <!-- Info Face Recognition -->
            @if($karyawan->status == 'aktif')
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-yellow-900 mb-2">Perhatian: Update Face Recognition</h4>
                        <p class="text-sm text-yellow-800">
                            Jika mengubah data karyawan, pastikan untuk:
                        </p>
                        <ul class="text-sm text-yellow-800 mt-2 space-y-1 list-disc list-inside">
                            <li>Re-capture wajah jika diperlukan</li>
                            <li>Jalankan ulang <code class="bg-yellow-100 px-1 rounded">train_model.py</code></li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <!-- Buttons -->
            <div class="flex items-center gap-3 pt-6 border-t border-gray-200">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update
                </button>
                <a href="{{ route('karyawan.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
                <div class="flex-1"></div>
                <form action="{{ route('karyawan.destroy', $karyawan->kode_karyawan) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Yakin ingin menghapus karyawan ini? Data presensi juga akan terhapus!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="text-red-600 hover:text-red-700 px-4 py-2 border border-red-300 rounded-lg hover:bg-red-50 transition">
                        Hapus Karyawan
                    </button>
                </form>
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