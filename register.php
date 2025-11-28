<?php
session_start();
include "koneksi.php";

// Redirect jika sudah login
if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama = trim($_POST['nama_user']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; // user atau penulis
    
    // Validasi input
    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Semua field harus diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Cek email sudah ada atau belum
        $stmt = $conn->prepare("SELECT id_user FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $stmt = $conn->prepare("INSERT INTO user (nama_user, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                $success = "Registrasi berhasil! Silakan login.";
                // Auto redirect setelah 2 detik
                header("refresh:2;url=login.php");
            } else {
                $error = "Terjadi kesalahan. Silakan coba lagi.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - WartaKita</title>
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
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }
    
    /* Animated Background */
    body::before {
      content: '';
      position: absolute;
      width: 500px;
      height: 500px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      top: -150px;
      right: -150px;
      animation: float 10s ease-in-out infinite;
    }
    
    body::after {
      content: '';
      position: absolute;
      width: 350px;
      height: 350px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      bottom: -100px;
      left: -100px;
      animation: float 12s ease-in-out infinite reverse;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-40px) rotate(15deg); }
    }
    
    .register-container {
      max-width: 550px;
      width: 100%;
      position: relative;
      z-index: 1;
    }
    
    .card {
      border: none;
      border-radius: 25px;
      box-shadow: 0 30px 80px rgba(0,0,0,0.3);
      overflow: hidden;
      background: white;
      animation: slideUp 0.5s ease-out;
    }
    
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .card-header {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      color: white;
      padding: 2.5rem 2rem;
      text-align: center;
      border: none;
      position: relative;
      overflow: hidden;
    }
    
    .card-header::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      top: -80px;
      right: -80px;
    }
    
    .card-header h2 {
      font-weight: 800;
      margin-bottom: 0.5rem;
      font-size: 2.2rem;
      position: relative;
      z-index: 1;
    }
    
    .card-header p {
      margin: 0;
      opacity: 0.95;
      font-size: 1rem;
      position: relative;
      z-index: 1;
    }
    
    .card-body {
      padding: 2.5rem 2rem;
    }
    
    .form-label {
      font-weight: 600;
      color: #f5576c;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }
    
    .form-control {
      border: 2px solid #ffe8f0;
      border-radius: 12px;
      padding: 0.75rem 1rem;
      transition: all 0.3s;
      font-size: 0.95rem;
    }
    
    .form-control:focus {
      border-color: #f5576c;
      box-shadow: 0 0 0 0.2rem rgba(245,87,108,0.15);
    }
    
    .input-group {
      position: relative;
    }
    
    .input-group i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #f5576c;
      font-size: 1.1rem;
      z-index: 10;
    }
    
    .input-group .form-control {
      padding-left: 2.8rem;
    }
    
    .password-toggle {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #999;
      z-index: 10;
      transition: all 0.3s;
      pointer-events: auto;
    }
    
    .password-toggle:hover {
      color: #f5576c;
    }
    
    .input-group .form-control {
      position: relative;
      z-index: 1;
    }
    
    /* Role Selection Cards */
    .role-selection {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .role-card {
      position: relative;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .role-card input[type="radio"] {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
      z-index: 2;
    }
    
    .role-content {
      border: 3px solid #ffe8f0;
      border-radius: 15px;
      padding: 1.5rem 1rem;
      text-align: center;
      background: #fff9fc;
      transition: all 0.3s;
    }
    
    .role-content i {
      font-size: 2.5rem;
      color: #f5576c;
      margin-bottom: 0.8rem;
      display: block;
      transition: all 0.3s;
    }
    
    .role-content h5 {
      font-weight: 700;
      color: #f5576c;
      margin-bottom: 0.3rem;
      font-size: 1.1rem;
    }
    
    .role-content p {
      font-size: 0.85rem;
      color: #666;
      margin: 0;
    }
    
    .role-card input[type="radio"]:checked + .role-content {
      border-color: #f5576c;
      background: linear-gradient(135deg, #ffe8f0 0%, #fff9fc 100%);
      box-shadow: 0 8px 20px rgba(245,87,108,0.2);
      transform: translateY(-5px);
    }
    
    .role-card input[type="radio"]:checked + .role-content i {
      color: #e63c59;
      transform: scale(1.2);
      animation: bounce 0.5s;
    }
    
    @keyframes bounce {
      0%, 100% { transform: scale(1.2) translateY(0); }
      50% { transform: scale(1.2) translateY(-10px); }
    }
    
    .role-card:hover .role-content {
      border-color: #f5576c;
      transform: translateY(-3px);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      border: none;
      border-radius: 12px;
      padding: 0.85rem 2rem;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.3s;
      width: 100%;
      box-shadow: 0 4px 12px rgba(245,87,108,0.3);
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(245,87,108,0.4);
    }
    
    .alert {
      border: none;
      border-radius: 12px;
      padding: 1rem 1.2rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 10px;
      animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .alert-danger {
      background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
      color: white;
    }
    
    .alert-success {
      background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
      color: white;
    }
    
    .login-link {
      text-align: center;
      margin-top: 1.5rem;
      padding-top: 1.5rem;
      border-top: 2px solid #ffe8f0;
      font-size: 0.95rem;
      color: #666;
    }
    
    .login-link a {
      color: #f5576c;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s;
    }
    
    .login-link a:hover {
      color: #e63c59;
    }
    
    .back-home {
      text-align: center;
      margin-top: 1.5rem;
    }
    
    .back-home a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.25);
      padding: 0.7rem 1.5rem;
      border-radius: 12px;
      transition: all 0.3s;
      backdrop-filter: blur(10px);
    }
    
    .back-home a:hover {
      background: rgba(255,255,255,0.35);
      transform: translateY(-2px);
    }
    
    /* Password Strength Indicator */
    .password-strength {
      height: 4px;
      background: #ffe8f0;
      border-radius: 2px;
      margin-top: 0.5rem;
      overflow: hidden;
    }
    
    .password-strength-bar {
      height: 100%;
      width: 0;
      transition: all 0.3s;
      border-radius: 2px;
    }
    
    .strength-weak { width: 33%; background: #ef5350; }
    .strength-medium { width: 66%; background: #ffa726; }
    .strength-strong { width: 100%; background: #66bb6a; }
    
    @media (max-width: 576px) {
      .card-header h2 {
        font-size: 1.8rem;
      }
      
      .role-selection {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="card">
      <div class="card-header">
        <h2><i class="bi bi-person-plus-fill"></i> Daftar Akun</h2>
        <p>Bergabunglah dengan komunitas WartaKita</p>
      </div>
      <div class="card-body">
        <?php if($error): ?>
          <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= htmlspecialchars($error) ?></span>
          </div>
        <?php endif; ?>
        
        <?php if($success): ?>
          <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= htmlspecialchars($success) ?></span>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-person-fill"></i> Nama Lengkap
            </label>
            <div class="input-group">
              <i class="bi bi-person"></i>
              <input type="text" 
                     name="nama_user" 
                     class="form-control" 
                     placeholder="Masukkan nama lengkap" 
                     value="<?= isset($_POST['nama_user']) ? htmlspecialchars($_POST['nama_user']) : '' ?>" 
                     required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-envelope-fill"></i> Email Address
            </label>
            <div class="input-group">
              <i class="bi bi-envelope"></i>
              <input type="email" 
                     name="email" 
                     class="form-control" 
                     placeholder="email@example.com" 
                     value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" 
                     required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-lock-fill"></i> Password
            </label>
            <div class="input-group" style="position: relative;">
              <i class="bi bi-lock" style="pointer-events: none;"></i>
              <input type="password" 
                     name="password" 
                     id="password"
                     class="form-control" 
                     placeholder="Minimal 6 karakter"
                     style="padding-right: 2.8rem;"
                     required>
              <i class="bi bi-eye password-toggle" id="togglePassword" style="pointer-events: auto;"></i>
            </div>
            <div class="password-strength">
              <div class="password-strength-bar" id="strengthBar"></div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">
              <i class="bi bi-shield-check"></i> Konfirmasi Password
            </label>
            <div class="input-group" style="position: relative;">
              <i class="bi bi-shield-lock" style="pointer-events: none;"></i>
              <input type="password" 
                     name="confirm_password" 
                     id="confirm_password"
                     class="form-control" 
                     placeholder="Ulangi password"
                     style="padding-right: 2.8rem;"
                     required>
              <i class="bi bi-eye password-toggle" id="toggleConfirmPassword" style="pointer-events: auto;"></i>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label d-block">
              <i class="bi bi-briefcase-fill"></i> Daftar Sebagai
            </label>
            <div class="role-selection">
              <div class="role-card">
                <input type="radio" name="role" value="user" id="role-user" 
                       <?= (!isset($_POST['role']) || $_POST['role'] === 'user') ? 'checked' : '' ?>>
                <label for="role-user" class="role-content">
                  <i class="bi bi-person-circle"></i>
                  <h5>User</h5>
                  <p>Membaca & menikmati berita</p>
                </label>
              </div>
              
              <div class="role-card">
                <input type="radio" name="role" value="penulis" id="role-penulis"
                       <?= (isset($_POST['role']) && $_POST['role'] === 'penulis') ? 'checked' : '' ?>>
                <label for="role-penulis" class="role-content">
                  <i class="bi bi-pen-fill"></i>
                  <h5>Penulis</h5>
                  <p>Menulis & publikasi artikel</p>
                </label>
              </div>
            </div>
          </div>

          <button type="submit" name="register" class="btn btn-primary">
            <i class="bi bi-rocket-takeoff-fill"></i> Daftar Sekarang
          </button>
        </form>

        <div class="login-link">
          Sudah punya akun? 
          <a href="login.php">
            <i class="bi bi-box-arrow-in-right"></i> Login di sini
          </a>
        </div>
      </div>
    </div>

    <div class="back-home">
      <a href="index.php">
        <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Password Toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('bi-eye');
      this.classList.toggle('bi-eye-slash');
    });
    
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirm_password');
    
    toggleConfirmPassword.addEventListener('click', function() {
      const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
      confirmPassword.setAttribute('type', type);
      this.classList.toggle('bi-eye');
      this.classList.toggle('bi-eye-slash');
    });
    
    // Password Strength Indicator
    const strengthBar = document.getElementById('strengthBar');
    
    password.addEventListener('input', function() {
      const value = this.value;
      const length = value.length;
      
      // Remove all strength classes
      strengthBar.classList.remove('strength-weak', 'strength-medium', 'strength-strong');
      
      if (length === 0) {
        strengthBar.style.width = '0';
      } else if (length < 6) {
        strengthBar.classList.add('strength-weak');
      } else if (length < 10) {
        strengthBar.classList.add('strength-medium');
      } else {
        strengthBar.classList.add('strength-strong');
      }
    });
  </script>
</body>
</html>