<?php
include "../backend/database.php";

// ambil id_kunjungan dari URL
$id_kunjungan = $_GET['id_kunjungan'] ?? '';

if (!$id_kunjungan) {
    die("ID kunjungan tidak ditemukan!");
}

// ambil data pasien & kunjungan untuk ditampilkan di form
$sql = "SELECT * FROM kunjungan WHERE id_kunjungan = '$id_kunjungan'";
$hasil = $conn->query($sql);
$data = $hasil->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Buat Resep</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3 class="mb-4">Tambah Resep untuk <?= htmlspecialchars($data['nama']) ?></h3>

    <form action="../backend/addresep.php" method="POST">
      <input type="hidden" name="id_kunjungan" value="<?= $id_kunjungan ?>">

      <div class="mb-3">
        <label for="catatan_dokter" class="form-label">Catatan Dokter</label>
        <textarea class="form-control" name="catatan_dokter" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <h5>Detail Obat</h5>
        <div id="obat-list">
          <div class="row mb-2">
            <div class="col-md-3"><input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" required></div>
            <div class="col-md-2"><input type="text" name="dosis[]" class="form-control" placeholder="Dosis" required></div>
            <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required></div>
            <div class="col-md-3"><input type="text" name="cara_pakai[]" class="form-control" placeholder="Cara Pakai" required></div>
            <div class="col-md-2"><button type="button" class="btn btn-danger btn-sm remove-obat">Hapus</button></div>
          </div>
        </div>
        <button type="button" id="add-obat" class="btn btn-secondary btn-sm">Tambah Obat</button>
      </div>

      <button type="submit" name="simpan" class="btn btn-primary">Simpan Resep</button>
      <a href="kunjungan.php" class="btn btn-secondary">Kembali</a>
     
    </form>
  </div>

  <script>
    document.getElementById('add-obat').addEventListener('click', function() {
      const list = document.getElementById('obat-list');
      const row = document.createElement('div');
      row.classList.add('row', 'mb-2');
      row.innerHTML = `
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
