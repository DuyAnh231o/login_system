<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<h2>Xin chào <?php echo $_SESSION['username']; ?>!</h2>
<a href="logout.php">Đăng xuất</a>