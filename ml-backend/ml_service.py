import pandas as pd
import numpy as np
from scipy.stats import entropy
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score
import io
import os

HISTORICAL_FILE = "historical_training_data.csv"

def proses_klasifikasi(contents, filename):
    try:
        # --- 1. BACA FILE ---
        if filename.endswith(".csv"):
            df = pd.read_csv(io.BytesIO(contents), header=None, sep=None, engine='python')
        else:
            engine = 'openpyxl' if filename.endswith(".xlsx") else 'xlrd'
            df = pd.read_excel(io.BytesIO(contents), header=None, engine=engine)

        # --- 2. CARI BARIS KUNCI JAWABAN ---
        kunci_jawaban = None
        start_row = 0
        for i, row in df.iterrows():
            row_list = [str(x).strip() for x in row.values]
            if "Kunci -->" in row_list:
                kunci_jawaban = row_list
                start_row = i + 1
                break
        
        if kunci_jawaban is None:
            return {"error": "Format file tidak dikenali. Baris 'Kunci -->' tidak ditemukan."}

        data_soal, data_siswa, data_respons, hasil_analisis = [], [], [], []

        # --- 3. PEMISAHAN DATA SISWA DAN RESPONS JAWABAN (PERBAIKAN KRUSIAL) ---
        for idx, row in df.iloc[start_row:].iterrows():
            # Menggunakan .iloc[] untuk mengambil kolom secara spesifik dari CSV
            id_siswa = str(row.iloc[1]).strip()  # Index 1 = No. Peserta
            
            if id_siswa and id_siswa != 'nan':
                nama = str(row.iloc[2]).strip()   # Index 2 = Nama Peserta
                kelas = str(row.iloc[3]).strip()  # Index 3 = Kelas
                
                data_siswa.append({"id_siswa": id_siswa, "nama": nama, "kelas": kelas})
                
                # Mengambil jawaban A/B/C/D mulai dari kolom ke-9 (Index 8)
                for col_idx in range(8, len(df.columns)):
                    jawaban = str(row.iloc[col_idx]).strip()
                    data_respons.append({
                        "id_siswa": id_siswa, 
                        "id_soal": col_idx - 7, 
                        "pilihan_jawaban": jawaban if jawaban != 'nan' else ''
                    })

        # --- 4. EKSTRAKSI FITUR (P, D, H) ---
        jawaban_matrix = df.iloc[start_row:, 8:].astype(str)
        # Cara paling aman untuk membersihkan spasi tanpa peduli versi Pandas:
        for col in jawaban_matrix.columns:
            jawaban_matrix[col] = jawaban_matrix[col].str.strip()
            
        kunci_list = [str(k).strip() for k in kunci_jawaban[8:]]
        total_peserta = len(data_siswa)
        
        skor_siswa = [sum([1 for c in range(len(kunci_list)) if row.iloc[c] == kunci_list[c] and kunci_list[c] not in ['nan', '']]) for index, row in jawaban_matrix.iterrows()]
        n_27_percent = max(1, int(total_peserta * 0.27))
        sorted_indices = np.argsort(skor_siswa)
        idx_bawah, idx_atas = sorted_indices[:n_27_percent], sorted_indices[-n_27_percent:]

        X_new, y_new, soal_meta = [], [], []

        for col_idx in range(len(jawaban_matrix.columns)):
            kunci = kunci_list[col_idx]
            id_soal = col_idx + 1
            if not kunci or kunci == 'nan' or kunci == "": continue
            
            data_soal.append({"id_soal": id_soal, "kunci_jawaban": kunci})
            jawaban_soal_ini = jawaban_matrix.iloc[:, col_idx]
            
            P = ((jawaban_soal_ini == kunci).sum() / total_peserta) * 100 if total_peserta > 0 else 0
            P_atas = (jawaban_soal_ini.iloc[idx_atas] == kunci).sum() / n_27_percent if n_27_percent > 0 else 0
            P_bawah = (jawaban_soal_ini.iloc[idx_bawah] == kunci).sum() / n_27_percent if n_27_percent > 0 else 0
            D = P_atas - P_bawah
            H = entropy(jawaban_soal_ini.value_counts(normalize=True), base=2)
            
            label_gt = "Mudah" if P > 70 else "Sedang" if P >= 30 else "Sulit"
            X_new.append([P, D, H])
            y_new.append(label_gt)
            soal_meta.append({"id_soal": id_soal, "P": P, "D": D, "H": H})

        # --- 5. CONTINUOUS LEARNING ---
        df_new = pd.DataFrame(X_new, columns=["P", "D", "H"])
        df_new["Label"] = y_new

        if os.path.exists(HISTORICAL_FILE):
            df_history = pd.read_csv(HISTORICAL_FILE)
            df_combined = pd.concat([df_history, df_new], ignore_index=True)
        else:
            base_data = pd.DataFrame({
                "P": [95.0, 85.0, 60.0, 50.0, 40.0, 20.0, 10.0], "D": [0.10, 0.20, 0.40, 0.45, 0.35, 0.10, 0.05],
                "H": [0.5, 0.8, 1.5, 1.8, 1.7, 1.2, 0.8], "Label": ["Mudah", "Mudah", "Sedang", "Sedang", "Sedang", "Sulit", "Sulit"]
            })
            df_combined = pd.concat([base_data, df_new], ignore_index=True)

        df_combined.drop_duplicates().to_csv(HISTORICAL_FILE, index=False)

        # --- 6. TRAINING & EVALUASI RANDOM FOREST ---
        X_train_full = df_combined[["P", "D", "H"]].values
        y_train_full = df_combined["Label"].values
        
        X_train, X_test, y_train, y_test = train_test_split(X_train_full, y_train_full, test_size=0.2, random_state=42)
        model_rf = RandomForestClassifier(n_estimators=100, random_state=42)
        model_rf.fit(X_train, y_train)

        y_pred_test = model_rf.predict(X_test)
        metrics = {
            "accuracy": round(accuracy_score(y_test, y_pred_test), 2),
            "precision": round(precision_score(y_test, y_pred_test, average='macro', zero_division=0), 2),
            "recall": round(recall_score(y_test, y_pred_test, average='macro', zero_division=0), 2),
            "f1_score": round(f1_score(y_test, y_pred_test, average='macro', zero_division=0), 2)
        }

        # --- 7. HASIL PREDIKSI ---
        for meta, x_val in zip(soal_meta, X_new):
            prediksi = model_rf.predict([x_val])
            hasil_analisis.append({
                "id_soal": meta["id_soal"], 
                "difficulty_index": round(float(meta["P"]), 2),
                "discrimination_index": round(float(meta["D"]), 2), 
                "entropi": round(float(meta["H"]), 2),
                "label_kesulitan": str(prediksi)
            })

        return {
            "status": "Sukses", "data_soal": data_soal, "data_siswa": data_siswa,
            "data_respons": data_respons, "hasil_analisis": hasil_analisis, "metrik_evaluasi": metrics
        }
    except Exception as e:
        return {"error": str(e)}