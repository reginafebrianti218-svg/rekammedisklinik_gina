<?php
include 'konten/backend/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Hash password aman
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert tanpa kolom nama
    $stmt = $conn->prepare("
        INSERT INTO admin (username, password, role)
        VALUES (?, ?, ?)
    ");

    // 3 parameter → sss
    $stmt->bind_param("sss", $username, $password_hash, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Admin berhasil ditambahkan'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f6f9; }
    .card { max-width: 550px; margin: auto; margin-top: 40px; border-radius: 15px; }
    .card-header { background:#082f49; color:white; font-size:18px; font-weight:600; }
</style>
</head>
<body>

<div class="card shadow">
    <div class="card-header">
        Tambah Admin Baru
    </div>
    <div class="card-body">
        <?= $alert ?>

        <form method="POST">


            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password (otomatis di-hash)</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin">Admin</option>
                    <option value="dokter">Dokter</option>
                </select>
            </div>

            <button class="btn btn-success w-100">Tambah Admin</button>
        </form>
    </div>
</div>

</body>
</html>
