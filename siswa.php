<?php
require_once 'config/auth.php';
requireRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $nisn     = trim($_POST['nisn'] ?? '');
    $nama     = trim($_POST['nama_siswa'] ?? '');
    $id_kelas = (int)$_POST['id_kelas'];
    $ortu     = trim($_POST['nama_ortu'] ?? '');
    $telp     = trim($_POST['no_telp'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');

    if ($aksi === 'tambah') {
        // Buat akun login otomatis untuk siswa/ortu (username = NISN, password = siswa123)
        $hash = password_hash('siswa123', PASSWORD_DEFAULT);
        $role = 'siswa';
        $stU = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        $stU->bind_param("ssss", $nisn, $hash, $nama, $role);
        if (@$stU->execute()) {
            $idUser = $conn->insert_id;
            $stS = $conn->prepare("INSERT INTO siswa (id_user, nisn, nama_siswa, id_kelas, nama_ortu, no_telp, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stS->bind_param("ississs", $idUser, $nisn, $nama, $id_kelas, $ortu, $telp, $alamat);
            $stS->execute();
            setFlash('success', "Siswa berhasil ditambahkan! Login siswa: username $nisn, password default: siswa123");
        } else {
            setFlash('danger', 'NISN sudah terdaftar di sistem.');
        }
    } elseif ($aksi === 'edit') {
        $id = (int)$_POST['id_siswa'];
        $stS = $conn->prepare("UPDATE siswa SET nisn=?, nama_siswa=?, id_kelas=?, nama_ortu=?, no_telp=?, alamat=? WHERE id_siswa=?");
        $stS->bind_param("ssisssi", $nisn, $nama, $id_kelas, $ortu, $telp, $alamat, $id);
        $stS->execute();
        setFlash('success', 'Data siswa berhasil diperbarui.');
    }
    header('Location: siswa.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $st = $conn->prepare("DELETE FROM siswa WHERE id_siswa=?");
    $st->bind_param("i", $id);
    $st->execute();
    setFlash('success', 'Data siswa berhasil dihapus.');
    header('Location: siswa.php');
    exit;
}

$q       = trim($_GET['q'] ?? '');
$fKelas  = (int)($_GET['kelas'] ?? 0);
$kelasList = $conn->query("SELECT * FROM kelas ORDER BY tingkat, nama_kelas")->fetch_all(MYSQLI_ASSOC);

$sql = "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas=k.id_kelas WHERE 1=1";
$params = []; $types = "";
if ($q !== '') {
    $sql .= " AND (s.nisn LIKE ? OR s.nama_siswa LIKE ? OR s.nama_ortu LIKE ?)";
    $like = "%$q%";
    $params = array_merge($params, [$like, $like, $like]);
    $types .= "sss";
}
if ($fKelas > 0) {
    $sql .= " AND s.id_kelas = ?";
    $params[] = $fKelas;
    $types .= "i";
}
$sql .= " ORDER BY s.id_siswa DESC";
$stList = $conn->prepare($sql);
if ($types !== "") $stList->bind_param($types, ...$params);
$stList->execute();
$siswaList = $stList->get_result();

include 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">Data Siswa</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-person-plus"></i> Tambah Siswa</button>
</div>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-5"><input type="text" name="q" class="form-control form-control-sm" placeholder="Cari NISN, nama siswa, atau orang tua..." value="<?= e($q) ?>"></div>
  <div class="col-md-3">
    <select name="kelas" class="form-select form-select-sm">
      <option value="0">-- Semua Kelas --</option>
      <?php foreach($kelasList as $k): ?><option value="<?= $k['id_kelas'] ?>" <?= $fKelas==$k['id_kelas']?'selected':'' ?>><?= e($k['nama_kelas']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <button class="btn btn-sm btn-dark"><i class="bi bi-search"></i> Cari</button>
    <a href="siswa.php" class="btn btn-sm btn-outline-secondary">Reset</a>
  </div>
</form>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Orang Tua</th><th>No. Telp</th><th width="130">Aksi</th></tr></thead>
      <tbody>
        <?php while($s = $siswaList->fetch_assoc()): ?>
        <tr>
          <td><code><?= e($s['nisn']) ?></code></td>
          <td class="fw-semibold"><?= e($s['nama_siswa']) ?></td>
          <td><span class="badge bg-primary"><?= e($s['nama_kelas']) ?></span></td>
          <td><?= e($s['nama_ortu']) ?></td>
          <td><?= e($s['no_telp']) ?></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edS<?= $s['id_siswa'] ?>"><i class="bi bi-pencil"></i></button>
            <a href="siswa.php?hapus=<?= $s['id_siswa'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus siswa beserta riwayat bayarnya?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <div class="modal fade" id="edS<?= $s['id_siswa'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
          <div class="modal-header"><h6 class="modal-title">Edit Siswa</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="edit"><input type="hidden" name="id_siswa" value="<?= $s['id_siswa'] ?>">
            <div class="mb-2"><label class="form-label">NISN</label><input type="text" name="nisn" class="form-control" value="<?= e($s['nisn']) ?>" required></div>
            <div class="mb-2"><label class="form-label">Nama Siswa</label><input type="text" name="nama_siswa" class="form-control" value="<?= e($s['nama_siswa']) ?>" required></div>
            <div class="mb-2"><label class="form-label">Kelas</label>
              <select name="id_kelas" class="form-select">
                <?php foreach($kelasList as $k): ?><option value="<?= $k['id_kelas'] ?>" <?= $s['id_kelas']==$k['id_kelas']?'selected':'' ?>><?= e($k['nama_kelas']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2"><label class="form-label">Nama Orang Tua</label><input type="text" name="nama_ortu" class="form-control" value="<?= e($s['nama_ortu']) ?>" required></div>
            <div class="mb-2"><label class="form-label">No. Telp</label><input type="text" name="no_telp" class="form-control" value="<?= e($s['no_telp']) ?>" required></div>
            <div class="mb-2"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= e($s['alamat']) ?></textarea></div>
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
        </form></div></div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
  <div class="modal-header"><h6 class="modal-title">Tambah Siswa Baru</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" name="aksi" value="tambah">
    <div class="mb-2"><label class="form-label">NISN (Sekaligus Username Login)</label><input type="text" name="nisn" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Nama Lengkap Siswa</label><input type="text" name="nama_siswa" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Kelas</label>
      <select name="id_kelas" class="form-select" required>
        <?php foreach($kelasList as $k): ?><option value="<?= $k['id_kelas'] ?>"><?= e($k['nama_kelas']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label class="form-label">Nama Orang Tua / Wali</label><input type="text" name="nama_ortu" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">No. Telepon / WA</label><input type="text" name="no_telp" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="modal-footer"><button class="btn btn-primary">Simpan Siswa</button></div>
</form></div></div>
<?php include 'includes/footer.php'; ?>