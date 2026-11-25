<?php
require_once __DIR__ . '/../config/db.php';

class ModelGame {
    private $db;

    public function __construct() {
        $conn = new connect();
        $this->db = $conn;
    }

    // Lấy danh sách tất cả game (có phân trang)
    public function getAllGames($offset = 0, $limit = 12) {
        $sql = "SELECT g.*, e.name AS engine_name 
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
        return $row['total'];
    }

    // Danh sách engine
    public function getEngines() {
        return $this->db->getList("SELECT * FROM rpg_engines ORDER BY name");
    }

    // Lọc game theo engine
    public function getGamesByEngine($engine_id) {
        $sql = "SELECT g.*, e.name AS engine_name 
                FROM games g 
                JOIN rpg_engines e ON g.engine_id = e.id 
                WHERE g.engine_id = ? 
                ORDER BY g.id DESC";
        return $this->db->getList($sql, [$engine_id]);
    }

    // Tìm kiếm game
    public function searchGames($keyword) {
        $kw  = "%$keyword%";
        $sql = "SELECT g.*, e.name AS engine_name 
                FROM games g 
                JOIN rpg_engines e ON g.engine_id = e.id 
                WHERE g.title LIKE ? OR g.vietnamese_title LIKE ? OR g.circle_author LIKE ?
                ORDER BY g.id DESC";
        return $this->db->getList($sql, [$kw, $kw, $kw]);
    }
}
