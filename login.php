<?php
session_start();
if (isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($username === "admin" && $password === "admin") {
        $_SESSION['username'] = "ADMIN";
        header("Location: index.php"); exit();
    } else { $error = "Invalid credentials!"; }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="card card-login">
        <h2 class="text-center">Login</h2>
        <?php if($error): ?><p class="text-danger"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
</body>
</html>