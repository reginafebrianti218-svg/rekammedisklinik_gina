<?php
include 'database.php';
$id_pasien = $_GET['id_pasien'];

$sqlNonaktif = "UPDATE pasien SET status = 'Tidak Aktif' WHERE id_pasien = $id_pasien";
$hasil = $conn->query($sqlNonaktif);

if ($hasil) {
    header("location:../../konten/datapasien/datapasien.php");
    exit;
} else {
    echo "Gagal menonaktifkan pasien: " . $conn->error;
}
?>
