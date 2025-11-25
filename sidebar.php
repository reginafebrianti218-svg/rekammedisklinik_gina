<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Klinik</title>

  <!-- CSS & ICON -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      margin: 0;
      background: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
    }

    /* SIDEBAR */
    .sidebar {
      width: 240px;
      background-color: #00213c;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      overflow-y: auto;
      padding-top: 20px;
    }

    .sidebar-header {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 15px 10px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .sidebar-header img {
      width: 45px;
      height: 45px;
      margin-right: 10px;
    }

    .sidebar-header h5 {
      font-size: 20px;
      margin: 0;
      font-weight: 600;
    }

    .sidebar a {
      color: #fff;
      padding: 10px 20px;
      display: block;
      text-decoration: none;
      font-size: 15px;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .submenu a {
      padding-left: 35px;
      font-size: 14px;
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

    /* AREA KONTEN */
    .content {
      position: fixed;
      top: 110px;
      /* TURUN DARI HEADER */
      left: 240px;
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

  <!-- ===== SIDEBAR ===== -->
  <div class="sidebar">

    <div class="sidebar-header">
      <img src="kliniklogoo.png" alt="Logo Klinik">
      <h5>Klinik</h5>
    </div>

    <a href="konten/dashboard/dashboard.php" target="kontenFrame"><i class="bi bi-house"></i> Dashboard</a>

    <a data-bs-toggle="collapse" href="#menudokter"><i class="fa-solid fa-user-doctor"></i> Dokter</a>
    <div class="collapse submenu" id="menudokter">
      <a href="konten/datadokter/dokter.php" target="kontenFrame"><i class="fa-solid fa-list"></i> Data Dokter</a>
      <a href="konten/datadokter/formdokter.php" target="kontenFrame"><i class="fa-solid fa-user-plus"></i> Tambah Dokter</a>
    </div>

    <a data-bs-toggle="collapse" href="#menupasien"><i class="bi bi-person-lines-fill"></i> Pasien</a>
    <div class="collapse submenu" id="menupasien">
      <a href="konten/datapasien/datapasien.php" target="kontenFrame"><i class="bi bi-people"></i> Data Pasien</a>
      <a href="konten/datapasien/formpasien.php" target="kontenFrame"><i class="bi bi-person-add"></i> Tambah Pasien</a>
    </div>

    <a data-bs-toggle="collapse" href="#menukunjungan"><i class="bi bi-clipboard-heart-fill"></i> Kunjungan</a>
    <div class="collapse submenu" id="menukunjungan">
      <a href="konten/datakunjungan/kunjungan.php" target="kontenFrame"><i class="bi bi-clipboard-heart-fill"></i></i> Data Kunjungan</a>
      <a href="konten/datakunjungan/formkunjungan.php" target="kontenFrame"><i class="bi bi-plus-square"></i> Tambah Kunjungan</a>
    </div>

    <a href="konten/lapooran.php" target="kontenFrame"><i class="bi bi-clipboard-data"></i> Laporan</a>
    <!-- <a href="dataakun.php" target="kontenFrame"><i class="bi bi-person-gear"></i> Kelola akun</a> -->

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
          window.location.href = 'login.php';
        }
      });
    });
  </script>

  <!-- ===== HEADER ATAS ===== -->
  <div class="header-top">
    <div class="header-title">

      <p>Halo, Admin Klinik</p>
      <small>Kelola seluruh data klinik secara cepat, akurat, dan terpusat untuk mendukung pelayanan yang lebih efisien.</small>
    </div>
  </div>

  <!-- ===== AREA KONTEN ===== -->
  <div class="content">
    <iframe src="konten/dashboard/dashboard.php" name="kontenFrame"></iframe>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>