<?php
session_start();
require '../config/db.php';

$user_id = null;
if (isset($_SESSION['user'])) {
    $user_id = $_SESSION['user']['user_id'];
}

$services = $conn->query("SELECT service_id, name FROM SERVICE")->fetchAll();
?>

<h2>THÊM LỊCH HẸN</h2>

<form method="post">
    <input name="fullname" placeholder="Họ tên" required><br>
    <input name="contact_number" placeholder="Điện thoại" required><br>
    <input type="date" name="date" required><br>
    <input type="time" name="time" required><br>

    <select name="service_id" required>
        <?php foreach ($services as $s): ?>
            <option value="<?= $s['service_id'] ?>">
                <?= $s['name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <button name="save">Lưu</button>
</form>

<?php
if (isset($_POST['save'])) {
    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("
            INSERT INTO APPOINTMENT (user_id, fullname, contact_number, date, time)
            OUTPUT INSERTED.appointment_id
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            $_POST['fullname'],
            $_POST['contact_number'],
            $_POST['date'],
            $_POST['time']
        ]);

        $appointment_id = $stmt->fetchColumn();

        $stmt2 = $conn->prepare("
            INSERT INTO APPOINTMENT_DETAIL (appointment_id, service_id)
            VALUES (?, ?)
        ");
        $stmt2->execute([
            $appointment_id,
            $_POST['service_id']
        ]);

        $conn->commit();
        header("Location: appointment_list.php");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        echo "❌ Lỗi: " . $e->getMessage();
    }
}
