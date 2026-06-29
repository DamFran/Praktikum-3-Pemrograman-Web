<!DOCTYPE html>
<html>

<head>
    <title>Tambah Buku</title>
</head>

<body>
    <h2>Tambah Data Buku</h2>
    <form action="simpan.php" method="POST">
        Judul:
        <br>
        <input type="text" name="judul">
        <br><br>
        Penulis:
        <br>
        <input type="text" name="penulis">
        <br><br>
        Tahun Terbit:
        <br>
        <input type="text" name="tahun_terbit">
        <br><br>
        <button type="submit">
            Simpan
        </button>
    </form>
</body>

</html>