@extends('layouts.app')

@section('title', 'Enroll Wajah Karyawan')
@section('subtitle', 'Rekam wajah untuk sistem face recognition')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Enroll Wajah - {{ $karyawan->nama }}</h3>
                    <p class="text-sm text-gray-600 mt-1">Kode: {{ $karyawan->kode_karyawan }} | {{ $karyawan->jabatan }}</p>
                </div>
                <a href="{{ route('karyawan.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Kembali
                </a>
            </div>
        </div>

        <div class="p-6">
            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex items-center">
                        <div id="step1" class="flex items-center justify-center w-10 h-10 bg-rose-600 text-white rounded-full font-bold">1</div>
                        <div class="flex-1 h-1 bg-rose-600 mx-2"></div>
                    </div>
                    <div class="flex-1 flex items-center">
                        <div id="step2" class="flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-600 rounded-full font-bold">2</div>
                        <div id="line2" class="flex-1 h-1 bg-gray-300 mx-2"></div>
                    </div>
                    <div class="flex-1 flex items-center">
                        <div id="step3" class="flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-600 rounded-full font-bold">3</div>
                    </div>
                </div>
                <div class="flex items-center justify-between mt-2 text-sm">
                    <span class="text-rose-600 font-semibold">Aktifkan Kamera</span>
                    <span class="text-gray-500">Deteksi Wajah</span>
                    <span class="text-gray-500">Selesai</span>
                </div>
            </div>

            <!-- Camera Section -->
            <div class="mb-6">
                <div class="relative bg-gray-900 rounded-lg overflow-hidden" style="aspect-ratio: 4/3;">
                    <video id="video" autoplay playsinline class="w-full h-full object-cover"></video>
                    <canvas id="canvas" class="hidden"></canvas>
                    
                    <!-- Face Detection Overlay -->
                    <canvas id="overlay" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
                    
                    <!-- Instructions Overlay -->
                    <div id="instructionOverlay" class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center">
                        <div class="text-center text-white p-8">
                            <svg class="w-20 h-20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <h3 class="text-2xl font-bold mb-2">Klik untuk Mulai</h3>
                            <p class="text-gray-300">Pastikan pencahayaan cukup dan wajah terlihat jelas</p>
                            <button id="startBtn" class="mt-6 bg-rose-600 hover:bg-rose-700 px-8 py-3 rounded-lg font-semibold transition">
                                Aktifkan Kamera
                            </button>
                        </div>
                    </div>

                    <!-- Processing Overlay -->
                    <div id="processingOverlay" class="absolute inset-0 bg-rose-600 bg-opacity-90 hidden items-center justify-center">
                        <div class="text-center text-white">
                            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-white mx-auto mb-4"></div>
                            <p class="text-xl font-bold">Menyimpan Data...</p>
                        </div>
                    </div>
                </div>

                <!-- Status Info -->
                <div class="mt-4 p-4 rounded-lg" id="statusBox">
                    <div class="flex items-center gap-3">
                        <div id="statusIcon"></div>
                        <div>
                            <p id="statusText" class="font-semibold">Menunggu aktivasi kamera...</p>
                            <p id="statusDetail" class="text-sm text-gray-600"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-rose-50 border border-rose-200 rounded-lg p-4">
                <h4 class="font-bold text-rose-900 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Panduan Enroll Wajah
                </h4>
                <ul class="text-sm text-rose-800 space-y-1 list-disc list-inside">
                    <li>Pastikan wajah menghadap ke depan dan tidak miring</li>
                    <li>Jaga jarak sekitar 50-100 cm dari kamera</li>
                    <li>Pastikan pencahayaan cukup dan merata</li>
                    <li>Lepas kacamata jika memungkinkan untuk hasil terbaik</li>
                    <li>Sistem akan otomatis mendeteksi dan menyimpan wajah</li>
                    <li>Proses capture otomatis ketika wajah terdeteksi dengan baik</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const overlay = document.getElementById('overlay');
const startBtn = document.getElementById('startBtn');
const instructionOverlay = document.getElementById('instructionOverlay');
const processingOverlay = document.getElementById('processingOverlay');
const statusBox = document.getElementById('statusBox');
const statusIcon = document.getElementById('statusIcon');
const statusText = document.getElementById('statusText');
const statusDetail = document.getElementById('statusDetail');

let stream = null;
let faceDetectionInterval = null;
let captureAttempts = 0;
const maxAttempts = 50; // Auto capture setelah 50 deteksi (sekitar 5 detik)

const API_URL = 'http://127.0.0.1:5000/api/enroll-face';

function updateStatus(status, text, detail = '', icon = '') {
    statusText.textContent = text;
    statusDetail.textContent = detail;
    
    const statusClasses = {
        waiting: 'bg-gray-100',
        active: 'bg-rose-100',
        detecting: 'bg-yellow-100',
        success: 'bg-green-100',
        error: 'bg-red-100'
    };
    
    statusBox.className = `mt-4 p-4 rounded-lg ${statusClasses[status] || 'bg-gray-100'}`;
    
    const icons = {
        waiting: '<svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        active: '<div class="w-3 h-3 bg-rose-500 rounded-full animate-pulse"></div>',
        detecting: '<svg class="w-6 h-6 text-yellow-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
        success: '<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
    };
    
    statusIcon.innerHTML = icons[status] || '';
}

