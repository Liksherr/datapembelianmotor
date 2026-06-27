<?php
require_once 'config/database.php';
require_once 'config/functions.php';
cekLogin();

// Include FPDF
require_once __DIR__ . '/vendor/autoload.php';

// Custom PDF class with header and footer
class MotorPDF extends FPDF
{
    // Rounded rectangle
    function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m', ($x+$r)*$k, ($hp-$y)*$k));
        $xc = $x+$w-$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-$y)*$k));
        $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);
        $xc = $x+$w-$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l', ($x+$w)*$k, ($hp-$yc)*$k));
        $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x+$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-($y+$h))*$k));
        $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);
        $xc = $x+$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $x*$k, ($hp-$yc)*$k));
        $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
    }

    // Header
    function Header()
    {
        // Background header
        $this->SetFillColor(15, 23, 42);
        $this->Rect(0, 0, 210, 35, 'F');
        
        // Accent line
        $this->SetFillColor(99, 102, 241);
        $this->Rect(0, 35, 210, 2, 'F');
        
        // Title
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(10, 8);
        $this->Cell(0, 10, 'LAPORAN DATA PEMBELIAN MOTOR', 0, 1, 'C');
        
        // Subtitle
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(148, 163, 184);
        $this->Cell(0, 6, 'Motor Purchase Management System - Dicetak: ' . date('d/m/Y H:i'), 0, 1, 'C');
        
        $this->Ln(8);
    }
    
    // Footer
    function Footer()
    {
        $this->SetY(-20);
        
        // Footer line
        $this->SetDrawColor(99, 102, 241);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        
        $this->Ln(3);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 10, 'Data Pembelian Motor - Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
    
    // Table header
    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 7);
        $this->SetFillColor(99, 102, 241);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(79, 70, 229);
        $this->SetLineWidth(0.3);
        
        $headers = ['No', 'Kode', 'Nama Motor', 'Merk', 'Tipe', 'Warna', 'Tahun', 'Harga', 'Tgl Beli', 'Bayar'];
        $widths = [8, 22, 35, 18, 16, 20, 12, 25, 20, 14];
        
        for ($i = 0; $i < count($headers); $i++) {
            $this->Cell($widths[$i], 8, $headers[$i], 1, 0, 'C', true);
        }
        $this->Ln();
    }
    
    // Table row
    function TableRow($num, $data, $fill)
    {
        $widths = [8, 22, 35, 18, 16, 20, 12, 25, 20, 14];
        
        if ($fill) {
            $this->SetFillColor(241, 245, 249);
        } else {
            $this->SetFillColor(255, 255, 255);
        }
        
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(51, 65, 85);
        $this->SetDrawColor(226, 232, 240);
        
        $harga = 'Rp ' . number_format($data['harga'], 0, ',', '.');
        $tanggal = date('d/m/Y', strtotime($data['tanggal_pembelian']));
        
        $this->Cell($widths[0], 7, $num, 1, 0, 'C', true);
        $this->Cell($widths[1], 7, $data['kode_pembelian'], 1, 0, 'C', true);
        $this->Cell($widths[2], 7, $this->truncateText($data['nama_motor'], 22), 1, 0, 'L', true);
        $this->Cell($widths[3], 7, $data['merk'], 1, 0, 'C', true);
        $this->Cell($widths[4], 7, $data['tipe'], 1, 0, 'C', true);
        $this->Cell($widths[5], 7, $this->truncateText($data['warna'], 14), 1, 0, 'C', true);
        $this->Cell($widths[6], 7, $data['tahun_pembuatan'], 1, 0, 'C', true);
        
        // Harga bold green
        $this->SetFont('Arial', 'B', 7);
        $this->SetTextColor(16, 185, 129);
        $this->Cell($widths[7], 7, $harga, 1, 0, 'R', true);
        
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(51, 65, 85);
        $this->Cell($widths[8], 7, $tanggal, 1, 0, 'C', true);
        $this->Cell($widths[9], 7, $data['metode_pembayaran'], 1, 0, 'C', true);
        
        $this->Ln();
    }
    
    function truncateText($text, $max)
    {
        if (strlen($text) > $max) {
            return substr($text, 0, $max - 2) . '..';
        }
        return $text;
    }
}

