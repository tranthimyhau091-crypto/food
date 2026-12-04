<?php
// Thay cho phần "chạy thử" trong recommend.py / food_recommender.py
//   php tools/test_recommend.php 1
require __DIR__ . '/_helpers.php';

$id = (int) ($argv[1] ?? 1);

$food = fetch_food($id);
if ($food === null) {
    exit("Không tìm thấy món có id = $id\n");
}

echo "Món ăn được chọn: {$food['display_name']}\n\n5 món ăn được AI gợi ý:\n";

foreach ((new FoodRecommender(db()))->similar($id, 5) as $item) {
    $similar = fetch_food($item['id']);
    printf("- %s | Độ tương đồng: %s | %s%%\n", $similar['display_name'], $item['similarity'], round($item['similarity'] * 100, 1));
}
