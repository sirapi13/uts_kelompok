<?php
require "../config.php";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $stok = $_POST['stok'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $supplier_id = $_POST['supplier_id'] ?: NULL;

    $stmt = $conn->prepare("INSERT INTO obat (kode,nama,stok,harga_beli,harga_jual,supplier_id) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssiddi", $kode, $nama, $stok, $harga_beli, $harga_jual, $supplier_id);

    if ($stmt->execute()) {
        header("Location: list.php");
        exit;
    } else $errors[] = $conn->error;
}

$suppliers = $conn->query("SELECT id,nama FROM supplier ORDER BY nama");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Tambah Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="container py-4">

<h1>Tambah Obat</h1>
<?php foreach($errors as $e): ?>
<div class="alert alert-danger"><?= $e ?></div>
<?php endforeach; ?>

<form method="post">
  <div class="mb-3"><label>Kode</label><input name="kode" class="form-control" required></div>
  <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required></div>
  <div class="mb-3"><label>Stok</label><input name="stok" type="number" class="form-control"></div>
  <div class="mb-3"><label>Harga Beli</label><input name="harga_beli" type="number" class="form-control"></div>
  <div class="mb-3"><label>Harga Jual</label><input name="harga_jual" type="number" class="form-control"></div>
  <div class="mb-3"><label>Supplier</label>
    <select name="supplier_id" class="form-control">
      <option value="">-- Pilih --</option>
      <?php while($s = $suppliers->fetch_assoc()): ?>
      <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <button class="btn btn-success">Simpan</button>
  <a href="list.php" class="btn btn-secondary">Batal</a>
</form>
</body></html>
