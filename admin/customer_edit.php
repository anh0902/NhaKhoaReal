<?php
session_start();
require '../config/db.php';

if ($_SESSION['user']['role_id'] != 1) exit('Không có quyền');

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM CUSTOMER WHERE customer_id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) exit('Không tìm thấy khách hàng');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $phone    = $_POST['contact_number'];
    $gender   = $_POST['gender'];
    $address  = $_POST['address'];

    $sql = "
        UPDATE CUSTOMER
        SET fullname = ?, contact_number = ?, gender = ?, address = ?
        WHERE customer_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$fullname, $phone, $gender, $address, $id]);

    header('Location: customer_list.php');
    exit;
}

require 'header.php';
?>

<section class="admin-section">
    <div class="section-header">
        <h2>✏️ Sửa Khách Hàng</h2>
    </div>

    <form method="post" class="form-box">
        <label>Họ tên</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($customer['fullname']) ?>" required>

        <label>Số điện thoại</label>
        <input type="text" name="contact_number" value="<?= htmlspecialchars($customer['contact_number']) ?>">

        <label>Giới tính</label>
        <select name="gender">
            <option value="">-- Chọn --</option>
            <option value="Nam" <?= $customer['gender']=='Nam'?'selected':'' ?>>Nam</option>
            <option value="Nữ" <?= $customer['gender']=='Nữ'?'selected':'' ?>>Nữ</option>
        </select>

        <label>Địa chỉ</label>
        <input type="text" name="address" value="<?= htmlspecialchars($customer['address']??'') ?>">

        <button type="submit" class="btn btn-primary">💾 Cập nhật</button>
        <a href="customer_list.php" class="btn">⬅ Quay lại</a>
    </form>
</section>

<?php require 'footer.php'; ?>
