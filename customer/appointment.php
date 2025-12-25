<?php
session_start();
require '../config/db.php';

/* =========================
   AJAX: LẤY GIỜ KHÁM THEO NGÀY (phải kiểm tra trước require header)
   Trả về các khung giờ có trong bảng SCHEDULE cho ngày được chọn
   cùng trạng thái schedule và số lượng đã đặt (booked)
========================= */
if (isset($_GET['get_times'])) {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $date = $_GET['date'];

    $stmt = $conn->prepare("
        SELECT 
            st.schedule_time_id,
            st.start_time,
            st.end_time,
            s.status AS schedule_status,
            (
                SELECT COUNT(*)
                FROM APPOINTMENT a
                WHERE a.date = ?
                  AND a.time = st.start_time
            ) AS booked
        FROM SCHEDULE_TIME st
        JOIN SCHEDULE s ON s.schedule_time_id = st.schedule_time_id AND s.date = ?
        GROUP BY st.schedule_time_id, st.start_time, st.end_time, s.status
        ORDER BY st.start_time
    ");

    // execute with date twice (for subquery and join)
    $stmt->execute([$date, $date]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

require './header.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$error_message = '';
$schedule_times_id = $conn->query("
    SELECT schedule_time_id, start_time, end_time 
    FROM SCHEDULE_TIME
    ORDER BY start_time
")->fetchAll(PDO::FETCH_ASSOC);

$services = $conn->query("
    SELECT service_id, name, min_price 
    FROM SERVICE 
    WHERE status = 1
")->fetchAll(PDO::FETCH_ASSOC);



/* =========================
   ĐẶT LỊCH
========================= */
if (isset($_POST['save'])) {
    try {
        // Validate input
        $fullname = trim($_POST['fullname'] ?? '');
        $contact = trim($_POST['contact_number'] ?? '');
        $date = $_POST['date'] ?? '';
        $schedule_time_id = intval($_POST['schedule_time_id'] ?? 0);
        $service_id = intval($_POST['service_id'] ?? 0);

        $time_schedule = $conn->prepare("SELECT start_time FROM SCHEDULE_TIME WHERE schedule_time_id = ?");
        $time_schedule->execute([$schedule_time_id]);
        $time = $time_schedule->fetchColumn();

        if (!$fullname || !$contact || !$date || !$schedule_time_id || !$service_id) {
            throw new Exception("Vui lòng điền đầy đủ thông tin");
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new Exception("Ngày không hợp lệ");
        }

        if (strtotime($date) < strtotime('today')) {
            throw new Exception("Ngày khám phải trong tương lai");
        }

        if (!preg_match('/^\d{10,11}$/', $contact)) {
            throw new Exception("Số điện thoại không hợp lệ");
        }

        $conn->beginTransaction();

        // 1. Kiểm tra khung giờ còn trống
        $stmt = $conn->prepare("
            SELECT COUNT(*) FROM SCHEDULE
            WHERE date = ? 
              AND schedule_time_id = ?
              AND status = 'booked'
        ");
        $stmt->execute([$date, $schedule_time_id]);
        $booked_count = $stmt->fetchColumn();

        if ($booked_count >= 5) {
            throw new Exception("Khung giờ đã đầy, vui lòng chọn giờ khác");
        }

        // 2. Tạo appointment
        $stmt = $conn->prepare("
            INSERT INTO APPOINTMENT 
            (user_id, fullname, contact_number, date, time, status)
            VALUES (?, ?, ?, ?, ?, 'scheduled')
        ");
        $stmt->execute([$user_id, $fullname, $contact, $date, $time]);
        $appointment_id = $conn->lastInsertId();

        // 3. Cập nhật schedule thành booked
        $conn->prepare("
            UPDATE SCHEDULE 
            SET status = 'booked' 
            WHERE date = ? 
              AND schedule_time_id = ?
              AND status = 'available'
            LIMIT 1
        ")->execute([$date, $schedule_time_id]);

        // 4. Chi tiết appointment
        $conn->prepare("
            INSERT INTO APPOINTMENT_DETAIL 
            (appointment_id, service_id)
            VALUES (?, ?)
        ")->execute([$appointment_id, $service_id]);

        // 5. Lấy giá dịch vụ
        $stmt = $conn->prepare("SELECT min_price FROM SERVICE WHERE service_id = ?");
        $stmt->execute([$service_id]);
        $price = $stmt->fetchColumn();

        if (!$price) {
            throw new Exception("Dịch vụ không tồn tại");
        }

        // 6. Tạo invoice
            $stmt = $conn->prepare(
                "INSERT INTO INVOICE (user_id, total_price, method_payment, status) VALUES (?, ?, 'cash', 'unpaid')"
            );
            $stmt->execute([$user_id, $price]);

        $conn->commit();
        header("Location: invoice_success.php");
        exit;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $error_message = $e->getMessage();
    }
}
?>

<section class="appointment-section">
    <form method="post" class="auth-form">

        <h2>📅 Đặt Lịch Khám</h2>

        <?php if ($error_message): ?>
            <p style="color:red"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <label>Họ tên</label>
        <input name="fullname" required>

        <label>Số điện thoại</label>
        <input name="contact_number" required>

        <label>Ngày khám</label>
        <input type="date" name="date" id="date" required>

        <label>Giờ khám</label>
        <select name="schedule_time_id" id="time" required>
            <?php foreach ($schedule_times_id as $s): ?>
                <option value="<?= $s['schedule_time_id'] ?>">
                    <?= $s['start_time'] ?> - <?= $s['end_time'] ?> 
                </option>
            <?php endforeach; ?>
        </select>

        <label>Dịch vụ</label>
        <select name="service_id" required>
            <?php foreach ($services as $s): ?>
                <option value="<?= $s['service_id'] ?>">
                    <?= $s['name'] ?> (<?= number_format($s['min_price']) ?>đ)
                </option>
            <?php endforeach; ?>
        </select>
        <button name="save">✅ Xác nhận</button>
    </form>
</section>



<?php require './footer.php'; ?>

<script>
// Fetch available times for selected date and populate the select
(function(){
    const dateInput = document.getElementById('date');
    const timeSelect = document.getElementById('time');

    async function loadTimesFor(date) {
        if (!date) return;
        timeSelect.innerHTML = '';

        try {
            const resp = await fetch('?get_times=1&date=' + encodeURIComponent(date));
            if (!resp.ok) throw new Error('Network error');
            const data = await resp.json();

            if (!Array.isArray(data) || data.length === 0) {
                const opt = document.createElement('option');
                opt.textContent = 'Không có lịch trong ngày này';
                opt.disabled = true;
                opt.selected = true;
                timeSelect.appendChild(opt);
                return;
            }

            data.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.schedule_time_id; // matches SCHEDULE_TIME.schedule_time_id
                const booked = parseInt(item.booked || 0, 10);
                const label = item.start_time + ' - ' + item.end_time + ' (' + booked + '/5)';
                opt.textContent = label;

                // disable if schedule not available or fully booked
                if (item.schedule_status !== 'available' || booked >= 5) {
                    opt.disabled = true;
                }

                timeSelect.appendChild(opt);
            });
        } catch (e) {
            timeSelect.innerHTML = '';
            const opt = document.createElement('option');
            opt.textContent = e.message || 'Lỗi tải giờ khám';
            opt.disabled = true;
            opt.selected = true;
            timeSelect.appendChild(opt);
            console.error(e);
            
            
        }
    }

    dateInput.addEventListener('change', function(){
        loadTimesFor(this.value);
    });

    // load if date already selected on page load
    if (dateInput.value) {
        loadTimesFor(dateInput.value);
    }
})();
</script>