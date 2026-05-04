<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_fast.php");
    exit;
}

include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data booking berdasarkan ID
$result = mysqli_query($koneksi, "SELECT * FROM booking WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

// Kalau form disubmit
if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $no_hp   = $_POST['no_hp'];
    $tanggal = $_POST['tanggal'];
    $layanan = $_POST['layanan'];
    $status  = $_POST['status'];

    $query = "UPDATE booking 
              SET nama='$nama', no_hp='$no_hp', tanggal='$tanggal', layanan='$layanan', status='$status'
              WHERE id='$id'";

    mysqli_query($koneksi, $query);

    header("Location: admin.php"); // balik ke dashboard
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Edit Booking</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Layanan</label>
            <input type="text" name="layanan" class="form-control" value="<?= $data['layanan'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Menunggu" <?= ($data['status']=="Menunggu" ? "selected" : "") ?>>Menunggu</option>
                <option value="Diterima" <?= ($data['status']=="Diterima" ? "selected" : "") ?>>Diterima</option>
                <option value="Selesai" <?= ($data['status']=="Selesai" ? "selected" : "") ?>>Selesai</option>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="admin.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
