<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id'] ?? 0);
$tipe = strtolower(trim($data['tipe'] ?? ''));

if ($id <= 0 || !in_array($tipe, ['peserta', 'donatur'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid!']);
    exit;
}

// Pastikan tabel sesuai tipe
$table = ($tipe === 'donatur') ? 'donatur' : 'peserta';

// Update status hadir dan waktu hadir
$stmt = $conn->prepare("UPDATE $table SET status_hadir = 1, attendance_time = NOW() WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Status berhasil diperbarui!',
        'id' => $id,
        'tipe' => $table
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak ditemukan atau sudah hadir.'
    ]);
}

$stmt->close();
$conn->close();
?>
