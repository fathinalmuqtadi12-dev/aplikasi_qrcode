<?php
require '../config.php';

// Statistik
$totalPeserta = $conn->query("SELECT COUNT(*) AS jml FROM peserta")->fetch_assoc()['jml'];
$hadirPeserta = $conn->query("SELECT COUNT(*) AS jml FROM peserta WHERE status_hadir=1")->fetch_assoc()['jml'];
$belumPeserta = $conn->query("SELECT COUNT(*) AS jml FROM peserta WHERE status_hadir=0")->fetch_assoc()['jml'];

$totalDonatur = $conn->query("SELECT COUNT(*) AS jml FROM donatur")->fetch_assoc()['jml'];
$hadirDonatur = $conn->query("SELECT COUNT(*) AS jml FROM donatur WHERE status_hadir=1")->fetch_assoc()['jml'];
$belumDonatur = $conn->query("SELECT COUNT(*) AS jml FROM donatur WHERE status_hadir=0")->fetch_assoc()['jml'];

// Data awal (default Donatur)
$dataHadir = $conn->query("SELECT * FROM donatur WHERE status_hadir=1 ORDER BY id DESC");
$dataBelum = $conn->query("SELECT * FROM donatur WHERE status_hadir=0 ORDER BY nama ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dolanan Yok! 10 QR Code</title>
  <link rel="stylesheet" href="../public/css/output.css">
  <script></script>
</head>
<body class="bg-[#0f172a] text-white font-sans">

<div class="bottom-0 left-1/2 fixed -translate-y-1/2 -translate-x-1/2 ">
<a href="scan.php" class="flex bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-2 py-2 rounded-full w-20 h-20 z-30  ">
  <img src="../src/qr.png" alt="">
</a>
</div>

  <nav class="bg-[#1e293b] px-5 py-3 flex justify-between items-center shadow-md">
    <div class="flex items-center gap-3">
      <button id="menuBtn" class="text-2xl">&#9776;</button>
      <h1 class="text-xl font-bold">Dolanan Yok! 10 QR Code</h1>
    </div>
    
  </nav>

  
  <aside id="sidebar" class="fixed top-0 left-0 h-full w-60 bg-[#1e293b] p-5 transform -translate-x-full transition-transform duration-300 z-50">
    <h2 class="text-lg font-bold mb-4">Menu</h2>
    <ul class="space-y-3">
      <li><button onclick="showPage('peserta')" class="w-full text-left px-3 py-2 bg-[#1e293b] text-white font-semibold rounded hover:bg-yellow-600 transtition">Peserta</button></li>
      <li><button onclick="showPage('donatur')" class="w-full text-left px-3 py-2 bg-[#1e293b] text-white font-semibold rounded hover:bg-blue-700 transtition">Donatur</button></li>
    </ul>
  </aside>

  <!-- Overlay -->
  <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>

  <!-- 🧭 MAIN CONTENT -->
  <main class="p-5 space-y-5">
    

  <form class="max-w-md mx-auto">   
    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
    <div class="relative">
        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        <input type="search" id="default-search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search Nama, No-Urut" required />
        <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
    </div>
</form>

   
   
    <!-- Statistik -->
    <div class="grid grid-cols-2 gap-4">
      <div class="bg-[#1e293b] p-4 rounded-lg text-center shadow">
        <h3 class="text-gray-300 mb-1">Peserta</h3>
        <p class="text-yellow-400 text-2xl font-bold"><?= $hadirPeserta ?>/<?= $totalPeserta ?></p>
      </div>
      <div class="bg-[#1e293b] p-4 rounded-lg text-center shadow">
        <h3 class="text-gray-300 mb-1">Donatur</h3>
        <p class="text-blue-400 text-2xl font-bold"><?= $hadirDonatur ?>/<?= $totalDonatur ?></p>
      </div>
    </div>
    

    <!-- Judul -->
    <h2 id="judulSection" class="text-xl font-semibold mt-4">Donatur</h2>

    <!-- Toggle -->
    <div class="flex justify-center gap-3 mb-4">
      <button id="btnBelum" onclick="toggleStatus('belum')" class="bg-red-600 px-4 py-1 rounded font-semibold">Belum Hadir</button>
      <button id="btnHadir" onclick="toggleStatus('hadir')" class="bg-green-600 px-4 py-1 rounded font-semibold opacity-60">Sudah Hadir</button>
    </div>

    <!-- List Data -->
    <div id="listData" class="space-y-3 "></div>
  </main>

<!-- MODAL DETAIL -->
<div id="detailModal" class="hidden fixed inset-0 bg-black/60 flex flex-col items-center justify-center z-50 p-4">
  <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 relative">
    <h2 id="modalTitle" class="text-xl font-bold text-blue-700 mb-3"></h2>
    <div id="modalContent" class="text-gray-700 space-y-1"></div>

    <div class="flex justify-end mt-5">
      <button id="btnCancelPresence" 
        class="hidden  bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
        Batalkan Kehadiran
      </button>
    </div>
  </div>
  <h5 class="text-sm justify-center text-sky-50 mb-4 mt-10"> Ketuk Bagian Luar Untuk Menutup Pop Up</h5>
</div>


  <!-- 🍔 JS -->
  <script>
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menuBtn');
    const overlay = document.getElementById('overlay');
    const listData = document.getElementById('listData');
    const judulSection = document.getElementById('judulSection');

    let currentType = 'donatur';
    let currentStatus = 'belum';

    // Dummy loader first
    document.addEventListener('DOMContentLoaded', () => {
      loadData();
    });

    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('-translate-x-full');
      overlay.classList.toggle('hidden');
    });

  
    function showPage(type) {
      currentType = type;
      judulSection.textContent = type.charAt(0).toUpperCase() + type.slice(1);
      loadData();
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    }

    function toggleStatus(status) {
      currentStatus = status;
      document.getElementById('btnBelum').classList.toggle('opacity-60', status !== 'belum');
      document.getElementById('btnHadir').classList.toggle('opacity-60', status !== 'hadir');
      loadData();
    }
    async function loadData() {
  listData.innerHTML = `<p class='text-gray-400 text-center mt-5'>Sek Sabarrr....</p>`;
  try {
    const keyword = document.getElementById('default-search').value.trim();
    const res = await fetch(`get_stats.php?type=${currentType}&status=${currentStatus}&keyword=${encodeURIComponent(keyword)}`);
    const data = await res.json();

    if (!data.length) {
      listData.innerHTML = `<p class='text-gray-400 text-center mt-5'>Tidak ada data ${currentStatus} hadir.</p>`;
      return;
    }

    listData.innerHTML = data.map(item => {
      const safeData = encodeURIComponent(JSON.stringify({ ...item, tipe: currentType }));
      const clickAttr = `onclick='handleClick("${safeData}")' style="cursor:pointer;"`;

      return `
        <div ${clickAttr} 
             class='bg-[#1e293b] p-3 rounded-lg shadow flex justify-between items-center hover:bg-[#334155] transition'>
          <div>
            <p class='font-semibold text-white text-sm'>
              ${item.no_urut ? item.no_urut + " - " : ""}${item.nama ?? item.nama_sekolah}
            </p>
            <p class='text-gray-400 text-xs'>
              ${item.kategori ?? 'LO: ' + (item.liaison_officer ?? '-')}
            </p>
          </div>
          <span class='text-sm font-semibold ${currentStatus === 'hadir' ? 'text-green-400' : 'text-red-400'}'>
            ${currentStatus === 'hadir' ? 'Hadir' : 'Belum'}
          </span>
        </div>
      `;
    }).join('');

  } catch (err) {
    console.error(err);
    listData.innerHTML = `<p class='text-red-400 text-center'>Gagal memuat data.</p>`;
  }
}

