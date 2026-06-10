<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM barang_temuan WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_barang'];
    $lokasi = $_POST['lokasi_nemu'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status_diambil'];

    mysqli_query($conn,"
    UPDATE barang_temuan SET
    nama_barang='$nama',
    lokasi_nemu='$lokasi',
    tanggal='$tanggal',
    status_diambil='$status'
    WHERE id='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>edit barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="form-box">
        <h2>edit Barang</h2>

        <form method="POST">

            <input type="text" name="nama_barang" value="<?= $row['nama_barang'] ?>" required>

            <input type="text" name="lokasi_nemu" value="<?= $row['lokasi_nemu'] ?>" required>

            <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>" required>

            <select name="status_diambil">
                <option <?= $row['status_diambil']=="Belum Diambil"?"selected":"" ?>>
                    belom diambil
                </option>

                <option <?= $row['status_diambil']=="Sudah Diambil"?"selected":"" ?>>
                    udah diambil
                </option>
            </select>

            <button type="submit" name="update">
                update!!
            </button>

        </form>

    </div>

</body>

</html>