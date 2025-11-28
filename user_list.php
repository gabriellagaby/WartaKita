<?php
// admin/user_list.php
session_start();
require_once "../koneksi.php";
if (!isset($_SESSION['id_user']) || $_SESSION['role']!=='admin') header("Location: ../login.php");

if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM user WHERE id_user=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: user_list.php");
    exit;
}

$res = $conn->query("SELECT id_user, nama_user, email, role FROM user ORDER BY id_user DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Kelola User</title><link rel="stylesheet" href="../style.css"></head>
<body>
<main class="container">
  <h2>Kelola User</h2>
  <table class="table">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id_user'] ?></td>
        <td><?= htmlspecialchars($r['nama_user']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= htmlspecialchars($r['role']) ?></td>
        <td><a href="?hapus=<?= $r['id_user'] ?>" onclick="return confirm('Hapus user?')">Hapus</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>
