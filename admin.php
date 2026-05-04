<?php
session_start();

// Proteksi: Hanya admin yang boleh masuk ke halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_fast.php?pesan=bukan_admin");
    exit;
}

$koneksi = new mysqli("localhost", "root", "", "booking_bengkel");

// Ambil filter tanggal jika ada
$dari = isset($_GET['dari']) ? $_GET['dari'] : '';
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';

// Build date filter (dipakai kedua query)
$dateFilter = '';
if ($dari && $sampai) {
    // escape tanggal jika perlu
    $dariEsc = $koneksi->real_escape_string($dari);
    $sampaiEsc = $koneksi->real_escape_string($sampai);
    $dateFilter = " AND (tanggal BETWEEN '$dariEsc' AND '$sampaiEsc')";
}

// Query untuk data aktif (status != 'selesai')
$aktifQuery = "SELECT * FROM booking WHERE status != 'selesai' $dateFilter ORDER BY tanggal DESC";
$result = $koneksi->query($aktifQuery);

// Query untuk riwayat (status = 'selesai')
$riwayatQuery = "SELECT * FROM booking WHERE status = 'selesai' $dateFilter ORDER BY tanggal DESC";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin - Booking Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.admin-body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #e0e7ff 0%, #a5b4fc 100%);
            color: #0f172a;
            animation: fadeInBody .6s ease-out;
        }

        .admin-navbar {
            background: linear-gradient(90deg, #111827 0%, #1f2937 50%, #111827 100%);
            box-shadow: 0 10px 30px rgba(15, 23, 42, .4);
        }

        .admin-navbar .navbar-brand {
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            font-size: .85rem;
        }

        .admin-navbar .badge-env {
            font-size: .7rem;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .dashboard-shell {
            padding-top: 1.5rem;
            padding-bottom: 2.5rem;
            animation: slideUp .6s ease-out;
        }

        .dashboard-title {
            font-weight: 700;
            font-size: 1.6rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #1f2937;
        }

        .dashboard-subtitle {
            font-size: .9rem;
            color: #4b5563;
        }

        .stat-card {
            border-radius: 1.2rem;
            border: 1px solid rgba(191, 219, 254, .9);
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, .25);
            transform: translateY(0);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 35px rgba(79, 70, 229, .45);
        }

        .stat-card.stat-total {
            background: radial-gradient(circle at top left, #4f46e5 0%, #6366f1 40%, #e0e7ff 100%);
            color: #f9fafb;
        }

        .stat-card.stat-menunggu {
            background: radial-gradient(circle at top left, #facc15 0%, #f97316 35%, #fef9c3 100%);
            color: #111827;
        }

        .stat-card.stat-diterima {
            background: radial-gradient(circle at top left, #0ea5e9 0%, #38bdf8 40%, #e0f2fe 100%);
            color: #0f172a;
        }

        .stat-card.stat-selesai {
            background: radial-gradient(circle at top left, #22c55e 0%, #16a34a 40%, #dcfce7 100%);
            color: #f0fdf4;
        }

        .stat-label {
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: #6b7280;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
        }

        .filter-card {
            border-radius: 1rem;
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(191, 219, 254, .9);
            box-shadow: 0 8px 24px rgba(148, 163, 184, .35);
        }

        .filter-label {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: #4b5563;
        }

        .filter-card .form-control-sm {
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #111827;
        }

        .filter-card .form-control-sm:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, .35);
        }

        .btn-pill {
            border-radius: 999px;
            font-size: .8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .btn-filter-primary {
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            color: #fff;
        }

        .btn-filter-primary:hover {
            background: linear-gradient(90deg, #4f46e5 0%, #3b82f6 100%);
        }

        .btn-filter-reset {
            border-color: #9ca3af;
            color: #374151;
            background-color: #f9fafb;
        }

        .btn-filter-reset:hover {
            background-color: #e5e7eb;
            color: #111827;
        }

        .btn-export {
            background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%);
            border: none;
            color: #fff;
        }

        .btn-export:hover {
            background: linear-gradient(90deg, #16a34a 0%, #22c55e 100%);
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .09em;
            font-size: .8rem;
        }

        .nav-tabs .nav-link.active {
            background-color: transparent;
            color: #111827;
            border-bottom-color: #6366f1;
        }

        .nav-tabs {
            border-bottom-color: #cbd5f5;
        }

        .dashboard-table {
            font-size: .9rem;
            color: #111827;
            box-shadow: 0 4px 24px rgba(99, 102, 241, .18);
            border-radius: 1rem;
            overflow: hidden;
            background-color: #ffffff;
        }

        .dashboard-table thead {
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            color: #fff;
        }

        .dashboard-table thead th {
            border: none;
            text-transform: uppercase;
            letter-spacing: .09em;
            font-size: .75rem;
        }

        .dashboard-table tbody tr:nth-of-type(odd) {
            background-color: #f1f5f9;
        }

        .dashboard-table tbody tr:nth-of-type(even) {
            background-color: #ffffff;
        }

        .dashboard-table tbody tr:hover {
            background-color: #e0f2fe;
            transform: translateY(-1px);
        }

        .dashboard-table tbody tr {
            transition: background-color .2s ease, transform .2s ease;
        }

        .badge-layanan {
            background: linear-gradient(135deg, #e0f2fe 0%, #a5b4fc 50%, #818cf8 100%);
            color: #111827;
            border-radius: 999px;
            border: none;
            font-size: .75rem;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .badge-layanan:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(129, 140, 248, .45);
        }

        .status-badge {
            border-radius: 999px;
            padding: .25rem .75rem;
            font-size: .7rem;
            letter-spacing: .09em;
            text-transform: uppercase;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .status-menunggu {
            background: #fef9c3;
            color: #92400e;
        }

        .status-diterima {
            background: #e0f2fe;
            color: #075985;
        }

        .status-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .aksi-btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: .25rem; /* atur jarak antar tombol di sini */
        }

        .aksi-btn-group .btn {
            font-size: .75rem;
            transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, color .15s ease;
        }

        .aksi-btn-group .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .25);
        }

        .admin-navbar .btn {
            transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, color .15s ease;
        }

        .admin-navbar .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .35);
        }

        @keyframes fadeInBody {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(16px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body class="admin-body">

    <nav class="navbar navbar-expand-lg navbar-dark admin-navbar mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0">BOOKING BENGKEL · ADMIN</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-25 text-primary-emphasis badge-env d-none d-sm-inline">DASHBOARD</span>
                <a href="user_fast.php" class="btn btn-sm btn-outline-light btn-pill">Lihat Halaman User</a>
                <a href="admin_libur.php" class="btn btn-sm btn-warning btn-pill">⚙️ Pengaturan Libur</a>
                <a href="logout.php" class="btn btn-sm btn-light btn-pill text-dark">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard-shell">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h2 class="dashboard-title mb-1">Dashboard</h2>
                <p class="dashboard-subtitle mb-0">Pantau antrian booking dan riwayat servis pelanggan.</p>
            </div>
        </div>

        <div class="row mb-4 g-3">

            <?php
            // total booking (gunakan koneksi $koneksi yang sudah dibuat di atas)
            $total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM booking"))['jml'];
            $menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM booking WHERE status='menunggu'"))['jml'];
            $diterima = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM booking WHERE status='diterima'"))['jml'];
            $selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM booking WHERE status='selesai'"))['jml'];
            ?>

            <div class="col-md-3">
                <div class="card stat-card stat-total mb-3">
                    <div class="card-body">
                        <div class="stat-label mb-1">Total Booking</div>
                        <div class="stat-value"><?= $total; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card stat-menunggu mb-3">
                    <div class="card-body">
                        <div class="stat-label mb-1">Menunggu</div>
                        <div class="stat-value"><?= $menunggu; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card stat-diterima mb-3">
                    <div class="card-body">
                        <div class="stat-label mb-1">Diterima</div>
                        <div class="stat-value"><?= $diterima; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card stat-selesai mb-3">
                    <div class="card-body">
                        <div class="stat-label mb-1">Selesai</div>
                        <div class="stat-value"><?= $selesai; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Filter & Export -->
        <div class="filter-card p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-center">
                <!-- Input tanggal -->
                <div class="col-md-7">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <div class="filter-label">Dari</div>
                        </div>
                        <div class="col-sm-5 col-md-4">
                            <input type="date" id="dari" class="form-control form-control-sm">
                        </div>
                        <div class="col-auto mt-2 mt-sm-0">
                            <div class="filter-label">Sampai</div>
                        </div>
                        <div class="col-sm-5 col-md-4">
                            <input type="date" id="sampai" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="col-md-5 d-flex justify-content-md-end gap-2 flex-wrap mt-2 mt-md-0">
                    <button onclick="filterTanggal()" class="btn btn-filter-primary btn-pill btn-sm">Filter</button>
                    <button onclick="resetFilter()" class="btn btn-outline-secondary btn-pill btn-filter-reset btn-sm">Reset</button>
                    <a href="export_pdf.php" class="btn btn-export btn-pill btn-sm text-white">Export ke PDF</a>
                </div>
            </div>
        </div>

        <div class="mt-4">

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'diterima') { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Booking berhasil <strong>DITERIMA</strong> dan notifikasi terkirim ke customer.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>
            <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">

                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="aktif-tab" data-bs-toggle="tab" data-bs-target="#aktif" type="button"
                        role="tab">Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button"
                        role="tab">Riwayat Selesai</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="aktif" role="tabpanel">
                    <!-- Tabel booking status != selesai -->
                    <table class="table table-hover dashboard-table">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nomor HP</th>
                                <th>Tanggal</th>
                                <th>Layanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td>" . $row['nama'] . "</td>";
                                    echo "<td>" . $row['no_hp'] . "</td>";
                                    echo "<td>" . $row['tanggal'] . "</td>";

                                    // Tampilkan layanan sebagai badge
                                    echo "<td>";
                                    $layanans = explode(',', $row['layanan']);
                                    foreach ($layanans as $layanan) {
                                        echo '<span class="badge badge-layanan me-1 mb-1">' . htmlspecialchars(trim($layanan)) . '</span>';
                                    }
                                    echo "</td>";

                                    $statusText = strtolower(trim($row['status']));
                                    $statusClass = 'status-menunggu';
                                    if ($statusText === 'diterima') {
                                        $statusClass = 'status-diterima';
                                    } elseif ($statusText === 'selesai') {
                                        $statusClass = 'status-selesai';
                                    }

                                    echo '<td><span class="status-badge ' . $statusClass . '">' . htmlspecialchars($row['status']) . '</span></td>';

                                    echo '<td class="aksi-btn-group">';
                                    echo '<a href="detail.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">Detail</a> ';
                                    echo '<a href="edit.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Edit</a> ';
                                    echo '<a href="hapus.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus?\')">Hapus</a> ';
                                    $statusNorm = strtolower(trim($row['status']));
                                    if ($statusNorm === 'menunggu') {
                                        echo '<a href="diterima.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm" onclick="return confirm(\'Yakin booking ini diterima?\')">Diterima</a>';
                                    }

                                    echo '<a href="selesai.php?id=' . $row['id'] . '" class="btn btn-success btn-sm btn-selesai" data-id="' . $row['id'] . '">Selesai</a>';
                                    echo '</td>';
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>Tidak ada data booking pada rentang tanggal ini</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="riwayat" role="tabpanel">
                    <!-- Tabel booking status selesai -->
                    <table class="table table-hover dashboard-table">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nomor HP</th>
                                <th>Tanggal</th>
                                <th>Layanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $riwayat = $koneksi->query($riwayatQuery);
                            while ($row = mysqli_fetch_assoc($riwayat)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . $row['nama'] . "</td>";
                                echo "<td>" . $row['no_hp'] . "</td>";
                                echo "<td>" . $row['tanggal'] . "</td>";

                                // Tampilkan layanan sebagai badge
                                echo "<td>";
                                $layanans = explode(',', $row['layanan']);
                                foreach ($layanans as $layanan) {
                                    echo '<span class="badge badge-layanan me-1 mb-1">' . htmlspecialchars(trim($layanan)) . '</span>';
                                }
                                echo "</td>";

                                $statusText = strtolower(trim($row['status']));
                                $statusClass = 'status-menunggu';
                                if ($statusText === 'diterima') {
                                    $statusClass = 'status-diterima';
                                } elseif ($statusText === 'selesai') {
                                    $statusClass = 'status-selesai';
                                }

                                echo '<td><span class="status-badge ' . $statusClass . '">' . htmlspecialchars($row['status']) . '</span></td>';

                                echo '<td class="aksi-btn-group">';
                                echo '<a href="detail.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">Detail</a> ';
                                echo '<a href="edit.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Edit</a> ';
                                echo '<a href="hapus.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus?\')">Hapus</a> ';
                                echo '</td>';
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

<script>
    // Tangani klik "Selesai" secara AJAX lalu sembunyikan semua tombol kecuali "Detail" pada baris itu
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-selesai').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (!confirm('Yakin booking ini sudah selesai?')) return;
                var href = btn.getAttribute('href');
                // disable tombol sementara
                btn.setAttribute('disabled', 'disabled');
                fetch(href, { method: 'GET', credentials: 'same-origin' })
                    .then(function (res) {
                        if (!res.ok) throw new Error('Response not OK');
                        // update UI: ganti status sel di baris dan tampilkan hanya tombol Detail
                        var tr = btn.closest('tr');
                        if (tr) {
                            // status berada di kolom ke-6 (index 5) sesuai struktur tabel
                            var cells = tr.querySelectorAll('td');
                            if (cells && cells.length >= 6) {
                                cells[5].textContent = 'selesai';
                            }
                            // ambil tombol Detail jika ada
                            var aksiCell = btn.closest('td');
                            if (aksiCell) {
                                var detailBtn = aksiCell.querySelector('.btn-info');
                                aksiCell.innerHTML = detailBtn ? detailBtn.outerHTML : '';
                            }
                        }
                    })
                    .catch(function (err) {
                        alert('Gagal menandai selesai. Coba lagi.');
                        btn.removeAttribute('disabled');
                        console.error(err);
                    });
            });
        });
    });
</script>

</html>