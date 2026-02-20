<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

/* Fetch Plans */
$plans = $conn->query("SELECT * FROM plans")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Add New Member</h3>

<form action="save.php" method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Join Date</label>
<input type="date" name="join_date" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Plan</label>
<select name="plan_id" class="form-control">
<?php foreach($plans as $p): ?>
<option value="<?= $p['id'] ?>">
<?= $p['plan_name'] ?> (<?= $p['duration_days'] ?> Days)
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Photo</label>
<input type="file" name="photo" class="form-control">
</div>

</div>

<button class="btn btn-success">Save Member</button>
<a href="list.php" class="btn btn-secondary">View Members</a>

</form>

</div>
</body>
</html>
