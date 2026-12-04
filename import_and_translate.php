<?php
// import_and_translate.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
set_time_limit(0); // Cho phép chạy lâu

$host = '127.0.0.1';
$db   = 'food_recommendation';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Lỗi kết nối DB: " . $e->getMessage());
}

function removeAccents($str) {
    $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
    $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
    $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
    $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
    $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
    $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
    $str = preg_replace("/(đ)/", 'd', $str);
    $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
    $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
    $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
    $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
    $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
    $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
    $str = preg_replace("/(Đ)/", 'D', $str);
    $str = strtolower($str);
    $str = preg_replace('/[^a-z0-9\s]/', '', $str);
    return trim(preg_replace('/\s+/', ' ', $str));
}

// Hàm dịch bằng Google Translate API không chính thức
function translate($text) {
    if (empty(trim($text))) return "";
    $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=vi&dt=t&q=" . urlencode($text);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    $response = curl_exec($ch);
    curl_close($ch);
    
    $json = json_decode($response, true);
    if (isset($json[0]) && is_array($json[0])) {
        $result = '';
        foreach ($json[0] as $part) {
            $result .= $part[0];
        }
        return $result;
    }
    return $text;
}

// Đường dẫn file CSV gốc
$csvFile = __DIR__ . '/import/foods_to_translate.csv';
if (!file_exists($csvFile)) {
    die("Không tìm thấy file foods_to_translate.csv trong thư mục import");
}

echo "<h2>Bắt đầu quá trình Dịch và Import (Vui lòng đợi 5-10 phút)...</h2>";

$file = fopen($csvFile, 'r');
$header = fgetcsv($file, 10000, ","); // Bỏ qua header

$sql = "INSERT INTO mon_an (ten, ten_khong_dau, mo_ta, anh_dai_dien, ma_vung_mien, ma_loai_mon, do_kho, thoi_gian_chuan_bi, thoi_gian_nau, khau_phan, trang_thai, ma_nguoi_tao) 
        VALUES (:ten, :ten_khong_dau, :mo_ta, :anh_dai_dien, 4, 1, 'trung_binh', 15, 30, 1, 'da_duyet', 1)";
$stmt = $pdo->prepare($sql);

$insertedCount = 0;

while (($data = fgetcsv($file, 10000, ",")) !== FALSE) {
    // Cấu trúc: 0:id, 1:name_en, 2:desc_en, 3:ing_en, 4:name_vi, 5:desc_vi, 6:ing_vi
    if (count($data) < 7) continue;

    $id_goc = trim($data[0]);
    $name_en = trim($data[1]);
    $desc_en = trim($data[2]);
    $ing_en  = trim($data[3]);

    echo "Đang xử lý ID $id_goc: " . htmlspecialchars($name_en) . "...<br>";
    flush();
    ob_flush();

    // Dịch sang tiếng Việt
    $ten_vi = translate($name_en);
    $mo_ta_vi = translate($desc_en);
    $nguyen_lieu_vi = translate($ing_en);

    $ten_khong_dau = removeAccents($ten_vi);
    $full_mo_ta = $mo_ta_vi . "\n\n[Nguyên liệu]: " . $nguyen_lieu_vi;
    $ten_file_anh = $id_goc . '.jpg';

    try {
        $stmt->execute([
            ':ten'           => $ten_vi,
            ':ten_khong_dau' => $ten_khong_dau,
            ':mo_ta'         => $full_mo_ta,
            ':anh_dai_dien'  => $ten_file_anh 
        ]);
        $insertedCount++;
        echo " -> Đã thêm: <b>" . htmlspecialchars($ten_vi) . "</b><br><br>";
    } catch (PDOException $e) {
        echo " -> Lỗi: " . $e->getMessage() . "<br><br>";
    }

    // Nghỉ 2 giây để tránh Google chặn IP
    sleep(2);
}
fclose($file);

echo "<hr><h2 style='color:green'>Hoàn tất! Thêm thành công: $insertedCount món.</h2>";
?>