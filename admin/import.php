<?php
require '../config.php';
require '../phpqrcode/qrlib.php';

if (isset($_POST['import'])) {
    $jenis = $_POST['jenis']; // peserta / donatur
    $fileName = $_FILES['file']['tmp_name'];
    $file = fopen($fileName, "r");

    fgetcsv($file); // skip header

    if ($jenis === 'peserta') {
        while (($data = fgetcsv($file, 10000, ",")) !== FALSE) {
            $nama_sekolah = trim($data[0]);
            $nama_pembina = trim($data[1]);
            $kategori = trim($data[2]);
            $jumlah_peserta = intval($data[3]);
            $asal = trim($data[4]);
            $liaison_officer = trim($data[5]);

            // Buat kode unik QR
            $kode_qr = $nama_sekolah; 

            $fileName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $nama_sekolah);

            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO peserta (qr_code, nama_sekolah, nama_pembina, kategori, jumlah_peserta, asal, liaison_officer) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssiss", $kode_qr, $nama_sekolah, $nama_pembina, $kategori, $jumlah_peserta, $asal, $liaison_officer);
            $stmt->execute();

            // // Buat QR file
            // $qrDir = "../qrcodes/peserta/";
            // if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);
            // $qrPath = $qrDir . $fileName . ".png";
            // QRcode::png($kode_qr, $qrPath, QR_ECLEVEL_L, 5);
        }
    }

    if ($jenis === 'donatur') {
      while (($data = fgetcsv($file, 10000, ",")) !== FALSE) {
          $no_urut = trim($data[0]);   // misal "S-001"
          $nama = trim($data[1]);
          $kategori = trim($data[2]);
  
          // Simpan ke database
          $stmt = $conn->prepare("INSERT INTO donatur (no_urut, nama, kategori) VALUES (?, ?, ?)");
          $stmt->bind_param("sss", $no_urut, $nama, $kategori);
          $stmt->execute();
  
          // Buat QR folder (kalau belum ada)
          $qrDir = "../qrcodes/donatur/";
          if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);
  
          // Nama file QR = no_urut.png
          $qrPath = $qrDir . $no_urut . ".png";
  
          // Isi QR-nya juga no_urut (biar konsisten waktu di-scan)
          QRcode::png($no_urut, $qrPath, QR_ECLEVEL_L, 5);
      }
  }
  

    fclose($file);
    echo "<script>alert('Import dan QR Code berhasil dibuat untuk $jenis!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Import Data Peserta / Donatur</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <a href="index.php" class=" px-3 py-2 w-20 items-center rounded-xl text-white bg-blue-700">Kembali</a>
  <h1 class="text-2xl font-bold mb-4">Import Data</h1>

  <form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md max-w-md">
    <label class="block mb-2 font-medium">Pilih Jenis Data:</label>
    <select name="jenis" required class="border rounded p-2 w-full mb-4">
      <option value="">-- Pilih --</option>
      <option value="peserta">Peserta</option>
      <option value="donatur">Donatur</option>
    </select>

    <label class="block mb-2 font-medium">Upload File CSV:</label>
    <input type="file" name="file" accept=".csv" required class="block mb-4 w-full border p-2 rounded">

    <button type="submit" name="import" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      Import Data
    </button>
  </form>
</body>
</html>
