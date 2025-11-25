<?php
session_start();
include '../backend/database.php';

//  Cek session dokter
if (!isset($_SESSION['id_dokter']) || $_SESSION['role'] !== 'dokter') {
    header("Location: ../../login.php");
    exit;
}

$id_dokter_login = $_SESSION['id_dokter'];

//  Ambil ID kunjungan dari URL
$id_kunjungan = $_GET['id_kunjungan'] ?? '';
if (!$id_kunjungan) {
    die("<div class='alert alert-danger mt-4 text-center'>ID kunjungan tidak ditemukan!</div>");
}

// Ambil data kunjungan
$sql = "
SELECT k.*, 
       p.nama AS nama_pasien,
       p.jenis_kelamin AS jenis_kelamin,
       p.tanggal_lahir,
       d.nama_dokter
FROM kunjungan k
LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
WHERE k.id_kunjungan = ?
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_kunjungan);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();


if (!$data) {
    die("<div class='alert alert-danger mt-4 text-center'>
        Data kunjungan tidak ditemukan.
    </div>");
}

// ✅ HITUNG UMUR PASIEN (HANYA SEKALI)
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

    if (empty($parts)) {
        $parts[] = '0 hari';
    }

    $umur = implode(' ', $parts);
}

// ✅ Ambil resep
$sql_r = "
SELECT r.id_resep, r.catatan_dokter,
       rd.id_detail,
       rd.nama_obat, rd.dosis, rd.jumlah, rd.cara_pakai
FROM resep r
LEFT JOIN resep_detail rd ON r.id_resep = rd.id_resep
WHERE r.id_kunjungan = ?
ORDER BY r.id_resep, rd.id_detail
";

$stmt_r = $conn->prepare($sql_r);
$stmt_r->bind_param("i", $id_kunjungan);
$stmt_r->execute();
$res_r = $stmt_r->get_result();

$resep_grouped = [];

if ($res_r && $res_r->num_rows > 0) {
    while ($r = $res_r->fetch_assoc()) {
        $idr = $r['id_resep'] ?? null;
        if (!$idr) continue;

        if (!isset($resep_grouped[$idr])) {
            $resep_grouped[$idr] = [
                "catatan_dokter" => $r['catatan_dokter'] ?? "",
                "obat" => []
            ];
        }

        if ($r['id_detail']) {
            $resep_grouped[$idr]['obat'][] = [
                "id_detail"  => $r['id_detail'],
                "id_resep"   => $idr,
                "nama_obat"  => $r['nama_obat'] ?? "",
                "dosis"      => $r['dosis'] ?? "",
                "jumlah"     => $r['jumlah'] ?? "",
                "cara_pakai" => $r['cara_pakai'] ?? ""
            ];
        }
    }
}

