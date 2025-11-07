<?php
require "../config.php";
$id = $_GET['id'];

$data = $conn->query("SELECT * FROM supplier WHERE id=$id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD']=="POST"){
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $telepon = $_POST['telepon'];

  $conn->query("UPDATE supplier SET nama='$nama', alamat='$alamat', telepon='$telepon' WHERE id=$id");
  header("Location: list.php");
  exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Supplier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Edit Supplier</h2>
<form method="post">
  <div class="mb-3"><label>Nama</label><input class="form-control" name="nama" value="<?= $data['nama'] ?>" required></div>
  <div class="mb-3"><label>Alamat</label><textarea class="form-control" name="alamat"><?= $data['alamat'] ?></textarea></div>
  <div class="mb-3"><label>Telepon</label><input class="form-control" name="telepon" value="<?= $data['telepon'] ?>"></div>
  <button class="btn btn-success">Update</button>
  <a href="list.php" class="btn btn-secondary">Batal</a>
</form>

</body>
</html>
