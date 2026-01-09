<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// FLAG untuk CTF
$flag = "THPCTF{W44w_JaDiH3keR_Tun45}";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SMK Tunas Harapan Pati</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- BoxIcons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <!-- Styles -->
  <link rel="stylesheet" href="css/style.css">
  
  <style>
    .dashboard {
      min-height: 100vh;
      background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 100%);
      padding: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .dashboard-card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
      max-width: 600px;
      width: 100%;
      overflow: hidden;
      animation: slideUp 0.5s ease forwards;
    }
    
    .dashboard-header {
      background: linear-gradient(135deg, #FFA200 0%, #f59e0b 100%);
      padding: 2rem;
      text-align: center;
      color: white;
    }
    
    .dashboard-header i {
      font-size: 4rem;
      margin-bottom: 1rem;
    }
    
    .dashboard-header h1 {
      font-size: 1.75rem;
      margin-bottom: 0.5rem;
    }
    
    .dashboard-body {
      padding: 2rem;
    }
    
    .welcome-text {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .welcome-text h2 {
      color: #0c4a6e;
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }
    
    .welcome-text p {
      color: #6b7280;
    }
    
    .flag-box {
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
      border: 2px solid #22c55e;
      border-radius: 0.75rem;
      padding: 1.5rem;
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .flag-box h3 {
      color: #16a34a;
      font-size: 1rem;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .flag-box .flag {
      font-family: 'Courier New', monospace;
      font-size: 1.125rem;
      font-weight: 700;
      color: #15803d;
      background: white;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 1px dashed #22c55e;
      word-break: break-all;
    }
    
    .user-info {
      background: #f8fafc;
      border-radius: 0.5rem;
      padding: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .user-info-row {
      display: flex;
      justify-content: space-between;
      padding: 0.5rem 0;
      border-bottom: 1px solid #e2e8f0;
    }
    
    .user-info-row:last-child {
      border-bottom: none;
    }
    
    .user-info-label {
      color: #6b7280;
      font-weight: 500;
    }
    
    .user-info-value {
      color: #1f2937;
      font-weight: 600;
    }
    
    .logout-btn {
      width: 100%;
      padding: 1rem;
      background: #ef4444;
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: background 0.3s ease;
    }
    
    .logout-btn:hover {
      background: #dc2626;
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

<body>
  <div class="dashboard">
    <div class="dashboard-card">
      <div class="dashboard-header">
        <i class="bx bx-check-circle"></i>
        <h1>Login Berhasil!</h1>
        <p>Selamat, kamu berhasil masuk ke sistem</p>
      </div>
      
      <div class="dashboard-body">
        <div class="welcome-text">
          <h2>🎉 Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
          <p>Kamu telah berhasil melewati tantangan keamanan</p>
        </div>
        
        <div class="flag-box">
          <h3><i class="bx bx-flag"></i> FLAG CTF</h3>
          <div class="flag"><?php echo $flag; ?></div>
        </div>
        
        <div class="user-info">
          <div class="user-info-row">
            <span class="user-info-label">Username</span>
            <span class="user-info-value"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
          </div>
          <div class="user-info-row">
            <span class="user-info-label">Role</span>
            <span class="user-info-value"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
          </div>
          <div class="user-info-row">
            <span class="user-info-label">Status</span>
            <span class="user-info-value" style="color: #22c55e;">✓ Authenticated</span>
          </div>
        </div>
        
        <a href="logout.php" class="logout-btn">
          <i class="bx bx-log-out"></i>
          Logout
        </a>
      </div>
    </div>
  </div>
</body>

</html>
