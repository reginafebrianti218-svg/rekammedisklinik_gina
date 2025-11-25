<?php
include '../backend/database.php';

// Query total data
$total_dokter = $conn->query("SELECT COUNT(*) AS total FROM dokter")->fetch_assoc()['total'];
$total_pasien = $conn->query("SELECT COUNT(*) AS total FROM pasien")->fetch_assoc()['total'];
$total_kunjungan = $conn->query("SELECT COUNT(*) AS total FROM kunjungan")->fetch_assoc()['total'];
$total_resep = $conn->query("SELECT COUNT(*) AS total FROM resep_detail")->fetch_assoc()['total'];
$kunjungan_hari_ini = $conn->query("SELECT COUNT(*) AS total FROM kunjungan WHERE DATE(tanggal_kunjungan) = CURDATE()")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Klinik</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #222;
        }

        /* Header */
        .header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #0d2149;
            color: white;
            padding: 20px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header img {
            width: 50px;
            /* Ukuran logo disesuaikan */
            height: 50px;
            /* Proporsional */
            vertical-align: middle;
            margin-right: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
            /* Supaya teks sejajar vertikal dengan logo */
        }

        .header p {
            margin: 5px 0 0;
            color: #d0d8f0;
        }

        /* Cards container */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 25px 40px;
            margin-top: 10px;
        }

        /* Cards */
        .card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #17345f;
            color: white;
            padding: 20px 25px;
            border-radius: 16px;
            transition: 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card i {
            font-size: 36px;
            opacity: 0.9;
        }

        .card h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
        }

        .card p {
            font-size: 28px;
            margin: 4px 0 0;
            font-weight: 600;
        }

        /* Warna ikon / aksen */
        .green {
            background: #136f63;
        }

        .blue {
            background: #1b4b82;
        }

        .orange {
            background: #f39c12;
        }

        .purple {
            background: #6c5ce7;
        }

        .yellow {
            background: #f1c40f;
            color: #222;
        }

        /* Table */
        .table-container {
            margin: 0 40px 40px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            background: #0d2149;
            color: white;
            padding: 14px 20px;
            font-size: 18px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 12px 20px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f7fa;
            text-align: left;
            font-weight: 600;
        }

        tr:hover {
            background: #f0f3f9;
        }
    </style>
</head>

<body>

    <!-- <div class="header">
        <h2><img src="../../kliniklogoo.png" alt=""> Halo, Admin Klinik</h2>
        <p>Selamat datang di dashboard — pantau aktivitas klinik Anda di sini.</p>
    </div> -->

    <div class="cards">
        <div class="card green">
            <div>
                <h3>Total Dokter</h3>
                <p><?= $total_dokter; ?></p>
            </div>
            <i class="fa-solid fa-user-doctor"></i>
        </div>
        <div class="card blue">
            <div>
                <h3>Total Pasien</h3>
                <p><?= $total_pasien; ?></p>
            </div>
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="card orange">
            <div>
                <h3>Total Kunjungan</h3>
                <p><?= $total_kunjungan; ?></p>
            </div>
            <i class="fa-solid fa-notes-medical"></i>
        </div>
        <div class="card purple">
            <div>
                <h3>Total Resep</h3>
                <p><?= $total_resep; ?></p>
            </div>
            <i class="fa-solid fa-pills"></i>
        </div>
        <div class="card yellow">
            <div>
                <h3>Kunjungan Hari Ini</h3>
                <p><?= $kunjungan_hari_ini; ?></p>
            </div>
            <i class="fa-solid fa-calendar-day"></i>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">Kunjungan Terbaru</div>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Nama Dokter</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
            <?php
            $result = $conn->query("
SELECT 
    k.*, 
    p.nama AS nama_pasien, 
     p.NIK AS nik_pasien,
    d.nama_dokter AS nama_dokter
FROM kunjungan k
LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
ORDER BY k.tanggal_kunjungan DESC
LIMIT 5

        ");
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $no++; ?></td>
             <td>
                    <?= htmlspecialchars($row['nama_pasien']); ?><br>
                    <small class="text-muted">NIK: <?= htmlspecialchars($row['nik_pasien']); ?></small>
                  </td>
                    <td><?= htmlspecialchars($row['nama_dokter'] ?? '-'); ?></td>
                    <td>
                        <?php
                        $tgl = $row['tanggal_kunjungan'] ?? '';
                        if (!empty($tgl) && $tgl != '0000-00-00 00:00:00') {
                            echo date('d-m-Y H:i:s', strtotime($tgl));
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td><?= ucfirst($row['status']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>

</html>