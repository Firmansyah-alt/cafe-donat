<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// total produk
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
$d1 = mysqli_fetch_assoc($q1);

// total stok
$q2 = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM produk");
$d2 = mysqli_fetch_assoc($q2);

// data terbaru (dashboard)
$data_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 5");

// data laporan (SEMUA DATA)
$data_laporan = mysqli_query($conn, "SELECT * FROM produk");

// grafik
$grafik = mysqli_query($conn, "
    SELECT tanggal, SUM(jumlah) as total 
    FROM produk 
    GROUP BY tanggal
");

$tanggal = [];
$total = [];

while($g = mysqli_fetch_assoc($grafik)){
    $tanggal[] = $g['tanggal'];
    $total[] = $g['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard Penjualan Donat</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- CSS PRINT -->
    <style>
    @media print {
        button {
            display: none;
        }
    }
    </style>
</head>

<body id="page-top">

<div id="wrapper">

<!-- SIDEBAR tetap -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-text mx-3">DONAT ABC</div>
    </a>

    <li class="nav-item active">
        <a class="nav-link" href="index.php">Dashboard</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="tables.php">Data Produk</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="tambah.php">Tambah Produk</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
    </li>
</ul>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<nav class="navbar navbar-light bg-white shadow mb-4">
    <span class="font-weight-bold text-primary">
        Dashboard Penjualan Donat
    </span>
</nav>

<div class="container-fluid">

<h1 class="h3 mb-4">Dashboard</h1>

<!-- CARD -->
<div class="row">
    <div class="col-md-3">
        <div class="card p-3 shadow">
            Total Produk: <b><?= $d1['total']; ?></b>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow">
            Total Stok: <b><?= $d2['total'] ?? 0; ?></b>
        </div>
    </div>
</div>

<!-- LAPORAN -->
<div class="card shadow mt-4">
<div class="card-body">

<h2 style="text-align:center;">LAPORAN PENJUALAN DONAT</h2>
<p style="text-align:center;">Tanggal Cetak: <?= date('d-m-Y'); ?></p>

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php 
$total_semua = 0;
while($d = mysqli_fetch_assoc($data_laporan)) { 
    $subtotal = $d['harga'] * $d['jumlah'];
    $total_semua += $subtotal;
?>
<tr>
    <td><?= $d['nama_produk']; ?></td>
    <td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td><?= $d['tanggal']; ?></td>
</tr>
<?php } ?>

<tr>
    <td colspan="3"><b>Total Penjualan</b></td>
    <td><b>Rp <?= number_format($total_semua,0,',','.'); ?></b></td>
</tr>

</table>

<button onclick="window.print()">Print</button>

</div>
</div>

<!-- GRAFIK -->
<div class="card shadow mt-4">
<div class="card-body">
<canvas id="chartTanggal"></canvas>
</div>
</div>

</div>
</div>
</div>

<script src="vendor/chart.js/Chart.min.js"></script>

<script>
var ctx = document.getElementById('chartTanggal').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($tanggal); ?>,
        datasets: [{
            label: 'Jumlah Terjual',
            data: <?= json_encode($total); ?>,
            borderWidth: 2,
            fill: false
        }]
    }
});
</script>

</body>
</html>