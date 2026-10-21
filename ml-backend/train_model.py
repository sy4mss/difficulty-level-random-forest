import joblib 
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix, f1_score, precision_score, recall_score
from imblearn.over_sampling import SMOTE


try:
    dataset = joblib.load("dataset_split.joblib")
    x_train = dataset["x_train"]
    x_test = dataset["x_test"]
    y_train = dataset["y_train"]
    y_test = dataset["y_test"]
    id_soal = dataset["id_soal"]
    smote = SMOTE(random_state = 42)
    print(f"[INFO] data train : {len(x_train)} sample")
    print(f"[INFO] data test : {len(x_test)} sample")
    print(f"[INFO] data train : {len(y_train)} sample")
    print(f"[INFO] data test : {len(y_test)} sample")
    print(f"Data asli : {y_train.value_counts()}")
    x_train_res, y_train_res = smote.fit_resample(x_train, y_train)
    print(f"smote : {y_train_res.value_counts()}")
    
    model_rf = RandomForestClassifier(n_estimators=500, random_state= 42, class_weight= "balanced")
    model_rf.fit(x_train_res, y_train_res)
    MODEL_FILENAME = "model_random_forest.joblib"
    joblib.dump(model_rf, MODEL_FILENAME)
    print(f"[SUCCESS] model berhasil disimpan kedalam file : {MODEL_FILENAME}")
    
    y_pred = model_rf.predict(x_test)
    df_hasil_prediksi = pd.DataFrame({
        "id_soal" : (id_soal.values() if hasattr (id_soal, "value") else list(id_soal)),
        "Discrimination index (D)" : x_test["discrimination_index"].values,
        "Entropy (H)" : x_test["entropy"].values,
        "Ground Truth" : y_test.values,
        "prediksi_model" : y_pred,
        "status prediksi" : [ "Sesuai (True)" if gt == pred else "Meleset (False)" for gt, pred in zip(y_test.values, y_pred) ],
    })
    
    
    importances = model_rf.feature_importances_
    df_importance = pd.DataFrame({
        "Nama fitur":[
            "Discrimination index (D)",
            "Entropy (H)",
        ],
        "Skor Importance": importances,
        "Persentase" : importances * 100
    }).sort_values(by="Skor Importance", ascending = False)
    
    print(df_importance.to_string(index = False))
    print(df_hasil_prediksi.sample(20))
    
    
    print("METRIK EVALUASI")
    acc = accuracy_score(y_test, y_pred) *100
    prec_macro = precision_score(y_test, y_pred, average = "macro")*100
    rec_macro = recall_score(y_test, y_pred, average = "macro")*100
    f1_macro = f1_score(y_test, y_pred, average = "macro")*100
    
    print(f"accuracy_score : {acc:.2f}%")
    print(f"precision_score : {prec_macro:.2f}%")
    print(f"recall_score : {rec_macro:.2f}%")
    print(f"f1_score : {f1_macro:.2f}%")
    
    print("Classification report")
    
    print(classification_report(y_test, y_pred))
except Exception as e:
    print(f"error {e}")



