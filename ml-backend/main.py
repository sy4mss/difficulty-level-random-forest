from fastapi import FastAPI, UploadFile, File, Form
from preprocessing import load_data, process_data, process_kunci_jawaban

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
        fitur_item = 2
        hasil_klasifikasi = 3
        data_soal, data_siswa, data_respons = process_data(df_raw, kunci_jawaban, start_row, kode_mapel, kode_semester, kode_tahun)
        print(data_soal)
        print(data_siswa)
        print(data_respons)
        return {
            "status": "Success", 
            "data_soal": data_soal,
            "data_siswa": data_siswa,
            "data_respons": data_respons,
            "data_fitur_item": fitur_item,
            "data_hasil_klasifikasi": hasil_klasifikasi
        }
        
    except Exception as e:
        return {"status": "Error", "message": str(e)}
        