<?php
include 'koneksi.php';

// Query untuk mendapatkan data booking dengan rating
$query = "SELECT b.*, r.rating, r.komentar, r.tanggal_rating 
          FROM booking b 
          LEFT JOIN rating r ON b.id = r.booking_id 
          WHERE b.status='Selesai' 
          ORDER BY r.tanggal_rating DESC, b.tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating Customer - MAJU LANCAR AC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #a5b4fc 100%);
            min-height: 100vh;
        }
        
        .rating-container {
            padding: 2rem 0;
        }
        
        .rating-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(99, 102, 241, .25);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        
        .rating-header {
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            color: white;
            padding: 1.5rem;
        }
        
        .rating-badge {
            font-size: 1.2rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
        
        .star-display {
            color: #ffc107;
            font-size: 1.5rem;
        }
        
        .komentar-box {
            background: #f8f9fa;
            border-left: 4px solid #6366f1;
            padding: 1rem;
            border-radius: 0.5rem;
        }
        
        .layanan-badge {
            background: rgba(79,70,229,.06);
            color: #1f2937;
            border: 1px solid rgba(129,140,248,.7);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            margin: 0.2rem;
        }
        
        .back-btn {
            background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }
        
        .back-btn:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        .stats-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 16px rgba(99, 102, 241, .15);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container rating-container">
        <div class="mb-4">
            <a href="admin.php" class="back-btn">← Kembali ke Dashboard</a>
        </div>
        
        <div class="rating-header text-center mb-4">
            <h1>🌟 Rating Customer</h1>
            <p class="mb-0">Lihat feedback dan rating dari customer yang sudah menggunakan layanan kami</p>
        </div>
        
        <!-- Statistik Rating -->
        <?php
        $stats_query = "SELECT 
                        COUNT(*) as total_rating,
                        AVG(rating) as avg_rating,
                        COUNT(CASE WHEN rating = 5 THEN 1 END) as rating_5,
                        COUNT(CASE WHEN rating = 4 THEN 1 END) as rating_4,
                        COUNT(CASE WHEN rating = 3 THEN 1 END) as rating_3,
                        COUNT(CASE WHEN rating = 2 THEN 1 END) as rating_2,
                        COUNT(CASE WHEN rating = 1 THEN 1 END) as rating_1
                        FROM rating";
        $stats_result = mysqli_query($koneksi, $stats_query);
        $stats = mysqli_fetch_assoc($stats_result);
        ?>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3 class="text-primary"><?= $stats['total_rating'] ?></h3>
                    <p class="mb-0">Total Rating</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3 class="text-warning"><?= number_format($stats['avg_rating'], 1) ?></h3>
                    <p class="mb-0">Rata-rata Rating</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3 class="text-success"><?= $stats['rating_5'] ?></h3>
                    <p class="mb-0">Rating 5 ⭐</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3 class="text-info"><?= round(($stats['rating_5'] + $stats['rating_4']) / $stats['total_rating'] * 100, 1) ?>%</h3>
                    <p class="mb-0">Kepuasan</p>
                </div>
            </div>
        </div>
        
        <!-- Daftar Rating -->
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php if ($row['rating']): ?>
                    <div class="rating-card">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="mb-3">📋 Booking #<?= $row['id'] ?></h5>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p><strong>Nama:</strong> <?= htmlspecialchars($row['nama']) ?></p>
                                            <p><strong>Tanggal Booking:</strong> <?= htmlspecialchars($row['tanggal']) ?></p>
                                            <p><strong>Waktu:</strong> <?= htmlspecialchars($row['waktu']) ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Layanan:</strong></p>
                                            <div>
                                                <?php
                                                $layanans = explode(',', $row['layanan']);
                                                foreach ($layanans as $layanan) {
                                                    echo '<span class="layanan-badge">' . htmlspecialchars(trim($layanan)) . '</span>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if ($row['komentar']): ?>
                                        <div class="komentar-box">
                                            <h6>💬 Komentar Customer:</h6>
                                            <p class="mb-0"><?= htmlspecialchars($row['komentar']) ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-4 text-center">
                                    <div class="rating-badge bg-warning text-dark">
                                        <div class="star-display mb-2">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?= $i <= $row['rating'] ? '⭐' : '☆' ?>
                                            <?php endfor; ?>
                                        </div>
                                        <strong><?= $row['rating'] ?>/5</strong>
                                    </div>
                                    <p class="text-muted small mt-2">
                                        <?= date('d M Y, H:i', strtotime($row['tanggal_rating'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <h4>📝 Belum Ada Rating</h4>
                <p>Customer belum memberikan rating untuk layanan yang sudah selesai.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
