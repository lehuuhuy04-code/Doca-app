<?php 
  $page_title = "Giỏ hàng của bạn";
  $page_css = "../assets/css/GioHangCuaBan.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
      <div class="content-container">
        <!-- Cart Section -->
        <section class="cart-section">
          <div class="cart-header">
            <h1 class="cart-title">Giỏ hàng của bạn</h1>
            <button class="btn-continue-shopping">
              <img src="../assets/icon/GioHangCuaBan/ClockCounterClockwise.svg" alt="" />
              Lịch sử đơn hàng
            </button>
          </div>

          <!-- Cart Table -->
          <div class="cart-table">
            <div class="table-header">
              <div class="col-product">SẢN PHẨM / DỊCH VỤ</div>
              <div class="col-quantity">SỐ LƯỢNG</div>
              <div class="col-price">GIÁ TIỀN</div>
              <div class="col-actions"></div>
            </div>

            <!-- Cart Item 1 -->
            <div class="cart-item">
              <div class="col-product">
                <div
                  class="user-avatar"
                  style="
                    width: 80px;
                    height: 80px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/LuLu.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <div class="product-info">
                  <span class="product-category">THÚ CƯNG</span>
                  <h3 class="product-name">Golden Retriever Puppy</h3>
                  <p class="product-details">
                    Màu: Màu • Thuần chủng • 2 tháng tuổi
                  </p>
                </div>
              </div>
              <div class="col-quantity">
                <div class="quantity-selector">
                  <button class="qty-btn">-</button>
                  <input type="number" value="1" class="qty-input" readonly />
                  <button class="qty-btn">+</button>
                </div>
              </div>
              <div class="col-price">
                <span class="price">15.000.000đ</span>
              </div>
              <div class="col-actions">
                <button class="btn-remove">
                  <img src="../assets/icon/GioHangCuaBan/Icon-5.svg" alt="" />
                </button>
              </div>
            </div>

            <!-- Cart Item 2 -->
            <div class="cart-item">
              <div class="col-product">
                <div
                  class="user-avatar"
                  style="
                    width: 80px;
                    height: 80px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/PreMium.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <div class="product-info">
                  <span class="product-category">SẢN PHẨM</span>
                  <h3 class="product-name">Royal Canin Adult Dog Food</h3>
                  <p class="product-details">
                    Thức ăn cho Chó Lớn Chính hãng cao cấp
                  </p>
                </div>
              </div>
              <div class="col-quantity">
                <div class="quantity-selector">
                  <button class="qty-btn">-</button>
                  <input type="number" value="2" class="qty-input" readonly />
                  <button class="qty-btn">+</button>
                </div>
              </div>
              <div class="col-price">
                <span class="price">1.700.000đ</span>
              </div>
              <div class="col-actions">
                <button class="btn-remove">
                  <img src="../assets/icon/GioHangCuaBan/Icon-5.svg" alt="" />
                </button>
              </div>
            </div>

            <!-- Cart Item 3 -->
            <div class="cart-item">
              <div class="col-product">
                <div
                  class="user-avatar"
                  style="
                    width: 80px;
                    height: 80px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/Spa.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <div class="product-info">
                  <span class="product-category">DỊCH VỤ</span>
                  <h3 class="product-name">Spa & Grooming Package</h3>
                  <p class="product-details-service">
                    <span class="service-badge">Dịch vụ có dự tính</span>
                    <span class="service-label"
                      >Chọn ngày: 04/12 - 04/12/2024</span
                    >
                  </p>
                </div>
              </div>
              <div class="col-quantity">
                <span class="service-text">Dịch vụ có dự tính</span>
              </div>
              <div class="col-price">
                <span class="price">500.000đ</span>
              </div>
              <div class="col-actions">
                <button class="btn-remove">
                  <img src="../assets/icon/GioHangCuaBan/Icon-5.svg" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- Recommendations -->
          <div class="recommendations">
            <div class="recommendations-header">
              <img src="../assets/icon/GioHangCuaBan/Icon-1.svg" alt="" />
              <h2 class="recommendations-title">Gợi ý mua kèm tốt nhất</h2>
            </div>

            <div class="recommendations-grid">
              <!-- Product Card 1 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/Day.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Dây dắt cao cấp Leather</h4>
                <p class="product-card-price">250.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 2 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/BatAn.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Bát ăn inox chống trượt</h4>
                <p class="product-card-price">120.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 3 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/Khan.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Khăn tắm siêu thấm hút</h4>
                <p class="product-card-price">180.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 4 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/ThucAn.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Xương gặm sạch răng</h4>
                <p class="product-card-price">85.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>
            </div>
          </div>
        </section>

        <!-- Order Summary Sidebar -->
        <aside class="order-summary">
          <h2 class="summary-title">Tóm tắt đơn hàng</h2>

          <div class="summary-row">
            <span class="summary-label">Tạm tính (3 mặt hàng)</span>
            <span class="summary-value">17.200.000đ</span>
          </div>

          <div class="summary-row">
            <span class="summary-label">Phí vận chuyển</span>
            <span class="summary-value">30.000đ</span>
          </div>

          <div class="summary-row">
            <span class="summary-label">Giảm giá</span>
            <span class="summary-value discount">-0đ</span>
          </div>

          <div class="summary-divider"></div>

          <div class="summary-total">
            <span class="total-label">Tổng cộng</span>
            <div class="total-amount">
              <span class="total-price">17.230.000đ</span>
              <span class="total-note">Đã bao gồm VAT (nếu có)</span>
            </div>
          </div>

          <div class="promo-code">
            <input type="text" placeholder="Mã giảm giá" class="promo-input" />
            <button class="btn-apply">Áp dụng</button>
          </div>

          <a href="ThanhToanDonHang.html">
            <button class="btn-checkout">
              <svg viewBox="0 0 20 20" fill="none">
                <path
                  d="M16 10H4M4 10L8 6M4 10L8 14"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
              Tiếp tục thanh toán
            </button>
          </a>

          <div class="summary-benefits">
            <div class="benefit-item">
              <img src="../assets/icon/GioHangCuaBan/Icon.svg" alt="" />
              <span>Thanh toán an toàn 100%</span>
            </div>
            <div class="benefit-item">
              <img src="../assets/icon/GioHangCuaBan/Icon-6.svg" alt="" />
              <span>Miễn phí vận chuyển cho Hội viên</span>
            </div>
          </div>
        </aside>
      </div>
    </main>
    <?php include '../includes/footer.php'; ?>
  </body>
</html>
