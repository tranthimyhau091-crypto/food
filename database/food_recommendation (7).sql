-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 04, 2026 lúc 06:30 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `food_recommendation`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ab_testing`
--

CREATE TABLE `ab_testing` (
  `ma_test` int(11) NOT NULL,
  `ten_test` varchar(150) NOT NULL,
  `phien_ban_a` varchar(150) DEFAULT NULL,
  `phien_ban_b` varchar(150) DEFAULT NULL,
  `luot_click_a` int(11) NOT NULL DEFAULT 0,
  `luot_click_b` int(11) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` bigint(20) NOT NULL,
  `ma_admin` int(11) DEFAULT NULL,
  `hanh_dong` varchar(255) DEFAULT NULL,
  `doi_tuong` varchar(100) DEFAULT NULL,
  `ma_doi_tuong` int(11) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ai_logs`
--

CREATE TABLE `ai_logs` (
  `id` bigint(20) NOT NULL,
  `hanh_dong` varchar(255) DEFAULT NULL,
  `chi_tiet` text DEFAULT NULL,
  `ma_admin` int(11) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ai_rules`
--

CREATE TABLE `ai_rules` (
  `id` int(11) NOT NULL,
  `loai_quy_tac` varchar(50) NOT NULL,
  `gia_tri` varchar(255) NOT NULL,
  `ly_do` varchar(255) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ai_settings`
--

CREATE TABLE `ai_settings` (
  `ten_cau_hinh` varchar(100) NOT NULL,
  `gia_tri` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ai_settings`
--

INSERT INTO `ai_settings` (`ten_cau_hinh`, `gia_tri`) VALUES
('so_luong_goi_y', '10'),
('trong_so_diet', '30'),
('trong_so_similarity', '70');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bai_viet`
--

CREATE TABLE `bai_viet` (
  `ma_bai_viet` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) DEFAULT NULL,
  `tieu_de` varchar(255) DEFAULT NULL,
  `tom_tat` text DEFAULT NULL,
  `noi_dung` longtext DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `chu_de` varchar(100) DEFAULT NULL,
  `ma_mon_an` int(11) DEFAULT NULL,
  `quyen_hien_thi` varchar(20) NOT NULL DEFAULT 'cong_khai',
  `trang_thai` varchar(20) NOT NULL DEFAULT 'hien',
  `luot_xem` int(11) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bai_viet`
--

INSERT INTO `bai_viet` (`ma_bai_viet`, `ma_nguoi_dung`, `tieu_de`, `tom_tat`, `noi_dung`, `hinh_anh`, `chu_de`, `ma_mon_an`, `quyen_hien_thi`, `trang_thai`, `luot_xem`, `ngay_tao`) VALUES
(4, 1, 'Bí quyết nấu phở bò ngon tại nhà', 'Hướng dẫn chi tiết cách nấu phở bò chuẩn vị Hà Nội ngay tại nhà.', 'Phở bò là món ăn truyền thống của Việt Nam. Để nấu phở ngon, bạn cần:\n\n1. Chọn xương bò ống để hầm nước dùng ngọt thanh.\n2. Nướng gừng, hành tây cho thơm trước khi hầm.\n3. Thêm quế, hồi, thảo quả để tạo hương đặc trưng.\n4. Hầm ít nhất 3 giờ ở lửa nhỏ.\n5. Thịt bò tái cần thái thật mỏng và chan nước dùng sôi già.', 'bai_viet_pho.jpg', 'Công thức', NULL, 'cong_khai', 'hien', 2, '2026-12-04 16:10:14'),
(5, 1, 'Top 10 món ăn đường phố Việt Nam nhất định phải thử', 'Khám phá những món ăn đường phố huyền thoại của ẩm thực Việt.', 'Ẩm thực đường phố Việt Nam vô cùng phong phú. Dưới đây là 10 món bạn nhất định phải thử:\n\n1. Phở bò\n2. Bún chả Hà Nội\n3. Bánh mì Sài Gòn\n4. Cơm tấm sườn\n5. Bún bò Huế\n6. Gỏi cuốn\n7. Bánh xèo\n8. Chả cá Lã Vọng\n9. Cao lầu Hội An\n10. Bánh cuốn', 'bai_viet_top10.jpg', 'Ẩm thực', NULL, 'cong_khai', 'hien', 0, '2026-12-04 16:10:14'),
(6, 1, 'Cách bảo quản rau củ tươi lâu không bị úng', 'Mẹo đơn giản giúp rau củ tươi ngon cả tuần trong tủ lạnh.', 'Rau củ rất dễ bị úng nếu bảo quản sai cách:\n\n1. KHÔNG rửa rau trước khi bảo quản — chỉ rửa ngay trước khi nấu.\n2. Dùng túi giấy hoặc khăn ẩm bọc rau để giữ độ ẩm vừa phải.\n3. Rau lá để ngăn mát, củ quả có thể để nhiệt độ phòng.\n4. Cà chua chưa chín để nhiệt độ phòng, khi chín mới cho ngăn mát.\n5. Hành lá, rau mùi: rửa sạch, để thật khô, bọc kín trữ đông.', 'bai_viet_rau_cu.jpg', 'Mẹo hay', NULL, 'cong_khai', 'hien', 0, '2026-12-04 16:10:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bao_cao_sai_thong_tin`
--

CREATE TABLE `bao_cao_sai_thong_tin` (
  `id` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `loai_doi_tuong` varchar(30) NOT NULL,
  `ma_doi_tuong` int(11) NOT NULL,
  `ly_do` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bao_cao_vi_pham`
--

CREATE TABLE `bao_cao_vi_pham` (
  `ma_bao_cao` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `loai_doi_tuong` varchar(30) NOT NULL,
  `ma_doi_tuong` int(11) NOT NULL,
  `ly_do` text DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'cho_xu_ly',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `binh_luan`
--

CREATE TABLE `binh_luan` (
  `ma_binh_luan` int(11) NOT NULL,
  `loai_doi_tuong` varchar(20) NOT NULL DEFAULT 'bai_viet',
  `ma_bai_dang` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `noi_dung` text NOT NULL,
  `ma_binh_luan_cha` int(11) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bo_suu_tap`
--

CREATE TABLE `bo_suu_tap` (
  `ma_bo_suu_tap` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ten_bo_suu_tap` varchar(150) NOT NULL,
  `ma_chia_se` varchar(64) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'rieng_tu',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bo_suu_tap_mon`
--

CREATE TABLE `bo_suu_tap_mon` (
  `ma_bo_suu_tap` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `buoc_thuc_hien`
--

CREATE TABLE `buoc_thuc_hien` (
  `id` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `thu_tu` int(11) NOT NULL DEFAULT 1,
  `noi_dung` text NOT NULL,
  `thoi_gian_phut` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cai_dat_nhac_nho`
--

CREATE TABLE `cai_dat_nhac_nho` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `nhan_email` tinyint(1) NOT NULL DEFAULT 0,
  `gio_nhac_sang` time DEFAULT NULL,
  `gio_nhac_trua` time DEFAULT NULL,
  `gio_nhac_toi` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cai_dat_thong_bao`
--

CREATE TABLE `cai_dat_thong_bao` (
  `ma_nguoi_dung` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chatbot_intents`
--

CREATE TABLE `chatbot_intents` (
  `id` int(11) NOT NULL,
  `keywords` varchar(255) NOT NULL,
  `response` text NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chatbot_logs`
--

CREATE TABLE `chatbot_logs` (
  `id` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `response` text DEFAULT NULL,
  `is_helpful` tinyint(1) DEFAULT NULL,
  `fail_reason` varchar(255) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `che_do_an`
--

CREATE TABLE `che_do_an` (
  `ma_che_do` int(11) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ma_code` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `che_do_an`
--

INSERT INTO `che_do_an` (`ma_che_do`, `ten`, `ma_code`) VALUES
(1, 'Chay', 'chay'),
(2, 'Thuần chay', 'thuan_chay'),
(3, 'Eat Clean', 'eat_clean'),
(4, 'Keto', 'keto'),
(5, 'Low-carb', 'low_carb');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_gia`
--

CREATE TABLE `danh_gia` (
  `ma_danh_gia` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `loai_doi_tuong` varchar(20) NOT NULL DEFAULT 'mon_an',
  `ma_mon_an` int(11) NOT NULL,
  `so_sao` tinyint(1) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `so_huu_ich` int(11) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_gia_huu_ich`
--

CREATE TABLE `danh_gia_huu_ich` (
  `ma_danh_gia` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_sach_di_cho`
--

CREATE TABLE `danh_sach_di_cho` (
  `ma_danh_sach` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ten_nguyen_lieu` varchar(255) NOT NULL,
  `so_luong` varchar(100) DEFAULT NULL,
  `da_mua` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dat_lai_mat_khau`
--

CREATE TABLE `dat_lai_mat_khau` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dat_lai_mat_khau`
--

INSERT INTO `dat_lai_mat_khau` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 2, '2e0a39314c9c5f278a2cf14b0d4d40137edad1296df5afe36392c5aa49dcfed6', '2026-12-05 00:11:02', NULL, '2026-12-04 16:41:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `food_vectors`
--

CREATE TABLE `food_vectors` (
  `ma_mon_an` int(11) NOT NULL,
  `vector_data` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoi_dap`
--

CREATE TABLE `hoi_dap` (
  `ma_cau_hoi` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `chu_de` varchar(100) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'hien',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hoi_dap`
--

INSERT INTO `hoi_dap` (`ma_cau_hoi`, `ma_nguoi_dung`, `tieu_de`, `noi_dung`, `chu_de`, `trang_thai`, `ngay_tao`) VALUES
(4, 2, 'Cách làm bò lúc lắc mềm?', 'Mình nấu bò lúc lắc hay bị dai, có mẹo nào để thịt mềm không?', 'Món bò', 'hien', '2026-12-04 16:10:14'),
(5, 2, 'Phở và bún khác gì nhau?', 'Nghe nói phở và bún đều là món nước, vậy khác nhau điểm nào?', 'Kiến thức', 'hien', '2026-12-04 16:10:14'),
(6, 2, 'Món chay nào dễ làm cho người mới?', 'Mình muốn ăn chay 1 tuần, món nào dễ nấu cho người mới bắt đầu?', 'Món chay', 'hien', '2026-12-04 16:10:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ho_so_khau_vi`
--

CREATE TABLE `ho_so_khau_vi` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `che_do_an` text DEFAULT NULL,
  `di_ung` text DEFAULT NULL,
  `nguyen_lieu_kieng` text DEFAULT NULL,
  `chieu_cao` decimal(6,1) DEFAULT NULL,
  `can_nang` decimal(6,1) DEFAULT NULL,
  `tuoi` int(11) DEFAULT NULL,
  `gioi_tinh` varchar(20) DEFAULT NULL,
  `muc_do_van_dong` varchar(30) DEFAULT NULL,
  `muc_tieu_calo` int(11) DEFAULT NULL,
  `ngan_sach` varchar(30) DEFAULT NULL,
  `thiet_bi_nau` text DEFAULT NULL,
  `cho_phep_ca_nhan_hoa` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ho_so_khau_vi`
--

INSERT INTO `ho_so_khau_vi` (`ma_nguoi_dung`, `che_do_an`, `di_ung`, `nguyen_lieu_kieng`, `chieu_cao`, `can_nang`, `tuoi`, `gioi_tinh`, `muc_do_van_dong`, `muc_tieu_calo`, `ngan_sach`, `thiet_bi_nau`, `cho_phep_ca_nhan_hoa`) VALUES
(1, '[]', '[]', '[]', 170.0, 65.0, 30, 'nam', 'vua', 2000, 'vua', NULL, 1),
(2, '[]', '[\"hai_san\"]', '[]', 160.0, 50.0, 25, 'nu', 'nhe', 1600, 'thap', NULL, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khao_sat_hai_long`
--

CREATE TABLE `khao_sat_hai_long` (
  `id` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `diem` tinyint(2) DEFAULT NULL,
  `y_kien` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_xem`
--

CREATE TABLE `lich_su_xem` (
  `id` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) DEFAULT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_xem`
--

INSERT INTO `lich_su_xem` (`id`, `ma_nguoi_dung`, `ma_mon_an`, `ngay_tao`) VALUES
(1, 1, 116, '2026-12-04 16:47:09'),
(2, 1, 111, '2026-12-04 16:47:15'),
(3, 1, 116, '2026-12-04 16:47:18'),
(4, 1, 117, '2026-12-04 16:47:31'),
(5, 1, 120, '2026-12-04 16:56:39'),
(6, 1, 113, '2026-12-04 17:03:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai_mon`
--

CREATE TABLE `loai_mon` (
  `ma_loai_mon` int(11) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ten_khong_dau` varchar(100) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'hien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loai_mon`
--

INSERT INTO `loai_mon` (`ma_loai_mon`, `ten`, `ten_khong_dau`, `mo_ta`, `trang_thai`) VALUES
(1, 'Món chính', 'mon chinh', 'Món ăn chính trong bữa', 'hien'),
(2, 'Món khai vị', 'mon khai vi', 'Khai vị, ăn trước bữa chính', 'hien'),
(3, 'Món tráng miệng', 'mon trang mieng', 'Bánh ngọt, chè, kem', 'hien'),
(4, 'Đồ uống', 'do uong', 'Nước uống, sinh tố', 'hien'),
(5, 'Món chay', 'mon chay', 'Món ăn từ thực vật', 'hien'),
(6, 'Món nước', 'mon nuoc', 'Phở, bún, canh, súp', 'hien'),
(7, 'Món chiên / rán', 'mon chien ran', 'Món chiên giòn', 'hien'),
(8, 'Salad / Gỏi', 'salad goi', 'Salad, gỏi trộn', 'hien'),
(9, 'Món nướng', 'mon nuong', 'Nướng, quay', 'hien'),
(10, 'Món xào', 'mon xao', 'Xào, áp chảo', 'hien');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `luot_thich_bai_viet`
--

CREATE TABLE `luot_thich_bai_viet` (
  `ma_bai_viet` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an`
--

CREATE TABLE `mon_an` (
  `ma_mon_an` int(11) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `ten_khong_dau` varchar(255) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `ma_vung_mien` int(11) DEFAULT NULL,
  `ma_loai_mon` int(11) DEFAULT NULL,
  `do_kho` varchar(30) DEFAULT 'trung_binh',
  `thoi_gian_chuan_bi` int(11) DEFAULT NULL,
  `thoi_gian_nau` int(11) DEFAULT NULL,
  `khau_phan` int(11) DEFAULT 1,
  `calo` int(11) DEFAULT NULL,
  `protein` decimal(7,1) DEFAULT NULL,
  `carbs` decimal(7,1) DEFAULT NULL,
  `fat` decimal(7,1) DEFAULT NULL,
  `dam` decimal(7,1) DEFAULT NULL,
  `chat_beo` decimal(7,1) DEFAULT NULL,
  `tinh_bot` decimal(7,1) DEFAULT NULL,
  `duong` decimal(7,1) DEFAULT NULL,
  `diet_tags` varchar(255) DEFAULT NULL,
  `chi_phi_uoc_tinh` int(11) DEFAULT NULL,
  `luot_xem` int(11) NOT NULL DEFAULT 0,
  `diem_trung_binh` decimal(3,2) NOT NULL DEFAULT 0.00,
  `so_luot_danh_gia` int(11) NOT NULL DEFAULT 0,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'da_duyet',
  `ly_do_tu_choi` text DEFAULT NULL,
  `ma_nguoi_tao` int(11) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_an`
--

INSERT INTO `mon_an` (`ma_mon_an`, `ten`, `ten_khong_dau`, `mo_ta`, `anh_dai_dien`, `ma_vung_mien`, `ma_loai_mon`, `do_kho`, `thoi_gian_chuan_bi`, `thoi_gian_nau`, `khau_phan`, `calo`, `protein`, `carbs`, `fat`, `dam`, `chat_beo`, `tinh_bot`, `duong`, `diet_tags`, `chi_phi_uoc_tinh`, `luot_xem`, `diem_trung_binh`, `so_luot_danh_gia`, `trang_thai`, `ly_do_tu_choi`, `ma_nguoi_tao`, `ngay_tao`) VALUES
(21, 'arriba   baked winter squash mexican style', 'arriba   baked winter squash mexican style', '[Nguyên liệu]:', '6.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(22, 'a bit different  breakfast pizza', 'a bit different  breakfast pizza', '[Nguyên liệu]:', '7.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(23, 'all in the kitchen  chili', 'all in the kitchen  chili', '[Nguyên liệu]:', '8.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(24, 'alouette  potatoes', 'alouette  potatoes', '[Nguyên liệu]:', '9.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(25, 'amish  tomato ketchup  for canning', 'amish  tomato ketchup  for canning', '[Nguyên liệu]:', '10.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(26, 'apple a day  milk shake', 'apple a day  milk shake', '[Nguyên liệu]:', '11.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(27, 'aww  marinated olives', 'aww  marinated olives', '[Nguyên liệu]:', '12.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(28, 'backyard style  barbecued ribs', 'backyard style  barbecued ribs', '[Nguyên liệu]:', '13.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(29, 'bananas 4 ice cream  pie', 'bananas 4 ice cream  pie', '[Nguyên liệu]:', '14.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(30, 'beat this  banana bread', 'beat this  banana bread', '[Nguyên liệu]:', '15.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(31, 'berry  good sandwich spread', 'berry  good sandwich spread', '[Nguyên liệu]:', '16.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(32, 'better than sex  strawberries', 'better than sex  strawberries', '[Nguyên liệu]:', '17.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(33, 'better then bush s  baked beans', 'better then bush s  baked beans', '[Nguyên liệu]:', '18.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(34, 'boat house  collard greens', 'boat house  collard greens', '[Nguyên liệu]:', '19.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(35, 'calm your nerves  tonic', 'calm your nerves  tonic', '[Nguyên liệu]:', '20.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(36, 'chicken lickin  good  pork chops', 'chicken lickin  good  pork chops', '[Nguyên liệu]:', '21.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(37, 'chile rellenos', 'chile rellenos', '[Nguyên liệu]:', '22.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(38, 'chinese  candy', 'chinese  candy', '[Nguyên liệu]:', '23.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(39, 'chinese  chop suey', 'chinese  chop suey', '[Nguyên liệu]:', '24.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(40, 'cream  of cauliflower soup  vegan', 'cream  of cauliflower soup  vegan', '[Nguyên liệu]:', '25.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(41, 'cream  of spinach soup', 'cream  of spinach soup', '[Nguyên liệu]:', '26.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(42, 'cream  of spinach soup  vegan', 'cream  of spinach soup  vegan', '[Nguyên liệu]:', '27.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(43, 'crispy crunchy  chicken', 'crispy crunchy  chicken', '[Nguyên liệu]:', '28.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(44, 'deep fried dessert thingys', 'deep fried dessert thingys', '[Nguyên liệu]:', '29.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(45, 'easiest ever  hollandaise sauce', 'easiest ever  hollandaise sauce', '[Nguyên liệu]:', '30.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(46, 'emotional balance  spice mixture', 'emotional balance  spice mixture', '[Nguyên liệu]:', '31.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(47, 'fool the meat eaters  chili', 'fool the meat eaters  chili', '[Nguyên liệu]:', '32.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(48, 'forgotten  minestrone', 'forgotten  minestrone', '[Nguyên liệu]:', '33.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(49, 'fried  potatoes', 'fried  potatoes', '[Nguyên liệu]:', '34.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(50, 'george s at the cove  black bean soup', 'george s at the cove  black bean soup', '[Nguyên liệu]:', '35.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(51, 'get the sensation  brownies', 'get the sensation  brownies', '[Nguyên liệu]:', '36.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(52, 'global gourmet  taco casserole', 'global gourmet  taco casserole', '[Nguyên liệu]:', '37.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(53, 'grilled  ranch bread', 'grilled  ranch bread', '[Nguyên liệu]:', '38.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(54, 'grilled  venison burgers', 'grilled  venison burgers', '[Nguyên liệu]:', '39.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(55, 'healthy for them  yogurt popsicles', 'healthy for them  yogurt popsicles', '[Nguyên liệu]:', '40.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(56, 'homemade  vegetable soup from a can', 'homemade  vegetable soup from a can', '[Nguyên liệu]:', '41.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(57, 'how i got my family to eat spinach  spinach casserole', 'how i got my family to eat spinach  spinach casserole', '[Nguyên liệu]:', '42.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(58, 'i can t believe it s low fat  creamy potato salad', 'i can t believe it s low fat  creamy potato salad', '[Nguyên liệu]:', '43.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(59, 'i can t believe it s spinach', 'i can t believe it s spinach', '[Nguyên liệu]:', '44.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(60, 'i don t feel like cooking tonight  casserole', 'i don t feel like cooking tonight  casserole', '[Nguyên liệu]:', '45.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(61, 'i stole the idea from mirj  sesame noodles', 'i stole the idea from mirj  sesame noodles', '[Nguyên liệu]:', '46.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(62, 'i yam what i yam two  muffins', 'i yam what i yam two  muffins', '[Nguyên liệu]:', '47.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(63, 'i yam what i yam  muffins', 'i yam what i yam  muffins', '[Nguyên liệu]:', '48.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(64, 'immoral  sandwich filling  loose meat', 'immoral  sandwich filling  loose meat', '[Nguyên liệu]:', '49.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(65, 'italian sandwich  pasta salad', 'italian sandwich  pasta salad', '[Nguyên liệu]:', '50.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(66, 'italian  fries', 'italian  fries', '[Nguyên liệu]:', '51.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(67, 'italian  gut busters', 'italian  gut busters', '[Nguyên liệu]:', '52.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(68, 'jeanne s style  birthday cake', 'jeanne s style  birthday cake', '[Nguyên liệu]:', '53.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(69, 'jiffy  extra moist carrot cake', 'jiffy  extra moist carrot cake', '[Nguyên liệu]:', '54.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(70, 'jiffy  roasted corn and jalapeno cornbread', 'jiffy  roasted corn and jalapeno cornbread', '[Nguyên liệu]:', '55.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(71, 'keep it going  german friendship cake', 'keep it going  german friendship cake', '[Nguyên liệu]:', '56.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(72, 'killer  lasagna', 'killer  lasagna', '[Nguyên liệu]:', '57.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(73, 'kitchen sink  egg bake', 'kitchen sink  egg bake', '[Nguyên liệu]:', '58.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(74, 'land of nod  cinnamon buns', 'land of nod  cinnamon buns', '[Nguyên liệu]:', '59.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(75, 'leftovers  spaghetti sauce', 'leftovers  spaghetti sauce', '[Nguyên liệu]:', '60.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(76, 'love is in the air  beef fondue   sauces', 'love is in the air  beef fondue   sauces', '[Nguyên liệu]:', '61.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(77, 'make it your way  shortcakes', 'make it your way  shortcakes', '[Nguyên liệu]:', '62.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(78, 'make that chicken dance  salsa pasta', 'make that chicken dance  salsa pasta', '[Nguyên liệu]:', '63.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(79, 'marijuana  vinegar', 'marijuana  vinegar', '[Nguyên liệu]:', '64.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(80, 'mennonite  corn fritters', 'mennonite  corn fritters', '[Nguyên liệu]:', '65.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(81, 'mexican pasta', 'mexican pasta', '[Nguyên liệu]:', '66.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(82, 'mock a mole   low fat guacamole', 'mock a mole   low fat guacamole', '[Nguyên liệu]:', '67.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(83, 'momma s special  marinade', 'momma s special  marinade', '[Nguyên liệu]:', '68.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(84, 'more  more    apple pear jigglers', 'more  more    apple pear jigglers', '[Nguyên liệu]:', '69.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(85, 'mr  grant you took half veal prince orloff', 'mr  grant you took half veal prince orloff', '[Nguyên liệu]:', '70.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:34'),
(86, 'munch without guilt  tomatoes', 'munch without guilt  tomatoes', '[Nguyên liệu]:', '71.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(87, 'my muffuletta sandwich', 'my muffuletta sandwich', '[Nguyên liệu]:', '72.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(88, 'never weep  whipped cream', 'never weep  whipped cream', '[Nguyên liệu]:', '73.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(89, 'no bake  cookie crumble cheesecake', 'no bake  cookie crumble cheesecake', '[Nguyên liệu]:', '74.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(90, 'now and later  vegetarian empanadas', 'now and later  vegetarian empanadas', '[Nguyên liệu]:', '75.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(91, 'off the cob  freezer corn', 'off the cob  freezer corn', '[Nguyên liệu]:', '76.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(92, 'one bowl  perfect pound cake', 'one bowl  perfect pound cake', '[Nguyên liệu]:', '77.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(93, 'one pot  brownies', 'one pot  brownies', '[Nguyên liệu]:', '78.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(94, 'open sesame  noodles', 'open sesame  noodles', '[Nguyên liệu]:', '79.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(95, 'philly  waldorf salad', 'philly  waldorf salad', '[Nguyên liệu]:', '80.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(96, 'pick me up  party chicken kabobs', 'pick me up  party chicken kabobs', '[Nguyên liệu]:', '81.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(97, 'pizza  stuffed potato', 'pizza  stuffed potato', '[Nguyên liệu]:', '82.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(98, 'pour over anything  mushroom gravy', 'pour over anything  mushroom gravy', '[Nguyên liệu]:', '83.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(99, 'put down your fork   tuna and bean salad', 'put down your fork   tuna and bean salad', '[Nguyên liệu]:', '84.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(100, 'real  italian bolognese sauce', 'real  italian bolognese sauce', '[Nguyên liệu]:', '85.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(101, 'red hot  applesauce', 'red hot  applesauce', '[Nguyên liệu]:', '86.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(102, 'red  macaroni salad', 'red  macaroni salad', '[Nguyên liệu]:', '87.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(103, 'rich  hot fudge cake', 'rich  hot fudge cake', '[Nguyên liệu]:', '88.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(104, 'rise and shine  german fruit pancake', 'rise and shine  german fruit pancake', '[Nguyên liệu]:', '89.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(105, 'say what   banana sandwich', 'say what   banana sandwich', '[Nguyên liệu]:', '90.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(106, 'smells like sunday  chicken fricassee with meatballs', 'smells like sunday  chicken fricassee with meatballs', '[Nguyên liệu]:', '91.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(107, 'smoked  salmon  cracker spread', 'smoked  salmon  cracker spread', '[Nguyên liệu]:', '92.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(108, 'some like it hot', 'some like it hot', '[Nguyên liệu]:', '93.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(109, 'souper  easy sweet   sour meatballs', 'souper  easy sweet   sour meatballs', '[Nguyên liệu]:', '94.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(110, 'sour cream  avocado dip  vegan', 'sour cream  avocado dip  vegan', '[Nguyên liệu]:', '95.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(111, 'spicy  banana bread', 'spicy  banana bread', '[Nguyên liệu]:', '96.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(112, 'steamed  chicken cutlets in packages', 'steamed  chicken cutlets in packages', '[Nguyên liệu]:', '97.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(113, 'stove top  bbq  beef or pork ribs', 'stove top  bbq  beef or pork ribs', '[Nguyên liệu]:', '98.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(114, 'sugared grapes', 'sugared grapes', '[Nguyên liệu]:', '99.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(115, 'symphony  brownies', 'symphony  brownies', '[Nguyên liệu]:', '100.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(116, 'the best  banana bread  or muffins', 'the best  banana bread  or muffins', '[Nguyên liệu]:', '101.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(117, 'the best  chocolate chip cheesecake ever', 'the best  chocolate chip cheesecake ever', '[Nguyên liệu]:', '102.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(118, 'the elvis  smoothie', 'the elvis  smoothie', '[Nguyên liệu]:', '103.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(119, 'the man s  taco dip', 'the man s  taco dip', '[Nguyên liệu]:', '104.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(120, 'the woiks  dilly burgers', 'the woiks  dilly burgers', '[Nguyên liệu]:', '105.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 16:36:35'),
(121, 'arriba   baked winter squash mexican style', 'arriba   baked winter squash mexican style', '[Nguyên liệu]:', '6.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(122, 'a bit different  breakfast pizza', 'a bit different  breakfast pizza', '[Nguyên liệu]:', '7.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(123, 'all in the kitchen  chili', 'all in the kitchen  chili', '[Nguyên liệu]:', '8.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(124, 'alouette  potatoes', 'alouette  potatoes', '[Nguyên liệu]:', '9.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(125, 'amish  tomato ketchup  for canning', 'amish  tomato ketchup  for canning', '[Nguyên liệu]:', '10.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(126, 'apple a day  milk shake', 'apple a day  milk shake', '[Nguyên liệu]:', '11.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(127, 'aww  marinated olives', 'aww  marinated olives', '[Nguyên liệu]:', '12.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(128, 'backyard style  barbecued ribs', 'backyard style  barbecued ribs', '[Nguyên liệu]:', '13.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(129, 'bananas 4 ice cream  pie', 'bananas 4 ice cream  pie', '[Nguyên liệu]:', '14.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(130, 'beat this  banana bread', 'beat this  banana bread', '[Nguyên liệu]:', '15.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(131, 'berry  good sandwich spread', 'berry  good sandwich spread', '[Nguyên liệu]:', '16.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(132, 'better than sex  strawberries', 'better than sex  strawberries', '[Nguyên liệu]:', '17.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(133, 'better then bush s  baked beans', 'better then bush s  baked beans', '[Nguyên liệu]:', '18.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(134, 'boat house  collard greens', 'boat house  collard greens', '[Nguyên liệu]:', '19.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(135, 'calm your nerves  tonic', 'calm your nerves  tonic', '[Nguyên liệu]:', '20.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(136, 'chicken lickin  good  pork chops', 'chicken lickin  good  pork chops', '[Nguyên liệu]:', '21.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(137, 'chile rellenos', 'chile rellenos', '[Nguyên liệu]:', '22.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(138, 'chinese  candy', 'chinese  candy', '[Nguyên liệu]:', '23.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(139, 'chinese  chop suey', 'chinese  chop suey', '[Nguyên liệu]:', '24.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(140, 'cream  of cauliflower soup  vegan', 'cream  of cauliflower soup  vegan', '[Nguyên liệu]:', '25.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(141, 'cream  of spinach soup', 'cream  of spinach soup', '[Nguyên liệu]:', '26.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(142, 'cream  of spinach soup  vegan', 'cream  of spinach soup  vegan', '[Nguyên liệu]:', '27.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(143, 'crispy crunchy  chicken', 'crispy crunchy  chicken', '[Nguyên liệu]:', '28.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(144, 'deep fried dessert thingys', 'deep fried dessert thingys', '[Nguyên liệu]:', '29.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(145, 'easiest ever  hollandaise sauce', 'easiest ever  hollandaise sauce', '[Nguyên liệu]:', '30.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(146, 'emotional balance  spice mixture', 'emotional balance  spice mixture', '[Nguyên liệu]:', '31.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(147, 'fool the meat eaters  chili', 'fool the meat eaters  chili', '[Nguyên liệu]:', '32.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(148, 'forgotten  minestrone', 'forgotten  minestrone', '[Nguyên liệu]:', '33.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(149, 'fried  potatoes', 'fried  potatoes', '[Nguyên liệu]:', '34.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(150, 'george s at the cove  black bean soup', 'george s at the cove  black bean soup', '[Nguyên liệu]:', '35.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(151, 'get the sensation  brownies', 'get the sensation  brownies', '[Nguyên liệu]:', '36.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(152, 'global gourmet  taco casserole', 'global gourmet  taco casserole', '[Nguyên liệu]:', '37.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(153, 'grilled  ranch bread', 'grilled  ranch bread', '[Nguyên liệu]:', '38.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(154, 'grilled  venison burgers', 'grilled  venison burgers', '[Nguyên liệu]:', '39.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(155, 'healthy for them  yogurt popsicles', 'healthy for them  yogurt popsicles', '[Nguyên liệu]:', '40.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(156, 'homemade  vegetable soup from a can', 'homemade  vegetable soup from a can', '[Nguyên liệu]:', '41.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(157, 'how i got my family to eat spinach  spinach casserole', 'how i got my family to eat spinach  spinach casserole', '[Nguyên liệu]:', '42.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(158, 'i can t believe it s low fat  creamy potato salad', 'i can t believe it s low fat  creamy potato salad', '[Nguyên liệu]:', '43.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(159, 'i can t believe it s spinach', 'i can t believe it s spinach', '[Nguyên liệu]:', '44.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(160, 'i don t feel like cooking tonight  casserole', 'i don t feel like cooking tonight  casserole', '[Nguyên liệu]:', '45.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(161, 'i stole the idea from mirj  sesame noodles', 'i stole the idea from mirj  sesame noodles', '[Nguyên liệu]:', '46.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(162, 'i yam what i yam two  muffins', 'i yam what i yam two  muffins', '[Nguyên liệu]:', '47.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(163, 'i yam what i yam  muffins', 'i yam what i yam  muffins', '[Nguyên liệu]:', '48.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(164, 'immoral  sandwich filling  loose meat', 'immoral  sandwich filling  loose meat', '[Nguyên liệu]:', '49.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(165, 'italian sandwich  pasta salad', 'italian sandwich  pasta salad', '[Nguyên liệu]:', '50.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(166, 'italian  fries', 'italian  fries', '[Nguyên liệu]:', '51.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(167, 'italian  gut busters', 'italian  gut busters', '[Nguyên liệu]:', '52.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(168, 'jeanne s style  birthday cake', 'jeanne s style  birthday cake', '[Nguyên liệu]:', '53.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(169, 'jiffy  extra moist carrot cake', 'jiffy  extra moist carrot cake', '[Nguyên liệu]:', '54.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(170, 'jiffy  roasted corn and jalapeno cornbread', 'jiffy  roasted corn and jalapeno cornbread', '[Nguyên liệu]:', '55.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(171, 'keep it going  german friendship cake', 'keep it going  german friendship cake', '[Nguyên liệu]:', '56.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(172, 'killer  lasagna', 'killer  lasagna', '[Nguyên liệu]:', '57.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(173, 'kitchen sink  egg bake', 'kitchen sink  egg bake', '[Nguyên liệu]:', '58.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(174, 'land of nod  cinnamon buns', 'land of nod  cinnamon buns', '[Nguyên liệu]:', '59.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(175, 'leftovers  spaghetti sauce', 'leftovers  spaghetti sauce', '[Nguyên liệu]:', '60.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(176, 'love is in the air  beef fondue   sauces', 'love is in the air  beef fondue   sauces', '[Nguyên liệu]:', '61.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(177, 'make it your way  shortcakes', 'make it your way  shortcakes', '[Nguyên liệu]:', '62.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(178, 'make that chicken dance  salsa pasta', 'make that chicken dance  salsa pasta', '[Nguyên liệu]:', '63.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(179, 'marijuana  vinegar', 'marijuana  vinegar', '[Nguyên liệu]:', '64.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(180, 'mennonite  corn fritters', 'mennonite  corn fritters', '[Nguyên liệu]:', '65.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(181, 'mexican pasta', 'mexican pasta', '[Nguyên liệu]:', '66.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(182, 'mock a mole   low fat guacamole', 'mock a mole   low fat guacamole', '[Nguyên liệu]:', '67.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(183, 'momma s special  marinade', 'momma s special  marinade', '[Nguyên liệu]:', '68.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(184, 'more  more    apple pear jigglers', 'more  more    apple pear jigglers', '[Nguyên liệu]:', '69.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(185, 'mr  grant you took half veal prince orloff', 'mr  grant you took half veal prince orloff', '[Nguyên liệu]:', '70.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(186, 'munch without guilt  tomatoes', 'munch without guilt  tomatoes', '[Nguyên liệu]:', '71.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(187, 'my muffuletta sandwich', 'my muffuletta sandwich', '[Nguyên liệu]:', '72.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(188, 'never weep  whipped cream', 'never weep  whipped cream', '[Nguyên liệu]:', '73.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(189, 'no bake  cookie crumble cheesecake', 'no bake  cookie crumble cheesecake', '[Nguyên liệu]:', '74.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(190, 'now and later  vegetarian empanadas', 'now and later  vegetarian empanadas', '[Nguyên liệu]:', '75.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(191, 'off the cob  freezer corn', 'off the cob  freezer corn', '[Nguyên liệu]:', '76.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(192, 'one bowl  perfect pound cake', 'one bowl  perfect pound cake', '[Nguyên liệu]:', '77.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(193, 'one pot  brownies', 'one pot  brownies', '[Nguyên liệu]:', '78.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(194, 'open sesame  noodles', 'open sesame  noodles', '[Nguyên liệu]:', '79.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(195, 'philly  waldorf salad', 'philly  waldorf salad', '[Nguyên liệu]:', '80.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(196, 'pick me up  party chicken kabobs', 'pick me up  party chicken kabobs', '[Nguyên liệu]:', '81.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(197, 'pizza  stuffed potato', 'pizza  stuffed potato', '[Nguyên liệu]:', '82.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(198, 'pour over anything  mushroom gravy', 'pour over anything  mushroom gravy', '[Nguyên liệu]:', '83.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(199, 'put down your fork   tuna and bean salad', 'put down your fork   tuna and bean salad', '[Nguyên liệu]:', '84.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(200, 'real  italian bolognese sauce', 'real  italian bolognese sauce', '[Nguyên liệu]:', '85.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(201, 'red hot  applesauce', 'red hot  applesauce', '[Nguyên liệu]:', '86.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(202, 'red  macaroni salad', 'red  macaroni salad', '[Nguyên liệu]:', '87.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(203, 'rich  hot fudge cake', 'rich  hot fudge cake', '[Nguyên liệu]:', '88.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(204, 'rise and shine  german fruit pancake', 'rise and shine  german fruit pancake', '[Nguyên liệu]:', '89.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(205, 'say what   banana sandwich', 'say what   banana sandwich', '[Nguyên liệu]:', '90.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(206, 'smells like sunday  chicken fricassee with meatballs', 'smells like sunday  chicken fricassee with meatballs', '[Nguyên liệu]:', '91.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(207, 'smoked  salmon  cracker spread', 'smoked  salmon  cracker spread', '[Nguyên liệu]:', '92.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(208, 'some like it hot', 'some like it hot', '[Nguyên liệu]:', '93.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(209, 'souper  easy sweet   sour meatballs', 'souper  easy sweet   sour meatballs', '[Nguyên liệu]:', '94.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(210, 'sour cream  avocado dip  vegan', 'sour cream  avocado dip  vegan', '[Nguyên liệu]:', '95.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(211, 'spicy  banana bread', 'spicy  banana bread', '[Nguyên liệu]:', '96.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(212, 'steamed  chicken cutlets in packages', 'steamed  chicken cutlets in packages', '[Nguyên liệu]:', '97.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(213, 'stove top  bbq  beef or pork ribs', 'stove top  bbq  beef or pork ribs', '[Nguyên liệu]:', '98.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(214, 'sugared grapes', 'sugared grapes', '[Nguyên liệu]:', '99.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(215, 'symphony  brownies', 'symphony  brownies', '[Nguyên liệu]:', '100.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(216, 'the best  banana bread  or muffins', 'the best  banana bread  or muffins', '[Nguyên liệu]:', '101.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(217, 'the best  chocolate chip cheesecake ever', 'the best  chocolate chip cheesecake ever', '[Nguyên liệu]:', '102.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(218, 'the elvis  smoothie', 'the elvis  smoothie', '[Nguyên liệu]:', '103.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(219, 'the man s  taco dip', 'the man s  taco dip', '[Nguyên liệu]:', '104.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43'),
(220, 'the woiks  dilly burgers', 'the woiks  dilly burgers', '[Nguyên liệu]:', '105.jpg', 4, 1, 'trung_binh', 15, 30, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, 0, 'da_duyet', NULL, 1, '2026-12-04 17:19:43');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an_che_do_an`
--

CREATE TABLE `mon_an_che_do_an` (
  `ma_mon_an` int(11) NOT NULL,
  `ma_che_do` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an_nguyen_lieu`
--

CREATE TABLE `mon_an_nguyen_lieu` (
  `id` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `ma_nguyen_lieu` int(11) NOT NULL,
  `dinh_luong` varchar(50) DEFAULT NULL,
  `don_vi` varchar(20) DEFAULT NULL,
  `thu_tu` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an_yeu_thich`
--

CREATE TABLE `mon_an_yeu_thich` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ho_ten` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `mat_khau_ma_hoa` varchar(255) DEFAULT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `gioi_thieu` text DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` varchar(10) DEFAULT NULL,
  `vai_tro` varchar(20) NOT NULL DEFAULT 'thanh_vien',
  `trang_thai` varchar(20) NOT NULL DEFAULT 'cho_xac_thuc',
  `email_da_xac_thuc` tinyint(1) NOT NULL DEFAULT 0,
  `dong_y_dieu_khoan` tinyint(1) NOT NULL DEFAULT 0,
  `dong_y_du_lieu_ca_nhan` tinyint(1) NOT NULL DEFAULT 0,
  `dong_y_ca_nhan_hoa` tinyint(1) NOT NULL DEFAULT 0,
  `thoi_diem_dong_y_dieu_khoan` datetime DEFAULT NULL,
  `thoi_diem_dong_y_du_lieu` datetime DEFAULT NULL,
  `thoi_diem_dong_y_ca_nhan_hoa` datetime DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`ma_nguoi_dung`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau_ma_hoa`, `google_id`, `anh_dai_dien`, `gioi_thieu`, `ngay_sinh`, `gioi_tinh`, `vai_tro`, `trang_thai`, `email_da_xac_thuc`, `dong_y_dieu_khoan`, `dong_y_du_lieu_ca_nhan`, `dong_y_ca_nhan_hoa`, `thoi_diem_dong_y_dieu_khoan`, `thoi_diem_dong_y_du_lieu`, `thoi_diem_dong_y_ca_nhan_hoa`, `ngay_tao`) VALUES
(1, 'Admin Test Hệ Thống', 'admin.test@foodmatch.local', '0901000001', '$2y$10$QjuSyo6i2k5A1e9UML3uXuo44XTskEbevwZxxa3idQCIvJPAVrIu.', NULL, 'default_avatar.png', 'Tài khoản quản trị viên dùng để kiểm thử chức năng admin.', '1995-01-01', 'nam', 'admin', 'hoat_dong', 1, 1, 0, 0, NULL, NULL, NULL, '2026-12-04 15:42:22'),
(2, 'Thành Viên Test', 'member.test@foodmatch.local', '0901000002', '$2y$10$QjuSyo6i2k5A1e9UML3uXuo44XTskEbevwZxxa3idQCIvJPAVrIu.', NULL, 'avatar_2_1796402589.png', 'Tài khoản thành viên thông thường dùng để test tính năng người dùng.', '1998-05-15', 'nu', 'thanh_vien', 'hoat_dong', 1, 1, 0, 0, NULL, NULL, NULL, '2026-12-04 15:42:22'),
(3, 'Thành Viên Không Mật Khẩu', 'member.nullpass@foodmatch.local', '0901000003', '$2y$10$QjuSyo6i2k5A1e9UML3uXuo44XTskEbevwZxxa3idQCIvJPAVrIu.', 'google_test_123456', 'default_avatar.png', 'Tài khoản test nhánh mat_khau_ma_hoa = NULL.', '2000-10-20', 'khac', 'thanh_vien', 'hoat_dong', 1, 1, 0, 0, NULL, NULL, NULL, '2026-12-04 15:42:22'),
(4, 'AI Background Worker', 'ai.worker@foodmatch.local', '0901000004', '$2y$10$QjuSyo6i2k5A1e9UML3uXuo44XTskEbevwZxxa3idQCIvJPAVrIu.', NULL, 'default_avatar.png', 'Tài khoản định danh cho tiến trình AI chạy nền khi ghi log.', NULL, 'khac', 'admin', 'hoat_dong', 1, 1, 0, 0, NULL, NULL, NULL, '2026-12-04 15:42:22'),
(5, 'my my', 'mmy747435@gmail.com', '0947612354', '$2y$10$A32H3BUdsicP2q9ikqeW3..etOqqvCpMQz7a4a79vqVN37V1CK5DS', NULL, NULL, NULL, NULL, NULL, 'thanh_vien', 'hoat_dong', 1, 1, 1, 1, NULL, NULL, NULL, '2026-12-04 17:20:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguyen_lieu`
--

CREATE TABLE `nguyen_lieu` (
  `ma_nguyen_lieu` int(11) NOT NULL,
  `ten` varchar(150) NOT NULL,
  `ten_khong_dau` varchar(150) DEFAULT NULL,
  `ma_nhom_nguyen_lieu` int(11) DEFAULT NULL,
  `don_vi_chuan` varchar(20) DEFAULT 'g',
  `calo_100` decimal(7,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguyen_lieu`
--

INSERT INTO `nguyen_lieu` (`ma_nguyen_lieu`, `ten`, `ten_khong_dau`, `ma_nhom_nguyen_lieu`, `don_vi_chuan`, `calo_100`) VALUES
(1, 'Thịt bò xay', 'thit bo xay', 1, 'g', 250.00),
(2, 'Thịt bò bít tết', 'thit bo bit tet', 1, 'g', 271.00),
(3, 'Thịt bò hầm', 'thit bo ham', 1, 'g', 220.00),
(4, 'Thịt heo xay', 'thit heo xay', 1, 'g', 242.00),
(5, 'Sườn heo', 'suon heo', 1, 'g', 277.00),
(6, 'Thịt gà ức', 'thit ga uc', 1, 'g', 165.00),
(7, 'Đùi gà', 'dui ga', 1, 'g', 209.00),
(8, 'Thịt xông khói', 'thit xong khoi', 1, 'g', 541.00),
(9, 'Xúc xích', 'xuc xich', 1, 'g', 301.00),
(10, 'Giăm bông', 'giam bong', 1, 'g', 145.00),
(11, 'Thịt bê nướng', 'thit be nuong', 1, 'g', 172.00),
(12, 'Thịt nai xay', 'thit nai xay', 1, 'g', 157.00),
(13, 'Tôm', 'tom', 2, 'g', 99.00),
(14, 'Cá hồi', 'ca hoi', 3, 'g', 208.00),
(15, 'Cá ngừ', 'ca ngu', 3, 'g', 132.00),
(16, 'Trứng gà', 'trung ga', 6, 'quả', 155.00),
(17, 'Sữa tươi', 'sua tuoi', 6, 'ml', 60.00),
(18, 'Kem tươi', 'kem tuoi', 6, 'ml', 340.00),
(19, 'Sữa chua', 'sua chua', 6, 'g', 59.00),
(20, 'Phô mai cheddar', 'pho mai cheddar', 6, 'g', 402.00),
(21, 'Phô mai mozzarella', 'pho mai mozzarella', 6, 'g', 280.00),
(22, 'Phô mai Parmesan', 'pho mai parmesan', 6, 'g', 431.00),
(23, 'Bơ động vật', 'bo dong vat', 9, 'g', 717.00),
(24, 'Dầu ô liu', 'dau o liu', 9, 'ml', 884.00),
(25, 'Dầu ăn', 'dau an', 9, 'ml', 884.00),
(26, 'Hành tây', 'hanh tay', 4, 'g', 40.00),
(27, 'Hành lá', 'hanh la', 4, 'g', 32.00),
(28, 'Hành tím', 'hanh tim', 4, 'g', 40.00),
(29, 'Tỏi', 'toi', 4, 'g', 149.00),
(30, 'Gừng', 'gung', 4, 'g', 80.00),
(31, 'Cà chua', 'ca chua', 4, 'g', 18.00),
(32, 'Cà rốt', 'ca rot', 4, 'g', 41.00),
(33, 'Cần tây', 'can tay', 4, 'g', 16.00),
(34, 'Khoai tây', 'khoai tay', 4, 'g', 77.00),
(35, 'Bắp cải', 'bap cai', 4, 'g', 25.00),
(36, 'Súp lơ', 'sup lo', 4, 'g', 25.00),
(37, 'Bông cải xanh', 'bong cai xanh', 4, 'g', 34.00),
(38, 'Rau bina', 'rau bina', 4, 'g', 23.00),
(39, 'Nấm', 'nam', 4, 'g', 22.00),
(40, 'Ớt chuông đỏ', 'ot chuong do', 4, 'g', 31.00),
(41, 'Ớt chuông xanh', 'ot chuong xanh', 4, 'g', 20.00),
(42, 'Bí ngòi', 'bi ngoi', 4, 'g', 17.00),
(43, 'Bí mùa đông', 'bi mua dong', 4, 'g', 45.00),
(44, 'Ngô ngọt', 'ngo ngot', 4, 'g', 86.00),
(45, 'Đậu trắng', 'dau trang', 4, 'g', 139.00),
(46, 'Đậu thận', 'dau than', 4, 'g', 127.00),
(47, 'Đậu Hà Lan', 'dau ha lan', 4, 'g', 81.00),
(48, 'Rau mùi', 'rau mui', 4, 'g', 23.00),
(49, 'Húng quế', 'hung que', 4, 'g', 23.00),
(50, 'Kinh giới', 'kinh gioi', 4, 'g', 44.00),
(51, 'Cỏ xạ hương', 'co xa huong', 4, 'g', 101.00),
(52, 'Oregano', 'oregano', 4, 'g', 265.00),
(53, 'Bột mì đa dụng', 'bot mi da dung', 5, 'g', 364.00),
(54, 'Bột nở', 'bot no', 5, 'g', 53.00),
(55, 'Đường trắng', 'duong trang', 5, 'g', 387.00),
(56, 'Đường nâu', 'duong nau', 5, 'g', 380.00),
(57, 'Mật ong', 'mat ong', 5, 'g', 304.00),
(58, 'Muối', 'muoi', 8, 'g', 0.00),
(59, 'Tiêu đen', 'tieu den', 8, 'g', 251.00),
(60, 'Nước tương', 'nuoc tuong', 8, 'ml', 53.00),
(61, 'Nước mắm', 'nuoc mam', 8, 'ml', 35.00),
(62, 'Giấm táo', 'giam tao', 8, 'ml', 22.00),
(63, 'Tương cà', 'tuong ca', 8, 'g', 112.00),
(64, 'Tương ớt', 'tuong ot', 8, 'g', 50.00),
(65, 'Bột ớt', 'bot ot', 8, 'g', 282.00),
(66, 'Quế', 'que', 8, 'g', 247.00),
(67, 'Chanh', 'chanh', 7, 'quả', 29.00),
(68, 'Táo', 'tao', 7, 'g', 52.00),
(69, 'Chuối', 'chuoi', 7, 'g', 89.00),
(70, 'Dâu tây', 'dau tay', 7, 'g', 32.00),
(71, 'Nho', 'nho', 7, 'g', 69.00),
(72, 'Đậu phộng', 'dau phong', 7, 'g', 567.00),
(73, 'Óc chó', 'oc cho', 7, 'g', 654.00),
(74, 'Hạnh nhân', 'hanh nhan', 7, 'g', 579.00),
(75, 'Gạo', 'gao', 5, 'g', 130.00),
(76, 'Mì ống', 'mi ong', 5, 'g', 131.00),
(77, 'Bún', 'bun', 5, 'g', 110.00),
(78, 'Bánh mì', 'banh mi', 5, 'g', 265.00),
(79, 'Cải bẹ xanh', 'cai be xanh', 4, 'g', 13.00),
(80, 'Nhục đậu khấu', 'nhuc dau khau', 8, 'g', 525.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhat_ky_an_uong`
--

CREATE TABLE `nhat_ky_an_uong` (
  `ma_nhat_ky` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `ngay_an` date NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhat_ky_he_thong`
--

CREATE TABLE `nhat_ky_he_thong` (
  `ma_log` int(11) NOT NULL,
  `loai_log` varchar(50) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhom_nguyen_lieu`
--

CREATE TABLE `nhom_nguyen_lieu` (
  `ma_nhom_nguyen_lieu` int(11) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ma_code` varchar(50) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'hien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhom_nguyen_lieu`
--

INSERT INTO `nhom_nguyen_lieu` (`ma_nhom_nguyen_lieu`, `ten`, `ma_code`, `trang_thai`) VALUES
(1, 'Thịt', 'thit', 'hien'),
(2, 'Hải sản', 'hai_san', 'hien'),
(3, 'Cá', 'ca', 'hien'),
(4, 'Rau củ', 'rau_cu', 'hien'),
(5, 'Tinh bột', 'tinh_bot', 'hien'),
(6, 'Trứng & Sữa', 'trung_sua', 'hien'),
(7, 'Trái cây', 'trai_cay', 'hien'),
(8, 'Gia vị', 'gia_vi', 'hien'),
(9, 'Dầu & Chất béo', 'dau_beo', 'hien');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `onboarding_danh_gia`
--

CREATE TABLE `onboarding_danh_gia` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `so_sao` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phan_hoi_goi_y`
--

CREATE TABLE `phan_hoi_goi_y` (
  `id` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_mon_an` int(11) DEFAULT NULL,
  `hanh_dong` varchar(30) NOT NULL,
  `nguyen_lieu_ban` varchar(150) DEFAULT NULL,
  `ly_do` varchar(255) DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quan_an`
--

CREATE TABLE `quan_an` (
  `ma_quan_an` int(11) NOT NULL,
  `ten` varchar(150) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `vi_do` decimal(10,6) DEFAULT NULL,
  `kinh_do` decimal(10,6) DEFAULT NULL,
  `gio_mo_cua` time DEFAULT NULL,
  `gio_dong_cua` time DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `diem_trung_binh` decimal(3,2) NOT NULL DEFAULT 0.00,
  `trang_thai` varchar(30) NOT NULL DEFAULT 'dang_hoat_dong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `quan_an`
--

INSERT INTO `quan_an` (`ma_quan_an`, `ten`, `dia_chi`, `vi_do`, `kinh_do`, `gio_mo_cua`, `gio_dong_cua`, `anh_dai_dien`, `diem_trung_binh`, `trang_thai`) VALUES
(6, 'Bánh xèo Bà Dưỡng', '280 Hoàng Diệu, Hải Châu, Đà Nẵng', 16.061400, 108.223600, '10:00:00', '21:00:00', 'banh_xeo.jpg', 4.50, 'dang_hoat_dong'),
(7, 'Phở Bát Đàn', '49 Bát Đàn, Hoàn Kiếm, Hà Nội', 21.033300, 105.850000, '06:00:00', '10:00:00', 'pho_bat_dan.jpg', 4.70, 'dang_hoat_dong'),
(8, 'Bún bò Huế O Xuân', '22 Lê Lợi, TP Huế', 16.463700, 107.590500, '06:00:00', '22:00:00', 'bun_bo_o_xuan.jpg', 4.30, 'dang_hoat_dong'),
(9, 'Cơm tấm Ba Ghiền', '84 Đặng Văn Ngữ, Phú Nhuận, TP.HCM', 10.801100, 106.685500, '06:00:00', '21:00:00', 'com_tam_ba_ghien.jpg', 4.60, 'dang_hoat_dong'),
(10, 'Quán Ăn Ngon', '18 Phan Bội Châu, Quận 1, TP.HCM', 10.789700, 106.692700, '07:00:00', '22:00:00', 'quan_an_ngon.jpg', 4.40, 'dang_hoat_dong');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quan_an_yeu_thich`
--

CREATE TABLE `quan_an_yeu_thich` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_quan_an` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `search_logs`
--

CREATE TABLE `search_logs` (
  `id` int(11) NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(64) DEFAULT NULL,
  `result_count` int(11) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `search_logs`
--

INSERT INTO `search_logs` (`id`, `keyword`, `user_id`, `session_id`, `result_count`, `ngay_tao`) VALUES
(1, 'all in the kitchen chili', 1, NULL, 0, '2026-12-04 16:55:09'),
(2, 'the man s taco dip', 1, NULL, 0, '2026-12-04 16:55:24'),
(3, 'the man s taco dip', 1, NULL, 0, '2026-12-04 16:55:26'),
(4, 'the man s taco dip', 1, NULL, 0, '2026-12-04 16:55:28'),
(5, 'better than sex strawberries', 1, NULL, 0, '2026-12-04 16:55:50'),
(6, 'souper easy sweet sour meatballs', 1, NULL, 0, '2026-12-04 17:01:14'),
(7, 'souper easy swe', 1, NULL, 0, '2026-12-04 17:01:24'),
(8, 'souper easy', 1, NULL, 0, '2026-12-04 17:01:25'),
(9, 'souper', 1, NULL, 0, '2026-12-04 17:01:28'),
(10, 'souper easy sweet sour meatballs', 1, NULL, 0, '2026-12-04 17:02:53'),
(11, 'souper easy sweet sour meatballs', 1, NULL, 0, '2026-12-04 17:03:03'),
(12, 'stove top bbq beef or pork ribs', 1, NULL, 0, '2026-12-04 17:03:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('featured_foods', ''),
('site_banner', ''),
('terms_of_service', 'FoodMatch cung cấp dịch vụ gợi ý món ăn miễn phí. Người dùng chịu trách nhiệm về nội dung đăng tải.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `theo_doi`
--

CREATE TABLE `theo_doi` (
  `ma_nguoi_theo_doi` int(11) NOT NULL,
  `ma_nguoi_duoc_theo_doi` int(11) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `ma_thong_bao` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `lien_ket` varchar(255) DEFAULT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thuc_don_ai`
--

CREATE TABLE `thuc_don_ai` (
  `ma_thuc_don` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ngay_so` int(11) NOT NULL DEFAULT 1,
  `bua_an` varchar(20) NOT NULL,
  `ma_mon_an` int(11) NOT NULL,
  `ma_chia_se` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tra_loi`
--

CREATE TABLE `tra_loi` (
  `ma_tra_loi` int(11) NOT NULL,
  `ma_cau_hoi` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `noi_dung` text NOT NULL,
  `la_cau_tra_loi_hay_nhat` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tra_loi`
--

INSERT INTO `tra_loi` (`ma_tra_loi`, `ma_cau_hoi`, `ma_nguoi_dung`, `noi_dung`, `la_cau_tra_loi_hay_nhat`, `ngay_tao`) VALUES
(4, 1, 1, 'Bí quyết là ướp thịt bò với nước tương, dầu hào, tỏi băm, tiêu và một chút bột năng trong 30 phút. Xào lửa thật lớn, đảo nhanh tay, không xào quá lâu sẽ bị dai.', 1, '2026-12-04 16:10:15'),
(5, 2, 1, 'Phở dùng bánh phở (làm từ gạo, dẹt, mỏng). Bún dùng sợi bún (làm từ gạo, tròn, nhỏ hơn). Nước dùng phở thường từ xương bò/gà, bún có thể từ heo hoặc hải sản.', 1, '2026-12-04 16:10:15'),
(6, 3, 1, 'Bạn thử nấu Phở chay: nước dùng từ rau củ (cà rốt, cần tây, nấm hương), thêm đậu hũ chiên và nấm. Rất dễ mà ngon.', 0, '2026-12-04 16:10:15');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_vectors`
--

CREATE TABLE `user_vectors` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `vector_data` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vung_mien`
--

CREATE TABLE `vung_mien` (
  `ma_vung_mien` int(11) NOT NULL,
  `ten` varchar(100) NOT NULL,
  `ten_khong_dau` varchar(100) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'hien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vung_mien`
--

INSERT INTO `vung_mien` (`ma_vung_mien`, `ten`, `ten_khong_dau`, `trang_thai`) VALUES
(1, 'Miền Bắc', 'mien bac', 'hien'),
(2, 'Miền Trung', 'mien trung', 'hien'),
(3, 'Miền Nam', 'mien nam', 'hien'),
(4, 'Quốc tế', 'quoc te', 'hien');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xac_thuc_email`
--

CREATE TABLE `xac_thuc_email` (
  `ma_xac_thuc` bigint(20) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `ip_tao` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xac_thuc_email`
--

INSERT INTO `xac_thuc_email` (`ma_xac_thuc`, `ma_nguoi_dung`, `token_hash`, `expires_at`, `used_at`, `ip_tao`, `created_at`) VALUES
(2, 5, 'c5c3b9530c8b8db485f611439a096e0376d0b90741790315c5f1d0878da01dc0', '2026-12-05 01:21:19', '2026-12-05 00:21:23', '::1', '2026-12-04 17:21:19');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `ab_testing`
--
ALTER TABLE `ab_testing`
  ADD PRIMARY KEY (`ma_test`);

--
-- Chỉ mục cho bảng `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ai_logs`
--
ALTER TABLE `ai_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ai_rules`
--
ALTER TABLE `ai_rules`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ai_settings`
--
ALTER TABLE `ai_settings`
  ADD PRIMARY KEY (`ten_cau_hinh`);

--
-- Chỉ mục cho bảng `bai_viet`
--
ALTER TABLE `bai_viet`
  ADD PRIMARY KEY (`ma_bai_viet`),
  ADD KEY `ix_user` (`ma_nguoi_dung`),
  ADD KEY `ix_chu_de` (`chu_de`);

--
-- Chỉ mục cho bảng `bao_cao_sai_thong_tin`
--
ALTER TABLE `bao_cao_sai_thong_tin`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `bao_cao_vi_pham`
--
ALTER TABLE `bao_cao_vi_pham`
  ADD PRIMARY KEY (`ma_bao_cao`);

--
-- Chỉ mục cho bảng `binh_luan`
--
ALTER TABLE `binh_luan`
  ADD PRIMARY KEY (`ma_binh_luan`),
  ADD KEY `ix_bai_dang` (`ma_bai_dang`);

--
-- Chỉ mục cho bảng `bo_suu_tap`
--
ALTER TABLE `bo_suu_tap`
  ADD PRIMARY KEY (`ma_bo_suu_tap`),
  ADD KEY `ix_user` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `bo_suu_tap_mon`
--
ALTER TABLE `bo_suu_tap_mon`
  ADD PRIMARY KEY (`ma_bo_suu_tap`,`ma_mon_an`);

--
-- Chỉ mục cho bảng `buoc_thuc_hien`
--
ALTER TABLE `buoc_thuc_hien`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_mon` (`ma_mon_an`);

--
-- Chỉ mục cho bảng `cai_dat_nhac_nho`
--
ALTER TABLE `cai_dat_nhac_nho`
  ADD PRIMARY KEY (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `cai_dat_thong_bao`
--
ALTER TABLE `cai_dat_thong_bao`
  ADD PRIMARY KEY (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `chatbot_intents`
--
ALTER TABLE `chatbot_intents`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `che_do_an`
--
ALTER TABLE `che_do_an`
  ADD PRIMARY KEY (`ma_che_do`);

--
-- Chỉ mục cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`ma_danh_gia`),
  ADD KEY `ix_mon` (`ma_mon_an`),
  ADD KEY `ix_user` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `danh_gia_huu_ich`
--
ALTER TABLE `danh_gia_huu_ich`
  ADD PRIMARY KEY (`ma_danh_gia`,`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `danh_sach_di_cho`
--
ALTER TABLE `danh_sach_di_cho`
  ADD PRIMARY KEY (`ma_danh_sach`);

--
-- Chỉ mục cho bảng `dat_lai_mat_khau`
--
ALTER TABLE `dat_lai_mat_khau`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_user` (`user_id`);

--
-- Chỉ mục cho bảng `food_vectors`
--
ALTER TABLE `food_vectors`
  ADD PRIMARY KEY (`ma_mon_an`);

--
-- Chỉ mục cho bảng `hoi_dap`
--
ALTER TABLE `hoi_dap`
  ADD PRIMARY KEY (`ma_cau_hoi`);

--
-- Chỉ mục cho bảng `ho_so_khau_vi`
--
ALTER TABLE `ho_so_khau_vi`
  ADD PRIMARY KEY (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `khao_sat_hai_long`
--
ALTER TABLE `khao_sat_hai_long`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_user` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `loai_mon`
--
ALTER TABLE `loai_mon`
  ADD PRIMARY KEY (`ma_loai_mon`);

--
-- Chỉ mục cho bảng `luot_thich_bai_viet`
--
ALTER TABLE `luot_thich_bai_viet`
  ADD PRIMARY KEY (`ma_bai_viet`,`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  ADD PRIMARY KEY (`ma_mon_an`),
  ADD KEY `ix_vung` (`ma_vung_mien`),
  ADD KEY `ix_loai` (`ma_loai_mon`),
  ADD KEY `ix_trang_thai` (`trang_thai`),
  ADD KEY `ix_ten_kd` (`ten_khong_dau`);
ALTER TABLE `mon_an` ADD FULLTEXT KEY `ft_ten_mota` (`ten`,`mo_ta`);

--
-- Chỉ mục cho bảng `mon_an_che_do_an`
--
ALTER TABLE `mon_an_che_do_an`
  ADD PRIMARY KEY (`ma_mon_an`,`ma_che_do`);

--
-- Chỉ mục cho bảng `mon_an_nguyen_lieu`
--
ALTER TABLE `mon_an_nguyen_lieu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_mon` (`ma_mon_an`),
  ADD KEY `ix_nl` (`ma_nguyen_lieu`);

--
-- Chỉ mục cho bảng `mon_an_yeu_thich`
--
ALTER TABLE `mon_an_yeu_thich`
  ADD PRIMARY KEY (`ma_nguoi_dung`,`ma_mon_an`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`ma_nguoi_dung`),
  ADD UNIQUE KEY `ux_email` (`email`),
  ADD KEY `ix_google` (`google_id`);

--
-- Chỉ mục cho bảng `nguyen_lieu`
--
ALTER TABLE `nguyen_lieu`
  ADD PRIMARY KEY (`ma_nguyen_lieu`),
  ADD KEY `ix_nhom` (`ma_nhom_nguyen_lieu`);

--
-- Chỉ mục cho bảng `nhat_ky_an_uong`
--
ALTER TABLE `nhat_ky_an_uong`
  ADD PRIMARY KEY (`ma_nhat_ky`),
  ADD KEY `ix_user_ngay` (`ma_nguoi_dung`,`ngay_an`);

--
-- Chỉ mục cho bảng `nhat_ky_he_thong`
--
ALTER TABLE `nhat_ky_he_thong`
  ADD PRIMARY KEY (`ma_log`);

--
-- Chỉ mục cho bảng `nhom_nguyen_lieu`
--
ALTER TABLE `nhom_nguyen_lieu`
  ADD PRIMARY KEY (`ma_nhom_nguyen_lieu`);

--
-- Chỉ mục cho bảng `onboarding_danh_gia`
--
ALTER TABLE `onboarding_danh_gia`
  ADD PRIMARY KEY (`ma_nguoi_dung`,`ma_mon_an`);

--
-- Chỉ mục cho bảng `phan_hoi_goi_y`
--
ALTER TABLE `phan_hoi_goi_y`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_user` (`ma_nguoi_dung`),
  ADD KEY `ix_hanh_dong` (`hanh_dong`);

--
-- Chỉ mục cho bảng `quan_an`
--
ALTER TABLE `quan_an`
  ADD PRIMARY KEY (`ma_quan_an`);

--
-- Chỉ mục cho bảng `quan_an_yeu_thich`
--
ALTER TABLE `quan_an_yeu_thich`
  ADD PRIMARY KEY (`ma_nguoi_dung`,`ma_quan_an`);

--
-- Chỉ mục cho bảng `search_logs`
--
ALTER TABLE `search_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_keyword` (`keyword`),
  ADD KEY `ix_session` (`session_id`);

--
-- Chỉ mục cho bảng `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Chỉ mục cho bảng `theo_doi`
--
ALTER TABLE `theo_doi`
  ADD PRIMARY KEY (`ma_nguoi_theo_doi`,`ma_nguoi_duoc_theo_doi`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`ma_thong_bao`),
  ADD KEY `ix_user` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `thuc_don_ai`
--
ALTER TABLE `thuc_don_ai`
  ADD PRIMARY KEY (`ma_thuc_don`),
  ADD KEY `ix_user` (`ma_nguoi_dung`),
  ADD KEY `ix_chia_se` (`ma_chia_se`);

--
-- Chỉ mục cho bảng `tra_loi`
--
ALTER TABLE `tra_loi`
  ADD PRIMARY KEY (`ma_tra_loi`),
  ADD KEY `ix_cau_hoi` (`ma_cau_hoi`);

--
-- Chỉ mục cho bảng `user_vectors`
--
ALTER TABLE `user_vectors`
  ADD PRIMARY KEY (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `vung_mien`
--
ALTER TABLE `vung_mien`
  ADD PRIMARY KEY (`ma_vung_mien`);

--
-- Chỉ mục cho bảng `xac_thuc_email`
--
ALTER TABLE `xac_thuc_email`
  ADD PRIMARY KEY (`ma_xac_thuc`),
  ADD KEY `ix_user` (`ma_nguoi_dung`),
  ADD KEY `ix_token` (`token_hash`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `ab_testing`
--
ALTER TABLE `ab_testing`
  MODIFY `ma_test` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ai_logs`
--
ALTER TABLE `ai_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ai_rules`
--
ALTER TABLE `ai_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bai_viet`
--
ALTER TABLE `bai_viet`
  MODIFY `ma_bai_viet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `bao_cao_sai_thong_tin`
--
ALTER TABLE `bao_cao_sai_thong_tin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bao_cao_vi_pham`
--
ALTER TABLE `bao_cao_vi_pham`
  MODIFY `ma_bao_cao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `binh_luan`
--
ALTER TABLE `binh_luan`
  MODIFY `ma_binh_luan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bo_suu_tap`
--
ALTER TABLE `bo_suu_tap`
  MODIFY `ma_bo_suu_tap` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `buoc_thuc_hien`
--
ALTER TABLE `buoc_thuc_hien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `chatbot_intents`
--
ALTER TABLE `chatbot_intents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `chatbot_logs`
--
ALTER TABLE `chatbot_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `che_do_an`
--
ALTER TABLE `che_do_an`
  MODIFY `ma_che_do` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danh_sach_di_cho`
--
ALTER TABLE `danh_sach_di_cho`
  MODIFY `ma_danh_sach` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `dat_lai_mat_khau`
--
ALTER TABLE `dat_lai_mat_khau`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `hoi_dap`
--
ALTER TABLE `hoi_dap`
  MODIFY `ma_cau_hoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `khao_sat_hai_long`
--
ALTER TABLE `khao_sat_hai_long`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lich_su_xem`
--
ALTER TABLE `lich_su_xem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `loai_mon`
--
ALTER TABLE `loai_mon`
  MODIFY `ma_loai_mon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  MODIFY `ma_mon_an` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=221;

--
-- AUTO_INCREMENT cho bảng `mon_an_nguyen_lieu`
--
ALTER TABLE `mon_an_nguyen_lieu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `ma_nguoi_dung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `nguyen_lieu`
--
ALTER TABLE `nguyen_lieu`
  MODIFY `ma_nguyen_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT cho bảng `nhat_ky_an_uong`
--
ALTER TABLE `nhat_ky_an_uong`
  MODIFY `ma_nhat_ky` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nhat_ky_he_thong`
--
ALTER TABLE `nhat_ky_he_thong`
  MODIFY `ma_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nhom_nguyen_lieu`
--
ALTER TABLE `nhom_nguyen_lieu`
  MODIFY `ma_nhom_nguyen_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `phan_hoi_goi_y`
--
ALTER TABLE `phan_hoi_goi_y`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quan_an`
--
ALTER TABLE `quan_an`
  MODIFY `ma_quan_an` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `search_logs`
--
ALTER TABLE `search_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `ma_thong_bao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thuc_don_ai`
--
ALTER TABLE `thuc_don_ai`
  MODIFY `ma_thuc_don` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tra_loi`
--
ALTER TABLE `tra_loi`
  MODIFY `ma_tra_loi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `vung_mien`
--
ALTER TABLE `vung_mien`
  MODIFY `ma_vung_mien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `xac_thuc_email`
--
ALTER TABLE `xac_thuc_email`
  MODIFY `ma_xac_thuc` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
