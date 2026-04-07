<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($data) > 0){
        $d = mysqli_fetch_assoc($data);

        $_SESSION['login'] = true;
        $_SESSION['role'] = $d['role'];

        if($d['role'] == "admin"){
            header("location:admin/dashboard.php");
        }else{
            header("location:data.php");
        }
        exit;
    }else{
        echo "Login gagal!";
    }

}
?>
<link rel="stylesheet" href="css/styles.css">
<div name="container" style="max-width:400px;margin:50px auto;padding:20px;border:1px solid #ccc;border-radius:10px;">
    <h2>Login</h2>
    <form method="POST">
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button name="login">Login</button>
    </form>
</div>
