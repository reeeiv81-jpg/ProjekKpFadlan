<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_fast.php");
    exit;
}
include 'koneksi.php';

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pengaturan_libur WHERE id='$id'");
    header("Location: admin_libur.php");
}

// Proses Tambah
if (isset($_POST['tambah'])) {
    $tgl = $_POST['tanggal'];
    $mulai = !empty($_POST['jam_mulai']) ? $_POST['jam_mulai'] : null;
    $selesai = !empty($_POST['jam_selesai']) ? $_POST['jam_selesai'] : null;
    $ket = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $val_mulai = $mulai ? "'$mulai'" : "NULL";
    $val_selesai = $selesai ? "'$selesai'" : "NULL";

    $q = "INSERT INTO pengaturan_libur (tanggal, jam_mulai, jam_selesai, keterangan) 
          VALUES ('$tgl', $val_mulai, $val_selesai, '$ket')";
    mysqli_query($koneksi, $q);
    header("Location: admin_libur.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengaturan Libur - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; padding-top: 50px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>⚙️ Pengaturan Jadwal Tutup/Libur</h3>
                <a href="admin.php" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Tambah Jadwal Baru</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Mulai (Opt)</label>
                            <input type="time" name="jam_mulai" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Selesai (Opt)</label>
                            <input type="time" name="jam_selesai" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Libur Nasional" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button>
                        </div>
                    </form>
                    <small class="text-muted mt-2 d-block">* Kosongkan jam jika bengkel tutup seharian penuh.</small>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($koneksi, "SELECT * FROM pengaturan_libur ORDER BY tanggal DESC");
                            if ($res) :
                            while($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= ($row['jam_mulai']) ? $row['jam_mulai']." - ".$row['jam_selesai'] : '<span class="badge bg-danger">Tutup Seharian</span>' ?></td>
                                <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                <td>
                                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>