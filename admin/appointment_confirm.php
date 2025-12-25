<?php
session_start();
require '../config/db.php';

$appointment_id = (int)$_GET['id'];
$admin_id = $_SESSION['user']['user_id'];

$conn->beginTransaction();

// Tạo HISTORY
$stmt = $conn->prepare("
    INSERT INTO HISTORY (customer_id, user_id, date, time)
    SELECT
        c.customer_id,
        ?,
        a.date,
        a.time
    FROM APPOINTMENT a
    JOIN CUSTOMER c ON c.contact_number = a.contact_number
    WHERE a.appointment_id = ?
");
$stmt->execute([$admin_id, $appointment_id]);

// Cập nhật trạng thái
$conn->prepare("
    UPDATE APPOINTMENT SET status='confirmed'
    WHERE appointment_id=?
")->execute([$appointment_id]);

$conn->commit();

header("Location: appointment_list.php");
