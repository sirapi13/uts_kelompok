<?php
require "../config.php";
require "../fpdf/fpdf.php";

$id = $_GET['id'];

// Ambil transaksi
$t = $conn->query("SELECT * FROM transaksi WHERE id=$id")->fetch_assoc();

$d = $conn->query("
    SELECT td.*, obat.nama 
    FROM transaksi_detail td
    JOIN obat ON td.obat_id = obat.id
    WHERE td.transaksi_id = $id
");

// Cek kalau query gagal
if(!$d){
    die("QUERY ERROR: " . $conn->error);
}

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,7,'APOTEK SEHAT SELALU',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'Jl. Contoh Alamat Apotek - Telp 0812-3456-7890',0,1,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','',10);
$pdf->Cell(30,5,'No Nota',0,0);
$pdf->Cell(5,5,':',0,0);
$pdf->Cell(50,5,$t['id'],0,1);

$pdf->Cell(30,5,'Tanggal',0,0);
$pdf->Cell(5,5,':',0,0);
$pdf->Cell(50,5,$t['tanggal'],0,1);
$pdf->Ln(3);

// Header tabel
$pdf->SetFont('Arial','B',10);
$pdf->Cell(80,7,'Nama Obat',1,0,'C');
$pdf->Cell(20,7,'Qty',1,0,'C');
$pdf->Cell(40,7,'Harga',1,0,'C');
$pdf->Cell(50,7,'Subtotal',1,1,'C');

$pdf->SetFont('Arial','',10);

// Isi tabel
$total = 0;
while($row = $d->fetch_assoc()){
    $pdf->Cell(80,6,$row['nama'],1,0);
    $pdf->Cell(20,6,$row['qty'],1,0,'C');
    $pdf->Cell(40,6,number_format($row['harga']),1,0,'R');
    $pdf->Cell(50,6,number_format($row['subtotal']),1,1,'R');
    $total += $row['subtotal'];
}

// Total
$pdf->SetFont('Arial','B',11);
$pdf->Cell(140,8,'TOTAL',1,0,'R');
$pdf->Cell(50,8,'Rp '.number_format($total),1,1,'R');

$pdf->Ln(6);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(190,6,'Terima Kasih & Semoga Lekas Sembuh :)',0,1,'C');

$pdf->Output();
