<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama_user'] ?? 'Penulis';

/* -----------------------------
   AMBIL DATA STATISTIK
----------------------------- */
$total_artikel = $conn->query("
    SELECT COUNT(*) AS total 
    FROM artikel 
    WHERE id_user='$id_user'
")->fetch_assoc()['total'];

$publish = $conn->query("
    SELECT COUNT(*) AS total 
    FROM artikel 
    WHERE id_user='$id_user' AND status='publish'
")->fetch_assoc()['total'];

$draft = $conn->query("
    SELECT COUNT(*) AS total 
    FROM artikel 
    WHERE id_user='$id_user' AND status='draft'
")->fetch_assoc()['total'];

/* Kategori Count (Untuk grafik) */
$kategori_count = $conn->query("
    SELECT k.nama_kategori, COUNT(a.id_artikel) AS total 
    FROM kategori k 
    LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.id_user='$id_user'
    GROUP BY k.id_kategori
");

/* Data Kategori untuk Form */
$kategori_list = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

/* -----------------------------
   ARTIKEL TERBARU
----------------------------- */
$artikel_list = $conn->query("
    SELECT a.*, k.nama_kategori 
    FROM artikel a 
    LEFT JOIN kategori k ON a.id_kategori=k.id_kategori 
    WHERE a.id_user=$id_user 
    ORDER BY a.tgl_publish DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penulis - WartaKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding-bottom: 3rem;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            color: #667eea !important;
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand i {
            font-size: 2rem;
        }
        
        .user-info {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .user-info i {
            font-size: 1.3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            text-align: center;
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card h2 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card p {
            color: #6c757d;
            font-weight: 500;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .stat-card.publish h2 {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card.publish::before {
            background: linear-gradient(90deg, #2ecc71, #27ae60);
        }
        
        .stat-card.draft h2 {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card.draft::before {
            background: linear-gradient(90deg, #f39c12, #e67e22);
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.2;
        }
        
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border: none;
            background: white;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            padding: 1.2rem 1.5rem;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.1rem;
        }
        
        .card-header i {
            font-size: 1.3rem;
        }
        
        .btn-create {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            border: none;
            padding: 14px 35px;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(46, 204, 113, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1rem;
        }
        
        .btn-create:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(46, 204, 113, 0.4);
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        .btn-create i {
            font-size: 1.2rem;
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            border: none;
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f1f3f5;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            color: #495057;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1.5rem;
        }
        
        .modal-title {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }
        
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        
        .modal-footer {
            border: none;
            padding: 1.5rem;
            background: #f8f9fa;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #27ae60, #229954);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .section-title {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .welcome-banner {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-text h2 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .welcome-text p {
            color: #718096;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .stat-card h2 {
                font-size: 2rem;
            }
            
            .welcome-banner {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-newspaper"></i>
            <span>WartaKita</span>
        </a>
        <div class="user-info">
            <i class="bi bi-person-circle"></i>
            <span><?= htmlspecialchars($nama_user) ?></span>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- WELCOME BANNER -->
    <div class="welcome-banner">
        <div class="welcome-text">
            <h2>Selamat Datang, <?= htmlspecialchars($nama_user) ?>! 👋</h2>
            <p>Kelola artikel Anda dengan mudah dan efisien</p>
        </div>
        <button class="btn-create" data-bs-toggle="modal" data-bs-target="#modalBuatArtikel">
            <i class="bi bi-plus-circle"></i>
            <span>Buat Artikel Baru</span>
        </button>
    </div>

    <!-- STATISTIK -->
    <h5 class="section-title">
        <i class="bi bi-graph-up"></i>
        Statistik Artikel Terbaik Anda
    </h5>
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-text"></i>
                </div>
                <h2><?= $total_artikel ?></h2>
                <p>Total Artikel</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card publish">
                <div class="stat-icon text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h2><?= $publish ?></h2>
                <p>Dipublikasikan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card draft">
                <div class="stat-icon text-warning">
                    <i class="bi bi-file-earmark"></i>
                </div>
                <h2><?= $draft ?></h2>
                <p>Draft</p>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <h5 class="section-title">
        <i class="bi bi-bar-chart-line"></i>
        Visualisasi Data Terbaik
    </h5>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-pie-chart"></i>
                    <span>Status Artikel</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-bar-chart"></i>
                    <span>Artikel per Kategori</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 300px;">
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ARTIKEL TERBARU -->
    <h5 class="section-title">
        <i class="bi bi-clock-history"></i>
        Artikel Terbaru
    </h5>
    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul"></i>
            <span>5 Artikel Terakhir Anda</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 35%;">Judul</th>
                        <th style="width: 20%;">Kategori</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 10%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($artikel_list->num_rows > 0): ?>
                    <?php $no = 1; while($row = $artikel_list->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($row['nama_kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $row['status'] === 'publish' ? 'success' : 'warning' ?>">
                                    <i class="bi bi-<?= $row['status'] === 'publish' ? 'check-circle' : 'clock' ?>"></i>
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td><?= date("d M Y", strtotime($row['tgl_publish'])) ?></td>
                            <td class="text-center">
                                <a href="edit_artikel.php?id=<?= $row['id_artikel'] ?>" 
                                   class="btn btn-primary btn-action" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #dee2e6;"></i>
                            <p class="mt-3 text-muted">Belum ada artikel. Mulai buat artikel pertama Anda!</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL BUAT ARTIKEL -->
<div class="modal fade" id="modalBuatArtikel" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Buat Artikel Baru</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_buat_artikel.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-pencil"></i> Judul Artikel
                        </label>
                        <input type="text" name="judul" class="form-control" required 
                               placeholder="Masukkan judul artikel yang menarik">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-folder"></i> Kategori
                        </label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($kat = $kategori_list->fetch_assoc()): ?>
                                <option value="<?= $kat['id_kategori'] ?>">
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-file-text"></i> Konten Artikel
                        </label>
                        <textarea name="konten" class="form-control" rows="8" required 
                                  placeholder="Tulis konten artikel Anda di sini..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Gambar Artikel (Opsional)
                        </label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Format: JPG, PNG, maksimal 2MB
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-send"></i> Status Publikasi
                        </label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" 
                                       value="publish" id="statusPublish" checked>
                                <label class="form-check-label" for="statusPublish">
                                    <i class="bi bi-check-circle text-success"></i> Publikasikan Sekarang
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" 
                                       value="draft" id="statusDraft">
                                <label class="form-check-label" for="statusDraft">
                                    <i class="bi bi-file-earmark text-warning"></i> Simpan sebagai Draft
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ------ GRAFIK STATUS (Publish vs Draft) ------
const ctx1 = document.getElementById('statusChart');
new Chart(ctx1, {
    type: 'doughnut',
    data: {
        labels: ['Publish', 'Draft'],
        datasets: [{
            data: [<?= $publish ?>, <?= $draft ?>],
            backgroundColor: [
                'rgba(46, 204, 113, 0.8)',
                'rgba(243, 156, 18, 0.8)'
            ],
            borderColor: [
                'rgba(46, 204, 113, 1)',
                'rgba(243, 156, 18, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        maintainAspectRatio: true,
        responsive: true,
        aspectRatio: 1.5,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: {
                        size: 13,
                        family: 'Poppins'
                    },
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    family: 'Poppins'
                },
                bodyFont: {
                    size: 13,
                    family: 'Poppins'
                },
                cornerRadius: 8
            }
        }
    }
});

// ------ GRAFIK KATEGORI ------
const kategoriLabels = [
    <?php while ($k = $kategori_count->fetch_assoc()) echo "'" . $k['nama_kategori'] . "',"; ?>
];
const kategoriData = [
    <?php $kategori_count->data_seek(0); while ($k = $kategori_count->fetch_assoc()) echo $k['total'] . ","; ?>
];

const ctx2 = document.getElementById('kategoriChart');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: kategoriLabels,
        datasets: [{
            label: 'Jumlah Artikel',
            data: kategoriData,
            backgroundColor: 'rgba(102, 126, 234, 0.8)',
            borderColor: 'rgba(102, 126, 234, 1)',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        maintainAspectRatio: true,
        responsive: true,
        aspectRatio: 1.5,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    family: 'Poppins'
                },
                bodyFont: {
                    size: 13,
                    family: 'Poppins'
                },
                cornerRadius: 8
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    font: {
                        family: 'Poppins',
                        size: 12
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Poppins',
                        size: 12
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

</body>
</html>