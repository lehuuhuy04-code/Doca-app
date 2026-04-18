<?php
session_start();
require_once 'includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_forgot'])) {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Vui lòng nhập địa chỉ email!";
    } else {
        // Kiểm tra xem email có tồn tại không
        $stmt = $pdo->prepare("SELECT maNguoiDung FROM nguoiDung WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {            
            $otp = sprintf("%06d", mt_rand(100000, 999999));
            
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp'] = $otp;

            header("Location: OTP.php");
            exit();
        } else {

            $error = "Email này chưa được đăng ký trong hệ thống!";
        }
    }
}
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Quên mật khẩu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Noto+Sans:wght@700&family=Poppins:wght@600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="QuenMatKhau.css" />
  </head>
  <body>
    <div class="page-container">
      <!-- Header -->
      <header>
        <div class="header-content">
          <a href="../Home.html">
            <div class="logo-container">
              <!-- Paw Icon for Logo -->
              <img src="assets/icon/Header/Logo.png" alt="" />
              <div class="logo-text">DoCa</div>
            </div>
          </a>
          <button class="close-button" aria-label="Close">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect
                x="0.5"
                y="0.5"
                width="47"
                height="47"
                rx="23.5"
                fill="#F5F7FA"
                stroke="none"
                style="display: none"
              />
              <path
                d="M18 6L6 18M6 6L18 18"
                stroke="#666666"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
        </div>
      </header>

      <!-- Main Content -->
      <main class="main-content">
        <div class="card">
          <!-- Left Side: Image -->
          <div class="card-image-section">
            <img
              src="assets/icon/Header/1.png"
              alt="Woman smiling with corgi"
              class="hero-image"
            />
            <div class="image-gradient-overlay"></div>
            <div class="image-text-content">
              <h2 class="welcome-title">Chào mừng đến DoCa</h2>
              <p class="welcome-subtitle">“Trao yêu thương - Nhận nụ cười”</p>
            </div>
          </div>

          <!-- Right Side: Form -->
          <div class="card-form-section">
  <h1 class="form-title">Quên mật khẩu</h1>
  
  <form class="auth-form" action="QuenMatKhau.php" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
    
    <?php if (!empty($error)): ?>
        <div style="background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <div class="input-wrapper">
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Nhập địa chỉ email đăng ký"
                class="form-input"
                required
            />
        </div>
    </div>
    
    <button type="submit" name="btn_forgot" class="submit-btn">Tiếp tục</button>
    
    <a href="Login.php" class="submit-btn" style="background-color: white; color: #ff9800; border: 1px solid #ff9800; text-decoration: none; display: flex; justify-content: center; align-items: center;">
        Quay lại
    </a>
</form>
</div>
        </div>
      </main>

      <!-- Footer -->
      <footer class="footer">
        <div class="footer-inner">
          <span class="footer-text"
            >© 2024 DoCa Pet Shop. Bảo lưu mọi quyền.</span
          >
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Điều khoản sử dụng</a>
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Chính sách bảo mật</a>
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Trợ giúp</a>
        </div>
      </footer>
    </div>
  </body>
</html>
