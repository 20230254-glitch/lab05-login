<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Trang dashboard – hiển thị thông tin session & phân quyền
 */

include 'require_login.php';

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <h2>Xin chào <?= htmlspecialchars($user['email']) ?></h2>

    <p class="info">
        Quyền truy cập: <b><?= htmlspecialchars($user['role']) ?></b><br>
        Thời điểm đăng nhập:<br>
        <?= date('d/m/Y H:i:s', $user['login_time']) ?>
    </p>

    <div class="menu">
        <a href="#">Home</a>
        <a href="#">Profile</a>

        <?php if ($user['role'] === 'admin'): ?>
            <a href="admin.php">Admin</a>
        <?php endif; ?>

        <a href="logout.php">Đăng xuất</a>
    </div>

</div>

</body>
</html>
