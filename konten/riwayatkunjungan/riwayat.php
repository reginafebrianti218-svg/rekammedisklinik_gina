<?php
include '../backend/database.php';

// --- LOGIKA FILTER ---
$where = [];
if (!empty($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    $where[] = "tanggal_kunjungan = '$tanggal'";
}
if (!empty($_GET['nama_pasien'])) {
    $nama = $_GET['nama_pasien'];
    $where[] = "nama LIKE '%$nama%'";
}

$sql = "SELECT * FROM kunjungan";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$hasil = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Kunjungan - Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      
        .topbar {
            height: 60px;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
            padding: 0 20px;
            position: fixed;
            left: 240px;
            right: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

       
            .topbar {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        
    </style>
</head>

<body>

    

    <!-- Topbar -->
    <div class="topbar">
        <button class="btn btn-outline-primary d-md-none" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <h5 class="m-0">Riwayat Kunjungan</h5>
        <span class="text-muted small">Halo, Admin</span>
    </div>

    <!-- Konten -->
    <div class="content">
        <h4 class="mb-3">Riwayat Kunjungan Pasien</h4>

        <!-- Form Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form class="row g-3" method="GET" action="">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Kunjungan</label>
                        <input type="date" class="form-control" name="tanggal" 
                               value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : '' ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" class="form-control" placeholder="Cari nama pasien" name="nama_pasien"
                               value="<?= isset($_GET['nama_pasien']) ? $_GET['nama_pasien'] : '' ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="riwayat.php" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-repeat"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat -->
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>Keluhan</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                            <th colspan="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        if ($hasil && mysqli_num_rows($hasil) > 0) {
                            while ($data = mysqli_fetch_assoc($hasil)) {
                                $no++;
                                echo "
                                <tr>
                                    <td>{$no}</td>
                                    <td>{$data['nama']}</td>
                                    <td>{$data['keluhan']}</td>
                                    <td>{$data['tanggal_kunjungan']}</td>
                                    <td>{$data['status']}</td>
                                    <td><a href='../datakunjungan/formupdatekunjungan.php?id_kunjungan={$data['id_kunjungan']}'><i class='bi bi-pencil-square'></i></a></td>
                                    <td><a href='../backend/deletekunjungan.php?id_kunjungan={$data['id_kunjungan']}'><i class='bi bi-trash text-danger'></i></a></td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted'>Data tidak ditemukan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
