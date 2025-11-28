<?php
include "koneksi.php";
session_start();
$id = $_GET['id'] ?? '';
$q = mysqli_query($conn, "SELECT a.*, u.nama_user, k.nama_kategori 
                          FROM artikel a 
                          JOIN user u ON a.id_user=u.id_user 
                          JOIN kategori k ON a.id_kategori=k.id_kategori 
                          WHERE a.id_artikel='$id'");
$artikel = mysqli_fetch_assoc($q);

// Query untuk berita serupa (kategori sama, kecuali artikel saat ini)
if($artikel) {
  $id_kategori = $artikel['id_kategori'];
  $q_serupa = mysqli_query($conn, "SELECT a.*, u.nama_user, k.nama_kategori 
                                   FROM artikel a 
                                   JOIN user u ON a.id_user=u.id_user 
                                   JOIN kategori k ON a.id_kategori=k.id_kategori 
                                   WHERE a.id_kategori='$id_kategori' 
                                   AND a.id_artikel != '$id'
                                   ORDER BY a.tgl_publish DESC 
                                   LIMIT 6");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($artikel['judul'] ?? 'Detail Berita') ?> | WartaKita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f4f6fb; }
    .navbar, .footer { background: #1a237e !important; }
    .navbar-brand, .navbar-nav .nav-link, .dropdown-menu { color: #fff !important; }
    .navbar-brand { font-weight: bold; font-size: 2rem; letter-spacing: 2px; }
    .nav-link.active, .nav-link:hover { color: #90caf9 !important; }
    .btn-primary { background: #1a237e; border-color: #1a237e; color: #fff; }
    .btn-primary:hover { background: #3949ab; border-color: #3949ab; color: #fff; }
    .footer { color: #fff; border-top: 1px solid #3949ab; font-size: 1rem; letter-spacing: 1px; }
    .card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(26,35,126,0.07); }
    
    /* Kategori Badge */
    .badge-kategori {
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .badge-kategori:hover {
      background: #3949ab !important;
      transform: scale(1.05);
    }
    
    /* Card Berita Serupa */
    .card-berita {
      transition: all 0.3s ease;
      height: 100%;
      cursor: pointer;
      border: none;
    }
    .card-berita:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(26,35,126,0.15);
    }
    .card-berita img {
      height: 180px;
      object-fit: cover;
      border-radius: 14px 14px 0 0;
    }
    .card-berita .card-title {
      font-size: 1rem;
      font-weight: 600;
      color: #1a237e;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 2.8rem;
    }
    .card-berita .card-text {
      font-size: 0.85rem;
      color: #666;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 2.4rem;
    }
    
    /* Section Berita Terkait */
    .section-berita-terkait {
      background: linear-gradient(135deg, #f8f9ff 0%, #e3f2fd 100%);
      border-radius: 14px;
      padding: 2rem;
    }
    .section-berita-terkait h4 {
      color: #1a237e;
      font-weight: 700;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-newspaper"></i> WartaKita</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> Home</a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <?php if(
          isset($_SESSION['id_user']) &&
          isset($_SESSION['nama_user']) &&
          isset($_SESSION['role'])
        ): ?>
          <div class="dropdown ms-3">
            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['nama_user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-primary me-2" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
          <a class="btn btn-success" href="register.php"><i class="bi bi-person-plus"></i> Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if($artikel): ?>
  <!-- Artikel Utama -->
  <div class="card p-4 mb-4">
    <h2 class="mb-2"><?= htmlspecialchars($artikel['judul']) ?></h2>
    <div class="mb-3">
      <!-- Badge Kategori yang bisa diklik -->
      <a href="kategori.php?id=<?= $artikel['id_kategori'] ?>" class="badge bg-primary badge-kategori text-decoration-none">
        <i class="bi bi-tag-fill"></i> <?= htmlspecialchars($artikel['nama_kategori']) ?>
      </a>
      <span class="text-muted">
        • <i class="bi bi-person"></i> <?= htmlspecialchars($artikel['nama_user']) ?>
        • <i class="bi bi-calendar"></i> <?= date('d M Y H:i', strtotime($artikel['tgl_publish'])) ?>
      </span>
    </div>
    <?php if(!empty($artikel['gambar'])): ?>
      <img src="uploads/<?= htmlspecialchars($artikel['gambar']) ?>" class="img-fluid mb-3 rounded" alt="Gambar Artikel" style="max-height: 500px; object-fit: cover; width: 100%;">
    <?php endif; ?>
    <div class="mt-3" style="font-size: 1.05rem; line-height: 1.8; text-align: justify;">
      <?= nl2br(htmlspecialchars($artikel['isi'])) ?>
    </div>
  </div>

  <!-- Komentar -->
  <div class="card p-4 mb-4">
    <h5><i class="bi bi-chat-dots"></i> Komentar</h5>
    <hr>
    <form method="post">
      <div class="mb-3">
        <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-send"></i> Kirim Komentar
      </button>
    </form>
  </div>

  <!-- Berita Terkait -->
  <?php if(isset($q_serupa) && mysqli_num_rows($q_serupa) > 0): ?>
  <div class="section-berita-terkait mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">
        <i class="bi bi-collection-fill"></i> Berita Terkait - 
        <span class="text-primary"><?= htmlspecialchars($artikel['nama_kategori']) ?></span>
      </h4>
      <a href="kategori.php?id=<?= $artikel['id_kategori'] ?>" class="btn btn-primary">
        <i class="bi bi-grid-3x3-gap-fill"></i> Lihat Semua
      </a>
    </div>
    <div class="row g-3">
      <?php while($row = mysqli_fetch_assoc($q_serupa)): ?>
      <div class="col-md-4 col-sm-6">
        <div class="card card-berita" onclick="location.href='detail.php?id=<?= $row['id_artikel'] ?>'">
          <?php if(!empty($row['gambar'])): ?>
            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>">
          <?php else: ?>
            <div style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; border-radius: 14px 14px 0 0;">
              <i class="bi bi-image" style="font-size: 3rem; color: white; opacity: 0.7;"></i>
            </div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
            <p class="card-text"><?= htmlspecialchars(substr($row['isi'], 0, 100)) ?>...</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <small class="text-muted">
                <i class="bi bi-person"></i> <?= htmlspecialchars($row['nama_user']) ?>
              </small>
              <small class="text-muted">
                <i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($row['tgl_publish'])) ?>
              </small>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <!-- Jika artikel tidak ditemukan -->
  <div class="alert alert-danger text-center">
    <i class="bi bi-exclamation-triangle"></i> Artikel tidak ditemukan!
    <br>
    <a href="index.php" class="btn btn-primary mt-3">
      <i class="bi bi-house-door"></i> Kembali ke Beranda
    </a>
  </div>
  <?php endif; ?>
</div>

<footer class="footer text-center py-4 mt-5">
  &copy; <?= date('Y') ?> WartaKita. All rights reserved.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>