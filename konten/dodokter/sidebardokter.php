<?php
session_start();

if (!isset($_SESSION['id_admin']) || $_SESSION['role'] !== 'dokter') {
  header("Location: ../../login.php");
  exit();
}

$nama_dokter = $_SESSION['username']; // karena kolomnya hanya username
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Dokter</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      min-height: 100vh;
      background-color: #f8f9fa;
      margin: 0;
    }

    .sidebar {
      width: 240px;
      background-color: #00213c;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      padding-top: 20px;
      overflow-y: auto;
    }

    .sidebar-header {
      padding: 15px;
      text-align: center;
    }

    .sidebar-header h5 {
      margin: 0;
      font-weight: 600;
      font-size: 18px;
    }

    .sidebar a {
      color: white;
      padding: 12px 20px;
      display: block;
      font-size: 15px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .content {
      margin-left: 240px;
      padding: 20px;
    }

    iframe {
      width: 100%;
      height: calc(100vh - 20px);
      border: none;
    }

    /* HEADER ATAS KONTEN */
    .header-top {
      position: fixed;
      left: 240px;
      top: 0;
      width: calc(100% - 240px);
      background: #00213c;
      color: white;
      padding: 20px 30px;
      z-index: 10;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .header-title h3 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
    }

    .header-title p {
      margin: 5px 0 0;
      font-size: 18px;
      font-weight: 600;
    }

    .header-title small {
      color: #d6e2ff;
    }

    .content {
      position: fixed;
      top: 110px;
      /* TURUN DARI HEADER */
      /* left: 240px; */
      width: calc(100% - 240px);
      height: calc(100vh - 110px);
      overflow: hidden;
    }

    iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
</head>

<body>

  <div class="sidebar">

    <div class="sidebar-header">
      <h5>Halo, Dokter</h5>
      <div style="font-size:14px; opacity:0.8;">
        <?= htmlspecialchars($nama_dokter) ?>
      </div>
    </div>

    <a href="../dashboard/dashboard.php" target="dokterFrame">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="kunjungandokter.php" target="dokterFrame">
      <i class="bi bi-clipboard2-pulse"></i> Kunjungan Saya
    </a>

    <a href="profildokter.php" target="dokterFrame">
      <i class="bi bi-person"></i> Profil Dokter
    </a>

    <a href="#" id="logoutBtn"><i class="bi bi-box-arrow-right"></i> Logout</a>


  </div>
  <!-- LOGOUT -->
  <script>
    document.getElementById('logoutBtn').addEventListener('click', function(e) {
      e.preventDefault();
      Swal.fire({
        title: 'Yakin mau logout?',
        text: "Kamu akan keluar dari sistem.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, logout',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = '../../login.php';
        }
      });
    });
  </script>

  <!-- ===== HEADER ATAS ===== -->
  <div class="header-top">
    <div class="header-title">
      <h3 style="margin:0;font-weight:700;font-size:20px;">
        Halo, <?= htmlspecialchars($nama_dokter) ?>
      </h3>
      <small style="color:#d6e2ff;">
        Selamat bertugas. Gunakan menu di kiri untuk mengelola kunjungan & profil.
      </small>
    </div>

  </div>
  <div class="content">
    <iframe src="../dashboard/dashboard.php" name="dokterFrame"></iframe>
  </div>

</body>

</html>