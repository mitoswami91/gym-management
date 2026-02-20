<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$records = $conn->query("
SELECT a.*, m.name, m.member_code
FROM attendance a
JOIN members m ON a.member_id=m.id
ORDER BY a.id DESC
LIMIT 100
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Attendance Records</h3>

<a href="checkin.php" class="btn btn-success mb-3">
+ New Check-in
</a>

<table class="table table-bordered bg-white">

<tr>
<th>Member Code</th>
<th>Name</th>
<th>Check-in Time</th>
<th>Method</th>
</tr>

<?php foreach($records as $r): ?>
<tr>
<td><?= $r['member_code'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['checkin_time'] ?></td>
<td><?= $r['method'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</body>
</html>
