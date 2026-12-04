<?php
// api/geocode.php
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode([]);
    exit;
}

// Hàm hỗ trợ gọi API bằng cURL
function fetch_url($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERAGENT      => 'FoodMatch/1.0 (admin@foodmatch.local)',
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => false, // Bỏ qua lỗi chứng chỉ SSL
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4 // Ép dùng IPv4 để tránh lỗi mạng
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ($code == 200) ? $res : false;
}

// 1. Thử tìm kiếm bằng OpenStreetMap (Nominatim)
$url1 = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($q) . "&limit=1";
$res1 = fetch_url($url1);

if ($res1 !== false) {
    echo $res1;
    exit;
}

// 2. Nếu Nominatim bị chặn, tự động chuyển sang Photon API
$url2 = "https://photon.komoot.io/api/?q=" . urlencode($q) . "&limit=1";
$res2 = fetch_url($url2);

if ($res2 !== false) {
    $data = json_decode($res2, true);
    
    // Chuyển đổi định dạng của Photon giống với Nominatim để JavaScript dễ đọc
    if (!empty($data['features'])) {
        $feature = $data['features'][0];
        $lon = $feature['geometry']['coordinates'][0];
        $lat = $feature['geometry']['coordinates'][1];
        $name = $feature['properties']['name'] ?? $q;
        $city = $feature['properties']['city'] ?? '';
        $country = $feature['properties']['country'] ?? '';
        
        echo json_encode([[
            'lat' => $lat,
            'lon' => $lon,
            'display_name' => "$name, $city, $country"
        ]]);
        exit;
    } else {
        echo json_encode([]); // Không tìm thấy
        exit;
    }
}

// 3. Nếu cả 2 đều thất bại
http_response_code(500);
echo json_encode(['error' => 'Không thể kết nối đến máy chủ bản đồ. Vui lòng kiểm tra mạng.']);