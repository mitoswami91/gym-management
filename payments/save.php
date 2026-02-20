<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$member_id = $_POST['member_id'];
$plan_id   = $_POST['plan_id'];
$total     = $_POST['total_amount'];
$paid      = $_POST['paid_amount'];
$due       = $_POST['due_amount'];
$mode      = $_POST['payment_mode'];

$receipt_no = "RCPT".time();

/* Insert Payment */
$sql = "INSERT INTO payments
(member_id,plan_id,total_amount,paid_amount,due_amount,payment_mode,receipt_no)
VALUES (?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->execute([
$member_id,
$plan_id,
$total,
$paid,
$due,
$mode,
$receipt_no
]);

header("Location: receipt.php?receipt=".$receipt_no);
exit;
