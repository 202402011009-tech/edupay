<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduPay — Sistem Pembayaran Sekolah & SPP Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #0b1120; color: #e2e8f0; font-family: 'Segoe UI', sans-serif; }
    .hero { background: radial-gradient(circle at top right, #1e3a8a 0%, #0b1120 60%); padding: 100px 0 80px; }
    .card-dark { background: #111827; border: 1px solid #1f2937; border-radius: 16px; color: #f8fafc; }
    .badge-glow { background: rgba(59,130,246,.15); color: #60a5fa; border: 1px solid rgba(59,130,246,.35); }
    .price-highlight { border: 2px solid #3b82f6; box-shadow: 0 0 25px rgba(59,130,246,.2); }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3 border-bottom border-secondary border-opacity-25 sticky-top" style="backdrop-filter: blur(10px); background: rgba(11,17,32,.85)!important;">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4 text-white" href="index.php"><i class="bi bi-wallet2 text-primary me-2"></i>EduPay</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-3">
        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
        <li class="nav-item"><a class="nav-link" href="#harga">Paket Harga</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Hubungi Kami</a></li>
        <li class="nav-item"><a class="btn btn-primary px-4 rounded-pill fw-semibold" href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login / Demo</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="badge badge-glow px-3 py-2 rounded-pill mb-3">Solusi Digitalisasi Tata Usaha Sekolah</span>
        <h1 class="display-4 fw-bold text-white lh-sm mb-3">Kelola SPP & Keuangan Sekolah <span class="text-primary">Tanpa Ribet Rekap Manual</span></h1>
        <p class="lead text-secondary mb-4">EduPay membantu bendahara sekolah mencatat pembayaran SPP, mencetak kuitansi otomatis, memantau tunggakan, dan menyediakan portal transparan bagi orang tua siswa secara real-time.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="login.php" class="btn btn-primary btn-lg px-4 rounded-pill fw-semibold">Coba Live Demo</a>
          <a href="#harga" class="btn btn-outline-light btn-lg px-4 rounded-pill">Lihat Paket Harga</a>
        </div>
        <div class="row mt-5 pt-3 border-top border-secondary border-opacity-25 text-center text-lg-start">
          <div class="col-4"><h4 class="fw-bold text-white mb-0">90%</h4><small class="text-secondary">Lebih Cepat Rekap</small></div>
          <div class="col-4"><h4 class="fw-bold text-white mb-0">3 Role</h4><small class="text-secondary">Admin, TU & Ortu</small></div>
          <div class="col-4"><h4 class="fw-bold text-white mb-0">100%</h4><small class="text-secondary">Siap Cetak & CSV</small></div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-dark p-4 shadow-lg">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold text-primary"><i class="bi bi-shield-check me-1"></i> Akses Akun Demo</span>
            <span class="badge bg-success">Online</span>
          </div>
          <p class="small text-secondary">Uji langsung seluruh fitur sistem sesuai peran pengguna:</p>
          <div class="p-3 rounded bg-dark mb-2 small"><b>Admin:</b> <code>admin</code> / <code>admin123</code></div>
          <div class="p-3 rounded bg-dark mb-2 small"><b>Petugas TU:</b> <code>petugas</code> / <code>petugas123</code></div>
          <div class="p-3 rounded bg-dark mb-3 small"><b>Siswa/Ortu:</b> <code>0081234567</code> / <code>siswa123</code></div>
          <a href="login.php" class="btn btn-primary w-100 rounded-pill">Masuk Dashboard Sekarang</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="fitur" class="py-5">
  <div class="container py-4">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-white">Fitur Unggulan EduPay</h2>
      <p class="text-secondary">Dirancang khusus untuk kebutuhan SD, SMP, SMA/SMK, hingga Pondok Pesantren.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4"><div class="card-dark p-4 h-100"><i class="bi bi-people fs-2 text-primary"></i><h5 class="mt-3 fw-bold">Multi-Role Access (RBAC)</h5><p class="text-secondary small mb-0">Pemisahan hak akses aman antara Kepala Sekolah/Admin, Petugas TU, dan Orang Tua Siswa.</p></div></div>
      <div class="col-md-4"><div class="card-dark p-4 h-100"><i class="bi bi-receipt fs-2 text-info"></i><h5 class="mt-3 fw-bold">Kuitansi Digital Otomatis</h5><p class="text-secondary small mb-0">Setiap pembayaran langsung menghasilkan kode transaksi unik dan kuitansi siap cetak/PDF.</p></div></div>
      <div class="col-md-4"><div class="card-dark p-4 h-100"><i class="bi bi-file-earmark-spreadsheet fs-2 text-success"></i><h5 class="mt-3 fw-bold">Laporan & Export CSV</h5><p class="text-secondary small mb-0">Filter pemasukan berdasarkan tanggal, kelas, dan jenis tagihan lalu unduh ke Excel/CSV.</p></div></div>
    </div>
  </div>
</section>

<section id="harga" class="py-5 border-top border-secondary border-opacity-25">
  <div class="container py-4">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-white">Pilihan Paket Berlangganan</h2>
      <p class="text-secondary">Harga transparan dan terjangkau untuk skala lembaga pendidikan.</p>
    </div>
    <div class="row g-4 align-items-stretch">
      <div class="col-md-4">
        <div class="card-dark p-4 h-100 d-flex flex-column">
          <h5 class="fw-bold">Starter</h5>
          <p class="text-secondary small">Cocok untuk TK / SD / Lembaga Kursus (&lt; 250 siswa)</p>
          <h2 class="fw-bold text-white my-3">Rp 149rb<span class="fs-6 text-secondary">/bulan</span></h2>
          <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Maksimal 250 Data Siswa</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Cetak Kuitansi & Laporan CSV</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Subdomain Sekolah Gratis</li>
          </ul>
          <a href="#kontak" class="btn btn-outline-primary rounded-pill">Pilih Starter</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-dark price-highlight p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between"><h5 class="fw-bold text-primary">Pro School</h5><span class="badge bg-primary">Terpopuler</span></div>
          <p class="text-secondary small">Ideal untuk SMP / SMA / SMK (Hingga 1.500 siswa)</p>
          <h2 class="fw-bold text-white my-3">Rp 349rb<span class="fs-6 text-secondary">/bulan</span></h2>
          <ul class="list-unstyled small text-light mb-4 flex-grow-1">
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Hingga 1.500 Data Siswa</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Portal Orang Tua + Multi Petugas</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Custom Domain (.sch.id) & Backup Harian</li>
          </ul>
          <a href="#kontak" class="btn btn-primary rounded-pill fw-semibold">Mulai Paket Pro</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-dark p-4 h-100 d-flex flex-column">
          <h5 class="fw-bold">Enterprise / Yayasan</h5>
          <p class="text-secondary small">Multi-unit sekolah / beli putus lisensi penuh</p>
          <h2 class="fw-bold text-white my-3">Rp 4,5jt<span class="fs-6 text-secondary"> sekali bayar</span></h2>
          <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Unlimited Siswa & Multi-Cabang</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Integrasi Payment Gateway / WA Notif</li>
            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i>Training Staf TU & Support 1 Tahun</li>
          </ul>
          <a href="#kontak" class="btn btn-outline-light rounded-pill">Konsultasi Yayasan</a>
        </div>
      </div>
    </div>
  </div>
</section>

<footer id="kontak" class="py-4 border-top border-secondary border-opacity-25 text-center text-secondary small">
  <div class="container">
    <p class="mb-1 text-white fw-semibold">EduPay — School Payment & SPP Management System</p>
    <p class="mb-0">Hubungi Sales & Demo: <a href="mailto:sales@edupay.id" class="text-primary text-decoration-none">sales@edupay.id</a> | WhatsApp: +62 812-3456-7890 | Surabaya, Indonesia</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>