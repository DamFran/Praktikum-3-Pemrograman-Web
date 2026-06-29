<?php
include 'koneksi.php';
$id = $_POST['id'];
$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$tt = $_POST['tahun_terbit'];
mysqli_query(
    $koneksi,
    "UPDATE buku
SET
judul='$judul',
penulis='$penulis',
tahun_terbit='$tt'
WHERE id='$id'"
);
header("Location:index.php");
