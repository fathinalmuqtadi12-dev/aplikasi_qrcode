<?php
require __DIR__ . '/../config.php';

// Ambil semua data peserta
$result = $conn->query("SELECT * FROM peserta ORDER BY id DESC");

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

          // Buat QR file
          $qrDir = "../qrcodes/peserta/";
          if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);
          $qrPath = $qrDir . $fileName . ".png";
          QRcode::png($kode_qr, $qrPath, QR_ECLEVEL_L, 5);
      }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peserta - E-Attend</title>
  
  <link rel="stylesheet" href="../public/css/output.css">

</head>
<body class="bg-gray-100 font-sans">

  <!-- Sidebar -->
  <div class="fixed left-0 top-0 h-full w-56 bg-blue-600 text-white flex flex-col p-5">
    <h2 class="text-xl font-bold mb-8">E-Attend</h2>
    <a href="index.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Dashboard</a>
    <a href="peserta.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transtition">Peserta</a>
    <a href="donatur.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Donatur</a>
    <a href="import.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Import CSV</a>
  </div>

  <!-- Main Container -->
  <div class="ml-56 p-8">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-semibold text-gray-800">Data Peserta</h2>
      <a href="download_all_qr.php?type=peserta" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
        Download Semua QR
      </a>
      <button onclick="toggleModal(true)" 
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
          + Tambah Peserta
        </button>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-6">
      <?php while($row = $result->fetch_assoc()): ?>
      <div class="bg-white p-4 rounded-2xl shadow hover:shadow-lg transition">
        <h3 class="text-blue-600 font-bold text-lg mb-2"><?= htmlspecialchars($row['nama_sekolah']) ?></h3>
        <p class="text-gray-700 text-sm"><strong>Pembina:</strong> <?= htmlspecialchars($row['nama_pembina'] ?? '-') ?></p>
        <p class="text-gray-700 text-sm"><strong>Jumlah Peserta:</strong> <?= htmlspecialchars($row['jumlah_peserta'] ?? '-') ?></p>
        <p class="text-gray-700 text-sm"><strong>Status:</strong>
          <span class="<?= $row['status_hadir'] ? 'text-green-600 font-semibold' : 'text-red-500 font-medium' ?>">
            <?= $row['status_hadir'] ? 'Hadir' : 'Belum Hadir' ?>
          </span>
        </p>
        
        <div class="flex gap-2 mt-4">
          <a href="download_qr.php?type=peserta&file=<?= urlencode($row['qr_code']) ?>" 
             class="bg-green-500 text-white px-3 py-1 rounded-md text-sm hover:bg-green-600 transition">
             QR
          </a>

          <a href="hapus.php?id=<?= $row['id'] ?>" 
             onclick="return confirm('Yakin hapus data ini?')" 
             class="bg-red-500 text-white px-3 py-1 rounded-md text-sm hover:bg-red-600 transition">
             Hapus
          </a>
        </div>
      </div>

    <!-- Modal Tambah Donatur -->
    <div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center">
    <div class="bg-white p-6 rounded-xl shadow-lg w-96 relative">
      <button onclick="toggleModal(false)" 
              class="absolute top-2 right-3 text-gray-500 hover:text-gray-800 text-xl">&times;</button>
      <h3 class="text-xl font-semibold mb-4 text-gray-800">Tambah Peserta</h3>

      <form method="post" class="flex flex-col gap-3">
        <input type="text" name="no_urut" placeholder="No Urut (misal S-001)" required class="border p-2 rounded">
        <input type="text" name="nama" placeholder="Nama Donatur" required class="border p-2 rounded">
        <input type="text" name="kategori" placeholder="Kategori (misal Silver)" required class="border p-2 rounded">
        
        <button type="submit" name="tambah_donatur"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
          Simpan
        </button>
      </form>
    </div>
  </div>
      <?php endwhile; ?>
    </div>
  </div>
  <script>
  function toggleModal(show) {
    document.getElementById('modalTambah').classList.toggle('hidden', !show);
  }
  </script>
</body>
</html>
