<?php
require __DIR__ . '/../config.php';

// Ambil data total hadir / belum hadir
$count = $conn->query("
  SELECT 
    SUM(status_hadir='Hadir' AND kategori='Peserta') AS peserta_hadir,
    SUM(status_hadir='Belum Hadir' AND kategori='Peserta') AS peserta_belum,
    SUM(status_hadir='Hadir' AND kategori IN ('Silver','Gold','Platinum')) AS donatur_hadir,
    SUM(status_hadir='Belum Hadir' AND kategori IN ('Silver','Gold','Platinum')) AS donatur_belum
  FROM peserta
")->fetch_assoc();  
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - E-Attend</title>

  <link rel="stylesheet" href="../public/css/output.css?v=<?php echo time(); ?>">
  <style>
    .stats-grid { 
      display:grid; 
      grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); 
      gap:1rem;
    }
    .stat-card {
      background:#fff;
      border-radius:16px;
      box-shadow:0 3px 8px rgba(0,0,0,0.08);
      padding:1rem;
      text-align:center;
    }
    .stat-card h2 { color:#0d6efd; margin-bottom:.3rem; }
  </style>
</head>
<body class="">
<div class="fixed left-0 top-0 h-full w-56 bg-blue-600 text-white flex flex-col p-5">
    <h2 class="text-xl font-bold mb-8">E-Attend</h2>
    <a href="index.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Dashboard</a>
    <a href="peserta.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transtition">Peserta</a>
    <a href="donatur.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Donatur</a>
    <a href="import.php" class="mb-2 px-3 py-2 rounded hover:bg-blue-700 transition">Import CSV</a>
  </div>

<div class="main flex flex-col ml-56 p-8">
  <div class="topbar"><h1 class="flex font-bold text-2xl">Dashboard</h1></div>
  <div class="content">
    <div class="stats-grid">
      <div class="stat-card">
        <h2><?= $count['peserta_hadir'] ?></h2>
        <p>Peserta Hadir</p>
      </div>
      <div class="stat-card">
        <h2><?= $count['peserta_belum'] ?></h2>
        <p>Peserta Belum Hadir</p>
      </div>
      <div class="stat-card">
        <h2><?= $count['donatur_hadir'] ?></h2>
        <p>Donatur Hadir</p>
      </div>
      <div class="stat-card">
        <h2><?= $count['donatur_belum'] ?></h2>
        <p>Donatur Belum Hadir</p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
