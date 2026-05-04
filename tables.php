<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Data Produk</h2>

   <a href="index.php" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-left"></i> Dashboard
</a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
        </tr>

        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk");
        while($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama_produk']; ?></td>
            <td><?= $row['harga']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['tanggal']; ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>