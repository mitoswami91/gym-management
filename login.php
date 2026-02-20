<?php
session_start();
require_once "includes/db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ? LIMIT 1"
    );
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Gym Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex align-items-center" style="height:100vh;">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-lg p-4">
<h4 class="text-center mb-3">🏋️ Gym Login</h4>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3"
placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3"
placeholder="Password" required>

<button class="btn btn-success w-100">
Login
</button>

</form>
</div>

</div>
</div>
</div>

</body>
</html>
