<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$alerts = $conn->query("
SELECT a.*, m.name
FROM alerts a
LEFT JOIN members m ON a.member_id=m.id
ORDER BY a.id DESC
LIMIT 20
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card p-3">

<h5>🔔 Notifications</h5>

<?php foreach($alerts as $a): ?>

<div class="alert alert-warning p-2 mb-2">
<b><?= $a['name'] ?></b><br>
<?= $a['message'] ?>
</div>

<?php endforeach; ?>

</div>
