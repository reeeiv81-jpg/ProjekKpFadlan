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

// Query data booking berdasarkan ID
$result = mysqli_query($koneksi, "SELECT * FROM booking WHERE id='$id'");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">
    <h2>Detail Booking</h2>
    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <td><?= $data['nama'] ?></td>
        </tr>
        <tr>
            <th>Nomor HP</th>
            <td><?= $data['no_hp'] ?></td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td><?= $data['tanggal'] ?></td>
        </tr>
        <tr>
            <th>Layanan</th>
            <td><?= $data['layanan'] ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= $data['status'] ?></td>
        </tr>
    </table>
    <a href="admin.php" class="btn btn-secondary">Kembali</a>
</body>

</html>