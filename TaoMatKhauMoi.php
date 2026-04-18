<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true || !isset($_SESSION['reset_email'])) {
    header("Location: QuenMatKhau.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } elseif (strlen($new_password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        $stmt = $pdo->prepare("UPDATE nguoiDung SET matKhau = :matKhau WHERE email = :email");
        $updated = $stmt->execute([
            'matKhau' => $hashed_password,
            'email' => $email
        ]);

        if ($updated) {
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_otp']);
            unset($_SESSION['otp_verified']);
            
            $success = "Đổi mật khẩu thành công! Đang chuyển về Đăng nhập...";
            echo "<script>setTimeout(function() { window.location.href = 'Login.php'; }, 2000);</script>";
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại!";
        }
    }
}
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Tạo mật khẩu mới</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Noto+Sans:wght@700&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="TaoMatKhauMoi.css" />
  </head>
  <body>
    <div class="page-container">
      <header>
        <div class="header-content">
          <a href="../index.php">
            <div class="logo-container">
              <img src="assets/icon/Header/Logo.png" alt="" />
              <div class="logo-text">DoCa</div>
            </div>
          </a>
          <button class="close-button" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="0.5" y="0.5" width="47" height="47" rx="23.5" fill="#F5F7FA" stroke="none" style="display: none" />
              <path d="M18 6L6 18M6 6L18 18" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </div>
      </header>
      <main class="main-content">
        <div class="card">
          <h1 class="card-title">Tạo mật khẩu mới</h1>
          <form class="auth-form" action="TaoMatKhauMoi.php" method="POST">
            
            <?php if (!empty($error)): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center; margin-bottom: 16px;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div style="background-color: #dcfce3; color: #16a34a; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center; margin-bottom: 16px;">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
              <label for="new-password" class="form-label">Nhập mật khẩu mới</label>
              <div class="input-wrapper" style="position: relative;">
                <input type="password" id="new-password" name="new_password" placeholder="Nhập mật khẩu" class="form-input" required />
                <div class="input-icon toggle-password" style="cursor: pointer; pointer-events: auto; z-index: 10; position: absolute; right: 16px; top: 50%; transform: translateY(-50%);">
                  <svg viewBox="0 0 24 24" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.375 16.4063C21.2893 16.4551 21.1949 16.4866 21.097 16.4989C20.9992 16.5112 20.8999 16.5041 20.8048 16.4779C20.7097 16.4518 20.6207 16.4072 20.5429 16.3466C20.4651 16.2861 20.3999 16.2108 20.3513 16.125L18.57 13.0125C17.5344 13.7127 16.3921 14.2402 15.1875 14.5744L15.7378 17.8762C15.754 17.9735 15.751 18.0729 15.7288 18.1689C15.7065 18.2649 15.6656 18.3556 15.6083 18.4358C15.551 18.516 15.4785 18.5841 15.3949 18.6363C15.3112 18.6884 15.2182 18.7235 15.1209 18.7397C15.081 18.7462 15.0405 18.7497 15 18.75C14.8226 18.7497 14.651 18.6866 14.5157 18.5717C14.3805 18.4569 14.2903 18.2978 14.2613 18.1228L13.7203 14.8809C12.5796 15.0397 11.4223 15.0397 10.2816 14.8809L9.74062 18.1228C9.71152 18.2982 9.62108 18.4575 9.48543 18.5723C9.34979 18.6872 9.17775 18.7502 9 18.75C8.95854 18.7498 8.91716 18.7464 8.87625 18.7397C8.77903 18.7235 8.68595 18.6884 8.60232 18.6363C8.51869 18.5841 8.44616 18.516 8.38887 18.4358C8.33158 18.3556 8.29066 18.2649 8.26844 18.1689C8.24622 18.0729 8.24314 17.9735 8.25937 17.8762L8.8125 14.5744C7.6084 14.2391 6.46669 13.7107 5.43187 13.0097L3.65625 16.125C3.55679 16.2983 3.39257 16.425 3.1997 16.4772C3.00683 16.5294 2.80111 16.5029 2.62781 16.4034C2.45451 16.304 2.32781 16.1398 2.2756 15.9469C2.22338 15.754 2.24992 15.5483 2.34937 15.375L4.22438 12.0937C3.56578 11.5248 2.96017 10.8972 2.415 10.2187C2.34701 10.1428 2.29521 10.0539 2.26275 9.95727C2.23029 9.86067 2.21785 9.75847 2.2262 9.65691C2.23456 9.55534 2.26352 9.45655 2.31132 9.36655C2.35912 9.27655 2.42477 9.19724 2.50424 9.13346C2.58372 9.06967 2.67536 9.02275 2.77357 8.99556C2.87178 8.96837 2.97451 8.96148 3.07547 8.97531C3.17643 8.98914 3.27352 9.02341 3.3608 9.07601C3.44808 9.12861 3.52373 9.19844 3.58313 9.28125C5.13938 11.2069 7.86187 13.5 12 13.5C16.1381 13.5 18.8606 11.2041 20.4169 9.28125C20.4756 9.19675 20.5511 9.12523 20.6386 9.07115C20.7262 9.01707 20.8239 8.98158 20.9257 8.96689C21.0276 8.9522 21.1314 8.95863 21.2306 8.98577C21.3299 9.01292 21.4225 9.06019 21.5027 9.12466C21.5829 9.18913 21.649 9.26942 21.6968 9.36052C21.7446 9.45162 21.7732 9.55159 21.7808 9.65422C21.7883 9.75684 21.7747 9.85992 21.7407 9.95704C21.7067 10.0542 21.653 10.1432 21.5831 10.2187C21.038 10.8972 20.4323 11.5248 19.7738 12.0937L21.6488 15.375C21.6991 15.4605 21.7319 15.5552 21.7454 15.6535C21.7589 15.7519 21.7527 15.8519 21.7273 15.9478C21.7018 16.0437 21.6575 16.1336 21.5971 16.2123C21.5366 16.291 21.4611 16.3569 21.375 16.4063Z" fill="#E0E0E0" />
                  </svg>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="confirm-password" class="form-label">Xác nhận mật khẩu mới</label>
              <div class="input-wrapper" style="position: relative;">
                <input type="password" id="confirm-password" name="confirm_password" placeholder="Nhập mật khẩu" class="form-input" required />
                <div class="input-icon toggle-password" style="cursor: pointer; pointer-events: auto; z-index: 10; position: absolute; right: 16px; top: 50%; transform: translateY(-50%);">
                  <svg viewBox="0 0 24 24" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.375 16.4063C21.2893 16.4551 21.1949 16.4866 21.097 16.4989C20.9992 16.5112 20.8999 16.5041 20.8048 16.4779C20.7097 16.4518 20.6207 16.4072 20.5429 16.3466C20.4651 16.2861 20.3999 16.2108 20.3513 16.125L18.57 13.0125C17.5344 13.7127 16.3921 14.2402 15.1875 14.5744L15.7378 17.8762C15.754 17.9735 15.751 18.0729 15.7288 18.1689C15.7065 18.2649 15.6656 18.3556 15.6083 18.4358C15.551 18.516 15.4785 18.5841 15.3949 18.6363C15.3112 18.6884 15.2182 18.7235 15.1209 18.7397C15.081 18.7462 15.0405 18.7497 15 18.75C14.8226 18.7497 14.651 18.6866 14.5157 18.5717C14.3805 18.4569 14.2903 18.2978 14.2613 18.1228L13.7203 14.8809C12.5796 15.0397 11.4223 15.0397 10.2816 14.8809L9.74062 18.1228C9.71152 18.2982 9.62108 18.4575 9.48543 18.5723C9.34979 18.6872 9.17775 18.7502 9 18.75C8.95854 18.7498 8.91716 18.7464 8.87625 18.7397C8.77903 18.7235 8.68595 18.6884 8.60232 18.6363C8.51869 18.5841 8.44616 18.516 8.38887 18.4358C8.33158 18.3556 8.29066 18.2649 8.26844 18.1689C8.24622 18.0729 8.24314 17.9735 8.25937 17.8762L8.8125 14.5744C7.6084 14.2391 6.46669 13.7107 5.43187 13.0097L3.65625 16.125C3.55679 16.2983 3.39257 16.425 3.1997 16.4772C3.00683 16.5294 2.80111 16.5029 2.62781 16.4034C2.45451 16.304 2.32781 16.1398 2.2756 15.9469C2.22338 15.754 2.24992 15.5483 2.34937 15.375L4.22438 12.0937C3.56578 11.5248 2.96017 10.8972 2.415 10.2187C2.34701 10.1428 2.29521 10.0539 2.26275 9.95727C2.23029 9.86067 2.21785 9.75847 2.2262 9.65691C2.23456 9.55534 2.26352 9.45655 2.31132 9.36655C2.35912 9.27655 2.42477 9.19724 2.50424 9.13346C2.58372 9.06967 2.67536 9.02275 2.77357 8.99556C2.87178 8.96837 2.97451 8.96148 3.07547 8.97531C3.17643 8.98914 3.27352 9.02341 3.3608 9.07601C3.44808 9.12861 3.52373 9.19844 3.58313 9.28125C5.13938 11.2069 7.86187 13.5 12 13.5C16.1381 13.5 18.8606 11.2041 20.4169 9.28125C20.4756 9.19675 20.5511 9.12523 20.6386 9.07115C20.7262 9.01707 20.8239 8.98158 20.9257 8.96689C21.0276 8.9522 21.1314 8.95863 21.2306 8.98577C21.3299 9.01292 21.4225 9.06019 21.5027 9.12466C21.5829 9.18913 21.649 9.26942 21.6968 9.36052C21.7446 9.45162 21.7732 9.55159 21.7808 9.65422C21.7883 9.75684 21.7747 9.85992 21.7407 9.95704C21.7067 10.0542 21.653 10.1432 21.5831 10.2187C21.038 10.8972 20.4323 11.5248 19.7738 12.0937L21.6488 15.375C21.6991 15.4605 21.7319 15.5552 21.7454 15.6535C21.7589 15.7519 21.7527 15.8519 21.7273 15.9478C21.7018 16.0437 21.6575 16.1336 21.5971 16.2123C21.5366 16.291 21.4611 16.3569 21.375 16.4063Z" fill="#E0E0E0" />
                  </svg>
                </div>
              </div>
            </div>

            <button type="submit" name="btn_update" class="submit-btn">Xác nhận</button>
          </form>
        </div>
      </main>
      <footer class="footer">
        <div class="footer-inner">
          <span class="footer-text">© 2024 DoCa Pet Shop. Bảo lưu mọi quyền.</span>
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Điều khoản sử dụng</a>
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Chính sách bảo mật</a>
          <span class="footer-dot"></span>
          <a href="#" class="footer-link">Trợ giúp</a>
        </div>
      </footer>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const toggleIcons = document.querySelectorAll('.toggle-password');
        
        toggleIcons.forEach(icon => {
          icon.addEventListener('click', function() {
            const input = this.previousElementSibling;
            if (input && input.tagName === 'INPUT') {
              if (input.type === 'password') {
                input.type = 'text';
              } else {
                input.type = 'password';
              }
            }
          });
        });
      });
    </script>
  </body>
</html>