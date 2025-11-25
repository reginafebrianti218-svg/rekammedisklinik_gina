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
    <title>Form Tambah Kunjungan</title>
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

    $id_kunjungan = $_GET['id_kunjungan'] ?? '';

    $sql = "
SELECT k.*, p.nama AS nama_pasien 
FROM kunjungan k
JOIN pasien p ON k.id_pasien = p.id_pasien
WHERE k.id_kunjungan = '$id_kunjungan'
";

    $result = $conn->query($sql);
    $data = $result->fetch_assoc();
    ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Update Kunjungan</h4>
                    </div>
                    <div class="card-body">
                        <form action="../backend/updatekunjungan.php" method="POST">
                            <input type="hidden" name="id_kunjungan" value="<?= $data['id_kunjungan'] ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pasien</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nama"
                                    value="<?= htmlspecialchars($data['nama_pasien'] ?? '') ?>"
                                    readonly>
                                <!-- tetap simpan id_pasien biar saat update bisa dipakai -->
                                <input type="hidden" name="id_pasien" value="<?= htmlspecialchars($data['id_pasien'] ?? '') ?>">
                            </div>



                            <div class=" mb-3">
                                <label for="keluhan" class="form-label">Keluhan</label>
                                <textarea class="form-control" id="keluhan" name="keluhan" rows="3" required><?= $data['keluhan'] ?></textarea>
                            </div>
                            <!-- <div class="mb-3">
                                <label for="diagnosa" class="form-label">Diagnosa</label>
                                <textarea class="form-control" id="diagnosa" name="diagnosa" rows="3" required><?= $data['diagnosa'] ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="tindakan" class="form-label">Tindakan</label>
                                <textarea class="form-control" id="tindakan" name="tindakan" rows="3" required><?= $data['tindakan'] ?></textarea>
                            </div> -->
                            <div class="mb-3">
                                <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                                <input type="datetime-local" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" value="<?= $data['tanggal_kunjungan'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select form-select-sm" name="status" required>
                                    <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                    <option value="Sedang diperiksa" <?= $data['status'] == 'Sedang diperiksa' ? 'selected' : '' ?>>Sedang diperiksa</option>
                                    <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success me-2" name="update">UPDATE</button>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>

</html>