<?php
require_once __DIR__ . '/../config/db.php';

class ModelUser {
    private $db;

    public function __construct() {
        $this->db = connect::getInstanceShared();
    }

    // ==================== AUTH & TÌM KIẾM ====================

    public function findByUsernameOrEmail($identifier) {
        $sql = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
        return $this->db->getInstance($sql, [$identifier, $identifier]);
    }

    public function findById($id) {
        return $this->findUserById($id);
    }

    public function existsByUsernameOrEmail($username, $email, $excludeId = null) {
        if ($excludeId !== null) {
            $sql = "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ? LIMIT 1";
            $row = $this->db->getInstance($sql, [$username, $email, (int)$excludeId]);
        } else {
            $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
            $row = $this->db->getInstance($sql, [$username, $email]);
        }
        return !empty($row);
    }

    public function createUser($data) {
        $sql = "INSERT INTO users (username, email, password, full_name, role, balance)
                VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->execute($sql, [
            $data['username'],
            $data['email'],
            $data['password'],
            $data['full_name'] ?? null,
            $data['role'] ?? 'member',
            isset($data['balance']) ? (float)$data['balance'] : 0.00,
        ]);
        return $this->findUserById($this->db->lastInsertId());
    }

    public function updateUser($id, $data) {
        if (!empty($data['password'])) {
            $sql = "UPDATE users
                    SET username = ?, email = ?, full_name = ?, role = ?, balance = ?, password = ?
                    WHERE id = ?";
            return $this->db->execute($sql, [
                $data['username'],
                $data['email'],
                $data['full_name'] ?? null,
                $data['role'] ?? 'member',
                isset($data['balance']) ? (float)$data['balance'] : 0.00,
                $data['password'],
                (int)$id
            ]);
        }

        $sql = "UPDATE users
                SET username = ?, email = ?, full_name = ?, role = ?, balance = ?
                WHERE id = ?";
        return $this->db->execute($sql, [
            $data['username'],
            $data['email'],
            $data['full_name'] ?? null,
            $data['role'] ?? 'member',
            isset($data['balance']) ? (float)$data['balance'] : 0.00,
            (int)$id
        ]);
    }

    // ==================== QLKH (ROLE = 'member') ====================

    public function getAllCustomers() {
        return $this->db->getList(
            "SELECT id, username, email, full_name, balance, role, created_at
             FROM users WHERE role = 'member' ORDER BY id DESC"
        );
    }

    public function findCustomerById($id) {
        return $this->db->getInstance(
            "SELECT id, username, email, full_name, balance, role, created_at
             FROM users WHERE id = ? AND role = 'member' LIMIT 1",
            [(int)$id]
        );
    }

    public function deleteCustomer($id) {
        return $this->db->execute("DELETE FROM users WHERE id = ? AND role = 'member'", [(int)$id]);
    }

    // ==================== QL NGƯỜI DÙNG (BẢNG users) ====================

    public function getAllUsers() {
        return $this->db->getList(
            "SELECT id, username, email, full_name, balance, role, created_at
             FROM users ORDER BY id DESC"
        );
    }

    public function searchUsers($keyword) {
        $kw = '%' . trim($keyword) . '%';
        if (ctype_digit(trim($keyword))) {
            return $this->db->getList(
                "SELECT id, username, email, full_name, balance, role, created_at
                 FROM users
                 WHERE id = ? OR username LIKE ? OR email LIKE ? OR full_name LIKE ?
                 ORDER BY id DESC",
                [(int)$keyword, $kw, $kw, $kw]
            );
        }
        return $this->db->getList(
            "SELECT id, username, email, full_name, balance, role, created_at
             FROM users
             WHERE username LIKE ? OR email LIKE ? OR full_name LIKE ?
             ORDER BY id DESC",
            [$kw, $kw, $kw]
        );
    }

    public function findUserById($id) {
        return $this->db->getInstance(
            "SELECT id, username, email, full_name, avatar, balance, role, created_at
             FROM users WHERE id = ? LIMIT 1",
            [(int)$id]
        );
    }

    public function deleteUser($id) {
        return $this->db->execute("DELETE FROM users WHERE id = ?", [(int)$id]);
    }

    public function countUsers() {
        $row = $this->db->getInstance("SELECT COUNT(*) AS total FROM users");
        return (int)($row['total'] ?? 0);
    }

    public function updateRole($id, $role) {
        $allowed = ['admin', 'translator', 'member'];
        if (!in_array($role, $allowed, true)) {
            throw new InvalidArgumentException("Vai trò người dùng không hợp lệ.");
        }
        return $this->db->execute("UPDATE users SET role = ? WHERE id = ?", [$role, (int)$id]);
    }
}
