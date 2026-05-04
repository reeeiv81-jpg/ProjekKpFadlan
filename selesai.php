<?php
session_start();
include 'koneksi.php';
include 'fonnte.php';
// Ambil ID
$id = $_GET['id'];

// Ambil data booking sebelum dihapus
$result = mysqli_query($koneksi, "SELECT * FROM booking WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if ($data) {
    $nama = $data['nama'];
    $no_hp = $data['no_hp'];
    $layanan = $data['layanan'];
    $tanggal = $data['tanggal'];

    // Kirim pesan WA via Fonnte API
    $token = "5gWZSqVRNvwaqvUvTH9r"; // ganti dengan tokenmu
    $pesan = "Halo $nama, booking layanan *$layanan* pada tanggal $tanggal sudah *SELESAI*. Terima kasih telah menggunakan layanan bengkel kami 🙏";

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'target' => $no_hp,
            'message' => $pesan,
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
        ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);

    // Update status jadi Selesai dan pastikan kolom rating_requested siap
    mysqli_query($koneksi, "UPDATE booking SET status='Selesai' WHERE id='$id'");

    // Jika request via AJAX (dari admin.php), jangan redirect header
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'success']);
    } else {
        // Balik ke halaman admin jika akses manual
        header("Location: admin.php?pesan=selesai");
        exit;
    }
} else {
    echo "Data booking tidak ditemukan!";
}
