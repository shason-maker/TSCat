<?php
require_once __DIR__ . '/../config/db.php';

class ModelTranslation {
    private $db;

    public function __construct() {
        $conn = new connect();
        $this->db = $conn;
    }

    // Lấy tất cả bản dịch kèm thông tin game và engine
    public function getAllTranslations($filters = []) {
        $where  = ["t.status = 'active'"];
        $params = [];

        if (!empty($filters['engine_id'])) {
            $where[]  = "g.engine_id = ?";
            $params[] = $filters['engine_id'];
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

        $whereStr = implode(' AND ', $where);
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image, 
                       g.age_rating, g.slug AS game_slug, e.name AS engine_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE $whereStr
                ORDER BY t.id DESC";
        return $this->db->getList($sql, $params);
    }

    // Lấy chi tiết 1 bản dịch theo slug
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

    // Lấy bản dịch liên quan (cùng game)
    public function getRelated($game_id, $exclude_id, $limit = 4) {
        $sql = "SELECT t.*, g.title AS game_title, g.cover_image, g.slug AS game_slug
                FROM translations t
                JOIN games g ON t.game_id = g.id
                WHERE t.game_id = ? AND t.id != ? AND t.status = 'active'
                LIMIT $limit";
        return $this->db->getList($sql, [$game_id, $exclude_id]);
    }

    // Mới nhất (trang chủ)
    public function getLatest($limit = 8) {
        $sql = "SELECT t.*, g.title AS game_title, g.vietnamese_title, g.cover_image,
                       g.slug AS game_slug, e.name AS engine_name
                FROM translations t
                JOIN games g ON t.game_id = g.id
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE t.status = 'active'
                ORDER BY t.id DESC LIMIT $limit";
        return $this->db->getList($sql, []);
    }

    // Miễn phí (trang chủ)
    public function getFree($limit = 4) {
        $sql = "SELECT t.*, g.title AS game_title, g.cover_image, g.slug AS game_slug
                FROM translations t
                JOIN games g ON t.game_id = g.id
                WHERE t.price = 0 AND t.status = 'active'
                ORDER BY t.downloads_count DESC LIMIT $limit";
        return $this->db->getList($sql, []);
    }

    // Lấy đánh giá
    public function getReviews($translation_id) {
        $sql = "SELECT r.*, u.username, u.avatar
                FROM reviews r
                JOIN users u ON r.user_id = u.id
                WHERE r.translation_id = ?
                ORDER BY r.id DESC";
        return $this->db->getList($sql, [$translation_id]);
    }

    // Tăng lượt tải
    public function incrementDownload($id) {
        $this->db->execute(
            "UPDATE translations SET downloads_count = downloads_count + 1 WHERE id = ?",
            [$id]
        );
    }
}
