<?php
require 'config/db.php';

try {
    $result = $conn->query("SELECT 1")->fetch();
    if ($result) {
        echo "✅ Kết nối cơ sở dữ liệu thành công!";
    }
} catch (Exception $e) {
    echo "❌ Lỗi kết nối: " . $e->getMessage();
}
?>
