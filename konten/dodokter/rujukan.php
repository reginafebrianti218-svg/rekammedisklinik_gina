<?php
session_start();
include '../backend/database.php';

if (!isset($_SESSION['id_dokter'])) {
    header("Location: ../../login.php");
    exit;
}

$id_kunjungan = intval($_GET['id_kunjungan'] ?? 0);
if ($id_kunjungan <= 0) die("ID kunjungan tidak valid!");

// AMBIL DATA
$query = "
    SELECT 
        k.*, 
        p.nama AS nama_pasien, 
        p.NIK, 
        p.alamat, 
        p.tanggal_lahir, 
        p.jenis_kelamin AS jk_pasien,
        p.no_bpjs,
        d.nama_dokter
    FROM kunjungan k
    LEFT JOIN pasien p ON p.id_pasien = k.id_pasien
    LEFT JOIN dokter d ON d.id_dokter = k.id_dokter
    WHERE k.id_kunjungan = $id_kunjungan
";

$sql = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($sql);

if (!$data) die("Data kunjungan tidak ditemukan!");

function hitungUmur($tgl) {
    if (!$tgl) return "-";
    $lahir = new DateTime($tgl);
    $today = new DateTime();
    return $today->diff($lahir)->y . " Tahun";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Surat Rujukan</title>

<style>
body {
    font-family: Arial, sans-serif;
    padding: 40px;
    line-height: 1.7;
}

/* === RAPIH TITIK DUA === */
table {
    width: 100%;
    font-size: 16px;
    margin-top: 10px;
}
td:first-child {
    width: 180px;       /* label */
}
td:nth-child(2) {
    width: 20px;        /* titik dua */
}
td {
    padding: 4px 0;
    vertical-align: top;
}

/* KOP SURAT */
.kop-surat {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 15px;
}
.logo-box {
    width: 90px;
    height: 90px;
}
.logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.kop-text h2 {
    margin: 0;
    font-size: 24px;
    font-weight: bold;
}
.kop-text p {
    margin: 2px 0;
}

/* GARIS PEMBATAS */
hr {
    border: 1px solid #000;
    margin-bottom: 25px;
}

/* JUDUL SECTION */
.section-title {
    font-weight: bold;
    font-size: 18px;
    margin-top: 20px;
    border-bottom: 2px solid #000;
    width: fit-content;
    padding-bottom: 3px;
}

/* TTD */
.ttd {
    text-align: right;
    margin-top: 50px;
    font-size: 16px;
}

/* === TOMBOL PRINT PINDAH KE BAWAH === */
.print-btn {
    margin-top: 40px;
    padding: 10px 18px;
    font-size: 16px;
}

@media print {
    .print-btn { display: none; }
}

@page {
    margin: 10mm;
}

.ttd, .page-break-avoid {
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}

/* OPTIONAL – supaya muat 1 halaman */
body {
    font-size: 14px;
}

table td {
    padding: 2px 0;
}

</style>
</head>

<body>

<!-- ===================== -->
<!--   KOP SURAT           -->
<!-- ===================== -->
<div class="kop-surat">
    <div class="logo-box">
        <img src="lis.png" class="logo-img">
    </div>

    <div class="kop-text">
        <h2>KLINIK KESEHATAN</h2>
        <p>Jl. Contoh Alamat No. 123, Indonesia</p>
        <p>Telp: 08xx-xxxx-xxxx | Email: kliniksehat@example.com</p>
    </div>
</div>

<hr>

<h2 style="text-align:center; margin:0;">SURAT RUJUKAN PASIEN</h2>
<p style="text-align:center; margin-top:0;">KLINIK KESEHATAN</p>

<!-- ===================== -->
<!-- DATA PASIEN -->
<!-- ===================== -->
<div class="section-title">Data Pasien</div>
<table>
<tr><td>Nama</td><td>:</td><td><?= htmlspecialchars($data['nama_pasien']) ?></td></tr>
<tr><td>NIK</td><td>:</td><td><?= htmlspecialchars($data['NIK']) ?></td></tr>
<tr><td>No BPJS</td><td>:</td><td><?= htmlspecialchars($data['no_bpjs']) ?></td></tr>
<tr><td>Alamat</td><td>:</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
<tr><td>Tanggal Lahir</td><td>:</td>
<td><?= date('d-m-Y', strtotime($data['tanggal_lahir'])) ?> (<?= hitungUmur($data['tanggal_lahir']) ?>)</td></tr>
<tr><td>Jenis Kelamin</td><td>:</td><td><?= htmlspecialchars($data['jk_pasien']) ?></td></tr>
</table>

<!-- ===================== -->
<!-- INFORMASI KUNJUNGAN -->
<!-- ===================== -->
<div class="section-title">Informasi Kunjungan</div>
<table>
<tr><td>Tanggal Kunjungan</td><td>:</td><td><?= date('d-m-Y', strtotime($data['tanggal_kunjungan'])) ?></td></tr>
<tr><td>Keluhan</td><td>:</td><td><?= nl2br(htmlspecialchars($data['keluhan'])) ?></td></tr>
<tr><td>Diagnosa</td><td>:</td><td><?= nl2br(htmlspecialchars($data['diagnosa'])) ?></td></tr>
<tr><td>Tindakan</td><td>:</td><td><?= nl2br(htmlspecialchars($data['tindakan'])) ?></td></tr>
</table>

<!-- ===================== -->
<div class="ttd page-break-avoid">
    <p><?= date('d-m-Y') ?></p>
    <p>Dokter Pemeriksa,</p>
    <br><br><br>
    <b><?= htmlspecialchars($data['nama_dokter']) ?></b>
</div>

<!-- ===================== -->
<!-- TOMBOL PRINT DI BAWAH -->
<!-- ===================== -->
<button class="print-btn" onclick="window.print()">🖨️ Print Surat Rujukan</button>

</body>
</html>
