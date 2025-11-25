<?php
include 'database.php';

$keyword = $_GET['keyword'] ?? '';
$no = 1;

// Query kunjungan + pasien + nama dokter + NIK
if ($keyword) {
    $stmt = $conn->prepare("
        SELECT k.id_kunjungan,
               p.nama AS nama_pasien,
               p.NIK AS nik_pasien,
               d.nama_dokter AS nama_dokter,
               k.keluhan,
               k.diagnosa,
               k.tindakan,
               k.tanggal_kunjungan,
               k.status
        FROM kunjungan k
        JOIN pasien p ON k.id_pasien = p.id_pasien
        LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
        WHERE p.nama LIKE ?
        ORDER BY k.tanggal_kunjungan DESC
    ");
    $like = "%$keyword%";
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare("
        SELECT k.id_kunjungan,
               p.nama AS nama_pasien,
               p.NIK AS nik_pasien,
               d.nama_dokter AS nama_dokter,
               k.keluhan,
               k.diagnosa,
               k.tindakan,
               k.tanggal_kunjungan,
               k.status
        FROM kunjungan k
        JOIN pasien p ON k.id_pasien = p.id_pasien
        LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
        ORDER BY k.tanggal_kunjungan DESC
    ");
}

$stmt->execute();
$hasil = $stmt->get_result();
?>
