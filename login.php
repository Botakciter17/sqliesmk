<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

// Filter untuk CTF Medium
function filterInput($input) {
    // Blacklist
    $blacklist = array(
        // SQL Comments
        '--',           // SQL comment
        '#',            // SQL comment  
        '/*',           // Block comment start
        
        // SQL Keywords berbahaya
        'union',        // UNION attack
        'select',       // SELECT statement
        'insert',       // INSERT statement
        'delete',       // DELETE statement
        'drop',         // DROP statement
        
        // Karakter yang di-filter
        "'",            // Single quote - harus pakai " untuk bypass
    );
    
    foreach ($blacklist as $blocked) {
        if (strpos(strtolower($input), strtolower($blocked)) !== false) {
            return false;
        }
    }
    
    return $input;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Username di-sanitize dengan benar
    $safe_username = mysqli_real_escape_string($conn, $username);
    
    // Password TIDAK di-sanitize (VULNERABLE!)
    // Developer lupa sanitize password karena fokus ke username
    $vuln_password = $password;
    
    // VULNERABLE QUERY - SQL Injection di PASSWORD field!
    $query = "SELECT * FROM users WHERE username = '$safe_username' AND password = '$vuln_password'";
    
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect ke dashboard
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SMK Tunas Harapan Pati</title>

  <!-- Meta Tags -->
  <meta name="description" content="Login ke Sistem SMK Tunas Harapan Pati">
  <meta name="theme-color" content="#FFA200">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- BoxIcons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <!-- Styles -->
  <link rel="stylesheet" href="css/style.css">
  
  <style>
    /* Login Page Specific Styles */
    .login-page {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    .login-hero {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      padding: 6rem 1rem 2rem;
    }
    
    .login-bg {
      position: absolute;
      inset: 0;
      z-index: -1;
    }
    
    .login-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .login-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.7);
    }
    
    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
    }
    
    .login-card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      overflow: hidden;
    }
    
    .login-header {
      background: var(--sky-100);
      padding: 2rem;
      text-align: center;
    }
    
    .login-header img {
      width: 80px;
      height: 80px;
      margin: 0 auto 1rem;
    }
    
    .login-header h1 {
      font-size: 1.5rem;
      color: var(--smkth-blue-dark);
      margin-bottom: 0.5rem;
    }
    
    .login-header p {
      color: var(--gray-600);
      font-size: 0.875rem;
    }
    
    .login-body {
      padding: 2rem;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--gray-800);
    }
    
    .form-input {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid var(--slate-300);
      border-radius: 0.5rem;
      font-family: var(--font-body);
      font-size: 1rem;
      transition: border-color var(--transition-normal), box-shadow var(--transition-normal);
      box-sizing: border-box;
    }
    
    .form-input:focus {
      outline: none;
      border-color: var(--smkth-blue);
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
    }
    
    .form-input::placeholder {
      color: var(--gray-500);
    }
    
    .input-icon-wrapper {
      position: relative;
    }
    
    .input-icon-wrapper .form-input {
      padding-left: 3rem;
    }
    
    .input-icon-wrapper i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-500);
      font-size: 1.25rem;
    }
    
    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      font-size: 0.875rem;
    }
    
    .remember-me {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
    }
    
    .remember-me input {
      width: 1rem;
      height: 1rem;
      accent-color: var(--smkth-yellow);
    }
    
    .forgot-password {
      color: var(--smkth-blue);
      font-weight: 500;
    }
    
    .forgot-password:hover {
      text-decoration: underline;
    }
    
    .btn-login {
      width: 100%;
      padding: 1rem;
      font-size: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .btn-login i {
      font-size: 1.25rem;
    }
    
    .login-footer {
      text-align: center;
      padding: 1.5rem 2rem;
      background: var(--sky-100);
      border-top: 1px solid var(--slate-200);
    }
    
    .login-footer p {
      color: var(--gray-600);
      font-size: 0.875rem;
    }
    
    .login-footer a {
      color: var(--smkth-blue);
      font-weight: 600;
    }
    
    .login-footer a:hover {
      text-decoration: underline;
    }
    
    .back-home {
      position: absolute;
      top: 1.5rem;
      left: 50%;
      transform: translateX(-50%);
      color: white;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 500;
      z-index: 10;
      transition: opacity var(--transition-normal);
    }
    
    .back-home:hover {
      opacity: 0.8;
    }
    
    .back-home i {
      font-size: 1.25rem;
    }
    
    /* Alert Messages */
    .alert {
      padding: 1rem;
      border-radius: 0.5rem;
      margin-bottom: 1.5rem;
      font-size: 0.875rem;
    }
    
    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
    }
    
    .alert-success {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #16a34a;
    }
    
    /* Animation */
    .login-card {
      animation: slideUp 0.5s ease forwards;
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
  </style>
</head>

<body class="login-page">
  <!-- Back to Home Link -->
  <a href="index.html" class="back-home">
    <i class="bx bx-arrow-back"></i>
    Kembali ke Beranda
  </a>

  <!-- Login Section -->
  <section class="login-hero">
    <div class="login-bg">
      <img src="https://cms.smkthpati.sch.id/uploads/AWR_00403_4c5f29ab44_9f55a23680_690888579e.webp" alt="Background">
    </div>
    <div class="login-overlay"></div>
    
    <div class="login-container">
      <div class="login-card">
        <div class="login-header">
          <img src="https://cms.smkthpati.sch.id/uploads/Logo_SMK_Tunas_Harapan_Pati_7_Copy_98b66f7140.png" alt="Logo SMK TH Pati">
          <h1>SMK Tunas Harapan Pati</h1>
          <p>Masuk ke akun Anda</p>
        </div>
        
        <form class="login-body" method="POST" action="">
          <?php if ($error): ?>
            <div class="alert alert-error">
              <i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>
          
          <?php if ($success): ?>
            <div class="alert alert-success">
              <i class="bx bx-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
          <?php endif; ?>
          
          <div class="form-group">
            <label class="form-label" for="username">Username / NIS</label>
            <div class="input-icon-wrapper">
              <i class="bx bx-user"></i>
              <input type="text" id="username" name="username" class="form-input" placeholder="Masukkan username atau NIS" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-icon-wrapper">
              <i class="bx bx-lock-alt"></i>
              <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password" required>
            </div>
          </div>
          
          <div class="form-options">
            <label class="remember-me">
              <input type="checkbox" name="remember">
              <span>Ingat saya</span>
            </label>
            <a href="#" class="forgot-password">Lupa password?</a>
          </div>
          
          <button type="submit" class="btn btn-yellow btn-login">
            <i class="bx bx-log-in"></i>
            Masuk
          </button>
        </form>
        
        <div class="login-footer">
          <p>Belum punya akun? <a href="#">Hubungi Admin</a></p>
        </div>
      </div>
    </div>
  </section>
</body>

</html>
