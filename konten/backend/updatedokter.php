<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_dokter = $_POST['id_dokter'];
    $nama_dokter = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];
    $no_sip = $_POST['no_sip'];
    $no_telepon = $_POST['no_telepon'];
    $jadwal_praktek = $_POST['jadwal_praktek'];
    $status = $_POST['status'];

    $sql = "UPDATE dokter SET 
            nama_dokter='$nama_dokter',
            spesialis='$spesialis',
            no_sip='$no_sip',
            no_telepon='$no_telepon',
            jadwal_praktek='$jadwal_praktek',
            status='$status'
            WHERE id_dokter='$id_dokter'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../datadokter/dokter.php?pesan=berhasil_update");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
