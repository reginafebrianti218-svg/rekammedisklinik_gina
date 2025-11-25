<?php
include 'database.php';

include '../backend/database.php';
$query = "SELECT * FROM dokter";
$hasil = mysqli_query($conn, $query);
?>
