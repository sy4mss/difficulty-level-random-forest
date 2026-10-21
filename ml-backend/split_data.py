import pandas as pd
import joblib
from sklearn.model_selection import train_test_split
from sqlalchemy import create_engine


DB_USER = "root"
DB_PASSWORD = ""
DB_HOST = "127.0.0.1"
DB_PORT = "3306"
DB_NAME = "db_skripsi"

engine = create_engine(f"mysql+pymysql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}")

query = """
    SELECT
    id_soal,
    difficulty_index,
    discrimination_index,
    entropy,
    ground_truth
    FROM fitur_item
    """
    
try:
    print("Menarik data fitur item langsung dari tabel fitur item di database")
    df_fitur = pd.read_sql(query, con = engine)
    print(f"[INFO] Total butir soal terkumpul dari database : {len(df_fitur)} soal")
    
    #print(df_fitur.head())
    
    #pemrosesan split data x dan y
    x = df_fitur[["discrimination_index","entropy"]]
    y = df_fitur["ground_truth"]
    #print(x.head())
    
    x_train, x_test, y_train, y_test, id_soal_train, id_soal_test= train_test_split(x,y,df_fitur['id_soal'],test_size = 0.2, random_state = 42, stratify= y)
    #hasil pembagian dataset
    #print(f"data training : {len(x_train)} soal")
    #print(f"data testing : {len(x_test)} soal")
    #print(y_train.value_counts())
    #print(y_test.value_counts())
    
    dataset_split = {
        "x_train" : x_train,
        "x_test" : x_test,
        "y_train" : y_train,
        "y_test" : y_test,
        "id_soal" : id_soal_test,
    }
    
    joblib.dump(dataset_split, "dataset_split.joblib")
    print('[SUCCESS] dataset split berhasil disimpan menjadi file')
    #print(dataset_split)
except Exception as e:
    print(f"gagal memrposes{e}")