<?php
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = mysqli_query($conn, "SELECT * FROM produk");

if (!$data) {
    die("Query error: " . mysqli_error($conn));
}
?>

<h2>Laporan Penjualan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nama_produk']; ?></td>
    <td><?= $d['harga']; ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td><?= $d['tanggal']; ?></td>
</tr>
<?php } ?>
</table>

<button onclick="window.print()">Print</button>