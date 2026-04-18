<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ThanhToanDonHang.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
          <a href="#" class="breadcrumb-link">Giỏ hàng của bạn</a>
          <span class="breadcrumb-separator">/</span>
          <a href="#" class="breadcrumb-link active">Thanh toán</a>
        </nav>

        <!-- Page Title -->
        <div class="page-header">
          <h1 class="page-title">Thanh toán đơn hàng</h1>
          <p class="page-subtitle">
            Vui lòng kiểm tra lại thông tin và chọn phương thức thanh toán
          </p>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
          <!-- Left Column -->
          <div class="left-column">
            <!-- Address Section -->
            <section class="card">
              <div class="card-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="#FF9800">
                  <path
                    d="M12.01 14C12.5447 14 13.0025 14.1904 13.3833 14.5712C13.7641 14.952 13.9544 15.4097 13.9544 15.9444C13.9544 16.4792 13.7641 16.9369 13.3833 17.3177C13.0025 17.6985 12.5447 17.8889 12.01 17.8889C11.4753 17.8889 11.0175 17.6985 10.6367 17.3177C10.2559 16.9369 10.0656 16.4792 10.0656 15.9444C10.0656 15.4097 10.2559 14.952 10.6367 14.5712C11.0175 14.1904 11.4753 14 12.01 14ZM12.01 6.85417C13.9869 8.66898 15.4533 10.3177 16.4093 11.8003C17.3653 13.283 17.8433 14.5995 17.8433 15.75C17.8433 17.5162 17.2803 18.9624 16.1541 20.0885C15.0279 21.2147 13.6466 21.7778 12.01 21.7778C10.3734 21.7778 8.99206 21.2147 7.8659 20.0885C6.73975 18.9624 6.17667 17.5162 6.17667 15.75C6.17667 14.5995 6.65468 13.283 7.61069 11.8003C8.56671 10.3177 10.0331 8.66898 12.01 6.85417ZM12.01 4.27778C9.4012 6.49769 7.45271 8.55961 6.16451 10.4635C4.87632 12.3675 4.23222 14.1296 4.23222 15.75C4.23222 18.1806 5.01405 20.1169 6.57771 21.559C8.14137 23.0012 9.95213 23.7222 12.01 23.7222C14.0679 23.7222 15.8786 23.0012 17.4423 21.559C19.0059 20.1169 19.7878 18.1806 19.7878 15.75C19.7878 14.1296 19.1437 12.3675 17.8555 10.4635C16.5673 8.55961 14.6188 6.49769 12.01 4.27778Z"
                    transform="scale(1, -1) translate(0, -28)"
                  />
                </svg>
                <h2>1. Địa chỉ nhận hàng</h2>
                <button class="add-address-btn">Thêm địa chỉ mới</button>
              </div>
              <div class="address-cards">
                <div class="address-card selected">
                  <div class="address-info">
                    <h3 class="address-name">Nguyễn Văn A - 0901234567</h3>
                    <p class="address-detail">
                      123 Đường ABC, Phường 4, Quận 5, TP. Hồ Chí Minh
                    </p>
                  </div>
                  <div class="address-actions">
                    <button class="btn-edit">
                      <svg
                        class="icon-edit"
                        viewBox="0 0 14.02 16"
                        fill="#111811"
                      >
                        <path
                          d="M3.12111 4.11111H3.91278L9.34333 9.54167L8.55167 10.3333L3.12111 4.90278V4.11111ZM2.01 3V5.36111L9.34333 12.6806C9.45444 12.7824 9.57713 12.8611 9.71139 12.9167C9.84565 12.9722 9.98685 13 10.135 13C10.2831 13 10.4267 12.9722 10.5656 12.9167C10.7044 12.8611 10.8248 12.7778 10.9267 12.6667L11.6906 11.8889C11.8017 11.787 11.8827 11.6667 11.9336 11.5278C11.9845 11.3889 12.01 11.25 12.01 11.1111C12.01 10.963 11.9845 10.8218 11.9336 10.6875C11.8827 10.5532 11.8017 10.4306 11.6906 10.3194L4.37111 3H2.01ZM8.94056 9.93056L8.55167 10.3333L9.34333 9.54167L8.94056 9.93056Z"
                          transform="scale(1, -1) translate(0, -16)"
                        />
                      </svg>
                      Sửa
                    </button>
                    <span class="badge-default">Mặc định</span>
                  </div>
                  <img
                    class="check-icon"
                    src="../assets/icon/ThanhToanDonHang/Icon-6.svg"
                    alt=""
                  />
                </div>
                <div class="address-card">
                  <div class="address-info">
                    <h3 class="address-name">Trần Thị B - 0988777666</h3>
                    <p class="address-detail">
                      456 Đường Lê Lợi, Phường Bến Thành, Quận 1, TP. Hồ Chí
                      Minh
                    </p>
                  </div>
                  <button class="btn-select">Chọn địa chỉ này</button>
                </div>
              </div>
            </section>

            <!-- Payment Method Section -->
            <section class="card">
              <div class="card-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="#FF9800">
                  <path
                    d="M13.9544 13.0278C13.1443 13.0278 12.4556 13.3113 11.8885 13.8785C11.3213 14.4456 11.0378 15.1343 11.0378 15.9444C11.0378 16.7546 11.3213 17.4433 11.8885 18.0104C12.4556 18.5775 13.1443 18.8611 13.9544 18.8611C14.7646 18.8611 15.4533 18.5775 16.0204 18.0104C16.5875 17.4433 16.8711 16.7546 16.8711 15.9444C16.8711 15.1343 16.5875 14.4456 16.0204 13.8785C15.4533 13.3113 14.7646 13.0278 13.9544 13.0278ZM7.14889 10.1111C6.61417 10.1111 6.15641 10.3015 5.77562 10.6823C5.39484 11.0631 5.20444 11.5208 5.20444 12.0556V19.8333C5.20444 20.3681 5.39484 20.8258 5.77562 21.2066C6.15641 21.5874 6.61417 21.7778 7.14889 21.7778H20.76C21.2947 21.7778 21.7525 21.5874 22.1333 21.2066C22.5141 20.8258 22.7044 20.3681 22.7044 19.8333V12.0556C22.7044 11.5208 22.5141 11.0631 22.1333 10.6823C21.7525 10.3015 21.2947 10.1111 20.76 10.1111H7.14889ZM9.09333 12.0556H18.8156C18.8156 12.5903 19.0059 13.048 19.3867 13.4288C19.7675 13.8096 20.2253 14 20.76 14V17.8889C20.2253 17.8889 19.7675 18.0793 19.3867 18.4601C19.0059 18.8409 18.8156 19.2986 18.8156 19.8333H9.09333C9.09333 19.2986 8.90294 18.8409 8.52215 18.4601C8.14137 18.0793 7.68361 17.8889 7.14889 17.8889V14C7.68361 14 8.14137 13.8096 8.52215 13.4288C8.90294 13.048 9.09333 12.5903 9.09333 12.0556ZM19.7878 6.22222H3.26C2.72528 6.22222 2.26752 6.41262 1.88674 6.7934C1.50595 7.17419 1.31556 7.63194 1.31556 8.16667V18.8611H3.26V8.16667H19.7878V6.22222Z"
                    transform="scale(1, -1) translate(0, -28)"
                  />
                </svg>
                <h2>2. Phương thức thanh toán</h2>
              </div>
              <div class="payment-methods">
                <label class="payment-method selected">
                  <input type="radio" name="payment" checked />
                  <div class="payment-icon card-icon">
                    <svg viewBox="0 0 24.02 28" fill="#4B5563">
                      <path
                        d="M21.7322 19.8333V8.16667C21.7322 7.63194 21.5418 7.17419 21.161 6.7934C20.7803 6.41262 20.3225 6.22222 19.7878 6.22222H4.23222C3.6975 6.22222 3.23975 6.41262 2.85896 6.7934C2.47817 7.17419 2.28778 7.63194 2.28778 8.16667V19.8333C2.28778 20.3681 2.47817 20.8258 2.85896 21.2066C3.23975 21.5874 3.6975 21.7778 4.23222 21.7778H19.7878C20.3225 21.7778 20.7803 21.5874 21.161 21.2066C21.5418 20.8258 21.7322 20.3681 21.7322 19.8333ZM4.23222 17.8889H19.7878V19.8333H4.23222V17.8889ZM4.23222 14V8.16667H19.7878V14H4.23222Z"
                        transform="scale(1, -1) translate(0, -28)"
                      />
                    </svg>
                  </div>
                  <div class="payment-info">
                    <h3>Thẻ tín dụng / Ghi nợ</h3>
                    <p>Visa, Mastercard, JCB</p>
                  </div>
                  <svg
                    class="check-icon-payment"
                    viewBox="0 0 24.02 28"
                    fill="#FF9800"
                  >
                    <path
                      d="M12.01 9.13889C13.3549 9.13889 14.5013 9.61285 15.4492 10.5608C16.3972 11.5087 16.8711 12.6551 16.8711 14C16.8711 15.3449 16.3972 16.4913 15.4492 17.4392C14.5013 18.3872 13.3549 18.8611 12.01 18.8611C10.6651 18.8611 9.51868 18.3872 8.57076 17.4392C7.62285 16.4913 7.14889 15.3449 7.14889 14C7.14889 12.6551 7.62285 11.5087 8.57076 10.5608C9.51868 9.61285 10.6651 9.13889 12.01 9.13889ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                      transform="scale(1, -1) translate(0, -28)"
                    />
                  </svg>
                </label>
                <label class="payment-method">
                  <input type="radio" name="payment" />
                  <div class="payment-icon bank-icon">
                    <img src="../assets/icon/ThanhToanDonHang/Icon-7.svg" alt="" />
                  </div>
                  <div class="payment-info">
                    <h3>Chuyển khoản ngân hàng</h3>
                    <p>Quét mã VietQR nhanh chóng</p>
                  </div>
                </label>
                <label class="payment-method">
                  <input type="radio" name="payment" />
                  <div class="payment-icon momo-icon">Momo</div>
                  <div class="payment-info">
                    <h3>Ví Momo</h3>
                    <p>Thanh toán qua ứng dụng Momo</p>
                  </div>
                </label>
                <label class="payment-method">
                  <input type="radio" name="payment" />
                  <div class="payment-icon zalopay-icon">ZALO</div>
                  <div class="payment-info">
                    <h3>Ví ZaloPay</h3>
                    <p>Thanh toán an toàn qua Zalo</p>
                  </div>
                </label>
              </div>
            </section>

            <!-- Loyalty Points Section -->
            <section class="card">
              <div class="card-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="#FF9800">
                  <path
                    d="M21.1489 11.8125L14.1975 4.86111C14.0031 4.66667 13.7843 4.52083 13.5413 4.42361C13.2982 4.32639 13.0551 4.27778 12.8121 4.27778C12.569 4.27778 12.326 4.32639 12.0829 4.42361C11.8399 4.52083 11.6211 4.66667 11.4267 4.86111L2.84681 13.441C2.66856 13.6192 2.53083 13.8258 2.43361 14.0608C2.33639 14.2957 2.28778 14.5428 2.28778 14.8021V21.7778C2.28778 22.3125 2.47817 22.7703 2.85896 23.151C3.23975 23.5318 3.6975 23.7222 4.23222 23.7222H11.2079C11.4672 23.7222 11.7183 23.6696 11.9614 23.5642C12.2044 23.4589 12.4151 23.3171 12.5933 23.1389L21.1489 14.559C21.3433 14.3646 21.4851 14.1458 21.5742 13.9028C21.6634 13.6597 21.7079 13.4167 21.7079 13.1736C21.7079 12.9306 21.6634 12.6916 21.5742 12.4566C21.4851 12.2216 21.3433 12.0069 21.1489 11.8125ZM12.8121 6.22222L19.7635 13.1736L11.1836 21.7778H4.23222V14.8264L12.8121 6.22222ZM6.66278 17.8889C7.06787 17.8889 7.4122 18.0307 7.69576 18.3142C7.97933 18.5978 8.12111 18.9421 8.12111 19.3472C8.12111 19.7523 7.97933 20.0966 7.69576 20.3802C7.4122 20.6638 7.06787 20.8056 6.66278 20.8056C6.25769 20.8056 5.91336 20.6638 5.62979 20.3802C5.34623 20.0966 5.20444 19.7523 5.20444 19.3472C5.20444 18.9421 5.34623 18.5978 5.62979 18.3142C5.91336 18.0307 6.25769 17.8889 6.66278 17.8889Z"
                    transform="scale(1, -1) translate(0, -28)"
                  />
                </svg>
                <h2>3. Sử dụng điểm thưởng</h2>
                <span class="points-badge">Bạn có 5.200 điểm</span>
              </div>
              <div class="points-content">
                <p class="points-description">
                  Tỷ lệ quy đổi: 1 điểm = 1đ. Giảm tối đa 50% giá trị đơn hàng.
                </p>
                <div class="points-input-group">
                  <label>Điểm muốn dùng:</label>
                  <input type="number" value="1500" class="points-input" />
                  <span>điểm</span>
                </div>
                <div class="points-slider">
                  <input
                    type="range"
                    min="0"
                    max="5200"
                    value="1500"
                    class="slider"
                  />
                  <div class="slider-labels">
                    <span>0 điểm</span>

                    <span>5.200 điểm</span>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <!-- Right Column - Order Summary -->
          <aside class="right-column">
            <div class="order-summary">
              <h2 class="summary-title">Tóm tắt đơn hàng</h2>
              <div class="product-list">
                <div class="product-item">
                  <div class="product-image"></div>
                  <div class="product-details">
                    <h3 class="product-name">Royal Canin Puppy 2kg</h3>
                    <p class="product-quantity">Số lượng: 1</p>
                  </div>
                  <span class="product-price">450.000đ</span>
                </div>
                <div class="product-item">
                  <div class="product-image cat-litter"></div>
                  <div class="product-details">
                    <h3 class="product-name">Cát Đậu Nành Tofu 6L</h3>
                    <p class="product-quantity">Số lượng: 2</p>
                  </div>
                  <span class="product-price">180.000đ</span>
                </div>
              </div>

              <div class="order-totals">
                <div class="total-row">
                  <span class="total-label">Tạm tính (3 sản phẩm)</span>
                  <span class="total-value">630.000đ</span>
                </div>
                <div class="total-row">
                  <span class="total-label">Phí vận chuyển</span>
                  <span class="total-value">25.000đ</span>
                </div>
                <div class="total-row discount">
                  <span class="total-label">Giảm giá điểm thưởng</span>
                  <span class="total-value">-1.500đ</span>
                </div>
                <div class="total-row promo">
                  <span class="total-label">Khuyến mãi (PETNEW)</span>
                  <span class="total-value">-30.000đ</span>
                </div>
              </div>

              <div class="grand-total">
                <span class="grand-total-label">Tổng thanh toán</span>
                <span class="grand-total-value">623.500đ</span>
              </div>

              <a href="DatHangThanhCong.html"
                ><button class="checkout-btn">THANH TOÁN</button></a
              >

              <p class="terms-text">
                Nhấn "Đặt hàng" đồng nghĩa với việc bạn đồng ý tuân theo Điều
                khoản PetStore
              </p>

              <div class="trust-badges">
                <div class="trust-badge">
                  <img src="../assets/icon/ThanhToanDonHang/Icon (1).svg" alt="" />
                  <span>An toàn</span>
                </div>
                <div class="trust-badge">
                  <img src="../assets/icon/ThanhToanDonHang/Icon (2).svg" alt="" />
                  <span>Nhanh chóng</span>
                </div>
                <div class="trust-badge">
                  <img src="../assets/icon/ThanhToanDonHang/Icon (3).svg" alt="" />
                  <span>Chính hãng</span>
                </div>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
