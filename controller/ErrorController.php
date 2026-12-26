<?php
class ErrorController {
    public function notFound() {
        http_response_code(404);
        $errorCode    = 404;
        $errorTitle   = 'Không tìm thấy trang';
        $errorMessage = 'Đường dẫn bạn truy cập không tồn tại hoặc đã bị thay đổi.';
        require_once __DIR__ . '/../view/error/index.php';
    }
}
