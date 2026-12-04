<?php
// Thay cho import_foods.py: nhập 100 món đầu tiên từ data/processed/recipes_clean.csv vào bảng mon_an
require __DIR__ . '/_helpers.php';

const LIMIT = 100;

$csv = data_path('processed/recipes_clean.csv');
if (!is_file($csv)) {
    exit("Không tìm thấy $csv. Hãy chạy tools/clean_dataset.php trước.\n");
}

$cuisines = ['mexican', 'italian', 'american', 'chinese', 'indian', 'french', 'japanese', 'korean', 'thai', 'vietnamese'];

function clean_text($value): ?string
{
    $value = trim((string) $value);
    return ($value === '' || strtolower($value) === 'nan') ? null : $value;
}

$pdo = db();
$check  = $pdo->prepare('SELECT id FROM mon_an WHERE name = ?');
$insert = $pdo->prepare(
    'INSERT INTO mon_an (name, description, ingredients, cuisine, taste, difficulty, cooking_time, category_id)
     VALUES (?, ?, ?, ?, NULL, NULL, ?, NULL)'
);

$inserted = $skipped = $count = 0;
$names    = [];

try {
    $pdo->beginTransaction();

    foreach (read_csv($csv) as $row) {
        $name = clean_text($row['name'] ?? '');
        if ($name === null || isset($names[$name])) {
            continue; // bỏ tên trống / trùng trong file
        }
        $names[$name] = true;

        if (++$count > LIMIT) {
            break;
        }

        $check->execute([$name]);
        if ($check->fetch()) {
            $skipped++;
            continue;
        }

        $ingredients = implode(', ', parse_py_list($row['ingredients'] ?? '')) ?: clean_text($row['ingredients'] ?? '');

        $cuisine = null;
        foreach (parse_py_list($row['tags'] ?? '') as $tag) {
            if (in_array(strtolower($tag), $cuisines, true)) {
                $cuisine = $tag;
                break;
            }
        }

        $minutes = is_numeric($row['minutes'] ?? '') && (float) $row['minutes'] >= 0 ? (int) $row['minutes'] : null;

        $insert->execute([$name, clean_text($row['description'] ?? ''), $ingredients, $cuisine, $minutes]);
        $inserted++;
    }

    $pdo->commit();
    FoodRecommender::clearCache();

    echo "\nNHẬP DỮ LIỆU THÀNH CÔNG!\nSố món đã thêm: $inserted\nSố món bị bỏ qua: $skipped\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    echo 'Lỗi khi nhập dữ liệu: ' . $e->getMessage() . "\n";
}
