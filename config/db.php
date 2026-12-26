<?php
class connect {
    private $host     = "localhost";
    private $dbname   = "rpgmaker_translation_db";
    private $username = "root";
    private $password = "";

    public $db = null;

    public function __construct() {
        try {
            $options = [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            $this->db = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                $options
            );
        } catch (PDOException $e) {
            throw new RuntimeException(
                "Không thể kết nối cơ sở dữ liệu ({$this->dbname}). Vui lòng kiểm tra dịch vụ MySQL trong XAMPP.",
                500,
                $e
            );
        }
    }

    /**
     * Trả về kết nối dùng chung nhằm tránh tạo nhiều kết nối dư thừa
     */
    public static function getInstanceShared() {
        if (isset($GLOBALS['connect']) && $GLOBALS['connect'] instanceof self) {
            return $GLOBALS['connect'];
        }
        $GLOBALS['connect'] = new self();
        return $GLOBALS['connect'];
    }

    // Lấy nhiều bản ghi
    public function getList($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new RuntimeException("Lỗi truy vấn danh sách dữ liệu.", 500, $e);
        }
    }

    // Lấy 1 bản ghi
    public function getInstance($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new RuntimeException("Lỗi truy vấn bản ghi dữ liệu.", 500, $e);
        }
    }

    // Thực thi INSERT/UPDATE/DELETE
    public function execute($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            throw new RuntimeException("Lỗi cập nhật dữ liệu: " . $e->getMessage(), 500, $e);
        }
    }

    public function lastInsertId() {
        return $this->db->lastInsertId();
    }

    public function beginTransaction() {
        return $this->db->beginTransaction();
    }

    public function commit() {
        return $this->db->commit();
    }

    public function rollBack() {
        if ($this->db && $this->db->inTransaction()) {
            return $this->db->rollBack();
        }
        return false;
    }
}
