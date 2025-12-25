<?php
session_start();
require '../config/db.php';
require 'header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit("Không có quyền");
}

$sql = "
    SELECT 
        h.history_id,
        h.date,
        h.time,
        c.fullname AS customer_name,
        c.contact_number,
        u.fullname AS admin_name
    FROM HISTORY h
    JOIN CUSTOMER c ON h.customer_id = c.customer_id
    LEFT JOIN USERS u ON h.user_id = u.user_id
    ORDER BY h.date DESC
";

$stmt = $conn->query($sql);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="admin-section">
    <div class="section-header">
        <h2>📋 Lịch Sử Khám</h2>
        <p>Xem toàn bộ lịch sử khám bệnh của các bệnh nhân</p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách Hàng</th>
                    <th>Điện Thoại</th>
                    <th>Ngày Khám</th>
                    <th>Giờ</th>
                    <th>Người Xác Nhận</th>
                    <th>Chi Tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px; color: #999;">
                            Không có lịch sử khám nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($list as $row): ?>
                    <tr>
                        <td><strong>#<?= htmlspecialchars($row['history_id']) ?></strong></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['contact_number']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['time']) ?></td>
                        <td><?= htmlspecialchars($row['admin_name'] ?? 'N/A') ?></td>
                        <td>
                            <a href="history_detail.php?id=<?= $row['history_id'] ?>" class="action-link">👁️ Xem</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require 'footer.php'; ?>
