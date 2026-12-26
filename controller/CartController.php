<?php
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelOrder.php';
require_once __DIR__ . '/../model/ModelUser.php';

class CartController {
    private function initCart() {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index() {
        $this->initCart();
        $cart = $_SESSION['cart'];
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += ((float)$item['price']) * ((int)$item['quantity']);
        }
        require_once __DIR__ . '/../view/cart/index.php';
    }

    public function add() {
        $this->initCart();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            throw new InvalidArgumentException("ID bản dịch cần thêm vào giỏ không hợp lệ.");
        }

        $model = new ModelTranslation();
        $trans = $model->getById($id);
        if (!$trans || $trans['status'] !== 'active') {
            throw new RuntimeException("Bản dịch không tồn tại hoặc đã ngừng phát hành.", 404);
        }

        $qty = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'          => (int)$trans['id'],
                'title'       => $trans['title'],
                'slug'        => $trans['slug'],
                'game_title'  => $trans['game_title'],
                'cover_image' => $trans['cover_image'],
                'price'       => (float)$trans['price'],
                'quantity'    => $qty,
            ];
        }

        setFlash('success', 'Đã thêm "' . $trans['title'] . '" vào giỏ hàng.');
        redirect('gio-hang');
    }

    public function update() {
        $this->initCart();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('gio-hang');
        }

        $quantities = $_POST['qty'] ?? [];
        if (!is_array($quantities)) {
            throw new InvalidArgumentException("Dữ liệu số lượng cập nhật không hợp lệ.");
        }

        foreach ($quantities as $id => $qty) {
            $id  = (int)$id;
            $qty = (int)$qty;
            if (!isset($_SESSION['cart'][$id])) {
                continue;
            }
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['quantity'] = min(99, $qty);
            }
        }

        setFlash('success', 'Đã cập nhật số lượng giỏ hàng.');
        redirect('gio-hang');
    }

    public function remove() {
        $this->initCart();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            setFlash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        redirect('gio-hang');
    }

    public function clear() {
        $_SESSION['cart'] = [];
        setFlash('info', 'Đã làm trống giỏ hàng.');
        redirect('gio-hang');
    }

    public function checkout() {
        $this->initCart();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('gio-hang');
        }
        if (empty($_SESSION['cart'])) {
            setFlash('warning', 'Giỏ hàng đang trống.');
            redirect('gio-hang');
        }

        $customerName  = trim($_POST['customer_name'] ?? '');
        $customerEmail = trim($_POST['customer_email'] ?? '');
        $note          = trim($_POST['note'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'momo');

        try {
            if (mb_strlen($customerName, 'UTF-8') < 2) {
                throw new InvalidArgumentException("Vui lòng nhập họ tên người nhận hợp lệ (tối thiểu 2 ký tự).");
            }
            if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException("Địa chỉ email nhận link tải không hợp lệ.");
            }

            $userId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
            $modelOrder = new ModelOrder();
            $order = $modelOrder->createOrder(
                $userId,
                $customerName,
                $customerEmail,
                $note,
                $paymentMethod,
                $_SESSION['cart']
            );

            // Cập nhật lại số dư ví trong session nếu thanh toán bằng ví
            if ($userId && $paymentMethod === 'wallet') {
                $userModel = new ModelUser();
                $freshUser = $userModel->findById($userId);
                if ($freshUser) {
                    unset($freshUser['password']);
                    $_SESSION['user'] = $freshUser;
                }
            }

            $_SESSION['cart'] = [];
            $_SESSION['last_order_code'] = $order['order_code'];
            setFlash('success', 'Đặt hàng thành công! Mã đơn hàng: ' . $order['order_code']);
            redirect('gio-hang/success');
        } catch (InvalidArgumentException $e) {
            setFlash('danger', $e->getMessage());
            redirect('gio-hang');
        }
    }

    public function success() {
        $code = trim($_GET['code'] ?? ($_SESSION['last_order_code'] ?? ''));
        if ($code === '') {
            redirect('gio-hang');
        }

        $modelOrder = new ModelOrder();
        $order = $modelOrder->getOrderByCode($code);
        if (!$order) {
            throw new RuntimeException("Không tìm thấy đơn hàng {$code}.", 404);
        }
        $details = $modelOrder->getOrderDetails($order['id']);
        require_once __DIR__ . '/../view/cart/success.php';
    }

    public function history() {
        if (!isset($_SESSION['user'])) {
            setFlash('warning', 'Vui lòng đăng nhập để xem lịch sử đơn hàng.');
            redirect('dang-nhap');
        }
        $modelOrder = new ModelOrder();
        $orders = $modelOrder->getOrdersByUser($_SESSION['user']['id']);
        require_once __DIR__ . '/../view/cart/history.php';
    }
}
