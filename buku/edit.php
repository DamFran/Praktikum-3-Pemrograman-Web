<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query(
    $koneksi,
    "SELECT * FROM buku
WHERE id='$id'"
);
$row = mysqli_fetch_array($data);
?>
<form action="update.php" method="POST">
    <input
        type="hidden"

        name="id"
        value="<?= $row['id']; ?>">
    Judul:
    <br>
    <input
        type="text"
        name="judul"
        value="<?= $row['judul']; ?>">
    <br><br>
    Penulis:
    <br>
    <input
        type="text"
        name="penulis"
        value="<?= $row['penulis']; ?>">
    <br><br>
    Tahun Terbit:
    <br>
    <input
        type="text"
        name="tahun_terbit"
        value="<?= $row['tahun_terbit']; ?>">
    <br><br>
    <button type="submit">
        Update
    </button>
</form>