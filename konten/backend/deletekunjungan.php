<?php
    include 'database.php';

    $id_kunjungan = $_GET['id_kunjungan'];
    $sqlHapusKunjungan = "DELETE FROM kunjungan WHERE id_kunjungan = $id_kunjungan";
    $hasil = $conn->query($sqlHapusKunjungan);

    if ($hasil) {
        header("location:../../konten/datakunjungan/kunjungan.php");
    }

?>