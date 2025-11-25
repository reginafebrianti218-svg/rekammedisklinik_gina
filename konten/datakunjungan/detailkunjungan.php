<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
}

?>
<?php
include '../backend/database.php';

// Pastikan parameter id_kunjungan dikirim
if (!isset($_GET['id_kunjungan'])) {
    die("<h4>⚠️ ID kunjungan tidak ditemukan di URL!</h4>
         <p>Pastikan membuka halaman ini melalui tombol 'Lihat Resep' dari Data Kunjungan.</p>");
}

$id_kunjungan = intval($_GET['id_kunjungan']);

// Ambil data kunjungan & pasien (dengan tanggal lahir & jenis kelamin)
$sql_kunjungan = "
    SELECT 
        k.*, 
        p.nama AS nama_pasien, 
        p.tanggal_lahir,
        p.jenis_kelamin
    FROM kunjungan k
    LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
    WHERE k.id_kunjungan = $id_kunjungan
";
$hasil_kunjungan = $conn->query($sql_kunjungan);
$data_kunjungan = $hasil_kunjungan->fetch_assoc();

// Hitung umur pasien
$umur = '-';
if (!empty($data_kunjungan['tanggal_lahir'])) {
    $tgl_lahir = new DateTime($data_kunjungan['tanggal_lahir']);
    $today = new DateTime();
    $umur = $today->diff($tgl_lahir)->y;
}

// Ambil data resep untuk kunjungan ini
$sql_resep = "SELECT * FROM resep WHERE id_kunjungan = $id_kunjungan";
$hasil_resep = $conn->query($sql_resep);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Resep - Kunjungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-file-earmark-medical"></i> Detail Kunjungan & Resep</h4>
            </div>
            <div class="card-body">

                <!-- Informasi kunjungan -->
                <?php if ($data_kunjungan): ?>
                    <h5 class="mb-3">🧾 Data Kunjungan</h5>
                    <table class="table table-sm">
                        <tr>
                            <th>Nama Pasien</th>
                            <td><?= htmlspecialchars($data_kunjungan['nama_pasien'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Umur</th>
                            <td><?= htmlspecialchars($umur) ?> tahun</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td><?= htmlspecialchars($data_kunjungan['jenis_kelamin'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Keluhan</th>
                            <td><?= htmlspecialchars($data_kunjungan['keluhan'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Diagnosa</th>
                            <td><?= htmlspecialchars($data_kunjungan['diagnosa'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Tindakan</th>
                            <td><?= htmlspecialchars($data_kunjungan['tindakan'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Kunjungan</th>
                            <?php
                            $tgl = $data_kunjungan['tanggal_kunjungan'] ?? '';
                            if (!empty($tgl) && $tgl != '0000-00-00 00:00:00') {
                                echo date('d-m-Y H:i', strtotime($tgl)); // 10-11-2025 14:30
                            } else {
                                echo '-';
                            }
                            ?>

                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge bg-info"><?= htmlspecialchars($data_kunjungan['status'] ?? '-') ?></span></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <div class="alert alert-danger">Data kunjungan tidak ditemukan.</div>
                <?php endif; ?>

                <hr>

                <!-- Daftar Resep -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>💊 Resep Dokter</h5>
                    <a href="../resep/formresep.php?id_kunjungan=<?= $id_kunjungan ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Resep
                    </a>
                </div>

                <?php if ($hasil_resep->num_rows > 0): ?>
                    <?php while ($resep = $hasil_resep->fetch_assoc()): ?>
                        <div class="card mb-4 border-primary">
                            <div class="card-body">
                                <h6 class="text-primary">Catatan Dokter:</h6>
                                <p><?= nl2br(htmlspecialchars($resep['catatan_dokter'])) ?></p>

                                <!-- Detail obat -->
                                <?php
                                $id_resep = $resep['id_resep'];
                                $sql_detail = "SELECT * FROM resep_detail WHERE id_resep = $id_resep";
                                $hasil_detail = $conn->query($sql_detail);
                                ?>
                                <h6>Daftar Obat:</h6>
                                <table class="table table-bordered table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Obat</th>
                                            <th>Dosis</th>
                                            <th>Jumlah</th>
                                            <th>Cara Pakai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($obat = $hasil_detail->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($obat['nama_obat']) ?></td>
                                                <td><?= htmlspecialchars($obat['dosis']) ?></td>
                                                <td><?= htmlspecialchars($obat['jumlah']) ?></td>
                                                <td><?= htmlspecialchars($obat['cara_pakai']) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-warning">Belum ada resep untuk kunjungan ini.</div>
                <?php endif; ?>

                <a href="../kunjungan/index.php" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left"></i> Kembali ke Data Kunjungan
                </a>
            </div>
        </div>
    </div>

</body>

</html>