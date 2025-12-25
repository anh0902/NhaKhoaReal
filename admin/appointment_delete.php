<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

$conn->beginTransaction();
$conn->prepare("DELETE FROM APPOINTMENT_DETAIL WHERE appointment_id=?")
     ->execute([$id]);

$conn->prepare("DELETE FROM APPOINTMENT WHERE appointment_id=?")
     ->execute([$id]);

$conn->commit();

header("Location: appointment_list.php");
