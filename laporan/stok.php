<?php 
require "../config.php";
$obat = $conn->query("SELECT o.kode, o.nama, o.stok, o.harga_beli, o.harga_jual, s.nama AS supplier 
                      FROM obat o 
                      LEFT JOIN supplier s ON o.supplier_id=s.id
                      ORDER BY o.nama");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Stok Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Laporan Stok Obat</h2>
<a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
<a href="stok-print.php" target="_blank" class="btn btn-primary mb-3">Cetak PDF</a>

<table class="table table-bordered table-striped">
<tr>
  <th>Kode</th><th>Nama</th><th>Stok</th><th>Harga Beli</th><th>Harga Jual</th><th>Supplier</th>
</tr>
<?php while($o = $obat->fetch_assoc()): ?>
<tr>
  <td><?= $o['kode'] ?></td>
  <td><?= $o['nama'] ?></td>
  <td><?= $o['stok'] ?></td>
  <td><?= number_format($o['harga_beli']) ?></td>
  <td><?= number_format($o['harga_jual']) ?></td>
  <td><?= $o['supplier'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
