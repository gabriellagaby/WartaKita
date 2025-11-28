<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$err = '';
$success = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id_artikel = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// DELETE - Hapus Artikel
if (isset($_GET['delete'])) {
    $id_delete = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id_artikel=? AND id_user=?");
    $stmt->bind_param("ii", $id_delete, $id_user);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($result && !empty($result['gambar'])) {
        $gambar_path = "uploads/" . $result['gambar'];
        if (file_exists($gambar_path)) {
            unlink($gambar_path);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM artikel WHERE id_artikel=? AND id_user=?");
    $stmt->bind_param("ii", $id_delete, $id_user);
    if ($stmt->execute()) {
        $success = "Artikel berhasil dihapus!";
    }
    $stmt->close();
    header("Location: crud_artikel.php?action=list&success=" . urlencode($success));
    exit;
}

// CREATE & UPDATE - Simpan Artikel
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $kategori = (int)$_POST['kategori'];
    $isi = trim($_POST['isi']);
    $status = $_POST['status'] === 'publish' ? 'publish' : 'draft';
    
    if (empty($judul)) {
        $err = "Judul tidak boleh kosong!";
    } elseif (empty($isi)) {
        $err = "Isi artikel tidak boleh kosong!";
    } elseif ($kategori <= 0) {
        $err = "Silakan pilih kategori!";
    } else {
        $gambar_name = null;
        
        // Jika CREATE
        if ($action === 'add') {
            if (!empty($_FILES['gambar']['name'])) {
                $f = $_FILES['gambar'];
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','webp','gif'];
                
                if (!in_array($ext, $allowed)) {
                    $err = "Format gambar tidak diperbolehkan!";
                } elseif ($f['size'] > 2*1024*1024) {
                    $err = "Ukuran gambar maksimal 2MB!";
                } else {
                    $upload_dir = "uploads/";
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $gambar_name = uniqid() . '.' . $ext;
                    $target_file = $upload_dir . $gambar_name;
                    if (!move_uploaded_file($f['tmp_name'], $target_file)) {
                        $err = "Gagal upload gambar!";
                    }
                }
            }
            
            if ($err === '') {
                $tgl = date('Y-m-d H:i:s');
                $stmt = $conn->prepare("INSERT INTO artikel (id_user, id_kategori, judul, isi, gambar, tgl_publish, status) VALUES (?,?,?,?,?,?,?)");
                $stmt->bind_param("iisssss", $id_user, $kategori, $judul, $isi, $gambar_name, $tgl, $status);
                if ($stmt->execute()) {
                    $success = "Artikel berhasil ditambahkan!";
                    $action = 'list';
                } else {
                    $err = "Gagal menyimpan artikel!";
                }
                $stmt->close();
            }
        }
        
        // Jika UPDATE
        elseif ($action === 'edit' && $id_artikel > 0) {
            $stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id_artikel=? AND id_user=?");
            $stmt->bind_param("ii", $id_artikel, $id_user);
            $stmt->execute();
            $old_gambar = $stmt->get_result()->fetch_assoc()['gambar'] ?? null;
            $stmt->close();
            
            $gambar_name = $old_gambar;
            
            if (!empty($_FILES['gambar']['name'])) {
                $f = $_FILES['gambar'];
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','webp','gif'];
                
                if (!in_array($ext, $allowed)) {
                    $err = "Format gambar tidak diperbolehkan!";
                } elseif ($f['size'] > 2*1024*1024) {
                    $err = "Ukuran gambar maksimal 2MB!";
                } else {
                    $upload_dir = "uploads/";
                    $gambar_name = uniqid() . '.' . $ext;
                    $target_file = $upload_dir . $gambar_name;
                    if (move_uploaded_file($f['tmp_name'], $target_file)) {
                        if ($old_gambar && file_exists("uploads/" . $old_gambar)) {
                            unlink("uploads/" . $old_gambar);
                        }
                    } else {
                        $err = "Gagal upload gambar!";
                        $gambar_name = $old_gambar;
                    }
                }
            }
            
            if ($err === '') {
                $stmt = $conn->prepare("UPDATE artikel SET judul=?, id_kategori=?, isi=?, gambar=?, status=? WHERE id_artikel=? AND id_user=?");
                $stmt->bind_param("sisisii", $judul, $kategori, $isi, $gambar_name, $status, $id_artikel, $id_user);
                if ($stmt->execute()) {
                    $success = "Artikel berhasil diupdate!";
                    $action = 'list';
                } else {
                    $err = "Gagal update artikel!";
                }
                $stmt->close();
            }
        }
    }
}

// GET DATA UNTUK EDIT
$edit_data = null;
if ($action === 'edit' && $id_artikel > 0) {
    $stmt = $conn->prepare("SELECT * FROM artikel WHERE id_artikel=? AND id_user=?");
    $stmt->bind_param("ii", $id_artikel, $id_user);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$edit_data) {
        $err = "Artikel tidak ditemukan!";
        $action = 'list';
    }
}

// GET DAFTAR ARTIKEL
$stmt = $conn->prepare("SELECT a.*, k.nama_kategori FROM artikel a LEFT JOIN kategori k ON a.id_kategori=k.id_kategori WHERE a.id_user=? ORDER BY a.tgl_publish DESC");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$artikel_list = $stmt->get_result();
$stmt->close();

// GET KATEGORI
$kats = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

