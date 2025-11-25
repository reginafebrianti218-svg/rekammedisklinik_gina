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

  <!-- 🔍 Form Pencarian & Filter -->
  <form method="GET" class="card p-3 shadow-sm mb-4">
    <div class="row g-3">
      <div class="col-md-3">
        <input type="text" name="nama_pasien" class="form-control" placeholder="Cari nama pasien..." value="<?= htmlspecialchars($nama) ?>">
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="Selesai" <?= $status=="Selesai"?"selected":"" ?>>Selesai</option>
          <option value="Dalam Antrian" <?= $status=="Dalam Antrian"?"selected":"" ?>>Dalam Antrian</option>
        </select>
      </div>
      <div class="col-md-3">
        <input type="date" name="tanggal_kunjungan" class="form-control" value="<?= htmlspecialchars($tanggal) ?>">
      </div>
      <div class="col-md-2">
        <select name="jumlah_kunjungan" class="form-select">
          <option value="">Semua Jumlah</option>
          <option value="1" <?= $jumlah=="1"?"selected":"" ?>>1 Kali</option>
          <option value="2-5" <?= $jumlah=="2-5"?"selected":"" ?>>2-5 Kali</option>
          <option value="lebih5" <?= $jumlah=="lebih5"?"selected":"" ?>>> 5 Kali</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Filter</button>
      </div>
    </div>
  </form>

  <!-- 📊 Tabel Hasil -->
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
          if ($query && $query->num_rows > 0) {
              $no = 1;
              while ($row = $query->fetch_assoc()) {
                  echo "<tr>
                          <td>{$no}</td>
                          <td>{$row['nama_pasien']}</td>
                          <td>{$row['keluhan']}</td>
                          <td>{$row['tanggal_kunjungan']}</td>
                          <td>{$row['status']}</td>
                          <td>{$row['total_kunjungan']}</td>
                          <td><a href='detail.php?id_pasien={$row['id_pasien']}' class='btn btn-info btn-sm'>Detail</a></td>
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