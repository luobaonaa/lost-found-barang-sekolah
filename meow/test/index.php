<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM barang_temuan");
?>
<!DOCTYPE html>
<html>

<head>
    <title>pencatatan barang temuan(lost & found)</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Barang Temuan Sekolah</h1>

        <a href="tambah.php" class="btn">+ Tambah Barang</a>

        <table>
            <tr>
                <th>id</th>
                <th>nama barang</th>
                <th>lokasi nemu</th>
                <th>tanggal</th>
                <th>status</th>
                <th>aksi</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= $row['lokasi_nemu'] ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['status_diambil'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                    |
                    <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return konfirmasiHapus()">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <script>
    function konfirmasiHapus() {
        return confirm("yang bener ni hapus data?");
    }
    </script>

</body>

</html>