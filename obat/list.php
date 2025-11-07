<?php
require "../config.php";
$query = "SELECT obat.*, supplier.nama AS nama_supplier
          FROM obat
          LEFT JOIN supplier ON obat.supplier_id = supplier.id
          ORDER BY obat.kode";
$result = $conn->query($query);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Data Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<h1>Data Obat</h1>
<a href="create.php" class="btn btn-primary mb-3">Tambah Obat</a>
<table class="table table-bordered">
<tr>
  <th>Kode</th><th>Nama</th><th>Stok</th><th>Harga Beli</th><th>Harga Jual</th><th>Supplier</th><th>Aksi</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['kode'] ?></td>
  <td><?= $row['nama'] ?></td>
  <td><?= $row['stok'] ?></td>
  <td><?= $row['harga_beli'] ?></td>
  <td><?= $row['harga_jual'] ?></td>
  <td><?= $row['nama_supplier'] ?: '-' ?></td>
  <td>
    <a href="edit.php?kode=<?= $row['kode'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="delete.php?kode=<?= $row['kode'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
