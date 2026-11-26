<?php
require_once __DIR__ . '/config/database.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Opsi reset total jika diakses lewat seed.php?reset=1
    if (isset($_GET['reset']) && $_GET['reset'] === '1') {
        $conn->query("SET FOREIGN_KEY_CHECKS = 0");
        $conn->query("DROP TABLE IF EXISTS pembayaran, siswa, jenis_pembayaran, kelas, tahun_ajaran, users");
        $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    }

    // 1. Buat 6 tabel relasional secara otomatis
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id_user INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            nama_lengkap VARCHAR(100) NOT NULL,
            role ENUM('admin', 'petugas', 'siswa') NOT NULL DEFAULT 'siswa',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        "CREATE TABLE IF NOT EXISTS tahun_ajaran (
            id_tahun INT AUTO_INCREMENT PRIMARY KEY,
            tahun VARCHAR(20) NOT NULL UNIQUE,
            status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif'
        ) ENGINE=InnoDB",

        "CREATE TABLE IF NOT EXISTS kelas (
            id_kelas INT AUTO_INCREMENT PRIMARY KEY,
            nama_kelas VARCHAR(50) NOT NULL,
            tingkat ENUM('X', 'XI', 'XII') NOT NULL,
            kompetensi VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB",

        "CREATE TABLE IF NOT EXISTS siswa (
            id_siswa INT AUTO_INCREMENT PRIMARY KEY,
            id_user INT NULL,
            nisn VARCHAR(20) NOT NULL UNIQUE,
            nama_siswa VARCHAR(100) NOT NULL,
            id_kelas INT NOT NULL,
            nama_ortu VARCHAR(100) NOT NULL,
            no_telp VARCHAR(20) NOT NULL,
            alamat TEXT,
            CONSTRAINT fk_siswa_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL,
            CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE RESTRICT
        ) ENGINE=InnoDB",

        "CREATE TABLE IF NOT EXISTS jenis_pembayaran (
            id_jenis INT AUTO_INCREMENT PRIMARY KEY,
            nama_jenis VARCHAR(100) NOT NULL,
            nominal DECIMAL(12,2) NOT NULL,
            tipe ENUM('bulanan', 'sekali') NOT NULL DEFAULT 'bulanan'
        ) ENGINE=InnoDB",

        "CREATE TABLE IF NOT EXISTS pembayaran (
            id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
            kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
            id_siswa INT NOT NULL,
            id_jenis INT NOT NULL,
            id_tahun INT NOT NULL,
            id_petugas INT NOT NULL,
            bulan_bayar VARCHAR(30) DEFAULT '-',
            tgl_bayar DATE NOT NULL,
            jumlah_bayar DECIMAL(12,2) NOT NULL,
            metode_bayar ENUM('Tunai', 'Transfer Bank', 'QRIS') NOT NULL DEFAULT 'Tunai',
            status ENUM('Lunas', 'Cicilan') NOT NULL DEFAULT 'Lunas',
            keterangan VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_bayar_siswa FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
            CONSTRAINT fk_bayar_jenis FOREIGN KEY (id_jenis) REFERENCES jenis_pembayaran(id_jenis) ON DELETE RESTRICT,
            CONSTRAINT fk_bayar_tahun FOREIGN KEY (id_tahun) REFERENCES tahun_ajaran(id_tahun) ON DELETE RESTRICT,
            CONSTRAINT fk_bayar_petugas FOREIGN KEY (id_petugas) REFERENCES users(id_user) ON DELETE RESTRICT
        ) ENGINE=InnoDB"
    ];

    foreach ($tables as $sql) {
        $conn->query($sql);
    }

    // 2. Isi data awal jika tabel users masih kosong
    $cek = (int)$conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
    if ($cek === 0) {
        // Seed Users
        $users = [
            ['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator Utama', 'admin'],
            ['petugas', password_hash('petugas123', PASSWORD_DEFAULT), 'Budi Santoso (Staff TU)', 'petugas'],
            ['0081234567', password_hash('siswa123', PASSWORD_DEFAULT), 'Ahmad Fauzan', 'siswa'],
            ['0087654321', password_hash('siswa123', PASSWORD_DEFAULT), 'Siti Aisyah', 'siswa'],
        ];
        $stmtUser = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        foreach ($users as $u) {
            $uname = $u[0];
            $upass = $u[1];
            $unama = $u[2];
            $urole = $u[3];
            $stmtUser->bind_param("ssss", $uname, $upass, $unama, $urole);
            $stmtUser->execute();
        }

        $idPetugas    = (int)$conn->query("SELECT id_user FROM users WHERE username='petugas'")->fetch_assoc()['id_user'];
        $idUserSiswa1 = (int)$conn->query("SELECT id_user FROM users WHERE username='0081234567'")->fetch_assoc()['id_user'];
        $idUserSiswa2 = (int)$conn->query("SELECT id_user FROM users WHERE username='0087654321'")->fetch_assoc()['id_user'];

        // Seed Tahun Ajaran
        $conn->query("INSERT INTO tahun_ajaran (tahun, status) VALUES ('2025/2026', 'nonaktif'), ('2026/2027', 'aktif')");
        $idTahunAktif = (int)$conn->query("SELECT id_tahun FROM tahun_ajaran WHERE status='aktif' LIMIT 1")->fetch_assoc()['id_tahun'];

        // Seed Kelas
        $conn->query("INSERT INTO kelas (nama_kelas, tingkat, kompetensi) VALUES
            ('X RPL 1', 'X', 'Rekayasa Perangkat Lunak'),
            ('XI TKJ 1', 'XI', 'Teknik Komputer dan Jaringan'),
            ('XII IPA 1', 'XII', 'Ilmu Pengetahuan Alam')");
        $idKelas1 = (int)$conn->query("SELECT id_kelas FROM kelas ORDER BY id_kelas ASC LIMIT 1")->fetch_assoc()['id_kelas'];
        $idKelas2 = (int)$conn->query("SELECT id_kelas FROM kelas ORDER BY id_kelas ASC LIMIT 1 OFFSET 1")->fetch_assoc()['id_kelas'];

        // Seed Siswa
        $stmtSiswa = $conn->prepare("INSERT INTO siswa (id_user, nisn, nama_siswa, id_kelas, nama_ortu, no_telp, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $nisn1 = '0081234567'; $nama1 = 'Ahmad Fauzan'; $ortu1 = 'Hendra Wijaya'; $telp1 = '081234567890'; $almt1 = 'Jl. Ngagel Rejo No. 12, Surabaya';
        $stmtSiswa->bind_param("ississs", $idUserSiswa1, $nisn1, $nama1, $idKelas1, $ortu1, $telp1, $almt1);
        $stmtSiswa->execute();
        $idSiswa1 = $conn->insert_id;

        $nisn2 = '0087654321'; $nama2 = 'Siti Aisyah'; $ortu2 = 'Ratna Dewi'; $telp2 = '085678901234'; $almt2 = 'Jl. Wonokromo No. 45, Surabaya';
        $stmtSiswa->bind_param("ississs", $idUserSiswa2, $nisn2, $nama2, $idKelas2, $ortu2, $telp2, $almt2);
        $stmtSiswa->execute();
        $idSiswa2 = $conn->insert_id;

        // Seed Jenis Pembayaran
        $conn->query("INSERT INTO jenis_pembayaran (nama_jenis, nominal, tipe) VALUES
            ('SPP Bulanan', 350000, 'bulanan'),
            ('Uang Gedung / DSP', 1500000, 'sekali'),
            ('Ujian Semester', 200000, 'sekali'),
            ('Seragam & Atribut', 450000, 'sekali')");
        $idSpp   = (int)$conn->query("SELECT id_jenis FROM jenis_pembayaran WHERE nama_jenis='SPP Bulanan'")->fetch_assoc()['id_jenis'];
        $idUjian = (int)$conn->query("SELECT id_jenis FROM jenis_pembayaran WHERE nama_jenis='Ujian Semester'")->fetch_assoc()['id_jenis'];

        // Seed Transaksi Contoh
        $stmtTrx = $conn->prepare("INSERT INTO pembayaran (kode_transaksi, id_siswa, id_jenis, id_tahun, id_petugas, bulan_bayar, tgl_bayar, jumlah_bayar, metode_bayar, status, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $trxData = [
            ['TRX-20261101001', $idSiswa1, $idSpp, $idTahunAktif, $idPetugas, 'November 2026', '2026-11-05', 350000, 'QRIS', 'Lunas', 'Pembayaran tepat waktu'],
            ['TRX-20261102002', $idSiswa2, $idSpp, $idTahunAktif, $idPetugas, 'November 2026', '2026-11-10', 350000, 'Transfer Bank', 'Lunas', 'Transfer BCA'],
            ['TRX-20261103003', $idSiswa1, $idUjian, $idTahunAktif, $idPetugas, 'Ganjil 2026', '2026-11-15', 200000, 'Tunai', 'Lunas', 'Lunas di loket TU'],
        ];
        foreach ($trxData as $t) {
            $kode = $t[0]; $sId = $t[1]; $jId = $t[2]; $thId = $t[3]; $pId = $t[4];
            $bln  = $t[5]; $tgl = $t[6]; $jml = (float)$t[7]; $mtd = $t[8]; $sts = $t[9]; $ket = $t[10];
            $stmtTrx->bind_param("siiiissdsss", $kode, $sId, $jId, $thId, $pId, $bln, $tgl, $jml, $mtd, $sts, $ket);
            $stmtTrx->execute();
        }
        $statusMsg = "6 Tabel Database & Data Demo Berhasil Dibuat!";
    } else {
        $statusMsg = "Database & Akun Demo Sudah Terpasang.";
    }
} catch (Throwable $e) {
    die("<div style='font-family:sans-serif;max-width:600px;margin:40px auto;padding:20px;background:#fee2e2;color:#991b1b;border-radius:10px;'>
            <h3 style='margin-top:0'>Gagal Setup Database</h3>
            <p><b>Pesan Error:</b> " . htmlspecialchars($e->getMessage()) . "</p>
            <p>Pastikan Apache & MySQL di XAMPP menyala dan database <code>db_edupay</code> sudah ada di phpMyAdmin.</p>
         </div>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Setup EduPay Berhasil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="card bg-secondary bg-opacity-10 border-secondary p-4 shadow-lg" style="max-width:480px;width:100%;">
    <h4 class="text-success fw-bold mb-2">✓ <?= e($statusMsg) ?></h4>
    <p class="text-secondary small mb-3">Gunakan akun demo berikut untuk login:</p>
    <ul class="list-group list-group-flush mb-4 rounded">
      <li class="list-group-item bg-dark text-light border-secondary"><b>Admin:</b> <code>admin</code> / <code>admin123</code></li>
      <li class="list-group-item bg-dark text-light border-secondary"><b>Petugas TU:</b> <code>petugas</code> / <code>petugas123</code></li>
      <li class="list-group-item bg-dark text-light border-secondary"><b>Siswa/Ortu:</b> <code>0081234567</code> / <code>siswa123</code></li>
    </ul>
    <div class="d-grid gap-2">
      <a href="login.php" class="btn btn-primary fw-semibold">Lanjut ke Halaman Login</a>
      <a href="index.php" class="btn btn-outline-light btn-sm">Buka Landing Page</a>
      <a href="seed.php?reset=1" class="btn btn-outline-warning btn-sm" onclick="return confirm('Reset ulang semua tabel & data ke awal?')">Reset Ulang Database</a>
    </div>
  </div>
</body>
</html>