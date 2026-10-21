import json
from fastapi import FastAPI, UploadFile, File, Form
from preprocessing import load_data, process_data, process_kunci_jawaban, process_fitur_item
from prediction import predict
app = FastAPI()

@app.post("/file-upload") 
async def upload_file(
    file: UploadFile = File(...),
    mapel: str = Form(...),
    semester: str = Form(...),
    tahun_ajaran: str = Form(...)
):
    try:
        content = await file.read()
        filename = file.filename.lower()
        
        # 1. Baca data Excel/CSV
        df_raw = load_data(content, filename)
        
        # 2. Pembersihan Variabel
        mapel_bersih = mapel.strip()
        semester_bersih = semester.replace(" ","")
        
        kamus_mapel = {
            "Asuhan Keperawatan": "01",
            "Bahasa Arab": "02",
            "Bahasa Indonesia": "03",
            "Bahasa Inggris": "04",
            "BK (Bimbingan Konseling)": "05",
            "Farmakognosi": "06",
            "Farmakologi": "07",
            "Hematologi": "08",
            "Histologi": "09",
            "Ilmu Penyakit": "10",
            "Imunoserologi": "11",
            "KDM (Kebutuhan Dasar Manusia)": "12",
            "KDTK (Keterampilan Dasar Tindakan Keperawatan)": "13",
            "Kimia Farmasi": "14",
            "Kimia Klinik": "15",
            "KWH (Kewirausahaan)": "16",
            "Matematika": "17",
            "Mikrobiologi": "18",
            "PAI (Pendidikan Agama Islam)": "19",
            "Pelayanan Farmasi": "20",
            "Penjaskes (Pendidikan Jasmani dan Kesehatan)": "21",
            "Penunjang Diagnostik": "22",
            "PKN (Pendidikan Kewarganegaraan)": "23",
            "Praktik Ilmu Resep": "24"
            }
        
        kamus_semester = {"Ganjil": "1", "Genap": "2"}
        
        kode_mapel = kamus_mapel.get(mapel_bersih, "99")
        kode_semester = kamus_semester.get(semester_bersih, "9")
        kode_tahun = tahun_ajaran.split("/")[0].replace(" ", "")
        
        
        kunci_jawaban, start_row = process_kunci_jawaban(df_raw)

        data_soal, data_siswa, data_respons, data_nilai_siswa = process_data(df_raw, kunci_jawaban, start_row, kode_mapel, kode_semester, kode_tahun)
        data_fitur_item = process_fitur_item(data_soal, data_siswa, data_respons, data_nilai_siswa)
        
        data_hasil_klasifikasi = predict(data_fitur_item)
        
        data_hasil_klasifikasi_clean = json.loads(data_hasil_klasifikasi.to_json(orient='records'))
        data_soal_clean = json.loads(data_soal.to_json(orient='records')) 
        data_siswa_clean = json.loads(data_siswa.to_json(orient='records'))
        data_respons_clean = json.loads(data_respons.to_json(orient='records'))
        data_nilai_siswa_clean = json.loads(data_nilai_siswa.to_json(orient='records'))
        data_fitur_item_clean = json.loads(data_fitur_item.to_json(orient='records'))        
        return {
            "status": "Success", 
            "data_soal": data_soal_clean,
            "data_siswa": data_siswa_clean,
            "data_respons": data_respons_clean,
            "data_nilai_siswa": data_nilai_siswa_clean,
            "data_fitur_item": data_fitur_item_clean,
            "data_hasil_klasifikasi": data_hasil_klasifikasi_clean
        }
        
    except Exception as e:
        return {"status": "Error", "message": str(e)}
        