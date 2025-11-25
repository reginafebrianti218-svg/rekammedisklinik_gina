<?php
include 'database.php';

if (isset($_GET['id_dokter'])) {
    $id_dokter = $_GET['id_dokter'];
    $sql = "DELETE FROM dokter WHERE id_dokter='$id_dokter'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../datadokter/dokter.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
