<?php
include 'database.php';

 // jumlah siswa
    $sqlJumlahPasien = "SELECT COUNT(*) AS jumlah_pasien FROM pasien";
    $hasil=$conn->query($sqlJumlahPasien);
    $baris= $hasil->fetch_assoc();
    $jumlahPasien = $baris['jumlah_pasien'];

 // jumlah siswa
    $sqlJumlahkunjungan = "SELECT COUNT(*) AS jumlah_kunjungan FROM kunjungan";
    $hasil=$conn->query($sqlJumlahkunjungan);
    $baris= $hasil->fetch_assoc();
    $jumlahkunjungan = $baris['jumlah_kunjungan'];

// tanggal hari ini
$today = date('Y-m-d');

// hitung kunjungan hari ini
$sql_today = "SELECT COUNT(*) as total FROM kunjungan WHERE DATE(tanggal_kunjungan) = '$today'";
$result_today = $conn->query($sql_today);
$row_today = $result_today->fetch_assoc();
$kunjunganhariini = $row_today['total'];

 // jumlah kunjungan
    $sqlJumlahkunjungan = "SELECT COUNT(*) AS jumlah_kunjungan FROM kunjungan";
    $hasil=$conn->query($sqlJumlahkunjungan);
    $baris= $hasil->fetch_assoc();
    $jumlahkunjungan = $baris['jumlah_kunjungan'];



?>