<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$join_date = $_POST['join_date'];
$plan_id = $_POST['plan_id'];

/* Get Plan Duration */
$stmt = $conn->prepare("SELECT duration_days FROM plans WHERE id=?");
$stmt->execute([$plan_id]);
$plan = $stmt->fetch();

$expiry_date = date(
    "Y-m-d",
    strtotime("+".$plan['duration_days']." days", strtotime($join_date))
);

/* Generate Member Code */
$member_code = "MBR".time();

/* Photo Upload */
$photoName = null;

if(!empty($_FILES['photo']['name'])){
    $photoName = time()."_".$_FILES['photo']['name'];
    move_uploaded_file(
        $_FILES['photo']['tmp_name'],
        "../uploads/".$photoName
    );
}

/* Insert Member */
$sql = "INSERT INTO members
(member_code,name,mobile,gender,join_date,expiry_date,plan_id,photo)
VALUES (?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $member_code,
    $name,
    $mobile,
    $gender,
    $join_date,
    $expiry_date,
    $plan_id,
    $photoName
]);

header("Location: list.php");
exit;
