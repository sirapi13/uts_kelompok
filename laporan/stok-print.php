<?php
require "../config.php";
require "../fpdf/fpdf.php";

$pdf = new FPDF('L','mm','A4'); // L = landscape
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'LAPORAN STOK OBAT',0,1,'C');
$pdf->Ln(2);

$pdf->SetFont('Arial','B',9);
$pdf->Cell(25,8,'Kode',1);
$pdf->Cell(80,8,'Nama Obat',1);
$pdf->Cell(20,8,'Stok',1);
$pdf->Cell(35,8,'Harga Beli',1);
$pdf->Cell(35,8,'Harga Jual',1);
$pdf->Cell(60,8,'Supplier',1);
$pdf->Ln();

$pdf->SetFont('Arial','',9);
$q = $conn->query("SELECT o.kode,o.nama,o.stok,o.harga_beli,o.harga_jual,s.nama AS supplier 
                   FROM obat o
                   LEFT JOIN supplier s ON o.supplier_id=s.id
                   ORDER BY o.nama");
while($row = $q->fetch_assoc()){
    $pdf->Cell(25,8,$row['kode'],1);
    $pdf->Cell(80,8,$row['nama'],1);
    $pdf->Cell(20,8,$row['stok'],1);
    $pdf->Cell(35,8,'Rp '.number_format($row['harga_beli'],0,',','.'),1);
    $pdf->Cell(35,8,'Rp '.number_format($row['harga_jual'],0,',','.'),1);
    $pdf->Cell(60,8,$row['supplier'],1);
    $pdf->Ln();
}

$pdf->Output();
