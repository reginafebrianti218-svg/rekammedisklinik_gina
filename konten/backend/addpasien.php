<?php
include 'database.php';

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $NIK = $_POST['NIK'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $no_telepon = $_POST['no_telepon'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_bpjs = $_POST['no_bpjs'];

    
    $status = "aktif";

    //validasi panjangnya input
    $errors = [];

    if (strlen($NIK) > 25) $errors[] = "NIK terlalu panjang (maks 25 karakter)";
    if (strlen($no_bpjs) > 25) $errors[] = "No BPJS terlalu panjang (maks 25 karakter)";
    if (strlen($no_telepon) > 25) $errors[] = "No Telepon terlalu panjang (maks 25 karakter)";

    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red; font-weight:bold;'>$err</p>";
        }
        echo "<p><a href='../datapasien/formpasien.php'>Kembali ke Form</a></p>";
        exit;
    }

    //menambah dta
    $sql = $conn->prepare("
        INSERT INTO pasien (nama, NIK, alamat, tanggal_lahir, no_telepon, jenis_kelamin, no_bpjs, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $sql->bind_param(
        "ssssssss",
        $nama,
        $NIK,
        $alamat,
        $tanggal_lahir,
        $no_telepon,
        $jenis_kelamin,
        $no_bpjs,
        $status
    );

   if ($sql->execute()) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href = '../datapasien/datapasien.php';
          </script>";
    exit;
    } else {
        echo "Gagal menyimpan: " . $conn->error;
    }
}
?>