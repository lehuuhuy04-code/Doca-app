<?php
session_start();
require_once 'includes/db_connect.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_register'])) {
    $email = trim($_POST['email']);
    $hoVaTen = trim($_POST['fullname']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Kiểm tra không được để trống
    if (empty($email) || empty($hoVaTen) || empty($password) || empty($confirm_password)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } 
    // 2. Kiểm tra mật khẩu xác nhận có khớp không
    elseif ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } 
    // 3. Kiểm tra độ dài mật khẩu (bảo mật cơ bản)
    elseif (strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } 
    else {
        // 4. Kiểm tra xem Email đã tồn tại trong CSDL chưa
        $stmtCheck = $pdo->prepare("SELECT maNguoiDung FROM nguoiDung WHERE email = :email LIMIT 1");
        $stmtCheck->execute(['email' => $email]);
        
        if ($stmtCheck->fetch()) {
            $error = "Email này đã được đăng ký. Vui lòng sử dụng email khác!";
        } else {
            // 5. Nếu mọi thứ hợp lệ -> Mã hóa mật khẩu và Lưu vào CSDL
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $maVaiTro = 5; // Mặc định vai trò 5 là Khách hàng

            $sqlInsert = "INSERT INTO nguoiDung (hoVaTen, email, matKhau, maVaiTro) VALUES (:hoVaTen, :email, :matKhau, :maVaiTro)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $inserted = $stmtInsert->execute([
                'hoVaTen' => $hoVaTen,
                'email' => $email,
                'matKhau' => $hashed_password,
                'maVaiTro' => $maVaiTro
            ]);

            if ($inserted) {
                $success = "Đăng ký thành công! Đang chuyển hướng đến trang Đăng nhập...";
                // Chuyển hướng sau 2 giây
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'Login.php';
                    }, 2000);
                </script>";
            } else {
                $error = "Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau!";
            }
        }
    }
}
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa Register</title>
    <link rel="stylesheet" href="DangKy.css" />
  </head>
  <body>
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
    <main>
      <div class="login-card">
        <!-- Left Side: Image -->
        <div class="card-left">
          <img
            src="assets//icon/Header/1.png"
            alt="Woman holding corgi dog"
          />
          <div class="overlay"></div>
          <div class="text-overlay">
            <h2>Chào mừng đến DoCa</h2>
            <p>“Trao yêu thương - Nhận nụ cười”</p>
          </div>
        </div>

        <!-- Right Side: Form -->
        <div class="card-right">
          <h1 class="form-title">Đăng ký</h1>
          <form action="DangKy.php" method="POST" style="display: flex; flex-direction: column; gap: 20px; width: 100%;">

    <?php if (!empty($error)): ?>
        <div style="background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div style="background-color: #dcfce3; color: #16a34a; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center;">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <div class="input-group">
        <label>Email</label>
        <div class="input-wrapper">
            <input type="email" name="email" placeholder="Nhập Email" required />
        </div>
    </div>

    <div class="input-group">
        <label>Họ và tên</label>
        <div class="input-wrapper">
            <input type="text" name="fullname" placeholder="Nhập họ và tên" required />
        </div>
    </div>

    <div class="input-group">
        <label>Mật khẩu</label>
        <div class="input-wrapper">
            <input type="password" name="password" placeholder="Nhập mật khẩu" required />
            <div class="input-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5C17 19.5 21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#E0E0E0" />
                </svg>
            </div>
        </div>
    </div>

    <div class="input-group">
        <label>Xác nhận mật khẩu</label>
        <div class="input-wrapper">
            <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required />
            <div class="input-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5C17 19.5 21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="#E0E0E0" />
                </svg>
            </div>
        </div>
    </div>

    <button type="submit" name="btn_register" class="submit-btn">Đăng ký</button>
</form>

<div class="bottom-link">
    <span>Bạn đã có tài khoản?</span>
    <a href="Login.php">Đăng nhập</a>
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
