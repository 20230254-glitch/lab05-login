<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Trang đăng nhập – nhập email & password
 */

session_start();

// Nếu đã login thì chuyển thẳng dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Lấy lỗi từ query string
$error = isset($_GET['err']);

// Lấy email từ cookie (nâng cao)
$rememberEmail = $_COOKIE['remember_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <h2>ĐĂNG NHẬP</h2>

    <?php if ($error): ?>
        <div class="error">
            Email hoặc mật khẩu không đúng!
        </div>
    <?php endif; ?>

    <form method="POST" action="process_login.php">
        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($rememberEmail) ?>" required>

        <label>Mật khẩu</label>
        <input type="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>

</div>

</body>
</html>
