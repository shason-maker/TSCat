<?php
require_once __DIR__ . '/../model/ModelUser.php';

/**
 * Controller quản lý xác thực (login/logout/register),
 * mục 3 (QLKH - role 'member') và mục 5 (QL người dùng - bảng users).
 */
class AuthController {
    private const VALID_ROLES = ['admin', 'translator', 'member'];

    private const SCOPE_CONFIG = [
        'customer' => [
            'listAction' => 'customerList',
            'formView'   => 'customer_form.php',
        ],
        'user' => [
            'listAction' => 'userList',
            'formView'   => 'user_form.php',
        ],
    ];

    private $model;

    public function __construct() {
        $this->model = new ModelUser();
    }

    /** Action mặc định khi truy cập ?controller=auth. */
    public function index() {
        $this->login();
    }

    // ==================== XÁC THỰC (AUTH) ====================

    /** Đăng nhập tài khoản bằng username hoặc email. */
    public function login() {
        if (isset($_SESSION['user'])) {
            $this->redirect('index.php');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rawIdInput = ($_POST['username'] ?? '') !== '' ? $_POST['username'] : ($_POST['email'] ?? '');
            $identifier = trim($rawIdInput);
            $password   = $_POST['password'] ?? '';

            if ($identifier === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ tên đăng nhập/email và mật khẩu.';
            } else {
                $user = $this->model->findByUsernameOrEmail($identifier);
                if ($user && password_verify($password, $user['password'])) {
                    unset($user['password']);
                    if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                        session_regenerate_id(true);
                    }
                    $_SESSION['user'] = $user;
                    $this->redirect('index.php');
                }
                $error = 'Sai tên đăng nhập/email hoặc mật khẩu.';
            }
        }

