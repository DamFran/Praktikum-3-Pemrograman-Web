<?php
include 'koneksi.php';

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];

    $data = mysqli_query(
        $koneksi,
        "SELECT *
        FROM buku
        WHERE judul LIKE '%cari%'"
        );
}
header("Location:index.php");
?>