<?php
require "../config.php";
$res = $conn->query("SELECT * FROM transaksi ORDER BY id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Data Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h1>Data Transaksi Penjualan</h1>
<a href="create.php" class="btn btn-primary mb-3">Transaksi Baru</a>

<table class="table table-bordered">
<tr><th>ID</th><th>Tanggal</th><th>Total</th></tr>
<?php while($t = $res->fetch_assoc()): ?>
<tr>
  <td><?= $t['id'] ?></td>
  <td><?= $t['tanggal'] ?></td>
  <td><?= number_format($t['total']) ?></td>
  <td>
  <a href="nota.php?id=<?= $t['id'] ?>" class="btn btn-info btn-sm">Nota</a>
  <a href="nota-pdf.php?id=<?= $t['id'] ?>" target="_blank" class="btn btn-danger btn-sm">PDF</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body></html>
