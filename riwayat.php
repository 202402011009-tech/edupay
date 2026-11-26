<?php
require_once 'config/auth.php';
requireRole(['siswa']);

$idSiswa = (int)($_SESSION['user']['id_siswa'] ?? 0);
$st = $conn->prepare("SELECT p.*, j.nama_jenis, t.tahun 
    FROM pembayaran p 
    JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis 
    JOIN tahun_ajaran t ON p.id_tahun=t.id_tahun 
    WHERE p.id_siswa=? ORDER BY p.tgl_bayar DESC");
$st->bind_param("i", $idSiswa);
$st->execute();
$rows = $st->get_result();

include 'includes/header.php';
?>
<h5 class="fw-bold mb-3">Riwayat Pembayaran Sekolah Saya</h5>
<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>Kode</th><th>Tahun Ajaran</th><th>Tagihan</th><th>Tanggal</th><th>Nominal</th><th>Status</th><th>Kuitansi</th></tr></thead>
      <tbody>
        <?php while($r = $rows->fetch_assoc()): ?>
        <tr>
          <td><code><?= e($r['kode_transaksi']) ?></code></td>
          <td><?= e($r['tahun']) ?></td>
          <td><?= e($r['nama_jenis']) ?> <small class="text-muted">(<?= e($r['bulan_bayar']) ?>)</small></td>
          <td><?= e($r['tgl_bayar']) ?></td>
          <td class="fw-bold text-success"><?= rupiah($r['jumlah_bayar']) ?></td>
          <td><span class="badge bg-<?= $r['status']==='Lunas'?'success':'warning text-dark' ?>"><?= e($r['status']) ?></span></td>
          <td><a href="kuitansi.php?id=<?= $r['id_pembayaran'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-printer me-1"></i>Cetak</a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include 'includes/footer.php'; ?>