// ✅ Update kunjungan jika form disimpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosa = $_POST['diagnosa'];
    $tindakan = $_POST['tindakan'];
    $status = $_POST['status'];

    $stmt_upd = $conn->prepare("
        UPDATE kunjungan 
        SET diagnosa=?, tindakan=?, status=? 
        WHERE id_kunjungan=?
    ");
    $stmt_upd->bind_param("sssi", $diagnosa, $tindakan, $status, $id_kunjungan);
    $stmt_upd->execute();

    echo "<script>alert('Data kunjungan berhasil diperbarui'); 
          window.location.href='detailkunjungandokter.php?id_kunjungan=$id_kunjungan';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Kunjungan Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 40px;
        }

        .card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .header-card {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 25px;
            border-top-left-radius: 18px;
            border-top-right-radius: 18px;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
        }

        @media print {

            .aksi-print-hide,
            .btn,
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">
            <div class="header-card d-flex justify-content-between align-items-center">
                <div>
                    <h3>Detail Kunjungan Pasien</h3>
                    <!-- Nama Dokter -->
                    <p class="mb-0">
                        Dokter:
                        <?= $data['nama_dokter'] ? htmlspecialchars($data['nama_dokter']) : '<i>Belum dipilih</i>' ?>
                    </p>
                    <p class="mb-0">Tanggal: <?= date("d M Y", strtotime($data['tanggal_kunjungan'])) ?></p>
                </div>
                <div class="rounded-circle bg-light p-3 text-center" style="width:70px;height:70px;">
                    <i class="bi bi-person-fill" style="font-size:40px;color:#4e73df;"></i>
                </div>
            </div>

            <div class="card-body">

                <!-- ✅ Data Pasien -->
                <h5 class="mb-3 text-primary fw-bold">🧍‍♀️ Data Pasien</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <span class="info-label">Nama:</span><br>
                        <?= htmlspecialchars($data['nama_pasien']) ?>
                    </div>
                    <div class="col-md-4">
                        <span class="info-label">Umur:</span><br>
                        <span class="info-value"><?= htmlspecialchars($umur) ?></span>
                    </div>
                    <div class="col-md-4">
                        <span class="info-label">Jenis Kelamin:</span><br>
                        <?= htmlspecialchars($data['jenis_kelamin'] ?? '') ?>
                    </div>
                </div>

                <!-- ✅ Keluhan Pasien (read-only) -->
                <h5 class="mb-3 text-primary fw-bold">📝 Keluhan Pasien</h5>
                <p><?= htmlspecialchars($data['keluhan']) ?></p>
                <hr>

                <!-- ✅ FORM EDIT KUNJUNGAN -->
                <h5 class="mb-3 text-primary fw-bold">🩺 Edit Kunjungan</h5>
                <form method="post">
                    <div class="mb-3">
                        <label class="info-label">Diagnosa</label>
                        <textarea name="diagnosa" class="form-control" rows="2"><?= htmlspecialchars($data['diagnosa']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="info-label">Tindakan</label>
                        <textarea name="tindakan" class="form-control" rows="2"><?= htmlspecialchars($data['tindakan']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="info-label">Status</label>
                        <select name="status" class="form-control">
                            <?php
                            $statusList = ["Menunggu", "Sedang diperiksa", "Selesai", "Dirujuk"];
                            foreach ($statusList as $s) {
                                $sel = ($s == $data['status']) ? "selected" : "";
                                echo "<option $sel>$s</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button class="btn btn-primary">Simpan Perubahan</button>
                </form>

                <hr>

                <!-- ✅ Tambah Resep -->
                <div class="text-end mb-2">
                    <a href="../resep/formresep.php?id_kunjungan=<?= $id_kunjungan ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Tambah Resep
                    </a>
                </div>
<!-- Tombol Rujukan -->
<div class="text-end mb-3">
    <a href="rujukan.php?id_kunjungan=<?= $id_kunjungan ?>" 
       class="btn btn-danger btn-sm">
        <i class="bi bi-send"></i> Buat Rujukan
    </a>
</div>

                <!-- ✅ Tampil Resep -->
                <h5 class="mb-3 text-primary fw-bold">💊 Resep Obat</h5>
                <?php if (!empty($resep_grouped)): ?>
                    <?php foreach ($resep_grouped as $idr => $rp): ?>
                        <div class="mb-4">
                            <table class="table table-bordered align-middle">
                                <thead class="table-primary text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Obat</th>
                                        <th>Dosis</th>
                                        <th>Jumlah</th>
                                        <th>Cara Pakai</th>
                                        <th class="aksi-print-hide">Aksi</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($rp['obat'] as $o): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($o['nama_obat']) ?></td>
                                            <td><?= htmlspecialchars($o['dosis']) ?></td>
                                            <td><?= htmlspecialchars($o['jumlah']) ?></td>
                                            <td><?= htmlspecialchars($o['cara_pakai']) ?></td>
                                            <td class="text-center aksi-print-hide">
                                                <a href="formeditresep.php?id_resep=<?= $o['id_resep'] ?>&id_kunjungan=<?= $id_kunjungan ?>"
                                                    class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>
                                                <a href="../backend/deleteresep.php?id_resep=<?= $o['id_resep'] ?>&id_kunjungan=<?= $id_kunjungan ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus resep ini?')">
                                                    Hapus
                                                </a>
                                            </td>


                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p><strong>Catatan Dokter: </strong><?= nl2br(htmlspecialchars($rp['catatan_dokter'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning">Belum ada resep.</div>
                <?php endif; ?>


                <div class="text-end mt-4 header-actions">
                    <a href="kunjungandokter.php" class="btn btn-secondary">← Kembali</a>
                    <button onclick="window.print()" class="btn btn-success">🖨 Cetak Halaman</button>
                </div>

            </div>
        </div>
    </div>

</body>

</html>