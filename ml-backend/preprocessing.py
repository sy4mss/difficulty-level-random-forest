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
            try:
                df = pd.read_html(BytesIO(contents))[0]
            except Exception:
                df = pd.read_excel(BytesIO(contents),header=None, engine=engine)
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
        df[4] = df[4].astype(float)
        df[5] = df[5].astype(float)
        df = df[(df[4] + df[5]) > 0].reset_index(drop = True) 
        
        kelas_list = df[3].astype(str).str.strip().tolist()
        base_id_soal = f"{kelas_list[0]}{kode_mapel}{kode_semester}{kode_tahun}"
        
        jumlah_soal = len(df.columns) - 8  # Asumsi kolom soal mulai dari index 8
        
        #pembuatan id_siswa dan id_soal
        id_siswa_list = df[0].astype(str).str.strip().tolist()
        id_soal_list = []
    
        for idx in range(jumlah_soal):
            id_soal_list.append(f"{base_id_soal}{idx+1}")
        
        #pembuatan tabel soal
        counts_a = df.iloc[:, 8:].eq('A').sum(axis=0).tolist()
        counts_b = df.iloc[:, 8:].eq('B').sum(axis=0).tolist()
        counts_c = df.iloc[:, 8:].eq('C').sum(axis=0).tolist()
        counts_d = df.iloc[:, 8:].eq('D').sum(axis=0).tolist()
        counts_e = df.iloc[:, 8:].eq('E').sum(axis=0).tolist()
        
        kelas_list = df[3].astype(str).str.strip().tolist()
        id_siswa_list = df[1].astype(str).str.strip().tolist()
        mapel = kode_mapel.strip()
        semester = kode_semester.strip()
        tahun_ajaran = kode_tahun.strip()
        jumlah_siswa = len(id_siswa_list)
        total_benar = []
        kunci_jawaban_list = []
        for i in range(len(kunci_jawaban)):
            if kunci_jawaban[i] == 'A':
                total_benar.append(counts_a[i])
            elif kunci_jawaban[i] == 'B':
                total_benar.append(counts_b[i])
            elif kunci_jawaban[i] == 'C':
                total_benar.append(counts_c[i])
            elif kunci_jawaban[i] == 'D':
                total_benar.append(counts_d[i])
            elif kunci_jawaban[i] == 'E':
                total_benar.append(counts_e[i])
            else:
                total_benar.append(0)
                
        data_soal = pd.DataFrame({
            'id_soal': id_soal_list,
            'mapel': mapel,
            'kelas': kelas_list[0],
            'semester': semester,
            'tahun_ajaran': tahun_ajaran,
            'kunci_jawaban': kunci_jawaban,
            'total_benar': total_benar,
            'jumlah_siswa': jumlah_siswa,
            'total_a': counts_a,
            'total_b': counts_b,
            'total_c': counts_c,
            'total_d': counts_d,
            'total_e': counts_e
        })
        
        #pembuatan tabel siswa
        id_siswa_list = df[1].astype(str).str.strip().tolist()
        nama_list = df[2].astype(str).str.strip().tolist()
        
        
        data_siswa = pd.DataFrame({
            'id_siswa': id_siswa_list,
            'nama': nama_list,
            'kelas': kelas_list
        })
        
        #pembuatan table nilai per siswa dan per mapel
        id_nilai_list = str(kelas_list[0]) + data_siswa['id_siswa'].astype(str) + str(mapel)  + str(semester) + str(tahun_ajaran)
        total_skor = df.iloc[:, 7].values
        data_nilai_siswa = pd.DataFrame({
            'id_nilai' : id_nilai_list,
            'id_siswa' : data_siswa['id_siswa'],    
            'nama': nama_list,
            'kelas': kelas_list,
            'mapel': mapel,
            'semester': semester,
            'tahun': tahun_ajaran,
            'total_skor' : total_skor
        })
        #pembuatan tabel respons
        id_respons_list = []
        id_siswa_for_respons = []
        id_soal_for_respons = []
        pilihan_jawaban_list = []
        for idx, row in df.iterrows():
            id_siswa = str(row.iloc[1]).strip()
            if id_siswa and id_siswa != 'nan':
                for col_idx in range(8, len(df.columns)):
                    no_soal = col_idx-7
                    jawaban = str(row.iloc[col_idx]).strip()
                    id_soal = id_soal_list[col_idx-8]
                    
                    id_respons_list.append(f"{id_soal}{id_siswa}{no_soal}")
                    id_siswa_for_respons.append(id_siswa)
                    id_soal_for_respons.append(id_soal)
                    pilihan_jawaban_list.append(jawaban if jawaban != 'nan' else '')
        
        data_respons = pd.DataFrame({
            'id_respons': id_respons_list,
            'id_soal':id_soal_for_respons,
            'id_siswa':id_siswa_for_respons,
            'pilihan_jawaban': pilihan_jawaban_list
        })
        
        #Pembuatan table fitur_item
        return data_soal, data_siswa, data_respons, data_nilai_siswa
    except Exception as e:
        raise ValueError(f"Error processing data: {str(e)}")
    

