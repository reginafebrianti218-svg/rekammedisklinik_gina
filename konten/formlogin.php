<?php
include 'backend/database.php';

// ambil filter dari form
$nama    = $_GET['nama_pasien'] ?? '';
$status  = $_GET['status'] ?? '';
$tanggal = $_GET['tanggal_kunjungan'] ?? '';
$jumlah  = $_GET['jumlah_kunjungan'] ?? '';

// query dasar
$sql = "
SELECT p.id_pasien, 
       p.nama, 
       k.keluhan,
       k.tanggal_kunjungan,
       k.status,
       COUNT(k.id_kunjungan) AS total_kunjungan
FROM pasien p
LEFT JOIN kunjungan k ON p.id_pasien = k.pasien_id
WHERE 1=1";

// array untuk prepared statement
$params = [];
$types = "";

// filter nama
if (!empty($nama)) {
    $sql .= " AND p.nama LIKE ?";
    $params[] = "%$nama%";
    $types .= "s";
}

// filter status
if (!empty($status)) {
    $sql .= " AND k.status = ?";
    $params[] = $status;
    $types .= "s";
}

// filter tanggal
if (!empty($tanggal)) {
    $sql .= " AND DATE(k.tanggal_kunjungan) = ?";
    $params[] = $tanggal;
    $types .= "s";
}

// GROUP BY
$sql .= " GROUP BY p.id_pasien, p.nama, k.keluhan, k.tanggal_kunjungan, k.status";

// filter jumlah kunjungan pakai HAVING
if (!empty($jumlah)) {
    if ($jumlah === '1') {
        $sql .= " HAVING total_kunjungan = 1";
    } elseif ($jumlah === '2-5') {
        $sql .= " HAVING total_kunjungan BETWEEN 2 AND 5";
    } elseif ($jumlah === 'lebih5') {
        $sql .= " HAVING total_kunjungan > 5";
    }
}

// ORDER BY
$sql .= " ORDER BY total_kunjungan DESC";

// prepare statement
$stmt = $conn->prepare($sql);

// bind params jika ada
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

// eksekusi
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Kunjungan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="mb-4 text-center">📋 Riwayat & Pencarian Kunjungan Pasien</h2>

    <!-- Form Pencarian & Filter -->
    <form method="GET" class="card p-3 shadow-sm mb-4">
      <div class="row g-3">
        <div class="col-md-3">
          <input type="text" name="nama_pasien" class="form-control" placeholder="Cari nama pasien..." value="<?= htmlspecialchars($nama) ?>">
        </div>
        <div class="col-md-2">
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="Selesai" <?= $status == "Selesai" ? "selected" : "" ?>>Selesai</option>
            <option value="Dalam Antrian" <?= $status == "Dalam Antrian" ? "selected" : "" ?>>Dalam Antrian</option>
          </select>
        </div>
        <div class="col-md-3">
          <input type="date" name="tanggal_kunjungan" class="form-control" value="<?= htmlspecialchars($tanggal) ?>">
        </div>
        <div class="col-md-2">
          <select name="jumlah_kunjungan" class="form-select">
            <option value="">Semua Jumlah</option>
            <option value="1" <?= $jumlah == "1" ? "selected" : "" ?>>1 Kali</option>
            <option value="2-5" <?= $jumlah == "2-5" ? "selected" : "" ?>>2-5 Kali</option>
            <option value="lebih5" <?= $jumlah == "lebih5" ? "selected" : "" ?>>> 5 Kali</option>
          </select>
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" class="btn btn-primary">Filter</button>
        </div>
      </div>
    </form>

    <!-- Tabel Hasil -->
    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead class="table-primary">
            <tr>
              <th>No</th>
              <th>Nama Pasien</th>
              <th>Keluhan</th>
              <th>Tanggal Kunjungan</th>
              <th>Status</th>
              <th>Total Kunjungan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>
                <td>{$no}</td>
                <td>{$row['nama']}</td>
                <td>{$row['keluhan']}</td>
                <td>{$row['tanggal_kunjungan']}</td>
                <td>{$row['status']}</td>
                <td>{$row['total_kunjungan']}</td>
                <td><a href='#' class='btn btn-info btn-sm'>Detail</a></td>
              </tr>";
                $no++;
              }
            } else {
              echo "<tr><td colspan='7' class='text-center'>Data tidak ditemukan</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>

<?php $stmt->close(); ?>
