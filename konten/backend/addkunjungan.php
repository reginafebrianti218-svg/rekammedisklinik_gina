<?php

// addkunjungan.php
session_start();
date_default_timezone_set('Asia/Jakarta');
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Metode tidak didukung.');
}

// Ambil input
$id_pasien = $_POST['id_pasien'] ?? '';
$id_dokter = $_POST['id_dokter'] ?? null;
$keluhan = $_POST['keluhan'] ?? '';
$diagnosa = $_POST['diagnosa'] ?? '';
$tindakan = $_POST['tindakan'] ?? '';
$tanggal_kunjungan_input = $_POST['tanggal_kunjungan'] ?? '';
$status = $_POST['status'] ?? 'menunggu';

// Validasi
$errors = [];
if ($id_pasien === '' || !is_numeric($id_pasien)) $errors[] = "Pilih pasien yang valid.";

// mengecek pasien di db
if (empty($errors)) {
    $chk = $conn->prepare("SELECT id_pasien FROM pasien WHERE id_pasien = ?");
    $chk->bind_param("i", $id_pasien);
    $chk->execute();
    $res = $chk->get_result();
    if ($res->num_rows === 0) $errors[] = "Pasien tidak ditemukan.";
    $chk->close();
}

// cek dokter jika diisi
if ($id_dokter !== '' && $id_dokter !== null) {
    if (!is_numeric($id_dokter)) {
        $errors[] = "Dokter tidak valid.";
    } else {
        $chk2 = $conn->prepare("SELECT id_dokter FROM dokter WHERE id_dokter = ?");
        $chk2->bind_param("i", $id_dokter);
        $chk2->execute();
        $res2 = $chk2->get_result();
        if ($res2->num_rows === 0) $errors[] = "Dokter tidak ditemukan.";
        $chk2->close();
    }
}


if ($tanggal_kunjungan_input !== '') {
    $tanggal_kunjungan = $tanggal_kunjungan_input . ' ' . date('H:i:s'); 
} else {
    $tanggal_kunjungan = date('Y-m-d H:i:s'); 
}

// tampilan eror
if (count($errors) > 0) {
    foreach ($errors as $e) echo "<p style='color:red;'>" . htmlspecialchars($e) . "</p>";
    echo "<p><a href='../datakunjungan/formkunjungan.php'>Kembali ke form</a></p>";
    exit;
}

// Insert ke DB
$sql = "INSERT INTO kunjungan (id_pasien, id_dokter, keluhan, diagnosa, tindakan, tanggal_kunjungan, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if ($stmt === false) die("Prepare gagal: " . htmlspecialchars($conn->error));


$stmt->bind_param("iisssss", $id_pasien, $id_dokter, $keluhan, $diagnosa, $tindakan, $tanggal_kunjungan, $status);


if ($stmt->execute()) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href = '../datakunjungan/kunjungan.php';
          </script>";
    exit;
} else {
    echo "Gagal menyimpan: " . htmlspecialchars($stmt->error);
    echo "<p><a href='../datakunjungan/formkunjungan.php'>Kembali</a></p>";
}

$stmt->close();
$conn->close();
?>
