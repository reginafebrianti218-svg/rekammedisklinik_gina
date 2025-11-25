<?php
include "../backend/database.php";

// ambil id_resep dari URL
$id_resep = $_GET['id_resep'] ?? '';
if (!$id_resep) die("ID resep tidak ditemukan!");

// ambil data resep
$res = $conn->query("SELECT * FROM resep WHERE id_resep='$id_resep'");
$resep = $res->fetch_assoc();
if (!$resep) die("Resep tidak ditemukan!");

// ambil data kunjungan + pasien (LEFT JOIN untuk aman)
$id_kunjungan = $resep['id_kunjungan'] ?? 0;
$kunjungan = null;
$nama_pasien = "Pasien Tidak Ditemukan";

if($id_kunjungan){
    $sql = "SELECT k.*, p.nama 
            FROM kunjungan k
            LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
            WHERE k.id_kunjungan='$id_kunjungan'";
    $kunjunganRes = $conn->query($sql);
    $kunjungan = $kunjunganRes->fetch_assoc();
    if($kunjungan){
        $nama_pasien = $kunjungan['nama'] ?? "Pasien Tidak Ditemukan";
    }
}

// ambil detail obat
$detailRes = $conn->query("SELECT * FROM resep_detail WHERE id_resep='$id_resep'");
$detailObat = [];
while($row = $detailRes->fetch_assoc()){
    $detailObat[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Resep</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h3 class="mb-4">Edit Resep untuk <?= htmlspecialchars($nama_pasien) ?></h3>

  <form action="../backend/updateresep.php" method="POST">
    <input type="hidden" name="id_resep" value="<?= $id_resep ?>">

    <div class="mb-3">
      <label class="form-label">Catatan Dokter</label>
      <textarea class="form-control" name="catatan_dokter" rows="3" required><?= htmlspecialchars($resep['catatan_dokter'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <h5>Detail Obat</h5>
      <div id="obat-list">
        <?php foreach($detailObat as $obat): ?>
        <div class="row mb-2">
          <input type="hidden" name="id_detail[]" value="<?= $obat['id_detail'] ?>">
          <div class="col-md-3"><input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" value="<?= htmlspecialchars($obat['nama_obat']) ?>" required></div>
          <div class="col-md-2"><input type="text" name="dosis[]" class="form-control" placeholder="Dosis" value="<?= htmlspecialchars($obat['dosis']) ?>" required></div>
          <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" value="<?= $obat['jumlah'] ?>" required></div>
          <div class="col-md-3"><input type="text" name="cara_pakai[]" class="form-control" placeholder="Cara Pakai" value="<?= htmlspecialchars($obat['cara_pakai']) ?>" required></div>
          <div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-obat">Hapus</button></div>
        </div>
        <?php endforeach; ?>
      </div>
      <button type="button" id="add-obat" class="btn btn-secondary btn-sm">Tambah Obat</button>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update Resep</button>
    <a href="kunjungan.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<script>
document.getElementById('add-obat').addEventListener('click', function() {
  const list = document.getElementById('obat-list');
  const row = document.createElement('div');
  row.classList.add('row', 'mb-2');
  row.innerHTML = `
    <input type="hidden" name="id_detail[]" value="">
    <div class="col-md-3"><input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" required></div>
    <div class="col-md-2"><input type="text" name="dosis[]" class="form-control" placeholder="Dosis" required></div>
    <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required></div>
    <div class="col-md-3"><input type="text" name="cara_pakai[]" class="form-control" placeholder="Cara Pakai" required></div>
    <div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-obat">Hapus</button></div>
  `;
  list.appendChild(row);
});

document.addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-obat')) {
    e.target.closest('.row').remove();
  }
});
</script>
</body>
</html>
