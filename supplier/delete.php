<?php
require "../config.php";
$id = $_GET['id'];
$conn->query("DELETE FROM supplier WHERE id=$id");
header("Location: list.php");