        require_once __DIR__ . '/../view/auth/login.php';
    }

    /** Đăng xuất tài khoản hiện tại. */
    public function logout() {
        unset($_SESSION['user']);
        if (function_exists('setFlash')) {
            setFlash('info', 'Bạn đã đăng xuất khỏi hệ thống.');
        }
        $this->redirect('trang-chu');
    }

    /** Đăng ký tài khoản thành viên mới (role mặc định: member). */
    public function register() {
        if (isset($_SESSION['user'])) {
            $this->redirect('index.php');
        }

        $error    = '';
        $formData = [
            'username'  => '',
            'email'     => '',
            'full_name' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username  = trim($_POST['username'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $fullName  = trim($_POST['full_name'] ?? '');
            $password  = $_POST['password'] ?? '';
            $hasConfirm = isset($_POST['confirm_password']);
            $confirm   = $_POST['confirm_password'] ?? '';

            $formData = [
                'username'  => $username,
                'email'     => $email,
                'full_name' => $fullName,
            ];

            if ($username === '' || $email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ username, email và mật khẩu.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Định dạng email không hợp lệ.';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
            } elseif ($hasConfirm && $password !== $confirm) {
                $error = 'Mật khẩu xác nhận không khớp.';
            } elseif ($this->model->existsByUsernameOrEmail($username, $email)) {
                $error = 'Username hoặc email đã tồn tại.';
            } else {
                $this->model->createUser([
                    'username'  => $username,
                    'email'     => $email,
                    'password'  => password_hash($password, PASSWORD_DEFAULT),
                    'full_name' => $fullName !== '' ? $fullName : null,
                    'role'      => 'member',
                    'balance'   => 0.00,
                ]);
                $this->redirect('?controller=auth&action=login');
            }
        }

        require_once __DIR__ . '/../view/auth/register.php';
    }

    // ==================== 3: QLKH (ROLE = 'member') ====================

    /** Danh sách khách hàng & tìm kiếm theo mã KH (id). */
    public function customerList() {
        $this->requireAdmin();

        $rawCustomerId = ($_GET['id'] ?? '') !== '' ? $_GET['id'] : ($_GET['customer_id'] ?? 0);
        $customerId    = (int)$rawCustomerId;
        if ($customerId > 0) {
            $found     = $this->model->findCustomerById($customerId);
            $customers = $found ? [$found] : [];
        } else {
            $customers = $this->model->getAllCustomers();
        }

        require_once __DIR__ . '/../view/auth/customer_list.php';
    }

    /** Thêm khách hàng mới (role cố định: member). */
    public function customerAdd() {
        $this->handleSave('customer');
    }

    /** Cập nhật thông tin khách hàng theo mã KH (id). */
    public function customerEdit() {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $this->handleSave('customer', $id);
    }

    /** Xóa khách hàng theo mã KH (id). */
    public function customerDelete() {
        $this->handleDelete('customer');
    }

    // ==================== 5: QL NGƯỜI DÙNG (BẢNG users) ====================

    /** Danh sách người dùng & tìm kiếm theo username, email, họ tên hoặc id. */
    public function userList() {
        $this->requireAdmin();

        $keyword = trim($_GET['q'] ?? '');
        if ($keyword !== '') {
            $users = $this->model->searchUsers($keyword);
        } else {
            $users = $this->model->getAllUsers();
        }

        require_once __DIR__ . '/../view/auth/user_list.php';
    }

    /** Thêm người dùng mới. */
    public function userAdd() {
        $this->handleSave('user');
    }

    /** Cập nhật thông tin người dùng theo id. */
    public function userEdit() {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $this->handleSave('user', $id);
    }

    /** Xóa người dùng theo id. */
    public function userDelete() {
        $this->handleDelete('user');
    }

    // ==================== HELPERS DÙNG CHUNG ====================

    /** Chặn truy cập nếu chưa đăng nhập hoặc không phải admin. */
    private function requireAdmin() {
        if (!isset($_SESSION['user'])) {
            $this->redirect('?controller=auth&action=login');
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            $this->redirect('index.php');
        }
    }

    /** Điều hướng an toàn kể cả khi layout.php đã in HTML trước route.php. */
    private function redirect($url) {
        if (defined('BASE_URL') && strpos($url, 'http') !== 0 && strpos($url, '/') !== 0) {
            $url = BASE_URL . ltrim($url, '/');
        }
        if (!headers_sent()) {
            header("Location: $url");
        } else {
            echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
        }
        exit;
    }

    /** Xử lý chung form Thêm / Cập nhật cho cả QLKH ('customer') và QL người dùng ('user'). */
    private function handleSave($scope, $id = null) {
        $this->requireAdmin();
        $cfg    = self::SCOPE_CONFIG[$scope];
        $isEdit = ($id !== null);

        $record = null;
        if ($isEdit) {
            if ($id <= 0) {
                $this->redirect('?controller=auth&action=' . $cfg['listAction']);
            }
            $record = ($scope === 'customer')
                ? $this->model->findCustomerById($id)
                : $this->model->findUserById($id);

            if (!$record) {
                $this->redirect('?controller=auth&action=' . $cfg['listAction']);
            }
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$payload, $error] = $this->buildUserPayload($scope, $isEdit, $id);
            if ($error === '') {
                if ($isEdit) {
                    $this->model->updateUser($id, $payload);
                } else {
                    $this->model->createUser($payload);
                }
                $this->redirect('?controller=auth&action=' . $cfg['listAction']);
            }
            $record = array_merge($record ?? [], $payload);
        }

        $customer = $record;
        $user     = $record;
        $roles    = self::VALID_ROLES;
        require_once __DIR__ . '/../view/auth/' . $cfg['formView'];
    }

    /** Xử lý chung thao tác Xóa cho cả QLKH và QL người dùng. */
    private function handleDelete($scope) {
        $this->requireAdmin();
        $cfg = self::SCOPE_CONFIG[$scope];
        $id  = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

        // Không cho phép tự xóa tài khoản admin đang đăng nhập
        $currentUserId = (int)($_SESSION['user']['id'] ?? 0);
        if ($id > 0 && $id !== $currentUserId) {
            if ($scope === 'customer') {
                $this->model->deleteCustomer($id);
            } else {
                $this->model->deleteUser($id);
            }
        }

        $this->redirect('?controller=auth&action=' . $cfg['listAction']);
    }

    /** Đọc và kiểm tra hợp lệ dữ liệu POST khi thêm/cập nhật bản ghi bảng users. */
    private function buildUserPayload($scope, $isEdit, $excludeId = null) {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $balance  = $_POST['balance'] ?? '0';
        $role     = ($scope === 'customer')
            ? 'member'
            : trim($_POST['role'] ?? 'member');

        $payload = [
            'username'  => $username,
            'email'     => $email,
            'full_name' => $fullName !== '' ? $fullName : null,
            'role'      => $role,
            'balance'   => is_numeric($balance) ? (float)$balance : 0.00,
        ];

        if ($username === '' || $email === '') {
            return [$payload, 'Username và email không được để trống.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [$payload, 'Định dạng email không hợp lệ.'];
        }
        if (!in_array($role, self::VALID_ROLES, true)) {
            return [$payload, 'Vai trò (role) không hợp lệ.'];
        }
        if (!is_numeric($balance) || (float)$balance < 0) {
            return [$payload, 'Số dư (balance) phải là số không âm.'];
        }
        if (!$isEdit && strlen($password) < 6) {
            return [$payload, 'Mật khẩu khi tạo mới phải có ít nhất 6 ký tự.'];
        }
        if ($isEdit && $password !== '' && strlen($password) < 6) {
            return [$payload, 'Mật khẩu mới phải có ít nhất 6 ký tự.'];
        }
        if ($this->model->existsByUsernameOrEmail($username, $email, $excludeId)) {
            return [$payload, 'Username hoặc email đã tồn tại.'];
        }

        if ($password !== '') {
            $payload['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        return [$payload, ''];
    }
}
