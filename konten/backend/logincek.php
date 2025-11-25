<?php
session_start();
include '../backend/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo "<script>alert('Username dan password wajib diisi'); window.location='../../login.php';</script>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // SUPERADMIN
        if ($row['role'] === 'superadmin') {
            $_SESSION['id_superadmin'] = $row['id_admin'];
            header('Location: ../../dataakun.php');
            exit;
        }

        // ADMIN
        if ($row['role'] === 'admin') {
            $_SESSION['id_admin'] = $row['id_admin'];
            header('Location: ../../sidebar.php');
            exit;
        }

        // DOKTER
        if ($row['role'] === 'dokter') {
            $_SESSION['id_dokter'] = $row['id_admin'];
            header('Location: ../dodokter/sidebardokter.php');
            exit;
        }

        // ROLE TIDAK DIKENAL
        echo "<script>alert('Role tidak valid'); window.location='../../login.php';</script>";
        exit;

    } else {
        echo "<script>alert('Password salah'); window.location='../../login.php';</script>";
        exit;
    }

} else {
    echo "<script>alert('Username tidak ditemukan'); window.location='../../login.php';</script>";
    exit;
}
?>
