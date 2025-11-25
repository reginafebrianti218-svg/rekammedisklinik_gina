<?php
include "database.php";

// Query laporan kunjungan mingguan per bulan
$sql = "
    SELECT 
        YEAR(tanggal_kunjungan) AS tahun,
        MONTHNAME(tanggal_kunjungan) AS bulan,
        CEIL(DAY(tanggal_kunjungan) / 7) AS minggu_ke,
        COUNT(*) AS total_kunjungan
    FROM kunjungan
    GROUP BY tahun, bulan, minggu_ke
    ORDER BY tahun DESC, FIELD(bulan, 
        'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'), minggu_ke ASC
";

$hasil = $conn->query($sql);
?>