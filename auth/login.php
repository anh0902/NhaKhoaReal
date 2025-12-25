<?php
session_start();
require '../config/db.php';
require 'header.php';

if (isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $sql = "
        SELECT u.*, r.name AS role_name
        FROM USERS u
        JOIN ROLES r ON u.role_id = r.role_id
        WHERE u.email = :email AND u.password = :pass
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':pass'  => $pass
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user'] = $user;

        if ($user['role_name'] === 'admin') {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>

<section class="auth-section">
    <form method="post" class="auth-form">
        <h2>🔐 Đăng Nhập</h2>
        
        <input type="email" name="email" placeholder="Email" required>
        
        <input type="password" name="password" placeholder="Mật khẩu" required>
        
        <?php if (!empty($error)): ?>
            <p style="color: #e74c3c; text-align: center;">⚠️ <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        
        <button type="submit" name="login">Đăng Nhập</button>
        
        <p style="text-align: center; margin-top: 20px; color: #666;">
            Chưa có tài khoản? <a href="register.php" style="color: #667eea; font-weight: bold;">Đăng ký ở đây</a>
        </p>
    </form>
</section>

<?php require './footer.php'; ?>