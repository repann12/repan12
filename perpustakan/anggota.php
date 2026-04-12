<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

<?php 
include 'koneksi.php'; 
?>

<h2>Data Anggota</h2>

<!-- FORM TAMBAH -->
<form action="simpan_anggota.php" method="POST">
    Nama: <input type="text" name="nama" required><br><br>
    Kelas: 
    <select name="kelas" required>
        <option value="">-- Pilih Kelas --</option>
        <option value="RPL">RPL</option>
        <option value="DKV">DKV</option>
        <option value="TSM">TSM</option>
        <option value="TKR">TKR</option>
    </select><br><br>
    <button type="submit">Tambah</button>
    <a href="index.php" class="btn-kembali">Kembali</a>
</form>

<hr>

<!-- TABEL DATA -->
<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM anggota");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['kelas'] ?></td>
    <td>
        <a href="hapus_anggota.php?id=<?= $d['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>