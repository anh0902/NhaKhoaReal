<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("
    UPDATE INVOICE
    SET status = 'paid'
    WHERE invoice_id = ?
");
$stmt->execute([$id]);

header("Location: invoice_list.php");
