import pandas as pd
from deep_translator import GoogleTranslator
import time
import os

# Đường dẫn file đầu vào và đầu ra (nằm trong thư mục import)
INPUT_FILE = 'import/foods_to_translate.csv'
OUTPUT_FILE = 'import/foods_translated_vi.csv'

# Kiểm tra file tồn tại chưa trước khi chạy
if not os.path.exists(INPUT_FILE):
    print(f"LỖI: Không tìm thấy file '{INPUT_FILE}'.")
    print("Vui lòng kiểm tra lại xem file CSV đã nằm đúng trong thư mục 'import' chưa.")
    exit()

print("Đang đọc file CSV...")
# Đọc file CSV, xử lý BOM utf-8-sig
df = pd.read_csv(INPUT_FILE, encoding='utf-8-sig')

# === QUAN TRỌNG: Ép kiểu dữ liệu các cột tiếng Việt sang string để tránh lỗi gán ===
# Điền giá trị rỗng (NaN) thành chuỗi rỗng ""
for col in ['name_vi', 'description_vi', 'ingredients_vi']:
    if col in df.columns:
        df[col] = df[col].astype(str).replace('nan', '')
    else:
        df[col] = ""

translator = GoogleTranslator(source='en', target='vi')

def translate_text(text):
    """Hàm dịch văn bản, xử lý lỗi và giới hạn ký tự"""
    if pd.isna(text) or str(text).strip() == "" or str(text) == "nan":
        return ""
    try:
        # Google dịch giới hạn 5000 ký tự, cắt bớt để an toàn
        text_to_translate = str(text)[:4500] 
        return translator.translate(text_to_translate)
    except Exception as e:
        print(f"  -> Lỗi dịch: {e}")
        return text # Trả về tiếng Anh nếu lỗi

print("Bắt đầu dịch 100 món ăn... (Quá trình này mất khoảng 5-10 phút)")

# Duyệt qua từng dòng và dịch
for index, row in df.iterrows():
    name_en = str(row['name_en'])[:30] if pd.notna(row['name_en']) else "N/A"
    print(f"[{index+1}/{len(df)}] Đang dịch ID {row['id']}: {name_en}...")
    
    # 1. Dịch tên món
    if not row['name_vi']: # Chỉ dịch nếu cột đang trống
        df.at[index, 'name_vi'] = translate_text(row['name_en'])
    
    # 2. Dịch mô tả
    if not row['description_vi']:
        df.at[index, 'description_vi'] = translate_text(row['description_en'])
    
    # 3. Dịch nguyên liệu
    if not row['ingredients_vi']:
        df.at[index, 'ingredients_vi'] = translate_text(row['ingredients_en'])
    
    # Nghỉ 1.5 giây để tránh bị Google chặn IP (Rate Limit)
    time.sleep(1.5)

# Lưu ra file mới
print("\nĐang lưu file kết quả...")
df.to_csv(OUTPUT_FILE, index=False, encoding='utf-8-sig')
print(f"Hoàn thành! File đã lưu tại: {OUTPUT_FILE}")
print("Bây giờ bạn có thể chạy file import_csv.php trên trình duyệt để đưa vào Database.")