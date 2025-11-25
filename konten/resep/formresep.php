<?php
// formresep.php
include "../backend/database.php"; // pastikan path benar

// Ambil id_kunjungan (aman)
$id_kunjungan = isset($_GET['id_kunjungan']) ? intval($_GET['id_kunjungan']) : 0;
$pasien_nama = '-';

if ($id_kunjungan) {
    $sql = "SELECT k.id_kunjungan, p.nama AS nama_pasien
            FROM kunjungan k
            LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
            WHERE k.id_kunjungan = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_kunjungan);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $pasien_nama = $row['nama_pasien'] ?? ($row['nama'] ?? '-');
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Resep</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h4>Tambah Resep <?= $id_kunjungan ? "untuk: " . htmlspecialchars($pasien_nama) : "" ?></h4>

  <?php if (!$id_kunjungan): ?>
    <div class="alert alert-warning">ID kunjungan tidak ditemukan. Buka halaman ini melalui tombol "Tambah Resep" pada detail kunjungan.</div>
  <?php endif; ?>

  <form action="../backend/addresep.php" method="POST">
    <input type="hidden" name="id_kunjungan" value="<?= htmlspecialchars($id_kunjungan) ?>">

    <div class="mb-3">
      <label for="catatan_dokter" class="form-label">Catatan Dokter</label>
      <textarea id="catatan_dokter" name="catatan_dokter" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <h6>Detail Obat</h6>
      <div id="obat-list">
        <div class="row mb-2 obat-row">
          <div class="col-md-4"><input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" required></div>
          <div class="col-md-2"><input type="text" name="dosis[]" class="form-control" placeholder="Dosis" required></div>
          <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required min="1"></div>
          <div class="col-md-3"><input type="text" name="cara_pakai[]" class="form-control" placeholder="Cara Pakai" required></div>
          <div class="col-md-1"><button type="button" class="btn btn-danger btn-sm remove-obat">-</button></div>
        </div>
      </div>

      <button type="button" id="add-obat" class="btn btn-secondary btn-sm">Tambah Obat</button>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" name="simpan" class="btn btn-primary">Simpan Resep</button>
      <a href="../../konten/datakunjungan/kunjungan.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<script>
document.getElementById('add-obat').addEventListener('click', function () {
  const list = document.getElementById('obat-list');
  const row = document.createElement('div');
  row.className = 'row mb-2 obat-row';
  row.innerHTML = `
    <div class="col-md-4"><input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" required></div>
    <div class="col-md-2"><input type="text" name="dosis[]" class="form-control" placeholder="Dosis" required></div>
    <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required min="1"></div>
    <div class="col-md-3"><input type="text" name="cara_pakai[]" class="form-control" placeholder="Cara Pakai" required></div>
    <div class="col-md-1"><button type="button" class="btn btn-danger btn-sm remove-obat">-</button></div>
  `;
  list.appendChild(row);
});

document.addEventListener('click', function(e){
  if (e.target.classList.contains('remove-obat')) {
    const row = e.target.closest('.obat-row');
    if (row) row.remove();
  }
});
</script>
</body>
</html>
