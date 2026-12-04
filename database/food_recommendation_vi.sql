-- ==========================================================
-- FOODMATCH - DATABASE VOI TEN BANG TIENG VIET (14 BANG)
-- Chay trong phpMyAdmin > tab SQL (hoac Import)
-- Ten cot giu nguyen nhu ban cu de sua code Python it nhat
-- ==========================================================

CREATE DATABASE IF NOT EXISTS food_recommendation
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE food_recommendation;

-- ==========================================================
-- NHOM 1: NGUOI DUNG
-- ==========================================================

-- 1. nguoi_dung (truoc day: users)
CREATE TABLE IF NOT EXISTS nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. dat_lai_mat_khau (truoc day: password_resets)
CREATE TABLE IF NOT EXISTS dat_lai_mat_khau (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_datlai_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. so_thich_nguoi_dung (truoc day: user_preferences)
CREATE TABLE IF NOT EXISTS so_thich_nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    preference_type VARCHAR(100) NOT NULL,
    preference_value VARCHAR(255) NOT NULL,

    INDEX idx_sothich_user (user_id),

    CONSTRAINT fk_sothich_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- NHOM 2: MON AN
-- ==========================================================

-- 4. danh_muc (truoc day: categories)
CREATE TABLE IF NOT EXISTS danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. mon_an (truoc day: foods)
CREATE TABLE IF NOT EXISTS mon_an (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    name_vi VARCHAR(255) DEFAULT NULL,
    description TEXT,
    description_vi TEXT,
    ingredients TEXT,
    ingredients_vi TEXT,
    cuisine VARCHAR(100),
    taste VARCHAR(100),
    difficulty VARCHAR(100),
    cooking_time INT,
    category_id INT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_monan_danhmuc (category_id),
    INDEX idx_monan_ten (name),
    INDEX idx_monan_amthuc (cuisine),
    INDEX idx_monan_khauvi (taste),

    CONSTRAINT fk_monan_danhmuc
        FOREIGN KEY (category_id) REFERENCES danh_muc(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. nguyen_lieu (danh muc nguyen lieu dung chung)
CREATE TABLE IF NOT EXISTS nguyen_lieu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    name_vi VARCHAR(150) DEFAULT NULL,
    UNIQUE KEY uq_nguyenlieu_ten (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. mon_an_nguyen_lieu (mon an <-> nguyen lieu, quan he nhieu-nhieu)
CREATE TABLE IF NOT EXISTS mon_an_nguyen_lieu (
    food_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    quantity VARCHAR(100) DEFAULT NULL,

    PRIMARY KEY (food_id, ingredient_id),

    CONSTRAINT fk_manl_monan
        FOREIGN KEY (food_id) REFERENCES mon_an(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_manl_nguyenlieu
        FOREIGN KEY (ingredient_id) REFERENCES nguyen_lieu(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. mon_an_sao_luu (truoc day: foods_backup)
CREATE TABLE IF NOT EXISTS mon_an_sao_luu LIKE mon_an;

-- 9. ban_dich_mon_an (truoc day: foods_translation, khop voi file CSV export_foods.py)
CREATE TABLE IF NOT EXISTS ban_dich_mon_an (
    id INT PRIMARY KEY,
    name_en VARCHAR(255),
    description_en TEXT,
    ingredients_en TEXT,
    name_vi VARCHAR(255),
    description_vi TEXT,
    ingredients_vi TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- NHOM 3: TUONG TAC CUA NGUOI DUNG
-- ==========================================================

-- 10. danh_gia (truoc day: ratings)
CREATE TABLE IF NOT EXISTS danh_gia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    rating TINYINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_danhgia_user_monan (user_id, food_id),
    CONSTRAINT chk_danhgia_sao CHECK (rating BETWEEN 1 AND 5),

    CONSTRAINT fk_danhgia_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_danhgia_monan
        FOREIGN KEY (food_id) REFERENCES mon_an(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. mon_yeu_thich (luu mon an yeu thich)
CREATE TABLE IF NOT EXISTS mon_yeu_thich (
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id, food_id),

    CONSTRAINT fk_yeuthich_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_yeuthich_monan
        FOREIGN KEY (food_id) REFERENCES mon_an(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. binh_luan (binh luan ve mon an)
CREATE TABLE IF NOT EXISTS binh_luan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_binhluan_monan (food_id),

    CONSTRAINT fk_binhluan_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_binhluan_monan
        FOREIGN KEY (food_id) REFERENCES mon_an(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. lich_su_xem (mon an nguoi dung da xem, dung de goi y)
CREATE TABLE IF NOT EXISTS lich_su_xem (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_lichsuxem_user (user_id, viewed_at),

    CONSTRAINT fk_lichsuxem_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_lichsuxem_monan
        FOREIGN KEY (food_id) REFERENCES mon_an(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. lich_su_chatbot (luu cuoc tro chuyen voi chatbot; user_id co the NULL neu chua dang nhap)
CREATE TABLE IF NOT EXISTS lich_su_chatbot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    question TEXT NOT NULL,
    answer TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_chatbot_user (user_id),

    CONSTRAINT fk_chatbot_nguoidung
        FOREIGN KEY (user_id) REFERENCES nguoi_dung(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- DU LIEU MAU
-- ==========================================================
INSERT IGNORE INTO danh_muc (id, name, description) VALUES
(1, 'Món Việt', 'Các món ăn Việt Nam'),
(2, 'Món Hàn',  'Các món ăn Hàn Quốc'),
(3, 'Món chay', 'Các món ăn dành cho người ăn chay');

INSERT INTO mon_an
    (name, name_vi, description, description_vi, ingredients, ingredients_vi,
     cuisine, taste, difficulty, cooking_time, category_id)
SELECT * FROM (
    SELECT 'Cơm gà' AS name, 'Cơm gà' AS name_vi,
           'Cơm ăn kèm thịt gà' AS description, 'Cơm ăn kèm thịt gà' AS description_vi,
           'gạo, thịt gà, hành, nước mắm' AS ingredients, 'gạo, thịt gà, hành, nước mắm' AS ingredients_vi,
           'Món Việt' AS cuisine, 'Không cay' AS taste, 'Dễ' AS difficulty, 30 AS cooking_time, 1 AS category_id
    UNION ALL
    SELECT 'Phở gà', 'Phở gà',
           'Phở truyền thống với thịt gà', 'Phở truyền thống với thịt gà',
           'bánh phở, thịt gà, hành, gừng', 'bánh phở, thịt gà, hành, gừng',
           'Món Việt', 'Không cay', 'Trung bình', 45, 1
    UNION ALL
    SELECT 'Bún bò', 'Bún bò',
           'Món nước đặc trưng của Việt Nam', 'Món nước đặc trưng của Việt Nam',
           'bún, thịt bò, sả, ớt', 'bún, thịt bò, sả, ớt',
           'Món Việt', 'Cay', 'Trung bình', 60, 1
    UNION ALL
    SELECT 'Bibimbap', 'Bibimbap',
           'Cơm trộn Hàn Quốc', 'Cơm trộn Hàn Quốc',
           'cơm, rau, thịt bò, trứng', 'cơm, rau, thịt bò, trứng',
           'Món Hàn', 'Cay', 'Dễ', 25, 2
    UNION ALL
    SELECT 'Cơm rau củ', 'Cơm rau củ',
           'Cơm kết hợp nhiều loại rau củ', 'Cơm kết hợp nhiều loại rau củ',
           'gạo, cà rốt, bắp, đậu Hà Lan', 'gạo, cà rốt, bắp, đậu Hà Lan',
           'Món chay', 'Không cay', 'Dễ', 20, 3
) AS mau
WHERE NOT EXISTS (SELECT 1 FROM mon_an);

-- ==========================================================
-- KIEM TRA
-- ==========================================================
SHOW TABLES;
SELECT * FROM danh_muc;
SELECT id, name, name_vi, cuisine, taste FROM mon_an;
