<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$receipt = $_GET['receipt'];

$stmt = $conn->prepare("
SELECT p.*, m.name, m.member_code, pl.plan_name
FROM payments p
JOIN members m ON p.member_id=m.id
LEFT JOIN plans pl ON p.plan_id=pl.id
WHERE receipt_no=?
");

$stmt->execute([$receipt]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>

<style>
body{font-family:Arial;}
.bill{
width:300px;
margin:auto;
border:1px solid #000;
padding:15px;
}
</style>

<script>
window.onload = function(){
    window.print();
}
</script>

</head>

<body>

<div class="bill">

<h3 align="center">GYM RECEIPT</h3>

<hr>

Member: <?= $data['name'] ?><br>
Code: <?= $data['member_code'] ?><br>
Plan: <?= $data['plan_name'] ?><br>

<hr>

Total: ₹<?= $data['total_amount'] ?><br>
Paid: ₹<?= $data['paid_amount'] ?><br>
Due: ₹<?= $data['due_amount'] ?><br>

<hr>

Mode: <?= $data['payment_mode'] ?><br>
Date: <?= $data['payment_date'] ?><br>

<hr>

Receipt No: <?= $data['receipt_no'] ?>

</div>

</body>
</html>
