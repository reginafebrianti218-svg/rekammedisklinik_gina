<?php
include 'backend/database.php';


// =======================================================
// 1️⃣ AMBIL FILTER DAN PERIODE OTOMATIS (UNTUK CETAK & EXPORT)
// =======================================================
$nama_dokter_filter = $_GET['cari'] ?? '';
$periodeAwal = '';
$periodeAkhir = '';


if ($nama_dokter_filter !== '') {
  $stmt = $conn->prepare("
        SELECT
            MIN(k.tanggal_kunjungan) AS awal,
            MAX(k.tanggal_kunjungan) AS akhir
        FROM kunjungan k
        JOIN dokter d ON k.id_dokter = d.id_dokter
        WHERE d.nama_dokter LIKE CONCAT('%', ?, '%')
    ");
  $stmt->bind_param('s', $nama_dokter_filter);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();
  $periodeAwal = $res['awal'] ?? '';
  $periodeAkhir = $res['akhir'] ?? '';
  $stmt->close();
}


function tanggal_saja($ts)
{
  if (!$ts) return '';
  return date('d-m-Y', strtotime($ts));
}


$display_doctor = $nama_dokter_filter !== '' ? htmlspecialchars($nama_dokter_filter) : 'Semua Dokter';
$display_periode = ($periodeAwal && $periodeAkhir)
  ? date('d M Y', strtotime($periodeAwal)) . ' s.d ' . date('d M Y', strtotime($periodeAkhir))
  : 'Semua Tanggal';


// =======================================================
// 2️⃣ EXPORT EXCEL
// =======================================================
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
  $cari = $_GET['cari'] ?? '';
  $dari = $_GET['dari'] ?? '';
  $sampai = $_GET['sampai'] ?? '';
  $periodeTampil = 'Semua Tanggal';
  $dari_tampil = '';
  $sampai_tampil = '';


  if ($cari !== '') {
    $safe = $conn->real_escape_string($cari);
    $sqlPeriode = "
            SELECT
                MIN(k.tanggal_kunjungan) AS awal,
                MAX(k.tanggal_kunjungan) AS akhir
            FROM kunjungan k
            JOIN dokter d ON k.id_dokter = d.id_dokter
            WHERE d.nama_dokter LIKE '%$safe%'
        ";
    $p = $conn->query($sqlPeriode)->fetch_assoc();
    if ($p && $p['awal'] && $p['akhir']) {
      $periodeTampil = date('d M Y', strtotime($p['awal'])) . ' s.d ' . date('d M Y', strtotime($p['akhir']));
      $dari_tampil = tanggal_saja($p['awal']);
      $sampai_tampil = tanggal_saja($p['akhir']);
    }
  }

  // Jika user memilih range tanggal manual, gunakan itu
  if ($dari && $sampai) {
    $periodeTampil = date('d M Y', strtotime($dari)) . ' s.d ' . date('d M Y', strtotime($sampai));
    $dari_tampil = $dari;
    $sampai_tampil = $sampai;
  }


  header("Content-Type: text/html; charset=UTF-8");
  header("Content-Disposition: attachment; filename=laporan_kunjungan_" . date('Ymd_His') . ".xls");
  echo "\xEF\xBB\xBF"; // UTF-8 BOM


  $sql = "SELECT k.*, p.nama AS nama_pasien, p.NIK AS nik_pasien, d.nama_dokter
            FROM kunjungan k
            JOIN pasien p ON k.id_pasien = p.id_pasien
            JOIN dokter d ON k.id_dokter = d.id_dokter
            WHERE 1=1";


  if ($cari !== '') {
    $safe = $conn->real_escape_string($cari);
    $sql .= " AND d.nama_dokter LIKE '%$safe%'";
  }


  if ($dari_tampil && $sampai_tampil) {
    $sql .= " AND (k.tanggal_kunjungan BETWEEN '$dari_tampil 00:00:00' AND '$sampai_tampil 23:59:59')";
  }


  $sql .= " ORDER BY k.tanggal_kunjungan DESC";
  $res = $conn->query($sql);

  if (!$res) {
    die("Error: " . $conn->error);
  }

  echo "<table border='0'>
            <tr><td colspan='9' style='font-weight:bold;font-size:16pt'>LAPORAN KUNJUNGAN</td></tr>";
  echo "<tr><td colspan='9'>Dokter: " . htmlspecialchars($cari ?: 'Semua Dokter') . "</td></tr>";
  echo "<tr><td colspan='9'>Periode: $periodeTampil</td></tr>";
  echo "</table><br>";


  echo "<table border='1' cellpadding='4' cellspacing='0'>";
  echo "<tr><th>No</th><th>Tanggal</th><th>Nama Pasien</th><th>NIK</th><th>Nama Dokter</th><th>Keluhan</th><th>Diagnosa</th><th>Tindakan</th><th>Status</th></tr>";
  
  $no = 1;
  while ($r = $res->fetch_assoc()) {
    $tgl = isset($r['tanggal_kunjungan']) && !empty($r['tanggal_kunjungan']) && $r['tanggal_kunjungan'] != '0000-00-00 00:00:00'
      ? date('d-m-Y H:i', strtotime($r['tanggal_kunjungan']))
      : '';
    $nik = isset($r['nik_pasien']) ? $r['nik_pasien'] : '';
    
    echo "<tr>";
    echo "<td>" . $no . "</td>";
    echo "<td>" . $tgl . "</td>";
    echo "<td>" . htmlspecialchars($r['nama_pasien']) . "</td>";
    echo "<td>" . htmlspecialchars($nik) . "</td>";
    echo "<td>" . htmlspecialchars($r['nama_dokter']) . "</td>";
    echo "<td>" . htmlspecialchars($r['keluhan']) . "</td>";
    echo "<td>" . htmlspecialchars($r['diagnosa']) . "</td>";
    echo "<td>" . htmlspecialchars($r['tindakan']) . "</td>";
    echo "<td>" . htmlspecialchars($r['status']) . "</td>";
    echo "</tr>";
    $no++;
  }
  echo "</table>";
  exit;
}
?>




