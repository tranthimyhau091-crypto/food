<?php
// Thay cho export_foods.py: xuất món id 6-105 ra data/foods_to_translate.csv để dịch
require __DIR__ . '/_helpers.php';

$output = data_path('foods_to_translate.csv');

echo "Đang lấy dữ liệu món ăn từ MySQL...\n";

$foods = db()->query(
    'SELECT id, name, description, ingredients FROM mon_an WHERE id BETWEEN 6 AND 105 ORDER BY id'
)->fetchAll();

$handle = fopen($output, 'w');
fwrite($handle, "\xEF\xBB\xBF");
fputcsv($handle, ['id', 'name_en', 'description_en', 'ingredients_en', 'name_vi', 'description_vi', 'ingredients_vi'], ',', '"', '');

foreach ($foods as $food) {
    fputcsv($handle, [$food['id'], $food['name'] ?? '', $food['description'] ?? '', $food['ingredients'] ?? '', '', '', ''], ',', '"', '');
}
fclose($handle);

echo "\nXUẤT DỮ LIỆU THÀNH CÔNG!\nSố món ăn: " . count($foods) . "\nFile đã lưu: $output\n";
