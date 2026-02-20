<?php
require_once "../includes/db.php";

/* ===============================
   EXPIRY ALERT (5 days before)
================================ */

$stmt = $conn->query("
SELECT id,name,expiry_date
FROM members
WHERE expiry_date BETWEEN CURDATE()
AND DATE_ADD(CURDATE(), INTERVAL 5 DAY)
");

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($members as $m){

$msg = "Membership expiring on ".$m['expiry_date'];

$insert = $conn->prepare("
INSERT INTO alerts(member_id,alert_type,message)
VALUES (?,?,?)
");

$insert->execute([
$m['id'],
'Expiry',
$msg
]);
}

/* ===============================
   AUTO INACTIVE EXPIRED MEMBERS
================================ */

$conn->query("
UPDATE members
SET status='Inactive'
WHERE expiry_date < CURDATE()
");

/* ===============================
   PAYMENT DUE ALERT
================================ */

$stmt = $conn->query("
SELECT DISTINCT member_id
FROM payments
WHERE due_amount > 0
");

foreach($stmt as $row){

$insert = $conn->prepare("
INSERT INTO alerts(member_id,alert_type,message)
VALUES (?,?,?)
");

$insert->execute([
$row['member_id'],
'Payment Due',
'Pending payment remaining'
]);
}

echo "Reminder Check Completed";
