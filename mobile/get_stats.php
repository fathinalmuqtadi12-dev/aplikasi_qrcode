<?php
require '../config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

$type = $_GET['type'] ?? 'donatur';
$status = $_GET['status'] ?? 'belum';
$keyword = trim($_GET['keyword'] ?? ''); // keyword pencarian (opsional)
$statusValue = $status === 'hadir' ? 1 : 0;

// 🧠 Buat query dasar
if ($type === 'peserta') {
    $query = "SELECT id, nama_sekolah, nama_pembina, kategori, jumlah_peserta, asal, liaison_officer, status_hadir 
              FROM peserta 
              WHERE status_hadir = ?";

    // kalau user ngetik pencarian
    if ($keyword !== '') {
        $query .= " AND (nama_sekolah LIKE ? OR nama_pembina LIKE ? OR kategori LIKE ? OR asal LIKE ?)";
    }
    
    $query .= " ORDER BY id DESC";

    $stmt = $conn->prepare($query);

    if ($keyword !== '') {
        $like = "%$keyword%";
        $stmt->bind_param("issss", $statusValue, $like, $like, $like, $like);
    } else {
        $stmt->bind_param("i", $statusValue);
    }

} else { // kalau donatur
    $query = "SELECT id, no_urut, nama, kategori, status_hadir 
              FROM donatur 
              WHERE status_hadir = ?";

    if ($keyword !== '') {
        $query .= " AND (nama LIKE ? OR no_urut LIKE ? OR kategori LIKE ?)";
    }

    $query .= " ORDER BY id DESC";

    $stmt = $conn->prepare($query);

    if ($keyword !== '') {
        $like = "%$keyword%";
        $stmt->bind_param("isss", $statusValue, $like, $like, $like);
    } else {
        $stmt->bind_param("i", $statusValue);
    }
}

$stmt->execute();
$res = $stmt->get_result();

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
