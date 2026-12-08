<?php
require_once __DIR__ . '/master.php';

// Bảng rpg_engines
class ModelEngine extends Master
{
    // Danh sách engine + số bản dịch đang hiển thị của mỗi engine
    public function getAllWithCount()
    {
        $sql = "SELECT en.id, en.name, en.slug, COUNT(t.id) AS total
                FROM rpg_engines en
                LEFT JOIN games g        ON g.engine_id = en.id
                LEFT JOIN translations t ON t.game_id = g.id AND t.status = 'active'
                GROUP BY en.id, en.name, en.slug
                ORDER BY en.name";
        return $this->getAll($sql);
    }
}
