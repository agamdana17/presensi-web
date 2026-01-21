import cv2
import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model.yml")

face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

model = cv2.face.LBPHFaceRecognizer_create()
model.read(MODEL_PATH)

def recognize(frame):
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
    faces = face_cascade.detectMultiScale(gray, 1.3, 5)

    results = []

    for (x, y, w, h) in faces:
        face_img = cv2.resize(gray[y:y+h, x:x+w], (200, 200))
        label, confidence = model.predict(face_img)

        results.append({
            "box": (x, y, w, h),
            "label": label,
            "confidence": confidence
        })

    return results
