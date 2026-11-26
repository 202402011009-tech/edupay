<?php
require_once 'config/auth.php';
requireLogin();

$role = $_SESSION['user']['role'];

if ($role === 'siswa') {
    $idSiswa = (int)($_SESSION['user']['id_siswa'] ?? 0);
    $st = $conn->prepare("SELECT COUNT(*) AS jml, COALESCE(SUM(jumlah_bayar),0) AS total FROM pembayaran WHERE id_siswa = ?");
    $st->bind_param("i", $idSiswa);
    $st->execute();
    $statSiswa = $st->get_result()->fetch_assoc();

    $stRec = $conn->prepare("SELECT p.*, j.nama_jenis FROM pembayaran p JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis WHERE p.id_siswa=? ORDER BY p.tgl_bayar DESC LIMIT 5");
    $stRec->bind_param("i", $idSiswa);
    $stRec->execute();
    $recent = $stRec->get_result();
} else {
    $totalSiswa = $conn->query("SELECT COUNT(*) AS c FROM siswa")->fetch_assoc()['c'];
    $totalKelas = $conn->query("SELECT COUNT(*) AS c FROM kelas")->fetch_assoc()['c'];
    $totalTrx   = $conn->query("SELECT COUNT(*) AS c FROM pembayaran")->fetch_assoc()['c'];
    $totalUang  = $conn->query("SELECT COALESCE(SUM(jumlah_bayar),0) AS s FROM pembayaran")->fetch_assoc()['s'];

    $recent = $conn->query("SELECT p.*, s.nama_siswa, s.nisn, j.nama_jenis 
        FROM pembayaran p 
        JOIN siswa s ON p.id_siswa=s.id_siswa 
        JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis 
        ORDER BY p.id_pembayaran DESC LIMIT 5");
}

include 'includes/header.php';
?>

<?php if ($role === 'siswa'): ?>
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-secondary small">Total Pembayaran Tercatat</div>
        <h3 class="fw-bold text-primary mb-0"><?= rupiah($statSiswa['total']) ?></h3>
      </div></div>
    </div>
    <div class="col-md-6">
      <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-secondary small">Jumlah Transaksi</div>
        <h3 class="fw-bold text-success mb-0"><?= (int)$statSiswa['jml'] ?> Transaksi</h3>
      </div></div>
    </div>
  </div>
<?php else: ?>
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small class="text-secondary">Total Siswa</small><h3 class="fw-bold text-dark mb-0"><?= $totalSiswa ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small class="text-secondary">Total Kelas</small><h3 class="fw-bold text-dark mb-0"><?= $totalKelas ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small class="text-secondary">Total Transaksi</small><h3 class="fw-bold text-primary mb-0"><?= $totalTrx ?></h3></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small class="text-secondary">Total Pemasukan</small><h4 class="fw-bold text-success mb-0"><?= rupiah($totalUang) ?></h4></div></div></div>
  </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
    <span>Transaksi Pembayaran Terbaru</span>
    <a href="<?= $role==='siswa'?'riwayat.php':'transaksi.php' ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Kode</th>
          <?php if ($role !== 'siswa'): ?><th>Siswa</th><?php endif; ?>
          <th>Jenis Tagihan</th>
          <th>Tanggal</th>
          <th>Nominal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $recent->fetch_assoc()): ?>
          <tr>
            <td><code><?= e($r['kode_transaksi']) ?></code></td>
            <?php if ($role !== 'siswa'): ?><td><?= e($r['nama_siswa']) ?> <small class="text-muted">(<?= e($r['nisn']) ?>)</small></td><?php endif; ?>
            <td><?= e($r['nama_jenis']) ?> <small class="text-muted"><?= e($r['bulan_bayar']) ?></small></td>
            <td><?= e($r['tgl_bayar']) ?></td>
            <td class="fw-semibold"><?= rupiah($r['jumlah_bayar']) ?></td>
            <td><span class="badge bg-<?= $r['status']==='Lunas'?'success':'warning text-dark' ?>"><?= e($r['status']) ?></span></td>
            <td><a href="kuitansi.php?id=<?= $r['id_pembayaran'] ?>" target="_blank" class="btn btn-sm btn-outline-dark"><i class="bi bi-printer"></i></a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>