<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' 
AND password='$password'");
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $d = mysqli_fetch_assoc($data);

    if ($d['role'] == "admin") {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "admin";
        header("location:admin.php");

    } else if ($d['role'] == "user") {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "user";
        header("location:user.php");
    }

} else {
    echo "Login gagal!";
}
?>  