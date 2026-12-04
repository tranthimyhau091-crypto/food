<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    if (!csrf_valid()) {
        $error = 'Phiên làm việc không hợp lệ. Hãy tải lại trang.';
    } else {
        $file = $_FILES['csv_file']['tmp_name'];
        if ($_FILES['csv_file']['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file)) {
            $error = 'Lỗi tải file lên.';
        } else {
            $handle = fopen($file, 'r');
            if ($handle === false) {
                $error = 'Không thể đọc file CSV.';
            } else {
                // Bỏ qua dòng tiêu đề (và xử lý UTF-8 BOM ở tên nếu có)
                fgetcsv($handle, 10000, ",");

                $pdo = db();
                $pdo->beginTransaction();
                $successCount = 0;
                $errorCount = 0;

                // Cấu trúc CSV yêu cầu: Tên món, Calo, Thời gian, Độ khó (de/trung_binh/kho), Mô tả, Nguyên liệu, Chế độ ăn (chay,keto...)
                while (($data = fgetcsv($handle, 10000, ",")) !== false) {
                    if (count($data) < 5) {
                        continue;
                    }
                    $ten = preg_replace('/^\xEF\xBB\xBF/', '', trim((string) $data[0]));
                    if ($ten === '') {
                        continue;
                    }

                    $calo = (int) ($data[1] ?? 0);
                    $thoiGian = (int) ($data[2] ?? 0);
                    $rawDiff = trim((string) ($data[3] ?? 'de'));
                    $doKho = in_array($rawDiff, ['de', 'trung_binh', 'kho'], true) ? $rawDiff : 'de';
                    $moTa = trim((string) $data[4]) . "\n\n[Nguyên liệu]: " . trim((string) ($data[5] ?? ''));

                    // Xử lý Tags chế độ ăn (VD: "chay, eat_clean")
                    $tags = [];
                    if (!empty($data[6])) {
                        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $data[6]))));
                    }
                    $dietTags = json_encode($tags, JSON_UNESCAPED_UNICODE);

                    try {
                        $stmt = $pdo->prepare("INSERT INTO mon_an (ten, calo, thoi_gian_chuan_bi, do_kho, mo_ta, diet_tags, trang_thai) VALUES (?, ?, ?, ?, ?, ?, 'da_duyet')");
                        $stmt->execute([$ten, $calo, $thoiGian, $doKho, $moTa, $dietTags]);
                        $successCount++;
                    } catch (Throwable $e) {
                        $errorCount++;
                    }
                }
                $pdo->commit();
                fclose($handle);
                $message = "Đã nhập thành công {$successCount} món ăn. Lỗi: {$errorCount} món.";
            }
        }
    }
}

$pageTitle = 'Nhập món ăn hàng loạt';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="section-title mb-4">Nhập món ăn từ file CSV</h2>

            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <div class="card border-0 shadow-sm p-4 rounded-4">
                <p class="text-muted">File CSV cần có các cột theo thứ tự sau (phân cách bằng dấu phẩy):</p>
                <code class="d-block bg-light p-3 mb-3 rounded">Tên món, Calo, Thời gian nấu, Độ khó, Mô tả, Nguyên liệu, Tags chế độ ăn</code>
                <p class="small text-secondary mb-4">* Cột "Độ khó": điền <code>de</code>, <code>trung_binh</code>, hoặc <code>kho</code>.<br>
* Cột "Tags chế độ ăn": điền <code>chay</code>, <code>keto</code>, <code>eat_clean</code> (nếu nhiều tag thì cách nhau dấu phẩy).</p>

                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="file" name="csv_file" class="form-control mb-3" accept=".csv" required>
                    <button type="submit" class="btn btn-primary w-100 py-2">Bắt đầu nhập dữ liệu</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>