// ✅ taruh di luar loadData()
function handleClick(encodedData) {
  try {
    const data = JSON.parse(decodeURIComponent(encodedData));
    openDetailModal(data);
  } catch (e) {
    console.error('Gagal membuka detail:', e);
  }

  
}
  </script>
  <script>
let currentData = null;

function openDetailModal(data) {
  currentData = data;
  const modal = document.getElementById('detailModal');
  const content = document.getElementById('modalContent');
  const title = document.getElementById('modalTitle');
  const btnCancel = document.getElementById('btnCancelPresence');
  

  // tampilkan judul
  title.innerText = data.tipe === 'donatur' ? data.nama : data.nama_sekolah;

  // isi konten sesuai tipe
  if (data.tipe === 'donatur') {
    content.innerHTML = `
      <p><b>No Urut:</b> ${data.no_urut}</p>
      <p><b>Nama:</b> ${data.nama}</p>
      <p><b>Kategori:</b> ${data.kategori}</p>
      <p><b>Status:</b> ${data.status_hadir == 1 ? '✅ Hadir' : '❌ Belum Hadir'}</p>
    `;
  } else {
    content.innerHTML = `
      <p><b>Nama Sekolah:</b> ${data.nama_sekolah}</p>
      <p><b>Nama Pembina:</b> ${data.nama_pembina}</p>
      <p><b>Kategori:</b> ${data.kategori}</p>
      <p><b>Jumlah Peserta:</b> ${data.jumlah_peserta}</p>
      <p><b>Liaison Officer:</b> ${data.liaison_officer}</p>
      <p><b>Status:</b> ${data.status_hadir == 1 ? '✅ Hadir' : '❌ Belum Hadir'}</p>
    `;
  }

  // tombol hanya aktif kalau sudah hadir
  if (data.status_hadir == 1) {
    btnCancel.classList.remove('hidden');
    btnCancel.onclick = () => {
      if (confirm('Yakin ta iki dibatalno?')) {
        fetch(`../admin/toggle_hadir.php?type=${data.tipe}&id=${data.id}&to=0`)
          .then(() => {
            alert('wess batalll!');
            window.location.reload();
          })
          .catch(() => alert('Terjadi kesalahan saat mengubah status.'));
      }
    };
  } else {
    btnCancel.classList.add('hidden');
  }

  modal.classList.remove('hidden'); 
  document.getElementById('detailModal').addEventListener('click', (e) => {
  if (e.target.id === 'detailModal') {
    closeModal();
  }
});
function closeModal() {
  const modal = document.getElementById('detailModal');
  modal.classList.add('hidden');
}

}
// tangani pencarian
document.getElementById('default-search').addEventListener('submit', (e) => {
  e.preventDefault();
  loadData(); // panggil ulang data dengan keyword baru
});

// biar realtime (pas diketik langsung nyaring)
document.getElementById('default-search').addEventListener('input', () => {
  loadData();
});

</script>
</body>
</html>
