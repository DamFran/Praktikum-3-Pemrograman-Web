<?php
include 'koneksi.php';
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku WHERE judul LIKE '%$cari%'"
    );
} else {
    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku"
    );
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Buku</title>
</head>

<body>
    <h2>Data Buku</h2>
    <a href="tambah.php">
        Tambah buku
    </a>
    <br>
    <form method="GET">
        Cari Buku:
        <input type="text" name="cari" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
        <button type="submit">Cari</button>
    </form>

    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun terbit</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['judul']; ?></td>
                <td><?= $row['penulis']; ?></td>
                <td><?= $row['tahun_terbit']; ?></td>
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