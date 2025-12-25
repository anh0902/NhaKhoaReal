<?php
session_start();
require '../config/db.php';

if ($_SESSION['user']['role_id'] != 1) exit("Không có quyền");

$keyword = $_GET['keyword'] ?? '';

$sql = "
    SELECT a.*, s.name AS service_name
    FROM APPOINTMENT a
    LEFT JOIN APPOINTMENT_DETAIL ad ON a.appointment_id = ad.appointment_id
    LEFT JOIN SERVICE s ON ad.service_id = s.service_id
    WHERE a.fullname LIKE ?
    ORDER BY a.date DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute(['%' . $keyword . '%']);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<section class="admin-section">
    <div class="section-header">
        <h2>📅 Quản Lý Lịch Hẹn</h2>
        <p>Xem và quản lý tất cả các lịch hẹn khám của khách hàng</p>
    </div>

    <div class="search-bar">
        <form class="search-form">
            <input type="text" name="keyword" placeholder="Tìm theo tên khách hàng..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit">🔍 Tìm Kiếm</button>
            <a href="appointment_add.php" class="btn btn-primary">➕ Tạo Lịch Mới</a>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ Tên</th>
                    <th>Điện Thoại</th>
                    <th>Ngày</th>
                    <th>Giờ</th>
                    <th>Dịch Vụ</th>
                    <th>Trạng Thái</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 20px; color: #999;">
                            Không tìm thấy lịch hẹn nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($list as $row): ?>
                    <tr>
                        <td><strong>#<?= htmlspecialchars($row['appointment_id']) ?></strong></td>
                        <td><?= htmlspecialchars($row['fullname']) ?></td>
                        <td><?= htmlspecialchars($row['contact_number']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['time']) ?></td>
                        <td><?= htmlspecialchars($row['service_name'] ?? 'N/A') ?></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                        <td class="action-buttons">
                            <a href="appointment_edit.php?id=<?= $row['appointment_id'] ?>" class="action-link" title="Chỉnh sửa">✏️</a>
                            <a href="appointment_delete.php?id=<?= $row['appointment_id'] ?>" class="action-link" onclick="return confirm('Bạn chắc chứ?')" title="Xóa">🗑️</a>
                            <a href="appointment_confirm.php?id=<?= $row['appointment_id'] ?>" class="action-link" onclick="return confirm('Xác nhận lịch này?')" title="Xác nhận">✅</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require 'footer.php'; ?>
