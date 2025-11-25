<?php
include 'database.php';

// ambil keyword dari input cari
$keyword = $_GET['keyword'] ?? '';

if ($keyword) {
    // query dengan pencarian, pakai alias supaya konsisten
    $stmt = $conn->prepare("
        SELECT 
            id_pasien,
            nama AS nama_pasien, 
            nik AS nik_pasien, 
            alamat, 
            tanggal_lahir, 
            no_telepon, 
            jenis_kelamin, 
            no_bpjs, 
            status
        FROM pasien
        WHERE nama LIKE ? OR alamat LIKE ? OR no_bpjs LIKE ?
        ORDER BY nama ASC
    ");
    $like = "%$keyword%";
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    // query semua data
    $stmt = $conn->prepare("
        SELECT 
            id_pasien,
            nama AS nama_pasien, 
            nik AS nik_pasien, 
            alamat, 
            tanggal_lahir, 
            no_telepon, 
            jenis_kelamin, 
            no_bpjs, 
            status
        FROM pasien
        ORDER BY nama ASC
    ");
}

$stmt->execute();
$hasil = $stmt->get_result();
$no = 1;
?>
