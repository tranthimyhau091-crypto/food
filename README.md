# FoodMatch (PHP)

Website gợi ý món ăn, chuyển từ Python/Flask sang PHP thuần + MySQL (chạy trên XAMPP).

## Cài đặt trên XAMPP
1. Chép thư mục `foodmatch` vào `C:\xampp\htdocs\` (kết quả: `C:\xampp\htdocs\foodmatch`).
2. Bật **Apache** và **MySQL** trong XAMPP Control Panel.
3. Mở `http://localhost/phpmyadmin` > tab **SQL** (hoặc Import) > chạy file `database/food_recommendation_vi.sql`.
4. Kiểm tra `config/config.php`: user/mật khẩu MySQL (XAMPP mặc định `root` và để trống), `base_url` (`/foodmatch`).
5. Mở `http://localhost/foodmatch/`.

## Nạp dữ liệu Food.com (tùy chọn)
Đặt `RAW_recipes.csv` và `RAW_interactions.csv` vào thư mục `data/`, rồi chạy trong CMD:

```
cd C:\xampp\htdocs\foodmatch
C:\xampp\php\php.exe tools\check_dataset.php
C:\xampp\php\php.exe tools\clean_dataset.php
C:\xampp\php\php.exe tools\import_foods.php
C:\xampp\php\php.exe tools\translate_foods.php --test
C:\xampp\php\php.exe tools\translate_foods.php 6 105
C:\xampp\php\php.exe tools\download_images.php
C:\xampp\php\php.exe tools\test_recommend.php 1
```

Nếu script báo thiếu hàm, mở `C:\xampp\php\php.ini` và bật `extension=curl`, `extension=mbstring`, `extension=pdo_mysql` (bỏ dấu `;`), rồi khởi động lại Apache.

## Đối chiếu Python và PHP
| Python / Flask | PHP |
|---|---|
| `app.py` route `/` | `index.php` |
| `/foods` | `foods.php` |
| `/food/<id>` | `food_detail.php?id=` |
| `/recommend/<id>` | `recommendations.php?id=` |
| `/login`, `/register`, `/logout` | `login.php`, `register.php`, `logout.php` |
| `/forgot-password`, `/reset-password/<token>` | `forgot_password.php`, `reset_password.php?token=` |
| `/preferences` | `preferences.php` |
| `/api/preferences`, `/api/ratings`, `/api/chatbot` | `api/preferences.php`, `api/ratings.php`, `api/chatbot.php` |
| `database/db.py` | `config/database.php` (PDO) |
| `recommend.py`, `food_recommender.py` | `includes/Recommender.php` |
| `check_dataset.py`, `clean_dataset.py`, `import_foods.py`, `export_foods.py`, `download_food_images.py`, `test_translate.py` | `tools/*.php` |

## Ghi chú
- Mật khẩu cũ tạo bằng Flask (pbkdf2) vẫn đăng nhập được và được nâng cấp tự động; hash dạng scrypt thì dùng "Quên mật khẩu".
- Liên kết đặt lại mật khẩu chỉ hiển thị trên trang khi `show_reset_link = true` (chưa có gửi email). Tắt khi đưa lên môi trường thật.
- Cache gợi ý nằm ở `cache/tfidf.cache`, tự làm mới khi dữ liệu món ăn thay đổi.
