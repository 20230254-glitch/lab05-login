<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Kiểm tra đăng nhập bằng session
 */

session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
// Hàm kiểm tra quyền
function require_role($role)
{
    if ($_SESSION['user']['role'] !== $role) {
        die('Bạn không có quyền truy cập trang này');
    }
}