<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$members = $conn->query("
SELECT m.*, p.plan_name
FROM members m
LEFT JOIN plans p ON m.plan_id=p.id
ORDER BY m.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Members</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Members List</h3>

<a href="add.php" class="btn btn-success mb-3">
+ Add Member
</a>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Mobile</th>
<th>Plan</th>
<th>Join</th>
<th>Expiry</th>
<th>Status</th>
</tr>

<?php foreach($members as $m): ?>

<tr>
<td><?= $m['member_code'] ?></td>

<td>
<?php if($m['photo']): ?>
<img src="../uploads/<?= $m['photo'] ?>" width="50">
<?php endif; ?>
</td>

<td><?= $m['name'] ?></td>
<td><?= $m['mobile'] ?></td>
<td><?= $m['plan_name'] ?></td>
<td><?= $m['join_date'] ?></td>
<td><?= $m['expiry_date'] ?></td>
<td><?= $m['status'] ?></td>

</tr>

<?php endforeach; ?>

</table>

</div>
</body>
</html>
