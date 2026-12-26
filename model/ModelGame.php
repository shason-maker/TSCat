<?php
require_once __DIR__ . '/../config/db.php';

class ModelGame {
    private $db;

    public function __construct() {
        $this->db = connect::getInstanceShared();
    }

    // Lấy danh sách tất cả game (có phân trang)
    public function getAllGames($offset = 0, $limit = 50) {
        $sql = "SELECT g.*, e.name AS engine_name,
                       (SELECT COUNT(*) FROM translations t WHERE t.game_id = g.id AND t.status = 'active') AS translation_count,
                       (SELECT t.slug FROM translations t WHERE t.game_id = g.id AND t.status = 'active' ORDER BY t.id DESC LIMIT 1) AS primary_trans_slug
                FROM games g
                JOIN rpg_engines e ON g.engine_id = e.id
                ORDER BY g.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->db->prepare($sql);
        $stmt->bindValue(':limit',  (int)$limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy 1 game theo ID
    public function getGameById($id) {
        $sql = "SELECT g.*, e.name AS engine_name
                FROM games g
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE g.id = ?";
        return $this->db->getInstance($sql, [(int)$id]);
    }

    // Lấy 1 game theo slug
    public function getGameBySlug($slug) {
        $sql = "SELECT g.*, e.name AS engine_name
                FROM games g
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE g.slug = ?";
        return $this->db->getInstance($sql, [$slug]);
    }

    // Đếm tổng số game
    public function countGames() {
        $row = $this->db->getInstance("SELECT COUNT(*) AS total FROM games");
        return (int)($row['total'] ?? 0);
    }

    // Danh sách engine
    public function getEngines() {
        return $this->db->getList("SELECT * FROM rpg_engines ORDER BY id ASC");
    }

    // Lọc game theo engine
    public function getGamesByEngine($engine_id) {
        $sql = "SELECT g.*, e.name AS engine_name,
                       (SELECT COUNT(*) FROM translations t WHERE t.game_id = g.id AND t.status = 'active') AS translation_count,
                       (SELECT t.slug FROM translations t WHERE t.game_id = g.id AND t.status = 'active' ORDER BY t.id DESC LIMIT 1) AS primary_trans_slug
                FROM games g
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE g.engine_id = ?
                ORDER BY g.id DESC";
        return $this->db->getList($sql, [(int)$engine_id]);
    }

    // Tìm kiếm game
    public function searchGames($keyword) {
        $kw  = "%$keyword%";
        $sql = "SELECT g.*, e.name AS engine_name,
                       (SELECT COUNT(*) FROM translations t WHERE t.game_id = g.id AND t.status = 'active') AS translation_count,
                       (SELECT t.slug FROM translations t WHERE t.game_id = g.id AND t.status = 'active' ORDER BY t.id DESC LIMIT 1) AS primary_trans_slug
                FROM games g
                JOIN rpg_engines e ON g.engine_id = e.id
                WHERE g.title LIKE ? OR g.vietnamese_title LIKE ? OR g.circle_author LIKE ? OR g.product_code LIKE ?
                ORDER BY g.id DESC";
        return $this->db->getList($sql, [$kw, $kw, $kw, $kw]);
    }

    // Admin CRUD Game
    public function createGame($data) {
        $slug = trim($data['slug']) ?: createSlug($data['title']);
        if ($this->getGameBySlug($slug)) {
            $slug .= '-' . time();
        }
        $sql = "INSERT INTO games (engine_id, title, vietnamese_title, slug, circle_author, product_code, cover_image, description, age_rating)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->execute($sql, [
            (int)$data['engine_id'],
            trim($data['title']),
            trim($data['vietnamese_title']) ?: null,
            $slug,
            trim($data['circle_author']) ?: null,
            trim($data['product_code']) ?: null,
            trim($data['cover_image']) ?: null,
            trim($data['description']) ?: null,
            $data['age_rating'] ?? 'all_ages'
        ]);
        return $this->db->lastInsertId();
    }

    public function updateGame($id, $data) {
        $slug = trim($data['slug']) ?: createSlug($data['title']);
        $existing = $this->getGameBySlug($slug);
        if ($existing && (int)$existing['id'] !== (int)$id) {
            throw new InvalidArgumentException("Slug '{$slug}' đã tồn tại ở game khác.");
        }
        $sql = "UPDATE games
                SET engine_id = ?, title = ?, vietnamese_title = ?, slug = ?,
                    circle_author = ?, product_code = ?, cover_image = ?, description = ?, age_rating = ?
                WHERE id = ?";
        return $this->db->execute($sql, [
            (int)$data['engine_id'],
            trim($data['title']),
            trim($data['vietnamese_title']) ?: null,
            $slug,
            trim($data['circle_author']) ?: null,
            trim($data['product_code']) ?: null,
            trim($data['cover_image']) ?: null,
            trim($data['description']) ?: null,
            $data['age_rating'] ?? 'all_ages',
            (int)$id
        ]);
    }

    public function deleteGame($id) {
        return $this->db->execute("DELETE FROM games WHERE id = ?", [(int)$id]);
    }

    public function getScreenshots($gameId) {
        return $this->db->getList(
            "SELECT * FROM game_screenshots WHERE game_id = ? ORDER BY id ASC",
            [(int)$gameId]
        );
    }
}
