  <?php
  include 'database.php';
  
    // Ambil ID kunjungan dari URL (misalnya ?id=KV-2023-001)
    $id_kunjungan = isset($_GET['id']) ? $_GET['id'] : '';

    if (empty($id_kunjungan)) {
        die("Error: ID Kunjungan tidak ditemukan. Akses halaman dengan parameter ?id=...");
    }

    // Query untuk detail kunjungan (gunakan prepared statement untuk keamanan)
    $stmt_kunjungan = $conn->prepare("SELECT * FROM kunjungan WHERE id_kunjungan = ?");
    $stmt_kunjungan->bind_param("s", $id_kunjungan);
    $stmt_kunjungan->execute();
    $result_kunjungan = $stmt_kunjungan->get_result();
    $kunjungan = $result_kunjungan->fetch_assoc();

    if (!$kunjungan) {
        die("Data kunjungan tidak ditemukan untuk ID: " . htmlspecialchars($id_kunjungan));
    }

    // Format tanggal ke format Indonesia
    $tanggal_kunjungan = date('d F Y', strtotime($kunjungan['tanggal_kunjungan']));

    // Query untuk resep
    $stmt_resep = $conn->prepare("SELECT * FROM resep WHERE id_kunjungan = ? ORDER BY id_resep");
    $stmt_resep->bind_param("s", $id_kunjungan);
    $stmt_resep->execute();
    $result_resep = $stmt_resep->get_result();
    $reseps = [];
    while ($row = $result_resep->fetch_assoc()) {
        $reseps[] = $row;
    }

    // Hitung total obat
    $total_obat = count($reseps);

    // Tutup statement dan koneksi
    $stmt_kunjungan->close();
    $stmt_resep->close();
    $conn->close();
    ?>