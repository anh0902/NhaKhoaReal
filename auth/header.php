<?php
// Header template for auth pages - assumes session_start() already called
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng khám Nha Khoa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <h1><a href="../index.php">🦷 Phòng Khám Nha Khoa</a></h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="../index.php">Trang chủ</a></li>
                    <li><a href="login.php" class="btn-primary">Đăng nhập</a></li>
                    <li><a href="register.php" class="btn-secondary">Đăng ký</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main-content">

