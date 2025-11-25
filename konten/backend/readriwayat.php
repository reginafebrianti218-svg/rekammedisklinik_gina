<?php
include 'database.php';

$sql = "SELECT * FROM kunjungan ORDER BY tanggal_kunjungan DESC";
$hasil = mysqli_query($conn, $sql);
?>
