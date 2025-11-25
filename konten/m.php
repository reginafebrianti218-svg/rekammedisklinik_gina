<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan Pasien</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (untuk ikon) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .section {
            margin: 20px 0;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .resep-item {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }

        .resep-item:last-child {
            border-bottom: none;
        }

        .btn-print {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        /* CSS untuk Tampilan Cetak (Media Query) */
        @media print {
            body * {
                visibility: hidden;
            }

            /* Sembunyikan semua elemen secara default */
            .print-resep,
            .print-resep * {
                visibility: visible;
            }

            /* Tampilkan hanya bagian resep */
            .print-resep {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white;
                padding: 20px;
                box-shadow: none;
                border: none;
                margin: 0;
            }

            .header-print {
                text-align: center;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
                margin-bottom: 20px;
                font-size: 18px;
                font-weight: bold;
            }

            .table {
                font-size: 14px;
                border-collapse: collapse;
                width: 100%;
            }

            .table th,
            .table td {
                border: 1px solid #000;
                padding: 8px;
                text-align: left;
            }

            .table thead {
                background-color: #f8f9fa;
            }

            .no-print {
                display: none;
            }

            /* Sembunyikan tombol dan elemen lain saat cetak */
            /* Hilangkan background dan shadow untuk hemat tinta */
            body {
                background: white !important;
            }

            .section {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
        }
    </style>
</head>

<body>
    <?php
    include 'mm.php';
    ?>

    <div class="container-fluid">
        <!-- Header -->
        <div class="header no-print">
            <h1>Detail Kunjungan Pasien</h1>
            <p>Klinik Sehat Indonesia</p>
        </div>

        <!-- Bagian Detail Kunjungan (akan disembunyikan saat cetak) -->
        <div class="section no-print">
            <h3><i class="bi bi-calendar-event"></i> Informasi Kunjungan</h3>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID Kunjungan:</strong> <?php echo htmlspecialchars($kunjungan['id_kunjungan']); ?></p>
                    <p><strong>Nama Pasien:</strong> <?php echo htmlspecialchars($kunjungan['nama_pasien']); ?></p>
                    <p><strong>Umur:</strong> <?php echo $kunjungan['umur']; ?> tahun</p>
                    <p><strong>Tanggal Kunjungan:</strong> <?php echo $tanggal_kunjungan; ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Dokter:</strong> <?php echo htmlspecialchars($kunjungan['dokter']); ?></p>
                    <p><strong>Keluhan:</strong> <?php echo htmlspecialchars($kunjungan['keluhan']); ?></p>
                    <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($kunjungan['diagnosis']); ?></p>
                    <p><strong>Catatan Dokter:</strong> <?php echo htmlspecialchars($kunjungan['catatan_dokter']); ?></p>
                </div>
            </div>
        </div>

        <!-- Bagian Detail Resep (akan dicetak) -->
        <div class="section print-resep">
            <div class="header-print">
                <h2>RESEP OBAT</h2>
                <p>Klinik Sehat Indonesia | Tanggal: <?php echo $tanggal_kunjungan; ?></p>
                <p><strong>Pasien:</strong> <?php echo htmlspecialchars($kunjungan['nama_pasien']); ?> | <strong>Dokter:</strong> <?php echo htmlspecialchars($kunjungan['dokter']); ?></p>
                <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($kunjungan['diagnosis']); ?></p>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Jumlah</th>
                            <th>Cara Penggunaan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reseps)): ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada resep untuk kunjungan ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($reseps as $resep): ?>
                                <tr class="resep-item">
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($resep['nama_obat']); ?></td>
                                    <td><?php echo htmlspecialchars($resep['dosis']); ?></td>
                                    <td><?php echo htmlspecialchars($resep['jumlah']); ?></td>
                                    <td><?php echo htmlspecialchars($resep['cara_penggunaan']); ?></td>
                                    <td><?php echo htmlspecialchars($resep['catatan']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p><em>Total Obat: <?php echo $total_obat; ?> jenis. Resep berlaku 7 hari. Beli di apotek terdekat. <br>
                    Tanda Tangan Dokter: ___________________________ <br>
                    (<?php echo htmlspecialchars($kunjungan['dokter']); ?>)</em></p>
        </div>

        <!-- Tombol Aksi (akan disembunyikan saat cetak) -->
        <div class="text-center mb-4 no-print">
            <button class="btn btn-primary me-2" onclick="printResep()">Cetak Resep</button>
            <button class="btn btn-secondary" onclick="window.history.back()">Kembali ke Daftar Kunjungan</button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS untuk Print Khusus Resep -->
    <script>
        function printResep() {
            // Opsi 1: Print seluruh halaman dengan CSS media query (sederhana)
            window.print();

            // Opsi 2: Print hanya resep di window baru (lebih fokus, uncomment jika mau pakai)
            /*
            const printWindow = window.open('', '_blank');
            const printContent = document.querySelector('.print-resep').innerHTML;
            printWindow.document.write(`
                <html>
                <head>
                    <title>Resep Obat</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
                        .header-print { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
                    </style>
                </head>
                <body onload="window.print(); window.close();">
                    <div class="header-print">
                        <h2>RESEP OBAT</h2>
                        <p>Klinik Sehat Indonesia | Tanggal: <?php echo $tanggal_kunjungan; ?></p>
                        <p><strong>Pasien:</strong> <?php echo htmlspecialchars($kunjungan['nama_pasien']); ?> | <strong>Dokter:</strong> <?php echo htmlspecialchars($kunjungan['dokter']); ?></p>
                        <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($kunjungan['diagnosis']); ?></p>
                    </div>
                    ${printContent}
                </body>
                </html>
            `);
            printWindow.document.close();
            */
        }
    </script>
</body>

</html>