<?php
include 'database.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id_resep']) || !isset($_GET['id_kunjungan'])) {
    die("Parameter tidak lengkap.");
}

$id_resep = intval($_GET['id_resep']);
$id_kunjungan = intval($_GET['id_kunjungan']);

$conn->begin_transaction();

try {
    // hapus detail dulu
    $conn->query("DELETE FROM resep_detail WHERE id_resep = $id_resep");
    // lalu hapus resep
    $conn->query("DELETE FROM resep WHERE id_resep = $id_resep");

    $conn->commit();
    header("Location: ../dodokter/detailkunjungandokter.php?id_kunjungan=$id_kunjungan&msg=deleted");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    die("Gagal menghapus data: " . $e->getMessage());
}
?>
