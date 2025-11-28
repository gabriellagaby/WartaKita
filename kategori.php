<?php
include "koneksi.php";
session_start();
$id_kategori = $_GET['id'] ?? '';

// Query untuk mendapatkan nama kategori
$q_kat = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id_kategori'");
$kategori = mysqli_fetch_assoc($q_kat);

// Query untuk berita dalam kategori ini
$q = mysqli_query($conn, "SELECT a.*, u.nama_user, k.nama_kategori 
                          FROM artikel a 
                          JOIN user u ON a.id_user=u.id_user 
                          JOIN kategori k ON a.id_kategori=k.id_kategori 
                          WHERE a.id_kategori='$id_kategori'
                          ORDER BY a.tgl_publish DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($kategori['nama_kategori'] ?? 'Kategori') ?> | WartaKita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { 
      background: #f4f6fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* Navbar */
    .navbar { 
      background: linear-gradient(135deg, #0673b3ff 0%, #6f99e7ff 100%) !important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand { 
      font-weight: 700; 
      font-size: 1.5rem; 
      letter-spacing: 1px;
      color: #fff !important;
    }
    .navbar-nav .nav-link {
      color: rgba(255,255,255,0.9) !important;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .nav-link:hover { 
      color: #90caf9 !important;
      transform: translateY(-2px);
    }
    .btn-outline-light {
      border-width: 2px;
      font-weight: 500;
    }
    .btn-outline-light:hover {
      background: #fff;
      color: #056b5aff !important;
    }
    
    /* Dropdown Menu */
    .dropdown-menu {
      border: none;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    .dropdown-item {
      color: #333 !important;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }
    .dropdown-item:hover {
      background: #f0f0f0;
      color: #0d7a28ff !important;
      padding-left: 25px;
    }
    
    /* Buttons */
    .btn-primary { 
      background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
      border: none;
      font-weight: 500;
      padding: 10px 24px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    .btn-primary:hover { 
      background: linear-gradient(135deg, #283593 0%, #3949ab 100%);
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(26,35,126,0.3);
    }
    .btn-success {
      background: linear-gradient(135deg, #2e7d32 0%, #388e3c 100%);
      border: none;
      font-weight: 500;
      padding: 10px 24px;
      border-radius: 8px;
    }
    
    /* Footer */
    .footer { 
      background: linear-gradient(135deg, #0673b3ff 0%, #6f99e7ff 100%);
      color: #fff; 
      border-top: 3px solid #3949ab;
      font-size: 0.95rem;
      padding: 2rem 0;
    }
    
    /* Kategori Header */
    .kategori-header {
      background: linear-gradient(135deg, #0f7244ff 0%, #17a060ff 100%);
      color: white;
      padding: 2.5rem 2rem;
      border-radius: 16px;
      margin-bottom: 2.5rem;
      box-shadow: 0 8px 30px rgba(26,35,126,0.25);
      position: relative;
      overflow: hidden;
    }
    .kategori-header::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      border-radius: 50%;
      transform: translate(50%, -50%);
    }
    .kategori-header .btn-light {
      background: rgba(255,255,255,0.2);
      border: 2px solid rgba(255,255,255,0.3);
      color: white;
      font-weight: 600;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }
    .kategori-header .btn-light:hover {
      background: white;
      color: #0f6ec7ff;
      border-color: white;
      transform: translateX(-5px);
    }
    .kategori-header h1 {
      font-weight: 700;
      font-size: 2.2rem;
      margin-bottom: 0.8rem;
      position: relative;
      z-index: 1;
    }
    .kategori-header .subtitle {
      font-size: 1.05rem;
      opacity: 0.95;
      position: relative;
      z-index: 1;
    }
    
    /* Card Container */
    .card { 
      background: #fff; 
      border: none;
      border-radius: 16px; 
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    
    /* Card Berita */
    .card-berita {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      height: 100%;
      cursor: pointer;
      display: flex;
      flex-direction: column;
    }
    .card-berita:hover {
      transform: translateY(-12px);
      box-shadow: 0 16px 40px rgba(26,35,126,0.2);
    }
    .card-berita img {
      height: 240px;
      object-fit: cover;
      transition: all 0.4s ease;
    }
    .card-berita:hover img {
      transform: scale(1.05);
    }
    .card-berita .card-body {
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .card-berita .card-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #1b517eff;
      line-height: 1.5;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 3.6rem;
      margin-bottom: 1rem;
    }
    .card-berita .card-text {
      font-size: 0.95rem;
      color: #555;
      line-height: 1.6;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 4.8rem;
      flex-grow: 1;
    }
    .card-berita .card-footer-custom {
      margin-top: auto;
      padding-top: 1rem;
      border-top: 2px solid #f0f0f0;
    }
    .badge {
      padding: 6px 14px;
      font-weight: 600;
      font-size: 0.8rem;
      border-radius: 20px;
    }
    .bg-primary {
      background: linear-gradient(135deg, #76b909ff 0%, #23c79eff 100%) !important;
    }
    
    /* Image Placeholder */
    .img-placeholder {
      height: 240px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .img-placeholder i {
      font-size: 4rem;
      color: white;
      opacity: 0.8;
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 5rem 2rem;
    }
    .empty-state i {
      font-size: 6rem;
      color: #d0d0d0;
      margin-bottom: 1.5rem;
      opacity: 0.7;
    }
    .empty-state h4 {
      color: #333;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .empty-state p {
      font-size: 1.1rem;
      max-width: 500px;
      margin: 0 auto 1.5rem;
    }
    
    /* Alert */
    .alert-danger {
      border: none;
      border-radius: 12px;
      padding: 2rem;
      background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
      color: white;
      font-size: 1.1rem;
      box-shadow: 0 4px 15px rgba(239,83,80,0.3);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .kategori-header h1 {
        font-size: 1.8rem;
      }
      .kategori-header {
        padding: 2rem 1.5rem;
      }
      .card-berita img,
      .img-placeholder {
        height: 200px;
      }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-newspaper"></i> WartaKita
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">
            <i class="bi bi-house-door-fill"></i> Home
          </a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <?php if(
          isset($_SESSION['id_user']) &&
          isset($_SESSION['nama_user']) &&
          isset($_SESSION['role'])
        ): ?>
          <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['nama_user']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="dashboard.php">
                  <i class="bi bi-speedometer2"></i> Dashboard
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="logout.php">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </a>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-primary me-2" href="login.php">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </a>
          <a class="btn btn-success" href="register.php">
            <i class="bi bi-person-plus-fill"></i> Register
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if($kategori): ?>
  <!-- Header Kategori -->
  <div class="kategori-header">
    <a href="index.php" class="btn btn-light mb-3">
      <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
    <h1>
      <i class="bi bi-grid-3x3-gap-fill"></i> <?= htmlspecialchars($kategori['nama_kategori']) ?>
    </h1>
    <p class="subtitle mb-0">
      <i class="bi bi-file-earmark-text-fill"></i> 
      Menampilkan <?= mysqli_num_rows($q) ?> artikel dalam kategori ini
    </p>
  </div>

  <!-- Daftar Artikel -->
  <?php if(mysqli_num_rows($q) > 0): ?>
    <div class="row g-4">
      <?php while($row = mysqli_fetch_assoc($q)): ?>
      <div class="col-lg-4 col-md-6">
        <div class="card card-berita" onclick="location.href='detail.php?id=<?= $row['id_artikel'] ?>'">
          <?php if(!empty($row['gambar'])): ?>
            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>">
          <?php else: ?>
            <div class="img-placeholder">
              <i class="bi bi-image"></i>
            </div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
            <p class="card-text"><?= htmlspecialchars(substr($row['isi'], 0, 150)) ?>...</p>
            <div class="card-footer-custom">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <small class="text-muted d-block mb-1">
                    <i class="bi bi-person-fill"></i> <?= htmlspecialchars($row['nama_user']) ?>
                  </small>
                  <small class="text-muted">
                    <i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($row['tgl_publish'])) ?>
                  </small>
                </div>
                <span class="badge bg-primary"><?= htmlspecialchars($row['nama_kategori']) ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <!-- Empty State -->
    <div class="card">
      <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h4>Belum Ada Artikel</h4>
        <p class="text-muted">
          Belum ada artikel yang dipublikasikan dalam kategori 
          <strong><?= htmlspecialchars($kategori['nama_kategori']) ?></strong>.
        </p>
        <a href="index.php" class="btn btn-primary mt-2">
          <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
        </a>
      </div>
    </div>
  <?php endif; ?>

  <?php else: ?>
  <!-- Kategori tidak ditemukan -->
  <div class="alert alert-danger text-center">
    <i class="bi bi-exclamation-triangle-fill fs-1 d-block mb-3"></i>
    <h4 class="mb-3">Kategori Tidak Ditemukan</h4>
    <p class="mb-3">Maaf, kategori yang Anda cari tidak tersedia.</p>
    <a href="index.php" class="btn btn-light">
      <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
    </a>
  </div>
  <?php endif; ?>
</div>

<footer class="footer text-center mt-5">
  <div class="container">
    <p class="mb-0">
      <i class="bi bi-c-circle"></i> <?= date('Y') ?> WartaKita. All rights reserved.
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>