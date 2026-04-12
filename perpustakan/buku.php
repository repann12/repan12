<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

<?php include 'koneksi.php'; ?>

<h2>Data Buku</h2>

<form action="simpan_buku.php" method="POST">
    Judul: <input type="text" name="judul"><br>
    Penulis: <input type="text" name="penulis"><br>
    Tahun: <input type="number" name="tahun"><br>
    <button type="submit">Simpan</button>
    <a href="index.php" class="btn-kembali">Kembali</a>
    
</form>

<hr>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM buku");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['judul'] ?></td>
    <td><?= $d['penulis'] ?></td>
    <td>
        <a href="hapus_buku.php?id=<?= $d['id'] ?>" class="btn-hapus">Hapus</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>