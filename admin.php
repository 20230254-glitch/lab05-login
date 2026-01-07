<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Trang quản trị - chỉ admin được truy cập
 */

include 'require_login.php';
require_role('admin');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Trang quản trị (Admin)</h2>

    <p class="info">
        Xin chào <?= htmlspecialchars($_SESSION['user']['email']) ?>
    </p>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Đăng xuất</a>
    </div>
</div>

</body>
</html>
