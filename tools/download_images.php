<?php
// Thay cho download_food_images.py: tải ảnh món ăn từ TheMealDB vào assets/images/<id>.jpg
require __DIR__ . '/_helpers.php';

$imageDir = __DIR__ . '/../assets/images';
if (!is_dir($imageDir)) {
    mkdir($imageDir, 0777, true);
}

function clean_name(?string $name): string
{
    $name = mb_strtolower((string) $name);

    if (class_exists('Normalizer')) {
        $name = preg_replace('/\p{Mn}/u', '', Normalizer::normalize($name, Normalizer::FORM_D));
    } else {
        $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) ?: $name;
    }

    $name = str_replace(['đ'], ['d'], $name);
    $name = preg_replace('/[^a-z0-9 ]/', ' ', $name);

    return trim(preg_replace('/\s+/', ' ', $name));
}

function http_get(string $url): ?string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_FOLLOWLOCATION => true]);
    $body = curl_exec($ch);
    $ok   = $body !== false && curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    curl_close($ch);

    return $ok ? $body : null;
}

$foods = db()->query('SELECT id, name FROM mon_an ORDER BY id')->fetchAll();

echo 'Tổng số món ăn: ' . count($foods) . "\n--------------------------------\n";

$downloaded = $skipped = $notFound = 0;

foreach ($foods as $food) {
    $path = $imageDir . '/' . $food['id'] . '.jpg';

    if (is_file($path)) {
        echo "Đã có ảnh: {$food['name']}\n";
        $skipped++;
        continue;
    }

    $search = clean_name($food['name']);
    $json   = http_get('https://www.themealdb.com/api/json/v1/1/search.php?s=' . urlencode($search));
    $meals  = $json ? (json_decode($json, true)['meals'] ?? null) : null;

    if (!$meals) {
        echo "Không tìm thấy: {$food['name']}\n";
        $notFound++;
        continue;
    }

    // Chỉ chấp nhận kết quả có tên trùng khớp
    $matched = null;
    foreach ($meals as $meal) {
        if (clean_name($meal['strMeal'] ?? '') === $search) {
            $matched = $meal;
            break;
        }
    }

    $imageUrl = $matched['strMealThumb'] ?? null;
    $image    = $imageUrl ? http_get($imageUrl) : null;

    if (!$image) {
        echo "Không có kết quả trùng tên hoặc không có ảnh: {$food['name']}\n";
        $notFound++;
        continue;
    }

    file_put_contents($path, $image);
    echo "Đã tải: {$food['name']}\n";
    $downloaded++;
    usleep(300000);
}

echo "\n========== KẾT QUẢ ==========\nĐã tải ảnh: $downloaded\nĐã có ảnh: $skipped\nKhông tìm thấy hoặc lỗi: $notFound\nThư mục ảnh: $imageDir\n";
