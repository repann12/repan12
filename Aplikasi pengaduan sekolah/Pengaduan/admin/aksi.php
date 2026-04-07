<?php
include '../koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if($aksi == "proses"){
    mysqli_query($conn, "UPDATE pengaduan SET status='Diproses' WHERE id='$id'");
}elseif($aksi == "selesai"){
    mysqli_query($conn, "UPDATE pengaduan SET status='Selesai' WHERE id='$id'");
}elseif($aksi == "hapus"){
    mysqli_query($conn, "DELETE FROM pengaduan WHERE id='$id'");
}

header("location:dashboard.php");
?>