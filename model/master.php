<?php
// Lớp cha cho mọi Model: giữ 1 kết nối PDO dùng chung
class Master
{
    protected static $conn = null;

    public function __construct()
    {
        if (self::$conn === null) {
            $cfg = require __DIR__ . '/../config/database.php';
            try {
                self::$conn = new PDO(
                    "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset={$cfg['charset']}",
                    $cfg['user'],
                    $cfg['pass'],
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $ex) {
                die('Lỗi kết nối CSDL: ' . htmlspecialchars($ex->getMessage()));
            }
        }
    }

    // Lấy nhiều dòng
    protected function getAll($sql, $params = [])
    {
        $stmt = self::$conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Lấy 1 dòng
    protected function getOne($sql, $params = [])
    {
        $stmt = self::$conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    // Tạo chuỗi ?,?,? cho mệnh đề IN (...)
    protected function placeholders(array $values)
    {
        return implode(',', array_fill(0, count($values), '?'));
    }
}
