<?php
require "../config.php";
$kode = $_GET['kode'];
$conn->query("DELETE FROM obat WHERE kode='$kode'");
header("Location: list.php");
