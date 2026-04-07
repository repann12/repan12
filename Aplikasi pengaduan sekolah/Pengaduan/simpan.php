<?php
include 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $nama = $_POST['nama'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $lokasi = $_POST['lokasi'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $permintaan = $_POST['permintaan'] ?? '';

    // upload foto
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ""){
        $foto = time().'_'.$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "upload/".$foto);
    } else {
        $foto = "";
    }

    mysqli_query($conn, "INSERT INTO pengaduan 
    (nama,kelas,lokasi,jenis,deskripsi,permintaan,foto) 
    VALUES 
    ('$nama','$kelas','$lokasi','$jenis','$deskripsi','$permintaan','$foto')");

    header("Location: data.php?status=sukses");
    exit;
}
?>