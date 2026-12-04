<?php
require __DIR__ . '/../includes/bootstrap.php';

api_require_csrf();
$data = json_input();
$ingredients = trim($data['ingredients'] ?? '');

if (!$ingredients) {
    json_response(['success' => false, 'message' => 'Vui lòng nhập nguyên liệu']);
}

try {
    $pdo = db();
    $userIngs = array_filter(array_map('trim', explode(',', mb_strtolower($ingredients))));

    $conditions = [];
    $params = [];
    foreach ($userIngs as $ui) {
        $conditions[] = "(ten LIKE ? OR mo_ta LIKE ?)";
        $params[] = "%$ui%";
        $params[] = "%$ui%";
    }

    $sql = "SELECT * FROM mon_an WHERE trang_thai = 'da_duyet'
            AND (" . implode(" OR ", $conditions) . ") LIMIT 20";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $foods = $stmt->fetchAll();

    if (!$foods) {
        json_response(['success' => true, 'foods' => [], 'message' => 'Không tìm thấy món nào.']);
    }

    $results = [];
    foreach ($foods as $f) {
        $tenMon = mb_strtolower($f['ten'] ?? '');
        $moTa   = mb_strtolower($f['mo_ta'] ?? '');
        $missing = [];
        $matchPercent = 0;
        $hasRecipeData = false;

        if (preg_match('/\[Nguyên liệu\]: (.*)/iu', $moTa, $matches)) {
            $rawIngs = trim($matches[1]);
            if ($rawIngs !== '') {
                $hasRecipeData = true;
                $recipeIngs = array_filter(array_map('trim', explode(',', $rawIngs)));
                if (count($recipeIngs) > 0) {
                    $matchedCount = 0;
                    foreach ($recipeIngs as $ri) {
                        $hasIt = false;
                        foreach ($userIngs as $ui) {
                            if (str_contains($ri, $ui)) { $hasIt = true; break; }
                        }
                        if ($hasIt) $matchedCount++;
                        else $missing[] = $ri;
                    }
                    $matchPercent = round(($matchedCount / count($recipeIngs)) * 100);
                }
            }
        }

        foreach ($userIngs as $ui) {
            if (preg_match('/\b' . preg_quote($ui, '/') . '\b/iu', $tenMon)) {
                $matchPercent += 40;
                break;
            }
        }
        $matchPercent = min(99, $matchPercent);

        if ($matchPercent >= 30) {
            if (!$hasRecipeData) {
                $missing = ["Chưa có thông tin chi tiết nguyên liệu."];
            }
            $results[] = [
                'id'            => (int)$f['ma_mon_an'],
                'ten'           => $f['ten'],
                'image'         => food_image($f['anh_dai_dien'] ?? '', $f['ma_mon_an']),
                'match_percent' => $matchPercent,
                'missing'       => array_slice($missing, 0, 4),
            ];
        }
    }

    usort($results, fn($a, $b) => $b['match_percent'] <=> $a['match_percent']);
    json_response(['success' => true, 'foods' => array_slice($results, 0, 6)]);
} catch (Throwable $e) {
    // SỬA: log lại, không lộ message
    error_log('Lỗi ingredient_search: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Hệ thống đang bận. Vui lòng thử lại sau.'], 500);
}