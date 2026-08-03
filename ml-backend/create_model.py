import pandas as pd
from io import StringIO

path = r"dataset\2526_1b_XII-LK_XII_BahasaArab.xls"


try:
    # Membuka file untuk mengecek isinya
    with open(path, 'r', encoding='utf-8', errors='ignore') as f:
        first_line = f.readline()
    
    # Jika isinya ternyata HTML (seperti temuan di Source 1 & 23)
    if '<table' in first_line.lower() or '<html' in first_line.lower():
        print("Mendeteksi format HTML, menggunakan read_html...")
        dfs = pd.read_html(path, flavor='html5lib')
        df = dfs
    else:
        # Jika benar-benar file Excel
        engine = "openpyxl" if path.endswith('.xlsx') else "xlrd"
        df = pd.read_excel(path, engine=engine)
        
    df = pd.DataFrame(df)  # Pastikan df adalah DataFrame
    print(df)
except Exception as e:
    print(f"Gagal membaca file: {e}")