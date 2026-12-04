<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['success' => false]);
api_require_csrf();
$data = json_input();
$action = $data['action'] ?? '';
$id = (int)($data['id'] ?? 0);

try {
    if ($action === 'mark_read' && $id > 0) {
        db()->prepare("UPDATE thong_bao SET da_doc = 1 WHERE ma_thong_bao = ? AND ma_nguoi_dung = ?")->execute([$id, current_user_id()]);
    } elseif ($action === 'mark_all_read') {
        db()->prepare("UPDATE thong_bao SET da_doc = 1 WHERE ma_nguoi_dung = ?")->execute([current_user_id()]);
    } elseif ($action === 'delete' && $id > 0) {
        db()->prepare("DELETE FROM thong_bao WHERE ma_thong_bao = ? AND ma_nguoi_dung = ?")->execute([$id, current_user_id()]);
    }
    json_response(['success' => true]);
} catch (Throwable $e) {
    json_response(['success' => false]);
}