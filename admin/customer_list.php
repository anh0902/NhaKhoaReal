<?php
session_start();
require '../config/db.php';

/* chỉ admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit('Không có quyền truy cập');
}

$keyword = $_GET['keyword'] ?? '';

$sql = "
    SELECT 
        c.customer_id,
        c.fullname,
        c.contact_number,
        c.address,
        c.createdAt,
        u.email,
        u.password
    FROM CUSTOMER c
    LEFT JOIN USERS u ON c.customer_id = u.customer_id
    WHERE c.is_active = 1
      AND c.fullname LIKE ?
    ORDER BY c.customer_id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute(['%' . $keyword . '%']);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<section class="admin-section">

    <div class="section-header">
        <h2>👤 Quản Lý Khách Hàng</h2>
        <p>Danh sách khách hàng đã đăng ký đặt lịch nha khoa</p>
    </div>

    <!-- SEARCH -->
    <div class="search-bar">
    <form class="search-form" method="get">
        <input type="text"
               name="keyword"
               placeholder="Tìm theo tên khách hàng..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">🔍 Tìm kiếm</button>

        <!-- NÚT THÊM KHÁCH HÀNG -->
        <a href="customer_add.php" class="btn btn-primary">
            ➕ Thêm khách hàng
        </a>
    </form>
    </div>


    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Email</th>
                    <th>Mật khẩu</th>
                    <th>Địa chỉ</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($list)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;color:#999;padding:20px">
                        Không có khách hàng
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($list as $row): ?>
                <tr>
                    <td><strong>#<?= $row['customer_id'] ?></strong></td>

                    <td><?= htmlspecialchars($row['fullname']) ?></td>

                    <td><?= htmlspecialchars($row['contact_number']) ?></td>

                    <td><?= htmlspecialchars($row['email'] ?? 'N/A') ?></td>

                    <!-- PASSWORD -->
                    <td>
                        <?php if (!empty($row['password'])): ?>
                            <input type="password"
                                   class="pwd"
                                   value="<?= htmlspecialchars($row['password']) ?>"
                                   readonly>
                            <button type="button"
                                    class="btn-eye"
                                    onclick="togglePwd(this)">👁</button>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row['address'] ?? '') ?></td>

                    <td><?= date('d/m/Y', strtotime($row['createdAt'])) ?></td>

                    <td class="action-buttons">
                        <a href="customer_edit.php?id=<?= $row['customer_id'] ?>"
                           title="Chỉnh sửa">✏️</a>

                        <a href="customer_delete.php?id=<?= $row['customer_id'] ?>"
                           title="Xóa"
                           onclick="return confirm('Bạn chắc chắn muốn xóa khách hàng này?')">
                           🗑️
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- JS -->
<script>
function togglePwd(btn) {
    const input = btn.previousElementSibling;
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php require 'footer.php'; ?>
