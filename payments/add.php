<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$members = $conn->query("
SELECT id,name,member_code FROM members
WHERE status='Active'
")->fetchAll(PDO::FETCH_ASSOC);

$plans = $conn->query("SELECT * FROM plans")
->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function calculateDue(){
    let total = document.getElementById('total').value;
    let paid  = document.getElementById('paid').value;
    document.getElementById('due').value =
        total - paid;
}
</script>
</head>

<body class="bg-light">

<div class="container mt-4">

<h3>Payment Entry</h3>

<form action="save.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Member</label>
<select name="member_id" class="form-control" required>
<?php foreach($members as $m): ?>
<option value="<?= $m['id'] ?>">
<?= $m['member_code']." - ".$m['name'] ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Plan</label>
<select name="plan_id" class="form-control">
<?php foreach($plans as $p): ?>
<option value="<?= $p['id'] ?>"
data-price="<?= $p['price'] ?>">
<?= $p['plan_name'] ?> - ₹<?= $p['price'] ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Total Amount</label>
<input type="number" id="total" name="total_amount"
class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Paid Amount</label>
<input type="number" id="paid"
name="paid_amount"
onkeyup="calculateDue()"
class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Due Amount</label>
<input type="number" id="due"
name="due_amount"
class="form-control" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Payment Mode</label>
<select name="payment_mode" class="form-control">
<option>Cash</option>
<option>UPI</option>
<option>Card</option>
<option>Online</option>
</select>
</div>

</div>

<button class="btn btn-success">Save Payment</button>

</form>
</div>
</body>
</html>
