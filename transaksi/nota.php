<?php
require "../config.php";

$id = $_GET['id'];

// Ambil transaksi
$t = $conn->query("SELECT * FROM transaksi WHERE id=$id")->fetch_assoc();

// Ambil detail pembelian
$d = $conn->query("
    SELECT td.*, obat.nama 
    FROM transaksi_detail td
    JOIN obat ON td.obat_kode = obat.kode
    WHERE td.transaksi_id=$id
");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Nota Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.print-area { width: 80mm; font-size: 14px; }
@media print {
    .no-print { display:none; }
}
</style>

</head>
<body class="container py-4">

<div class="print-area">

<h3 class="text-center">APOTEK</h3>
<p class="text-center">Jl. Contoh Alamat Apotek</p>
<hr>

<p>
Tanggal : <?= $t['tanggal'] ?><br>
No Transaksi : <?= $t['id'] ?>
</p>

<table class="table table-sm">
<tr><th>Nama</th><th>Qty</th><th>Harga</th><th>Sub</th></tr>
<?php while($row = $d->fetch_assoc()): ?>
<tr>
  <td><?= $row['nama'] ?></td>
  <td><?= $row['qty'] ?></td>
  <td><?= number_format($row['harga']) ?></td>
  <td><?= number_format($row['subtotal']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<hr>
<h4 class="text-end">Total: Rp <?= number_format($t['total']) ?></h4>

<p class="text-center">Terima Kasih 🙏</p>

</div>

<button class="btn btn-primary no-print" onclick="window.print()">Print Nota</button>
<a href="list.php" class="btn btn-secondary no-print">Kembali</a>

</body>
</html>
