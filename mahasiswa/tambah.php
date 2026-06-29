<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Data Mahasiswa</h2>
    <form action="simpan.php" method="POST">
        NIM:
        <br>
        <input type="text" name="nim" required>
        <br><br>
        Nama:
        <br>
        <input type="text" name="nama" required>
        <br><br>
        Prodi:
        <br>
        <input type="text" name="prodi" required>
        <br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
