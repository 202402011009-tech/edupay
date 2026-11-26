<?php
require_once 'config/auth.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi       = $_POST['aksi'] ?? '';
    $nama_kelas = trim($_POST['nama_kelas'] ?? '');
    $tingkat    = $_POST['tingkat'] ?? 'X';
    $kompetensi = trim($_POST['kompetensi'] ?? '');

    if ($aksi === 'tambah') {
        $st = $conn->prepare("INSERT INTO kelas (nama_kelas, tingkat, kompetensi) VALUES (?, ?, ?)");
        $st->bind_param("sss", $nama_kelas, $tingkat, $kompetensi);
        $st->execute();
        setFlash('success', 'Data kelas berhasil ditambahkan.');
    } elseif ($aksi === 'edit') {
        $id = (int)$_POST['id_kelas'];
        $st = $conn->prepare("UPDATE kelas SET nama_kelas=?, tingkat=?, kompetensi=? WHERE id_kelas=?");
        $st->bind_param("sssi", $nama_kelas, $tingkat, $kompetensi, $id);
        $st->execute();
        setFlash('success', 'Data kelas berhasil diperbarui.');
    }
    header('Location: kelas.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $st = $conn->prepare("DELETE FROM kelas WHERE id_kelas=?");
    $st->bind_param("i", $id);
    if (@$st->execute()) {
        setFlash('success', 'Kelas berhasil dihapus.');
    } else {
        setFlash('danger', 'Kelas gagal dihapus karena masih memiliki data siswa.');
    }
    header('Location: kelas.php');
    exit;
}

$data = $conn->query("SELECT * FROM kelas ORDER BY tingkat, nama_kelas");
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Manajemen Data Kelas</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah Kelas</button>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>#</th><th>Nama Kelas</th><th>Tingkat</th><th>Kompetensi / Jurusan</th><th width="140">Aksi</th></tr></thead>
      <tbody>
        <?php $no=1; while($row = $data->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td class="fw-semibold"><?= e($row['nama_kelas']) ?></td>
          <td><span class="badge bg-secondary"><?= e($row['tingkat']) ?></span></td>
          <td><?= e($row['kompetensi']) ?></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id_kelas'] ?>"><i class="bi bi-pencil"></i></button>
            <a href="kelas.php?hapus=<?= $row['id_kelas'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kelas ini?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <div class="modal fade" id="edit<?= $row['id_kelas'] ?>" tabindex="-1">
          <div class="modal-dialog"><form method="POST" class="modal-content">
            <div class="modal-header"><h6 class="modal-title">Edit Kelas</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
              <input type="hidden" name="aksi" value="edit">
              <input type="hidden" name="id_kelas" value="<?= $row['id_kelas'] ?>">
              <div class="mb-2"><label class="form-label">Nama Kelas</label><input type="text" name="nama_kelas" class="form-control" value="<?= e($row['nama_kelas']) ?>" required></div>
              <div class="mb-2"><label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-select">
                  <?php foreach(['X','XI','XII'] as $t): ?><option <?= $row['tingkat']===$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="mb-2"><label class="form-label">Kompetensi</label><input type="text" name="kompetensi" class="form-control" value="<?= e($row['kompetensi']) ?>" required></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
          </form></div>
        </div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog"><form method="POST" class="modal-content">
    <div class="modal-header"><h6 class="modal-title">Tambah Kelas Baru</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="aksi" value="tambah">
      <div class="mb-2"><label class="form-label">Nama Kelas</label><input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X RPL 2" required></div>
      <div class="mb-2"><label class="form-label">Tingkat</label><select name="tingkat" class="form-select"><option>X</option><option>XI</option><option>XII</option></select></div>
      <div class="mb-2"><label class="form-label">Kompetensi</label><input type="text" name="kompetensi" class="form-control" placeholder="Contoh: Rekayasa Perangkat Lunak" required></div>
    </div>
    <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
  </form></div>
</div>
<?php include 'includes/footer.php'; ?>