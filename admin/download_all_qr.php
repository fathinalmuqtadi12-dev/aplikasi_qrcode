<?php
$type = $_GET['type'] ?? '';

$allowed_types = ['peserta', 'donatur'];
if (!in_array($type, $allowed_types)) {
    die("Tipe tidak valid.");
}

$folderPath = "../qrcodes/$type/";
$zipFile = "$type-qr-" . date('Ymd-His') . ".zip";

if (!is_dir($folderPath)) {
    die("Folder QR untuk tipe '$type' tidak ditemukan.");
}

// Buat ZIP baru
$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Gagal membuat file ZIP.");
}

// Masukkan semua file .png ke dalam ZIP
$files = glob($folderPath . "*.png");
if (empty($files)) {
    die("Tidak ada file QR di folder $folderPath.");
}

foreach ($files as $file) {
    $zip->addFile($file, basename($file));
}

$zip->close();

// Download ZIP
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($zipFile) . '"');
header('Content-Length: ' . filesize($zipFile));
readfile($zipFile);

// Hapus file ZIP setelah diunduh (optional)
unlink($zipFile);
exit;
?>
