<?php
session_start();
include "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    if (empty($username) || empty($password) || empty($email)) {
        $error = "لطفاً تمام فیلدها را پر کنید!";
    } elseif ($password != $confirm) {
        $error = "رمز عبور مطابقت ندارد!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "نام کاربری تکراری است!";
        } else {
            $query = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";
            if (mysqli_query($conn, $query)) {
                $success = "ثبت نام موفق! اکنون وارد شوید.";
            } else {
                $error = "خطا: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Tahoma; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .register-box { background: white; padding: 40px; border-radius: 20px; width: 450px; }
        .register-box h2 { text-align: center; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
        button { width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; }
        .error { color: red; text-align: center; }
        .success { color: green; text-align: center; }
        .login-link { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>📝 ثبت نام</h2>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <?php if($success) echo "<div class='success'>$success</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="نام کاربری" required>
            <input type="email" name="email" placeholder="ایمیل" required>
            <input type="password" name="password" placeholder="رمز عبور" required>
            <input type="password" name="confirm_password" placeholder="تکرار رمز" required>
            <button type="submit">ثبت نام</button>
        </form>
        <div class="login-link"><a href="login.php">ورود</a></div>
    </div>
</body>
</html>