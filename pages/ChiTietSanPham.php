<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChiTietSanPham.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Breadcrumb -->
    <div class="container">
      <div class="breadcrumb">
        <a href="#" class="breadcrumb-link">Trang chủ</a>
        <span class="breadcrumb-separator">/</span>
        <a href="#" class="breadcrumb-link">Cửa hàng</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current"
          >Dây dắt Thú Cưng Professional Teal/Navy Edition</span
        >
      </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <div class="product-section">
          <!-- Product Images -->
          <div class="product-images">
            <div class="main-image">
              <span class="badge badge-new">Mới về</span>
              <img
                src="../assets/icon/ChiTietSanPham/1.png"
                alt="Product main image"
                class="img-fluid"
              />
            </div>
            <div class="thumbnail-images">
              <div class="thumbnail active">
                <img src="../assets/icon/ChiTietSanPham/2.png" alt="Thumbnail 1" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietSanPham/3.png" alt="Thumbnail 2" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietSanPham/4.png" alt="Thumbnail 3" />
              </div>
              <div class="thumbnail">
                <div class="thumbnail-overlay">+3</div>
                <img src="../assets/icon/ChiTietSanPham/5.png" alt="Thumbnail 4" />
              </div>
            </div>
          </div>

          <!-- Product Details -->
          <div class="product-info">
            <div class="flex items-center mb-2">
              <span class="status-badge">CÒN HÀNG</span>
              <div class="rating-stars text-sm">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star-half-stroke"></i>
              </div>
              <span class="text-sm text-gray ml-2">(124 đánh giá)</span>
            </div>

            <h1 class="text-3xl mb-2 font-bold">
              Dây Dắt Thú Cưng Professional<br />Teal/Navy Edition
            </h1>
            <p class="text-sm text-gray mb-6">
              Mã SP: PET-123456 | Đã bán 520 sản phẩm
            </p>

            <div class="price-box mb-6">
              <span class="price-current">750.000đ</span>
              <span class="price-old">950.000đ</span>
              <span class="discount-tag">-21%</span>
            </div>

            <div class="options-group">
              <span class="option-label">Kích thước</span>
              <div class="flex gap-3">
                <button class="size-btn active">S</button>
                <button class="size-btn">M</button>
                <button class="size-btn">L</button>
              </div>
            </div>

            <div class="options-group">
              <span class="option-label">Màu sắc</span>
              <div class="flex gap-3">
                <button class="color-btn active">
                  <div
                    class="color-circle"
                    style="background-color: #0d9488"
                  ></div>
                </button>
                <button class="color-btn">
                  <div
                    class="color-circle"
                    style="background-color: #1e293b"
                  ></div>
                </button>
                <button class="color-btn">
                  <div
                    class="color-circle"
                    style="background-color: #ef4444"
                  ></div>
                </button>
              </div>
            </div>

            <div class="action-buttons">
              <div class="qty-selector">
                <button class="qty-btn">-</button>
                <input type="text" value="1" class="qty-input" readonly />
                <button class="qty-btn">+</button>
              </div>
              <button class="btn-primary">Mua ngay</button>
              <button class="btn-secondary">
                <i class="fa-solid fa-cart-plus"></i>
                <img src="../assets/icon/ChiTietSanPham/Icon.svg" alt="" />
                <span>Thêm vào giỏ</span>
              </button>
            </div>

            <div class="shipping-box">
              <div class="shipping-item">
                <div class="shipping-icon">
                  <i class="fa-solid fa-truck-fast"></i>
                  <img src="../assets/icon/ChiTietSanPham/Icon (1).svg" alt="" />
                </div>

                <div class="shipping-content">
                  <div class="font-bold text-sm">Vận chuyển siêu tốc</div>
                  <div class="text-xs text-gray">
                    Giao nhanh 24h tại TP.HCM & Hà Nội
                  </div>
                </div>
              </div>

              <div class="shipping-item">
                <div class="shipping-icon">
                  <i class="fa-solid fa-rotate-left"></i>
                  <img src="../assets/icon/ChiTietSanPham/Icon (2).svg" alt="" />
                </div>
                <div class="shipping-content">
                  <div class="font-bold text-sm">7 ngày đổi trả</div>
                  <div class="text-xs text-gray">
                    Đổi trả miễn phí nếu sản phẩm lỗi từ NSX
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Information Tabs -->
        <section class="product-info-section">
          <div class="info-card">
            <h2 class="section-title">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
                <circle
                  cx="10"
                  cy="12"
                  r="8"
                  stroke="currentColor"
                  stroke-width="2"
                />
                <path
                  d="M10 8V12L13 14"
                  stroke="currentColor"
                  stroke-width="2"
                />
              </svg>
              Thông tin cơ bản
            </h2>
            <div class="info-grid">
              <div class="info-row">
                <span class="info-label">Thương hiệu</span>
                <span class="info-value">PawGear Pro</span>
              </div>
              <div class="info-row">
                <span class="info-label">Xuất xứ</span>
                <span class="info-value">Hàn Quốc</span>
              </div>
              <div class="info-row">
                <span class="info-label">Chất liệu</span>
                <span class="info-value">Nylon 1000D, Thép</span>
              </div>
              <div class="info-row">
                <span class="info-label">Bảo hành</span>
                <span class="info-value">12 tháng</span>
              </div>
            </div>
          </div>
        </section>

        <!-- Product Description -->
        <section class="product-description">
          <h2 class="section-title-large">Mô tả chi tiết</h2>
          <div class="description-content">
            <p>
              Dây dắt chuyên nghiệp PawGear Pro được thiết kế đặc biệt cho các
              hoạt động ngoài trời cường độ cao. Với chất liệu Nylon 1000D siêu
              bền và tay cầm lót đệm neoprene êm ái, sản phẩm giúp bạn kiểm soát
              thú cưng tốt hơn mà không gây đau tay.
            </p>
            <p><strong>Đặc điểm nổi bật:</strong></p>
            <ul class="feature-list">
              <li>
                Hệ thống khóa chốt thép không gỉ chịu lực kéo lên đến 150kg.
              </li>
              <li>Dải phản quang ban đêm giúp bảo vệ an toàn tối đa.</li>
              <li>Thiết kế công thái học giảm áp lực lên cổ thú cưng.</li>
            </ul>
          </div>
        </section>

        <!-- Related Products -->
        <section class="related-products">
          <div class="section-header">
            <h2 class="section-title-large">Sản phẩm liên quan</h2>
            <div class="navigation-arrows">
              <button class="arrow-btn">←</button>
              <button class="arrow-btn">→</button>
            </div>
          </div>
          <div class="products-grid">
            <div class="product-card">
              <img
                src="../assets/icon/ChiTietSanPham/5.png"
                alt="Product 1"
                class="product-img"
              />
              <div class="product-info-mini">
                <span class="product-price-mini">520.000đ</span>
                <p class="product-name-mini">Dây dắt cơ bản cho chó mèo</p>
                <span class="product-price-old-mini">650.000đ</span>
              </div>
            </div>
            <div class="product-card">
              <img
                src="../assets/icon/ChiTietSanPham/6.png"
                alt="Product 2"
                class="product-img"
              />
              <div class="product-info-mini">
                <span class="product-price-mini">825.000đ</span>
                <p class="product-name-mini">Bát ăn tự động cho chó mèo</p>
              </div>
            </div>
            <div class="product-card">
              <img
                src="../assets/icon/ChiTietSanPham/10.png"
                alt="Product 3"
                class="product-img"
              />
              <div class="product-info-mini">
                <span class="product-price-mini">1.200.000đ</span>
                <p class="product-name-mini">Nhà gỗ cao cấp cho chó lớn</p>
              </div>
            </div>
            <div class="product-card">
              <img
                src="../assets/icon/ChiTietSanPham/7.png"
                alt="Product 4"
                class="product-img"
              />
              <div class="product-info-mini">
                <span class="product-price-mini">395.000đ</span>
                <p class="product-name-mini">Dây dắt tự cuốn chống giật</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Reviews Section -->
        <section class="reviews-section">
          <h2 class="section-title-large">Đánh giá & Nhận xét</h2>
          <div class="reviews-summary">
            <div class="rating-overview">
              <div class="rating-score">4.8</div>
              <div class="rating-details">
                <div class="stars-large">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star half">★</span>
                </div>
                <p class="rating-text">Trên cơ sở 124 đánh giá</p>
              </div>
            </div>
            <div class="rating-bars">
              <div class="rating-bar-item">
                <span class="rating-bar-label">5</span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: 70%"></div>
                </div>
                <span class="rating-bar-percent">70%</span>
              </div>
              <div class="rating-bar-item">
                <span class="rating-bar-label">4</span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: 20%"></div>
                </div>
                <span class="rating-bar-percent">20%</span>
              </div>
              <div class="rating-bar-item">
                <span class="rating-bar-label">3</span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: 7%"></div>
                </div>
                <span class="rating-bar-percent">7%</span>
              </div>
              <div class="rating-bar-item">
                <span class="rating-bar-label">2</span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: 2%"></div>
                </div>
                <span class="rating-bar-percent">2%</span>
              </div>
              <div class="rating-bar-item">
                <span class="rating-bar-label">1</span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: 1%"></div>
                </div>
                <span class="rating-bar-percent">1%</span>
              </div>
            </div>
          </div>

          <div class="review-filters">
            <button class="filter-btn active">Tất cả</button>
            <button class="filter-btn">Mới nhất</button>
            <button class="filter-btn">5 sao</button>
            <button class="filter-btn">4 sao</button>
          </div>

          <div class="reviews-list">
            <div class="review-item">
              <img
                src="../assets/icon/ChiTietSanPham/8.png"
                alt="User"
                class="review-avatar"
              />
              <div class="review-content">
                <div class="review-header">
                  <h4 class="review-author">Nguyễn Hoàng Nam</h4>
                  <span class="review-date">2 tháng trước</span>
                </div>
                <div class="review-rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                </div>
                <p class="review-text">
                  Dây dắt rất chắc chắn và bền, tay cầm êm ái. Mình đã dắt chó
                  đi dạo mỗi ngày và rất hài lòng. Chốt kim loại rất chắc, không
                  lo bị tuột.
                </p>
                <div class="review-images">
                  <img
                    src="../assets/icon/ChiTietSanPham/2.png"
                    alt="Review image"
                    class="review-img"
                  />
                </div>
                <div class="review-footer">
                  <button class="review-action">
                    <span class="icon">👍</span> Hữu ích (8)
                  </button>
                  <button class="review-action">Trả lời</button>
                </div>
              </div>
            </div>

            <div class="review-item">
              <img
                src="../assets/icon/ChiTietSanPham/9.png"
                alt="User"
                class="review-avatar"
              />
              <div class="review-content">
                <div class="review-header">
                  <h4 class="review-author">Trần Minh Anh</h4>
                  <span class="review-date">3 tuần trước</span>
                </div>
                <div class="review-rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star">★</span>
                </div>
                <p class="review-text">
                  Sản phẩm tốt, đúng mô tả. Dải phản quang rất hữu ích khi đi
                  dạo buổi tối. Đóng gói cẩn thận, giao hàng nhanh.
                </p>
                <div class="review-footer">
                  <button class="review-action">
                    <span class="icon">👍</span> Hữu ích (3)
                  </button>
                  <button class="review-action">Trả lời</button>
                </div>
              </div>
            </div>
          </div>

          <button class="btn-load-more">Hiển thị thêm 122 đánh giá</button>
        </section>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
