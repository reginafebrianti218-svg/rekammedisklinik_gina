<?php
include 'database.php';

if (isset($_POST['update'])) {
    $id_kunjungan = $_POST['id_kunjungan'];
    $id_pasien = $_POST['id_pasien']; /
    $keluhan = $_POST['keluhan'];
    $diagnosa = $_POST['diagnosa'];
    $tindakan = $_POST['tindakan'];
    $tanggal_kunjungan = str_replace('T', ' ', $_POST['tanggal_kunjungan']);
    $status = $_POST['status'];

    
    $sqlUpdateKunjungan = "
        UPDATE kunjungan 
        SET id_pasien='$id_pasien',
            keluhan='$keluhan',
            diagnosa='$diagnosa',
            tindakan='$tindakan',
            tanggal_kunjungan='$tanggal_kunjungan',
            status='$status'
        WHERE id_kunjungan=$id_kunjungan
    ";

    $hasil = $conn->query($sqlUpdateKunjungan);

    if ($hasil) {
        header("location: ../../konten/datakunjungan/kunjungan.php");
    } else {
        echo 'Gagal Update Data Kunjungan: ' . $conn->error;
    }
}
?>
