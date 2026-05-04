<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['nama']) || $_SESSION['role'] !== 'user') {
    header("Location: login_fast.php");
    exit;
}

// Ambil data booking
$booking_id = $_GET['id'];
$nama = $_SESSION['nama'];

$query = "SELECT * FROM booking WHERE id='$booking_id' AND nama='$nama' AND status='Selesai'";
$result = mysqli_query($koneksi, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data booking tidak ditemukan atau belum bisa diberi rating.</div></div>";
    exit;
}

// Cek apakah sudah pernah rating
$cek_rating = mysqli_query($koneksi, "SELECT * FROM rating WHERE booking_id='$booking_id'");
if (mysqli_num_rows($cek_rating) > 0) {
    echo "<div class='container mt-5'><div class='alert alert-warning'>Anda sudah memberikan rating untuk booking ini.</div></div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Rating - MAJU LANCAR AC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .rating-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .rating-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .rating-body {
            padding: 40px;
        }
        
        .star-rating {
            font-size: 3rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .star-rating:hover,
        .star-rating.active {
            color: #ffc107;
        }
        
        .booking-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .btn-rating {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-rating:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .layanan-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin: 2px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="rating-container">
        <div class="rating-header">
            <h2>🌟 Beri Rating Layanan</h2>
            <p class="mb-0">Bagaimana pengalaman servis Anda di MAJU LANCAR AC?</p>
        </div>
        
        <div class="rating-body">
            <!-- Info Booking -->
            <div class="booking-info">
                <h5 class="mb-3">📋 Detail Booking</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tanggal:</strong> <?= htmlspecialchars($booking['tanggal']) ?></p>
                        <p><strong>Waktu:</strong> <?= htmlspecialchars($booking['waktu']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Layanan:</strong></p>
                        <div>
                            <?php
                            $layanans = explode(',', $booking['layanan']);
                            foreach ($layanans as $layanan) {
                                echo '<span class="layanan-badge">' . htmlspecialchars(trim($layanan)) . '</span>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Rating -->
            <form action="proses_simpan_rating.php" method="POST">
                <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
                <input type="hidden" name="nama" value="<?= htmlspecialchars($nama) ?>">
                
                <div class="mb-4">
                    <label class="form-label fw-bold">🌟 Rating Layanan</label>
                    <div class="star-rating-container text-center my-3">
                        <input type="hidden" name="rating" id="rating-value" value="0" required>
                        <span class="star-rating" data-rating="1">☆</span>
                        <span class="star-rating" data-rating="2">☆</span>
                        <span class="star-rating" data-rating="3">☆</span>
                        <span class="star-rating" data-rating="4">☆</span>
                        <span class="star-rating" data-rating="5">☆</span>
                    </div>
                    <div class="text-center">
                        <small class="text-muted" id="rating-text">Klik bintang untuk memberi rating</small>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="komentar" class="form-label fw-bold">💬 Komentar (Opsional)</label>
                    <textarea class="form-control" id="komentar" name="komentar" rows="4" 
                              placeholder="Bagikan pengalaman Anda selama servis di bengkel kami..."></textarea>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-rating flex-fill">
                        Kirim Rating
                    </button>
                    <a href="user_fast.php#riwayat" class="btn btn-secondary flex-fill">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Star rating interaction
        const stars = document.querySelectorAll('.star-rating');
        const ratingValue = document.getElementById('rating-value');
        const ratingText = document.getElementById('rating-text');
        const ratingTexts = [
            'Klik bintang untuk memberi rating',
            'Sangat Buruk',
            'Buruk', 
            'Cukup',
            'Baik',
            'Sangat Baik'
        ];

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.dataset.rating);
                ratingValue.value = rating;
                updateStars(rating);
                ratingText.textContent = ratingTexts[rating];
            });

            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                updateStars(rating);
                ratingText.textContent = ratingTexts[rating];
            });
        });

        document.querySelector('.star-rating-container').addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingValue.value) || 0;
            updateStars(currentRating);
            ratingText.textContent = ratingTexts[currentRating];
        });

        function updateStars(rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.textContent = '★';
                    star.classList.add('active');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('active');
                }
            });
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            if (ratingValue.value === '0') {
                e.preventDefault();
                alert('Silakan pilih rating terlebih dahulu!');
            }
        });
    </script>
</body>
</html>
