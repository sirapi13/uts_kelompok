<?php
// kalau ada login nanti bisa ditambah session cek disini
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard Apotek</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f6f8fc;
}
.card-menu {
    text-align:center;
    padding:25px;
    border-radius:14px;
    transition:0.3s;
}
.card-menu:hover {
    transform:scale(1.05);
    background:#e8efff;
    cursor:pointer;
}
.card-menu i {
    font-size:40px;
    margin-bottom:10px;
    color:#3366ff;
}
a {
    text-decoration:none;
    color:inherit;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="container py-5">

<h2 class="text-center mb-5"> Dashboard Sistem Apotek</h2>

<div class="row g-4">

    <div class="col-md-3">
      <a href="obat/list.php">
      <div class="card card-menu">
        <i class="fa-solid fa-pills"></i>
        <h5>Data Obat</h5>
      </div>
      </a>
    </div>

    <div class="col-md-3">
      <a href="supplier/list.php">
      <div class="card card-menu">
        <i class="fa-solid fa-truck"></i>
        <h5>Data Supplier</h5>
      </div>
      </a>
    </div>

    <div class="col-md-3">
      <a href="pembeli/list.php">
      <div class="card card-menu">
        <i class="fa-solid fa-user"></i>
        <h5>Data Pembeli</h5>
      </div>
      </a>
    </div>

    <div class="col-md-3">
      <a href="transaksi/list.php">
      <div class="card card-menu">
        <i class="fa-solid fa-cart-shopping"></i>
        <h5>Transaksi</h5>
      </div>
      </a>
    </div>

</div>

<!-- BARIS 2 -->
<div class="row g-4 mt-2">

    <div class="col-md-3">
      <a href="laporan/stok.php">
      <div class="card card-menu">
        <i class="fa-solid fa-boxes-stacked"></i>
        <h5>Laporan Stok</h5>
      </div>
      </a>
    </div>

    <div class="col-md-3">
      <a href="laporan/penjualan.php">
      <div class="card card-menu">
        <i class="fa-solid fa-chart-line"></i>
        <h5>Laporan Penjualan</h5>
      </div>
      </a>
    </div>

</div>
