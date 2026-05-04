<?php
session_start();
include "koneksi.php";

// Menambahkan kolom is_deleted jika belum ada
$cekKolom = $koneksi->query("SHOW COLUMNS FROM booking LIKE 'is_deleted'");
if ($cekKolom->num_rows == 0) {
    $koneksi->query("ALTER TABLE booking ADD COLUMN is_deleted TINYINT(1) DEFAULT 0");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menandai data booking sebagai terhapus
    $query = "UPDATE booking SET is_deleted=1 WHERE id='$id'";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus!'); window.location='admin.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location='admin.php';</script>";
}
?>

<?php
// Tampilkan semua booking user, tanpa filter is_deleted
$result = $koneksi->query("SELECT * FROM booking WHERE nama='$nama' ORDER BY tanggal DESC");
?>
