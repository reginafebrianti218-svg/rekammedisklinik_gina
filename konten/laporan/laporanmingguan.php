<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Mingguan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <?php
   include '../backend/laporanmingguan2.php'
  ?>
  <h3 class="mb-3">Laporan Mingguan</h3>
  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Tahun</th>
            <th>Bulan</th>
            <th>Minggu Ke-</th>
            <th>Total Kunjungan</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if ($hasil->num_rows > 0) {
              $no = 1;
              while($row = $hasil->fetch_assoc()) {
                  echo "<tr>
                      <td>{$no}</td>
                      <td>{$row['tahun']}</td>
                      <td>{$row['bulan']}</td>
                      <td>{$row['minggu_ke']}</td>
                      <td>{$row['total_kunjungan']}</td>
                  </tr>";
                  $no++;
              }
          } else {
              echo "<tr><td colspan='5' class='text-center'>Belum ada data kunjungan</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
