<?php
session_start();
require '../config/db.php';

if ($_SESSION['user']['role_id'] != 1) exit('Không có quyền');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $phone    = $_POST['contact_number'] ?? '';
    $gender   = $_POST['gender'] ?? '';
    $address  = $_POST['address'] ?? '';

    if ($fullname == '') {
        $error = 'Vui lòng nhập họ tên';
    } else {
        $sql = "
            INSERT INTO CUSTOMER (fullname, contact_number, gender, address, createdAt)
            VALUES (?, ?, ?, ?, GETDATE())
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$fullname, $phone, $gender, $address]);

        header('Location: customer_list.php');
        exit;
    }
}

require 'header.php';
?>

<section class="admin-section">
    <div class="section-header">
        <h2>➕ Thêm Khách Hàng</h2>
    </div>

    <form method="post" class="form-box">
        <?php if ($error): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif ?>

        <label>Họ tên</label>
        <input type="text" name="fullname" required>

        <label>Số điện thoại</label>
        <input type="text" name="contact_number">

        <label>Giới tính</label>
        <select name="gender">
            <option value="">-- Chọn --</option>
            <option value="Nam">Nam</option>
            <option value="Nữ">Nữ</option>
        </select>

        <label>Địa chỉ</label>
        <input type="text" name="address">

        <button type="submit" class="btn btn-primary">💾 Lưu</button>
        <a href="customer_list.php" class="btn">⬅ Quay lại</a>
    </form>
</section>

<?php require 'footer.php'; ?>
