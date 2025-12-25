<?php
session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['save'])) {
    $stmt = $conn->prepare(
        "INSERT INTO CUSTOMER (fullname, contact_number, gender, address) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['fullname'],
        $_POST['contact_number'],
        $_POST['gender'],
        $_POST['address']
    ]);

    header("Location: customer_list.php");
    exit;
}

require __DIR__ . '/header.php';
?>

<section class="admin-section">
    <h2>Thêm khách hàng</h2>

    <form class="form-grid" method="post">
        <label>Họ tên <input name="fullname" placeholder="Họ tên" required></label>
        <label>Điện thoại <input name="contact_number" placeholder="Điện thoại"></label>
        <label>Giới tính
            <select name="gender">
                <option value="">-- Chọn --</option>
                <option>Nam</option>
                <option>Nữ</option>
            </select>
        </label>
        <label>Địa chỉ <input name="address" placeholder="Địa chỉ"></label>

        <div class="form-actions">
            <button class="btn-primary" name="save" type="submit">Lưu</button>
            <a class="btn" href="customer_list.php">Hủy</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/footer.php';
