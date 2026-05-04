<?php
include "koneksi.php";

// token dari Fonnte
$token = "5gWZSqVRNvwaqvUvTH9r";

// ambil data dari URL
$id     = $_GET['id'];
$status = $_GET['status'];

// ambil data booking
$result = mysqli_query($koneksi, "SELECT * FROM booking WHERE id='$id'");
$row    = mysqli_fetch_assoc($result);

if($row){
    $nomor = $row['nomor_hp'];
    $nama  = $row['nama'];
    $tgl   = $row['tanggal'];
    $waktu = $row['waktu'];

    // update status di database
    mysqli_query($koneksi, "UPDATE booking SET status='$status' WHERE id='$id'");

    // bikin pesan sesuai status
    if($status == "diterima"){
        $pesan = "Halo $nama, booking kamu sudah *DITERIMA*! 🚀 
Silakan datang pada tanggal *$tgl* jam *$waktu*. 
Terima kasih telah memilih bengkel kami 🙏";
    } elseif($status == "selesai"){
        $pesan = "Halo $nama, servis kendaraan kamu sudah *SELESAI*. ✅ 
Terima kasih sudah menggunakan layanan bengkel kami!";
    } else {
        $pesan = "Halo $nama, status booking kamu: $status";
    }

    // kirim pesan via Fonnte
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            "target" => $nomor,
            "message" => $pesan,
        ],
        CURLOPT_HTTPHEADER => [
            "Authorization: $token"
        ],
    ]);
    $response = curl_exec($curl);
    curl_close($curl);

    // untuk debug, cek respon dari fonnte
    // kalau udah jalan bisa dihapus echo 
    echo "<pre>";
    var_dump($response);
    echo "</pre>";

    // redirect balik ke halaman admin
    header("Location: admin.php");
    exit;
} else {
    echo "Data booking tidak ditemukan!";
}
