import joblib
import pandas as pd 

MODEL_PATH = "model_random_forest.joblib"
model_rf = joblib.load(MODEL_PATH)

def predict(df_fitur_item: pd.DataFrame) -> pd.DataFrame:
    x_pred = df_fitur_item[['discrimination_index', 'entropy']]
    y_pred = model_rf.predict(x_pred)
    
    df_prediksi = pd.DataFrame({
        'id_soal' : df_fitur_item['id_soal'],
        'label_kesulitan' : y_pred
    })
    
    return df_prediksi