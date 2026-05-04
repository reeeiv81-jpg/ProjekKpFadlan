<?php
session_start();
include "koneksi.php";

// Jika Admin datang ke sini, kita beri tahu bahwa dia sedang dalam mode preview
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$isUser = (isset($_SESSION['role']) && $_SESSION['role'] === 'user');
$nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : null;

// Cari apakah ada booking yang baru selesai dan belum dirating untuk pop-up
$showPopup = false;
if ($nama && $isUser) {
    $cekSelesai = mysqli_query($koneksi, "SELECT id FROM booking WHERE nama='".mysqli_real_escape_string($koneksi, $nama)."' AND status='Selesai' AND id NOT IN (SELECT booking_id FROM rating) LIMIT 1");
    if (mysqli_num_rows($cekSelesai) > 0) {
        $bookingSelesai = mysqli_fetch_assoc($cekSelesai);
        $showPopup = true;
        $popupId = $bookingSelesai['id'];
    }
}

// Ambil data libur untuk validasi di frontend
$libur = [];
$resLibur = mysqli_query($koneksi, "SELECT * FROM pengaturan_libur WHERE tanggal >= CURDATE()");
if ($resLibur) {
    while($rowL = mysqli_fetch_assoc($resLibur)){
        $libur[] = $rowL;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAJU LANCAR AC - Booking Servis AC Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #60a5fa;
            --accent-color: #a5b4fc;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: color 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: white !important;
        }

        .hero {
            padding: 6rem 0 4rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            margin: 0;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: white;
        }

        .hero p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            color: rgba(255,255,255,0.9);
        }

        .btn-hero {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: transform 0.2s, box-shadow 0.2s;
            color: white;
        }

        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
        }

        .btn-outline-hero {
            border: 2px solid rgba(255,255,255,0.5);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.2s;
        }

        .btn-outline-hero:hover {
            background: rgba(255,255,255,0.2);
            border-color: white;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .booking-form .form-control, .booking-form .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem;
            transition: border-color 0.2s;
        }

        .booking-form .form-control:focus, .booking-form .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            transition: transform 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(34, 197, 94, 0.3);
        }

        .history-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .history-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .history-table th {
            border: none;
            padding: 1rem;
            font-weight: 600;
        }

        .history-table td {
            padding: 1rem;
            vertical-align: middle;
        }

        .badge-service {
            background: #e0f2fe;
            color: #0369a1;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin: 0.2rem;
            display: inline-block;
        }

        .badge-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-diterima { background: #dbeafe; color: #1e40af; }
        .status-selesai { background: #dcfce7; color: #166534; }

        .badge-rating {
            background: #fef3c7;
            color: #92400e;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .btn-rating {
            background: #f59e0b;
            border: none;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-rating:hover {
            background: #d97706;
            color: white;
        }

        .info-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            color: white;
        }
        
        .info-box h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }
        
        .info-box p {
            color: rgba(255,255,255,0.8);
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .hero { padding: 4rem 0 2rem; }
            .hero h1 { font-size: 2rem; }
            .section-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">MAJU LANCAR AC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <?php if ($isAdmin): ?>
                        <li class="nav-item"><a class="nav-link text-warning fw-bold" href="admin.php">⬅ KEMBALI KE DASHBOARD</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link active" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#booking">Booking</a></li>
                    <li class="nav-item"><a class="nav-link" href="#riwayat">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://maps.app.goo.gl/XUeKeCvj8a4ebErr9" target="_blank">Alamat</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($nama): ?>
                        <span class="navbar-text small text-white">👤 <?= htmlspecialchars($nama) ?></span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="login_fast.php" class="btn btn-outline-light btn-sm">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Booking Servis AC Mobil Jadi Lebih Mudah</h1>
                    <p>Pesan jadwal servis tanpa antre. Cepat, rapi, dan terjadwal.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#booking" class="btn btn-hero">Booking Sekarang</a>
                        <a href="#layanan" class="btn btn-outline-hero">Lihat Layanan</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="info-box">
                        <h5>📍 Lokasi</h5>
                        <p class="mb-2">Sentra onderdil harapan indah blok eh6, Bekasi</p>
                        
                        <h5>⏰ Jam Operasional</h5>
                        <p class="mb-2">Senin–Sabtu, 08.00–17.00 WIB</p>
                        
                        <h5>📞 Kontak</h5>
                        <p class="mb-0">0852-1851-6087</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main style="background: white; padding-top: 2rem;">
        <div class="container">
            <!-- Services Section -->
            <section id="layanan" class="mb-5">
                <h2 class="text-center mb-4">Layanan Kami</h2>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="service-card">
                            <div class="service-icon">🔧</div>
                            <h5>Servis Ringan</h5>
                            <p class="text-muted small">Pengecekan dan perawatan rutin AC mobil</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="service-card">
                            <div class="service-icon">🛠️</div>
                            <h5>Servis Berat</h5>
                            <p class="text-muted small">Penanganan kerusakan AC yang kompleks</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="service-card">
                            <div class="service-icon">🛢️</div>
                            <h5>Ganti Oli</h5>
                            <p class="text-muted small">Penggantian oli mesin berkualitas</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="service-card">
                            <div class="service-icon">⚙️</div>
                            <h5>Tune Up</h5>
                            <p class="text-muted small">Penyetelan mesin untuk performa optimal</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Booking Section -->
            <section id="booking" class="mb-5">
                <div class="section-card">
                    <h3 class="mb-4">Form Booking</h3>
                    <?php if ($nama): ?>
                        <form action="simpan_booking.php" method="POST" class="booking-form" id="formBooking">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama) ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="tel" name="no_hp" class="form-control" value="<?= htmlspecialchars($_SESSION['no_hp'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Booking</label>
                                    <input type="date" name="tanggal" id="booking_tanggal" class="form-control" onchange="checkLibur()" required>
                                    <div id="warning-libur" class="text-danger small mt-1 fw-bold" style="display:none;"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Waktu Booking</label>
                                    <input type="time" name="waktu" id="booking_waktu" class="form-control" onchange="checkLibur()" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Layanan</label>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="layanan[]" value="Servis Ringan" id="layanan1">
                                                <label class="form-check-label" for="layanan1">Servis Ringan</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="layanan[]" value="Servis Berat" id="layanan2">
                                                <label class="form-check-label" for="layanan2">Servis Berat</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="layanan[]" value="Ganti Oli" id="layanan3">
                                                <label class="form-check-label" for="layanan3">Ganti Oli</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="layanan[]" value="Tune Up" id="layanan4">
                                                <label class="form-check-label" for="layanan4">Tune Up</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="submit" class="btn btn-submit">Booking Sekarang</button>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h5>🔐 Login Diperlukan</h5>
                            <p>Silakan <a href="login_fast.php" class="btn btn-primary btn-sm ms-2">Login</a> untuk melakukan booking.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- History Section -->
            <section id="riwayat" class="mb-5">
                <div class="section-card">
                    <h3 class="mb-4">Riwayat Booking</h3>
                    <?php if ($nama): ?>
                        <div class="table-responsive">
                            <table class="table history-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Layanan</th>
                                        <th>Status</th>
                                        <th>Rating</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($nama) {
                                        $result = mysqli_query($koneksi, "SELECT b.*, r.rating, r.komentar FROM booking b LEFT JOIN rating r ON b.id = r.booking_id WHERE b.nama='".mysqli_real_escape_string($koneksi, $nama)."' ORDER BY b.tanggal DESC");
                                        
                                        if (!$result) {
                                            echo "<tr><td colspan='6' class='text-center text-danger'>Error: " . mysqli_error($koneksi) . "</td></tr>";
                                        } elseif (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['waktu']) . "</td>";
                                            echo "<td>";
                                            $layanans = explode(',', $row['layanan']);
                                            foreach ($layanans as $layanan) {
                                                echo '<span class="badge-service">' . htmlspecialchars(trim($layanan)) . '</span>';
                                            }
                                            echo "</td>";
                                            echo "<td><span class='badge-status status-" . strtolower($row['status']) . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                                            
                                            echo "<td>";
                                            if ($row['rating']) {
                                                echo '<span class="badge-rating">⭐ ' . $row['rating'] . '/5</span>';
                                            } else {
                                                echo '<span class="text-muted small">Belum rating</span>';
                                            }
                                            echo "</td>";
                                            
                                            echo "<td>";
                                            if (strtolower($row['status']) == 'selesai' && !$row['rating']) {
                                                echo '<a href="rating.php?id=' . $row['id'] . '" class="btn-rating">🌟 Rating</a>';
                                            } elseif ($row['rating']) {
                                                echo '<span class="text-success small">✓ Rating</span>';
                                            }
                                            echo "</td>";
                                            
                                            echo "</tr>";
                                        }
                                        } else {
                                            echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada riwayat booking</td></tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center text-muted py-4'>Silakan login terlebih dahulu</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <p>Silakan login untuk melihat riwayat booking Anda.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?= date('Y') ?> MAJU LANCAR AC. Semua hak dilindungi.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Dibangun untuk mempermudah booking servis AC mobil</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal Peringatan Libur (Ngotot Submit) -->
    <div class="modal fade" id="modalNgotot" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">⚠️ Jadwal Tidak Tersedia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p>Mohon maaf, bengkel kami sedang <strong>Tutup/Libur</strong> pada waktu yang Anda pilih.</p>
                    <p class="text-muted small">Sistem tidak dapat memproses booking otomatis. Jika ada keperluan sangat mendesak, silakan hubungi kami secara manual.</p>
                    <div class="d-grid gap-2 mt-3">
                        <a href="https://wa.me/6285218516087" target="_blank" class="btn btn-success">Hubungi via WhatsApp (0852-1851-6087)</a>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pop-up Rating Otomatis -->
    <?php if ($showPopup): ?>
    <div class="modal fade" id="ratingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">🌟 Servis Selesai!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p>Halo <strong><?= htmlspecialchars($nama) ?></strong>, servis Anda sudah selesai. Bagaimana kualitas layanan kami?</p>
                    <a href="rating.php?id=<?= $popupId ?>" class="btn btn-warning px-4">Beri Rating Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Data libur dari PHP
        const dataLibur = <?php echo json_encode($libur); ?>;
        let isLiburAktif = false;

        function checkLibur() {
            const tgl = document.getElementById('booking_tanggal').value;
            const jam = document.getElementById('booking_waktu').value;
            const warning = document.getElementById('warning-libur');
            
            isLiburAktif = false;
            warning.style.display = 'none';
            warning.innerHTML = '';

            if (!tgl) return;

            const match = dataLibur.find(h => h.tanggal === tgl);
            if (match) {
                if (!match.jam_mulai) {
                    // Tutup seharian
                    warning.innerHTML = `⚠️ Bengkel TUTUP pada tanggal ini: ${match.keterangan}`;
                    warning.style.display = 'block';
                    isLiburAktif = true;
                } else if (jam) {
                    // Cek jika jam masuk dalam range tutup
                    if (jam >= match.jam_mulai && jam <= match.jam_selesai) {
                        warning.innerHTML = `⚠️ Bengkel kemungkinan TUTUP/ISTIRAHAT pada jam ${match.jam_mulai} - ${match.jam_selesai} (${match.keterangan})`;
                        warning.style.display = 'block';
                        isLiburAktif = true;
                    }
                }
            }
        }

        // Smooth scrolling untuk navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Cegah submit jika jadwal libur
        const formBooking = document.getElementById('formBooking');
        if (formBooking) {
            formBooking.addEventListener('submit', function(e) {
                if (isLiburAktif) {
                    e.preventDefault();
                    const modalNgotot = new bootstrap.Modal(document.getElementById('modalNgotot'));
                    modalNgotot.show();
                }
            });
        }

        // Munculkan Pop-up jika ada booking selesai
        <?php if ($showPopup): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('ratingModal'));
            myModal.show();
        });
        <?php endif; ?>

        // Auto-focus form
        const noHpInput = document.getElementById('no_hp');
        if (noHpInput) {
            noHpInput.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 13);
            });
        }
    </script>
</body>
</html>
