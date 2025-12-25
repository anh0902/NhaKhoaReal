<?php
// Header template - assumes session_start() already called
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng khám Nha Khoa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <h1><a href="index.php">🦷 Phòng Khám Nha Khoa</a></h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="../index.php">Trang chủ</a></li>
                    <?php if (!empty($_SESSION['user'])): ?>
                        <li class="user-info">
                            <span>👤 <?= htmlspecialchars($_SESSION['user']['fullname'] ?? '') ?></span>
                        </li>
                        <?php if ($_SESSION['user']['role_name'] === 'admin'): ?>
                            <li><a href="admin/index.php" class="btn-admin">Admin Panel</a></li>
                        <?php else: ?>
                            <li><a href="customer/appointment.php">Đặt lịch khám</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php" class="btn-logout">Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a href="auth/login.php" class="btn-primary">Đăng nhập</a></li>
                        <li><a href="auth/register.php" class="btn-secondary">Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main-content">
