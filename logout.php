<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Đăng xuất – hủy session
 */
session_start();

// Xóa session
$_SESSION = [];

// Xóa cookie session
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// (Tùy chọn) xóa cookie remember email
// setcookie('remember_email', '', time() - 3600, '/');

session_destroy();

header('Location: login.php');
exit;
