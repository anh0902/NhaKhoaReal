<?php
// Customer dashboard after login
$fullname = htmlspecialchars($_SESSION['user']['fullname'] ?? 'Khách hàng');
?>
<section class="dashboard">
    <div class="welcome-section">
        <h2>Xin chào, <?= $fullname ?>! 👋</h2>
        <p>Bạn có thể quản lý các lịch hẹn và hóa đơn của mình từ đây.</p>
    </div>

    <div class="quick-actions">
        <div class="action-card">
            <h3>📅 Đặt Lịch Khám Mới</h3>
            <p>Đặt một lịch hẹn khám với bác sĩ chuyên khoa</p>
            <a href="customer/appointment.php" class="btn btn-primary">Đặt Lịch</a>
        </div>
        <div class="action-card">
            <h3>💰 Xem Hóa Đơn</h3>
            <p>Kiểm tra các hóa đơn và tình trạng thanh toán</p>
            <a href="customer/invoice_success.php" class="btn btn-secondary">Xem Hóa Đơn</a>
        </div>
        <div class="action-card">
            <h3>👤 Hồ Sơ Cá Nhân</h3>
            <p>Cập nhật thông tin liên lạc và hồ sơ y tế</p>
            <a href="#" class="btn btn-outline">Chỉnh Sửa Hồ Sơ</a>
        </div>
    </div>
</section>
