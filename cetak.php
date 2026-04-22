<?php
include 'config.php';
require('fpdf/fpdf.php');

$id = $_GET['id'];

// Ambil data lengkap
$query = mysqli_query($conn, "
    SELECT booking.*, kereta.nama_kereta, kereta.asal, kereta.tujuan, kereta.jam_berangkat 
    FROM booking 
    JOIN kereta ON booking.kereta_id = kereta.id 
    WHERE booking.id='$id'
");
$data = mysqli_fetch_assoc($query);

// Inisialisasi PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// --- 1. HEADER (Bersih Tanpa Logo) ---
$pdf->SetFont('Arial', 'B', 20);
$pdf->SetTextColor(33, 37, 41); 
$pdf->Cell(0, 15, 'E-TICKET KERETA API', 0, 1, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(100);
$pdf->Cell(0, 5, 'Dokumen ini adalah bukti resmi pemesanan tiket kereta api Anda.', 0, 1, 'L');
$pdf->Ln(5);
$pdf->Line(10, 35, 200, 35); // Garis pemisah header
$pdf->Ln(10);

// --- 2. INFORMASI PENUMPANG ---
$pdf->SetTextColor(0); 
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(245, 245, 245);
$pdf->Cell(0, 8, '  INFORMASI PENUMPANG', 0, 1, 'L', true);
$pdf->Ln(3);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 8, 'Nama Penumpang', 0, 0); 
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, ': '.strtoupper($data['nama_penumpang']), 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 8, 'Kode Booking', 0, 0);    
$pdf->SetFont('Arial', 'B', 14); 
$pdf->Cell(0, 8, ': '.$data['kode_tiket'], 0, 1);
$pdf->Ln(8);

// --- 3. DETAIL PERJALANAN ---
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, '  DETAIL PERJALANAN', 0, 1, 'L', true);
$pdf->Ln(3);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 7, 'Nama Kereta', 0, 0);    $pdf->Cell(0, 7, ': '.$data['nama_kereta'], 0, 1);
$pdf->Cell(50, 7, 'Rute Perjalanan', 0, 0); $pdf->Cell(0, 7, ': '.$data['asal'].' ke '.$data['tujuan'], 0, 1);
$pdf->Cell(50, 7, 'Waktu Keberangkatan', 0, 0);  
$pdf->SetFont('Arial', 'B', 11); 
$pdf->Cell(0, 7, ': '.$data['jam_berangkat'], 0, 1);
$pdf->Ln(8);

// --- 4. STATUS PEMBAYARAN ---
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, '  RINCIAN BIAYA', 0, 1, 'L', true);
$pdf->Ln(3);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 7, 'Status', 0, 0);          $pdf->Cell(0, 7, ': LUNAS', 0, 1);
$pdf->Cell(50, 7, 'Total Bayar', 0, 0);    
$pdf->SetFont('Arial', 'B', 12); 
$pdf->SetTextColor(44, 90, 160); // Biru profesional
$pdf->Cell(0, 7, ': Rp '.number_format($data['total_harga']), 0, 1);

// --- 5. FOOTER (Hanya Teks Verifikasi) ---
$pdf->SetTextColor(0);
$pdf->SetY(200);
$pdf->Line(10, 200, 200, 200); // Garis bawah
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 5, 'KODE VERIFIKASI SISTEM:', 0, 1);
$pdf->SetFont('Courier', 'B', 14);
$pdf->Cell(70, 12, ' * ' . $data['kode_tiket'] . ' * ', 1, 1, 'C'); 

$pdf->Ln(5);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(120);
$pdf->MultiCell(0, 4, "Catatan Penting:\n- Tunjukkan e-ticket ini kepada petugas boarding di stasiun.\n- Wajib membawa dokumen identitas diri yang sah.\n- Periksa kembali jadwal keberangkatan Anda agar tidak tertinggal.", 0, 'L');

$pdf->Output('I', 'Ticket_Official_'.$data['kode_tiket'].'.pdf');
?>