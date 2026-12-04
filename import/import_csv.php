<?php
// Lùi ra ngoài 1 thư mục để lấy file cấu hình
require __DIR__ . '/../includes/bootstrap.php';
set_time_limit(0);

// Import file foods_translated_vi_new.csv cùng thư mục
$csvFile = __DIR__ . '/foods_translated_vi_new.csv';

if (!file_exists($csvFile)) {
    die("<h3 style='color:red'>Không tìm thấy file: $csvFile</h3>");
}

echo "<h2>Bắt đầu quá trình Import dữ liệu...</h2>";

// 1. Tự động nhận diện dấu phân cách (phẩy hay chấm phẩy) và đóng handle ngay sau khi đọc dòng đầu
$detectHandle = fopen($csvFile, 'r');
$firstLine = $detectHandle ? fgets($detectHandle) : '';
if ($detectHandle) {
    fclose($detectHandle);
}
$delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';

$file = fopen($csvFile, 'r');
if (!$file) {
    die("<h3 style='color:red'>Không thể mở file: $csvFile</h3>");
}

// Bỏ qua dòng tiêu đề (header)
fgetcsv($file, 10000, $delimiter);

$insertedCount = 0;
$errorCount = 0;
$rowCount = 1;

// Đảm bảo tên cột khớp với cấu trúc bảng mon_an của bạn
$sql = "INSERT INTO mon_an (ten, ten_khong_dau, mo_ta, anh_dai_dien, ma_vung_mien, ma_loai_mon, do_kho, thoi_gian_chuan_bi, thoi_gian_nau, khau_phan, trang_thai, ma_nguoi_tao) 
        VALUES (?, ?, ?, ?, 4, 1, 'trung_binh', 15, 30, 1, 'da_duyet', 1)";
$stmt = db()->prepare($sql);

while (($data = fgetcsv($file, 10000, $delimiter)) !== FALSE) {
    $rowCount++;

    // Bỏ qua dòng rỗng
    if (count($data) < 2) {
        continue;
    }

    // Xóa UTF-8 BOM nếu có ở cột đầu tiên
    $id_goc = ltrim(trim($data[0]), "\xEF\xBB\xBF");
    if ($id_goc === '') {
        continue;
    }

    // Lấy dữ liệu cột E (index 4), F (index 5), G (index 6)
    $ten_vi         = isset($data[4]) ? trim($data[4]) : '';
    $mo_ta_vi       = isset($data[5]) ? trim($data[5]) : '';
    $nguyen_lieu_vi = isset($data[6]) ? trim($data[6]) : '';

    // Nếu dịch bị lỗi hoặc tên rỗng thì lấy tên tiếng Anh
    if ($ten_vi === '' || $ten_vi === '#ERROR!') {
        $ten_vi = isset($data[1]) && trim($data[1]) !== ''
            ? trim($data[1])
            : 'Món ăn ' . $id_goc;
    }

    $ten_khong_dau = remove_accents($ten_vi);
    $full_mo_ta    = trim($mo_ta_vi . "\n\n[Nguyên liệu]: " . $nguyen_lieu_vi);
    $ten_file_anh  = $id_goc . '.jpg';

    try {
        $stmt->execute([
            $ten_vi,
            $ten_khong_dau,
            $full_mo_ta,
            $ten_file_anh
        ]);
        $insertedCount++;
        echo "Đã thêm: <b>" . htmlspecialchars($ten_vi, ENT_QUOTES, 'UTF-8') . "</b><br>";
    } catch (PDOException $e) {
        $errorCount++;
        echo "<span style='color:red'>Dòng $rowCount - Lỗi: "
            . htmlspecialchars($ten_vi, ENT_QUOTES, 'UTF-8')
            . " - " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            . "</span><br>";
    }
}
fclose($file);

echo "<hr>";
echo "<h2 style='color:green'>Hoàn tất!</h2>";
echo "<p>Thêm thành công: <b>$insertedCount</b> món ăn.</p>";
if ($errorCount > 0) {
    echo "<p style='color:red'>Có <b>$errorCount</b> lỗi xảy ra (Xem chi tiết ở trên).</p>";
}
?>