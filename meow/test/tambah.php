<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_barang'];
    $lokasi = $_POST['lokasi_nemu'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status_diambil'];

    mysqli_query($conn,"INSERT INTO barang_temuan
    (nama_barang,lokasi_nemu,tanggal,status_diambil)
    VALUES
    ('$nama','$lokasi','$tanggal','$status')");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>tambah barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="form-box">
        <h2>tambah barang temuan</h2>

        <form method="POST">
            <input type="text" name="nama_barang" placeholder="nama barang" required>

            <input type="text" name="lokasi_nemu" placeholder="lokasi nemu" required>

            <input type="date" name="tanggal" required>

            <select name="status_diambil">
                <option>belom diambil</option>
                <option>udah diambil</option>
            </select>

            <button type="submit" name="simpan">simpan</button>
        </form>

    </div>

</body>

</html>