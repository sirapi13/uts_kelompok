<?php
require "../config.php";

if($_SERVER['REQUEST_METHOD']=="POST"){
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $telepon = $_POST['telepon'];

  $conn->query("INSERT INTO supplier(nama,alamat,telepon) VALUES('$nama','$alamat','$telepon')");
  header("Location: list.php");
  exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tambah Supplier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Tambah Supplier</h2>
<form method="post">
  <div class="mb-3"><label>Nama</label><input class="form-control" name="nama" required></div>
  <div class="mb-3"><label>Alamat</label><textarea class="form-control" name="alamat"></textarea></div>
  <div class="mb-3"><label>Telepon</label><input class="form-control" name="telepon"></div>
  <button class="btn btn-success">Simpan</button>
  <a href="list.php" class="btn btn-secondary">Batal</a>
</form>

</body>
</html>
