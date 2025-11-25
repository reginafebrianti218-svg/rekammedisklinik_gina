<?php
include 'database.php'; // koneksi ke database

// Set header agar browser mengunduh file sebagai CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_kunjungan.csv');

// Buka output sebagai file untuk ditulis
$output = fopen('php://output', 'w');

// Tulis header kolom
fputcsv($output, [
    'ID Kunjungan',
    'Nama Pasien',
    'Nama Dokter',
    'Tanggal Kunjungan',
    'Keluhan',
    'Diagnosa',
    'Tindakan',
    'Status'
]);

// Query data kunjungan
$query = "
    SELECT 
        k.id_kunjungan,
        p.nama AS nama_pasien,
        d.nama_dokter,
        k.tanggal_kunjungan,
        k.keluhan,
        k.diagnosa,
        k.tindakan,
        k.status
    FROM kunjungan k
    JOIN pasien p ON k.id_pasien = p.id_pasien
    JOIN dokter d ON k.id_dokter = d.id_dokter
    ORDER BY k.tanggal_kunjungan DESC
";

$result = $conn->query($query);

// Tulis isi data ke file CSV
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
} else {
    fputcsv($output, ['Data tidak ditemukan']);
}

// Tutup output
fclose($output);
exit;
?>
