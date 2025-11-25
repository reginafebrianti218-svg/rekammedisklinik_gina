<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: login.php");
  exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Tambah Pasien</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      --bs-primary: #082f49;
      --bs-primary-rgb: 8, 47, 73;
    }

    /*header tabel agar biru penuh */
    thead.table-primary th {
      background-color: #082f49 !important;
    
      color: white !important;
      border-color: #082f49 !important;
      text-align: center;
      vertical-align: middle;
    }
  </style>
</head>

<body>

  <!-- Content -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-12"> 
        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Tambah Pasien</h4>
          </div>
          <div class="card-body">
            <form action="../backend/addpasien.php" method="POST">

              <div class="mb-3">
                <label for="nama" class="form-label">Nama Pasien</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>
              <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="number" name="NIK" id="NIK" class="form-control" required>
                <small id="nikAlert" style="color:red;"></small>
              </div>
              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
              </div>
              <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
              </div>
              <div class="mb-3">
                <label class="form-label">No Telepon</label>
                <input type="number" name="no_telepon" id="no_telepon" class="form-control" required>
                <small id="telpAlert" style="color:red;"></small>
              </div>
              <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
                <select class="form-select form-select-sm" aria-label="Small select example" name="jenis_kelamin">
                  <option selected>Pilih jenis kelamin</option>
                  <option value="Perempuan">Perempuan</option>
                  <option value="Laki-laki">Laki-laki</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">No BPJS</label>
                <input type="number" name="no_bpjs" id="no_bpjs" class="form-control">
                <small id="bpjsAlert" style="color:red;"></small>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success me-2" name="simpan"><i class="bi bi-check-circle"></i> Simpan</button>

              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Validasi panjang NIK
    document.getElementById("NIK").addEventListener("input", function() {
      const max = 16;
      if (this.value.length > max) {
        this.value = this.value.slice(0, max);
        document.getElementById("nikAlert").innerText = "⚠️ NIK maksimal 16 digit";
      } else {
        document.getElementById("nikAlert").innerText = "";
      }
    });

    // Validasi panjang BPJS
    document.getElementById("no_bpjs").addEventListener("input", function() {
      const max = 13;
      if (this.value.length > max) {
        this.value = this.value.slice(0, max);
        document.getElementById("bpjsAlert").innerText = "⚠️ No BPJS maksimal 13 digit";
      } else {
        document.getElementById("bpjsAlert").innerText = "";
      }
    });

    // Validasi panjang No Telepon
    document.getElementById("no_telepon").addEventListener("input", function() {
      const max = 15;
      if (this.value.length > max) {
        this.value = this.value.slice(0, max);
        document.getElementById("telpAlert").innerText = "⚠️ No Telepon maksimal 15 digit";
      } else {
        document.getElementById("telpAlert").innerText = "";
      }
    });
  </script>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>