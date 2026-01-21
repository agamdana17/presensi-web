@extends('layouts.app')

@section('title', 'Presensi Face Recognition')
@section('subtitle', 'Scan wajah untuk presensi masuk/pulang')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kamera Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Kamera Presensi</h3>
                            <p class="text-sm text-gray-600 mt-1">Sistem akan otomatis mendeteksi wajah</p>
                        </div>
                        <div id="statusBadge" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg font-semibold flex items-center gap-2">
                            <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                            Nonaktif
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Video Preview -->
                    <div class="relative bg-gray-900 rounded-lg overflow-hidden" style="aspect-ratio: 4/3;">
                        <video id="video" autoplay playsinline class="w-full h-full object-cover"></video>
                        <canvas id="canvas" class="hidden"></canvas>
                        
                        <!-- Overlay for face detection -->
                        <canvas id="overlay" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>

                        <!-- Start Overlay -->
                        <div id="startOverlay" class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-center">
                            <button id="startCamera" class="bg-rose-600 hover:bg-rose-700 text-white px-8 py-4 rounded-lg text-lg font-semibold transition flex items-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                Aktifkan Kamera
                            </button>
                        </div>

                        <!-- Processing Overlay -->
                        <div id="processingOverlay" class="absolute inset-0 bg-rose-600 bg-opacity-90 hidden items-center justify-center">
                            <div class="text-center text-white">
                                <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-white mx-auto mb-4"></div>
                                <p class="text-xl font-bold">Memproses Presensi...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Display -->
                    <div class="mt-4 space-y-3">
                        <!-- Detection Info -->
                        <div id="detectionInfo" class="hidden p-4 bg-rose-50 border-l-4 border-rose-500 rounded">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-rose-900" id="detectedName">Mendeteksi...</p>
                                    <p class="text-sm text-rose-700" id="detectedInfo"></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-rose-600">Confidence</p>
                                    <p class="text-2xl font-bold text-rose-900" id="confidenceScore">-</p>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="w-full bg-rose-200 rounded-full h-2">
                                    <div id="confidenceBar" class="bg-rose-600 h-2 rounded-full transition-all" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Info -->
                        <div id="statusInfo" class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p id="statusMessage" class="text-sm text-gray-600">Klik tombol untuk mulai presensi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Current Time -->
            <div class="bg-gradient-to-br from-rose-500 to-rose-700 text-white rounded-xl shadow-md p-6">
                <p class="text-sm opacity-90 mb-2">{{ \Carbon\Carbon::now()->isoFormat('dddd') }}</p>
                <p class="text-lg font-semibold mb-1">{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                <p id="currentTime" class="text-4xl font-bold"></p>
            </div>

            <!-- Result Card -->
            <div id="resultCard" class="bg-white rounded-xl shadow-md p-6 hidden">
                <div id="resultContent"></div>
            </div>

            <!-- Instructions -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Cara Menggunakan
                </h4>
                <ol class="text-sm text-gray-600 space-y-2">
                    <li class="flex gap-2">
                        <span class="font-semibold text-rose-600">1.</span>
                        <span>Klik "Aktifkan Kamera"</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-semibold text-rose-600">2.</span>
                        <span>Posisikan wajah di depan kamera</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-semibold text-rose-600">3.</span>
                        <span>Sistem otomatis mendeteksi & memproses</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-semibold text-rose-600">4.</span>
                        <span>Tunggu konfirmasi presensi</span>
                    </li>
                </ol>
            </div>

            <!-- Today's Stats -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h4 class="font-bold text-gray-800 mb-3">Presensi Hari Ini</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Hadir:</span>
                        <span class="font-semibold text-green-600">{{ \App\Models\Presensi::whereDate('tanggal', today())->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Belum Absen:</span>
                        <span class="font-semibold text-red-600">{{ \App\Models\Karyawan::where('status', 'aktif')->count() - \App\Models\Presensi::whereDate('tanggal', today())->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API_URL = 'http://127.0.0.1:5000/api/recognize';
const DETECT_URL = 'http://127.0.0.1:5000/api/detect-face';

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const overlay = document.getElementById('overlay');
const startCamera = document.getElementById('startCamera');
const startOverlay = document.getElementById('startOverlay');
const processingOverlay = document.getElementById('processingOverlay');
const statusBadge = document.getElementById('statusBadge');
const statusMessage = document.getElementById('statusMessage');
const detectionInfo = document.getElementById('detectionInfo');
const detectedName = document.getElementById('detectedName');
const detectedInfo = document.getElementById('detectedInfo');
const confidenceScore = document.getElementById('confidenceScore');
const confidenceBar = document.getElementById('confidenceBar');
const resultCard = document.getElementById('resultCard');
const resultContent = document.getElementById('resultContent');

let stream = null;
let detectionInterval = null;
let lastProcessedFace = null;
let processingInProgress = false;

// Update current time
function updateTime() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    document.getElementById('currentTime').textContent = timeStr;
}
setInterval(updateTime, 1000);
updateTime();

// Update status badge
function updateStatusBadge(status, text) {
    const colors = {
        inactive: { bg: 'bg-gray-100', text: 'text-gray-600', dot: 'bg-gray-400' },
        active: { bg: 'bg-green-100', text: 'text-green-600', dot: 'bg-green-500' },
        detecting: { bg: 'bg-yellow-100', text: 'text-yellow-600', dot: 'bg-yellow-500' },
        processing: { bg: 'bg-rose-100', text: 'text-rose-600', dot: 'bg-rose-500' },
        error: { bg: 'bg-red-100', text: 'text-red-600', dot: 'bg-red-500' }
    };
    
    const color = colors[status] || colors.inactive;
    statusBadge.className = `px-4 py-2 ${color.bg} ${color.text} rounded-lg font-semibold flex items-center gap-2`;
    statusBadge.innerHTML = `<div class="w-2 h-2 ${color.dot} rounded-full animate-pulse"></div>${text}`;
}

// Start Camera
startCamera.addEventListener('click', async () => {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        video.srcObject = stream;
        startOverlay.classList.add('hidden');
        
        updateStatusBadge('active', 'Kamera Aktif');
        statusMessage.textContent = 'Posisikan wajah di depan kamera';
        
        // Start detection after video is loaded
        video.addEventListener('loadeddata', () => {
            setTimeout(startDetection, 500);
        });
        
    } catch (error) {
        updateStatusBadge('error', 'Error');
        statusMessage.textContent = 'Gagal mengakses kamera: ' + error.message;
        alert('Gagal mengakses kamera. Pastikan Anda memberikan izin akses kamera.');
    }
});

// Start detection loop
function startDetection() {
    detectionInterval = setInterval(async () => {
        if (!processingInProgress) {
            await detectFace();
        }
    }, 200); // Check setiap 200ms
}

// Detect face
async function detectFace() {
    if (!video.videoWidth) return;
    
    // Setup canvas
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    overlay.width = video.videoWidth;
    overlay.height = video.videoHeight;
    
    const ctx = canvas.getContext('2d');
    const overlayCtx = overlay.getContext('2d');
    
    ctx.drawImage(video, 0, 0);
    overlayCtx.clearRect(0, 0, overlay.width, overlay.height);
    
    const imageData = canvas.toDataURL('image/jpeg', 0.7);
    
    try {
        // Detect face
        const detectResponse = await fetch(DETECT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image: imageData })
        });
        
        const detectData = await detectResponse.json();
        
        if (detectData.face_detected && detectData.faces.length > 0) {
            const face = detectData.faces[0];
            
            // Draw rectangle
            overlayCtx.strokeStyle = '#10B981';
            overlayCtx.lineWidth = 4;
            overlayCtx.strokeRect(face.x, face.y, face.w, face.h);
            
            // Draw corner indicators
            const cornerLength = 20;
            overlayCtx.lineWidth = 6;
            // Top-left
            overlayCtx.beginPath();
            overlayCtx.moveTo(face.x, face.y + cornerLength);
            overlayCtx.lineTo(face.x, face.y);
            overlayCtx.lineTo(face.x + cornerLength, face.y);
            overlayCtx.stroke();
            // Top-right
            overlayCtx.beginPath();
            overlayCtx.moveTo(face.x + face.w - cornerLength, face.y);
            overlayCtx.lineTo(face.x + face.w, face.y);
            overlayCtx.lineTo(face.x + face.w, face.y + cornerLength);
            overlayCtx.stroke();
            // Bottom-left
            overlayCtx.beginPath();
            overlayCtx.moveTo(face.x, face.y + face.h - cornerLength);
            overlayCtx.lineTo(face.x, face.y + face.h);
            overlayCtx.lineTo(face.x + cornerLength, face.y + face.h);
            overlayCtx.stroke();
            // Bottom-right
            overlayCtx.beginPath();
            overlayCtx.moveTo(face.x + face.w - cornerLength, face.y + face.h);
            overlayCtx.lineTo(face.x + face.w, face.y + face.h);
            overlayCtx.lineTo(face.x + face.w, face.y + face.h - cornerLength);
            overlayCtx.stroke();
            
            updateStatusBadge('detecting', 'Mendeteksi...');
            statusMessage.textContent = 'Wajah terdeteksi, memproses...';
            
            // Auto-process face recognition
            await processFaceRecognition(imageData);
            
        } else {
            updateStatusBadge('active', 'Mencari Wajah');
            statusMessage.textContent = 'Posisikan wajah di depan kamera';
            detectionInfo.classList.add('hidden');
        }
        
    } catch (error) {
        console.error('Detection error:', error);
    }
}

