<?php
require "../config.php";

// Ambil obat untuk select
$obat = $conn->query("SELECT kode,nama,harga_jual,stok FROM obat ORDER BY nama");

// Jika tombol simpan ditekan
if(isset($_POST['simpan'])){
    $tanggal = date('Y-m-d H:i:s');
    $total = 0;

    foreach($_POST['qty'] as $kode => $qty){
        if($qty > 0){
            $harga = $_POST['harga'][$kode];
            $total += $qty * $harga;
        }
    }

    // Simpan transaksi
    $conn->query("INSERT INTO transaksi (tanggal,total) VALUES ('$tanggal','$total')");
    $transaksi_id = $conn->insert_id;

    // Simpan detail & update stok
    foreach($_POST['qty'] as $kode => $qty){
        if($qty > 0){
            $harga = $_POST['harga'][$kode];
            $subtotal = $qty * $harga;

            $conn->query("INSERT INTO transaksi_detail (transaksi_id,obat_kode,qty,harga,subtotal)
                          VALUES ($transaksi_id,'$kode',$qty,$harga,$subtotal)");

            // Update stok
            $conn->query("UPDATE obat SET stok = stok - $qty WHERE kode='$kode'");
        }
    }

    header("Location: list.php");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Transaksi Baru</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h1>Transaksi Penjualan</h1>

<form method="post">
<table class="table table-bordered">
<tr><th>Nama Obat</th><th>Harga</th><th>Stok</th><th>Qty</th></tr>

<?php while($o = $obat->fetch_assoc()): ?>
<tr>
  <td><?= $o['nama'] ?></td>
  <td><?= $o['harga_jual'] ?></td>
  <td><?= $o['stok'] ?></td>
  <td>
    <input type="number" name="qty[<?= $o['kode'] ?>]" value="0" min="0" max="<?= $o['stok'] ?>" class="form-control" style="width:80px;">
    <input type="hidden" name="harga[<?= $o['kode'] ?>]" value="<?= $o['harga_jual'] ?>">
  </td>
</tr>
<?php endwhile; ?>
</table>

<button name="simpan" class="btn btn-success">Simpan Transaksi</button>
<a href="list.php" class="btn btn-secondary">Batal</a>

</form>
</body>
</html>
