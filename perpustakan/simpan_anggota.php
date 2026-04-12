<?php
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// CEK apakah data dikirim
if(isset($_POST['nama']) && isset($_POST['kelas'])){

    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($conn, "INSERT INTO anggota (nama, kelas) 
    VALUES ('$nama', '$kelas')");

    header("location:anggota.php");

} else {
    echo "❌ Data tidak dikirim dari form!";
}
?>