<?php
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelGame.php';
require_once __DIR__ . '/../model/ModelOrder.php';

class TranslationController {
    public function index() {
        $model   = new ModelTranslation();
        $modelG  = new ModelGame();
        $engines = $modelG->getEngines();

        // Nhận filter từ URL
        $filters = [
            'engine_id'  => isset($_GET['engine'])   ? (int)$_GET['engine']   : null,
            'joiplay'    => isset($_GET['joiplay'])   ? $_GET['joiplay']       : null,
            'free'       => isset($_GET['free'])      ? $_GET['free']          : null,
            'age_rating' => isset($_GET['age'])       ? $_GET['age']           : null,
            'keyword'    => isset($_GET['q'])         ? trim($_GET['q'])       : null,
        ];

        $translations = $model->getAllTranslations($filters);
        require_once __DIR__ . '/../view/translation/index.php';
    }

    public function detail() {
        $slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
        if ($slug === '') {
            throw new InvalidArgumentException("Thiếu mã bản dịch cần xem.");
        }

        $model = new ModelTranslation();
        $trans = $model->getTranslationBySlug($slug);

        if (!$trans) {
            throw new RuntimeException("Không tìm thấy bản dịch bạn yêu cầu.", 404);
        }

        $related     = $model->getRelated($trans['game_id'], $trans['id']);
        $reviews     = $model->getReviews($trans['id']);
        $screenshots = (new ModelGame())->getScreenshots($trans['game_id']);
        $hasPurchased = false;
        if (isset($_SESSION['user']['id'])) {
            $hasPurchased = (new ModelOrder())->hasPurchasedTranslation($_SESSION['user']['id'], $trans['id']);
        }

        require_once __DIR__ . '/../view/translation/detail.php';
    }

    /**
     * Xử lý tải bản dịch (miễn phí hoặc trả phí đã thanh toán) & tăng lượt tải
     */
    public function download() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            throw new InvalidArgumentException("ID bản dịch không hợp lệ.");
        }

        $model = new ModelTranslation();
        $trans = $model->getById($id);
        if (!$trans || $trans['status'] !== 'active') {
            throw new RuntimeException("Bản dịch không tồn tại hoặc đã bị ẩn.", 404);
        }
        if ((float)$trans['price'] > 0) {
            if (!isset($_SESSION['user']['id'])) {
                setFlash('warning', 'Vui lòng đăng nhập và mua bản dịch này trước khi tải.');
                redirect('dang-nhap');
            }
            $hasPurchased = (new ModelOrder())->hasPurchasedTranslation($_SESSION['user']['id'], $id);
            if (!$hasPurchased) {
                setFlash('warning', 'Bạn cần hoàn tất thanh toán cho bản dịch này trước khi tải xuống.');
                redirect('gio-hang/add/' . $id);
            }
        }

        $model->incrementDownload($id);

        $fileName = basename($trans['file_download_url'] ?: 'patch_' . $id . '.txt');
        $filePath = __DIR__ . '/../patches/' . $fileName;

        if (file_exists($filePath) && is_file($filePath)) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        }

        // Nếu chưa có file vật lý trên server, tạo file hướng dẫn tải mẫu trả về
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        $content = "=== RPGVIỆT - PATCH VIỆT HÓA ===\r\n"
                 . "Game: " . $trans['game_title'] . "\r\n"
                 . "Bản dịch: " . $trans['title'] . "\r\n"
                 . "Phiên bản: v" . $trans['patch_version'] . "\r\n"
                 . "File: " . $fileName . "\r\n\r\n"
                 . "Hướng dẫn cài đặt:\r\n"
                 . ($trans['installation_guide'] ?? 'Giải nén và chép đè vào thư mục game.');
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . pathinfo($fileName, PATHINFO_FILENAME) . '_huong_dan.txt"');
        echo $content;
        exit;
    }

    /**
     * Gửi đánh giá bản dịch
     */
    public function review() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('ban-dich');
        }
        if (!isset($_SESSION['user'])) {
            setFlash('warning', 'Vui lòng đăng nhập để gửi đánh giá.');
            redirect('dang-nhap');
        }

        $translationId = (int)($_POST['translation_id'] ?? 0);
        $slug          = trim($_POST['slug'] ?? '');
        $rating        = (int)($_POST['rating'] ?? 0);
        $comment       = trim($_POST['comment'] ?? '');

        $model = new ModelTranslation();
        try {
            $model->addReview($_SESSION['user']['id'], $translationId, $rating, $comment);
            setFlash('success', 'Cảm ơn bạn đã gửi đánh giá bản dịch!');
        } catch (InvalidArgumentException $e) {
            setFlash('danger', $e->getMessage());
        }

        redirect('ban-dich/' . $slug);
    }
}
