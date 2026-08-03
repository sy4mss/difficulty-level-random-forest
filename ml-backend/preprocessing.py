import pandas as pd
import numpy as np
from io import BytesIO

def load_data(contents, filename):
    try:
        if filename.endswith(".csv"):
            df = pd.read_csv(BytesIO(contents), header=None, sep=None, engine='python')
        elif filename.endswith(".xlsx"):
            engine = 'openpyxl' if filename.endswith(".xlsx") else 'xlrd'
            df = pd.read_excel(BytesIO(contents), header=None, engine=engine)
        elif filename.endswith(".xls"):
            df = pd.read_html(BytesIO(contents))[0]
        else:
            raise ValueError("Format file tidak didukung. Harap unggah file CSV, XLSX, atau XLS.")
        return df
    except Exception as e:
        raise ValueError(f"Error loading file: {str(e)}")



def process_kunci_jawaban(df_raw):
    try:
        kunci_jawaban = None
        start_row = 0
        for i, row in df_raw.iterrows():
            row_list = [str(x).strip() for x in row.values]
            if "Kunci -->" in row_list:
                kunci_jawaban = row_list[8:]  # Ambil jawaban mulai dari kolom ke-4
                start_row = i + 1
                break
        if kunci_jawaban is None:
            raise ValueError("Format file tidak dikenali. Baris 'Kunci -->' tidak ditemukan.")
        
        return kunci_jawaban, start_row
        
    except Exception as e:
        raise ValueError(f"Error processing data: {str(e)}")
    


def process_data(df_raw, kunci_jawaban, start_row, kode_mapel, kode_semester, kode_tahun):
    try:
        data_soal, data_siswa, data_respons = [], [], []
        
        df = df_raw.iloc[start_row:].copy()
        
        base_id_soal = f"{kode_mapel}{kode_semester}{kode_tahun}"
        
        jumlah_soal = len(df.columns) - 8  # Asumsi kolom soal mulai dari index 8
        
        #pembuatan id_siswa dan id_soal
        id_siswa_list = df[0].astype(str).str.strip().tolist()
        id_soal_list = []
    
        for idx in range(jumlah_soal):
            id_soal_list.append(f"{base_id_soal}_{idx+1}")
        
        #pembuatan tabel soal
        counts_a = df.iloc[:, 8:].eq('A').sum(axis=0).tolist()
        counts_b = df.iloc[:, 8:].eq('B').sum(axis=0).tolist()
        counts_c = df.iloc[:, 8:].eq('C').sum(axis=0).tolist()
        counts_d = df.iloc[:, 8:].eq('D').sum(axis=0).tolist()
        counts_e = df.iloc[:, 8:].eq('E').sum(axis=0).tolist()
        
        mapel = kode_mapel.strip()
        semester = kode_semester.strip()
        tahun_ajaran = kode_tahun.strip()
        data_soal = pd.DataFrame({
            'id_soal': id_soal_list,
            'mapel': mapel,
            'semester': semester,
            'tahun_ajaran': tahun_ajaran,
            'kunci_jawaban': kunci_jawaban,
            'total_a': counts_a,
            'total_b': counts_b,
            'total_c': counts_c,
            'total_d': counts_d,
            'total_e': counts_e
        })
        
        #pembuatan tabel siswa
        id_siswa_list = df[1].astype(str).str.strip().tolist()
        nama_list = df[2].astype(str).str.strip().tolist()
        kelas_list = df[3].astype(str).str.strip().tolist()
        total_skor = df.iloc[:, 7].values
        data_siswa = pd.DataFrame({
            'id_siswa': id_siswa_list,
            'nama': nama_list,
            'kelas': kelas_list,
            'total_skor' : total_skor
        })
        
        #pembuatan tabel respons
        id_respons_list = []
        pilihan_jawaban_list = []
        for idx, row in df.iterrows():
            id_siswa = str(row.iloc[1]).strip()
            if id_siswa and id_siswa != 'nan':
                for col_idx in range(8, len(df.columns)):
                    jawaban = str(row.iloc[col_idx]).strip()
                    id_respons_list.append(f"{id_siswa}_{base_id_soal}_{col_idx-7}")
                    pilihan_jawaban_list.append(jawaban if jawaban != 'nan' else '')
        
        data_respons = pd.DataFrame({
            'id_respons': id_respons_list,
            'pilihan_jawaban': pilihan_jawaban_list
        })
        
        #Pembuatan table fitur_item
        return data_soal, data_siswa, data_respons
    except Exception as e:
        raise ValueError(f"Error processing data: {str(e)}")
    

def process_fitur_item():
    ...
# =========================================================================
# BLOK PENGUJIAN LOKAL (TESTING) DENGAN PRINT
# Blok ini hanya berjalan jika file ini dieksekusi langsung di terminal
# dan tidak akan mengganggu saat dipanggil oleh FastAPI nanti.
# =========================================================================
###if __name__ == "__main__":
    # Pastikan file CSV Anda ada di satu folder dengan file python ini
    nama_file_uji = "dataset/2526_1b_XII-TLM_XII_KWH.xls"
    
    try:
        print("Membaca file lokal untuk pengujian...")
        with open(nama_file_uji, "rb") as f:
            file_content = f.read()
            
        # 1. Uji Load Data
        df_mentah = load_data(file_content, nama_file_uji)
        print(f"Total kolom terdeteksi setelah dibersihkan: {len(df_mentah.columns)} kolom")
        
        # 2. Uji Kunci Jawaban
        kunci, baris_mulai = process_kunci_jawaban(df_mentah)
        print(f"Kunci Jawaban ({len(kunci)} item): {kunci}")
        
        # 3. Uji Ekstraksi Data Utama
        print("\nMemproses pembuatan tabel (Soal, Siswa, Respons)...")
        df_soal, df_siswa, df_respons,df = process_data(
            df_raw=df_mentah,
            kunci_jawaban=kunci,
            start_row=baris_mulai,
            kode_mapel="23",        # Contoh untuk PKN
            kode_semester="1",      # Ganjil
            kode_tahun="2025"
        )
        # 4. Uji total skor siswa
        
        print(df_siswa)
        print("\nPROSES PENGUJIAN BERHASIL! DATA SIAP DIHUBUNGKAN KE FASTAPI.")
        
        print (df_mentah[4:])
    except FileNotFoundError:
        print(f"Error: File '{nama_file_uji}' tidak ditemukan. Pastikan namanya benar dan berada di folder yang sama.")
    except Exception as e:
        print("TERJADI ERROR SAAT PENGUJIAN:", str(e))
#/#
