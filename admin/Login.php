<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa Login</title>
    <link rel="stylesheet" href="Login.css" />
  </head>
  <body>
    <!-- Header -->
    <header>
      <div class="header-content">
        <a href="../Test.php">
          <div class="logo-container">
            <!-- Paw Icon for Logo -->
            <img src="/icon/Header/Logo.png" alt="" />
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
          <img src="/icon//Header/1.png" alt="Woman holding corgi dog" />
          <div class="overlay"></div>
          <div class="text-overlay">
            <h2>Chào mừng đến DoCa</h2>
            <p>“Trao yêu thương - Nhận nụ cười”</p>
          </div>
        </div>

        <!-- Right Side: Form -->
        <div class="card-right">
          <h1 class="form-title">Đăng nhập</h1>

          <form
            action="/DoCaAdmin/TongQuanHeThong.php"
            method="get"
            style="
              display: flex;
              flex-direction: column;
              gap: 20px;
              width: 100%;
            "
          >
            <div class="input-group">
              <label>Tài khoản</label>
              <div class="input-wrapper">
                <input type="text" placeholder="Nhập tên tài khoản" />
              </div>
            </div>

            <div class="input-group">
              <label>Mật khẩu</label>
              <div class="input-wrapper">
                <input type="password" placeholder="Nhập mật khẩu" />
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
                <input type="checkbox" /> Ghi nhớ đăng nhập
              </label>
              <a href="QuenMatKhau.php" class="forgot-password"
                >Quên mật khẩu?</a
              >
            </div>

            <button type="submit" class="submit-btn">Đăng nhập</button>
          </form>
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
