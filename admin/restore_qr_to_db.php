<?php
require __DIR__ . '/../config.php';

echo "<h2>🔄 Memulai proses restore dari folder QR...</h2>";

$folders = [
  'peserta' => '../qrcodes/peserta',
  'donatur' => '../qrcodes/donatur'
];

// Buat tabel kalau belum ada
$conn->query("
CREATE TABLE IF NOT EXISTS peserta (
  id INT AUTO_INCREMENT PRIMARY KEY,
  qr_code VARCHAR(255) UNIQUE,
  nama_sekolah VARCHAR(255),
  nama_pembina VARCHAR(255),
  kategori VARCHAR(100),
  jumlah_peserta INT DEFAULT 0,
  asal VARCHAR(255),
  liaison_officer VARCHAR(255),
  status_hadir TINYINT(1) DEFAULT 0,
  attendance_time DATETIME DEFAULT NULL
)
");

$conn->query("
CREATE TABLE IF NOT EXISTS donatur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  qr_code VARCHAR(255) UNIQUE,
  no_urut VARCHAR(100),
  nama VARCHAR(255),
  kategori VARCHAR(100),
  status_hadir TINYINT(1) DEFAULT 0,
  attendance_time DATETIME DEFAULT NULL
)
");

foreach ($folders as $type => $path) {
  if (!is_dir($path)) {
    echo "<p>⚠️ Folder $path tidak ditemukan.</p>";
    continue;
  }

  $files = scandir($path);
  $count = 0;

  foreach ($files as $file) {
    if (in_array($file, ['.', '..'])) continue;
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'png') continue;

    $filename = pathinfo($file, PATHINFO_FILENAME);
    $qr_code = $filename;

    if ($type === 'peserta') {
      // isi data peserta dasar
      $stmt = $conn->prepare("
        INSERT INTO peserta (qr_code, nama_sekolah, status_hadir)
        VALUES (?, ?, 0)
        ON DUPLICATE KEY UPDATE nama_sekolah = VALUES(nama_sekolah)
      ");
      $stmt->bind_param("ss", $qr_code, $qr_code);
      $stmt->execute();
      $count++;

    } else {
      // deteksi kategori otomatis dari huruf depan no_urut
      $prefix = strtoupper(substr($filename, 0, 1));
      $kategori = match ($prefix) {
        'G' => 'Gold',
        'S' => 'Silver',
        'P' => 'Platinum',
        'B' => 'Bronze',
        default => 'Umum'
      };

      $stmt = $conn->prepare("
        INSERT INTO donatur (qr_code, no_urut, kategori, status_hadir)
        VALUES (?, ?, ?, 0)
        ON DUPLICATE KEY UPDATE kategori = VALUES(kategori)
      ");
      $stmt->bind_param("sss", $qr_code, $qr_code, $kategori);
      $stmt->execute();
      $count++;
    }
  }

  echo "<p>✅ $count data berhasil dimasukkan dari folder <b>$type</b>.</p>";
}

echo "<hr><p>🎉 Restore selesai! Sekarang QR lama kamu sudah aktif lagi di database.</p>";
?>