def process_fitur_item(data_soal,data_siswa,data_respons,data_nilai_siswa):


    df_soal = (pd.DataFrame(data_soal) if isinstance(data_soal, list) else data_soal.copy())
    df_siswa = (pd.DataFrame(data_siswa) if isinstance(data_siswa, list)else data_siswa.copy())
    df_respons = (pd.DataFrame(data_respons) if isinstance(data_respons, list) else data_respons.copy())
    df_nilai = (pd.DataFrame(data_nilai_siswa) if isinstance(data_nilai_siswa, list) else data_nilai_siswa.copy())
    df_respons_nilai = pd.merge(df_respons, df_nilai[['id_siswa','total_skor']], on = 'id_siswa')
    
    fitur_item_list = []
    
    for _, row_soal in df_soal.iterrows():
        id_soal = row_soal['id_soal']
        kunci = str(row_soal['kunci_jawaban']).strip().upper()
        jumlah_siswa = float(row_soal['jumlah_siswa'])
        
        if jumlah_siswa == 0:
            continue
        
        #difficulty index (P)
            #total benar = Jumlah siswa yang menjawab benar
            #jumlah siswa = Jumlah siswa yang menjawab soal tersebut
            #difficulty index = B / N
        total_benar = float(row_soal['total_benar'])
        P = total_benar / jumlah_siswa
        
        #discrimination index (D)
        #p_atas = proporsi jawaban benar dari kelompok atas ( 27% siswa dengan skor tertinggi)
            #p_bawah = proporsi jawaban benar dari kelompok bawah ( 27% siswa dengan skor terendah)
            #index diskriminasi(D) = p_atas - p_bawah
        resp_soal = df_respons_nilai[df_respons_nilai['id_soal'] == id_soal].copy()
        
        if not resp_soal.empty:
            resp_soal = resp_soal.sort_values(by = 'total_skor', ascending = False)
            N_resp = len(resp_soal)
            n_27 = max(1, int(round(0.27 * N_resp)))

            kelompok_atas = resp_soal.head(n_27)
            kelompok_bawah = resp_soal.tail(n_27)
            
            b_atas = (kelompok_atas['pilihan_jawaban'].astype(str).str.strip().str.upper() == kunci).sum()
            
            b_bawah = (kelompok_bawah['pilihan_jawaban'].astype(str).str.strip().str.upper() == kunci).sum()
            
            p_atas = b_atas / n_27
            p_bawah = b_bawah / n_27
            D = p_atas - p_bawah
        else:
            D = 0.0
    
        #entropi (H)
        #pi = proporsi jawaban benar dari seluruh siswa
        #k = jumlah opsi jawaban yang tersedia (A,B,C,D,E maka k=5)
        #Entropi = -pi * log2(pi) - (1-pi) * log2(1-pi)
        opsi_cols = ['total_a','total_b','total_c','total_d','total_e']
        H = 0.0
        
        for col in opsi_cols:
            p_i = float(row_soal[col]) / jumlah_siswa
            if p_i > 0:
                H -= p_i * np.log2(p_i)
                
        #label ground truth berdasarkan P
        if P > 0.70:
            label = 'Mudah'
        elif P >= 0.30:
            label = 'Sedang'
        else:
            label = 'Sulit'
            
        fitur_item_list.append({
            'id_soal' : id_soal,
            'difficulty_index' : round(float(P),4),
            'discrimination_index' : round(float(D),4),
            'entropy' : round(float(H),4),
            'ground_truth' : label
        })
    return pd.DataFrame(fitur_item_list)
# =========================================================================
# BLOK PENGUJIAN LOKAL (TESTING) DENGAN PRINT
# Blok ini hanya berjalan jika file ini dieksekusi langsung di terminal
# dan tidak akan mengganggu saat dipanggil oleh FastAPI nanti.
# =========================================================================
if __name__ == "__main__":
# Pastikan file CSV Anda ada di satu folder dengan file python ini
    nama_file_uji = "dataset/2526_1b_XII-LK_XII_BahasaIndonesia.xls"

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
        df_soal, df_siswa, df_respons, df_nilai,df_utama = process_data(
            df_raw=df_mentah,
            kunci_jawaban=kunci,
            start_row=baris_mulai,
            kode_mapel="23",        # Contoh untuk PKN
            kode_semester="1",      # Ganjil
            kode_tahun="2025"
        )
        pd.set_option('display.max_columns', None) 
        # 4. Uji total skor siswa
        print("soal", df_soal.head(10))
        print("respons",df_respons.head(10))
        print("siswa", df_siswa.head(10))
        print("nilai", df_nilai.head(10))
        #print(df_utama.head(50))
        
        fitur = process_fitur_item(df_soal, df_siswa, df_respons, df_nilai)
        
        print(fitur)
    except FileNotFoundError:
        print(f"Error: File '{nama_file_uji}' tidak ditemukan. Pastikan namanya benar dan berada di folder yang sama.")
    except Exception as e:
        print("TERJADI ERROR SAAT PENGUJIAN:", str(e))
