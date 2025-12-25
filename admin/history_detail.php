<?php
session_start();
require '../config/db.php';

/* chỉ admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit('Không có quyền truy cập');
}

/* kiểm tra id */
$history_id = $_GET['id'] ?? 0;
if (!$history_id) {
    exit('Thiếu history_id');
}

/* LẤY THÔNG TIN HISTORY + CUSTOMER + USER */
$sqlHistory = "
    SELECT 
        h.history_id,
        h.date,
        h.time,
        h.noted,
        h.createdAt,
        c.fullname AS customer_name,
        c.contact_number,
        u.fullname AS staff_name
    FROM HISTORY h
    JOIN CUSTOMER c ON h.customer_id = c.customer_id
    LEFT JOIN USERS u ON h.user_id = u.user_id
    WHERE h.history_id = ?
";

$stmt = $conn->prepare($sqlHistory);
$stmt->execute([$history_id]);
$history = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$history) {
    exit('Không tìm thấy lịch sử khám');
}

/* LẤY CHI TIẾT DỊCH VỤ */
$sqlDetail = "
    SELECT 
        s.name AS service_name,
        hd.price,
        hd.quantity,
        (hd.price * hd.quantity) AS total
    FROM HISTORY_DETAIL hd
    JOIN SERVICE s ON hd.service_id = s.service_id
    WHERE hd.history_id = ?
";

$stmt = $conn->prepare($sqlDetail);
$stmt->execute([$history_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* TÍNH TỔNG TIỀN */
$grandTotal = 0;
foreach ($details as $d) {
    $grandTotal += (float)$d['total'];
}

require 'header.php';
?>

<section class="admin-section">

    <div class="section-header">
        <h2>🦷 Chi Tiết Lịch Sử Khám</h2>
        <p>Thông tin chi tiết lần khám của khách hàng</p>
    </div>

    <!-- THÔNG TIN CHUNG -->
    <div class="info-box">
        <p><strong>Mã lịch sử:</strong> #<?= $history['history_id'] ?></p>
        <p><strong>Khách hàng:</strong> <?= htmlspecialchars($history['customer_name']) ?></p>
        <p><strong>SĐT:</strong> <?= htmlspecialchars($history['contact_number']) ?></p>
        <p><strong>Ngày khám:</strong> <?= date('d/m/Y', strtotime($history['date'])) ?></p>
        <p><strong>Giờ khám:</strong> <?= substr($history['time'], 0, 5) ?></p>
        <p><strong>Nhân viên xác nhận:</strong> <?= htmlspecialchars($history['staff_name'] ?? 'Admin') ?></p>
        <?php if (!empty($history['noted'])): ?>
            <p><strong>Ghi chú:</strong> <?= htmlspecialchars($history['noted']) ?></p>
        <?php endif; ?>
        <p><strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($history['createdAt'])) ?></p>
    </div>

    <!-- DANH SÁCH DỊCH VỤ -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Dịch vụ</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($details)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;color:#999">
                        Không có dịch vụ
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($details as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td><?= number_format((float)$row['price'], 0, ',', '.') ?> đ</td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= number_format((float)$row['total'], 0, ',', '.') ?> đ</td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- TỔNG TIỀN -->
    <div class="total-box">
        <h3>Tổng cộng:
            <span style="color:#e53935">
                <?= number_format($grandTotal, 0, ',', '.') ?> đ
            </span>
        </h3>
    </div>

    <a href="history_list.php" class="btn-back">⬅ Quay lại danh sách</a>

</section>

<?php require 'footer.php'; ?>
