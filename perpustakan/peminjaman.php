<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

<?php include 'koneksi.php'; ?>

<h2>Peminjaman</h2>

<form action="simpan_peminjaman.php" method="POST">
    Buku: 
    <select name="id_buku" required>
        <option value="">-- Pilih Buku --</option>
        <?php
        $buku = mysqli_query($conn, "SELECT * FROM buku");
        while($b = mysqli_fetch_array($buku)){
            echo "<option value='{$b['id']}'>{$b['judul']}</option>";
        }
        ?>
    </select><br><br>
    
    Anggota: 
    <select name="id_anggota" required>
        <option value="">-- Pilih Anggota --</option>
        <?php
        $anggota = mysqli_query($conn, "SELECT * FROM anggota");
        while($a = mysqli_fetch_array($anggota)){
            echo "<option value='{$a['id']}'>{$a['nama']} ({$a['kelas']})</option>";
        }
        ?>
    </select><br><br>
    
    <button type="submit">Pinjam</button>
    <a href="index.php" class="btn-kembali">Kembali</a>
</form>

<hr>

<h3>Data Peminjaman</h3>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Buku</th>
    <th>Anggota</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
$peminjaman = mysqli_query($conn, "SELECT p.id, b.judul, a.nama FROM peminjaman p 
                                    JOIN buku b ON p.id_buku = b.id 
                                    JOIN anggota a ON p.id_anggota = a.id");

while($p = mysqli_fetch_array($peminjaman)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['judul'] ?></td>
    <td><?= $p['nama'] ?></td>
    <td>
        <a href="hapus_peminjaman.php?id=<?= $p['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>