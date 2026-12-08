<?php
require_once __DIR__ . '/master.php';

// Bảng translations (kèm games, rpg_engines, users, reviews)
class ModelTranslation extends Master
{
    // Các kiểu sắp xếp cho phép: key => [nhãn, ORDER BY]
    public static $sorts = [
        'newest'     => ['Mới nhất',       't.created_at DESC'],
        'popular'    => ['Tải nhiều nhất', 't.downloads_count DESC'],
        'rating'     => ['Đánh giá cao',   'avg_rating DESC, review_count DESC'],
        'price_asc'  => ['Giá thấp → cao', 't.price ASC'],
        'price_desc' => ['Giá cao → thấp', 't.price DESC'],
        'name'       => ['Tên A → Z',      'g.title ASC'],
    ];

    /**
     * Lấy danh sách bản dịch theo bộ lọc.
     * $f = [q, author, engines[], types[], ages[], prices[], features[], sort]
     */
    public function getCatalog(array $f)
    {
        $where  = ["t.status = 'active'"];
        $params = [];

        if ($f['q'] !== '') {
            $where[] = '(g.title LIKE ? OR g.vietnamese_title LIKE ? OR t.title LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        if ($f['author'] !== '') {
            $where[] = '(g.circle_author LIKE ? OR u.full_name LIKE ? OR u.username LIKE ?)';
            array_push($params, "%{$f['author']}%", "%{$f['author']}%", "%{$f['author']}%");
        }
        if ($f['engines']) {
            $where[] = 'g.engine_id IN (' . $this->placeholders($f['engines']) . ')';
            $params  = array_merge($params, $f['engines']);
        }
        if ($f['types']) {
            $where[] = 't.patch_type IN (' . $this->placeholders($f['types']) . ')';
            $params  = array_merge($params, $f['types']);
        }
        if ($f['ages']) {
            $where[] = 'g.age_rating IN (' . $this->placeholders($f['ages']) . ')';
            $params  = array_merge($params, $f['ages']);
        }
        if (count($f['prices']) === 1) {
            $where[] = $f['prices'][0] === 'free' ? 't.price = 0' : 't.price > 0';
        }
        if (in_array('joiplay',  $f['features'])) $where[] = 't.is_joiplay_supported = 1';
        if (in_array('image',    $f['features'])) $where[] = 't.has_image_translated = 1';
        if (in_array('font',     $f['features'])) $where[] = 't.has_font_fix = 1';
        if (in_array('complete', $f['features'])) $where[] = 't.completion_percent = 100';

        $order = self::$sorts[$f['sort']][1] ?? self::$sorts['newest'][1];

        $sql = "SELECT t.id, t.title, t.slug, t.patch_version, t.patch_type, t.completion_percent,
                       t.is_joiplay_supported, t.has_image_translated, t.price, t.file_size, t.downloads_count,
                       g.title AS game_title, g.vietnamese_title, g.circle_author, g.cover_image, g.age_rating,
                       en.name AS engine_name,
                       COALESCE(u.full_name, u.username) AS translator_name,
                       COALESCE(r.avg_rating, 0)   AS avg_rating,
                       COALESCE(r.review_count, 0) AS review_count
                FROM translations t
                JOIN games g        ON g.id = t.game_id
                JOIN rpg_engines en ON en.id = g.engine_id
                JOIN users u        ON u.id = t.translator_id
                LEFT JOIN (
                    SELECT translation_id, ROUND(AVG(rating), 1) AS avg_rating, COUNT(*) AS review_count
                    FROM reviews GROUP BY translation_id
                ) r ON r.translation_id = t.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY $order";

        return $this->getAll($sql, $params);
    }
}
