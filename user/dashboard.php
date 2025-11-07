<?php
require "../config.php";
require "../auth.php";

if($_SESSION['user']['role'] != 'pembeli'){
   die("Akses ditolak!");
}

$id = $_SESSION['user']['pembeli_id'];
$p = $conn->query("SELECT * FROM pembeli WHERE id=$id")->fetch_assoc();
?>
<!doctype html>
<html>
<head>
<title>Dashboard Pembeli</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h3>Halo, <?= $p['nama'] ?></h3>
<hr>

<a href="../user/belanja.php" class="btn btn-primary mb-2">Belanja Obat</a>
<a href="../logout.php" class="btn btn-danger mb-2">Logout</a>

</body>
</html>
