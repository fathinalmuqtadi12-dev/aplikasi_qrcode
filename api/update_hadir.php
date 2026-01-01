<?php
// api/update_hadir.php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(['success'=>false,'msg'=>'QR tidak ditemukan']);
    exit;
}

// cari berdasarkan qr_code (string) atau id numeric — sesuaikan: kita pakai qr_code
$stmt = $conn->prepare("SELECT * FROM hadirin WHERE qr_code = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;

if (!$row) {
    echo json_encode(['success'=>false,'msg'=>'QR Code tidak terdaftar']);
    exit;
}

// jika sudah hadir, kembalikan data (status tetap)
if ($row['status'] === 'Hadir') {
    echo json_encode([
        'success'=>true,
        'msg'=>'Sudah tercatat hadir sebelumnya',
        'data'=>$row
    ]);
    exit;
}

// update status jadi Hadir
$u = $conn->prepare("UPDATE hadirin SET status='Hadir', attendance_time=NOW() WHERE id=?");
$u->bind_param('i', $row['id']);
$u->execute();

// ambil ulang data setelah update (untuk mengembalikan attendance_time)
$stmt2 = $conn->prepare("SELECT * FROM hadirin WHERE id=? LIMIT 1");
$stmt2->bind_param('i', $row['id']);
$stmt2->execute();
$row2 = $stmt2->get_result()->fetch_assoc();

echo json_encode([
    'success'=>true,
    'msg'=>'Berhasil dicatat hadir',
    'data'=>$row2
]);
exit;
