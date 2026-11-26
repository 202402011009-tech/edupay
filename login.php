<?php
require_once __DIR__ . '/config/database.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$setupError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $conn->prepare("SELECT id_user, username, password, nama_lengkap, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id_user'      => $user['id_user'],
                'username'     => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'],
            ];

            if ($user['role'] === 'siswa') {
                $stS = $conn->prepare("SELECT id_siswa FROM siswa WHERE id_user = ? LIMIT 1");
                $stS->bind_param("i", $user['id_user']);
                $stS->execute();
                $sRow = $stS->get_result()->fetch_assoc();
                $_SESSION['user']['id_siswa'] = $sRow['id_siswa'] ?? 0;
            }

            header('Location: dashboard.php');
            exit;
        } else {
            setFlash('danger', 'Username atau password salah!');
        }
    } catch (Throwable $e) {
        $setupError = 'Tabel database belum siap (' . $e->getMessage() . '). Silakan klik tombol Setup Database di bawah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — EduPay</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #0b1120; min-height: 100vh; display: flex; align-items: center; justify-content: center; color: #e2e8f0; padding: 16px; }
    .login-card { background: #111827; border: 1px solid #1f2937; border-radius: 16px; max-width: 420px; width: 100%; }
  </style>
</head>
<body>
  <div class="login-card p-4 p-md-5 shadow-lg">
    <div class="text-center mb-4">
      <a href="index.php" class="text-decoration-none text-white fw-bold fs-3">
        <i class="bi bi-wallet2 text-primary me-2"></i>EduPay
      </a>
      <p class="text-secondary small mt-1">Masuk ke Portal Pembayaran Sekolah</p>
    </div>

    <?php if ($setupError !== ''): ?>
      <div class="alert alert-warning small">
        <?= e($setupError) ?>
        <div class="mt-2"><a href="seed.php" class="btn btn-sm btn-dark w-100">Jalankan Setup Database (seed.php)</a></div>
      </div>
    <?php endif; ?>

    <?php showFlash(); ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label small text-secondary">Username / NISN</label>
        <input type="text" name="username" class="form-control bg-dark text-white border-secondary" required autofocus placeholder="Contoh: admin">
      </div>
      <div class="mb-4">
        <label class="form-label small text-secondary">Password</label>
        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required placeholder="Masukkan password">
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-pill">Masuk Sekarang</button>
    </form>

    <div class="mt-4 p-3 rounded bg-dark border border-secondary border-opacity-25 small text-secondary">
      <div class="fw-semibold text-light mb-1">Akun Demo:</div>
      <div>Admin: <code>admin</code> / <code>admin123</code></div>
      <div>Petugas: <code>petugas</code> / <code>petugas123</code></div>
      <div>Siswa: <code>0081234567</code> / <code>siswa123</code></div>
    </div>

    <div class="text-center mt-3 small">
      <a href="index.php" class="text-secondary text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>