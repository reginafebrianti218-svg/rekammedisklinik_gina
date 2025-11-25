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
  <title>Data Pasien - Klinik</title>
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

    .btn-primary {
      background-color: #082f49 !important;
      border-color: #082f49 !important;
    }

    .btn-primary:hover {
      background-color: #0b456e !important;
      border-color: #0b456e !important;
    }

    .table-hover tbody tr:hover {
      background-color: #f3f7fa !important;
    }
  </style>
</head>

<body>
  <?php include '../backend/readpasien1.php'; ?>



  <div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Daftar Pasien</h4>
      <!-- <a class="btn btn-primary" href="formpasien.php" role="button">Tambah Pasien</a> -->
    </div>

    <!-- Form pencarian -->
    <form method="GET" class="d-flex mb-3" role="search">
      <input type="search" id="liveSearch" name="keyword" class="form-control me-2" placeholder="Cari nama, alamat, atau BPJS..."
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
              <th>NIK</th>
              <th>Alamat</th>
              <th>Tanggal Lahir</th>
              <th>No Telepon</th>
              <th>Jenis Kelamin</th>
              <th>No BPJS</th>
              <th>Status</th>
              <th colspan="2">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($hasil->num_rows > 0): ?>
              <?php while ($data = $hasil->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <?= htmlspecialchars($data['nama_pasien'] ?? '-') ?><br>
                    <small class="text-muted">NIK: <?= htmlspecialchars($data['nik_pasien'] ?? '-') ?></small>
                  </td>
                  <td><?= htmlspecialchars($data['nik_pasien'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($data['alamat'] ?? '-') ?></td>
                  <td>
                    <?php
                    $tgl = $data['tanggal_lahir'] ?? '';
                    echo (!empty($tgl) && $tgl != '0000-00-00') ? date('d-m-Y', strtotime($tgl)) : '-';
                    ?>
                  </td>
                  <td><?= htmlspecialchars($data['no_telepon'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($data['jenis_kelamin'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($data['no_bpjs'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($data['status'] ?? '-') ?></td>
                  <td>
                    <a href="formupdatepasien.php?id_pasien=<?= $data['id_pasien'] ?>"><i class="bi bi-pencil-square"></i></a>
                  </td>
                  <!-- <td><a href="../backend/deletepasien.php?id_pasien=<?= $data['id_pasien'] ?>"><i class="bi bi-trash text-danger"></i></a></td> -->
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