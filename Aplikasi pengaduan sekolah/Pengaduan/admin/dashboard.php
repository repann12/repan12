<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("location:../login.php");
    exit;
}
?>

<h2>Dashboard Admin</h2>
<a href="../logout.php">Logout</a>
<link rel="stylesheet" href="../css/styles.css"> 
<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Jenis</th>
    <th>Foto</th> <!-- 🔥 TAMBAH KOLOM -->
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM pengaduan");
while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['kelas'] ?></td>
<td><?= $d['jenis'] ?></td>

<!-- 🔥 FOTO -->
<td>
<?php
if($d['foto'] != ""){
?>
    <a href="../upload/<?= $d['foto'] ?>" target="_blank">
        <img src="../upload/<?= $d['foto'] ?>" width="80">
    </a>
<?php
}else{
    echo "Tidak ada foto";
}
?>
</td>

<td>
<?php
if($d['status']=="Menunggu"){
    echo "<span class='badge menunggu'>Menunggu</span>";
}elseif($d['status']=="Diproses"){
    echo "<span class='badge proses'>Diproses</span>";
}else{
    echo "<span class='badge selesai'>Selesai</span>";
}
?>
</td>

<td>
<a href="aksi.php?id=<?= $d['id'] ?>&aksi=proses">Proses</a> |
<a href="aksi.php?id=<?= $d['id'] ?>&aksi=selesai">Selesai</a> |
<a href="aksi.php?id=<?= $d['id'] ?>&aksi=hapus">Hapus</a>
</td>

</tr>

<?php } ?>
</table>