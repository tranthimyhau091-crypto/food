<?php
// Hàm dùng chung cho các script dòng lệnh trong thư mục tools/
if (PHP_SAPI !== 'cli') {
    exit('Chỉ chạy bằng dòng lệnh (php tools/ten_file.php).');
}

require __DIR__ . '/../includes/bootstrap.php';

/** Đọc CSV từng dòng, trả về mảng kết hợp theo tiêu đề cột */
function read_csv(string $path): Generator
{
    $handle = fopen($path, 'r');
    if (!$handle) {
        throw new RuntimeException("Không mở được file: $path");
    }

    $header = fgetcsv($handle, 0, ',', '"', '');
    if ($header) {
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]); // bỏ BOM
    }

    while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
        if (count($row) === 1 && $row[0] === null) {
            continue;
        }
        $row = array_pad($row, count($header), '');
        yield array_combine($header, array_slice($row, 0, count($header)));
    }

    fclose($handle);
}

/** Chuyển chuỗi dạng "['a', 'b']" của Python thành mảng PHP */
function parse_py_list(?string $value): array
{
    if ($value === null || trim($value) === '') {
        return [];
    }

    preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'|\"((?:[^\"\\\\]|\\\\.)*)\"/u", $value, $m, PREG_SET_ORDER);

    $items = [];
    foreach ($m as $match) {
        $items[] = stripslashes(($match[1] ?? '') !== '' ? $match[1] : ($match[2] ?? ''));
    }

    return $items;
}

function data_path(string $relative): string
{
    return __DIR__ . '/../data/' . ltrim($relative, '/');
}
