<?php
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelEngine.php';
require_once __DIR__ . '/../view/Client/helpers.php';

// Controller trang danh mục (từ nhánh Danh-muc-san-pham): nhận GET -> gọi Model -> đổ ra View
class Catalog {
    // Nhãn hiển thị cho các nhóm lọc (value trong DB => chữ tiếng Việt)
    public static $typeLabel    = ['patch_only' => 'Patch', 'full_game' => 'Full game', 'apk_joiplay' => 'APK JoiPlay'];
    public static $ageLabel     = ['all_ages' => 'Mọi lứa tuổi', '16+' => '16+', '18+' => '18+'];
    public static $priceLabel   = ['free' => 'Miễn phí', 'paid' => 'Trả phí'];
    public static $featureLabel = [
        'joiplay'  => 'Chơi được trên JoiPlay',
        'image'    => 'Đã dịch hình ảnh',
        'font'     => 'Đã sửa font',
        'complete' => 'Hoàn thành 100%',
    ];

    public function index() {
        if (!defined('PAGE_TITLE')) {
            define('PAGE_TITLE', 'Danh mục Việt hóa');
        }

        // 1. Đọc & làm sạch tham số lọc
        $filters = [
            'q'        => trim($_GET['q'] ?? ''),
            'author'   => trim($_GET['author'] ?? ''),
            'engines'  => array_values(array_filter(array_map('intval', (array)($_GET['engine'] ?? [])))),
            'types'    => $this->allowed($_GET['type']    ?? [], self::$typeLabel),
            'ages'     => $this->allowed($_GET['age']     ?? [], self::$ageLabel),
            'prices'   => $this->allowed($_GET['price']   ?? [], self::$priceLabel),
            'features' => $this->allowed($_GET['feature'] ?? [], self::$featureLabel),
            'sort'     => isset(ModelTranslation::$sorts[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'newest',
        ];

        // 2. Lấy dữ liệu từ Model
        $items      = (new ModelTranslation())->getCatalog($filters);
        $engineList = (new ModelEngine())->getAllWithCount();
        $sorts      = ModelTranslation::$sorts;

        $activeCount = count($filters['engines']) + count($filters['types']) + count($filters['ages'])
                     + count($filters['prices']) + count($filters['features']);

        // 3. Hiển thị View tích hợp trong layout chung
        require_once __DIR__ . '/../view/Client/catalog/index.php';
    }

    public function detail() {
        $slug = trim($_GET['slug'] ?? '');
        if ($slug !== '') {
            redirect('ban-dich/' . urlencode($slug));
        }
        redirect('danh-muc');
    }

    // Chỉ giữ các giá trị có trong danh sách cho phép
    private function allowed($input, array $labels) {
        return array_values(array_intersect((array)$input, array_keys($labels)));
    }
}
