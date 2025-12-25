<?php
// Admin header template - include after session_start() and auth check
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Phòng Khám Nha Khoa</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        }
        .admin-nav a {
            color: white;
        }
    </style>
</head>
<body>
    <header class="header admin-header">
        <div class="header-container">
            <div class="logo">
                <h1><a href="index.php">🔐 Admin Panel</a></h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="appointment_list.php">Lịch Hẹn</a></li>
                    <li><a href="invoice_list.php">Hóa Đơn</a></li>
                    <li><a href="history_list.php">Lịch Sử</a></li>
                    <li class="user-info">
                        <span>👤 <?= htmlspecialchars($_SESSION['user']['fullname'] ?? 'Admin') ?></span>
                    </li>
                    <li><a href="../index.php" class="btn-secondary">Về Trang Công Khai</a></li>
                    <li><a href="../logout.php" class="btn-logout">Đăng Xuất</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main-content">
