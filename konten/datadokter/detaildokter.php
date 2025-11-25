<?php
  session_start();
  if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
  }
  
?>
<?php
include '../backend/database.php';

// Ambil id_dokter dari URL
$id_dokter = $_GET['id_dokter'] ?? '';

if (!$id_dokter) {
    die("ID Dokter tidak ditemukan.");
}

// Ambil data dokter berdasarkan id
$query = $conn->prepare("SELECT * FROM dokter WHERE id_dokter = ?");
$query->bind_param("i", $id_dokter);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("Data dokter tidak ditemukan.");
}

$dokter = $result->fetch_assoc();
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Dokter - Klinik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --bs-primary: #082f49;
    }

    .card {
      max-width: 700px;
      margin: 50px auto;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .card-header {
      background-color: #082f49;
      color: #fff;
      font-weight: 600;
      text-align: center;
      padding: 15px;
    }

    .list-group-item strong {
      display: inline-block;
      width: 160px;
      color: #082f49;
    }

    .btn-primary {
      background-color: #082f49 !important;
      border-color: #082f49 !important;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="card">
      <div class="card-header">
        <i class="bi bi-person-vcard"></i> Detail Dokter
      </div>
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item"><strong>Nama Dokter:</strong> <?= htmlspecialchars($dokter['nama_dokter']) ?></li>
          <li class="list-group-item"><strong>Spesialis:</strong> <?= htmlspecialchars($dokter['spesialis']) ?></li>
          <li class="list-group-item"><strong>No SIP:</strong> <?= htmlspecialchars($dokter['no_sip']) ?></li>
          <li class="list-group-item"><strong>No Telepon:</strong> <?= htmlspecialchars($dokter['no_telepon']) ?></li>
          <li class="list-group-item"><strong>Jadwal Praktek:</strong> <?= htmlspecialchars($dokter['jadwal_praktek']) ?></li>
          <li class="list-group-item"><strong>Status:</strong> <?= htmlspecialchars($dokter['status']) ?></li>
          <li class="list-group-item"><strong>Dibuat:</strong> <?= htmlspecialchars($dokter['created_at'] ?? '-') ?></li>
        </ul>
      </div>
      <div class="card-footer text-center">
        <a href="dokter.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="formupdatedokter.php?id_dokter=<?= $dokter['id_dokter'] ?>" class="btn btn-primary">
          <i class="bi bi-pencil-square"></i> Edit
        </a>
      </div>
    </div>
  </div>
</body>
</html>
