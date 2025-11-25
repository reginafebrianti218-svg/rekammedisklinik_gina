<?php
include 'database.php';

// Default laporan bulanan
$laporan = "bulanan";
if (isset($_GET['jenis'])) {
    $laporan = $_GET['jenis'];
}

if ($laporan == "mingguan") {
    $sql = "SELECT YEAR(tanggal_kunjungan) AS tahun,
                   WEEK(tanggal_kunjungan) AS minggu,
                   COUNT(*) AS total_kunjungan
            FROM kunjungan
            GROUP BY tahun, minggu
            ORDER BY tahun DESC, minggu DESC";
} else {
    // laporan bulanan
    $sql = "SELECT YEAR(tanggal_kunjungan) AS tahun,
                   MONTH(tanggal_kunjungan) AS bulan,
                   COUNT(*) AS total_kunjungan
            FROM kunjungan
            GROUP BY tahun, bulan
            ORDER BY tahun DESC, bulan DESC";
}

$hasil = $conn->query($sql);
?>
