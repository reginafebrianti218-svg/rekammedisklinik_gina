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

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        body {
            background: #f1f5f9;
        }

        .form-card {
            width: 60%;
            border-radius: 18px;
            background: #ffffff;
            border: none;
            margin-top: 50px;
        }

        .form-header {
            background: #08304A;
            color: white;
            padding: 18px 25px;
            border-top-left-radius: 18px;
            border-top-right-radius: 18px;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-card .form-control,
        .form-card .form-select {
            height: 46px;
            border-radius: 10px;
            font-size: 15px;
        }

        textarea.form-control {
            height: 110px;
        }

        .select2-container--default .select2-selection--single {
            height: 46px !important;
            padding: 7px;
            border-radius: 10px !important;
            border: 1px solid #ced4da !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 30px !important;
            font-size: 15px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 42px !important;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center">
        <div class="card shadow form-card">

            <!-- HEADER -->
            <div class="card-header form-header">
                <i class="bi bi-journal-plus"></i>
                Tambah Kunjungan
            </div>

            <!-- BODY -->
            <div class="card-body p-4">

                <!-- ✅ FORM -->
                <form action="../backend/addkunjungan.php" method="POST">

                    <!-- NAMA PASIEN -->
                    <div class="mb-3">
                        <label for="id_pasien" class="form-label">Nama Pasien</label>
                        <select class="form-select" id="id_pasien" name="id_pasien" required>
                            <option value="">-- Pilih Pasien --</option>

                            <?php
                            include '../backend/database.php';
                            $pasien = $conn->query("SELECT id_pasien, nama, NIK FROM pasien ORDER BY nama ASC");
                            while ($row = $pasien->fetch_assoc()) {
                                $display = htmlspecialchars($row['nama']) . " (" . htmlspecialchars($row['NIK']) . ")";
                                echo "<option value='{$row['id_pasien']}'>{$display}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- SELECT2 -->
                    <script>
                        $(document).ready(function() {
                            $('#id_pasien').select2({
                                placeholder: "Cari nama pasien...",
                                allowClear: true,
                                width: "100%"
                            });
                        });
                    </script>



                    <!-- KELUHAN -->
                    <div class="mb-3">
                        <label class="form-label">Keluhan</label>
                        <textarea class="form-control" name="keluhan" required></textarea>
                    </div>
                    <!-- NAMA DOKTER -->
                    <div class="mb-3">
                        <label for="id_dokter" class="form-label">Nama Dokter</label>
                        <select class="form-select" id="id_dokter" name="id_dokter" required>
                            <option value="">-- Pilih Dokter --</option>

                            <?php
                            $dokter = $conn->query("SELECT id_dokter, nama_dokter FROM dokter ORDER BY nama_dokter ASC");
                            while ($d = $dokter->fetch_assoc()) {
                                echo "<option value='{$d['id_dokter']}'>{$d['nama_dokter']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <!-- TANGGAL -->
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kunjungan</label>
                        <input
                            type="date"
                            class="form-control"
                            name="tanggal_kunjungan"
                            value="<?= date('Y-m-d') ?>"
                            required>
                    </div>
                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" value="Menunggu" readonly>
                        <input type="hidden" name="status" value="menunggu">
                    </div>


                    <!-- BUTTON -->
                    <div class="text-end">
                        <button type="submit" name="simpan" class="btn btn-success px-4">
                            <i class="bi bi-check-circle"></i> Simpan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</body>

</html>