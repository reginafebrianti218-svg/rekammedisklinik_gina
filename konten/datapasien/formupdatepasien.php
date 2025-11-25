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

        /* Gaya header tabel agar biru penuh */
        thead.table-primary th {
            background-color: #082f49 !important;
            /* sama dengan sidebar */
            color: white !important;
            border-color: #082f49 !important;
            text-align: center;
            vertical-align: middle;
        }
</style>
</head>

<body>
    <?php
    include '../backend/database.php';
    $id_pasien = $_GET['id_pasien'];
    $sql = "SELECT * FROM pasien WHERE id_pasien=$id_pasien";
    $tampil = $conn->query($sql);
    $data = mysqli_fetch_assoc($tampil);
    ?>

    <!-- Topbar -->

    <!-- Content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8"> 
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Edit Pasien</h4>
                    </div>
                    <div class="card-body">
                        <form action="../backend/updatepasien.php" method="POST">
                            <input type="hidden" name="id_pasien" value="<?= $data['id_pasien'] ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pasien</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="NIK" class="form-label">NIK</label>
                                <input type="NIK" class="form-control" id="NIK" name="NIK" value="<?= $data['NIK'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= $data['alamat'] ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" value="<?= $data['no_telepon'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
                                <select class="form-select form-select-sm" aria-label="Small select example" name="jenis_kelamin">
                                    <option selected>Pilih jenis kelamin</option>
                                    <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                    <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="no_bpjs" class="form-label">No.BPJS</label>
                                <input type="text" class="form-control" id="no_bpjs" name="no_bpjs" value="<?= $data['no_bpjs'] ?>" required>
                            </div>
                           <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select form-select-sm" aria-label="Small select example" name="status">
                                    <option selected>Pilih Status</option>
                                    <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Tidak Aktif" <?= $data['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                                </select>
                            </div>
                            <div class=" d-flex justify-content-end">
                                <button type="submit" class="btn btn-success me-2" name="update"><i class="bi bi-check-circle"></i>UPDATE</button>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>

</html>