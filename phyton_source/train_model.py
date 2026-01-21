import cv2
import os
import numpy as np

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_DIR = os.path.join(BASE_DIR, "..", "dataset")

faces = []
labels = []
label_id = 0

for user in os.listdir(DATASET_DIR):
    user_path = os.path.join(DATASET_DIR, user)
    img_path = os.path.join(user_path, "wajah.jpg")

    if os.path.exists(img_path):
        img = cv2.resize(
        cv2.imread(img_path, cv2.IMREAD_GRAYSCALE),
        (200, 200)
        )
        faces.append(img)
        labels.append(int(user))


if len(faces) == 0:
    print("❌ DATASET KOSONG")
    exit()

model = cv2.face.LBPHFaceRecognizer_create()
model.train(faces, np.array(labels))

model_path = os.path.join(BASE_DIR, "model.yml")
model.save(model_path)

print("✅ MODEL BERHASIL DIBUAT")
print("📁 Lokasi:", model_path)