// Fetch all data
$stmt = $conn->query("SELECT * FROM pembelian_motor ORDER BY tanggal_pembelian DESC");
$allData = $stmt->fetchAll();

// Statistics
$totalData = count($allData);
$totalHarga = array_sum(array_column($allData, 'harga'));
$totalCash = count(array_filter($allData, fn($d) => $d['metode_pembayaran'] === 'Cash'));
$totalKredit = count(array_filter($allData, fn($d) => $d['metode_pembayaran'] === 'Kredit'));

// Create PDF
$pdf = new MotorPDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(true, 25);
$pdf->AddPage();

// Summary title
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(0, 10, 'RINGKASAN DATA', 0, 1, 'L');
$pdf->SetDrawColor(99, 102, 241);
$pdf->SetLineWidth(0.8);
$pdf->Line(10, $pdf->GetY(), 60, $pdf->GetY());
$pdf->Ln(5);

// Stats boxes
$stats = [
    ['Total Pembelian', $totalData . ' unit', [99, 102, 241]],
    ['Total Nilai', 'Rp ' . number_format($totalHarga, 0, ',', '.'), [245, 158, 11]],
    ['Pembelian Cash', $totalCash . ' transaksi', [16, 185, 129]],
    ['Pembelian Kredit', $totalKredit . ' transaksi', [139, 92, 246]],
];

$boxY = $pdf->GetY();
$boxWidth = 44;

foreach ($stats as $i => $stat) {
    $x = 10 + ($i * ($boxWidth + 4));
    
    // Box background
    $pdf->SetFillColor($stat[2][0], $stat[2][1], $stat[2][2]);
    $pdf->RoundedRect($x, $boxY, $boxWidth, 25, 3, 'F');
    
    // Label
    $pdf->SetXY($x + 4, $boxY + 4);
    $pdf->SetFont('Arial', '', 8);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell($boxWidth - 8, 5, $stat[0], 0, 1);
    
    // Value
    $pdf->SetX($x + 4);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell($boxWidth - 8, 8, $stat[1], 0, 1);
}

$pdf->SetY($boxY + 30);

// Detail data title
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(0, 10, 'DETAIL DATA PEMBELIAN MOTOR', 0, 1, 'L');
$pdf->SetDrawColor(99, 102, 241);
$pdf->SetLineWidth(0.8);
$pdf->Line(10, $pdf->GetY(), 80, $pdf->GetY());
$pdf->Ln(5);

// Table
$pdf->TableHeader();

$fill = false;
$num = 1;
foreach ($allData as $row) {
    // Check if we need a new page
    if ($pdf->GetY() + 7 > 272) {
        $pdf->AddPage();
        $pdf->TableHeader();
    }
    
    $pdf->TableRow($num, $row, $fill);
    $fill = !$fill;
    $num++;
}

// Total row
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(30, 41, 59);
$pdf->SetTextColor(255, 255, 255);
$totalWidth = 8 + 22 + 35 + 18 + 16 + 20 + 12;
$pdf->Cell($totalWidth, 8, 'TOTAL KESELURUHAN', 1, 0, 'R', true);
$pdf->SetTextColor(110, 231, 183);
$pdf->Cell(25, 8, 'Rp ' . number_format($totalHarga, 0, ',', '.'), 1, 0, 'R', true);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(20 + 14, 8, $totalData . ' unit', 1, 0, 'C', true);

// Output PDF
$pdf->Output('I', 'Laporan_Pembelian_Motor_' . date('Y-m-d') . '.pdf');
exit;
