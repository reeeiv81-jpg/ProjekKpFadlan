<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$booking_id = $_POST['booking_id'];
$nama = $_POST['nama'];
$rating = $_POST['rating'];
$komentar = $_POST['komentar'];

// Validasi
if (empty($booking_id) || empty($nama) || empty($rating)) {
    die("Data tidak lengkap!");
}

if ($rating < 1 || $rating > 5) {
    die("Rating tidak valid!");
}

// Cek apakah booking milik user dan statusnya selesai
$query = "SELECT * FROM booking WHERE id='$booking_id' AND nama='$nama' AND status='Selesai'";
$result = mysqli_query($koneksi, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    die("Data booking tidak valid!");
}

// Cek apakah sudah pernah rating
$cek_rating = mysqli_query($koneksi, "SELECT * FROM rating WHERE booking_id='$booking_id'");
if (mysqli_num_rows($cek_rating) > 0) {
    die("Anda sudah memberikan rating untuk booking ini!");
}

// Simpan rating
$komentar = mysqli_real_escape_string($koneksi, $komentar);
$insert_query = "INSERT INTO rating (booking_id, nama, rating, komentar) VALUES ('$booking_id', '$nama', '$rating', '$komentar')";

if (mysqli_query($koneksi, $insert_query)) {
    // Update booking untuk menandai sudah diminta rating
    mysqli_query($koneksi, "UPDATE booking SET rating_requested=1 WHERE id='$booking_id'");
    
    // Redirect ke halaman user dengan pesan sukses
    header("Location: user_fast.php?pesan=rating_sukses#riwayat");
    exit;
} else {
    die("Gagal menyimpan rating: " . mysqli_error($koneksi));
}
?>
