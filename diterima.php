<?php
session_start();
include 'koneksi.php';

// Ambil ID
$id = $_GET['id'];

// Ambil data booking
$result = mysqli_query($koneksi, "SELECT * FROM booking WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if ($data) {
    $nama = $data['nama'];
    $no_hp = $data['no_hp'];
    $layanan = $data['layanan'];
    $tanggal = $data['tanggal'];

    // Pesan WhatsApp
    $pesan = "Halo $nama 👋, booking layanan *$layanan* kamu pada tanggal *$tanggal* sudah *DITERIMA*. 
Silakan datang sesuai jadwal yang sudah kamu tentukan. 
Terima kasih atas kepercayaanmu kepada bengkel kami 🙏";

    // Kirim WA via Fonnte
    $token = "yebrrkWqq5s7q8wLnjyr9bjDUk6ue3NZYLnnsssWMirba"; // ganti tokenmu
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

    // Update status jadi Diterima
    mysqli_query($koneksi, "UPDATE booking SET status='Diterima' WHERE id='$id'");

    // Balik ke admin
    header("Location: admin.php?pesan=diterima");
    exit;
} else {
    echo "Data booking tidak ditemukan!";
}
