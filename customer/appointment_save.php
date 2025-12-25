<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['save'])) {
    try {
        $conn->beginTransaction();

        $user_id = $_SESSION['user']['user_id'];
        $fullname = $_POST['fullname'];
        $contact_number = $_POST['contact_number'];
        $date = $_POST['date'];
        $time = $_POST['schedule_time_id'];
        $service_id = $_POST['service_id'];

        $stmt = $conn->prepare("INSERT INTO APPOINTMENT (user_id, fullname, contact_number, date, time, status) VALUES (?, ?, ?, ?, ?, 'scheduled')");
        $stmt->execute([$user_id, $fullname, $contact_number, $date, $time]);
        $appointment_id = $conn->lastInsertId();

        $stmt = $conn->prepare("INSERT INTO APPOINTMENT_DETAIL (appointment_id, service_id) VALUES (?, ?)");
        $stmt->execute([$appointment_id, $service_id]);

        $stmt = $conn->prepare("SELECT min_price FROM SERVICE WHERE service_id = ?");
        $stmt->execute([$service_id]);
        $price = $stmt->fetchColumn();

        $stmt = $conn->prepare("INSERT INTO INVOICE (user_id, total_price, method_payment, status) VALUES (?, ?, 'cash', 'unpaid')");
        $stmt->execute([$user_id, $price]);

        $conn->commit();
        header("Location: invoice_success.php");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        echo "Lỗi: " . $e->getMessage();
    }
} else {
    header("Location: appointment.php");
    exit;
}
