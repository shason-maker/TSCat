<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Lớp cha dùng chung cho Model (kế thừa từ nhánh Danh-muc-san-pham)
 * Sử dụng kết nối PDO dùng chung từ config/db.php
 */
class Master {
    protected static $conn = null;

    public function __construct() {
        if (self::$conn === null) {
            self::$conn = connect::getInstanceShared()->db;
        }
    }

    // Lấy nhiều dòng
    protected function getAll($sql, $params = []) {
        try {
            $stmt = self::$conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new RuntimeException("Lỗi truy vấn danh sách dữ liệu.", 500, $e);
        }
    }

    // Lấy 1 dòng
    protected function getOne($sql, $params = []) {
        try {
            $stmt = self::$conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new RuntimeException("Lỗi truy vấn bản ghi dữ liệu.", 500, $e);
        }
    }

    // Tạo chuỗi ?,?,? cho mệnh đề IN (...)
    protected function placeholders(array $values) {
        return implode(',', array_fill(0, count($values), '?'));
    }
}
