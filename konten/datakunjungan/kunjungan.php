<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: login.php");
  exit();
}

?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Kunjungan - Klinik</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --bs-primary: #082f49;
      --bs-primary-rgb: 8, 47, 73;
    }

    thead.table-primary th {
      background-color: #082f49 !important;
      color: white !important;
      border-color: #082f49 !important;
      text-align: center;
      vertical-align: middle;
    }

    table {
      border-collapse: collapse !important;
      width: 100%;
    }

    .table-hover tbody tr:hover {
      background-color: #f3f7fa !important;
    }

    .btn-primary {
      background-color: #082f49 !important;
      border-color: #082f49 !important;
    }

    .btn-primary:hover {
      background-color: #0b456e !important;
      border-color: #0b456e !important;
    }
  </style>
</head>

<body>

  <?php
  include '../backend/readkunjungan.php'
  ?>
  <div class="content container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Daftar Kunjungan</h4>
      <!-- <a class="btn btn-primary" href="formkunjungan.php" role="button">
        Tambah Kunjungan Pasien
      </a> -->
    </div>

    <!-- 🔍 Form pencarian -->
    <form method="GET" class="d-flex mb-3" role="search">
      <input type="search" id="liveSearch" name="keyword" class="form-control me-2" placeholder="Cari nama pasien..."
        value="<?= htmlspecialchars($keyword) ?>" autocomplete="off">
      <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
    </form>

    <div class="card">
      <div class="card-body table-responsive">
        <table id="dataTable" class="table table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>No</th>
              <th>Nama Pasien</th>
              <th>Keluhan</th>
              <th>Nama Dokter</th>
              <th>Diagnosa</th>
              <th>Tindakan</th>
              <th>Tanggal Kunjungan</th>
              <th>Status</th>
              <th colspan="3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($hasil->num_rows > 0): ?>
              <?php while ($row = $hasil->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <?= htmlspecialchars($row['nama_pasien']); ?><br>
                    <small class="text-muted">NIK: <?= htmlspecialchars($row['nik_pasien']); ?></small>
                  </td>
                  <td><?= htmlspecialchars($row['keluhan'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($row['nama_dokter'] ?? '-') ?></td>
                  <td>
                    <?php if (empty($row['diagnosa'])): ?>
                      <span style="color:#999; font-style:italic;">menunggu dokter / belum diperiksa</span>
                    <?php else: ?>
                      <?= htmlspecialchars($row['diagnosa']) ?>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if (empty($row['tindakan'])): ?>
                      <span style="color:#999; font-style:italic;">menunggu dokter / belum diperiksa</span>
                    <?php else: ?>
                      <?= htmlspecialchars($row['tindakan']) ?>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php
                    $tgl = $row['tanggal_kunjungan'] ?? '';
                    if (!empty($tgl) && $tgl != '0000-00-00 00:00:00') {
                      echo date('d-m-Y H:i:s', strtotime($tgl));
                    } else {
                      echo '-';
                    }
                    ?>
                  </td>

                  <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
                  <td>
                    <a href="formupdatekunjungan.php?id_kunjungan=<?= $row['id_kunjungan'] ?>"><i class="bi bi-pencil-square"></i></a>
                  </td>
                  <td>
                    <a href="../backend/deletekunjungan.php?id_kunjungan=<?= $row['id_kunjungan'] ?>"
                      onclick="return confirm('Apakah Anda yakin ingin menghapus kunjungan <?= htmlspecialchars($row['nama_pasien']) ?>?');"
                      class="text-danger">
                      <i class="bi bi-trash"></i> 
                    </a>
                  </td>

                  <td>
                    <a href="dedetail.php?id_kunjungan=<?= $row['id_kunjungan'] ?>" class="btn btn-primary btn-sm">Detail</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="10" class="text-center text-muted">Data tidak ditemukan</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script>
    document.getElementById("liveSearch").addEventListener("keyup", function() {
      let input = this.value.toLowerCase();
      let rows = document.querySelectorAll("#dataTable tbody tr");

      rows.forEach(function(row) {
        let text = row.textContent.toLowerCase();
        if (text.indexOf(input) > -1) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>