// Process face recognition
async function processFaceRecognition(imageData) {
    if (processingInProgress) return;
    
    processingInProgress = true;
    updateStatusBadge('processing', 'Memproses');
    processingOverlay.classList.remove('hidden');
    processingOverlay.classList.add('flex');
    
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image: imageData })
        });
        
        const data = await response.json();
        
        processingOverlay.classList.add('hidden');
        processingOverlay.classList.remove('flex');
        
        if (data.success) {
            // Success - stop detection
            clearInterval(detectionInterval);
            updateStatusBadge('active', 'Berhasil ✓');
            
            // Show success info
            detectionInfo.classList.remove('hidden');
            detectionInfo.className = 'p-4 bg-green-50 border-l-4 border-green-500 rounded';
            detectedName.textContent = `${data.karyawan.nama} (${data.karyawan.kode})`;
            detectedName.className = 'font-semibold text-green-900';
            detectedInfo.textContent = `${data.action === 'masuk' ? 'Absen Masuk' : 'Absen Pulang'} - ${data.waktu}`;
            detectedInfo.className = 'text-sm text-green-700';
            confidenceScore.textContent = data.confidence;
            confidenceScore.className = 'text-2xl font-bold text-green-900';
            
            const confPercentage = Math.max(0, 100 - (data.confidence / 1.2));
            confidenceBar.style.width = `${confPercentage}%`;
            confidenceBar.className = 'bg-green-600 h-2 rounded-full transition-all';
            
            // Show result card
            resultContent.innerHTML = `
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">${data.action === 'masuk' ? 'Absen Masuk Berhasil!' : 'Absen Pulang Berhasil!'}</h3>
                    <div class="space-y-2 text-sm text-left mt-4 bg-gray-50 p-4 rounded-lg">
                        <p><strong>Nama:</strong> ${data.karyawan.nama}</p>
                        <p><strong>Kode:</strong> ${data.karyawan.kode}</p>
                        <p><strong>Jabatan:</strong> ${data.karyawan.jabatan}</p>
                        <p><strong>Waktu:</strong> ${data.waktu}</p>
                        <p><strong>Akurasi:</strong> ${confPercentage.toFixed(1)}%</p>
                    </div>
                    <button onclick="location.reload()" class="mt-4 w-full bg-rose-600 text-white px-4 py-2 rounded-lg hover:bg-rose-700 transition">
                        Presensi Lagi
                    </button>
                </div>
            `;
            resultCard.classList.remove('hidden');
            
            statusMessage.textContent = 'Presensi berhasil direkam!';
            
            // Play success sound
            playSuccessSound();
            
        } else {
            // Failed - continue detection
            updateStatusBadge('active', 'Mencari Wajah');
            detectionInfo.classList.remove('hidden');
            detectionInfo.className = 'p-4 bg-red-50 border-l-4 border-red-500 rounded';
            detectedName.textContent = 'Tidak Dikenali';
            detectedName.className = 'font-semibold text-red-900';
            detectedInfo.textContent = data.message;
            detectedInfo.className = 'text-sm text-red-700';
            confidenceScore.textContent = data.confidence || '-';
            confidenceScore.className = 'text-2xl font-bold text-red-900';
            confidenceBar.style.width = '0%';
            
            statusMessage.textContent = data.message;
        }
        
    } catch (error) {
        processingOverlay.classList.add('hidden');
        updateStatusBadge('error', 'Error');
        statusMessage.textContent = 'Gagal terhubung ke server. Pastikan API Python berjalan.';
        console.error('API error:', error);
    } finally {
        processingInProgress = false;
    }
}

function playSuccessSound() {
    const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIF2i77eeaTRAMUKfj8LZjHAY4kdfy');
    audio.play().catch(() => {});
}

// Cleanup
window.addEventListener('beforeunload', () => {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
    if (detectionInterval) {
        clearInterval(detectionInterval);
    }
});
</script>
@endsection