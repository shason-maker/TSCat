<?php
require_once __DIR__ . '/../model/ModelGame.php';
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelOrder.php';
require_once __DIR__ . '/../model/ModelUser.php';

class AdminController {
    private function requireAdmin() {
        if (!isset($_SESSION['user'])) {
            setFlash('warning', 'Vui lòng đăng nhập tài khoản Admin để truy cập trang quản trị.');
            redirect('dang-nhap');
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            setFlash('danger', 'Bạn không có quyền truy cập trang Quản trị!');
            redirect('trang-chu');
        }
    }

    /**
     * Upload ảnh bìa game vào public/images/covers/
     */
    private function handleCoverUpload($fileInputName, $slugHint = 'cover') {
        if (empty($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[$fileInputName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException("Lỗi tải lên ảnh bìa (mã lỗi: " . (int)$file['error'] . ").");
        }
        $maxBytes = 2 * 1024 * 1024; // 2 MB
        if ($file['size'] > $maxBytes) {
            throw new InvalidArgumentException("Ảnh bìa vượt quá dung lượng tối đa 2 MB.");
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new InvalidArgumentException("Định dạng ảnh không hợp lệ. Chỉ chấp nhận: jpg, jpeg, png, webp, gif, svg.");
        }

        $uploadDir = __DIR__ . '/../public/images/covers/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $safeBase = createSlug($slugHint ?: pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'cover';
        $newName  = $safeBase . '-' . time() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
            throw new RuntimeException("Không thể lưu file ảnh bìa lên máy chủ.");
        }
        return $newName;
    }

    /**
     * Upload file patch Việt hóa vào patches/
     */
    private function handlePatchUpload($fileInputName, $slugHint = 'patch') {
        if (empty($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[$fileInputName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException("Lỗi tải lên file patch (mã lỗi: " . (int)$file['error'] . ").");
        }
        $maxBytes = 50 * 1024 * 1024; // 50 MB
        if ($file['size'] > $maxBytes) {
            throw new InvalidArgumentException("File patch vượt quá dung lượng tối đa 50 MB.");
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['zip', 'rar', '7z', 'txt', 'apk'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new InvalidArgumentException("Định dạng file patch không hợp lệ. Chỉ chấp nhận: zip, rar, 7z, txt, apk.");
        }

        $uploadDir = __DIR__ . '/../patches/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $safeBase = createSlug($slugHint ?: pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'patch';
        $newName  = $safeBase . '-' . time() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
            throw new RuntimeException("Không thể lưu file patch lên máy chủ.");
        }

        $bytes = (int)$file['size'];
        $sizeLabel = $bytes >= 1048576
            ? round($bytes / 1048576, 2) . ' MB'
            : max(1, round($bytes / 1024)) . ' KB';

        return [
            'filename' => $newName,
            'size'     => $sizeLabel,
        ];
    }

    public function index() {
        $this->requireAdmin();
        $modelG = new ModelGame();
        $modelT = new ModelTranslation();
        $modelO = new ModelOrder();
        $modelU = new ModelUser();

        $stats = [
            'games'        => $modelG->countGames(),
            'translations' => $modelT->countTranslations(),
            'orders'       => $modelO->countOrders(),
            'users'        => $modelU->countUsers(),
            'revenue'      => $modelO->getTotalRevenue(),
        ];
        $recentOrders = array_slice($modelO->getAllOrders(), 0, 5);
        require_once __DIR__ . '/../view/admin/index.php';
    }

    // ==================== QUẢN LÝ GAME ====================
    public function games() {
        $this->requireAdmin();
        $modelG = new ModelGame();
        $games  = $modelG->getAllGames(0, 100);
        require_once __DIR__ . '/../view/admin/games.php';
    }

    public function gameForm() {
        $this->requireAdmin();
        $modelG  = new ModelGame();
        $engines = $modelG->getEngines();
        $id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $game    = $id > 0 ? $modelG->getGameById($id) : null;
        $error   = '';

        if ($id > 0 && !$game) {
            throw new RuntimeException("Không tìm thấy Game cần chỉnh sửa.", 404);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $title           = trim($_POST['title'] ?? '');
                $engineId        = (int)($_POST['engine_id'] ?? 0);
                $vietnameseTitle = trim($_POST['vietnamese_title'] ?? '');
                $slug            = trim($_POST['slug'] ?? '');
                $circleAuthor    = trim($_POST['circle_author'] ?? '');
                $productCode     = trim($_POST['product_code'] ?? '');
                $coverImage      = trim($_POST['cover_image'] ?? '');
                $description     = trim($_POST['description'] ?? '');
                $ageRating       = $_POST['age_rating'] ?? 'all_ages';

                if (mb_strlen($title, 'UTF-8') < 2) {
                    throw new InvalidArgumentException("Tên game gốc phải có ít nhất 2 ký tự.");
                }
                if ($engineId <= 0) {
                    throw new InvalidArgumentException("Vui lòng chọn Engine cho game.");
                }
                if (!in_array($ageRating, ['all_ages', '16+', '18+'], true)) {
                    throw new InvalidArgumentException("Độ tuổi giới hạn không hợp lệ.");
                }

                // Nếu admin chọn upload ảnh mới -> ưu tiên lấy file vừa upload
                $uploadedCover = $this->handleCoverUpload('cover_file', $slug ?: $title);
                if ($uploadedCover !== null) {
                    $coverImage = $uploadedCover;
                } elseif ($coverImage === '' && $id > 0 && !empty($game['cover_image'])) {
                    $coverImage = $game['cover_image'];
                }

                $payload = [
                    'engine_id'        => $engineId,
                    'title'            => $title,
                    'vietnamese_title' => $vietnameseTitle,
                    'slug'             => $slug,
                    'circle_author'    => $circleAuthor,
                    'product_code'     => $productCode,
                    'cover_image'      => $coverImage,
                    'description'      => $description,
                    'age_rating'       => $ageRating,
                ];

                if ($id > 0) {
                    $modelG->updateGame($id, $payload);
                    setFlash('success', 'Cập nhật thông tin game thành công!');
                } else {
                    $modelG->createGame($payload);
                    setFlash('success', 'Thêm game mới thành công!');
                }
                redirect('admin/games');
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
                $game  = array_merge($game ?? [], $_POST);
            }
        }

        require_once __DIR__ . '/../view/admin/game_form.php';
    }

    public function gameDelete() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            throw new InvalidArgumentException("ID game cần xóa không hợp lệ.");
        }
        $modelG = new ModelGame();
        $modelG->deleteGame($id);
        setFlash('success', 'Đã xóa game và các bản dịch liên quan.');
        redirect('admin/games');
    }

