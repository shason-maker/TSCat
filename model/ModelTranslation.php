<?php
require_once __DIR__ . '/master.php';
require_once __DIR__ . '/../config/db.php';

// Bảng translations (kèm games, rpg_engines, users, reviews)
// Tích hợp cả phương thức của Catalog (nhánh Danh-muc-san-pham) và nhánh chính RPGTranslation
class ModelTranslation extends Master {
    private $db;

    // Các kiểu sắp xếp cho phép từ nhánh Danh-muc-san-pham
    public static $sorts = [
        'newest'     => ['Mới nhất',       't.created_at DESC'],
        'popular'    => ['Tải nhiều nhất', 't.downloads_count DESC'],
        'rating'     => ['Đánh giá cao',   'avg_rating DESC, review_count DESC'],
        'price_asc'  => ['Giá thấp → cao', 't.price ASC'],
        'price_desc' => ['Giá cao → thấp', 't.price DESC'],
        'name'       => ['Tên A → Z',      'g.title ASC'],
    ];

    public function __construct() {
        parent::__construct();
        $this->db = connect::getInstanceShared();
    }

    /**
     * Lấy danh sách bản dịch theo bộ lọc nâng cao (Catalog - nhánh Danh-muc-san-pham)
     */
    public function getCatalog(array $f) {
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

    // Lấy tất cả bản dịch kèm thông tin game và engine
    public function getAllTranslations($filters = [], $includeAllStatuses = false) {
        $where  = $includeAllStatuses ? ["1=1"] : ["t.status = 'active'"];
        $params = [];

        if (!empty($filters['game_id'])) {
            $where[]  = "t.game_id = ?";
            $params[] = (int)$filters['game_id'];
        }
        if (!empty($filters['engine_id'])) {
            $where[]  = "g.engine_id = ?";
            $params[] = (int)$filters['engine_id'];
        }
        if (!empty($filters['joiplay'])) {
            $where[]  = "t.is_joiplay_supported = 1";
        }
        if (isset($filters['free']) && $filters['free'] === '1') {
            $where[]  = "t.price = 0";
        }
        if (!empty($filters['age_rating'])) {
            $where[]  = "g.age_rating = ?";
            $params[] = $filters['age_rating'];
        }
        if (!empty($filters['keyword'])) {
            $kw = "%" . trim($filters['keyword']) . "%";
            $where[]  = "(t.title LIKE ? OR g.title LIKE ? OR g.vietnamese_title LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereStr = implode(' AND ', $where);
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image,
                       g.age_rating, g.slug AS game_slug, e.name AS engine_name,
                       u.full_name AS translator_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                JOIN users u ON t.translator_id = u.id
                WHERE $whereStr
                ORDER BY t.id DESC";
        return $this->db->getList($sql, $params);
    }

    public function getById($id) {
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image,
                       g.slug AS game_slug, e.name AS engine_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE t.id = ?";
        return $this->db->getInstance($sql, [(int)$id]);
    }

    public function getTranslationBySlug($slug) {
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image,
                       g.description AS game_description, g.age_rating, g.circle_author,
                       g.product_code, g.slug AS game_slug,
                       e.name AS engine_name, u.full_name AS translator_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                JOIN users u ON t.translator_id = u.id
                WHERE t.slug = ? AND t.status = 'active'";
        return $this->db->getInstance($sql, [$slug]);
    }

    public function getRelated($game_id, $exclude_id, $limit = 4) {
        $limit = (int)$limit;
        $sql = "SELECT t.*, g.title AS game_title, g.cover_image, g.slug AS game_slug
                FROM translations t
                JOIN games g ON t.game_id = g.id
                WHERE t.game_id = ? AND t.id != ? AND t.status = 'active'
                LIMIT $limit";
        return $this->db->getList($sql, [(int)$game_id, (int)$exclude_id]);
    }

    public function getLatest($limit = 8) {
        $limit = (int)$limit;
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image,
                       g.slug AS game_slug, e.name AS engine_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE t.status = 'active'
                ORDER BY t.id DESC LIMIT $limit";
        return $this->db->getList($sql, []);
    }

    public function getFree($limit = 4) {
        $limit = (int)$limit;
        $sql = "SELECT t.*, g.title AS game_title, g.cover_image, g.slug AS game_slug
                FROM translations t
                JOIN games g ON t.game_id = g.id
                WHERE t.price = 0 AND t.status = 'active'
                ORDER BY t.downloads_count DESC LIMIT $limit";
        return $this->db->getList($sql, []);
    }

    public function countTranslations() {
        $row = $this->db->getInstance("SELECT COUNT(*) AS total FROM translations");
        return (int)($row['total'] ?? 0);
    }

    public function getReviews($translation_id) {
        $sql = "SELECT r.*, u.username, u.full_name, u.avatar
                FROM reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.translation_id = ?
                ORDER BY r.id DESC";
        return $this->db->getList($sql, [(int)$translation_id]);
    }

    public function addReview($user_id, $translation_id, $rating, $comment) {
        $rating = (int)$rating;
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException("Số sao đánh giá phải nằm trong khoảng từ 1 đến 5.");
        }
        $comment = trim($comment);
        if (mb_strlen($comment, 'UTF-8') < 10) {
            throw new InvalidArgumentException("Nội dung đánh giá phải có ít nhất 10 ký tự.");
        }
        $sql = "INSERT INTO reviews (user_id, translation_id, rating, comment) VALUES (?, ?, ?, ?)";
        return $this->db->execute($sql, [(int)$user_id, (int)$translation_id, $rating, $comment]);
    }

    public function incrementDownload($id) {
        return $this->db->execute(
            "UPDATE translations SET downloads_count = downloads_count + 1 WHERE id = ?",
            [(int)$id]
        );
    }

    public function createTranslation($data) {
        $slug = trim($data['slug']) ?: createSlug($data['title']);
        if ($this->db->getInstance("SELECT id FROM translations WHERE slug = ?", [$slug])) {
            $slug .= '-' . time();
        }
        $sql = "INSERT INTO translations (
                    game_id, translator_id, title, slug, patch_version, game_version_compat,
                    patch_type, completion_percent, is_joiplay_supported, has_font_fix,
                    has_image_translated, price, demo_link, file_download_url, file_size,
                    installation_guide, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->execute($sql, [
            (int)$data['game_id'],
            (int)$data['translator_id'],
            trim($data['title']),
            $slug,
            trim($data['patch_version']) ?: '1.0',
            trim($data['game_version_compat']) ?: null,
            $data['patch_type'] ?? 'patch_only',
            max(0, min(100, (int)$data['completion_percent'])),
            !empty($data['is_joiplay_supported']) ? 1 : 0,
            !empty($data['has_font_fix']) ? 1 : 0,
            !empty($data['has_image_translated']) ? 1 : 0,
            max(0, (float)$data['price']),
            trim($data['demo_link']) ?: null,
            trim($data['file_download_url']) ?: '',
            trim($data['file_size']) ?: null,
            trim($data['installation_guide']) ?: null,
            $data['status'] ?? 'active'
        ]);
        return $this->db->lastInsertId();
    }

    public function updateTranslation($id, $data) {
        $slug = trim($data['slug']) ?: createSlug($data['title']);
        $existing = $this->db->getInstance("SELECT id FROM translations WHERE slug = ?", [$slug]);
        if ($existing && (int)$existing['id'] !== (int)$id) {
            throw new InvalidArgumentException("Slug '{$slug}' đã tồn tại ở bản dịch khác.");
        }
        $sql = "UPDATE translations SET
                    game_id = ?, title = ?, slug = ?, patch_version = ?, game_version_compat = ?,
                    patch_type = ?, completion_percent = ?, is_joiplay_supported = ?, has_font_fix = ?,
                    has_image_translated = ?, price = ?, demo_link = ?, file_download_url = ?,
                    file_size = ?, installation_guide = ?, status = ?
                WHERE id = ?";
        return $this->db->execute($sql, [
            (int)$data['game_id'],
            trim($data['title']),
            $slug,
            trim($data['patch_version']) ?: '1.0',
            trim($data['game_version_compat']) ?: null,
            $data['patch_type'] ?? 'patch_only',
            max(0, min(100, (int)$data['completion_percent'])),
            !empty($data['is_joiplay_supported']) ? 1 : 0,
            !empty($data['has_font_fix']) ? 1 : 0,
            !empty($data['has_image_translated']) ? 1 : 0,
            max(0, (float)$data['price']),
            trim($data['demo_link']) ?: null,
            trim($data['file_download_url']) ?: '',
            trim($data['file_size']) ?: null,
            trim($data['installation_guide']) ?: null,
            $data['status'] ?? 'active',
            (int)$id
        ]);
    }

    public function deleteTranslation($id) {
        return $this->db->execute("DELETE FROM translations WHERE id = ?", [(int)$id]);
    }
}
