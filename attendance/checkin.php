<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$members = $conn->query("
SELECT id,name,member_code
FROM members
WHERE status='Active'
ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Member Check-in</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Member Check-In</h3>

<form action="save.php" method="POST">

<div class="row">

<div class="col-md-6">
<label>Select Member</label>

<select name="member_id" class="form-control" required>
<option value="">-- Select Member --</option>

<?php foreach($members as $m): ?>
<option value="<?= $m['id'] ?>">
<?= $m['member_code']." - ".$m['name'] ?>
</option>
<?php endforeach; ?>

</select>
</div>

<div class="col-md-3">
<label>Method</label>
<select name="method" class="form-control">
<option>Manual</option>
<option>QR</option>
<option>Biometric</option>
</select>
</div>

</div>

<br>

<button class="btn btn-success">
✔ Check In
</button>

</form>

</div>
</body>
</html>
