<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit("Không có quyền");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: doctor_schedule.php");
    exit;
}

$id = (int) $_GET['id'];

try {
    $stmt = $conn->prepare("DELETE FROM SCHEDULE WHERE schedule_id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    // optional: log error
}

header("Location: doctor_schedule.php");
exit;
