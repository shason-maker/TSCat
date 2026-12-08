<?php
// Hàm tiện ích dùng chung cho các view phía người dùng

if (!function_exists('e')) {
    function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('money')) {
    function money($n) { return $n > 0 ? number_format($n, 0, ',', '.') . 'đ' : 'Miễn phí'; }
}
if (!function_exists('checked')) {
    function checked(array $arr, $value) { return in_array($value, $arr) ? 'checked' : ''; }
}
