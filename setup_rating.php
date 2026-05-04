<?php
include 'koneksi.php';

// Buat tabel rating
$query = "CREATE TABLE IF NOT EXISTS rating (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    komentar TEXT,
    tanggal_rating TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES booking(id) ON DELETE CASCADE
)";

if (mysqli_query($koneksi, $query)) {
    echo "Tabel rating berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel rating: " . mysqli_error($koneksi) . "<br>";
}

// Tambah kolom rating_requested di tabel booking
$query2 = "ALTER TABLE booking ADD COLUMN rating_requested TINYINT(1) DEFAULT 0";
$result = mysqli_query($koneksi, $query2);

if ($result) {
    echo "Kolom rating_requested berhasil ditambahkan ke tabel booking.<br>";
} else {
    // Cek apakah error karena kolom sudah ada
    if (strpos(mysqli_error($koneksi), "Duplicate column name") !== false) {
        echo "Kolom rating_requested sudah ada di tabel booking.<br>";
    } else {
        echo "Error menambah kolom rating_requested: " . mysqli_error($koneksi) . "<br>";
    }
}

echo "Setup rating selesai!";
?>
