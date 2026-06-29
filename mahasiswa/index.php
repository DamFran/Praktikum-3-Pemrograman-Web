<?php
include 'koneksi.php';
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari%'"
    );
} else {
    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM mahasiswa"
    );
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
</head>

<body>
    <h2>Data Mahasiswa</h2>
    <a href="tambah.php">
        Tambah Data
    </a>
    <br>
    <form method="GET">
        Cari Nama:
        <input type="text" name="cari" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
        <button type="submit">Cari</button>
    </form>

    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nim']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['prodi']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>">
                        Edit
                    </a>
                    |
                    <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>