// GET SUCCESS MESSAGE
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Artikel - WartaKita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Poppins', sans-serif; }
    body { background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%); min-height: 100vh; }
    
    .navbar { background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%) !important; box-shadow: 0 2px 20px rgba(74,111,165,0.2); }
    .navbar-brand { font-weight: 700; color: #fff !important; }
    .nav-link { color: rgba(255,255,255,0.9) !important; }
    .nav-link:hover { background: rgba(255,255,255,0.15); }
    
    .page-header { background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%); color: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 4px 15px rgba(74,111,165,0.2); }
    .page-header h2 { font-weight: 800; margin-bottom: 1rem; }
    
    .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 2rem; }
    .card-header { background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%); color: white; border: none; }
    
    .form-label { font-weight: 600; color: #4A6FA5; }
    .form-control, .form-select { border-radius: 10px; border: 2px solid #e3eafc; }
    .form-control:focus, .form-select:focus { border-color: #4A6FA5; box-shadow: 0 0 0 0.2rem rgba(74,111,165,0.15); }
    
    .btn-primary { background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%); border: none; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(74,111,165,0.3); }
    
    .table thead th { background: linear-gradient(135deg, #e8f0f9 0%, #f5f7fa 100%); color: #4A6FA5; font-weight: 700; border: none; }
    .table tbody tr { transition: all 0.3s; }
    .table tbody tr:hover { background: #f8f9fa; }
    
    .img-thumb { max-width: 80px; max-height: 60px; object-fit: cover; border-radius: 8px; border: 2px solid #4A6FA5; }
    .badge { padding: 0.5rem 1rem; font-weight: 600; }
    
    .alert { border-radius: 10px; border: none; }
    .tabs-nav { display: flex; gap: 1rem; margin-bottom: 1.5rem; border-bottom: 2px solid #e3eafc; }
    .tabs-nav button { background: none; border: none; padding: 0.8rem 1.5rem; font-weight: 600; color: #666; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s; }
    .tabs-nav button.active { color: #4A6FA5; border-bottom-color: #4A6FA5; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-newspaper"></i> WartaKita</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door-fill"></i> Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_penulis.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
  <div class="page-header">
    <h2><i class="bi bi-file-earmark-text"></i> Kelola Artikel</h2>
    <p class="mb-0">Tambah, edit, lihat, atau hapus artikel Anda</p>
  </div>

  <?php if($success): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <?php if($err): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($err) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- TAB NAVIGATION -->
  <div class="tabs-nav">
    <button class="<?= ($action === 'list') ? 'active' : '' ?>" onclick="window.location.href='crud_artikel.php?action=list'">
      <i class="bi bi-list-ul"></i> Daftar Artikel
    </button>
    <button class="<?= ($action === 'add') ? 'active' : '' ?>" onclick="window.location.href='crud_artikel.php?action=add'">
      <i class="bi bi-plus-circle"></i> Tambah Artikel
    </button>
    <?php if($action === 'edit'): ?>
    <button class="active">
      <i class="bi bi-pencil-square"></i> Edit Artikel
    </button>
    <?php endif; ?>
  </div>

  <!-- FORM ADD/EDIT -->
  <?php if($action === 'add' || $action === 'edit'): ?>
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">
        <i class="bi bi-<?= ($action === 'add') ? 'plus-circle' : 'pencil-square' ?>"></i>
        <?= ($action === 'add') ? 'Tambah Artikel Baru' : 'Edit Artikel' ?>
      </h5>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Judul Artikel</label>
          <input type="text" name="judul" class="form-control" placeholder="Masukkan judul..." 
                 value="<?= $edit_data['judul'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Kategori</label>
          <select name="kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php 
            $kats->data_seek(0);
            while($k = $kats->fetch_assoc()): ?>
            <option value="<?= $k['id_kategori'] ?>" 
                    <?= ($edit_data && $k['id_kategori'] == $edit_data['id_kategori']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($k['nama_kategori']) ?>
            </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Isi Artikel</label>
          <textarea name="isi" class="form-control" rows="8" placeholder="Tulis isi artikel..." required><?= $edit_data['isi'] ?? '' ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Gambar Artikel</label>
          <?php if($action === 'edit' && !empty($edit_data['gambar'])): ?>
          <div class="mb-2">
            <img src="uploads/<?= htmlspecialchars($edit_data['gambar']) ?>" class="img-thumb" alt="Gambar">
            <p class="text-muted small">Gambar saat ini</p>
          </div>
          <?php endif; ?>
          <input type="file" name="gambar" class="form-control" accept="image/*">
          <small class="text-muted">Format: JPG, PNG, WEBP, GIF. Maksimal 2MB.</small>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="draft" <?= (!isset($edit_data['status']) || $edit_data['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
            <option value="publish" <?= (isset($edit_data['status']) && $edit_data['status'] === 'publish') ? 'selected' : '' ?>>Publish</option>
          </select>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> <?= ($action === 'add') ? 'Simpan' : 'Update' ?>
          </button>
          <a href="crud_artikel.php?action=list" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Batal
          </a>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <!-- DAFTAR ARTIKEL -->
  <?php if($action === 'list'): ?>
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Daftar Artikel Anda</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Gambar</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while($row = $artikel_list->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= htmlspecialchars(substr($row['judul'], 0, 40)) ?></strong></td>
            <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
            <td>
              <?php if(!empty($row['gambar'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="img-thumb" alt="Gambar">
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge bg-<?= $row['status'] === 'publish' ? 'success' : 'warning' ?>">
                <?= ucfirst($row['status']) ?>
              </span>
            </td>
            <td><?= date('d M Y', strtotime($row['tgl_publish'])) ?></td>
            <td>
              <a href="crud_artikel.php?action=edit&id=<?= $row['id_artikel'] ?>" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="crud_artikel.php?delete=<?= $row['id_artikel'] ?>" class="btn btn-sm btn-danger" 
                 onclick="return confirm('Hapus artikel ini?')">
                <i class="bi bi-trash"></i> Hapus
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>