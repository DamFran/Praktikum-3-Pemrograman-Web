<?php
include 'koneksi.php';
$judul = $_POST['judul'];
$penulis = $_POST['penulis'];
$tt = $_POST['tahun_terbit'];
mysqli_query(
    $koneksi,
    "INSERT INTO buku
(judul,penulis,tahun_terbit)
VALUES
('$judul','$penulis','$tt')"
);
header("Location:index.php");
