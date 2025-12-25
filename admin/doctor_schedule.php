<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit("Không có quyền");
}

/* =========================
   LẤY DỮ LIỆU
========================= */

// danh sách bác sĩ
$doctors = $conn->query("
    SELECT user_id, fullname 
    FROM USERS 
    WHERE role_id = 3
")->fetchAll(PDO::FETCH_ASSOC);

// khung giờ
$scheduleTimes = $conn->query("
    SELECT schedule_time_id, start_time, end_time 
    FROM SCHEDULE_TIME
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   HÀM LẤY NGÀY THEO THỨ
========================= */
function getDatesByWeekday($weekday, $weeks = 4) {
    $dates = [];
    $today = new DateTime();

    for ($i = 0; $i < $weeks * 7; $i++) {
        $d = (clone $today)->modify("+$i day");
        if ((int)$d->format('N') === (int)$weekday) {
            $dates[] = $d->format('Y-m-d');
        }
    }
    return $dates;
}

/* =========================
   THÊM LỊCH
========================= */
if (isset($_POST['add'])) {
    $doctor_id = $_POST['doctor_id'];
    $weekday   = $_POST['weekday'];
    $time_ids  = $_POST['time_ids'] ?? [];
    $weeks     = $_POST['weeks'];

    $dates = getDatesByWeekday($weekday, $weeks);

    foreach ($dates as $date) {
        foreach ($time_ids as $time_id) {

            $check = $conn->prepare("
                SELECT COUNT(*) FROM SCHEDULE
                WHERE user_id = ? 
                  AND schedule_time_id = ?
                  AND date = ?
            ");
            $check->execute([$doctor_id, $time_id, $date]);

            if ($check->fetchColumn() == 0) {
                $stmt = $conn->prepare("
                    INSERT INTO SCHEDULE (user_id, schedule_time_id, date, status)
                    VALUES (?, ?, ?, 'available')
                ");
                $stmt->execute([$doctor_id, $time_id, $date]);
            }
        }
    }

    header("Location: doctor_schedule.php");
    exit;
}

/* =========================
   DANH SÁCH LỊCH
========================= */
$list = $conn->query("
    SELECT 
        s.schedule_id,
        u.fullname,
        s.date,
        st.start_time,
        st.end_time,
        s.status
    FROM SCHEDULE s
    JOIN USERS u ON s.user_id = u.user_id
    JOIN SCHEDULE_TIME st ON s.schedule_time_id = st.schedule_time_id
    ORDER BY s.date DESC, st.start_time
")->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<section class="admin-section main-content">

    <div class="section-header" style="margin-bottom:18px">
        <h2>👨‍⚕️ Quản Lý Lịch Làm Việc Bác Sĩ</h2>
        <p>Chia ca làm việc theo thứ – không cần thay đổi database</p>
    </div>

    <div style="display:grid;grid-template-columns:420px 1fr;gap:24px;align-items:start">

        <!-- LEFT: FORM THÊM LỊCH -->
        <form method="post" class="" style="padding:20px;background:white;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <h3 style="margin-bottom:12px">➕ Thêm lịch làm việc</h3>

            <label>Bác sĩ</label>
            <select name="doctor_id" required>
                <?php foreach ($doctors as $d): ?>
                    <option value="<?= $d['user_id'] ?>"><?= htmlspecialchars($d['fullname']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Thứ</label>
            <select name="weekday">
                <option value="1">Thứ 2</option>
                <option value="2">Thứ 3</option>
                <option value="3">Thứ 4</option>
                <option value="4">Thứ 5</option>
                <option value="5">Thứ 6</option>
                <option value="6">Thứ 7</option>
                <option value="7">Chủ nhật</option>
            </select>

            <label>Khung giờ</label>
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-bottom:12px">
                <?php foreach ($scheduleTimes as $t): ?>
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500">
                        <input type="checkbox" name="time_ids[]" value="<?= $t['schedule_time_id'] ?>">
                        <span style="font-weight:400;color:#444"><?= $t['start_time'] ?> - <?= $t['end_time'] ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <label>Áp dụng cho (tuần)</label>
            <input type="number" name="weeks" value="4" min="1" max="12">

            <div style="display:flex;gap:10px;margin-top:10px">
                <button type="submit" name="add" class="btn btn-primary">💾 Lưu lịch</button>
                <a href="doctor_schedule.php" class="btn btn-outline" style="align-self:center">Hủy</a>
            </div>
        </form>

        <!-- RIGHT: DANH SÁCH LỊCH -->
        <div style="background:transparent">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                <h3 style="margin:0">Lịch đã tạo</h3>
                <div style="display:flex;gap:8px;align-items:center">
                    <input type="search" placeholder="Tìm theo bác sĩ hoặc ngày" id="schedule-search" style="padding:8px;border:1px solid #ddd;border-radius:6px">
                </div>
            </div>

            <div class="table-wrapper">
                <table id="schedule-table">
                    <thead>
                        <tr>
                            <th style="width:70px">ID</th>
                            <th>Bác sĩ</th>
                            <th style="width:120px">Ngày</th>
                            <th style="width:140px">Giờ</th>
                            <th style="width:110px">Trạng thái</th>
                            <th style="width:80px">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($list)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#999">Chưa có lịch làm việc</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($list as $row): ?>
                        <tr>
                            <td>#<?= $row['schedule_id'] ?></td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= $row['date'] ?></td>
                            <td><?= $row['start_time'] ?> - <?= $row['end_time'] ?></td>
                            <td>
                                <?php if ($row['status'] === 'available'): ?>
                                    <span style="display:inline-block;padding:6px 8px;border-radius:6px;background:#e6f9ef;color:#2f8f4a;font-weight:600">Có lịch</span>
                                <?php else: ?>
                                    <span style="display:inline-block;padding:6px 8px;border-radius:6px;background:#f0f0f0;color:#666;font-weight:600"><?= htmlspecialchars($row['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="schedule_delete.php?id=<?= $row['schedule_id'] ?>" onclick="return confirm('Xóa lịch này?')" style="color:#ff5252">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</section>

<?php require 'footer.php'; ?>
