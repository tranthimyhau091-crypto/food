import pandas as pd

input_file = 'foods_to_translate.csv'
output_file = 'foods_translated_vi_new.csv'

print("Đang đọc file CSV...")
df = pd.read_csv(input_file)

df.to_csv(output_file, index=False, encoding='utf-8-sig')
print(f"Đã chuyển đổi thành công sang {output_file}!")