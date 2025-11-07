<?php
require "../config.php";
$kode = $_GET['kode'];
$data = $conn->query("SELECT * FROM obat WHERE kode='$kode'");
$obat = $data->fetch_assoc();

$suppliers = $conn->query("SELECT id,nama FROM supplier ORDER BY nama");

if(isset($_POST['update'])){
  $nama = $_POST['nama'];
  $stok = $_POST['stok'];
  $harga_beli = $_POST['harga_beli'];
  $harga_jual = $_POST['harga_jual'];
  $supplier_id = $_POST['supplier_id'] ?: "NULL";

  $conn->query("UPDATE obat SET
      nama='$nama',stok='$stok',harga_beli='$harga_beli',harga_jual='$harga_jual',supplier_id=$supplier_id
      WHERE kode='$kode'");
  header("Location: list.php");
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="container py-4">

<h1>Edit Obat</h1>
<form method="post">
  <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" value="<?= $obat['nama'] ?>"></div>
  <div class="mb-3"><label>Stok</label><input name="stok" type="number" class="form-control" value="<?= $obat['stok'] ?>"></div>
  <div class="mb-3"><label>Harga Beli</label><input name="harga_beli" class="form-control" value="<?= $obat['harga_beli'] ?>"></div>
  <div class="mb-3"><label>Harga Jual</label><input name="harga_jual" class="form-control" value="<?= $obat['harga_jual'] ?>"></div>
  <div class="mb-3"><label>Supplier</label>
    <select name="supplier_id" class="form-control">
      <option value="">-- Pilih --</option>
      <?php while($s = $suppliers->fetch_assoc()): ?>
      <option value="<?= $s['id'] ?>" <?= $s['id']==$obat['supplier_id'] ? "selected" : "" ?>><?= $s['nama'] ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <button name="update" class="btn btn-primary">Update</button>
  <a href="list.php" class="btn btn-secondary">Kembali</a>
</form>
</body></html>
