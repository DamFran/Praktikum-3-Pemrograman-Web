<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query(
    $koneksi,
    "SELECT * FROM mahasiswa
WHERE id='$id'"
);
$row = mysqli_fetch_array($data);
?>
<form action="update.php" method="POST">
    <input
        type="hidden"

        name="id"
        value="<?= $row['id']; ?>">
    NIM:
    <br>
    <input
        type="text"
        name="nim"
        value="<?= $row['nim']; ?>">
    <br><br>
    Nama:
    <br>
    <input
        type="text"
        name="nama"
        value="<?= $row['nama']; ?>">
    <br><br>
    Prodi:
    <br>
    <input
        type="text"
        name="prodi"
        value="<?= $row['prodi']; ?>">
    <br><br>
    <button type="submit">
        Update
    </button>
</form>