<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Laporan Kunjungan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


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

    body {
      background: #f4f6f9;
      font-family: system-ui, Segoe UI, Roboto, 'Helvetica Neue', Arial;
    }

    .container-lg {
      max-width: 1200px;
    }

    .header-title {
      margin-bottom: 18px;
    }

    .stat-card .card-body {
      padding: 12px;
    }

    .stat-card h5 {
      margin: 0;
      font-size: 14px;
      color: #444;
    }

    .stat-card .stat-number {
      font-size: 22px;
      font-weight: 700;
      color: #0b3b57;
    }

    .table thead th {
      text-align: center;
    }

    .table td,
    .table th {
      padding: 8px 10px;
    }

    /* default: header print disembunyikan */
    #print-header {
      display: none;
    }

    /* saat print: tampilkan header dan stats */
    @media print {
      .no-print {
        display: none !important;
      }

      /* tombol & filter hilang */
      .stat-row {
        display: none;
      }

      /* card hilang */
      #report-table th:last-child,
      #report-table td:last-child {
        display: none;
      }

      /* tombol Detail hilang */

      #print-header {
        display: block !important;
        margin-bottom: 12px;
        text-align: left;
      }

      #print-header h2 {
        margin: 0 0 6px 0;
        font-size: 18pt;
      }

      #print-header .meta {
        font-size: 10pt;
        color: #333;
        margin-bottom: 8px;
      }

      #print-stats {
        display: block;
        font-size: 11pt;
        margin-top: 6px;
        font-weight: normal;
      }
    }
  </style>
</head>

