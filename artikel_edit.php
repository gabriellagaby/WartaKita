<?php
include "koneksi.php";
session_start();

$id = $_GET['id'] ?? '';
$q = mysqli_query($conn, "SELECT * FROM artikel WHERE id_artikel='$id'");
$row = mysqli_fetch_assoc($q);

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Cek data artikel ada
if (!$row) {
    echo "<div class='alert alert-danger mt-5 text-center'>Data artikel tidak ditemukan.</div>";
    exit;
}

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $id_kategori = $_POST['id_kategori'];
    $isi = $_POST['isi'];
    $gambar = $row['gambar'] ?? '';

    // Jika upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $gambar = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $sql = "UPDATE artikel SET judul='$judul', id_kategori='$id_kategori', isi='$isi', gambar='$gambar' WHERE id_artikel='$id'";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Artikel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6fb; }
    .container { max-width: 500px; }
    .card { border-radius: 18px; box-shadow: 0 4px 24px rgba(26,35,126,0.09); padding:2rem 1.5rem;}
    .form-label { font-weight: 600; color: #1a237e; }
    .btn-primary { background: #1a237e; border-color: #1a237e; }
    .btn-primary:hover { background: #3949ab; border-color: #3949ab; }
    .img-thumb { max-width: 120px; max-height: 90px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; border:2px solid #1a237e;}
    h2 { color: #1a237e; font-weight: 800; }
    .form-control, .form-select { border-radius: 10px; }
    .text-muted { font-size: 0.95rem; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card">
    <h2 class="mb-4 text-center">Edit Artikel</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul'] ?? '') ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-select" required>
          <option value="">Pilih Kategori</option>
          <?php
          mysqli_data_seek($kategori, 0);
          while($kat = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $kat['id_kategori'] ?>" <?= (isset($row['id_kategori']) && $kat['id_kategori']==$row['id_kategori']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($kat['nama_kategori']) ?>
            </option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Isi Artikel</label>
        <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($row['isi'] ?? '') ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar Artikel</label><br>
        <?php if(!empty($row['gambar'])): ?>
          <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="img-thumb mb-2" alt="Gambar Artikel"><br>
        <?php endif; ?>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
      </div>
      <button type="submit" name="update" class="btn btn-primary w-100 mb-2">Update Artikel</button>
      <a href="dashboard.php" class="btn btn-secondary w-100">Kembali</a>
    </form>
  </div>
</div>
</body>
</html>