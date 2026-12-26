<?php
// Tên web & URL gốc (tự nhận diện host và thư mục để dễ chia sẻ cho nhóm)
define('SITE_NAME', 'RPGViệt - Kho Dịch Game RPG Maker (Copy)');
if (!empty($_SERVER['HTTP_HOST'])) {
    $scheme    = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    define('BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . ($scriptDir !== '' ? $scriptDir . '/' : '/'));
} else {
    define('BASE_URL', 'http://localhost/RPGTranslation_Copy/');
}

// Phân trang
define('PER_PAGE', 12);

/**
 * Điều hướng tới URL (hỗ trợ clean URL hoặc query URL)
 */
function redirect($path = '') {
    $url = (strpos($path, 'http') === 0) ? $path : BASE_URL . ltrim($path, '/');
    header("Location: " . $url);
    exit;
}

/**
 * Lưu thông báo tạm thời vào Session
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Lấy và xóa thông báo tạm thời từ Session
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Định dạng tiền tệ VNĐ
 */
function formatVnd($amount) {
    if ((float)$amount <= 0) {
        return 'Miễn phí';
    }
    return number_format((float)$amount, 0, ',', '.') . 'đ';
}

/**
 * Tạo slug thân thiện URL từ chuỗi tiếng Việt
 */
function createSlug($str) {
    $str = mb_strtolower(trim($str), 'UTF-8');
    $unicode = [
        'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
        'd' => 'đ',
        'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
        'i' => 'í|ì|ỉ|ĩ|ị',
        'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
        'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
        'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
    ];
    foreach ($unicode as $ascii => $pattern) {
        $str = preg_replace("/($pattern)/u", $ascii, $str);
    }
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}
