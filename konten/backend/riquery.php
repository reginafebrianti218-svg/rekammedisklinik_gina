<?php
include 'database.php';

// ambil filter dari form
$nama   = $_GET['nama_pasien'] ?? '';
$status = $_GET['status'] ?? '';
$tanggal = $_GET['tanggal_kunjungan'] ?? '';
$jumlah = $_GET['jumlah_kunjungan'] ?? '';

// query dasar
$sql = "SELECT k.id_kunjungan, p.id_pasien, p.nama_pasien, k.keluhan, k.tanggal_kunjungan, k.status,
        (SELECT COUNT(*) FROM kunjungan kk WHERE kk.id_pasien = k.id_pasien) AS total_kunjungan
        FROM kunjungan k
        JOIN pasien p ON k.id_pasien = p.id_pasien
        WHERE 1=1";

// filter nama
if (!empty($nama)) {
    $sql .= " AND p.nama_pasien LIKE '%$nama%'";
}
// filter status
if (!empty($status)) {
    $sql .= " AND k.status = '$status'";
}
// filter tanggal
if (!empty($tanggal)) {
    $sql .= " AND DATE(k.tanggal_kunjungan) = '$tanggal'";
}

// filter jumlah kunjungan (pakai HAVING karena ada agregat)
$having = "";
if ($jumlah == "1") {
    $having = " HAVING total_kunjungan = 1";
} elseif ($jumlah == "2-5") {
    $having = " HAVING total_kunjungan BETWEEN 2 AND 5";
} elseif ($jumlah == "lebih5") {
    $having = " HAVING total_kunjungan > 5";
}

$sql .= " ORDER BY k.tanggal_kunjungan DESC";

$query = $conn->query($sql . $having);
?>