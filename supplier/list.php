<?php
require "../config.php";
$supplier = $conn->query("SELECT * FROM supplier ORDER BY nama");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Data Supplier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Data Supplier</h2>
<a href="add.php" class="btn btn-primary mb-3">Tambah Supplier</a>
<a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>

<table class="table table-bordered table-striped">
<tr>
  <th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th>
</tr>
<?php while($s = $supplier->fetch_assoc()): ?>
<tr>
  <td><?= $s['nama'] ?></td>
  <td><?= $s['alamat'] ?></td>
  <td><?= $s['telepon'] ?></td>
  <td width="150">
    <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
    <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
