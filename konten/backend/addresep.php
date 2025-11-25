<?php

include "database.php"; 

$id_kunjungan = isset($_POST['id_kunjungan']) ? intval($_POST['id_kunjungan']) : 0;
$catatan = $_POST['catatan_dokter'] ?? '';
$nama_obat = $_POST['nama_obat'] ?? [];
$dosis = $_POST['dosis'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];
$cara_pakai = $_POST['cara_pakai'] ?? [];

if (!$id_kunjungan) {
    die("ID kunjungan tidak ditemukan.");
}
if (!is_array($nama_obat) || count($nama_obat) == 0) {
    die("Minimal satu obat harus ditambahkan.");
}


$conn->begin_transaction();

try {
    // Insert ke tabel resep 
    $stmt = $conn->prepare("INSERT INTO resep (id_kunjungan, catatan_dokter) VALUES (?, ?)");
    if (!$stmt) throw new Exception($conn->error);
    $stmt->bind_param("is", $id_kunjungan, $catatan);
    if (!$stmt->execute()) throw new Exception($stmt->error);
    $id_resep = $stmt->insert_id;
    $stmt->close();

    // Insert detail obat (banyak) 
    $stmt2 = $conn->prepare("INSERT INTO resep_detail (id_resep, nama_obat, dosis, jumlah, cara_pakai) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt2) throw new Exception($conn->error);

    for ($i = 0; $i < count($nama_obat); $i++) {
        $n = trim($nama_obat[$i]);
        if ($n === '') continue; // skip kosong
        $d = trim($dosis[$i] ?? '');
        $j = intval($jumlah[$i] ?? 0);
        $c = trim($cara_pakai[$i] ?? '');
        $stmt2->bind_param("issis", $id_resep, $n, $d, $j, $c);
        if (!$stmt2->execute()) throw new Exception($stmt2->error);
    }
    $stmt2->close();

    // Commit
    $conn->commit();

    // Redirect ke halaman detail kunjungan (atau ke daftar resep)
    header("Location: ../dodokter/detailkunjungandokter.php?id_kunjungan=" . urlencode($id_kunjungan));
    exit;
} catch (Exception $e) {
    $conn->rollback();
   
    echo "Gagal menyimpan resep: " . htmlspecialchars($e->getMessage());
    exit;
}
