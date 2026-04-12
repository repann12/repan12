<?php
include 'koneksi.php';

if(!empty($_POST['id_buku']) && !empty($_POST['id_anggota'])){
    $id_buku = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    
    mysqli_query($conn, "INSERT INTO peminjaman (id_buku, id_anggota) VALUES ('$id_buku', '$id_anggota')");
}

header("Location: peminjaman.php");
?>
