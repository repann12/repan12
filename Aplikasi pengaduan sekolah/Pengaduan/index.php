<?php
session_start();

if(!isset($_SESSION['login']) || $_SESSION['role'] != "user"){
    header("location:login.php");
    exit;
}
?>
<link rel="stylesheet" href="css/styles.css">  
<div name="container" 
    style="display: flex;
        flex-direction: column;
        align-items: center;">  
<h2>Form Pengaduan</h2>
<div name="tombol"> 
<a href="logout.php">Logout</a>
<a href="data.php">kembali</a>
</div>

<?php
if(isset($_GET['status'])){
    echo "<p style='color:green;'>Data berhasil dikirim!</p>";
}
?>

<form action="simpan.php" method="POST" enctype="multipart/form-data">

Nama: <input type="text" name="nama" required><br>

Kelas:
<select name="kelas" required>
    <option value="">-- Pilih --</option>
    <option> RPL </option>
    <option> TKR </option>
    <option>DKV </option>
    <option>TSM </option>
</select><br>

Lokasi: <input type="text" name="lokasi"><br>

Jenis:<input type="text" name="jenis" required><br>

Deskripsi:<br>
<textarea name="deskripsi"></textarea><br>

Foto: <input type="file" name="foto"><br>

<button type="submit">Kirim</button>
</form>
</div>