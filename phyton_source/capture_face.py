import cv2
import os
import mysql.connector
from db_config import DB_CONFIG

# Koneksi database untuk auto-get kode karyawan terbaru
db = mysql.connector.connect(**DB_CONFIG)
cursor = db.cursor()

# Ambil kode karyawan terakhir
cursor.execute("SELECT kode_karyawan FROM karyawan ORDER BY kode_karyawan DESC LIMIT 1")
result = cursor.fetchone()

if result:
    last_code = int(result[0])
    new_code = str(last_code + 1).zfill(3)
else:
    new_code = "001"

print(f"📋 Kode Karyawan: {new_code}")
cursor.close()
db.close()

# Setup directories
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_DIR = os.path.join(BASE_DIR, "..", "dataset", new_code)
os.makedirs(DATASET_DIR, exist_ok=True)

face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

cap = cv2.VideoCapture(0)

print("=" * 50)
print("ENROLL WAJAH KARYAWAN")
print("=" * 50)
print(f"Kode Karyawan : {new_code}")
print(f"Folder Dataset: {DATASET_DIR}")
print("=" * 50)
print("Arahkan wajah ke kamera")
print("Tekan S untuk simpan | Q untuk keluar")
print("=" * 50)

while True:
    ret, frame = cap.read()
    if not ret:
        break

    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
    faces = face_cascade.detectMultiScale(gray, 1.3, 5)

    for (x,y,w,h) in faces:
        face_img = gray[y:y+h, x:x+w]
        cv2.rectangle(frame, (x,y), (x+w,y+h), (0,255,0), 2)

    cv2.imshow("CAPTURE WAJAH", frame)
    key = cv2.waitKey(1) & 0xFF

    if key == ord('s') and len(faces) > 0:
        cv2.imwrite(os.path.join(DATASET_DIR, "wajah.jpg"), face_img)
        print("✅ Wajah berhasil disimpan")
        print(f"📁 Lokasi: {os.path.join(DATASET_DIR, 'wajah.jpg')}")
        print("⚠️  Jangan lupa jalankan train_model.py")
        break

    if key == ord('q'):
        break

cap.release()
cv2.destroyAllWindows()