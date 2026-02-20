<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$payments = $conn->query("
SELECT p.*, m.name
FROM payments p
JOIN members m ON p.member_id=m.id
ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Payment History</h3>

<a href="add.php" class="btn btn-success mb-3">+ New Payment</a>

<table class="table table-bordered bg-white">

<tr>
<th>Receipt</th>
<th>Member</th>
<th>Paid</th>
<th>Due</th>
<th>Mode</th>
<th>Date</th>
</tr>

<?php foreach($payments as $p): ?>
<tr>
<td><?= $p['receipt_no'] ?></td>
<td><?= $p['name'] ?></td>
<td>₹<?= $p['paid_amount'] ?></td>
<td>₹<?= $p['due_amount'] ?></td>
<td><?= $p['payment_mode'] ?></td>
<td><?= $p['payment_date'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</body>
</html>
