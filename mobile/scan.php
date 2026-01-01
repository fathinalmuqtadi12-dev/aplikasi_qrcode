<?php
// mobile/scan.php
// Pastikan file api_scan.php & update_status.php ada di folder yang sama (mobile/)
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Scan QR - E-Attend</title>

  <!-- Tailwind -->
  <link rel="stylesheet" href="../public/css/output.css">

  <!-- html5-qrcode -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

  <!-- SweetAlert2 for nice popup -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    /* extra small styling for the scanner frame (center box + animated border) */
    .scanner-frame {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(2,6,23,0.6);
    }
    .frame-overlay {
      pointer-events: none;
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    /* animated border ring */
    .ring-anim {
      width: 90%;
      height: 90%;
      border-radius: 12px;
      box-sizing: border-box;
      border: 4px solid rgba(99,102,241,0.25);
      animation: pulseRing 1.8s infinite;
    }
    @keyframes pulseRing {
      0% { box-shadow: 0 0 0 0 rgba(99,102,241,0.12); }
      70% { box-shadow: 0 0 0 18px rgba(99,102,241,0.02); }
      100% { box-shadow: 0 0 0 0 rgba(99,102,241,0); }
    }
    /* small status text */
    .status-bar { min-height: 1.6rem; }
  </style>
</head>
<body class="bg-[#0b1220] text-white min-h-screen font-sans">

  <!-- NAVBAR -->
  <nav class="bg-[#0f1724] border-b border-[#122033] px-4 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
      
      <button id="backBtn" class="text-xl px-2 py-1 rounded-md hover:bg-white/5"><a href="index.php" class= "px-3 py-1 rounded-md font-medium">←</a></button>
      <h1 class="text-lg font-semibold">E-Attend — Scan</h1>
    </div>
    
  </nav>

  <!-- MAIN -->
  <main class="p-4 max-w-lg mx-auto">

    <div class="mt-4">
      <p class="text-lg text-gray-300">Arahkan kamera ke QR.</p>
    </div>

    <!-- scanner area -->
    <div class="mt-4 scanner-frame w-full h-[72vh] bg-black/60 rounded-xl relative">
      <!-- reader (video) -->
      <div id="reader" class="w-full h-full"></div>

      <!-- overlay ring -->
      <div class="frame-overlay">
        <div class="ring-anim"></div>
      </div>
    </div>

    <!-- status -->
    <div class="mt-3 text-center status-bar">
      <span id="status" class="text-sm text-gray-300">Mengaktifkan kamera...</span>
    </div>

    <!-- tips -->
    <div class="mt-3 text-xs text-gray-400">
      <p>- Pastikan pencahayaan cukup dan jangan ada pantulan pada layar.</p>
      <p>- Jika kamera tidak aktif, coba izinkan akses kamera di browser.</p>
    </div>

    <!-- small controls -->
    <div class="mt-4 flex gap-3 justify-center">
      <button id="switchCam" class="bg-white/5 hover:bg-white/10 px-3 py-2 rounded-md text-sm">Ganti Kamera</button>
    </div>

  </main>

<script>


document.addEventListener("DOMContentLoaded", () => {
  const readerElId = "reader";
  const statusEl = document.getElementById("status");
  const toggleTorchBtn = document.getElementById("toggleTorch");
  const switchCamBtn = document.getElementById("switchCam");

  let html5Reader = null;
  let currentCameraId = null;
  let cameras = [];
  let isScanning = true;
  let torchOn = false;
  let cameraIndex = 0;

  // helper: update status text
  function setStatus(text, color = "text-gray-300") {
    statusEl.className = `text-sm ${color}`;
    statusEl.innerText = text;
  }

  // find preferred back camera from list (try labels, else last)
  function pickBackCamera(devs) {
    if (!devs || !devs.length) return null;
    // try find label containing back/rear/environment
    for (let d of devs) {
      const label = (d.label || "").toLowerCase();
      if (label.includes("back") || label.includes("rear") || label.includes("environment")) return d.id;
    }
    // fallback: use last device
    return devs[devs.length - 1].id;
  }

  // adaptive qrbox: ~90% of min(viewfinderWidth, viewfinderHeight)
  function adaptiveQrbox(viewfinderWidth, viewfinderHeight) {
    const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
    const box = Math.floor(minEdge * 0.9);
    return { width: box, height: box };
  }

  // start scanning with specific cameraId
  async function startScanner(cameraId) {
    try {
      if (html5Reader === null) {
        html5Reader = new Html5Qrcode(readerElId, /* verbose= */ false);
      }

      // config: high fps, adaptive qrbox, experimental features
      const config = {
        fps: 25, // tuned for QRIS-like responsiveness
        qrbox: adaptiveQrbox,
        aspectRatio: 1.0,
        experimentalFeatures: { useBarCodeDetectorIfSupported: true } // use built-in if available
      };

      await html5Reader.start(
        cameraId,
        config,
        onDecodeSuccess,
        (err) => {
          // silent errors during scanning (ignore)
        }
      );

      setStatus("Kamera aktif — arahkan ke QR.", "text-green-300");
    } catch (e) {
      console.error("startScanner error:", e);
      setStatus("Gagal mengaktifkan kamera. Periksa izin atau coba refresh.", "text-red-400");
    }
  }

  // stop scanner safely
  async function stopScanner() {
    try {
      if (html5Reader) {
        await html5Reader.stop();
        // clear video element
        html5Reader.clear();
      }
    } catch (e) {
      console.warn("stopScanner:", e);
    }
  }

  // on successful decode
  async function onDecodeSuccess(decodedText, decodedResult) {
    if (!isScanning) return;
    isScanning = false;
    setStatus("QR terdeteksi — memverifikasi...", "text-yellow-300");

    const qrValue = (decodedText || "").trim();

    // call server API to validate
    try {
      const res = await fetch("api_scan.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ qr_code: qrValue })
      });

      const j = await res.json();

      if (j.status === "success") {
        // show nice swal based on tipe
        const tipe = j.tipe; // 'peserta' or 'donatur'
        const data = j.data || {};
        const hadir = j.hadir ? true : false;

        // show success popup
        let htmlDetail = "";
        if (tipe === "donatur") {
          htmlDetail = `<b>${escapeHtml(data.no_urut || "")}</b><br>${escapeHtml(data.nama || "")}<br><small>${escapeHtml(data.kategori || "")}</small>`;
        } else {
          htmlDetail = `<b>${escapeHtml(data.nama_sekolah || "")}</b><br>Jumlah: ${escapeHtml(data.jumlah_peserta || "")}<br>LO: ${escapeHtml(data.liaison_officer || "")}`;
        }

        await Swal.fire({
          icon: "success",
          title: "Teridentifikasi",
          html: htmlDetail + `<p class="mt-2">${hadir ? "Sudah hadir sebelumnya." : "Diabsen sekarang."}</p>`,
          showConfirmButton: false,
          timer: 5000,
          background: "#071028",
          color: "#fff",
        });

        // update status on server (set hadir = 1)
        await fetch("update_status.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id: j.id, tipe: j.tipe })
        }).catch(err => {
          console.warn("update_status error", err);
        });

      } else {
        // unknown QR
        await Swal.fire({
          icon: "error",
          title: "QR Tidak Dikenal",
          text: j.message || "Kode QR tidak ditemukan di database",
          timer: 1600,
          showConfirmButton: false,
          background: "#071028",
          color: "#fff",
        });
      }
    } catch (err) {
      console.error(err);
      await Swal.fire({
        icon: "error",
        title: "Koneksi gagal",
        text: "Gagal menghubungi server.",
        timer: 1400,
        showConfirmButton: false,
        background: "#071028",
        color: "#fff",
      });
    }

    // resume scanning after short delay
    setTimeout(async () => {
      try {
        await stopScanner();
      } catch(e){/* ignore */}
      isScanning = true;
      // restart with same cameraId if available
      if (currentCameraId) startScanner(currentCameraId);
      setStatus("Kamera aktif — arahkan ke QR.", "text-green-300");
    }, 800);
  }

  // escape html helper to avoid XSS injection in popups
  function escapeHtml(unsafe) {
    return String(unsafe || "").replace(/[&<>"'`=\/]/g, function (s) {
      return ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;',
        '`': '&#x60;',
        '=': '&#x3D;'
      })[s];
    });
  }

  // init cameras
  Html5Qrcode.getCameras().then(devs => {
    cameras = devs || [];
    if (!cameras.length) {
      setStatus("Tidak menemukan kamera.", "text-red-400");
      return;
    }

    // attempt to pick back camera
    currentCameraId = pickBackCamera(cameras) || cameras[0].id;
    cameraIndex = cameras.findIndex(c => c.id === currentCameraId);
    startScanner(currentCameraId);
  }).catch(err => {
    console.error("getCameras error", err);
    setStatus("Gagal mengakses kamera. Izinkan akses kamera.", "text-red-400");
  });

  

  // switch camera (front/back)
  switchCamBtn.addEventListener("click", async () => {
    if (!cameras.length) return;
    // choose next camera in list
    cameraIndex = (cameraIndex + 1) % cameras.length;
    currentCameraId = cameras[cameraIndex].id;
    // restart reader
    try {
      await stopScanner();
    } catch(e){}
    isScanning = true;
    startScanner(currentCameraId);
  });

  // cleanup on page unload
  window.addEventListener("beforeunload", async () => {
    try { await stopScanner(); } catch(e){}
  });

});
</script>
</body>
</html>