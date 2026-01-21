import mysql.connector
from db_config import DB_CONFIG

def get_karyawan_data():
    """Ambil data karyawan dari database MySQL"""
    try:
        db = mysql.connector.connect(**DB_CONFIG)
        cursor = db.cursor(dictionary=True)
        
        cursor.execute("SELECT kode_karyawan, nama, jabatan FROM karyawan WHERE status = 'aktif'")
        results = cursor.fetchall()
        
        data = {}
        for row in results:
            data[row['kode_karyawan']] = {
                'nama': row['nama'],
                'jabatan': row['jabatan']
            }
        
        cursor.close()
        db.close()
        
        return data
    except Exception as e:
        print(f"Error mengambil data karyawan: {e}")
        return {}

# Untuk backward compatibility
DATA_KARYAWAN = get_karyawan_data()

if __name__ == "__main__":
    data = get_karyawan_data()
    print("Data Karyawan:")
    for kode, info in data.items():
        print(f"  {kode}: {info['nama']} - {info['jabatan']}")