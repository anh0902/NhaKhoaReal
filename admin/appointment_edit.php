<?php
session_start();
require '../config/db.php';
require 'header.php';
$id = $_GET['id'];

$app = $conn->prepare("
    SELECT * FROM APPOINTMENT WHERE appointment_id = ?
");
$app->execute([$id]);
$data = $app->fetch();

if (!$data) exit("Không tồn tại");

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("
        UPDATE APPOINTMENT
        SET fullname=?, contact_number=?, date=?, time=?, status=?
        WHERE appointment_id=?
    ");
    $stmt->execute([
        $_POST['fullname'],
        $_POST['contact_number'],
        $_POST['date'],
        $_POST['time'],
        $_POST['status'],
        $id
    ]);

    header("Location: appointment_list.php");
}
?>

<form method="post">
    <input name="fullname" value="<?= $data['fullname'] ?>"><br>
    <input name="contact_number" value="<?= $data['contact_number'] ?>"><br>
    <input type="date" name="date" value="<?= $data['date'] ?>"><br>
    <input type="time" name="time" value="<?= $data['time'] ?>"><br>

    <select name="status">
        <option value="scheduled">scheduled</option>
        <option value="confirmed">confirmed</option>
        <option value="cancelled">cancelled</option>
    </select><br>

    <button name="update">Cập nhật</button>
</form>
<?php require 'footer.php'; ?>