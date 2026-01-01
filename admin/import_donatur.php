<?php
require __DIR__ . '/../config.php';

// Pastikan file diunggah
if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
    die("Gagal mengunggah file CSV.");
}

$file = $_FILES['csv_file']['tmp_name'];

// Buka file CSV
if (($handle = fopen($file, "r")) !== false) {

    // Lewati baris header
    fgetcsv($handle);

    $count = 0;
    while (($data = fgetcsv($handle, 1000, ",")) !== false) {
        $no_urut = trim($data[0]);
        $nama = trim($data[1]);
        $kategori = trim($data[2]);

        if ($no_urut === '' || $nama === '' || $kategori === '') continue;

        // QR code sudah ada, jadi cukup simpan path-nya
        $qr_code = $no_urut . ".png";

        // Masukkan ke database
        $stmt = $conn->prepare("INSERT INTO donatur (no_urut, nama, kategori, qr_code, status_hadir) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssss", $no_urut, $nama, $kategori, $qr_code);
        $stmt->execute();

        $count++;
    }

    fclose($handle);
    echo "<h3>Import berhasil ✅ ($count data dimasukkan)</h3>";

} else {
    echo "Tidak dapat membuka file CSV.";
}
?>
