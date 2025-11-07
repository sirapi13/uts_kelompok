<?php
require "../config.php";

$tgl_awal  = isset($_GET['awal']) ? $_GET['awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['akhir']) ? $_GET['akhir'] : date('Y-m-d');

$sql = "SELECT t.id, t.tanggal, t.total
        FROM transaksi t
        WHERE DATE(t.tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY t.tanggal";

$data = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>Laporan Penjualan</h2>

<form method="get" class="row g-3 mb-3">
  <div class="col-auto">
    <label>Dari</label>
    <input type="date" name="awal" value="<?= $tgl_awal ?>" class="form-control">
  </div>
  <div class="col-auto">
    <label>Sampai</label>
    <input type="date" name="akhir" value="<?= $tgl_akhir ?>" class="form-control">
  </div>
  <div class="col-auto" style="margin-top:32px;">
    <button class="btn btn-primary">Tampilkan</button>
  </div>
  <div class="col-auto" style="margin-top:32px;">
    <a href="penjualan-print.php?awal=<?= $tgl_awal ?>&akhir=<?= $tgl_akhir ?>" target="_blank" class="btn btn-success">
        Cetak PDF
    </a>
  </div>
</form>

<table class="table table-bordered table-striped">
<tr>
  <th>ID</th><th>Tanggal</th><th>Total</th>
</tr>

<?php 
$total_omzet = 0;
while($t = $data->fetch_assoc()): 
$total_omzet += $t['total'];
?>
<tr>
  <td><?= $t['id'] ?></td>
  <td><?= $t['tanggal'] ?></td>
  <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>

<tr>
  <th colspan="2" class="text-end">Total Omzet</th>
  <th>Rp <?= number_format($total_omzet,0,',','.') ?></th>
</tr>

</table>

<a href="../index.php" class="btn btn-secondary">Kembali</a>

</body>
</html>
