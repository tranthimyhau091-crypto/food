<?php
/**
 * Gợi ý món ăn tương tự bằng TF-IDF + Cosine Similarity
 * - Nội dung mỗi món có trọng số cao ở tên món > nguyên liệu > ẩm thực/khẩu vị > mô tả
 * - Đặc trưng: từ đơn + cụm hai từ, sublinear TF, IDF làm mượt, chuẩn hóa L2
 * - Vector được lưu cache trong cache/tfidf.cache (tự làm mới khi dữ liệu đổi hoặc sau 1 giờ)
 */
class FoodRecommender
{
    private PDO $pdo;

    /** @var array<int, array<string, float>> id món => [từ => trọng số] */
    private array $vectors = [];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->load();
    }

    public static function clearCache(): void
    {
        $file = __DIR__ . '/../cache/tfidf.cache';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private function load(): void
    {
        $cacheDir = __DIR__ . '/../cache';
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0777, true);
        }

        $file      = $cacheDir . '/tfidf.cache';
        $signature = $this->signature();

        if (is_file($file)) {
            $data = @unserialize((string) file_get_contents($file), ['allowed_classes' => false]);

            if (
                is_array($data)
                && ($data['sig'] ?? '') === $signature
                && (time() - (int) ($data['time'] ?? 0)) < 3600
                && !empty($data['vectors'])
            ) {
                $this->vectors = $data['vectors'];
                return;
            }
        }

        $this->vectors = $this->build();

        @file_put_contents(
            $file,
            serialize(['sig' => $signature, 'time' => time(), 'vectors' => $this->vectors]),
            LOCK_EX
        );
    }

    private function signature(): string
    {
        $row = $this->pdo->query(
            "SELECT COUNT(*) AS c,
                    COALESCE(MAX(ma_mon_an), 0) AS m,
                    COALESCE(SUM(CHAR_LENGTH(COALESCE(ten, '')) + CHAR_LENGTH(COALESCE(mo_ta, ''))), 0) AS l
             FROM mon_an
             WHERE trang_thai = 'da_duyet'"
        )->fetch();

        return ($row['c'] ?? 0) . '-' . ($row['m'] ?? 0) . '-' . ($row['l'] ?? 0);
    }

    private function content(array $r): string
    {
        $rep = static fn ($text, int $n): string => str_repeat(trim((string) $text) . ' ', $n);
        $ten = (string) ($r['ten'] ?? '');
        $moTa = (string) ($r['mo_ta'] ?? '');

        // Nhân bản tên món nhiều lần để ưu tiên mạnh khi tìm món tương tự
        return implode(' ', [
            $rep($ten, 6),
            $rep($moTa, 1),
        ]);
    }

    /** Từ đơn (>= 2 ký tự) và cụm hai từ liên tiếp */
    private function tokens(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $words = array_values(array_filter($words, static fn ($w) => mb_strlen($w) >= 2));

        $tokens = $words;
        for ($i = 0, $n = count($words) - 1; $i < $n; $i++) {
            $tokens[] = $words[$i] . ' ' . $words[$i + 1];
        }

        return $tokens;
    }

    private function build(): array
    {
        $rows = $this->pdo->query(
            "SELECT ma_mon_an, ten, mo_ta
             FROM mon_an
             WHERE trang_thai = 'da_duyet' AND ten IS NOT NULL AND TRIM(ten) <> ''"
        )->fetchAll();

        $tfs = [];
        $df  = [];

        foreach ($rows as $row) {
            $tf = array_count_values(array_map('strval', $this->tokens($this->content($row))));
            $tfs[(int) $row['ma_mon_an']] = $tf;

            foreach (array_keys($tf) as $term) {
                $df[$term] = ($df[$term] ?? 0) + 1;
            }
        }

        $total   = count($tfs);
        $vectors = [];

        foreach ($tfs as $id => $tf) {
            $vector = [];
            $norm   = 0.0;

            foreach ($tf as $term => $count) {
                $weight = (1 + log($count)) * (log((1 + $total) / (1 + $df[$term])) + 1);
                $vector[$term] = $weight;
                $norm += $weight * $weight;
            }

            $norm = sqrt($norm) ?: 1.0;

            foreach ($vector as $term => $weight) {
                $vector[$term] = round($weight / $norm, 6);
            }

            $vectors[$id] = $vector;
        }

        return $vectors;
    }

    /** @return array<int, array{id:int, similarity:float}> */
    public function similar(int $foodId, int $limit = 5): array
    {
        if (!isset($this->vectors[$foodId])) {
            return [];
        }

        $target = $this->vectors[$foodId];
        $scores = [];

        foreach ($this->vectors as $id => $vector) {
            if ($id === $foodId) {
                continue;
            }

            [$small, $large] = count($target) <= count($vector) ? [$target, $vector] : [$vector, $target];
            $dot = 0.0;

            foreach ($small as $term => $weight) {
                if (isset($large[$term])) {
                    $dot += $weight * $large[$term];
                }
            }

            if ($dot > 0) {
                $scores[$id] = $dot;
            }
        }

        arsort($scores);

        $result = [];
        foreach (array_slice($scores, 0, $limit, true) as $id => $score) {
            $result[] = ['id' => (int) $id, 'similarity' => round($score, 3)];
        }

        return $result;
    }
}