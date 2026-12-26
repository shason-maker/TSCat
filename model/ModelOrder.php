<?php
require_once __DIR__ . '/../config/db.php';

class ModelOrder {
    private $db;

    public function __construct() {
        $this->db = connect::getInstanceShared();
    }

    /**
     * Tạo đơn hàng và chi tiết đơn hàng trong Transaction (an toàn ngoại lệ)
     */
    public function createOrder($userId, $customerName, $customerEmail, $note, $paymentMethod, $cartItems) {
        if (empty($cartItems)) {
            throw new InvalidArgumentException("Giỏ hàng đang trống, không thể tạo đơn hàng.");
        }

        $allowedMethods = ['wallet', 'momo', 'vnpay', 'bank_transfer'];
        if (!in_array($paymentMethod, $allowedMethods, true)) {
            throw new InvalidArgumentException("Phương thức thanh toán không hợp lệ.");
        }

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += ((float)$item['price']) * ((int)$item['quantity']);
        }

        try {
            $this->db->beginTransaction();

            // Nếu thanh toán bằng Ví RPGViệt và đã đăng nhập -> kiểm tra & trừ số dư
            $paymentStatus = 'pending';
            if ($paymentMethod === 'wallet') {
                if (!$userId) {
                    throw new InvalidArgumentException("Bạn cần đăng nhập để thanh toán bằng Ví tài khoản.");
                }
                $user = $this->db->getInstance("SELECT balance FROM users WHERE id = ? FOR UPDATE", [(int)$userId]);
                if (!$user) {
                    throw new RuntimeException("Không tìm thấy thông tin tài khoản người dùng.");
                }
                if ((float)$user['balance'] < $totalAmount) {
                    throw new InvalidArgumentException(
                        "Số dư ví không đủ (" . number_format((float)$user['balance'], 0, ',', '.') . "đ). " .
                        "Vui lòng chọn MoMo / VNPay / Chuyển khoản."
                    );
                }
                $this->db->execute(
                    "UPDATE users SET balance = balance - ? WHERE id = ?",
                    [$totalAmount, (int)$userId]
                );
                $paymentStatus = 'completed';
            }

            $orderCode = 'ORD-' . date('YmdHis') . '-' . rand(100, 999);
            $sqlOrder = "INSERT INTO orders (order_code, user_id, customer_name, customer_email, note, total_amount, payment_method, payment_status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $this->db->execute($sqlOrder, [
                $orderCode,
                $userId ? (int)$userId : null,
                trim($customerName),
                trim($customerEmail),
                trim($note) ?: null,
                $totalAmount,
                $paymentMethod,
                $paymentStatus
            ]);

            $orderId = (int)$this->db->lastInsertId();

            $sqlDetail = "INSERT INTO order_details (order_id, translation_id, price, quantity) VALUES (?, ?, ?, ?)";
            foreach ($cartItems as $item) {
                $this->db->execute($sqlDetail, [
                    $orderId,
                    (int)$item['id'],
                    (float)$item['price'],
                    (int)$item['quantity']
                ]);
            }

            $this->db->commit();

            return [
                'id'             => $orderId,
                'order_code'     => $orderCode,
                'total_amount'   => $totalAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getOrdersByUser($userId) {
        $sql = "SELECT o.*,
                       (SELECT COUNT(*) FROM order_details od WHERE od.order_id = o.id) AS item_count
                FROM orders o
                WHERE o.user_id = ?
                ORDER BY o.id DESC";
        return $this->db->getList($sql, [(int)$userId]);
    }

    public function getOrderByCode($orderCode) {
        return $this->db->getInstance("SELECT * FROM orders WHERE order_code = ?", [$orderCode]);
    }

    public function getOrderDetails($orderId) {
        $sql = "SELECT od.*, t.title AS translation_title, t.slug AS translation_slug,
                       t.file_download_url, g.title AS game_title
                FROM order_details od
                JOIN translations t ON od.translation_id = t.id
                JOIN games g ON t.game_id = g.id
                WHERE od.order_id = ?";
        return $this->db->getList($sql, [(int)$orderId]);
    }

    public function getAllOrders() {
        $sql = "SELECT o.*, u.username,
                       (SELECT COUNT(*) FROM order_details od WHERE od.order_id = o.id) AS item_count
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.id DESC";
        return $this->db->getList($sql);
    }

    public function countOrders() {
        $row = $this->db->getInstance("SELECT COUNT(*) AS total FROM orders");
        return (int)($row['total'] ?? 0);
    }

    public function getTotalRevenue() {
        $row = $this->db->getInstance("SELECT COALESCE(SUM(total_amount), 0) AS revenue FROM orders WHERE payment_status = 'completed'");
        return (float)($row['revenue'] ?? 0);
    }

    public function updateStatus($orderId, $status) {
        $allowed = ['pending', 'completed', 'failed'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException("Trạng thái đơn hàng không hợp lệ.");
        }
        return $this->db->execute("UPDATE orders SET payment_status = ? WHERE id = ?", [$status, (int)$orderId]);
    }

    /**
     * Kiểm tra người dùng đã mua và thanh toán thành công bản dịch chưa
     */
    public function hasPurchasedTranslation($userId, $translationId) {
        $sql = "SELECT o.id
                FROM orders o
                JOIN order_details od ON od.order_id = o.id
                WHERE o.user_id = ?
                  AND od.translation_id = ?
                  AND o.payment_status = 'completed'
                LIMIT 1";
        $row = $this->db->getInstance($sql, [(int)$userId, (int)$translationId]);
        return !empty($row);
    }
}
