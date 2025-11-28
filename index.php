<?php
include "koneksi.php";
session_start();

$artikel = mysqli_query($conn, "SELECT a.*, u.nama_user, k.nama_kategori 
                                FROM artikel a 
                                JOIN user u ON a.id_user=u.id_user 
                                JOIN kategori k ON a.id_kategori=k.id_kategori 
                                WHERE a.status='publish'
                                ORDER BY tgl_publish DESC");
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Ambil artikel untuk headline (3 artikel pertama)
$artikel_headline = [];
$artikel_list = [];
mysqli_data_seek($artikel, 0);
$counter = 0;
while($row = mysqli_fetch_assoc($artikel)) {
    if($counter < 3) {
        $artikel_headline[] = $row;
    } else {
        $artikel_list[] = $row;
    }
    $counter++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WartaKita - Portal Berita Terkini</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    * { 
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      background: #f8f9fa;
      color: #1a1a1a;
    }

    /* Navbar Professional */
    .navbar {
      background: #ffffff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.08);
      padding: 0.8rem 0;
      border-bottom: 3px solid #dc2626;
    }
    .navbar-brand {
      font-weight: 900;
      font-size: 1.8rem;
      color: #dc2626 !important;
      letter-spacing: -0.5px;
    }
    .navbar-brand i {
      color: #dc2626;
    }
    .nav-link {
      color: #374151 !important;
      font-weight: 600;
      font-size: 0.95rem;
      padding: 0.5rem 1rem !important;
      transition: all 0.2s;
    }
    .nav-link:hover, .nav-link.active {
      color: #dc2626 !important;
    }
    .dropdown-menu {
      border: 1px solid #e5e7eb;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .dropdown-item {
      color: #374151 !important;
      font-weight: 500;
      padding: 0.6rem 1.2rem;
    }
    .dropdown-item:hover {
      background: #fef2f2;
      color: #dc2626 !important;
    }

    /* Search Form */
    .search-navbar {
      display: flex;
      gap: 0.5rem;
    }
    .search-navbar input {
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      padding: 0.5rem 1rem;
      width: 220px;
      font-size: 0.9rem;
    }
    .search-navbar input:focus {
      border-color: #dc2626;
      outline: none;
      box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
    }
    .search-navbar button {
      background: #dc2626;
      border: none;
      border-radius: 8px;
      color: white;
      padding: 0.5rem 1rem;
      font-weight: 600;
    }
    .search-navbar button:hover {
      background: #b91c1c;
    }
    .btn-outline-light {
      border: 2px solid #e5e7eb;
      color: #374151;
      font-weight: 600;
      border-radius: 8px;
    }
    .btn-outline-light:hover {
      background: #f9fafb;
      border-color: #d1d5db;
      color: #374151;
    }
    .btn-login {
      background: #dc2626;
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.5rem 1.5rem;
      border-radius: 8px;
    }
    .btn-login:hover {
      background: #b91c1c;
    }

    /* Breaking News Ticker */
    .breaking-news {
      background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
      color: white;
      padding: 0.8rem 0;
      overflow: hidden;
      position: relative;
    }
    .breaking-news-container {
      display: flex;
      align-items: center;
    }
    .breaking-label {
      background: #dc2626;
      color: white;
      padding: 0.3rem 1rem;
      font-weight: 800;
      font-size: 0.85rem;
      border-radius: 4px;
      margin-right: 1rem;
      display: inline-block;
      white-space: nowrap;
      z-index: 10;
      position: relative;
    }
    .breaking-text-wrapper {
      flex: 1;
      overflow: hidden;
      position: relative;
    }
    .breaking-text {
      display: inline-block;
      white-space: nowrap;
      font-weight: 500;
      padding-left: 100%;
      animation: scroll-news 30s linear infinite;
    }
    @keyframes scroll-news {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-100%);
      }
    }
    .breaking-text:hover {
      animation-play-state: paused;
    }

    /* Headline Section */
    .headline-section {
      background: white;
      padding: 2rem 0;
    }
    .headline-main {
      position: relative;
      height: 450px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .headline-main img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .headline-main::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 70%;
      background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
      z-index: 1;
    }
    .headline-content {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 2rem;
      z-index: 2;
      color: white;
    }
    .headline-category {
      background: #dc2626;
      display: inline-block;
      padding: 0.4rem 1rem;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 700;
      margin-bottom: 0.8rem;
      text-transform: uppercase;
    }
    .headline-title {
      font-size: 2rem;
      font-weight: 900;
      line-height: 1.3;
      margin-bottom: 0.8rem;
      color: white;
      text-decoration: none;
      display: block;
    }
    .headline-title:hover {
      color: #fca5a5;
    }
    .headline-meta {
      font-size: 0.9rem;
      opacity: 0.9;
    }
    .headline-side {
      height: 450px;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .headline-side-item {
      flex: 1;
      position: relative;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .headline-side-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .headline-side-item::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 100%;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      z-index: 1;
    }
    .headline-side-content {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 1.2rem;
      z-index: 2;
    }
    .headline-side-title {
      font-size: 1rem;
      font-weight: 700;
      color: white;
      line-height: 1.4;
      text-decoration: none;
      display: block;
    }
    .headline-side-title:hover {
      color: #fca5a5;
    }

    /* Section Title */
    .section-title-wrapper {
      margin: 3rem 0 2rem;
      padding-bottom: 1rem;
      border-bottom: 3px solid #e5e7eb;
    }
    .section-title {
      font-size: 1.8rem;
      font-weight: 900;
      color: #1a1a1a;
      margin: 0;
      display: inline-block;
      position: relative;
    }
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -1.1rem;
      left: 0;
      width: 60px;
      height: 3px;
      background: #dc2626;
    }

    /* News Card Professional */
    .news-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 4px rgba(0,0,0,0.06);
      transition: all 0.3s;
      margin-bottom: 2rem;
      border: 1px solid #e5e7eb;
    }
    .news-card:hover {
      box-shadow: 0 8px 16px rgba(0,0,0,0.12);
      transform: translateY(-4px);
    }
    .news-card-img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }
    .news-card-body {
      padding: 1.5rem;
    }
    .news-category {
      color: #dc2626;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 0.5rem;
      display: inline-block;
    }
    .news-card-title {
      font-size: 1.15rem;
      font-weight: 700;
      line-height: 1.5;
      margin-bottom: 0.8rem;
      color: #1a1a1a;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .news-card-title a {
      color: #1a1a1a;
      text-decoration: none;
    }
    .news-card-title a:hover {
      color: #dc2626;
    }
    .news-excerpt {
      color: #6b7280;
      font-size: 0.9rem;
      line-height: 1.6;
      margin-bottom: 1rem;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .news-meta {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding-top: 1rem;
      border-top: 1px solid #e5e7eb;
      font-size: 0.85rem;
      color: #6b7280;
    }
    .news-meta i {
      color: #9ca3af;
    }
    .news-author {
      font-weight: 600;
      color: #374151;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      background: white;
      border-radius: 12px;
    }
    .empty-state i {
      font-size: 4rem;
      color: #d1d5db;
      margin-bottom: 1rem;
    }
    .empty-state h3 {
      font-weight: 700;
      color: #374151;
      margin-bottom: 0.5rem;
    }

    /* Footer */
    .footer {
      background: #1f2937;
      color: #d1d5db;
      padding: 3rem 0 1.5rem;
      margin-top: 4rem;
    }
    .footer-brand {
      font-size: 1.5rem;
      font-weight: 900;
      color: white;
      margin-bottom: 1rem;
    }
    .footer-links a {
      color: #d1d5db;
      text-decoration: none;
      font-size: 1.2rem;
      margin-right: 1rem;
      transition: color 0.2s;
    }
    .footer-links a:hover {
      color: #dc2626;
    }
    .footer-copyright {
      border-top: 1px solid #374151;
      padding-top: 1.5rem;
      margin-top: 2rem;
      text-align: center;
      font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .headline-main, .headline-side {
        height: 350px;
      }
      .headline-title {
        font-size: 1.5rem;
      }
      .search-navbar {
        width: 100%;
        margin-top: 1rem;
      }
      .search-navbar input {
        width: 100%;
      }
    }
    @media (max-width: 768px) {
      .headline-main {
        height: 300px;
        margin-bottom: 1rem;
      }
      .headline-title {
        font-size: 1.3rem;
      }
      .section-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-newspaper"></i> WartaKita
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Beranda</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Kategori
          </a>
          <ul class="dropdown-menu">
            <?php
            mysqli_data_seek($kategori, 0);
            while($kat = mysqli_fetch_assoc($kategori)) { ?>
              <li>
                <a class="dropdown-item" href="kategori.php?id=<?= $kat['id_kategori'] ?>">
                  <?= htmlspecialchars($kat['nama_kategori']) ?>
                </a>
              </li>
            <?php } ?>
          </ul>
        </li>
      </ul>
      
      <form action="search.php" method="GET" class="search-navbar ms-auto">
        <input type="text" name="q" class="form-control" placeholder="Cari berita..." required>
        <button type="submit" class="btn">
          <i class="bi bi-search"></i>
        </button>
      </form>
      
      <div class="d-flex align-items-center gap-2 ms-2">
        <?php if(isset($_SESSION['id_user'])): ?>
          <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['nama_user']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-login" href="login.php">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Breaking News Ticker -->
<div class="breaking-news">
  <div class="container">
    <div class="breaking-news-container">
      <span class="breaking-label"><i class="bi bi-lightning-fill"></i> BREAKING</span>
      <div class="breaking-text-wrapper">
        <span class="breaking-text" id="breakingText">
          <?php 
          if(!empty($artikel_headline)): 
            $breaking_items = [];
            foreach($artikel_headline as $item) {
              $breaking_items[] = htmlspecialchars($item['judul']);
            }
            echo implode(' • ', $breaking_items);
          endif; 
          ?>
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Headline Section -->
<?php if(count($artikel_headline) >= 3): ?>
<section class="headline-section">
  <div class="container">
    <div class="row g-3">
      <div class="col-lg-8">
        <div class="headline-main">
          <?php if(!empty($artikel_headline[0]['gambar']) && file_exists("uploads/".$artikel_headline[0]['gambar'])): ?>
            <img src="uploads/<?= htmlspecialchars($artikel_headline[0]['gambar']) ?>" alt="<?= htmlspecialchars($artikel_headline[0]['judul']) ?>">
          <?php else: ?>
            <img src="https://via.placeholder.com/800x450/4A6FA5/ffffff?text=WartaKita" alt="Placeholder">
          <?php endif; ?>
          <div class="headline-content">
            <span class="headline-category"><?= htmlspecialchars($artikel_headline[0]['nama_kategori']) ?></span>
            <a href="detail.php?id=<?= $artikel_headline[0]['id_artikel'] ?>" class="headline-title">
              <?= htmlspecialchars($artikel_headline[0]['judul']) ?>
            </a>
            <div class="headline-meta">
              <i class="bi bi-person"></i> <?= htmlspecialchars($artikel_headline[0]['nama_user']) ?> • 
              <i class="bi bi-clock"></i> <?= date('d M Y, H:i', strtotime($artikel_headline[0]['tgl_publish'])) ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="headline-side">
          <?php for($i = 1; $i <= 2; $i++): if(isset($artikel_headline[$i])): ?>
          <div class="headline-side-item">
            <?php if(!empty($artikel_headline[$i]['gambar']) && file_exists("uploads/".$artikel_headline[$i]['gambar'])): ?>
              <img src="uploads/<?= htmlspecialchars($artikel_headline[$i]['gambar']) ?>" alt="<?= htmlspecialchars($artikel_headline[$i]['judul']) ?>">
            <?php else: ?>
              <img src="https://via.placeholder.com/400x200/5B7DB1/ffffff?text=WartaKita" alt="Placeholder">
            <?php endif; ?>
            <div class="headline-side-content">
              <a href="detail.php?id=<?= $artikel_headline[$i]['id_artikel'] ?>" class="headline-side-title">
                <?= htmlspecialchars($artikel_headline[$i]['judul']) ?>
              </a>
            </div>
          </div>
          <?php endif; endfor; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Latest News Section -->
<section class="latest-news-section">
  <div class="container">
    <div class="section-title-wrapper">
      <h2 class="section-title">Berita Terbaru</h2>
    </div>
    
    <div class="row g-4">
      <?php foreach($artikel_list as $row): ?>
        <div class="col-md-6 col-lg-4">
          <article class="news-card">
            <?php if(!empty($row['gambar']) && file_exists("uploads/".$row['gambar'])): ?>
              <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="news-card-img" alt="<?= htmlspecialchars($row['judul']) ?>">
            <?php else: ?>
              <img src="https://via.placeholder.com/400x220/4A6FA5/ffffff?text=WartaKita" class="news-card-img" alt="Placeholder">
            <?php endif; ?>
            <div class="news-card-body">
              <span class="news-category"><?= htmlspecialchars($row['nama_kategori']) ?></span>
              <h3 class="news-card-title">
                <a href="detail.php?id=<?= $row['id_artikel'] ?>">
                  <?= htmlspecialchars($row['judul']) ?>
                </a>
              </h3>
              <p class="news-excerpt">
                <?= htmlspecialchars(substr($row['isi'] ?? '', 0, 120)) ?>...
              </p>
              <div class="news-meta">
                <span class="news-author">
                  <i class="bi bi-person"></i> <?= htmlspecialchars($row['nama_user']) ?>
                </span>
                <span>
                  <i class="bi bi-clock"></i> <?= date('d M Y', strtotime($row['tgl_publish'])) ?>
                </span>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
      
      <?php if(empty($artikel_list) && empty($artikel_headline)): ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>Belum Ada Artikel</h3>
            <p>Belum ada artikel yang dipublikasikan. Silakan cek kembali nanti.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="text-center">
      <div class="footer-brand">
        <i class="bi bi-newspaper"></i> WartaKita
      </div>
      <div class="footer-links">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-twitter-x"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-youtube"></i></a>
      </div>
      <div class="footer-copyright">
        <p>&copy; <?= date('Y') ?> WartaKita. Portal Berita Terpercaya Indonesia. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Breaking News Ticker - Restart animation when it reaches the start
  const breakingText = document.getElementById('breakingText');
  
  if(breakingText) {
    // Clone the text for seamless loop
    const textContent = breakingText.textContent;
    breakingText.textContent = textContent + ' • ' + textContent;
    
    // Reset animation when it completes
    breakingText.addEventListener('animationiteration', function() {
      // Animation will automatically restart due to 'infinite'
      // This listener can be used for additional effects if needed
    });
  }
</script>
</body>
</html>