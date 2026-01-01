<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$qrCode = trim($data['qr_code'] ?? '');
if ($qrCode === '') {
  echo json_encode(['status'=>'error','message'=>'QR Code kosong!']); 
  exit;
}

/* --- cari di tabel peserta --- */
$stmt = $conn->prepare("SELECT id, nama_sekolah, nama_pembina, jumlah_peserta, liaison_officer,
                               status_hadir, 'peserta' AS tipe
                        FROM peserta WHERE qr_code = ?");
$stmt->bind_param("s", $qrCode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  /* --- kalau tidak ditemukan, cari di donatur --- */
  $stmt = $conn->prepare("SELECT id, no_urut, nama, kategori, status_hadir, 'donatur' AS tipe
                          FROM donatur WHERE no_urut = ?");
  $stmt->bind_param("s", $qrCode);
  $stmt->execute();
  $result = $stmt->get_result();
}

if ($row = $result->fetch_assoc()) {
  echo json_encode([
    'status' => 'success',
    'tipe'   => $row['tipe'],
    'id' => $row['id'],
    'data'   => $row,
    'hadir'  => (bool)$row['status_hadir']
  ]);
} else {
  echo json_encode(['status'=>'error','message'=>'QR tidak ditemukan di database!']);
}
