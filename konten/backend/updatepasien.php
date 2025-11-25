<?php
include 'database.php';

if (isset($_POST['update'])) {
    $id_pasien = $_POST['id_pasien'];
    $nama = $_POST['nama'];
    $NIK = $_POST['NIK']; 
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $no_telepon = $_POST['no_telepon'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_bpjs = $_POST['no_bpjs'];
    $status = $_POST['status']; 

    // update pasien termasuk status
    $stmt = $conn->prepare("UPDATE pasien 
        SET nama=?, NIK=?, alamat=?, tanggal_lahir=?, no_telepon=?, jenis_kelamin=?, no_bpjs=?, status=?
        WHERE id_pasien=?");

    $stmt->bind_param(
        "ssssssssi", 
        $nama, $NIK, $alamat, $tanggal_lahir, $no_telepon, $jenis_kelamin, $no_bpjs, $status, $id_pasien
    );

    if ($stmt->execute()) {
        header("location: ../datapasien/datapasien.php");
        exit;
    } else {
        echo "Gagal Update Data Pasien: " . $stmt->error;
    }
}
?>
