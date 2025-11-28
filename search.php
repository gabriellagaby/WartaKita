<?php
session_start();
require_once "koneksi.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Ambil kategori untuk navbar
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pencarian<?= $q ? ' - '.htmlspecialchars($q) : '' ?> | WartaKita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { 
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body { 
      background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    main {
      flex: 1;
      padding: 2rem 0;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%) !important;
      box-shadow: 0 5px 20px rgba(74,111,165,0.2);
      padding: 1rem 0;
    }
    .navbar-brand {
      font-weight: 800;
      font-size: 1.6rem;
      color: #fff !important;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .nav-link {
      color: rgba(255,255,255,0.9) !important;
      font-weight: 500;
      padding: 0.5rem 1rem !important;
      border-radius: 8px;
      transition: all 0.3s;
    }
    .nav-link:hover {
      background: rgba(255,255,255,0.15);
      transform: translateY(-2px);
    }
    .dropdown-menu {
      border: none;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      border-radius: 12px;
    }
    .dropdown-item {
      color: #4A6FA5 !important;
      font-weight: 500;
      transition: all 0.2s;
      border-radius: 8px;
      margin: 3px;
    }
    .dropdown-item:hover {
      background: #e3eafc;
      transform: translateX(5px);
    }
    .btn-outline-light {
      border: 2px solid rgba(255,255,255,0.8);
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-outline-light:hover {
      background: rgba(255,255,255,0.15);
      border-color: #fff;
    }

    /* Search Header */
    .search-header {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      color: white;
      padding: 2.5rem 0;
      margin-bottom: 2rem;
      border-radius: 0 0 20px 20px;
      box-shadow: 0 4px 15px rgba(74,111,165,0.2);
    }
    .search-header h1 {
      font-weight: 800;
      font-size: 2rem;
      margin-bottom: 0.8rem;
    }
    .search-keyword {
      background: rgba(255,255,255,0.2);
      padding: 0.4rem 1rem;
      border-radius: 8px;
      display: inline-block;
      font-weight: 600;
    }

    /* Search Form */
    .search-form-box {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      margin-bottom: 2rem;
    }
    .search-form {
      display: flex;
      gap: 1rem;
    }
    .search-form input {
      flex: 1;
      border: 2px solid #e3eafc;
      border-radius: 10px;
      padding: 0.8rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s;
    }
    .search-form input:focus {
      border-color: #4A6FA5;
      box-shadow: 0 0 0 0.2rem rgba(74,111,165,0.15);
      outline: none;
    }
    .search-form button {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      border: none;
      border-radius: 10px;
      color: white;
      padding: 0.8rem 2rem;
      font-weight: 600;
      transition: all 0.3s;
      white-space: nowrap;
    }
    .search-form button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(74,111,165,0.3);
    }

    /* Result Info */
    .result-info {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .result-info i {
      font-size: 2rem;
      color: #4A6FA5;
    }
    .result-info strong {
      color: #4A6FA5;
      font-weight: 700;
    }

    /* Card Berita */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      overflow: hidden;
      margin-bottom: 1.5rem;
      display: flex;
      flex-direction: column;
    }
    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(74,111,165,0.12);
    }
    .card-img-top {
      width: 100%;
      height: 180px;
      object-fit: cover;
      transition: transform 0.3s;
    }
    .card:hover .card-img-top {
      transform: scale(1.05);
    }
    .card-body {
      padding: 1.2rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    .card-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #4A6FA5;
      margin-bottom: 0.8rem;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .card-title a {
      color: #4A6FA5;
      text-decoration: none;
    }
    .card-title a:hover {
      color: #5B7DB1;
    }
    .card-meta {
      display: flex;
      gap: 1rem;
      margin-bottom: 0.8rem;
      font-size: 0.85rem;
      color: #666;
      flex-wrap: wrap;
    }
    .card-meta span {
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .card-meta i {
      color: #4A6FA5;
    }
    .btn-primary {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      border: none;
      border-radius: 8px;
      font-weight: 600;
      padding: 0.5rem 1rem;
      font-size: 0.85rem;
      transition: all 0.3s;
      align-self: flex-start;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(74,111,165,0.25);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .empty-state i {
      font-size: 4rem;
      color: #4A6FA5;
      margin-bottom: 1rem;
      opacity: 0.7;
    }
    .empty-state h3 {
      color: #4A6FA5;
      font-weight: 700;
      margin-bottom: 0.8rem;
    }
    .empty-state p {
      color: #666;
      margin-bottom: 1.5rem;
    }

    /* Footer */
    .footer {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      color: rgba(255,255,255,0.95);
      padding: 2.5rem 0 1.5rem;
      margin-top: auto;
      box-shadow: 0 -4px 20px rgba(74,111,165,0.15);
    }
    .footer-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.2rem;
    }
    .footer-brand {
      font-size: 1.5rem;
      font-weight: 800;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .footer-links {
      display: flex;
      gap: 1.5rem;
      font-size: 1.3rem;
    }
    .footer-links a {
      color: rgba(255,255,255,0.8);
      transition: all 0.3s;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255,255,255,0.1);
      border-radius: 8px;
    }
    .footer-links a:hover {
      color: #fff;
      background: rgba(255,255,255,0.2);
      transform: translateY(-3px);
    }
    .footer-copy {
      font-size: 0.9rem;
      opacity: 0.9;
      border-top: 1px solid rgba(255,255,255,0.2);
      padding-top: 1rem;
      width: 100%;
      text-align: center;
    }

    @media (max-width: 768px) {
      .search-form {
        flex-direction: column;
      }
      .search-form button {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-newspaper"></i> WartaKita
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">
            <i class="bi bi-house-door-fill"></i> Beranda
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-tags-fill"></i> Kategori
          </a>
          <ul class="dropdown-menu">
            <?php
            mysqli_data_seek($kategori, 0);
            while($kat = mysqli_fetch_assoc($kategori)) { ?>
              <li>
                <a class="dropdown-item" href="kategori.php?id=<?= $kat['id_kategori'] ?>">
                  <i class="bi bi-chevron-right"></i> <?= htmlspecialchars($kat['nama_kategori']) ?>
                </a>
              </li>
            <?php } ?>
          </ul>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2 ms-lg-3">
        <?php if(isset($_SESSION['id_user'])): ?>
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
          <a class="btn btn-primary" href="login.php">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Search Header -->
<div class="search-header">
  <div class="container">
    <h1>
      <i class="bi bi-search"></i> Hasil Pencarian
    </h1>
    <?php if($q !== ''): ?>
    <p>Kata kunci: <span class="search-keyword">"<?= htmlspecialchars($q) ?>"</span></p>
    <?php endif; ?>
  </div>
</div>

<!-- Main Content -->
<main>
  <div class="container">
    
    <!-- Search Form -->
    <div class="search-form-box">
      <form action="search.php" method="GET" class="search-form">
        <input type="text" 
               name="q" 
               class="form-control" 
               placeholder="Cari artikel berita..." 
               value="<?= htmlspecialchars($q) ?>" 
               required>
        <button type="submit">
          <i class="bi bi-search"></i> Cari
        </button>
      </form>
    </div>

    <?php
    if ($q === '') {
        // Jika tidak ada keyword
        echo '<div class="empty-state">';
        echo '<i class="bi bi-search"></i>';
        echo '<h3>Mulai Pencarian</h3>';
        echo '<p>Masukkan kata kunci untuk mencari artikel berita.</p>';
        echo '<a href="index.php" class="btn btn-primary"><i class="bi bi-house-door"></i> Kembali ke Beranda</a>';
        echo '</div>';
    } else {
        // Lakukan pencarian
        $like = "%{$q}%";
        $stmt = $conn->prepare("SELECT a.id_artikel, a.judul, a.isi, a.gambar, a.tgl_publish, u.nama_user, k.nama_kategori 
                                FROM artikel a 
                                JOIN user u ON a.id_user=u.id_user 
                                JOIN kategori k ON a.id_kategori=k.id_kategori 
                                WHERE a.status='publish' AND (a.judul LIKE ? OR a.isi LIKE ?) 
                                ORDER BY a.tgl_publish DESC");
        
        if ($stmt) {
            $stmt->bind_param("ss", $like, $like);
            $stmt->execute();
            $res = $stmt->get_result();
            
            if ($res->num_rows > 0) {
                // Tampilkan info jumlah hasil
                echo '<div class="result-info">';
                echo '<i class="bi bi-check-circle-fill"></i>';
                echo '<div>';
                echo '<strong>'.$res->num_rows.' artikel</strong> ditemukan untuk kata kunci "<strong>'.htmlspecialchars($q).'</strong>"';
                echo '</div>';
                echo '</div>';
                
                // Tampilkan hasil dalam grid
                echo '<div class="row g-3">';
                while ($r = $res->fetch_assoc()) {
                    echo '<div class="col-md-6 col-lg-4">';
                    echo '<div class="card">';
                    
                    // Gambar
                    if(!empty($r['gambar']) && file_exists("uploads/".$r['gambar'])) {
                        echo '<img src="uploads/'.htmlspecialchars($r['gambar']).'" class="card-img-top" alt="'.htmlspecialchars($r['judul']).'">';
                    } else {
                        echo '<div class="card-img-top" style="background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%); display: flex; align-items: center; justify-content: center;">';
                        echo '<i class="bi bi-image" style="font-size: 2.5rem; color: white; opacity: 0.6;"></i>';
                        echo '</div>';
                    }
                    
                    echo '<div class="card-body">';
                    
                    // Judul
                    echo '<h5 class="card-title">';
                    echo '<a href="detail.php?id='.intval($r['id_artikel']).'">'.htmlspecialchars($r['judul']).'</a>';
                    echo '</h5>';
                    
                    // Meta
                    echo '<div class="card-meta">';
                    echo '<span><i class="bi bi-person-fill"></i> '.htmlspecialchars($r['nama_user']).'</span>';
                    echo '<span><i class="bi bi-folder-fill"></i> '.htmlspecialchars($r['nama_kategori']).'</span>';
                    echo '<span><i class="bi bi-calendar-fill"></i> '.date('d M Y', strtotime($r['tgl_publish'])).'</span>';
                    echo '</div>';
                    
                    // Excerpt
                    echo '<p class="card-text">'.htmlspecialchars(substr($r['isi'] ?? '', 0, 100)).'...</p>';
                    
                    // Button
                    echo '<a href="detail.php?id='.intval($r['id_artikel']).'" class="btn btn-primary">';
                    echo '<i class="bi bi-book-fill"></i> Baca Selengkapnya';
                    echo '</a>';
                    
                    echo '</div>'; // card-body
                    echo '</div>'; // card
                    echo '</div>'; // col
                }
                echo '</div>'; // row
                
            } else {
                // Tidak ada hasil
                echo '<div class="empty-state">';
                echo '<i class="bi bi-inbox"></i>';
                echo '<h3>Artikel Tidak Ditemukan</h3>';
                echo '<p>Tidak ada artikel yang cocok dengan kata kunci "<strong>'.htmlspecialchars($q).'</strong>".</p>';
                echo '<p class="text-muted">Coba gunakan kata kunci lain atau lihat artikel lainnya.</p>';
                echo '<div class="d-flex gap-2 justify-content-center">';
                echo '<a href="search.php" class="btn btn-primary"><i class="bi bi-search"></i> Cari Lagi</a>';
                echo '<a href="index.php" class="btn btn-secondary"><i class="bi bi-house-door"></i> Beranda</a>';
                echo '</div>';
                echo '</div>';
            }
            
            $stmt->close();
        } else {
            echo '<div class="alert alert-danger">Terjadi kesalahan dalam pencarian.</div>';
        }
    }
    
    $conn->close();
    ?>
    
  </div>
</main>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-brand">
        <i class="bi bi-newspaper"></i> WartaKita
      </div>
      <div class="footer-links">
        <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" title="Twitter"><i class="bi bi-twitter-x"></i></a>
        <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
      </div>
      <div class="footer-copy">
        <p class="mb-0">
          <i class="bi bi-c-circle"></i> <?= date('Y') ?> WartaKita. Portal Berita Terpercaya Indonesia. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>