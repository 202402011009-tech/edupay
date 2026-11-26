<?php
require_once 'config/auth.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$st = $conn->prepare("SELECT p.*, s.nama_siswa, s.nisn, k.nama_kelas, j.nama_jenis, t.tahun, u.nama_lengkap AS petugas
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa=s.id_siswa
    JOIN kelas k ON s.id_kelas=k.id_kelas
    JOIN jenis_pembayaran j ON p.id_jenis=j.id_jenis
    JOIN tahun_ajaran t ON p.id_tahun=t.id_tahun
    JOIN users u ON p.id_petugas=u.id_user
    WHERE p.id_pembayaran = ? LIMIT 1");
$st->bind_param("i", $id);
$st->execute();
$d = $st->get_result()->fetch_assoc();

if (!$d) die("Data kuitansi tidak ditemukan.");
// Proteksi IDOR: siswa hanya boleh melihat kuitansi miliknya sendiri
if ($_SESSION['user']['role'] === 'siswa' && (int)$d['id_siswa'] !== (int)($_SESSION['user']['id_siswa'] ?? 0)) {
    die("Akses ditolak.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><title>Kuitansi <?= e($d['kode_transaksi']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-light p-4">
  <div class="container bg-white p-4 border rounded shadow-sm" style="max-width:720px;">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
      <div><h4 class="fw-bold text-primary mb-0">EDUPAY — BUKTI PEMBAYARAN RESMI</h4><small class="text-muted">Tata Usaha Keuangan Sekolah</small></div>
      <div class="text-end"><div class="fw-bold"><?= e($d['kode_transaksi']) ?></div><small class="text-muted">Tanggal: <?= e($d['tgl_bayar']) ?></small></div>
    </div>
    <table class="table table-borderless table-sm mb-3">
      <tr><td width="180">Nama Siswa</td><td>: <b><?= e($d['nama_siswa']) ?></b> (NISN: <?= e($d['nisn']) ?>)</td></tr>
      <tr><td>Kelas / Tahun Ajaran</td><td>: <?= e($d['nama_kelas']) ?> / <?= e($d['tahun']) ?></td></tr>
      <tr><td>Jenis Pembayaran</td><td>: <?= e($d['nama_jenis']) ?> — Periode: <?= e($d['bulan_bayar']) ?></td></tr>
      <tr><td>Metode & Status</td><td>: <?= e($d['metode_bayar']) ?> (<b class="text-success"><?= e($d['status']) ?></b>)</td></tr>
      <tr><td>Keterangan</td><td>: <?= e($d['keterangan'] ?: '-') ?></td></tr>
    </table>
    <div class="p-3 bg-light border rounded d-flex justify-content-between align-items-center mb-4">
      <span class="fw-semibold">TOTAL DIBAYARKAN</span>
      <h4 class="fw-bold text-success mb-0"><?= rupiah($d['jumlah_bayar']) ?></h4>
    </div>
    <div class="row text-center mt-4">
      <div class="col-6"><small class="text-muted">Penyetor / Orang Tua</small><br><br><br>______________________</div>
      <div class="col-6"><small class="text-muted">Petugas Tata Usaha</small><br><br><br><b><?= e($d['petugas']) ?></b></div>
    </div>
    <div class="text-center mt-4 no-print">
      <button onclick="window.print()" class="btn btn-primary px-4">Cetak / Simpan PDF</button>
    </div>
  </div>
</body>
</html>