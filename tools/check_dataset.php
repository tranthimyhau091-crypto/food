<?php
// Thay cho check_dataset.py: kiểm tra nhanh 2 file CSV gốc trong data/
require __DIR__ . '/_helpers.php';

foreach (['RAW_recipes.csv', 'RAW_interactions.csv'] as $filename) {
    $path = data_path($filename);

    echo "\n" . str_repeat('=', 60) . "\nFILE: $filename\n";

    if (!is_file($path)) {
        echo "Không tìm thấy file: $path\n";
        continue;
    }

    $rows    = 0;
    $missing = [];
    $first   = [];
    $columns = [];

    foreach (read_csv($path) as $row) {
        if ($rows === 0) {
            $columns = array_keys($row);
            $missing = array_fill_keys($columns, 0);
        }

        foreach ($row as $column => $value) {
            if ($value === '' || $value === null) {
                $missing[$column]++;
            }
        }

        if ($rows < 5) {
            $first[] = $row;
        }

        $rows++;
    }

    echo "Số dòng: $rows\nSố cột: " . count($columns) . "\nTên các cột: " . implode(', ', $columns) . "\n";
    echo "\nSố giá trị bị thiếu ở từng cột:\n";
    foreach ($missing as $column => $count) {
        printf("  %-20s %d\n", $column, $count);
    }

    echo "\n5 dòng dữ liệu đầu tiên:\n";
    foreach ($first as $row) {
        echo '  ' . mb_strimwidth(implode(' | ', $row), 0, 200, '...') . "\n";
    }
}

echo "\nHOÀN THÀNH KIỂM TRA DỮ LIỆU!\n";
