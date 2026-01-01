<?php
require __DIR__ . '/../config.php';
require '../phpqrcode/qrlib.php';

// Tambah data donatur manual
if (isset($_POST['tambah_donatur'])) {
    $no_urut = trim($_POST['no_urut']);
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);

    if ($no_urut && $nama && $kategori) {
        // Simpan ke database
        $stmt = $conn->prepare("INSERT INTO donatur (no_urut, nama, kategori) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $no_urut, $nama, $kategori);
        $stmt->execute();

        // Buat QR otomatis
        $qrDir = "../qrcodes/donatur/";
        if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);
        $qrPath = $qrDir . $no_urut . ".png";

        ob_start();
        QRcode::png($no_urut, $qrPath, QR_ECLEVEL_L, 5);
        ob_end_clean();

        echo "<script>alert('Donatur berhasil ditambahkan!'); window.location='donatur.php';</script>";
        exit;
    } else {
        echo "<script>alert('Lengkapi semua data!');</script>";
    }
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $no_urut = $_POST['no_urut'];
  $nama = $_POST['nama'];
  $kategori = $_POST['kategori'];

  $stmt = $conn->prepare("UPDATE donatur SET no_urut=?, nama=?, kategori=? WHERE id=?");
  $stmt->bind_param("sssi", $no_urut, $nama, $kategori, $id);
  $stmt->execute();

  echo "<script>
    Swal.fire({
      icon: 'success',
      title: 'Data diperbarui!',
      text: 'Perubahan data berhasil disimpan.',
      timer: 1500,
      showConfirmButton: false
    }).then(() => {
      window.location = 'donatur.php';
    });
  </script>";
}

// Ambil data donatur
$result = $conn->query("SELECT * FROM donatur ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Donatur - E-Attend</title>
  <link rel="stylesheet" href="../public/css/output.css">
</head>
<body class="bg-gray-100 font-sans">

  <!-- Sidebar -->
  <div class="fixed left-0 top-0 h-full w-56 bg-blue-600 text-white flex flex-col p-5">
    <h2 class="text-xl font-bold mb-8">E-Attend</h2>
    <a href="index.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Dashboard</a>
    <a href="peserta.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Peserta</a>
    <a href="donatur.php" class="mb-2 px-3 py-2 rounded bg-blue-700 font-semibold">Donatur</a>
    <a href="import.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Import CSV</a>
  </div>

  <!-- Main Container -->
  <div class="ml-56 p-8">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-semibold text-gray-800">Data Donatur</h2>

      <div class="flex gap-2">
        <a href="download_all_qr.php?type=donatur"
           class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
           Download Semua QR
        </a>
        <button onclick="toggleModal(true)" 
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
          + Tambah Donatur
        </button>
      </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-6">
      <?php while($row = $result->fetch_assoc()): ?>
      <div class="bg-white p-4 rounded-2xl shadow hover:shadow-lg transition">
        <h3 class="text-blue-600 font-bold text-lg mb-2"><?= htmlspecialchars($row['nama']) ?></h3>
        <p class="text-gray-700 text-sm"><strong>No Urut:</strong> <?= htmlspecialchars($row['no_urut']) ?></p>
        <p class="text-gray-700 text-sm"><strong>Kategori:</strong> <?= htmlspecialchars($row['kategori']) ?></p>

        <div class="flex gap-2 mt-4">
          <a href="download_qr.php?type=donatur&file=<?= urlencode($row['no_urut']) ?>"
             class="bg-green-500 text-white px-3 py-1 rounded-md text-sm hover:bg-green-600 transition">
             QR
          </a>
          <button onclick='openEditModal(<?= json_encode($row) ?>)' 
            class="bg-yellow-500 text-white px-3 py-1 rounded-md text-sm hover:bg-yellow-600 transition">
            Edit
          </button>
          <a href="hapus.php?id=<?= $row['id'] ?>&type=donatur"
             onclick="return confirm('Yakin hapus data ini?')" 
             class="bg-red-500 text-white px-3 py-1 rounded-md text-sm hover:bg-red-600 transition">
             Hapus
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Modal Tambah Donatur -->
  <div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center">
    <div class="bg-white p-6 rounded-xl shadow-lg w-96 relative">
      <button onclick="toggleModal(false)" 
              class="absolute top-2 right-3 text-gray-500 hover:text-gray-800 text-xl">&times;</button>
      <h3 class="text-xl font-semibold mb-4 text-gray-800">Tambah Donatur</h3>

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

    <!-- Modal Edit -->
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Edit Donatur</h2>
      <form id="editForm" method="POST">
        <input type="hidden" name="id" id="edit_id">

        <div class="mb-3">
          <label class="block text-gray-700 mb-1">No Urut</label>
          <input type="text" name="no_urut" id="edit_no_urut" class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-3">
          <label class="block text-gray-700 mb-1">Nama</label>
          <input type="text" name="nama" id="edit_nama" class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-3">
          <label class="block text-gray-700 mb-1">Kategori</label>
          <input type="text" name="kategori" id="edit_kategori" class="w-full border rounded-lg p-2">
        </div>

        <div class="flex justify-end gap-2 mt-4">
          <button type="button" onclick="closeModal()" class="bg-gray-300 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</button>
          <button type="submit" name="update" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
        </div>
      </form>
    </div>
  </div>


  <script>
  function toggleModal(show) {
    document.getElementById('modalTambah').classList.toggle('hidden', !show);
  }

  const modal = document.getElementById('editModal');
const idInput = document.getElementById('edit_id');
const noUrutInput = document.getElementById('edit_no_urut');
const namaInput = document.getElementById('edit_nama');
const kategoriInput = document.getElementById('edit_kategori');

function openEditModal(data) {
  idInput.value = data.id;
  noUrutInput.value = data.no_urut;
  namaInput.value = data.nama;
  kategoriInput.value = data.kategori;
  modal.classList.remove('hidden');
}

function closeModal() {
  modal.classList.add('hidden');
}
  </script>

</body>
</html>
