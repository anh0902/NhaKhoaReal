<?php
session_start();
require '../config/db.php';

if ($_SESSION['user']['role_id'] != 1) exit("Không có quyền");

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM SCHEDULE WHERE schedule_id = ?");
$stmt->execute([$id]);

header("Location: doctor_schedule.php");
exit;
