import cv2
import os
from datetime import datetime
import mysql.connector
import requests
from db_config import DB_CONFIG
from data_karyawan import DATA_KARYAWAN


def send_to_laravel(data):
    url = "http://127.0.0.1:8000/api/presensi/store"
    try:
        response = requests.post(url, json=data)
        return response.json()
    except Exception as e:
        print(f"Error kirim ke Laravel: {e}")
        return None


# ======================================
# PATH & KONFIGURASI
# ======================================
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model.yml")

# SIMPAN FOTO LANGSUNG KE LARAVEL (PUBLIC)
LOG_FOTO_DIR = r"C:\laragon\www\presensi-web\public\foto"
os.makedirs(LOG_FOTO_DIR, exist_ok=True)

# ======================================
# LOAD MODEL & CASCADE
# ======================================
face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

model = cv2.face.LBPHFaceRecognizer_create()
model.read(MODEL_PATH)

# ======================================
# KONEKSI DATABASE MYSQL (LARAGON)
# ======================================
db = mysql.connector.connect(**DB_CONFIG)
cursor = db.cursor()

# ======================================
# AKTIFKAN KAMERA
# ======================================
cap = cv2.VideoCapture(0)

if not cap.isOpened():
    print("❌ Kamera tidak bisa dibuka")
    exit()

recorded_masuk = set()
recorded_keluar = set()

print("=" * 60)
print("📷 PRESENSI FACE RECOGNITION AKTIF")
print("=" * 60)
print("Mode: OTOMATIS (Masuk & Pulang)")
print("Tekan Q untuk keluar")
print("=" * 60)

# ======================================
# LOOP KAMERA
# ======================================
while True:
    ret, frame = cap.read()
    if not ret:
        break

    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
    faces = face_cascade.detectMultiScale(gray, 1.3, 5)

    for x, y, w, h in faces:
        # PREPROCESS WAJAH
        face_img = cv2.resize(gray[y : y + h, x : x + w], (200, 200))
        label, confidence = model.predict(face_img)

        confidence_text = f"Conf: {int(confidence)}"

        # ======================================
        # JIKA WAJAH DIKENALI
        # ======================================
        if confidence < 120:
            user_id = str(label).zfill(3)
            data = DATA_KARYAWAN.get(user_id, {"nama": "-", "jabatan": "-"})
            now = datetime.now()

            # CEK SUDAH ABSEN MASUK HARI INI?
            cursor.execute(
                "SELECT id, jam_masuk, jam_keluar FROM presensi WHERE kode_karyawan = %s AND tanggal = %s",
                (user_id, now.strftime("%Y-%m-%d"))
            )
            result = cursor.fetchone()

            # LOGIKA ABSEN
            if result is None:
                # BELUM ABSEN MASUK - SIMPAN ABSEN MASUK
                key_masuk = f"{user_id}_{now.date()}_masuk"
                
                if key_masuk not in recorded_masuk:
                    # SIMPAN FOTO BUKTI MASUK
                    img_name = f"{user_id}_{now.strftime('%Y%m%d_%H%M%S')}_masuk.jpg"
                    img_path = os.path.join(LOG_FOTO_DIR, img_name)
                    cv2.imwrite(img_path, frame)

                    # SIMPAN KE DATABASE - ABSEN MASUK
                    sql = """
                    INSERT INTO presensi
                    (kode_karyawan, tanggal, jam_masuk, foto_bukti, confidence)
                    VALUES (%s, %s, %s, %s, %s)
                    """
                    cursor.execute(
                        sql,
                        (
                            user_id,
                            now.strftime("%Y-%m-%d"),
                            now.strftime("%H:%M:%S"),
                            img_name,
                            int(confidence),
                        ),
                    )
                    db.commit()

                    recorded_masuk.add(key_masuk)
                    print(f"✅ ABSEN MASUK: {data['nama']} - {now.strftime('%H:%M:%S')}")

                text = f"MASUK | {data['nama']}"
                color = (0, 255, 0)

            elif result[2] is None:  # jam_keluar masih NULL
                # SUDAH ABSEN MASUK, BELUM ABSEN KELUAR
                key_keluar = f"{user_id}_{now.date()}_keluar"
                
                if key_keluar not in recorded_keluar:
                    # SIMPAN FOTO BUKTI KELUAR
                    img_name = f"{user_id}_{now.strftime('%Y%m%d_%H%M%S')}_keluar.jpg"
                    img_path = os.path.join(LOG_FOTO_DIR, img_name)
                    cv2.imwrite(img_path, frame)

                    # UPDATE JAM KELUAR
                    sql = """
                    UPDATE presensi 
                    SET jam_keluar = %s
                    WHERE id = %s
                    """
                    cursor.execute(sql, (now.strftime("%H:%M:%S"), result[0]))
                    db.commit()

                    recorded_keluar.add(key_keluar)
                    print(f"✅ ABSEN KELUAR: {data['nama']} - {now.strftime('%H:%M:%S')}")

                text = f"PULANG | {data['nama']}"
                color = (0, 165, 255)  # Orange

            else:
                # SUDAH ABSEN MASUK DAN KELUAR
                text = f"SELESAI | {data['nama']}"
                color = (128, 128, 128)  # Gray

        # ======================================
        # JIKA TIDAK DIKENALI
        # ======================================
        else:
            text = "TIDAK DIKENALI"
            color = (0, 0, 255)

        # ======================================
        # TAMPILKAN KE LAYAR
        # ======================================
        cv2.rectangle(frame, (x, y), (x + w, y + h), color, 2)
        cv2.putText(frame, text, (x, y - 30), cv2.FONT_HERSHEY_SIMPLEX, 0.7, color, 2)
        cv2.putText(
            frame,
            confidence_text,
            (x, y - 10),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.6,
            (255, 255, 0),
            2,
        )

    # Tampilkan info di layar
    cv2.putText(frame, "MODE: MASUK & PULANG", (10, 30), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.7, (255, 255, 255), 2)
    cv2.putText(frame, f"Tanggal: {now.strftime('%d-%m-%Y')}", (10, 60), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.6, (255, 255, 255), 2)
    cv2.putText(frame, f"Waktu: {now.strftime('%H:%M:%S')}", (10, 90), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.6, (255, 255, 255), 2)

    cv2.imshow("PRESENSI WAJAH", frame)

    if cv2.waitKey(1) & 0xFF == ord("q"):
        break

# ======================================
# CLEAN UP
# ======================================
cap.release()
cv2.destroyAllWindows()
cursor.close()
db.close()