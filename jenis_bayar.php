<?php
require_once 'config/auth.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $nama = trim($_POST['nama_jenis'] ?? '');
    $nom  = (float)($_POST['nominal'] ?? 0);
    $tipe = $_POST['tipe'] ?? 'bulanan';

    if ($aksi === 'tambah') {
        $st = $conn->prepare("INSERT INTO jenis_pembayaran (nama_jenis, nominal, tipe) VALUES (?, ?, ?)");
        $st->bind_param("sds", $nama, $nom, $tipe);
        $st->execute();
        setFlash('success', 'Jenis pembayaran berhasil ditambahkan.');
    } elseif ($aksi === 'edit') {
        $id = (int)$_POST['id_jenis'];
        $st = $conn->prepare("UPDATE jenis_pembayaran SET nama_jenis=?, nominal=?, tipe=? WHERE id_jenis=?");
        $st->bind_param("sdsi", $nama, $nom, $tipe, $id);
        $st->execute();
        setFlash('success', 'Jenis pembayaran berhasil diperbarui.');
    }
    header('Location: jenis_bayar.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $st = $conn->prepare("DELETE FROM jenis_pembayaran WHERE id_jenis=?");
    $st->bind_param("i", $id);
    if (@$st->execute()) setFlash('success', 'Berhasil dihapus.');
    else setFlash('danger', 'Tidak bisa dihapus karena sudah dipakai pada transaksi.');
    header('Location: jenis_bayar.php');
    exit;
}

$data = $conn->query("SELECT * FROM jenis_pembayaran ORDER BY id_jenis DESC");
include 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Jenis Pembayaran & Tarif</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Jenis</button>
</div>
<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>#</th><th>Nama Tagihan</th><th>Nominal Default</th><th>Tipe</th><th width="140">Aksi</th></tr></thead>
      <tbody>
        <?php $no=1; while($r = $data->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td class="fw-semibold"><?= e($r['nama_jenis']) ?></td>
          <td><?= rupiah($r['nominal']) ?></td>
          <td><span class="badge bg-info text-dark text-uppercase"><?= e($r['tipe']) ?></span></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ed<?= $r['id_jenis'] ?>"><i class="bi bi-pencil"></i></button>
            <a href="jenis_bayar.php?hapus=<?= $r['id_jenis'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jenis ini?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <div class="modal fade" id="ed<?= $r['id_jenis'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
          <div class="modal-header"><h6 class="modal-title">Edit Jenis Pembayaran</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="edit"><input type="hidden" name="id_jenis" value="<?= $r['id_jenis'] ?>">
            <div class="mb-2"><label class="form-label">Nama Tagihan</label><input type="text" name="nama_jenis" class="form-control" value="<?= e($r['nama_jenis']) ?>" required></div>
            <div class="mb-2"><label class="form-label">Nominal (Rp)</label><input type="number" name="nominal" class="form-control" value="<?= (int)$r['nominal'] ?>" required></div>
            <div class="mb-2"><label class="form-label">Tipe</label><select name="tipe" class="form-select"><option value="bulanan" <?= $r['tipe']==='bulanan'?'selected':'' ?>>Bulanan</option><option value="sekali" <?= $r['tipe']==='sekali'?'selected':'' ?>>Sekali Bayar</option></select></div>
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
        </form></div></div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
  <div class="modal-header"><h6 class="modal-title">Tambah Jenis Pembayaran</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" name="aksi" value="tambah">
    <div class="mb-2"><label class="form-label">Nama Tagihan</label><input type="text" name="nama_jenis" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Nominal (Rp)</label><input type="number" name="nominal" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Tipe</label><select name="tipe" class="form-select"><option value="bulanan">Bulanan</option><option value="sekali">Sekali Bayar</option></select></div>
  </div>
  <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
</form></div></div>
<?php include 'includes/footer.php'; ?>