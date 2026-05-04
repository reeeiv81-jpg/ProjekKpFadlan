-- Buat tabel rating untuk menyimpan rating user
CREATE TABLE IF NOT EXISTS rating (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    komentar TEXT,
    tanggal_rating TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES booking(id) ON DELETE CASCADE
);

-- Tambah kolom rating_requested di tabel booking untuk menandai apakah sudah diminta rating
ALTER TABLE booking ADD COLUMN rating_requested TINYINT(1) DEFAULT 0;
