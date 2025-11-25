<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
}

?>
<?php
include '../backend/database.php';

// Ambil ID kunjungan dari URL
$id_kunjungan = $_GET['id_kunjungan'] ?? '';

if (!$id_kunjungan) {
    die("<div class='alert alert-danger text-center mt-4'>ID kunjungan tidak ditemukan!</div>");
}

// Ambil data kunjungan (LEFT JOIN ke pasien & dokter)
$sql_kunjungan = "
    SELECT 
        k.*, 
        p.nama AS nama_pasien, 
        p.tanggal_lahir,
        p.jenis_kelamin,
        d.nama_dokter
    FROM kunjungan k
    LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
    LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
    WHERE k.id_kunjungan = $id_kunjungan
";

$result = $conn->query($sql_kunjungan);
$data_kunjungan = $result ? $result->fetch_assoc() : null;

// Jika tetap tidak ada, ambil langsung dari tabel kunjungan saja
if (!$data_kunjungan) {
    $sql2 = "SELECT * FROM kunjungan WHERE id_kunjungan = '$id_kunjungan'";
    $res2 = $conn->query($sql2);
    $data_kunjungan = $res2 ? $res2->fetch_assoc() : null;
}

if (!$data_kunjungan) {
    die("<div class='alert alert-danger text-center mt-4'>Data kunjungan tidak ditemukan di database.</div>");
}

// Tentukan sumber nama, jenis kelamin, dan tanggal lahir (pasien atau kunjungan)
$nama_pasien = $data_kunjungan['nama_pasien'] ?? $data_kunjungan['nama'] ?? '-';
$jenis_kelamin = $data_kunjungan['jk_pasien'] ?? $data_kunjungan['jenis_kelamin'] ?? '-';
$tanggal_lahir = $data_kunjungan['tgl_lahir_pasien'] ?? $data_kunjungan['tanggal_lahir'] ?? '';

// Hitung umur (angka) — tidak menambahkan kata "tahun" di variabel
$umur = '-';
if (!empty($tanggal_lahir) && $tanggal_lahir !== '0000-00-00') {
    $dob = new DateTime($tanggal_lahir);
    $today = new DateTime();
    $diff = $today->diff($dob);

    $tahun = $diff->y;
    $bulan = $diff->m;
    $hari = $diff->d;

    $parts = [];
    if ($tahun > 0) $parts[] = $tahun . ' tahun';
    if ($bulan > 0) $parts[] = $bulan . ' bulan';
    if ($hari > 0) $parts[] = $hari . ' hari';

    // Kalau semua nol (misal baru lahir hari ini)
    if (empty($parts)) $parts[] = '0 hari';

    $umur = implode(' ', $parts);
}



// Ambil data resep + detail obat
$sql_resep = "
SELECT 
    r.id_resep, 
    r.catatan_dokter,
    rd.nama_obat, 
    rd.dosis, 
    rd.jumlah, 
    rd.cara_pakai
FROM resep r
LEFT JOIN resep_detail rd ON r.id_resep = rd.id_resep
WHERE r.id_kunjungan = '$id_kunjungan'
ORDER BY r.id_resep
";
$data_resep = $conn->query($sql_resep);

