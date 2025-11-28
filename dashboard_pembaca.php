<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama_user'] ?? 'Pembaca';

// Ambil data user
$user_data = $conn->query("SELECT * FROM user WHERE id_user=$id_user")->fetch_assoc();

// Hitung statistik
$total_artikel = $conn->query("SELECT COUNT(*) AS total FROM artikel WHERE status='publish'")->fetch_assoc()['total'];
$total_kategori = $conn->query("SELECT COUNT(*) AS total FROM kategori")->fetch_assoc()['total'];

// Ambil artikel terbaru
$artikel_terbaru = $conn->query("
    SELECT a.*, u.nama_user, k.nama_kategori 
    FROM artikel a
    JOIN user u ON a.id_user=u.id_user
    JOIN kategori k ON a.id_kategori=k.id_kategori
    WHERE a.status='publish'
    ORDER BY a.tgl_publish DESC
    LIMIT 5
");

// Ambil artikel populer (berdasarkan kategori paling banyak)
$artikel_populer = $conn->query("
    SELECT a.*, u.nama_user, k.nama_kategori 
    FROM artikel a
    JOIN user u ON a.id_user=u.id_user
    JOIN kategori k ON a.id_kategori=k.id_kategori
    WHERE a.status='publish'
    ORDER BY a.id_artikel DESC
    LIMIT 4
");

// Ambil semua kategori
$kategori_list = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembaca - WartaKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%); min-height: 100vh; }
        
        .navbar { 
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%) !important; 
            box-shadow: 0 4px 20px rgba(74,111,165,0.2);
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
            transition: all 0.3s;
        }
        .nav-link:hover { 
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
            color: white;
            padding: 2.5rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(74,111,165,0.2);
        }
        .dashboard-header h1 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.8rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s;
            border-left: 5px solid #4A6FA5;
        }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(74,111,165,0.15);
        }
        .stat-icon {
            font-size: 2.2rem;
            color: #4A6FA5;
            margin-bottom: 1rem;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #4A6FA5;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: all 0.3s;
        }
        .card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .card-header {
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 700;
        }
        .card-body {
            padding: 1.8rem;
        }
        
        .artikel-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            border-left: 4px solid #4A6FA5;
            transition: all 0.3s;
        }
        .artikel-card:hover {
            background: #e8eef5;
            transform: translateX(5px);
        }
        .artikel-title {
            font-weight: 700;
            color: #4A6FA5;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        .artikel-title a {
            color: #4A6FA5;
            text-decoration: none;
        }
        .artikel-title a:hover {
            color: #5B7DB1;
        }
        .artikel-meta {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.8rem;
        }
        .artikel-meta span {
            display: inline-block;
            margin-right: 1rem;
        }
        
        .btn-baca {
            display: inline-block;
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-baca:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(74,111,165,0.25);
            color: white;
        }
        
        .kategori-badge {
            display: inline-block;
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
            color: white;
            padding: 0.6rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .kategori-badge:hover {
            opacity: 0.9;
        }
        
        .quick-links {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .quick-link {
            background: white;
            border-radius: 12px;
            padding: 1.2rem;
            text-decoration: none;
            color: #4A6FA5;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex: 1;
            min-width: 200px;
        }
        .quick-link:hover {
            background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(74,111,165,0.25);
        }
        .quick-link i {
            font-size: 1.5rem;
        }
        
        .welcome-box {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 5px solid #4A6FA5;
        }
        .welcome-text {
            color: #4A6FA5;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 1.5rem;
            }
            .quick-link {
                min-width: calc(50% - 0.5rem);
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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house-door-fill"></i> Beranda
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nama_user) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="dashboard_pembaca.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="profil_pembaca.php">
                                <i class="bi bi-person"></i> Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="dashboard-header">
    <div class="container">
        <h1><i class="bi bi-book-fill"></i> Dashboard Pembaca</h1>
        <p>Selamat datang, temukan dan baca artikel menarik setiap hari</p>
    </div>
</div>

<div class="container mb-5">
    
    <!-- Welcome Box -->
    <div class="welcome-box">
        <div class="welcome-text">
            👋 Halo, <?= htmlspecialchars($nama_user) ?>!
        </div>
        <p class="text-muted mb-0">
            Jelajahi berbagai artikel menarik dari berbagai kategori dan perluas wawasan Anda.
        </p>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div class="stat-number"><?= $total_artikel ?></div>
                <div class="stat-label">Total Artikel</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="border-left-color: #2e7d32;">
                <div class="stat-icon" style="color: #2e7d32;"><i class="bi bi-grid-3x3"></i></div>
                <div class="stat-number" style="color: #2e7d32;"><?= $total_kategori ?></div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <a href="index.php" class="quick-link">
            <i class="bi bi-compass"></i> Jelajahi Semua
        </a>
        <a href="#terbaru" class="quick-link">
            <i class="bi bi-fire"></i> Terbaru
        </a>
    </div>

    <!-- Semua Kategori -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-tags"></i> Jelajahi Kategori
            </h5>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <a href="index.php" class="kategori-badge">
                    <i class="bi bi-pin-angle"></i> Semua Artikel
                </a>
                <?php while($kat = $kategori_list->fetch_assoc()): ?>
                <a href="kategori.php?id=<?= $kat['id_kategori'] ?>" class="kategori-badge">
                    <i class="bi bi-tag"></i> <?= htmlspecialchars($kat['nama_kategori']) ?>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- Artikel Terbaru -->
    <div class="card" id="terbaru">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-fire"></i> Artikel Terbaru
            </h5>
        </div>
        <div class="card-body">
            <?php while($row = $artikel_terbaru->fetch_assoc()): ?>
            <div class="artikel-card">
                <div class="artikel-title">
                    <a href="detail.php?id=<?= $row['id_artikel'] ?>">
                        <?= htmlspecialchars($row['judul']) ?>
                    </a>
                </div>
                <div class="artikel-meta">
                    <span><i class="bi bi-person-fill"></i> <?= htmlspecialchars($row['nama_user']) ?></span>
                    <span><i class="bi bi-folder-fill"></i> <?= htmlspecialchars($row['nama_kategori']) ?></span>
                    <span><i class="bi bi-calendar-fill"></i> <?= date('d M Y', strtotime($row['tgl_publish'])) ?></span>
                </div>
                <p style="color: #555; margin: 0.8rem 0; font-size: 0.9rem;">
                    <?= htmlspecialchars(substr($row['isi'] ?? '', 0, 150)) ?>...
                </p>
                <a href="detail.php?id=<?= $row['id_artikel'] ?>" class="btn-baca">
                    <i class="bi bi-book"></i> Baca Selengkapnya
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Rekomendasi Artikel -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-star"></i> Rekomendasi untuk Anda
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <?php while($row = $artikel_populer->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="artikel-card" style="height: 100%; margin-bottom: 0;">
                        <div class="artikel-title">
                            <a href="detail.php?id=<?= $row['id_artikel'] ?>">
                                <?= htmlspecialchars(substr($row['judul'], 0, 40)) ?>
                            </a>
                        </div>
                        <div class="artikel-meta" style="font-size: 0.75rem;">
                            <span style="display: block; margin-bottom: 0.3rem;">
                                <i class="bi bi-person-fill"></i> <?= htmlspecialchars($row['nama_user']) ?>
                            </span>
                            <span style="display: block;">
                                <i class="bi bi-folder-fill"></i> <?= htmlspecialchars($row['nama_kategori']) ?>
                            </span>
                        </div>
                        <p style="color: #555; margin: 0.8rem 0 1rem 0; font-size: 0.85rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= htmlspecialchars(substr($row['isi'] ?? '', 0, 80)) ?>...
                        </p>
                        <a href="detail.php?id=<?= $row['id_artikel'] ?>" class="btn-baca" style="font-size: 0.75rem;">
                            <i class="bi bi-book"></i> Baca
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

</div>

<!-- Footer -->
<footer class="text-center py-4 mt-5" style="background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%); color: white; border-radius: 20px 20px 0 0;">
    <div class="container">
        <p class="mb-0">
            <i class="bi bi-c-circle"></i> <?= date('Y') ?> WartaKita. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>