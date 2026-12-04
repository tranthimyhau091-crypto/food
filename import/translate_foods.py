import pandas as pd
from deep_translator import GoogleTranslator
import os

# ================== CẤU HÌNH ==================
input_file = "foods_to_translate.csv"
output_file = "foods_translated_vi.csv"

def main():
    if not os.path.exists(input_file):
        print(f"Không tìm thấy file: {input_file}")
        return

    print("Đang đọc file CSV...")
    df = pd.read_csv(input_file)
    translator = GoogleTranslator(source="en", target="vi")

    # Hàm dịch 1 cột hàng loạt (gửi từng nhóm 20 dòng)
    def translate_column(series):
        results = []
        for i in range(0, len(series), 20):
            chunk = series.iloc[i:i+20].fillna("").astype(str).tolist()
            try:
                # Dịch cả nhóm 20 dòng 1 lúc
                translated = translator.translate_batch(chunk)
                results.extend(translated)
                print(f"Đã dịch xong {min(i+20, len(series))}/{len(series)} dòng...")
            except Exception as e:
                print(f"Lỗi: {e}")
                results.extend(chunk) # Trả về nguyên bản nếu lỗi
        
        return results

    print("Đang dịch cột Tên món...")
    df["name_vi"] = translate_column(df["name_en"])
    
    print("Đang dịch cột Mô tả...")
    df["description_vi"] = translate_column(df["description_en"])
    
    print("Đang dịch cột Nguyên liệu...")
    df["ingredients_vi"] = translate_column(df["ingredients_en"])

    df.to_csv(output_file, index=False, encoding="utf-8-sig")
    print(f"\nHOÀN TẤT! Đã lưu file: {output_file}")

if __name__ == "__main__":
    main()