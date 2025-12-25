<?php
session_start();
require '../config/db.php';
require './header.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['user_id'];


// Lấy hóa đơn mới nhất của user
$stmt = $conn->prepare("SELECT * FROM INVOICE WHERE user_id = ? ORDER BY invoice_id DESC LIMIT 1");
$stmt->execute([$user_id]);
$invoice = $stmt->fetch(PDO::FETCH_ASSOC);

// Lấy lịch hẹn mới nhất của user
$stmt = $conn->prepare("SELECT * FROM APPOINTMENT WHERE user_id = ? ORDER BY appointment_id DESC LIMIT 1");
$stmt->execute([$user_id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<section class="appointment-section">
    <div class="auth-form" style="text-align: center;">
        <h2>✅ Đặt Lịch Thành Công!</h2>
        
        <p style="color: #51cf66; font-size: 16px; margin: 20px 0;">
            Cảm ơn bạn đã đặt lịch khám. Chúng tôi sẽ liên hệ với bạn sớm nhất.
        </p>
        
        <?php if ($invoice): ?>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: left;">
                <h3>💳 Thông Tin Hóa Đơn</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <strong>Mã Hóa Đơn:</strong> <?= $invoice['invoice_id'] ?>
                    </div>
                    <div>
                        <strong>Ngày:</strong> <?= date('d/m/Y', strtotime($invoice['createAt'])) ?>
                    </div>
                    <div>
                        <strong>Phương Thức Thanh Toán:</strong> <?= ucfirst($invoice['method_payment']) ?>
                    </div>
                    <div>
                        <strong>Trạng Thái:</strong> 
                        <span class="status-<?= $invoice['status'] ?>">
                            <?= $invoice['status'] === 'paid' ? 'Đã Thanh Toán' : 'Chưa Thanh Toán' ?>
                        </span>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <strong>Tổng Tiền:</strong> <?= number_format($invoice['total_price']) ?>đ
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($appointment): ?>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: left;">
                <h3>📅 Thông Tin Lịch Khám</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div>
                        <strong>Tên Bệnh Nhân:</strong> <?= $appointment['fullname'] ?>
                    </div>
                    <div>
                        <strong>Số Điện Thoại:</strong> <?= $appointment['contact_number'] ?>
                    </div>
                    <div>
                        <strong>Ngày Khám:</strong> <?= date('d/m/Y', strtotime($appointment['date'])) ?>
                    </div>
                    <div>
                        <strong>Giờ Khám:</strong> <?= $appointment['time'] ?>
                    </div>
                    <div>
                        <strong>Trạng Thái:</strong> 
                        <span class="status-<?= $appointment['status'] ?>">
                            <?= ucfirst($appointment['status']) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 30px;">
            <a href="home_customer.php" class="btn-primary" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;">
                🏠 Quay Về Trang Chủ
            </a>
            <a href="appointment.php" class="btn-secondary" style="display: inline-block; padding: 10px 20px; background: #764ba2; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">
                📅 Đặt Lịch Mới
            </a>
        </div>
    </div>
</section>

<?php require './footer.php'; ?>
