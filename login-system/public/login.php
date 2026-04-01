<?php
session_start();
require_once "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // So sánh password đã hash
    if (password_verify($password, $user['password'])) {
        echo "Đăng nhập thành công! --Duy Anh";
        $_SESSION['username'] = $username;

        header("refresh:2; url=welcome.php");
    } else {
        echo "Đăng nhập thất bại!";
    }
} else {
    echo "Đăng nhập thất bại!";
}
?>