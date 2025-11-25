<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_dokter = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];
    $no_sip = $_POST['no_sip'];
    $no_telepon = $_POST['no_telepon'];
    $jadwal_praktek = $_POST['jadwal_praktek'];
    $status = $_POST['status'] ?? 'Aktif';

    $sql = "INSERT INTO dokter (nama_dokter, spesialis, no_sip, no_telepon, jadwal_praktek, status)
            VALUES ('$nama_dokter', '$spesialis', '$no_sip', '$no_telepon', '$jadwal_praktek', '$status')";
    
   if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href = '../datadokter/dokter.php';
          </script>";
    exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
