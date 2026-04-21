<?php
session_start();
require_once 'includes/db_connect.php';

// 1. CHẶN ĐĂNG NHẬP LẠI (Tối ưu UX)
// Nếu đã có Session (đã đăng nhập), tự động đẩy về trang tương ứng
if (isset($_SESSION['maNguoiDung'])) {
    if (in_array($_SESSION['maVaiTro'], [1, 2, 3, 4])) {
        header("Location: admin2/TongQuanHeThong.php"); // Sửa 'admin2' thành đúng thư mục của em
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Vui lòng nhập đầy đủ Email và Mật khẩu!";
    } else {
        $sql = "SELECT * FROM nguoidung WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            if ($user['trangThaiHoatDong'] == 0) {
                $error = "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin!";
            } else if (password_verify($password, $user['matKhau'])) {
                
                // 2. LƯU SESSION CHUẨN XÁC
                $_SESSION['maNguoiDung'] = $user['maNguoiDung'];
                $_SESSION['hoVaTen']     = $user['hoVaTen'];
                $_SESSION['maVaiTro']    = (int)$user['maVaiTro'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['anhDaiDien']  = !empty($user['anhDaiDien']) ? '../assets/images/users/' . $user['anhDaiDien'] : '../assets/icon/Admin/Aside/Admin.png'; 
                $_SESSION['user_id']     = $user['maNguoiDung']; 
                
                // 3. KIỂM TRA CHUYỂN HƯỚNG THEO NHÓM QUYỀN
                if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
                    header("Location: " . $_GET['redirect']);
                } else {
                    // Nhóm nội bộ (1, 2, 3, 4) -> Vào trang Quản trị
                    if (in_array($_SESSION['maVaiTro'], [1, 2, 3, 4])) {
                        header("Location: admin2/TongQuanHeThong.php"); // Nhớ chỉnh lại tên thư mục chứa file Dashboard
                    } else {
                        // Nhóm 5 (Khách hàng) -> Ra trang chủ mua sắm
                        header("Location: index.php");
                    }
                }
                exit();

            } else {
                $error = "Mật khẩu không chính xác!";
            }
        } else {
            $error = "Tài khoản không tồn tại!";
        }
    }
}
?>


<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="Login.css" />
  </head>
  <body>
    <!-- Header -->
    <header>
      <div class="header-content">
        <a href="index.php">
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
    <main>
      <div class="login-card">
        <!-- Left Side: Image -->
        <div class="card-left">
          <img src="assets/images/Login/bg.png" alt="Woman holding corgi dog" />
          <div class="overlay"></div>
          <div class="text-overlay">
            <h2>Chào mừng đến DoCa</h2>
            <p>“Trao yêu thương - Nhận nụ cười”</p>
          </div>
        </div>

        <div class="card-right">
          <h1 class="form-title">Đăng nhập</h1>

          <form
          action="Login.php"
          method="POST"
          style="
              display: flex;
              flex-direction: column;
              gap: 20px;
              width: 100%;
          "
          >
              <?php if (!empty($error)): ?>
                  <div style="background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center;">
                      <?= $error ?>
                  </div>
              <?php endif; ?>

          <div class="input-group">
              <label>Tài khoản</label>
              <div class="input-wrapper">
              <input type="email" name="email" placeholder="Nhập địa chỉ email" required />
              </div>
          </div>

          <div class="input-group">
              <label>Mật khẩu</label>
              <div class="input-wrapper">
              <input type="password" name="password" placeholder="Nhập mật khẩu" required />
              <div class="input-icon">
                  <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                  >
                  <path
                      d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5C17 19.5 21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z"
                      fill="#E0E0E0"
                  />
                  </svg>
              </div>
              </div>
          </div>

          <div class="form-options">
              <label class="remember-me">
              <input type="checkbox" name="remember" /> Ghi nhớ đăng nhập
              </label>
              <a href="QuenMatKhau.php" class="forgot-password"
              >Quên mật khẩu?</a
              >
          </div>

          <button type="submit" name="btn_login" class="submit-btn">Đăng nhập</button>
          </form>

          <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">HOẶC</span>
            <div class="divider-line"></div>
          </div>

          <div class="social-login">
            <button class="social-btn">
              <!-- Google Icon -->
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                  fill="#4285F4"
                />
                <path
                  d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                  fill="#34A853"
                />
                <path
                  d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                  fill="#FBBC05"
                />
                <path
                  d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                  fill="#EA4335"
                />
              </svg>
              Đăng nhập với Google
            </button>
            <button class="social-btn">
              <!-- Facebook Icon -->
              <svg
                viewBox="0 0 24 24"
                fill="#1877F2"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047v-2.642c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"
                  fill="#1877F2"
                />
                <path
                  d="M16.671 15.563L17.203 12.073h-3.328v-2.25c0-.949.465-1.874 1.956-1.874h1.513V4.996s-1.374-.235-2.686-.235c-2.741 0-4.533 1.662-4.533 4.669v2.642H7.078v3.49h3.047V24c1.026.16 2.083.16 3.11 0v-8.437h3.436z"
                  fill="#FFFFFF"
                />
              </svg>
              Đăng nhập với FaceBook
            </button>
            <button class="social-btn">
              <!-- Apple Icon -->
              <svg
                viewBox="0 0 24 24"
                fill="black"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M17.05 20.28c-.98.95-2.05.88-3.08.47-1.09-.42-2.09-.44-3.12 0-1.03.44-2.1.53-3.11-.45C4.34 16.99 2.5 12.56 4.96 8.5c1.23-2.04 3.09-2.92 4.9-2.88 1.13.01 2.21.6 2.91.59.7-.01 2.06-.68 3.39-.56 1.25.1 2.59.67 3.4 1.75-2.75 1.5-2.3 5.48.55 6.69-.58 1.58-1.39 3.04-2.36 4.19-.6.71-1.23 1.39-1.7 1.79v.21zM12.03 5.31c-.13-2.17 1.61-4.06 3.66-4.31.25 2.37-2.07 4.34-3.66 4.31z"
                  fill="black"
                />
              </svg>
              Đăng nhập với Apple
            </button>
          </div>

          <div class="bottom-link">
            <span>Chưa có tài khoản?</span>
            <a href="DangKy.php">Đăng ký ngay</a>
          </div>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer>
      <div class="footer-content">
        <span class="footer-text"
          >© 2024 DoCa Pet Shop. Bảo lưu mọi quyền.</span
        >
        <div class="footer-dot"></div>
        <span class="footer-text">Điều khoản sử dụng</span>
        <div class="footer-dot"></div>
        <span class="footer-text">Chính sách bảo mật</span>
        <div class="footer-dot"></div>
        <span class="footer-text">Trợ giúp</span>
      </div>
    </footer>
  </body>
</html>
