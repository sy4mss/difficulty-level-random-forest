from fastapi import FastAPI, UploadFile, File
from ml_service import proses_klasifikasi

app = FastAPI()

@app.post("/klasifikasi")
async def klasifikasi_endpoint(file: UploadFile = File(...)):
    try:
        # Membaca file CSV mentah yang dikirim oleh Laravel
        contents = await file.read()
        filename = file.filename.lower()
        
        # Meneruskan data ke modul ML untuk komputasi berat
        hasil = proses_klasifikasi(contents, filename)
        
        # Mengembalikan JSON (Siswa, Soal, Respons, Prediksi) ke Laravel
        return hasil

    except Exception as e:
        return {"error": str(e)}