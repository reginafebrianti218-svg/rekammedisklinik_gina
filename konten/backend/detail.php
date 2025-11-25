<?php
include 'database.php';

// ambil semua data resep beserta detail obat
$sql = "
SELECT 
    r.id_resep,
    k.id_kunjungan,
    p.nama AS nama_pasien,
    r.tanggal_resep,
    r.catatan_dokter,
    d.nama_obat,
    d.dosis,
    d.jumlah,
    d.cara_pakai
FROM resep r
JOIN kunjungan k ON r.id_kunjungan = k.id_kunjungan
JOIN pasien p ON k.id_pasien = p.id_pasien
JOIN resep_detail d ON r.id_resep = d.id_resep
ORDER BY r.id_resep DESC
";
$hasil = $conn->query($sql);

$resepData = [];
while ($row = $hasil->fetch_assoc()) {
    $resepData[$row['id_resep']]['info'] = [
        'id_resep' => $row['id_resep'],
        'nama_pasien' => $row['nama_pasien'],
        'tanggal_resep' => $row['tanggal_resep'],
        'catatan_dokter' => $row['catatan_dokter']
    ];
    $resepData[$row['id_resep']]['obat'][] = [
        'nama_obat' => $row['nama_obat'],
        'dosis' => $row['dosis'],
        'jumlah' => $row['jumlah'],
        'cara_pakai' => $row['cara_pakai']
    ];
}
?>