    // ==================== QUẢN LÝ BẢN DỊCH ====================
    public function translations() {
        $this->requireAdmin();
        $modelT       = new ModelTranslation();
        $translations = $modelT->getAllTranslations([], true);
        require_once __DIR__ . '/../view/admin/translations.php';
    }

    public function translationForm() {
        $this->requireAdmin();
        $modelT = new ModelTranslation();
        $modelG = new ModelGame();
        $games  = $modelG->getAllGames(0, 200);
        $id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $trans  = $id > 0 ? $modelT->getById($id) : null;
        $error  = '';

        if ($id > 0 && !$trans) {
            throw new RuntimeException("Không tìm thấy bản dịch cần chỉnh sửa.", 404);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $title             = trim($_POST['title'] ?? '');
                $gameId            = (int)($_POST['game_id'] ?? 0);
                $slug              = trim($_POST['slug'] ?? '');
                $price             = (float)($_POST['price'] ?? 0);
                $completionPercent = (int)($_POST['completion_percent'] ?? 100);
                $patchType         = $_POST['patch_type'] ?? 'patch_only';
                $status            = $_POST['status'] ?? 'active';
                $fileDownloadUrl   = trim($_POST['file_download_url'] ?? '');
                $fileSize          = trim($_POST['file_size'] ?? '');

                if (mb_strlen($title, 'UTF-8') < 5) {
                    throw new InvalidArgumentException("Tiêu đề bản dịch phải có ít nhất 5 ký tự.");
                }
                if ($gameId <= 0) {
                    throw new InvalidArgumentException("Vui lòng chọn tựa game cho bản dịch.");
                }
                if ($price < 0) {
                    throw new InvalidArgumentException("Giá bán không được là số âm.");
                }
                if ($completionPercent < 0 || $completionPercent > 100) {
                    throw new InvalidArgumentException("Tiến độ dịch phải nằm trong khoảng 0 - 100%.");
                }
                if (!in_array($patchType, ['patch_only', 'full_game', 'apk_joiplay'], true)) {
                    throw new InvalidArgumentException("Loại patch không hợp lệ.");
                }
                if (!in_array($status, ['active', 'pending', 'hidden'], true)) {
                    throw new InvalidArgumentException("Trạng thái bản dịch không hợp lệ.");
                }

                // Nếu admin upload file patch mới -> tự điền tên file và dung lượng
                $uploadedPatch = $this->handlePatchUpload('patch_file', $slug ?: $title);
                if ($uploadedPatch !== null) {
                    $fileDownloadUrl = $uploadedPatch['filename'];
                    $fileSize        = $uploadedPatch['size'];
                } elseif ($fileDownloadUrl === '' && $id > 0 && !empty($trans['file_download_url'])) {
                    $fileDownloadUrl = $trans['file_download_url'];
                }

                $payload = [
                    'game_id'              => $gameId,
                    'translator_id'        => $_SESSION['user']['id'],
                    'title'                => $title,
                    'slug'                 => $slug,
                    'patch_version'        => trim($_POST['patch_version'] ?? '1.0'),
                    'game_version_compat'  => trim($_POST['game_version_compat'] ?? ''),
                    'patch_type'           => $patchType,
                    'completion_percent'   => $completionPercent,
                    'is_joiplay_supported' => isset($_POST['is_joiplay_supported']) ? 1 : 0,
                    'has_font_fix'         => isset($_POST['has_font_fix']) ? 1 : 0,
                    'has_image_translated' => isset($_POST['has_image_translated']) ? 1 : 0,
                    'price'                => $price,
                    'demo_link'            => trim($_POST['demo_link'] ?? ''),
                    'file_download_url'    => $fileDownloadUrl,
                    'file_size'            => $fileSize,
                    'installation_guide'   => trim($_POST['installation_guide'] ?? ''),
                    'status'               => $status,
                ];

                if ($id > 0) {
                    $modelT->updateTranslation($id, $payload);
                    setFlash('success', 'Cập nhật bản dịch thành công!');
                } else {
                    $modelT->createTranslation($payload);
                    setFlash('success', 'Thêm bản dịch mới thành công!');
                }
                redirect('admin/translations');
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
                $trans = array_merge($trans ?? [], $_POST);
            }
        }

        require_once __DIR__ . '/../view/admin/translation_form.php';
    }

    public function translationDelete() {
        $this->requireAdmin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            throw new InvalidArgumentException("ID bản dịch cần xóa không hợp lệ.");
        }
        $modelT = new ModelTranslation();
        $modelT->deleteTranslation($id);
        setFlash('success', 'Đã xóa bản dịch thành công.');
        redirect('admin/translations');
    }

    // ==================== QUẢN LÝ ĐƠN HÀNG ====================
    public function orders() {
        $this->requireAdmin();
        $modelO = new ModelOrder();
        $orders = $modelO->getAllOrders();
        require_once __DIR__ . '/../view/admin/orders.php';
    }

    public function orderStatus() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/orders');
        }
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status  = trim($_POST['payment_status'] ?? '');
        $modelO  = new ModelOrder();
        $modelO->updateStatus($orderId, $status);
        setFlash('success', 'Đã cập nhật trạng thái đơn hàng #' . $orderId);
        redirect('admin/orders');
    }
}
