<?php
require_once 'config/auth.php';
requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $kode       = 'TRX-' . date('YmdHis') . rand(10, 99);
        $id_siswa   = (int)$_POST['id_siswa'];
        $id_jenis   = (int)$_POST['id_jenis'];
        $id_tahun   = (int)$_POST['id_tahun'];
        $id_petugas = (int)$_SESSION['user']['id_user'];
        $bulan      = trim($_POST['bulan_bayar'] ?? '-');
        $tgl        = $_POST['tgl_bayar'] ?? date('Y-m-d');
        $jumlah     = (float)$_POST['jumlah_bayar'];
        $metode     = $_POST['metode_bayar'] ?? 'Tunai';
        $status     = $_POST['status'] ?? 'Lunas';
        $ket        = trim($_POST['keterangan'] ?? '');

        $st = $conn->prepare("INSERT INTO pembayaran (kode_transaksi, id_siswa, id_jenis, id_tahun, id_petugas, bulan_bayar, tgl_bayar, jumlah_bayar, metode_bayar, status, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $st->bind_param("siiiissdsss", $kode, $id_siswa, $id_jenis, $id_tahun, $id_petugas, $bulan, $tgl, $jumlah, $metode, $status, $ket);
        $st->execute();
        setFlash('success', "Pembayaran $kode berhasil dicatat!");
    } elseif ($aksi === 'edit') {
        $id     = (int)$_POST['id_pembayaran'];
        $jumlah = (float)$_POST['jumlah_bayar'];
        $metode = $_POST['metode_bayar'];
        $status = $_POST['status'];
        $ket    = trim($_POST['keterangan']);
        $st = $conn->prepare("UPDATE pembayaran SET jumlah_bayar=?, metode_bayar=?, status=?, keterangan=? WHERE id_pembayaran=?");
        $st->bind_param("dsssi", $jumlah, $metode, $status, $ket, $id);
        $st->execute();
        setFlash('success', 'Data transaksi berhasil diperbarui.');
    }
    header('Location: transaksi.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $st = $conn->prepare("DELETE FROM pembayaran WHERE id_pembayaran=?");
    $st->bind_param("i", $id);
    $st->execute();
    setFlash('success', 'Transaksi berhasil dihapus.');
    header('Location: transaksi.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$siswaOpt = $conn->query("SELECT s.id_siswa, s.nisn, s.nama_siswa, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas=k.id_kelas ORDER BY s.nama_siswa")->fetch_all(MYSQLI_ASSOC);
$jenisOpt = $conn->query("SELECT * FROM jenis_pembayaran ORDER BY nama_jenis")->fetch_all(MYSQLI_ASSOC);
$tahunOpt = $conn->query("SELECT * FROM tahun_ajaran ORDER BY status ASC, tahun DESC")->fetch_all(MYSQLI_ASSOC);

$sql = "SELECT p.*, s.nama_siswa, s.nisn, k.nama_kelas, j.nama_jenis, u.nama_lengkap AS petugas
        FROM pembayaran p
        JOIN siswa s ON p.id_siswa=s.id_siswa
        JOIN kelas k ON s.id_kelas=k.id_kelas
        JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis
        JOIN users u ON p.id_petugas=u.id_user
        WHERE 1=1";
if ($q !== '') {
    $sql .= " AND (p.kode_transaksi LIKE ? OR s.nama_siswa LIKE ? OR s.nisn LIKE ? OR p.bulan_bayar LIKE ?)";
    $like = "%$q%";
    $st = $conn->prepare($sql . " ORDER BY p.id_pembayaran DESC");
    $st->bind_param("ssss", $like, $like, $like, $like);
    $st->execute();
    $list = $st->get_result();
} else {
    $list = $conn->query($sql . " ORDER BY p.id_pembayaran DESC");
}

include 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Transaksi Pembayaran Sekolah</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalBayar"><i class="bi bi-plus-circle"></i> Catat Pembayaran</button>
</div>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-5"><input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kode transaksi, NISN, nama siswa, atau bulan..." value="<?= e($q) ?>"></div>
  <div class="col-md-4"><button class="btn btn-sm btn-dark"><i class="bi bi-search"></i> Cari</button> <a href="transaksi.php" class="btn btn-sm btn-outline-secondary">Reset</a></div>
</form>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>Kode</th><th>Siswa & Kelas</th><th>Tagihan</th><th>Tgl Bayar</th><th>Jumlah</th><th>Metode / Status</th><th width="160">Aksi</th></tr>
      </thead>
      <tbody>
        <?php while($r = $list->fetch_assoc()): ?>
        <tr>
          <td><code><?= e($r['kode_transaksi']) ?></code></td>
          <td><b><?= e($r['nama_siswa']) ?></b><br><small class="text-muted"><?= e($r['nisn']) ?> — <?= e($r['nama_kelas']) ?></small></td>
          <td><?= e($r['nama_jenis']) ?><br><small class="text-muted"><?= e($r['bulan_bayar']) ?></small></td>
          <td><?= e($r['tgl_bayar']) ?></td>
          <td class="fw-bold text-success"><?= rupiah($r['jumlah_bayar']) ?></td>
          <td><span class="badge bg-secondary"><?= e($r['metode_bayar']) ?></span> <span class="badge bg-<?= $r['status']==='Lunas'?'success':'warning text-dark' ?>"><?= e($r['status']) ?></span></td>
          <td>
            <a href="kuitansi.php?id=<?= $r['id_pembayaran'] ?>" target="_blank" class="btn btn-sm btn-outline-dark" title="Cetak Kuitansi"><i class="bi bi-printer"></i></a>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edT<?= $r['id_pembayaran'] ?>"><i class="bi bi-pencil"></i></button>
            <a href="transaksi.php?hapus=<?= $r['id_pembayaran'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus transaksi ini?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <div class="modal fade" id="edT<?= $r['id_pembayaran'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
          <div class="modal-header"><h6 class="modal-title">Edit Transaksi <?= e($r['kode_transaksi']) ?></h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="edit"><input type="hidden" name="id_pembayaran" value="<?= $r['id_pembayaran'] ?>">
            <div class="mb-2"><label class="form-label">Jumlah Bayar (Rp)</label><input type="number" name="jumlah_bayar" class="form-control" value="<?= (int)$r['jumlah_bayar'] ?>" required></div>
            <div class="mb-2"><label class="form-label">Metode</label><select name="metode_bayar" class="form-select"><?php foreach(['Tunai','Transfer Bank','QRIS'] as $m): ?><option <?= $r['metode_bayar']===$m?'selected':'' ?>><?= $m ?></option><?php endforeach; ?></select></div>
            <div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select"><option <?= $r['status']==='Lunas'?'selected':'' ?>>Lunas</option><option <?= $r['status']==='Cicilan'?'selected':'' ?>>Cicilan</option></select></div>
            <div class="mb-2"><label class="form-label">Keterangan</label><input type="text" name="keterangan" class="form-control" value="<?= e($r['keterangan']) ?>"></div>
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
        </form></div></div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
  <div class="modal-header"><h6 class="modal-title">Entri Pembayaran Baru</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" name="aksi" value="tambah">
    <div class="mb-2"><label class="form-label">Pilih Siswa</label>
      <select name="id_siswa" class="form-select" required>
        <option value="">-- Pilih Siswa --</option>
        <?php foreach($siswaOpt as $s): ?><option value="<?= $s['id_siswa'] ?>"><?= e($s['nisn'].' - '.$s['nama_siswa'].' ('.$s['nama_kelas'].')') ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label class="form-label">Jenis Pembayaran</label>
      <select name="id_jenis" id="pilihJenis" class="form-select" required onchange="document.getElementById('inputNominal').value=this.options[this.selectedIndex].dataset.nominal || ''">
        <option value="">-- Pilih Jenis --</option>
        <?php foreach($jenisOpt as $j): ?><option value="<?= $j['id_jenis'] ?>" data-nominal="<?= (int)$j['nominal'] ?>"><?= e($j['nama_jenis']) ?> (<?= rupiah($j['nominal']) ?>)</option><?php endforeach; ?>
      </select>
    </div>
    <div class="row g-2 mb-2">
      <div class="col-6"><label class="form-label">Tahun Ajaran</label>
        <select name="id_tahun" class="form-select"><?php foreach($tahunOpt as $t): ?><option value="<?= $t['id_tahun'] ?>"><?= e($t['tahun']) ?></option><?php endforeach; ?></select>
      </div>
      <div class="col-6"><label class="form-label">Bulan / Periode</label><input type="text" name="bulan_bayar" class="form-control" placeholder="Contoh: Desember 2026" required></div>
    </div>
    <div class="row g-2 mb-2">
      <div class="col-6"><label class="form-label">Tanggal Bayar</label><input type="date" name="tgl_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      <div class="col-6"><label class="form-label">Jumlah Bayar (Rp)</label><input type="number" name="jumlah_bayar" id="inputNominal" class="form-control" required></div>
    </div>
    <div class="row g-2 mb-2">
      <div class="col-6"><label class="form-label">Metode</label><select name="metode_bayar" class="form-select"><option>Tunai</option><option>Transfer Bank</option><option>QRIS</option></select></div>
      <div class="col-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Lunas</option><option>Cicilan</option></select></div>
    </div>
    <div class="mb-2"><label class="form-label">Keterangan</label><input type="text" name="keterangan" class="form-control" placeholder="Opsional"></div>
  </div>
  <div class="modal-footer"><button class="btn btn-primary">Simpan Pembayaran</button></div>
</form></div></div>
<?php include 'includes/footer.php'; ?>