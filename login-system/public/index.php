<!DOCTYPE html>
<html>
<head>
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="css/style2.css">
</head>
<body>

<div class="bg">
    <div class="login-card">

        <div class="top">
            <h3>My Account</h3>
            <div class="avatar"></div>
        </div>

        <form action="login.php" method="POST" autocomlete="off" class="form">
            <div class="input-box">
                <input type="text" name="username" required>
                <label>Login</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit">Sign in</button>
        </form>

        <p class="link">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>

    </div>
</div>

</body>
</html>