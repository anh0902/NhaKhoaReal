<?php
session_start();
require '../config/db.php';
require 'header.php';

// kiểm tra admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$stmt = $conn->query("
    SELECT
        i.invoice_id,
        i.total_price,
        i.status,
        i.method_payment,
        i.createAt,
        u.fullname
    FROM INVOICE i
    JOIN USERS u ON i.user_id = u.user_id
    ORDER BY i.createAt DESC
");
$invoices = $stmt->fetchAll();
?>

<section class="admin-section">
    <div class="section-header">
        <h2>💰 Quản Lý Hóa Đơn</h2>
        <p>Theo dõi và quản lý tất cả các hóa đơn thanh toán</p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mã Hóa Đơn</th>
                    <th>Khách Hàng</th>
                    <th>Tổng Tiền</th>
                    <th>Hình Thức</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Tạo</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($invoices)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px; color: #999;">
                            Không có hóa đơn nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td><strong>#<?= htmlspecialchars($inv['invoice_id']) ?></strong></td>
                        <td><?= htmlspecialchars($inv['fullname']) ?></td>
                        <td class="price-cell"><?= number_format($inv['total_price']) ?> đ</td>
                        <td><?= htmlspecialchars($inv['method_payment']) ?></td>
                        <td>
                            <span class="status-badge status-<?= htmlspecialchars($inv['status']) ?>">
                                <?= htmlspecialchars($inv['status']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($inv['createAt'])) ?></td>
                        <td class="action-buttons">
                            <?php if ($inv['status'] === 'unpaid'): ?>
                                <a href="invoice_paid.php?id=<?= $inv['invoice_id'] ?>" class="action-link" onclick="return confirm('Xác nhận thanh toán?')" title="Xác nhận thanh toán">✅</a>
                            <?php else: ?>
                                <span style="color: #51cf66; font-weight: bold;">✓ Đã Thanh Toán</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require 'footer.php'; ?>
