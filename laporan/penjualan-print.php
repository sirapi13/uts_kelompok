<?php
require "../config.php";
require "../fpdf/fpdf.php";

$tgl_awal  = $_GET['awal'];
$tgl_akhir = $_GET['akhir'];

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,7,'LAPORAN PENJUALAN',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,6,"Periode: $tgl_awal s/d $tgl_akhir",0,1,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(30,8,'ID',1);
$pdf->Cell(80,8,'Tanggal',1);
$pdf->Cell(80,8,'Total',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
$total_omzet = 0;

$sql = "SELECT t.id, t.tanggal, t.total
        FROM transaksi t
        WHERE DATE(t.tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY t.tanggal";
$q = $conn->query($sql);

while($row = $q->fetch_assoc()){
    $pdf->Cell(30,8,$row['id'],1);
    $pdf->Cell(80,8,$row['tanggal'],1);
    $pdf->Cell(80,8,'Rp '.number_format($row['total'],0,',','.'),1);
    $pdf->Ln();
    $total_omzet += $row['total'];
}

$pdf->SetFont('Arial','B',10);
$pdf->Cell(110,8,'TOTAL OMZET',1);
$pdf->Cell(80,8,'Rp '.number_format($total_omzet,0,',','.'),1);

$pdf->Output();
