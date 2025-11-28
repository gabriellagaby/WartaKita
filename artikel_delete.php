<?php
// admin/artikel_delete.php
session_start();
require_once "../koneksi.php";
if (!isset($_SESSION['id_user'])) header("Location: ../login.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) header("Location: dashboard.php");
$id = (int)$_GET['id'];
// hapus gambar jika ada
$stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id_artikel=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($r && !empty($r['gambar']) && file_exists("../upload/".$r['gambar'])) unlink("../upload/".$r['gambar']);

$stmt = $conn->prepare("DELETE FROM artikel WHERE id_artikel=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();
header("Location: dashboard.php");
exit;
