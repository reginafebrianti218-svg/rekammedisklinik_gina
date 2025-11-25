<?php
  session_start();
  if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
  }
  
?>
<?php
include '../backend/database.php';

$id_dokter = $_GET['id_dokter'] ?? null;
if (!$id_dokter) {
  die("ID Dokter tidak ditemukan!");
}

$query = "SELECT * FROM dokter WHERE id_dokter = '$id_dokter'";
$result = mysqli_query($conn, $query);
$dokter = mysqli_fetch_assoc($result);

if (!$dokter) {
  die("Data dokter tidak ditemukan!");
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Dokter - Klinik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      :root {
            --bs-primary: #082f49;
            --bs-primary-rgb: 8, 47, 73;
        }

        /* Gaya header tabel agar biru penuh */
        thead.table-primary th {
            background-color: #082f49 !important;
            /* sama dengan sidebar */
            color: white !important;
            border-color: #082f49 !important;
            text-align: center;
            vertical-align: middle;
        }
  </style>
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow-lg border-0">
      <div class="card-header text-white" style="background-color: #082f49;">
        <h5 class="m-0"><i class="bi bi-pencil-square"></i> Edit Data Dokter</h5>
      </div>
      <div class="card-body">
        <form action="../backend/updatedokter.php" method="POST">
          <input type="hidden" name="id_dokter" value="<?= $dokter['id_dokter'] ?>">

          <div class="mb-3">
            <label class="form-label">Nama Dokter</label>
            <input type="text" name="nama_dokter" value="<?= htmlspecialchars($dokter['nama_dokter']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Spesialis</label>
            <input type="text" name="spesialis" value="<?= htmlspecialchars($dokter['spesialis']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nomor SIP</label>
            <input type="text" name="no_sip" value="<?= htmlspecialchars($dokter['no_sip']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="no_telepon" value="<?= htmlspecialchars($dokter['no_telepon']) ?>" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Jadwal Praktek</label>
            <input type="text" name="jadwal_praktek" value="<?= htmlspecialchars($dokter['jadwal_praktek']) ?>" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="Aktif" <?= $dokter['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
              <option value="Cuti" <?= $dokter['status'] == 'Cuti' ? 'selected' : '' ?>>Cuti</option>
              <option value="Nonaktif" <?= $dokter['status'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <a href="dokter.php" class="btn btn-secondary">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn text-white" name="simpan" style="background-color: #082f49;">
              <i class="bi bi-save"></i> Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
