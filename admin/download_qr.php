<?php
$type = $_GET['type'] ?? '';
$file = $_GET['file'] ?? '';

$allowed_types = ['peserta', 'donatur']; // folder yang diizinkan
if (!in_array($type, $allowed_types)) {
    die("Tipe tidak valid.");
}

// Sanitasi nama file biar aman (hindari path traversal)
$file = preg_replace('/[^A-Za-z0-9_\-]/', '_', $file);

$path = "../qrcodes/$type/$file.png";

if (file_exists($path)) {
    header('Content-Type: image/png');
    header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    readfile($path);
    exit;
} else {
    echo "QR tidak ditemukan untuk $type ($file)";
}
?>
