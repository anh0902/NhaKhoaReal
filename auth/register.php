<?php
session_start();
require '../config/db.php';
require 'header.php';

$success_message = '';
$error_message = '';

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $phone    = $_POST['contact_number'] ?? '';

    if (empty($fullname) || empty($email) || empty($password)) {
        $error_message = "Vui lòng điền đầy đủ thông tin!";
    } else {
        try {
            // mã hóa mật khẩu (BẮT BUỘC)
            // $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // bắt đầu transaction
            $conn->beginTransaction();

            // 1️⃣ Insert USERS
            $sqlUser = "
                INSERT INTO users (fullname, email, password, role_id, contact_number)
                VALUES (:fullname, :email, :password, 2, :phone)
            ";
            $stmt = $conn->prepare($sqlUser);
            $stmt->execute([
                ':fullname' => $fullname,
                ':email'    => $email,
                ':password' => $password,
                ':phone'    => $phone
            ]);

            // lấy user_id vừa insert
            $user_id = $conn->lastInsertId();

            // 2️⃣ Insert CUSTOMERS
            $sqlCustomer = "
                INSERT INTO customer (fullname, contact_number, is_active, createdAt)
                VALUES (:fullname, :phone, 1, NOW())
            ";

            $stmt = $conn->prepare($sqlCustomer);
            $stmt->execute([
                ':fullname' => $fullname,
                ':phone'    => $phone
            ]);


            // commit nếu mọi thứ OK
            $conn->commit();

            $success_message = "✅ Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
        } catch (PDOException $e) {
            // có lỗi → rollback
            $conn->rollBack();

            if ($e->getCode() == 23000) {
                $error_message = "⚠️ Email đã tồn tại!";
            } else {
                $error_message = "❌ Lỗi hệ thống: " . $e->getMessage();
            }
        }
    }
}

?>

<section class="auth-section">
    <form method="post" class="auth-form">
        <h2>✍️ Đăng Ký Tài Khoản</h2>

        <?php if ($success_message): ?>
            <p style="color: #51cf66; text-align: center;"><?= $success_message ?></p>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <p style="color: #e74c3c; text-align: center;"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <input type="text" name="fullname" placeholder="Họ tên" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Mật khẩu" required>

        <input type="tel" name="contact_number" placeholder="Số điện thoại">

        <button type="submit" name="register">Đăng Ký</button>

        <p style="text-align: center; margin-top: 20px; color: #666;">
            Đã có tài khoản? <a href="login.php" style="color: #667eea; font-weight: bold;">Đăng nhập ở đây</a>
        </p>
    </form>
</section>

<?php require './footer.php'; ?>