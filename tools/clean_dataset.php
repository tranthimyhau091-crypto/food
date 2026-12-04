<?php
// Thay cho clean_dataset.py: làm sạch RAW_recipes.csv và RAW_interactions.csv
require __DIR__ . '/_helpers.php';

$recipesFile      = data_path('RAW_recipes.csv');
$interactionsFile = data_path('RAW_interactions.csv');
$outDir           = data_path('processed');

foreach ([$recipesFile, $interactionsFile] as $file) {
    if (!is_file($file)) {
        exit("Không tìm thấy file: $file\n");
    }
}

if (!is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

function open_out(string $path, array $header)
{
    $handle = fopen($path, 'w');
    fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM giống utf-8-sig
    fputcsv($handle, $header, ',', '"', '');
    return $handle;
}

// ---- Món ăn ----
echo "Đang làm sạch dữ liệu món ăn...\n";

$before = $after = 0;
$seen   = [];
$out    = null;

foreach (read_csv($recipesFile) as $row) {
    $before++;

    $id   = $row['id'] ?? '';
    $name = trim((string) ($row['name'] ?? ''));

    if ($id === '' || isset($seen[$id]) || $name === '') {
        continue;
    }
    $seen[$id] = true;

    $row['name']    = $name;
    $row['content'] = trim($name . ' ' . ($row['ingredients'] ?? '') . ' ' . ($row['tags'] ?? '') . ' ' . ($row['description'] ?? ''));

    if ($out === null) {
        $out = open_out($outDir . '/recipes_clean.csv', array_keys($row));
    }

    fputcsv($out, array_values($row), ',', '"', '');
    $after++;
}
if ($out) {
    fclose($out);
}
echo "Số món ăn ban đầu: $before\nSố món ăn sau khi làm sạch: $after\n";

// ---- Đánh giá ----
echo "Đang làm sạch dữ liệu đánh giá...\n";

$before = $after = 0;
$out    = null;

foreach (read_csv($interactionsFile) as $row) {
    $before++;

    if (($row['user_id'] ?? '') === '' || ($row['recipe_id'] ?? '') === '' || !is_numeric($row['rating'] ?? '')) {
        continue;
    }

    $rating = (float) $row['rating'];
    if ($rating < 1 || $rating > 5) {
        continue;
    }

    if ($out === null) {
        $out = open_out($outDir . '/interactions_clean.csv', array_keys($row));
    }

    fputcsv($out, array_values($row), ',', '"', '');
    $after++;
}
if ($out) {
    fclose($out);
}

echo "Số lượt đánh giá ban đầu: $before\nSố lượt đánh giá sau khi làm sạch: $after\n";
echo "\nLÀM SẠCH DỮ LIỆU THÀNH CÔNG! Thư mục lưu: $outDir\n";
