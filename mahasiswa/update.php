<?php
include 'koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);

mysqli_query(
    $koneksi,
    "UPDATE mahasiswa SET nim='$nim', nama='$nama', prodi='$prodi' WHERE id='$id'"
);

header("Location: index.php");
?>
