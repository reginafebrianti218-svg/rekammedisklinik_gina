<?php
session_start();

// ✅ CEK ROLE DOKTER
// if (!isset($_SESSION['id_dokter'])) {
//     header("Location: ../login_dokter.php");
//     exit();
// }

include '../backend/database.php';

// ✅ Ambil ID kunjungan
$id_kunjungan = $_GET['id_kunjungan'] ?? '';

if (!$id_kunjungan) {
    die("<div class='alert alert-danger text-center mt-4'>ID kunjungan tidak ditemukan!</div>");
}

// ✅ Ambil data kunjungan + pasien + dokter
$sql = "
    SELECT 
        k.*, 
        p.nama AS nama_pasien, 
        p.tanggal_lahir,
        p.jenis_kelamin,
        d.nama_dokter
    FROM kunjungan k
    JOIN pasien p ON k.id_pasien = p.id_pasien
    JOIN dokter d ON k.id_dokter = d.id_dokter
    WHERE k.id_kunjungan = '$id_kunjungan'
";

$data = $conn->query($sql)->fetch_assoc();
if (!$data) {
    die("<div class='alert alert-danger mt-4'>Data kunjungan tidak ditemukan!</div>");
}

// Hitung umur
// ✅ HITUNG UMUR PASIEN
$tanggal_lahir = $data['tanggal_lahir'] ?? null;
$umur = '-';

if ($tanggal_lahir && $tanggal_lahir !== '0000-00-00') {

    $dob = new DateTime($tanggal_lahir);
    $today = new DateTime();
    $diff = $today->diff($dob);

    $tahun = $diff->y;
    $bulan = $diff->m;
    $hari = $diff->d;

    $parts = [];

    if ($tahun > 0) {
        $parts[] = $tahun . ' tahun';
    }

    if ($bulan > 0) {
        $parts[] = $bulan . ' bulan';
    }

    if ($hari > 0) {
        $parts[] = $hari . ' hari';
    }

    // Kasus bayi baru lahir → supaya tidak kosong
    if (empty($parts)) {
        $parts[] = '0 hari';
    }

    $umur = implode(' ', $parts);
}


// ✅ AMBIL DATA RESEP
$sqlResep = "
SELECT r.*, rd.nama_obat, rd.dosis, rd.jumlah, rd.cara_pakai
FROM resep r
LEFT JOIN resep_detail rd ON r.id_resep = rd.id_resep
WHERE r.id_kunjungan = '$id_kunjungan'
";

$qResep = $conn->query($sqlResep);

$resep = [];
while ($row = $qResep->fetch_assoc()) {
    $resep[$row['id_resep']]['catatan_dokter'] = $row['catatan_dokter'];
    $resep[$row['id_resep']]['detail'][] = $row;
}

// ✅ PROSES UPDATE DATA (POST)
if (isset($_POST['update'])) {
    $diagnosa = $_POST['diagnosa'];
    $tindakan = $_POST['tindakan'];
    $status = $_POST['status'];
    $catatan = $_POST['catatan_dokter'];

    $update = $conn->prepare("UPDATE kunjungan SET diagnosa=?, tindakan=?, status=?, catatan_dokter=? WHERE id_kunjungan=?");
    $update->bind_param("ssssi", $diagnosa, $tindakan, $status, $catatan, $id_kunjungan);
    $update->execute();

    echo "<script>alert('Perubahan berhasil disimpan!'); window.location.href='detail_dokter.php?id_kunjungan=$id_kunjungan';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kunjungan (Dokter)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f5f7fa; padding:30px; }
        .card { border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,.1); }
        .header-doc { background:#0b4570; padding:20px; color:white; border-radius:15px 15px 0 0; }
        label { font-weight:600; }
    </style>
</head>

<body>

<div class="container">
    <div class="card">
        <div class="header-doc">
            <h3>Edit Kunjungan Pasien</h3>
            <p class="mb-0">Tanggal: <?= date("d M Y", strtotime($data['tanggal_kunjungan'])) ?></p>
        </div>

        <div class="card-body">

            <h5 class="text-primary mb-3">Data Pasien</h5>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Nama</label>
                    <div><?= htmlspecialchars($data['nama_pasien']) ?></div>
                </div>
                <div class="col-md-4">
                    <label>Umur</label>
                    <div><?= $umur ?></div>
                </div>
                <div class="col-md-4">
                    <label>Jenis Kelamin</label>
                    <div><?= htmlspecialchars($data['jenis_kelamin']) ?></div>
                </div>
            </div>

            <hr>

            <!-- ✅ FORM EDIT -->
            <form method="POST">

                <h5 class="text-primary mb-3">Periksa Pasien</h5>

                <div class="mb-3">
                    <label>Diagnosa</label>
                    <textarea name="diagnosa" class="form-control" rows="3" required><?= htmlspecialchars($data['diagnosa']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Tindakan</label>
                    <textarea name="tindakan" class="form-control" rows="3" required><?= htmlspecialchars($data['tindakan']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Status Pemeriksaan</label>
                    <select name="status" class="form-select" required>
                        <option value="menunggu" <?= $data['status']=="menunggu"?"selected":"" ?>>Menunggu</option>
                        <option value="sedang diperiksa" <?= $data['status']=="sedang diperiksa"?"selected":"" ?>>Sedang diperiksa</option>
                        <option value="selesai" <?= $data['status']=="selesai"?"selected":"" ?>>Selesai</option>
                        <option value="dirujuk" <?= $data['status']=="dirujuk"?"selected":"" ?>>Dirujuk</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Catatan Dokter</label>
                    <textarea name="catatan_dokter" class="form-control" rows="3"><?= htmlspecialchars($data['catatan_dokter'] ?? '') ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                <a href="kunjungan.php" class="btn btn-secondary">Kembali</a>
            </form>

            <hr>

            <h5 class="text-primary mt-3">Resep Obat</h5>

            <div class="text-end mb-2">
                <a href="../resep/formresep.php?id_kunjungan=<?= $id_kunjungan ?>" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Resep
                </a>
            </div>

            <?php if (!empty($resep)): ?>
                <?php foreach ($resep as $idr => $rp): ?>
                    <div class="mb-3">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Obat</th>
                                    <th>Dosis</th>
                                    <th>Jumlah</th>
                                    <th>Cara Pakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach ($rp['detail'] as $obat): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $obat['nama_obat'] ?></td>
                                        <td><?= $obat['dosis'] ?></td>
                                        <td><?= $obat['jumlah'] ?></td>
                                        <td><?= $obat['cara_pakai'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <p><strong>Catatan:</strong> <?= nl2br($rp['catatan_dokter']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning">Belum ada resep.</div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
