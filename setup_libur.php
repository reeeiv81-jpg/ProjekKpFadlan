<?php
include 'koneksi.php';

// Buat tabel pengaturan_libur
$query = "CREATE TABLE IF NOT EXISTS pengaturan_libur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jam_mulai TIME NULL,
    jam_selesai TIME NULL,
    keterangan VARCHAR(255)
);";

if (mysqli_query($koneksi, $query)) {
    echo "Tabel pengaturan_libur berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel: " . mysqli_error($koneksi) . "<br>";
}

echo "Setup libur selesai! <a href='admin.php'>Kembali ke Dashboard</a>";
?>