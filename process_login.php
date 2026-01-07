<?php
/**
 * Họ tên: Vũ Văn Nam
 * Lớp: DCCNTT14.1
 * Mục tiêu: Xử lý đăng nhập và tạo session (có phân quyền)
 */

session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Lấy dữ liệu từ form
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Kiểm tra rỗng
if ($email === '' || $password === '') {
    header('Location: login.php?err=1');
    exit;
}

// Danh sách tài khoản demo (admin / user)
$accounts = [
    'admin@example.com' => [
        'password' => '123456',
        'role'     => 'admin'
    ],
    'user@example.com' => [
        'password' => '123456',
        'role'     => 'user'
    ]
];

// Kiểm tra đăng nhập
if (isset($accounts[$email]) && $password === $accounts[$email]['password']) {

    $_SESSION['user'] = [
        'email'      => $email,
        'role'       => $accounts[$email]['role'],
        'login_time' => time()
    ];

    // Remember email bằng cookie (7 ngày)
    setcookie('remember_email', $email, time() + 7 * 24 * 60 * 60, '/');

    header('Location: dashboard.php');
    exit;
}

// Sai thông tin đăng nhập
header('Location: login.php?err=1');
exit;
