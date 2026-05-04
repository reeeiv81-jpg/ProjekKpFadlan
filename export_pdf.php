<?php
require __DIR__ . '/dompdf/autoload.inc.php';
require 'koneksi.php';

use Dompdf\Dompdf;

// Ambil semua data booking (sama seperti export_excel.php)
$result = mysqli_query($koneksi, "SELECT * FROM booking");

$html = '<h3 style="text-align:center;">Laporan Booking Bengkel</h3>';
$html .= '<p>Tanggal cetak: ' . date('Y-m-d H:i') . '</p>';
$html .= '<table border="1" cellspacing="0" cellpadding="4" width="100%">';
$html .= '<thead><tr>';
$html .= '<th style="width:40px;">No</th>';
$html .= '<th>Nama</th>';
$html .= '<th>Nomor HP</th>';
$html .= '<th>Tanggal</th>';
$html .= '<th>Layanan</th>';
$html .= '<th>Status</th>';
$html .= '</tr></thead><tbody>';

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>';
    $html .= '<td align="center">' . $no++ . '</td>';
    $html .= '<td>' . htmlspecialchars($row['nama']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['no_hp']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['tanggal']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['layanan']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['status']) . '</td>';
    $html .= '</tr>';
}

$html .= '</tbody></table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$dompdf->stream('booking_' . date('Y-m-d') . '.pdf', [
    'Attachment' => true,
]);
exit;
