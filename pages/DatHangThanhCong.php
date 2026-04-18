<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/DatHangThanhCong.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
      <div class="success-container">
        <div class="success-card">
          <!-- Success Icon -->
          <div class="success-icon">
            <svg viewBox="0 0 80 80" fill="none">
              <circle cx="40" cy="40" r="40" fill="#FFF3E0" />
              <circle cx="40" cy="40" r="28" fill="#FF9800" />
              <path
                d="M28 40L36 48L52 32"
                stroke="white"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </div>

          <!-- Success Title -->
          <h1 class="success-title">Đặt hàng thành công!</h1>

          <!-- Success Message -->
          <p class="success-message">
            Cảm ơn bạn đã mua sắm tại Petshop. Đơn hàng của bạn đã được tiếp
            nhận và đang trong quá trình xử lý.
          </p>

          <!-- Order Details -->
          <div class="order-details">
            <div class="detail-row">
              <span class="detail-label">MÃ ĐÔN HÀNG</span>
              <div class="detail-value-wrap">
                <span class="detail-value">#PET-123456</span>
                <button class="copy-btn">
                  <svg viewBox="0 0 16 16" fill="none">
                    <rect
                      x="5"
                      y="5"
                      width="9"
                      height="9"
                      rx="1"
                      stroke="#64748B"
                      stroke-width="1.5"
                      fill="none"
                    />
                    <path
                      d="M3 11V3C3 2.44772 3.44772 2 4 2H10"
                      stroke="#64748B"
                      stroke-width="1.5"
                      stroke-linecap="round"
                    />
                  </svg>
                </button>
              </div>
            </div>

            <div class="detail-row">
              <span class="detail-label">NGÀY ĐẶT</span>
              <span class="detail-value">24 Tháng 5, 2024</span>
            </div>

            <div class="detail-row">
              <span class="detail-label">TRẠNG THÁI</span>
              <span class="status-badge">
                <span class="status-dot"></span>
                Đang chờ xác nhận
              </span>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="action-buttons">
            <a href="TheoDoiDonHang.html">
              <button class="btn btn-primary">
                <svg viewBox="0 0 20 20" fill="none">
                  <path
                    d="M10 18C14.4183 18 18 14.4183 18 10C18 5.58172 14.4183 2 10 2C5.58172 2 2 5.58172 2 10C2 14.4183 5.58172 18 10 18Z"
                    stroke="white"
                    stroke-width="1.5"
                  />
                  <path
                    d="M10 6V10L13 13"
                    stroke="white"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </svg>
                Theo dõi đơn hàng
              </button>
            </a>
            <button class="btn btn-secondary">
              <svg viewBox="0 0 20 20" fill="none">
                <path
                  d="M9 2L7 7H13L11 2H9Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                />
                <path
                  d="M6 7H14L15 17H5L6 7Z"
                  stroke="currentColor"
                  stroke-width="1.5"
                />
              </svg>
              Tiếp tục mua sắm
            </button>
          </div>

          <!-- Footer Note -->
          <p class="order-note">
            Bạn nhận được email xác nhận đơn hàng đã được gửi đến địa chỉ email
            bạn đã đăng ký trước đó khi đăng ký tài khoản. Vui lòng kiểm tra hộp
            thư để biết thêm chi tiết về đơn hàng của mình tại
            <a href="#">trang chủ của bạn</a>.
          </p>
        </div>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
