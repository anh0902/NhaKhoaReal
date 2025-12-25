<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role_name'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require 'header.php';
?>

<section class="admin-dashboard">
    <div class="dashboard-header">
        <h2>Dashboard Quản Lý</h2>
        <p>Chào mừng bạn quay lại, <?= htmlspecialchars($_SESSION['user']['fullname'] ?? 'Admin') ?></p>
    </div>

    <div class="admin-menu-grid">
        <a href="appointment_list.php" class="admin-card">
            <div class="card-icon">📅</div>
            <h3>Quản Lý Lịch Hẹn</h3>
            <p>Xem, chỉnh sửa và xác nhận các lịch hẹn từ khách hàng</p>
        </a>

        <a href="history_list.php" class="admin-card">
            <div class="card-icon">📋</div>
            <h3>Lịch Sử Khám</h3>
            <p>Xem lịch sử khám bệnh chi tiết của các bệnh nhân</p>
        </a>

        <a href="invoice_list.php" class="admin-card">
            <div class="card-icon">💰</div>
            <h3>Quản Lý Hóa Đơn</h3>
            <p>Quản lý thanh toán và trạng thái hóa đơn</p>
        </a>

        <a href="customer_list.php" class="admin-card">
            <div class="card-icon">👥</div>
            <h3>Quản Lý Khách Hàng</h3>
            <p>Quản lý thông tin khách hàng</p>
        </a>
        <a href="doctor_schedule.php" class="admin-card">
            <div class="card-icon">👥</div>
            <h3>Quản Lý Lịch Làm Việc Bác Sĩ</h3>
            <p>Quản lý lịch làm việc của bác sĩ</p>
        </a>
    </div>
</section>

<?php require 'footer.php'; ?>
