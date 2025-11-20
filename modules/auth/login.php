<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . "/../../config/db.php";

$error = '';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password']; // plain password

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
    if($res && $res->num_rows > 0){
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header("Location: /9b_POS/modules/dashboard/index.php");
        exit;
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>9b POS - Login</title>
<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
<style>
body { background: #f8f9fa; }
.login-box {
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<div class="login-box">
<h3 class="text-center mb-3">9b POS Login</h3>
<?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="post">
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="d-grid">
        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </div>
</form>
</div>
<script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
