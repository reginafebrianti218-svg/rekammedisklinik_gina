
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- <style>
        body {
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background-color: #023859;
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            padding-top: 60px;
        }

        .sidebar a {
            color: #fff;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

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

        .content {
            margin-left: 240px;
            padding: 80px 20px 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -240px;
                transition: left 0.3s;
            }

            .sidebar.active {
                left: 0;
            }

            .topbar {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        }
    </style> -->
</head>

<body>
    <?php
    include '../backend/readpasien.php';
    ?>
    <!-- Sidebar -->
    <!-- <div class="sidebar" id="sidebar">
    <h4 class="px-3 mb-4"><i class="bi bi-hospital"></i> Klinik</h4>
    <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="../datapasien/datapasien.php"><i class="bi bi-person-lines-fill"></i> Data Pasien</a>
    <a href="../datakunjungan/kunjungan.php"><i class="bi bi-clipboard2-pulse"></i> Data Kunjungan</a>
    <a href="../riwayatkunjungan/riwayat.php"><i class="bi bi-clock-history"></i> Riwayat</a>
    <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div> -->

    <!-- Topbar -->
    <div class="topbar">
        <button class="btn btn-outline-primary d-md-none" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <h5 class="m-0">Dashboard</h5>
        <!-- <span class="text-muted small">Halo, Admin</span> -->
    </div>

    <!-- Konten -->
    <div class="container-fluid p-0">
        <div class="content">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card text-bg-primary h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-lines-fill" style="font-size:2rem;"></i>
                            <h5>Total Pasien</h5>
                            <h2><?= $jumlahPasien ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-bg-success h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-clipboard2-pulse" style="font-size:2rem;"></i>
                            <h5>Total Kunjungan</h5>
                            <h2> <?= $jumlahkunjungan ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-bg-warning h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar-day" style="font-size:2rem;"></i>
                            <h5>Kunjungan Hari Ini</h5>
                            <h2><?= $kunjunganhariini ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>