// Kelompokkan resep berdasarkan id_resep
$resep_grouped = [];
if ($data_resep && $data_resep->num_rows > 0) {
    while ($row = $data_resep->fetch_assoc()) {
        $id_resep = $row['id_resep'];
        if (!isset($resep_grouped[$id_resep])) {
            $resep_grouped[$id_resep] = [
                'catatan_dokter' => $row['catatan_dokter'] ?? '',
                'obat' => []
            ];
        }
        $resep_grouped[$id_resep]['obat'][] = [
            'nama_obat' => $row['nama_obat'] ?? '',
            'dosis' => $row['dosis'] ?? '',
            'jumlah' => $row['jumlah'] ?? '',
            'cara_pakai' => $row['cara_pakai'] ?? ''
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Kunjungan Pasien</title>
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

        .info-value {
            color: #212529;
        }

        .table th {
            background-color: #e9ecef;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .btn,
            .alert,
            nav,
            .header-actions {
                display: none !important;
            }

            .card {
                box-shadow: none;
                border: none;
                margin: 0;
            }

            .header-card {
                background: none;
                color: black;
                border-bottom: 2px solid #000;
            }

            .table th {
                background-color: #eaeaea !important;
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: A4 portrait;
                margin: 20mm;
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
                    <p class="mb-0">Dokter: <?= htmlspecialchars($data_kunjungan['nama_dokter'] ?? 'Belum dipilih') ?></p>
                    <p class="mb-0">Tanggal: <?= htmlspecialchars(date('d M Y', strtotime($data_kunjungan['tanggal_kunjungan'] ?? ''))) ?></p>
                </div>
                <div class="rounded-circle bg-light p-3 text-center" style="width:70px;height:70px;">
                    <i class="bi bi-person-fill" style="font-size:40px;color:#4e73df;"></i>
                </div>
            </div>

            <div class="card-body">
                <h5 class="mb-3 text-primary fw-bold">🧍‍♀️ Data Pasien</h5>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <span class="info-label">Nama Pasien:</span><br>
                        <span class="info-value"><?= htmlspecialchars($nama_pasien) ?></span>
                    </div>
                    <div class="col-md-4">
                        <span class="info-label">Umur:</span><br>
                        <span class="info-value"><?= htmlspecialchars($umur) ?></span>
                    </div>
                    <div class="col-md-4">
                        <span class="info-label">Jenis Kelamin:</span><br>
                        <span class="info-value"><?= htmlspecialchars($jenis_kelamin) ?></span>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3 text-primary fw-bold">🩺 Detail Kunjungan</h5>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <span class="info-label">Keluhan:</span><br>
                        <span class="info-value"><?= nl2br(htmlspecialchars($data_kunjungan['keluhan'] ?? '-')) ?></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="info-label">Diagnosa:</span><br>
                        <span class="info-value"><?= nl2br(htmlspecialchars($data_kunjungan['diagnosa'] ?? '-')) ?></span>
                    </div>
                </div>
                <div class="mb-2">
                    <span class="info-label">Tindakan:</span><br>
                    <span class="info-value"><?= nl2br(htmlspecialchars($data_kunjungan['tindakan'] ?? '-')) ?></span>
                </div>

                <div class="mb-3">
                    <span class="info-label">Status Kunjungan:</span><br>
                    <?php
                    $statusRaw = strtolower($data_kunjungan['status'] ?? '');
                    $statusMap = [
                        'menunggu' => 'Menunggu',
                        'diperiksa' => 'Sedang diperiksa',
                        'selesai' => 'Selesai',
                        'dirujuk' => 'Dirujuk'
                    ];
                    $statusLabel = $statusMap[$statusRaw] ?? ($data_kunjungan['status'] ?? '-');
                    $badgeClass = ($statusRaw === 'selesai') ? 'success' : 'warning';
                    ?>
                    <span class="badge bg-<?= $badgeClass ?>"><?= htmlspecialchars($statusLabel) ?></span>
                </div>

                <hr>

                <!-- Tombol Tambah Resep -->
                <div class="d-flex justify-content-end mb-3">
                    <?php $idk = htmlspecialchars($data_kunjungan['id_kunjungan']); ?>
                    <!-- <a href="../resep/formresep.php?id_kunjungan=<?= $idk ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Resep
                    </a> -->
                </div>

                <h5 class="mb-3 text-primary fw-bold">💊 Resep Obat</h5>

                <?php if (!empty($resep_grouped)): ?>
                    <?php foreach ($resep_grouped as $id_resep => $resep): ?>
                        <div class="mb-4">
                            <!-- <h6 class="fw-bold text-success">Resep #<?= htmlspecialchars($id_resep) ?></h6> -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Obat</th>
                                        <th>Dosis</th>
                                        <th>Jumlah</th>
                                        <th>Cara Pakai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($resep['obat'] as $obat): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($obat['nama_obat'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($obat['dosis'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($obat['jumlah'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($obat['cara_pakai'] ?? '-') ?></td>
                                        </tr>

                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p><strong>Catatan Dokter:</strong> <?= nl2br(htmlspecialchars($resep['catatan_dokter'] ?? '-')) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning">Belum ada resep untuk kunjungan ini.</div>
                <?php endif; ?>

                <div class="text-end mt-4 header-actions">
                    <a href="kunjungan.php" class="btn btn-secondary">← Kembali</a>
                    <button onclick="window.print()" class="btn btn-success">🖨 Cetak Halaman</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>