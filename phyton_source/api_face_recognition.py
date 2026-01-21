from flask import Flask, request, jsonify
from flask_cors import CORS
import cv2
import numpy as np
import base64
import mysql.connector
from datetime import datetime, time
from db_config import DB_CONFIG
from data_karyawan import get_karyawan_data
import os

app = Flask(__name__)
CORS(app)

# Load model
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model.yml")
DATASET_DIR = os.path.join(BASE_DIR, "..", "dataset")
LOG_FOTO_DIR = r"C:\laragon\www\presensi-web\public\foto"
os.makedirs(LOG_FOTO_DIR, exist_ok=True)
os.makedirs(DATASET_DIR, exist_ok=True)

face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

model = cv2.face.LBPHFaceRecognizer_create()
if os.path.exists(MODEL_PATH):
    model.read(MODEL_PATH)
    print("✅ Model loaded successfully")
else:
    print("⚠️  Model belum ada. Jalankan train_model.py terlebih dahulu")

# Fungsi untuk mendapatkan settings
def get_settings():
    try:
        db = mysql.connector.connect(**DB_CONFIG)
        cursor = db.cursor(dictionary=True)
        cursor.execute("SELECT * FROM settings")
        results = cursor.fetchall()
        cursor.close()
        db.close()
        
        settings = {}
        for row in results:
            settings[row['key']] = row['value']
        
        return settings
    except Exception as e:
        print(f"Error getting settings: {e}")
        return {
            'jam_masuk': '08:00',
            'jam_pulang': '17:00',
            'toleransi_terlambat': '15'
        }

# Fungsi untuk cek status terlambat
def check_status_terlambat(jam_masuk_str):
    try:
        settings = get_settings()
        jam_masuk_setting = datetime.strptime(settings['jam_masuk'], '%H:%M').time()
        toleransi = int(settings['toleransi_terlambat'])
        
        # Parse jam masuk karyawan
        jam_masuk_karyawan = datetime.strptime(jam_masuk_str, '%H:%M:%S').time()
        
        # Hitung batas toleransi
        jam_masuk_datetime = datetime.combine(datetime.today(), jam_masuk_setting)
        batas_toleransi = (jam_masuk_datetime.replace(second=0, microsecond=0) + 
                          datetime.timedelta(minutes=toleransi)).time()
        
        # Cek terlambat
        if jam_masuk_karyawan > batas_toleransi:
            return 'terlambat'
        else:
            return 'hadir'
            
    except Exception as e:
        print(f"Error checking status: {e}")
        return 'hadir'

# API untuk deteksi wajah saja (tanpa recognition)
@app.route('/api/detect-face', methods=['POST'])
def detect_face():
    try:
        data = request.get_json()
        
        # Decode base64 image
        image_data = data['image'].split(',')[1]
        image_bytes = base64.b64decode(image_data)
        nparr = np.frombuffer(image_bytes, np.uint8)
        frame = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        # Detect face
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = face_cascade.detectMultiScale(gray, 1.3, 5)
        
        if len(faces) == 0:
            return jsonify({
                'face_detected': False,
                'faces': []
            })
        
        # Return face coordinates
        faces_data = []
        for (x, y, w, h) in faces:
            faces_data.append({
                'x': int(x),
                'y': int(y),
                'w': int(w),
                'h': int(h)
            })
        
        return jsonify({
            'face_detected': True,
            'faces': faces_data
        })
        
    except Exception as e:
        return jsonify({
            'face_detected': False,
            'error': str(e)
        })

# API untuk enroll wajah karyawan baru
@app.route('/api/enroll-face', methods=['POST'])
def enroll_face():
    try:
        data = request.get_json()
        kode_karyawan = data['kode_karyawan']
        
        # Decode base64 image
        image_data = data['image'].split(',')[1]
        image_bytes = base64.b64decode(image_data)
        nparr = np.frombuffer(image_bytes, np.uint8)
        frame = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        # Detect face
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = face_cascade.detectMultiScale(gray, 1.3, 5)
        
        if len(faces) == 0:
            return jsonify({
                'success': False,
                'message': 'Wajah tidak terdeteksi'
            })
        
        # Get first face
        (x, y, w, h) = faces[0]
        face_img = gray[y:y+h, x:x+w]
        
        # Save face image
        karyawan_dir = os.path.join(DATASET_DIR, kode_karyawan)
        os.makedirs(karyawan_dir, exist_ok=True)
        
        face_path = os.path.join(karyawan_dir, "wajah.jpg")
        cv2.imwrite(face_path, face_img)
        
        # Re-train model
        import subprocess
        train_script = os.path.join(BASE_DIR, "train_model.py")
        subprocess.run(['python', train_script], check=True)
        
        # Reload model
        global model
        model = cv2.face.LBPHFaceRecognizer_create()
        model.read(MODEL_PATH)
        
        return jsonify({
            'success': True,
            'message': 'Wajah berhasil di-enroll',
            'kode_karyawan': kode_karyawan
        })
        
    except Exception as e:
        print(f"Error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Terjadi kesalahan: {str(e)}'
        })

