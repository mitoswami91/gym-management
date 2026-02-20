<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$member_id = $_POST['member_id'];
$method    = $_POST['method'];

/* Prevent duplicate checkin same day */

$stmt = $conn->prepare("
SELECT id FROM attendance
WHERE member_id=?
AND DATE(checkin_time)=CURDATE()
");

$stmt->execute([$member_id]);

if($stmt->rowCount() > 0){
    header("Location: checkin.php?msg=already");
    exit;
}

/* Insert Attendance */

$sql = "INSERT INTO attendance (member_id,method)
VALUES (?,?)";

$stmt = $conn->prepare($sql);
$stmt->execute([$member_id,$method]);

header("Location: list.php?success=1");
exit;
