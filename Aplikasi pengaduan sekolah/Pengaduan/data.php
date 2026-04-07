<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}
?>
<link rel="stylesheet" href="css/styles.css">
<h2>Data Pengaduan</h2>
<a href="index.php">TAMBAH PENGADUAN</a>
<a href="logout.php">Logout</a>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Lokasi</th>
    <th>Jenis</th>
    <th>Foto</th> 
    <th>Status</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM pengaduan");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['kelas'] ?></td>
    <td><?= $d['lokasi'] ?></td>
    <td><?= $d['jenis'] ?></td>

    <!-- naroo fotoo -->
    <td>
    <?php if($d['foto'] != ""){ ?>
        <a href="upload/<?= $d['foto'] ?>" target="_blank">
            <img src="upload/<?= $d['foto'] ?>" width="80" style="border-radius:10px;">
        </a>
    <?php } else {
        echo "Tidak ada foto";
    } ?>
    </td>

    <!-- 🔥 STATUS BADGE -->
    <td>
    <?php
    if($d['status']=="Menunggu"){
        echo "<span style='background:orange;color:white;padding:5px;border-radius:10px;'>Menunggu</span>";
    }elseif($d['status']=="Diproses"){
        echo "<span style='background:blue;color:white;padding:5px;border-radius:10px;'>Diproses</span>";
    }else{
        echo "<span style='background:green;color:white;padding:5px;border-radius:10px;'>Selesai</span>";
    }
    ?>
    </td>

</tr>
<?php } ?>
</table> 