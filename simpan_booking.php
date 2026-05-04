
<?php
session_start();

// Admin tidak boleh membuat booking dari sini
if (!isset($_SESSION['nama']) || $_SESSION['role'] !== 'user') {
    echo "<script>
            alert('Gunakan akun User untuk melakukan booking!');
            window.location='login_fast.php';
          </script>";
    exit;
}

include "koneksi.php";

// Ambil data dari form
$nama = $_SESSION['nama'];
$no_hp = $_SESSION['no_hp']; // Pastikan session ini sudah di-set saat login/registrasi
$tanggal = $_POST['tanggal'];
$waktu = $_POST['waktu'];
// Jika user memilih lebih dari satu layanan, ubah array menjadi string dipisah koma
$layananArray = isset($_POST['layanan']) ? (array)$_POST['layanan'] : [];
$layanan = implode(', ', $layananArray);

// Simpan ke database
mysqli_query($koneksi, "INSERT INTO booking (nama, tanggal, waktu, layanan, no_hp, status) 
                        VALUES ('$nama', '$tanggal', '$waktu', '$layanan', '$no_hp', 'Menunggu')");

// Setelah booking tersimpan, langsung redirect tanpa alert.
echo "<script>
        window.location='user_fast.php';
      </script>";

?>