<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username, password) VALUES('$username', '$hashed')";

    if ($conn->query($sql)) {
        $message = "Đăng ký thành công!";
    } else {
        $message = "Username đã tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="bg">
    <div class="login-card">

        <div class="top">
            <h3>Register</h3>
            <div class="avatar"></div>
        </div>

        <form method="POST" class="form">

            <div class="input-box">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit">Sign up</button>
        </form>

        <!-- Thông báo -->
        <?php if ($message != ""): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <p class="link"><a href="index.php">Quay lại đăng nhập</a></p>

    </div>
</div>

</body>
</html>