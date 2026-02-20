<?php
require 'config.php';

/* ===============================
   ACTIVE MEMBERS
================================*/
$activeMembers = $pdo->query("
    SELECT COUNT(*) FROM members
    WHERE status='active'
")->fetchColumn();

/* ===============================
   TODAY CHECKINS
================================*/
$todayCheckins = $pdo->query("
    SELECT COUNT(*) FROM attendance
    WHERE DATE(att_date)=CURDATE()
    AND status='Present'
")->fetchColumn();

/* ===============================
   MONTHLY INCOME
================================*/
$monthlyIncome = $pdo->query("
    SELECT IFNULL(SUM(amount),0)
    FROM payments
    WHERE MONTH(payment_date)=MONTH(CURDATE())
    AND YEAR(payment_date)=YEAR(CURDATE())
    AND payment_status='Paid'
")->fetchColumn();

/* ===============================
   PENDING PAYMENTS
================================*/
$pendingPayments = $pdo->query("
    SELECT IFNULL(SUM(amount),0)
    FROM payments
    WHERE payment_status='Pending'
")->fetchColumn();

/* ===============================
   MONTHLY CHART DATA
================================*/
$chartData = $pdo->query("
    SELECT MONTH(payment_date) m,
           SUM(amount) total
    FROM payments
    WHERE payment_status='Paid'
    GROUP BY MONTH(payment_date)
")->fetchAll(PDO::FETCH_ASSOC);

$months = array_fill(1,12,0);

foreach($chartData as $row){
    $months[$row['m']] = $row['total'];
}

/* ===============================
   ATTENDANCE PIE
================================*/
$present = $pdo->query("
    SELECT COUNT(*) FROM attendance
    WHERE status='Present'
")->fetchColumn();

$absent = $pdo->query("
    SELECT COUNT(*) FROM attendance
    WHERE status='Absent'
")->fetchColumn();

?>
<!DOCTYPE html>
<html>
<head>
<title>Gym Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-family:Segoe UI;
    background:#eef2f7;
    margin:20px;
}
.cards{
    display:flex;
    gap:20px;
}
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    width:220px;
    box-shadow:0 2px 8px rgba(0,0,0,.1);
}
.chartbox{
    background:white;
    margin-top:25px;
    padding:20px;
    border-radius:10px;
}
</style>
</head>

<body>

<h2>Gym Dashboard</h2>

<div class="cards">

<div class="card">
<h4>Active Members</h4>
<h2><?= $activeMembers ?></h2>
</div>

<div class="card">
<h4>Today's Checkins</h4>
<h2><?= $todayCheckins ?></h2>
</div>

<div class="card">
<h4>Monthly Income</h4>
<h2>₹ <?= number_format($monthlyIncome) ?></h2>
</div>

<div class="card">
<h4>Pending Payments</h4>
<h2 style="color:red;">₹ <?= number_format($pendingPayments) ?></h2>
</div>

</div>

<div class="chartbox">
<canvas id="incomeChart"></canvas>
</div>

<div class="chartbox">
<canvas id="attendanceChart"></canvas>
</div>

<script>

/* Monthly Income Chart */
new Chart(document.getElementById('incomeChart'),{
type:'line',
data:{
labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
datasets:[{
label:'Monthly Revenue',
data:<?= json_encode(array_values($months)) ?>,
fill:true
}]
}
});

/* Attendance Pie */
new Chart(document.getElementById('attendanceChart'),{
type:'doughnut',
data:{
labels:['Present','Absent'],
datasets:[{
data:[<?= $present ?>,<?= $absent ?>]
}]
}
});

</script>

</body>
</html>
