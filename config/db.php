<?php
$server   = "localhost";   // Thường là localhost nếu dùng XAMPP/WAMP
$dbname   = "QuanLyNhaKhoa"; // Tên database trên phpMyAdmin
$username = "root";        // Mặc định MySQL là root
$password = "";            // Mặc định MySQL root không có password

try {
    $conn = new PDO(
        "mysql:host=$server;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Kết nối MySQL thành công!";
} catch (PDOException $e) {
    die("Lỗi kết nối DB: " . $e->getMessage());
}