<body>
  <div class="container-lg p-4">


    <div class="header-title">
      <h3>Laporan Kunjungan</h3>
      <p class="text-muted">Pantau kunjungan pasien & rekap cepat.</p>
    </div>


    <div id="print-header" class="border-bottom pb-2 mb-3">
      <h2>Klinik Sehat Selalu</h2>
      <div class="meta">
        <div>LAPORAN KUNJUNGAN</div>
        <div>Dokter: <?= $display_doctor ?></div>
        <div>Periode: <?= $display_periode ?></div>
      </div>
      <div id="print-stats"></div>
    </div>


    <!-- 🔍 Filter -->
    <div class="row g-3 mb-3 no-print">
      <div class="col-md-2">
        <label class="form-label small">Dari</label>
        <input type="date" id="f-dari" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small">Sampai</label>
        <input type="date" id="f-sampai" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Cari (dokter/pasien/keluhan/status)</label>
        <input type="text" id="f-cari" class="form-control" list="daftar_dokter"
          placeholder="Mulai ketik nama dokter atau pasien...">
        <datalist id="daftar_dokter">
          <?php
          $dok = $conn->query("SELECT nama_dokter FROM dokter ORDER BY nama_dokter");
          while ($d = $dok->fetch_assoc()):
          ?>
            <option value="<?= htmlspecialchars($d['nama_dokter']) ?>">
            <?php endwhile; ?>
        </datalist>
      </div>
      <div class="col-md-4 d-flex align-items-end gap-2">
        <button id="btn-export" class="btn btn-success">Export Excel</button>
        <button id="btn-print" class="btn btn-secondary">Cetak</button>
      </div>
    </div>


    <!-- 🟦 Kartu Statistik -->
    <div class="row stat-row mb-3">
      <div class="col-md-3">
        <div class="card stat-card">
          <div class="card-body text-center">
            <h5>Total Kunjungan</h5>
            <div id="sum-total" class="stat-number">0</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card">
          <div class="card-body text-center">
            <h5>Selesai</h5>
            <div id="sum-selesai" class="stat-number">0</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card">
          <div class="card-body text-center">
            <h5>Sedang Diperiksa</h5>
            <div id="sum-diperiksa" class="stat-number">0</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card">
          <div class="card-body text-center">
            <h5>Menunggu</h5>
            <div id="sum-menunggu" class="stat-number">0</div>
          </div>
        </div>
      </div>
    </div>


    <!-- 🧾 Tabel Data -->
    <div class="table-responsive">
      <table id="report-table" class="table table-bordered table-striped align-middle">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Pasien</th>
            <th>Dokter</th>
            <th>Keluhan</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
            <th colspan="2">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $rs = $conn->query("
    SELECT k.*, p.nama AS nama_pasien, p.NIK AS nik_pasien, d.nama_dokter
    FROM kunjungan k
    JOIN pasien p ON k.id_pasien = p.id_pasien
    JOIN dokter d ON k.id_dokter = d.id_dokter
    ORDER BY k.tanggal_kunjungan DESC
  ");
          while ($r = $rs->fetch_assoc()):
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php
                $tgl = $r['tanggal_kunjungan'] ?? '';
                if (!empty($tgl) && $tgl != '0000-00-00 00:00:00') {
                  echo date('d-m-Y H:i:s', strtotime($tgl));
                } else {
                  echo '-';
                }
                ?>
              </td>
              <td>
                <?= htmlspecialchars($r['nama_pasien']); ?><br>
                <small class="text-muted">NIK: <?= htmlspecialchars($r['nik_pasien']); ?></small>
              </td>
              <td><?= htmlspecialchars($r['nama_dokter']) ?></td>
              <td><?= htmlspecialchars($r['keluhan']) ?></td>

              <td>
                <?php if (empty($r['diagnosa'])): ?>
                  <span style="color:#999; font-style:italic;">menunggu dokter / belum diperiksa</span>
                <?php else: ?>
                  <?= htmlspecialchars($r['diagnosa']) ?>
                <?php endif; ?>
              </td>

              <td>
                <?php if (empty($r['tindakan'])): ?>
                  <span style="color:#999; font-style:italic;">menunggu dokter / belum diperiksa</span>
                <?php else: ?>
                  <?= htmlspecialchars($r['tindakan']) ?>
                <?php endif; ?>
              </td>

              <td><?= htmlspecialchars($r['status']) ?></td>
              <td>
                <a href="datakunjungan/dedetail.php?id_kunjungan=<?= $r['id_kunjungan'] ?>" class="btn btn-primary btn-sm">Detail</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>

      </table>
    </div>
  </div>


  <script>
    $(function() {
      function dateOnly(full) {
        if (!full) return '';
        return full.substr(0, 10);
      }

      function updateStats() {
        let total = 0,
          selesai = 0,
          diperiksa = 0,
          menunggu = 0;

        $('#report-table tbody tr:visible').each(function() {
          total++;
          const s = $(this).find('td:nth-child(8)').text().trim().toLowerCase();
          if (s === 'selesai') selesai++;
          else if (s.includes('periksa')) diperiksa++;
          else if (s === 'menunggu') menunggu++;
        });

        $('#sum-total').text(total);
        $('#sum-selesai').text(selesai);
        $('#sum-diperiksa').text(diperiksa);
        $('#sum-menunggu').text(menunggu);
      }

      function filterTable() {
        const q = $('#f-cari').val().trim().toLowerCase();
        const dari = $('#f-dari').val();
        const sampai = $('#f-sampai').val();

        $('#report-table tbody tr').each(function() {
          const dokter = $(this).find('td:nth-child(4)').text().trim().toLowerCase();
          const fullDate = $(this).find('td:nth-child(2)').text().trim();
          let parts = fullDate.split(' ')[0].split('-');
          let rowDate = new Date(parts[2], parts[1] - 1, parts[0]);
          let dariDate = dari ? new Date(dari) : null;
          let sampaiDate = sampai ? new Date(sampai) : null;

          const matchDoc = !q || dokter.includes(q);
          const inRange = (!dariDate || rowDate >= dariDate) && (!sampaiDate || rowDate <= sampaiDate);

          $(this).toggle(matchDoc && inRange);
        });

        updateStats();
      }

      // 🔹 Live search dan filter tanggal
      $('#f-cari').on('input', filterTable);
      $('#f-dari, #f-sampai').on('change', filterTable);

      // 🔹 Pastikan semua tampil saat halaman load
      filterTable();

      // 🔹 Print
      $('#btn-print').on('click', function() {
        filterTable();
        const cari = $('#f-cari').val().trim();
        const dari = $('#f-dari').val();
        const sampai = $('#f-sampai').val();

        const dokterText = cari !== '' ? cari : 'Semua Dokter';
        const periodeText = (dari && sampai) ? formatTanggal(dari) + ' s.d ' + formatTanggal(sampai) : 'Semua Tanggal';

        $('#print-header .meta').html(`
      <div>LAPORAN KUNJUNGAN</div>
      <div>Dokter: ${dokterText}</div>
      <div>Periode: ${periodeText}</div>
    `);

        $('#print-stats').html(`
      Total Kunjungan: ${$('#sum-total').text()} |
      Selesai: ${$('#sum-selesai').text()} |
      Sedang Diperiksa: ${$('#sum-diperiksa').text()} |
      Menunggu: ${$('#sum-menunggu').text()}
    `);

        $('#print-header').show();
        window.print();
        $('#print-header').hide();
      });

      // 🔹 Export
      $('#btn-export').on('click', function() {
        const cari = $('#f-cari').val().trim();
        const dari = $('#f-dari').val();
        const sampai = $('#f-sampai').val();
        let url = '?export=excel&cari=' + encodeURIComponent(cari);
        if (dari) url += '&dari=' + encodeURIComponent(dari);
        if (sampai) url += '&sampai=' + encodeURIComponent(sampai);
        window.location.href = url;
      });

      function formatTanggal(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', {
          day: '2-digit',
          month: 'short',
          year: 'numeric'
        });
      }
    });
  </script>
</body>

</html>