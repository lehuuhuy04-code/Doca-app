<?php
session_start();

// Kiểm tra xem khách đã nhập email ở bước trước chưa, nếu chưa thì đuổi về lại
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: QuenMatKhau.php");
    exit();
}

$error = '';

if (isset($_GET['action']) && $_GET['action'] == 'resend') {

    $_SESSION['reset_otp'] = sprintf("%06d", mt_rand(100000, 999999));
    

    header("Location: OTP.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_verify'])) {
    
    $entered_otp = implode('', $_POST['otp']);

    
    if ($entered_otp === $_SESSION['reset_otp']) {
        
        $_SESSION['otp_verified'] = true;
        header("Location: TaoMatKhauMoi.php");
        exit();
    } else {
        $error = "Mã OTP không chính xác. Vui lòng thử lại!";
        
    }
}
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa OTP Verification</title>
    <link rel="stylesheet" href="OTP.css" />
  </head>
  <body>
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
            <path d="M18 6L6 18M6 6L18 18" stroke="#666666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
    </header>

    <main>
      <div class="otp-card">
        <h1 class="card-title">Nhập mã OTP</h1>

        <form action="OTP.php" method="POST" class="otp-form">
            
            <div style="background-color: #e0f2fe; color: #0369a1; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 14px; border: 1px dashed #0284c7;">
                <p style="margin: 0; margin-bottom: 5px;"><strong>[Chế độ Tester]</strong> Mã OTP gửi tới email <b><?= htmlspecialchars($_SESSION['reset_email']) ?></b> là:</p>
                <p style="font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #e11d48; margin: 0;"><?= $_SESSION['reset_otp'] ?></p>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; text-align: center;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <div class="otp-inputs">
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autocomplete="off" />
            </div>

            <button type="submit" name="btn_verify" class="confirm-btn" style="width: 100%; margin-top: 24px;">Xác nhận</button>

            <div class="resend-text" style="text-align: center; font-size: 14px; margin-top: 10px;">
    Bạn không nhận được mã? 
    <a href="OTP.php?action=resend" class="resend-link" style="text-decoration: none; font-weight: bold; color: #ff9800;">Gửi lại mã mới</a>
</div>
        </form>
      </div>
    </main>

    <footer>
      <div class="footer-content">
        <span class="footer-text">© 2024 DoCa Pet Shop. Bảo lưu mọi quyền.</span>
      </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const inputs = document.querySelectorAll('.otp-input');
            
            // Tự động focus vào ô đầu tiên khi trang vừa load
            if(inputs.length > 0) inputs[0].focus();

            inputs.forEach((input, index) => {
                input.addEventListener('input', (e) => {
                    // Cấm nhập chữ, chỉ lấy số
                    e.target.value = e.target.value.replace(/[^0-9]/g, '');
                    
                    // Nhập xong 1 số thì tự nhảy sang ô tiếp theo
                    if (e.target.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                // Xử lý khi nhấn nút Xóa (Backspace) -> Tự lùi về ô trước đó
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        });
    </script>
  </body>
</html>