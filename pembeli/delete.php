<?php
require "../config.php";
$id = $_GET['id'];
$conn->query("DELETE FROM pembeli WHERE id=$id");
header("Location: list.php");
