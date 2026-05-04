<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_produk'];
    $harga  = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $query = mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, jumlah, tanggal) 
                                 VALUES ('$nama', '$harga', '$jumlah', '$tanggal')");

    if ($query) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='tables.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="mb-4">Tambah Produk</h3>

        <form method="POST">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

</body>
</html>