<?php
include "koneksi.php";
if (!isset($_SESSION['id_user']) || $_SESSION['role']!="admin") { 
    header("Location: login.php"); exit; 
}

// Tambah pengguna
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_user'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn, "INSERT INTO pengguna (nama_user,email,password,role) 
                         VALUES ('$nama','$email','$password','$role')");
    header("Location: crud_pengguna.php");
}

// Hapus pengguna
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengguna WHERE id_user=$id");
    header("Location: crud_pengguna.php");
}

// Ambil data pengguna
$pengguna = mysqli_query($conn, "SELECT * FROM pengguna");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Kelola Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Kelola Pengguna</h2>
  <a href="panel.php" class="btn btn-secondary mb-3">⬅ Kembali</a>

  <!-- Form Tambah -->
  <div class="card mb-4">
    <div class="card-header">Tambah Pengguna</div>
    <div class="card-body">
      <form method="POST">
        <div class="row">
          <div class="col-md-3">
            <input type="text" name="nama_user" placeholder="Nama" class="form-control" required>
          </div>
          <div class="col-md-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
          </div>
          <div class="col-md-3">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
          </div>
          <div class="col-md-2">
            <select name="role" class="form-control">
              <option value="penulis">Penulis</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="col-md-1">
            <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Pengguna -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($pengguna)) { ?>
      <tr>
        <td><?= $row['id_user'] ?></td>
        <td><?= $row['nama_user'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['role'] ?></td>
        <td>
          <a href="crud_pengguna.php?hapus=<?= $row['id_user']?>" 
             onclick="return confirm('Yakin hapus?')" 
             class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</body>
</html>
