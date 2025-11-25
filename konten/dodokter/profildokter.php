<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit();
}

?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Dokter - Klinik</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bs-primary: #082f49;
            --bs-primary-rgb: 8, 47, 73;
        }

        thead.table-primary th {
            background-color: #082f49 !important;
            color: white !important;
            border-color: #082f49 !important;
            text-align: center;
            vertical-align: middle;
        }

        table {
            border-collapse: collapse !important;
            width: 100%;
        }

        .table-hover tbody tr:hover {
            background-color: #f3f7fa !important;
        }

        .btn-primary {
            background-color: #082f49 !important;
            border-color: #082f49 !important;
        }

        .btn-primary:hover {
            background-color: #0b456e !important;
            border-color: #0b456e !important;
        }

        .search-box {
            max-width: 300px;
        }
    </style>
</head>

<body class="p-4">

    <?php
    include '../backend/database.php';

    // Ambil keyword pencarian
    $keyword = $_GET['keyword'] ?? '';

    if ($keyword) {
        $stmt = $conn->prepare("
      SELECT * FROM dokter 
      WHERE nama_dokter LIKE CONCAT('%', ?, '%') 
      OR spesialis LIKE CONCAT('%', ?, '%') 
      OR no_sip LIKE CONCAT('%', ?, '%')
    ");
        $stmt->bind_param('sss', $keyword, $keyword, $keyword);
        $stmt->execute();
        $hasil = $stmt->get_result();
    } else {
        $hasil = $conn->query("SELECT * FROM dokter");
    }
    ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="bi bi-person-badge"></i> Data Dokter</h4>

        <!-- Search bar -->
        <form method="GET" class="d-flex search-box">
            <input type="text" id="liveSearch" name="keyword" class="form-control me-2"
                placeholder="Cari nama / spesialis / SIP..."
                value="<?= htmlspecialchars($keyword) ?>" autocomplete="off">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table id="dataTable" class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th>No SIP</th>
                        <th>No Telepon</th>
                        <th>Jadwal Praktek</th>
                        <th>Status</th>
                        <th colspan="3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($hasil && $hasil->num_rows > 0) {
                        while ($row = $hasil->fetch_assoc()) {
                    ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_dokter'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['spesialis'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['no_sip'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['no_telepon'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['jadwal_praktek'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
                                <td>
                                    <a href="../datadokter/detaildokter.php?id_dokter=<?= $row['id_dokter'] ?>" class="btn btn-primary btn-sm">
                                        Detail
                                    </a>

                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="11" class="text-center text-muted">Tidak ada data ditemukan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
 <script>
    document.getElementById("liveSearch").addEventListener("keyup", function() {
      let input = this.value.toLowerCase();
      let rows = document.querySelectorAll("#dataTable tbody tr");

      rows.forEach(function(row) {
        let text = row.textContent.toLowerCase();
        if (text.indexOf(input) > -1) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    });
  </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>