<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    exit('Không có quyền');
}

$id = $_GET['id'] ?? 0;

/* SOFT DELETE */
$stmt = $conn->prepare(
    "UPDATE CUSTOMER SET is_active = 0 WHERE customer_id = ?"
);
$stmt->execute([$id]);

header('Location: customer_list.php');
exit;
