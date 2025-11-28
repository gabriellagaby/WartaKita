<?php
session_start();
require_once "koneksi.php";

// Redirect jika sudah login
if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($email=='' || $pass=='') {
        $err = "Lengkapi semua field.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM user WHERE email=? LIMIT 1");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows == 0) {
            $err = "Email tidak ditemukan.";
        } else {
            $user = $res->fetch_assoc();
            if (password_verify($pass, $user['password'])) {
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama_user'] = $user['nama_user'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit;
            } else {
                $err = "Password salah.";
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
  <title>Login - WartaKita</title>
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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
      width: 400px;
      height: 400px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      top: -100px;
      left: -100px;
      animation: float 8s ease-in-out infinite;
    }
    
    body::after {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      bottom: -80px;
      right: -80px;
      animation: float 10s ease-in-out infinite reverse;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-30px) rotate(10deg); }
    }
    
    .login-container {
      max-width: 900px;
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
    }
    
    .row {
      margin: 0;
    }
    
    /* Left Side - Branding */
    .login-left {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      color: white;
      padding: 3rem 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    
    .login-left::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      top: -50px;
      right: -50px;
    }
    
    .login-left::after {
      content: '';
      position: absolute;
      width: 150px;
      height: 150px;
      background: rgba(255,255,255,0.08);
      border-radius: 50%;
      bottom: -30px;
      left: -30px;
    }
    
    .brand-logo {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 15px;
      position: relative;
      z-index: 1;
    }
    
    .brand-logo i {
      animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
    
    .brand-title {
      font-size: 2.5rem;
      font-weight: 800;
      margin-bottom: 1rem;
      position: relative;
      z-index: 1;
    }
    
    .brand-subtitle {
      font-size: 1.1rem;
      opacity: 0.95;
      line-height: 1.6;
      position: relative;
      z-index: 1;
    }
    
    .features {
      margin-top: 2rem;
      position: relative;
      z-index: 1;
    }
    
    .feature-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }
    
    .feature-item i {
      font-size: 1.3rem;
      background: rgba(255,255,255,0.2);
      padding: 8px;
      border-radius: 8px;
    }
    
    /* Right Side - Form */
    .login-right {
      padding: 3rem 2.5rem;
    }
    
    .form-header {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .form-header h2 {
      font-weight: 800;
      color: #4A6FA5;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }
    
    .form-header p {
      color: #666;
      font-size: 0.95rem;
    }
    
    .form-label {
      font-weight: 600;
      color: #4A6FA5;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }
    
    .form-control {
      border: 2px solid #e8f0f9;
      border-radius: 12px;
      padding: 0.75rem 1rem;
      transition: all 0.3s;
      font-size: 0.95rem;
    }
    
    .form-control:focus {
      border-color: #4A6FA5;
      box-shadow: 0 0 0 0.2rem rgba(74,111,165,0.15);
    }
    
    .input-group {
      position: relative;
    }
    
    .input-group i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #4A6FA5;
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
      color: #4A6FA5;
    }
    
    .input-group .form-control {
      position: relative;
      z-index: 1;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #4A6FA5 0%, #5B7DB1 100%);
      border: none;
      border-radius: 12px;
      padding: 0.85rem 2rem;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.3s;
      width: 100%;
      margin-top: 1rem;
      box-shadow: 0 4px 12px rgba(74,111,165,0.25);
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(74,111,165,0.35);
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
    
    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      color: #999;
      margin: 1.5rem 0;
      font-size: 0.85rem;
    }
    
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #e8f0f9;
    }
    
    .divider span {
      padding: 0 1rem;
    }
    
    .register-link {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.95rem;
      color: #666;
    }
    
    .register-link a {
      color: #4A6FA5;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s;
    }
    
    .register-link a:hover {
      color: #2d5580;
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
      background: rgba(255,255,255,0.2);
      padding: 0.7rem 1.5rem;
      border-radius: 12px;
      transition: all 0.3s;
      backdrop-filter: blur(10px);
    }
    
    .back-home a:hover {
      background: rgba(255,255,255,0.3);
      transform: translateY(-2px);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .login-left {
        display: none;
      }
      
      .login-right {
        padding: 2rem 1.5rem;
      }
      
      .form-header h2 {
        font-size: 1.75rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="card">
      <div class="row g-0">
        <!-- Left Side - Branding -->
        <div class="col-lg-5 login-left">
          <div class="brand-logo">
            <i class="bi bi-newspaper"></i>
          </div>
          <h1 class="brand-title">WartaKita</h1>
          <p class="brand-subtitle">
            Portal berita terpercaya dengan informasi terkini dan terlengkap untuk Anda
          </p>
          
          <div class="features">
            <div class="feature-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Berita terkini dan terpercaya</span>
            </div>
            <div class="feature-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Berbagai kategori lengkap</span>
            </div>
            <div class="feature-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Akses mudah dan cepat</span>
            </div>
          </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="col-lg-7 login-right">
          <div class="form-header">
            <h2><i class="bi bi-door-open-fill"></i> Selamat Datang</h2>
            <p>Masuk untuk melanjutkan ke WartaKita</p>
          </div>
          
          <?php if($err): ?>
            <div class="alert alert-danger">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <span><?= htmlspecialchars($err) ?></span>
            </div>
          <?php endif; ?>
          
          <form method="POST" action="">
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
                       placeholder="Masukkan password"
                       style="padding-right: 2.8rem;"
                       required>
                <i class="bi bi-eye password-toggle" id="togglePassword" style="pointer-events: auto;"></i>
              </div>
            </div>
            
            <button type="submit" name="login" class="btn btn-primary">
              <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
            </button>
          </form>
          
          <div class="divider">
            <span>atau</span>
          </div>
          
          <div class="register-link">
            Belum punya akun? 
            <a href="register.php">
              <i class="bi bi-person-plus"></i> Daftar Sekarang
            </a>
          </div>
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
      
      // Toggle icon
      this.classList.toggle('bi-eye');
      this.classList.toggle('bi-eye-slash');
    });
  </script>
</body>
</html>