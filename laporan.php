<?php
require_once 'config/auth.php';
requireRole(['admin', 'petugas']);

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$id_kelas  = (int)($_GET['id_kelas'] ?? 0);
$id_jenis  = (int)($_GET['id_jenis'] ?? 0);

$sql = "SELECT p.kode_transaksi, p.tgl_bayar, s.nisn, s.nama_siswa, k.nama_kelas, j.nama_jenis, p.bulan_bayar, p.metode_bayar, p.status, p.jumlah_bayar
        FROM pembayaran p
        JOIN siswa s ON p.id_siswa=s.id_siswa
        JOIN kelas k ON s.id_kelas=k.id_kelas
        JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis
        WHERE p.tgl_bayar BETWEEN ? AND ?";
$params = [$tgl_awal, $tgl_akhir];
$types  = "ss";

if ($id_kelas > 0) { $sql .= " AND s.id_kelas=?"; $params[] = $id_kelas; $types .= "i"; }
if ($id_jenis > 0) { $sql .= " AND p.id_jenis=?"; $params[] = $id_jenis; $types .= "i"; }
$sql .= " ORDER BY p.tgl_bayar DESC";

$st = $conn->prepare($sql);
$st->bind_param($types, ...$params);
$st->execute();
$rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);

// Handler Export CSV (harus sebelum HTML)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan_edupay_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Kode Transaksi','Tanggal','NISN','Nama Siswa','Kelas','Jenis Pembayaran','Periode','Metode','Status','Nominal']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['kode_transaksi'],$r['tgl_bayar'],$r['nisn'],$r['nama_siswa'],$r['nama_kelas'],$r['nama_jenis'],$r['bulan_bayar'],$r['metode_bayar'],$r['status'],$r['jumlah_bayar']]);
    }
    fclose($out);
    exit;
}

$kelasList = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas")->fetch_all(MYSQLI_ASSOC);
$jenisList = $conn->query("SELECT * FROM jenis_pembayaran ORDER BY nama_jenis")->fetch_all(MYSQLI_ASSOC);
$grandTotal = array_sum(array_column($rows, 'jumlah_bayar'));

include 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
  <h5 class="fw-bold mb-0">Laporan Pemasukan Keuangan Sekolah</h5>
  <div class="d-flex gap-2">
    <a href="?<?= http_build_query(array_merge($_GET, ['export' => 'csv'])) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Export CSV</a>
    <button onclick="window.print()" class="btn btn-dark btn-sm"><i class="bi bi-printer"></i> Cetak PDF</button>
  </div>
</div>

<form class="card border-0 shadow-sm p-3 mb-3 no-print" method="GET">
  <div class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label small">Dari Tanggal</label><input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= e($tgl_awal) ?>"></div>
    <div class="col-md-3"><label class="form-label small">Sampai Tanggal</label><input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= e($tgl_akhir) ?>"></div>
    <div class="col-md-2"><label class="form-label small">Kelas</label>
      <select name="id_kelas" class="form-select form-select-sm"><option value="0">Semua</option><?php foreach($kelasList as $k): ?><option value="<?= $k['id_kelas'] ?>" <?= $id_kelas==$k['id_kelas']?'selected':'' ?>><?= e($k['nama_kelas']) ?></option><?php endforeach; ?></select>
    </div>
    <div class="col-md-2"><label class="form-label small">Jenis</label>
      <select name="id_jenis" class="form-select form-select-sm"><option value="0">Semua</option><?php foreach($jenisList as $j): ?><option value="<?= $j['id_jenis'] ?>" <?= $id_jenis==$j['id_jenis']?'selected':'' ?>><?= e($j['nama_jenis']) ?></option><?php endforeach; ?></select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel"></i> Filter</button></div>
  </div>
</form>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="text-center mb-3">
      <h6 class="fw-bold mb-0">REKAPITULASI PEMBAYARAN SEKOLAH — EDUPAY</h6>
      <small class="text-muted">Periode: <?= e($tgl_awal) ?> s/d <?= e($tgl_akhir) ?></small>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-sm align-middle">
        <thead class="table-light"><tr><th>Kode</th><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Tagihan</th><th>Metode</th><th>Status</th><th class="text-end">Nominal</th></tr></thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
          <?php else: foreach($rows as $r): ?>
            <tr>
              <td><code><?= e($r['kode_transaksi']) ?></code></td>
              <td><?= e($r['tgl_bayar']) ?></td>
              <td><?= e($r['nama_siswa']) ?></td>
              <td><?= e($r['nama_kelas']) ?></td>
              <td><?= e($r['nama_jenis']) ?> (<?= e($r['bulan_bayar']) ?>)</td>
              <td><?= e($r['metode_bayar']) ?></td>
              <td><?= e($r['status']) ?></td>
              <td class="text-end"><?= rupiah($r['jumlah_bayar']) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
          <tr><td colspan="7" class="text-end">GRAND TOTAL PEMASUKAN</td><td class="text-end text-success"><?= rupiah($grandTotal) ?></td></tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>