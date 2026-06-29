<?php
include 'koneksi.php';
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$prodi = $_POST['prodi'];
mysqli_query(
    $koneksi,
    "INSERT INTO mahasiswa
(nim,nama,prodi)
VALUES
('$nim','$nama','$prodi')"
);
header("Location:index.php");
?>
