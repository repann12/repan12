<?php
session_start();

if ($_SESSION['role'] != "user") {
    header("location:login.php");
}
?>

<h2>HALAMAN USER👤</h2>
<h2>selamat datang, <?php echo $_SESSION['username']; ?>!</h2>
<a href="logout.php">Logout</a>