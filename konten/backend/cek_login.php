<?php
session_start();
include 'database.php'; // sesuaikan path koneksi.php

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Query cek admin
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    // Simpan ke session
    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama_admin'] = $data['nama_admin'];

    // Redirect ke dashboard
    header("Location: ../../index.php");
    exit();
} else {
    echo "Email atau Password Salah";
}
?>
