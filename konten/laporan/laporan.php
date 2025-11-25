<?php
include "../backend/database.php";

$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'mingguan';

// Query laporan
if ($jenis == 'mingguan') {
  $sql = "
        SELECT 
            YEAR(tanggal_kunjungan) AS tahun,
            MONTHNAME(tanggal_kunjungan) AS bulan,
            CEIL(DAY(tanggal_kunjungan) / 7) AS minggu_ke,
            COUNT(*) AS total_kunjungan
        FROM kunjungan
        GROUP BY tahun, bulan, minggu_ke
        ORDER BY tahun DESC, MONTH(tanggal_kunjungan), minggu_ke ASC
    ";
} else {
  $sql = "
        SELECT 
            YEAR(tanggal_kunjungan) AS tahun,
            MONTHNAME(tanggal_kunjungan) AS bulan,
            COUNT(*) AS total_kunjungan
        FROM kunjungan
        GROUP BY tahun, bulan
        ORDER BY tahun DESC, MONTH(tanggal_kunjungan) ASC
    ";
}

$hasil = $conn->query($sql);
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Laporan Kunjungan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

  <h3 class="mb-3">Laporan Kunjungan</h3>

  <!-- Tabs -->
  <ul class="nav nav-tabs mb-3">
    <li class="nav-item">
      <a class="nav-link <?= ($jenis == 'mingguan') ? 'active' : '' ?>" href="?jenis=mingguan">Mingguan</a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= ($jenis == 'bulanan') ? 'active' : '' ?>" href="?jenis=bulanan">Bulanan</a>
    </li>
  </ul>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Tahun</th>
            <th>Bulan</th>
            <?php if ($jenis == 'mingguan') echo "<th>Minggu Ke-</th>"; ?>
            <th>Total Kunjungan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($hasil && $hasil->num_rows > 0) {
            $no = 1;
            while ($row = $hasil->fetch_assoc()) {
              echo "<tr>
                      <td>{$no}</td>
                      <td>{$row['tahun']}</td>
                      <td>{$row['bulan']}</td>";
              if ($jenis == 'mingguan') echo "<td>{$row['minggu_ke']}</td>";
              echo "<td>{$row['total_kunjungan']}</td>
                  </tr>";
              $no++;
            }
          } else {
            $colspan = ($jenis == 'mingguan') ? 5 : 4;
            echo "<tr><td colspan='{$colspan}' class='text-center'>Belum ada data kunjungan</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>

</html>