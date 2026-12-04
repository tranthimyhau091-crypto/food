<?php
// Thay cho test_translate.py: dịch name/description/ingredients sang tiếng Việt
//
//   php tools/translate_foods.php --test        (dịch thử món id 6, chỉ in kết quả)
//   php tools/translate_foods.php 6 105         (dịch món id 6 đến 105 và ghi vào mon_an)
//
// Dùng dịch vụ dịch miễn phí không chính thức của Google, có thể bị giới hạn tốc độ.
require __DIR__ . '/_helpers.php';

function translate_text(?string $text): string
{
    $text = trim((string) $text);
    if ($text === '') {
        return '';
    }

    for ($attempt = 1; $attempt <= 3; $attempt++) {
        $ch = curl_init('https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=vi&dt=t');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query(['q' => mb_substr($text, 0, 4500)]),
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_USERAGENT      => 'Mozilla/5.0',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        $json = $body ? json_decode($body, true) : null;

        if ($code === 200 && is_array($json) && isset($json[0]) && is_array($json[0])) {
            return implode('', array_map(static fn ($part) => $part[0] ?? '', $json[0]));
        }

        echo "Lỗi dịch (mã $code). Chờ 10 giây rồi thử lại...\n";
        sleep(10);
    }

    return '[CHƯA DỊCH ĐƯỢC]';
}

$pdo  = db();
$test = in_array('--test', $argv, true);
$from = $test ? 6 : (int) ($argv[1] ?? 6);
$to   = $test ? 6 : (int) ($argv[2] ?? 105);

$stmt = $pdo->prepare('SELECT id, name, description, ingredients FROM mon_an WHERE id BETWEEN ? AND ? ORDER BY id');
$stmt->execute([$from, $to]);
$foods = $stmt->fetchAll();

$update = $pdo->prepare('UPDATE mon_an SET name_vi = ?, description_vi = ?, ingredients_vi = ? WHERE id = ?');

foreach ($foods as $food) {
    echo "\nID: {$food['id']}\n";

    $vi = [];
    foreach (['name', 'description', 'ingredients'] as $field) {
        echo "Đang dịch: $field\n";
        $vi[$field] = translate_text($food[$field]);

        if ($test) {
            echo "Tiếng Anh: {$food[$field]}\nTiếng Việt: {$vi[$field]}\n";
        }

        sleep(3);
    }

    if (!$test) {
        $update->execute([$vi['name'], $vi['description'], $vi['ingredients'], $food['id']]);
        echo "Đã lưu món {$food['id']}: {$vi['name']}\n";
    }
}

if (!$test) {
    FoodRecommender::clearCache();
}

echo "\nHoàn thành.\n";