function updateStep(step) {
    const steps = ['step1', 'step2', 'step3'];
    const lines = ['line2'];
    
    steps.forEach((s, i) => {
        const el = document.getElementById(s);
        if (i < step) {
            el.className = 'flex items-center justify-center w-10 h-10 bg-rose-600 text-white rounded-full font-bold';
        } else {
            el.className = 'flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-600 rounded-full font-bold';
        }
    });
    
    if (step > 1) {
        document.getElementById('line2').className = 'flex-1 h-1 bg-rose-600 mx-2';
    }
}

startBtn.addEventListener('click', async () => {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        video.srcObject = stream;
        instructionOverlay.classList.add('hidden');
        
        updateStatus('active', 'Kamera Aktif', 'Posisikan wajah Anda di tengah kamera');
        updateStep(2);
        
        // Start face detection
        setTimeout(startFaceDetection, 1000);
        
    } catch (error) {
        updateStatus('error', 'Gagal mengakses kamera', error.message);
        alert('Gagal mengakses kamera: ' + error.message);
    }
});

async function startFaceDetection() {
    faceDetectionInterval = setInterval(async () => {
        await detectAndDrawFace();
    }, 100); // Check setiap 100ms
}

async function detectAndDrawFace() {
    if (!video.videoWidth) return;
    
    // Set canvas size
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    overlay.width = video.videoWidth;
    overlay.height = video.videoHeight;
    
    const ctx = canvas.getContext('2d');
    const overlayCtx = overlay.getContext('2d');
    
    ctx.drawImage(video, 0, 0);
    overlayCtx.clearRect(0, 0, overlay.width, overlay.height);
    
    // Convert to base64 and send to API for detection
    const imageData = canvas.toDataURL('image/jpeg', 0.8);
    
    try {
        const response = await fetch('http://127.0.0.1:5000/api/detect-face', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image: imageData })
        });
        
        const data = await response.json();
        
        if (data.face_detected) {
            const face = data.faces[0];
            
            // Draw rectangle
            overlayCtx.strokeStyle = '#10B981';
            overlayCtx.lineWidth = 3;
            overlayCtx.strokeRect(face.x, face.y, face.w, face.h);
            
            // Draw label
            overlayCtx.fillStyle = '#10B981';
            overlayCtx.fillRect(face.x, face.y - 30, face.w, 30);
            overlayCtx.fillStyle = 'white';
            overlayCtx.font = 'bold 16px Arial';
            overlayCtx.fillText('Wajah Terdeteksi', face.x + 5, face.y - 8);
            
            captureAttempts++;
            updateStatus('detecting', 'Wajah Terdeteksi!', `Menunggu capture otomatis... (${captureAttempts}/${maxAttempts})`);
            
            // Auto capture setelah beberapa deteksi berhasil
            if (captureAttempts >= maxAttempts) {
                clearInterval(faceDetectionInterval);
                await saveEnrollment(imageData);
            }
        } else {
            captureAttempts = 0;
            updateStatus('active', 'Mencari Wajah...', 'Posisikan wajah di depan kamera');
        }
    } catch (error) {
        console.error('Detection error:', error);
    }
}

async function saveEnrollment(imageData) {
    processingOverlay.classList.remove('hidden');
    processingOverlay.classList.add('flex');
    updateStatus('active', 'Menyimpan Data Wajah...', 'Mohon tunggu');
    
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                kode_karyawan: '{{ $karyawan->kode_karyawan }}',
                image: imageData
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            updateStep(3);
            updateStatus('success', 'Enroll Berhasil!', 'Data wajah telah tersimpan');
            
            // Show success message
            processingOverlay.innerHTML = `
                <div class="text-center text-white">
                    <svg class="w-20 h-20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-2xl font-bold mb-4">Enroll Berhasil!</h3>
                    <p class="mb-6">Wajah {{ $karyawan->nama }} telah tersimpan</p>
                    <div class="space-x-3">
                        <a href="{{ route('karyawan.index') }}" class="inline-block bg-white text-rose-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
                            Kembali ke Daftar Karyawan
                        </a>
                        <button onclick="location.reload()" class="inline-block bg-rose-800 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-900">
                            Enroll Ulang
                        </button>
                    </div>
                </div>
            `;
            
            // Stop camera
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
            
        } else {
            throw new Error(data.message || 'Gagal menyimpan data');
        }
        
    } catch (error) {
        processingOverlay.classList.add('hidden');
        updateStatus('error', 'Gagal Menyimpan', error.message);
        alert('Error: ' + error.message);
        captureAttempts = 0;
        startFaceDetection();
    }
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
    if (faceDetectionInterval) {
        clearInterval(faceDetectionInterval);
    }
});
</script>
@endsection