# API untuk presensi
@app.route('/api/recognize', methods=['POST'])
def recognize_face():
    try:
        data = request.get_json()
        
        # Decode base64 image
        image_data = data['image'].split(',')[1]
        image_bytes = base64.b64decode(image_data)
        nparr = np.frombuffer(image_bytes, np.uint8)
        frame = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        # Detect face
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = face_cascade.detectMultiScale(gray, 1.3, 5)
        
        if len(faces) == 0:
            return jsonify({
                'success': False,
                'message': 'Wajah tidak terdeteksi'
            })
        
        # Get first face
        (x, y, w, h) = faces[0]
        face_img = cv2.resize(gray[y:y+h, x:x+w], (200, 200))
        
        # Predict
        label, confidence = model.predict(face_img)
        
        if confidence >= 120:
            return jsonify({
                'success': False,
                'message': 'Wajah tidak dikenali',
                'confidence': int(confidence)
            })
        
        # Get karyawan data
        user_id = str(label).zfill(3)
        karyawan_data = get_karyawan_data()
        karyawan = karyawan_data.get(user_id, {"nama": "Unknown", "jabatan": "-"})
        
        # Save photo
        now = datetime.now()
        img_name = f"{user_id}_{now.strftime('%Y%m%d_%H%M%S')}.jpg"
        img_path = os.path.join(LOG_FOTO_DIR, img_name)
        cv2.imwrite(img_path, frame)
        
        # Check if already present today
        db = mysql.connector.connect(**DB_CONFIG)
        cursor = db.cursor(dictionary=True)
        
        cursor.execute(
            "SELECT id, jam_masuk, jam_keluar FROM presensi WHERE kode_karyawan = %s AND tanggal = %s",
            (user_id, now.strftime("%Y-%m-%d"))
        )
        result = cursor.fetchone()
        
        action = None
        status = 'hadir'
        
        if result is None:
            # ABSEN MASUK - Cek status terlambat
            jam_masuk_str = now.strftime("%H:%M:%S")
            status = check_status_terlambat(jam_masuk_str)
            
            sql = """
            INSERT INTO presensi
            (kode_karyawan, tanggal, jam_masuk, foto_bukti, confidence, status)
            VALUES (%s, %s, %s, %s, %s, %s)
            """
            cursor.execute(sql, (
                user_id,
                now.strftime("%Y-%m-%d"),
                jam_masuk_str,
                img_name,
                int(confidence),
                status
            ))
            action = 'masuk'
            
        elif result['jam_keluar'] is None:
            # ABSEN PULANG
            sql = "UPDATE presensi SET jam_keluar = %s WHERE id = %s"
            cursor.execute(sql, (now.strftime("%H:%M:%S"), result['id']))
            action = 'pulang'
            
        else:
            # SUDAH LENGKAP
            cursor.close()
            db.close()
            return jsonify({
                'success': False,
                'message': 'Anda sudah absen masuk dan pulang hari ini'
            })
        
        db.commit()
        cursor.close()
        db.close()
        
        return jsonify({
            'success': True,
            'action': action,
            'status': status,
            'karyawan': {
                'kode': user_id,
                'nama': karyawan['nama'],
                'jabatan': karyawan['jabatan']
            },
            'waktu': now.strftime('%H:%M:%S'),
            'confidence': int(confidence),
            'foto': img_name
        })
        
    except Exception as e:
        print(f"Error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Terjadi kesalahan: {str(e)}'
        })

@app.route('/api/test', methods=['GET'])
def test():
    return jsonify({'status': 'API Face Recognition berjalan!'})

if __name__ == '__main__':
    print("=" * 60)
    print("🚀 API Face Recognition Server")
    print("=" * 60)
    print("URL: http://127.0.0.1:5000")
    print("Endpoints:")
    print("  - POST /api/recognize      (Presensi)")
    print("  - POST /api/detect-face    (Deteksi wajah)")
    print("  - POST /api/enroll-face    (Enroll wajah baru)")
    print("=" * 60)
    app.run(host='0.0.0.0', port=5000, debug=True)