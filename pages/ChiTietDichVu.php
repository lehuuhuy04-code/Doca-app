<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChiTietDichVu.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Breadcrumb -->
    <div class="container">
      <nav class="breadcrumb">
        <a href="#" class="breadcrumb-link">Trang chủ</a>
        <span class="breadcrumb-separator">/</span>
        <a href="#" class="breadcrumb-link">Dịch vụ Spa</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current"
          >Grooming & Spa Toàn Diện Chuẩn Y Khoa</span
        >
      </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <div class="service-layout">
          <!-- Service Images -->
          <section class="service-images">
            <div class="main-image">
              <img
                src="/icon/ChiTietDichVu/1.png"
                alt="Grooming service"
                class="img-fluid"
              />
            </div>
            <div class="thumbnail-list">
              <div class="thumbnail active">
                <img src="../assets/icon/ChiTietDichVu/1.png" alt="Thumbnail 1" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietDichVu/5.png" alt="Thumbnail 2" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietDichVu/3.png" alt="Thumbnail 3" />
              </div>
            </div>
          </section>

          <!-- Service Details -->
          <div class="product-info">
            <div class="flex items-center mb-2">
              <div class="status-badge">
                <div class="status-dot"></div>
                <span class="status-text">Sẵn sàng phục vụ</span>
              </div>
              <div class="rating"><i class="fa-solid fa-star"></i> 4.8</div>
              <span class="review-count ml-2">(120 đánh giá)</span>
            </div>

            <h1 class="product-title">
              Grooming & Spa Toàn Diện Chuẩn<br />Y Khoa
            </h1>

            <div class="price-box">
              <span class="price-current">450.000₫</span>
              <span class="price-old">500.000₫</span>
              <span class="discount-tag">-10%</span>
            </div>

            <div class="options-label">CHỌN GÓI DỊCH VỤ</div>
            <div class="options-grid">
              <div class="option-card active">
                <div class="option-name">Cơ bản</div>
                <div class="option-price">450k</div>
              </div>
              <div class="option-card">
                <div class="option-name">Nâng cao</div>
                <div class="option-price">650k</div>
              </div>
              <div class="option-card">
                <div class="option-name">VIP</div>
                <div class="option-price">950k</div>
              </div>
            </div>

            <div class="meta-info">
              <div class="meta-item">
                <i class="fa-regular fa-clock meta-icon"></i>
                <div>
                  <div class="meta-label">THỜI GIAN</div>
                  <div class="meta-value">60 - 90 phút</div>
                </div>
              </div>
              <div class="meta-item">
                <i class="fa-solid fa-calendar-check meta-icon"></i>
                <div>
                  <div class="meta-label">TẦN SUẤT</div>
                  <div class="meta-value">4 tuần / lần</div>
                </div>
              </div>
            </div>

            <div class="actions">
              <a href="DatLichChamsoc.html  ">
                <button class="btn-book">
                  <i class="fa-regular fa-calendar-check"></i> Đặt lịch ngay
                </button>
              </a>
              <button class="btn-save">
                <i class="fa-regular fa-heart"></i> Lưu
              </button>
            </div>
            <div class="guarantee">
              <i class="fa-solid fa-shield-halved text-teal mr-1"></i> Cam kết
              chất lượng dịch vụ & hoàn tiền 100% nếu không hài lòng
            </div>
          </div>
        </div>

        <!-- Service Description -->
        <section class="details-section">
          <!-- Left: Description & Steps -->
          <div>
            <h3 class="section-title">Mô tả & Quy trình chuyên nghiệp</h3>
            <div class="description-text">
              <p>
                Quy trình Grooming & Spa của chúng tôi được thiết kế dựa trên
                tiêu chuẩn y khoa quốc tế, không chỉ tập trung vào thẩm mỹ mà
                còn đặt sức khỏe làn da và tâm lý thú cưng lên hàng đầu. Mỗi bé
                sẽ được chăm sóc bởi đội ngũ chuyên gia giàu kinh nghiệm với các
                thiết bị hiện đại và sản phẩm chiết xuất hoàn toàn từ thiên
                nhiên.
              </p>
            </div>

            <div class="process-grid">
              <!-- Step 1 -->
              <div class="process-item">
                <div class="process-icon">
                  <i class="fa-solid fa-stethoscope"></i>
                </div>
                <div class="process-content">
                  <h4>01. Kiểm tra lâm sàng</h4>
                  <p>
                    Khám da, lông, tai và móng để phát hiện các dấu hiệu bệnh lý
                    tiềm ẩn trước khi thực hiện.
                  </p>
                </div>
              </div>
              <!-- Step 2 -->
              <div class="process-item">
                <div class="process-icon">
                  <i class="fa-solid fa-shower"></i>
                </div>
                <div class="process-content">
                  <h4>02. Thủy liệu pháp</h4>
                  <p>
                    Tắm bằng nước ấm kết hợp massage oxy sủi bọt giúp làm sạch
                    sâu tận chân lông và thư giãn.
                  </p>
                </div>
              </div>
              <!-- Step 3 -->
              <div class="process-item">
                <div class="process-icon">
                  <i class="fa-solid fa-scissors"></i>
                </div>
                <div class="process-content">
                  <h4>03. Tạo kiểu chuyên sâu</h4>
                  <p>
                    Cắt tỉa theo đúng tỷ lệ nhân trắc học của từng giống chó/mèo
                    để tôn vinh vẻ đẹp tự nhiên.
                  </p>
                </div>
              </div>
              <!-- Step 4 -->
              <div class="process-item">
                <div class="process-icon">
                  <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div class="process-content">
                  <h4>04. Dưỡng lông & Diệt khuẩn</h4>
                  <p>
                    Thoa tinh dầu dưỡng cao cấp và sấy khô bằng máy khử khuẩn
                    Ion âm giúp lông bóng mượt.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Sidebar -->
          <div class="sidebar-box">
            <div class="sidebar-title">LỢI ÍCH VƯỢT TRỘI</div>
            <ul class="benefit-list">
              <li class="benefit-item">
                <i class="fa-solid fa-circle-check"></i>
                <span>Loại bỏ 99% vi khuẩn và mùi hôi cơ thể.</span>
              </li>
              <li class="benefit-item">
                <i class="fa-solid fa-circle-check"></i>
                <span>Phát hiện sớm ve, rận và các vấn đề nấm da.</span>
              </li>
              <li class="benefit-item">
                <i class="fa-solid fa-circle-check"></i>
                <span>Giảm tình trạng rụng lông trong nhà hiệu quả.</span>
              </li>
              <li class="benefit-item">
                <i class="fa-solid fa-circle-check"></i>
                <span>Tinh thần thoải mái, giảm stress cho thú cưng.</span>
              </li>
            </ul>
          </div>
        </section>

        <!-- Customer Reviews -->
        <section class="reviews-section">
          <h2 class="section-title">Đánh giá khách hàng</h2>

          <div class="reviews-summary">
            <div class="rating-overview">
              <div class="rating-big">4.8</div>
              <div class="rating-stars">
                <span class="star filled">★</span>
                <span class="star filled">★</span>
                <span class="star filled">★</span>
                <span class="star filled">★</span>
                <span class="star half">★</span>
              </div>
              <p class="rating-label">Dựa trên 120 đánh giá</p>
            </div>

            <div class="rating-bars">
              <div class="rating-bar-row">
                <span class="bar-label">5</span>
                <div class="bar-container">
                  <div class="bar-fill" style="width: 85%"></div>
                </div>
                <span class="bar-count">85%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">4</span>
                <div class="bar-container">
                  <div class="bar-fill" style="width: 10%"></div>
                </div>
                <span class="bar-count">10%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">3</span>
                <div class="bar-container">
                  <div class="bar-fill" style="width: 3%"></div>
                </div>
                <span class="bar-count">3%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">2</span>
                <div class="bar-container">
                  <div class="bar-fill" style="width: 1%"></div>
                </div>
                <span class="bar-count">1%</span>
              </div>
              <div class="rating-bar-row">
                <span class="bar-label">1</span>
                <div class="bar-container">
                  <div class="bar-fill" style="width: 1%"></div>
                </div>
                <span class="bar-count">1%</span>
              </div>
            </div>
          </div>

          <div class="reviews-list">
            <div class="review-item">
              <img
                src="https://i.pravatar.cc/50?img=5"
                alt="User"
                class="review-avatar"
              />
              <div class="review-content">
                <div class="review-header">
                  <h4 class="review-author">Minh Thy</h4>
                  <span class="review-date">2 tuần trước</span>
                </div>
                <div class="review-stars">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                </div>
                <p class="review-text">
                  Dịch vụ rất tốt, chó mình về sạch sẽ và thơm tho. Nhân viên
                  nhiệt tình và chu đáo. Sẽ quay lại lần sau!
                </p>
              </div>
            </div>

            <div class="review-item">
              <img
                src="https://i.pravatar.cc/50?img=8"
                alt="User"
                class="review-avatar"
              />
              <div class="review-content">
                <div class="review-header">
                  <h4 class="review-author">Thùng Nam</h4>
                  <span class="review-date">10 ngày trước</span>
                </div>
                <div class="review-stars">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star">★</span>
                </div>
                <p class="review-text">
                  Không gian sạch sẽ, thoáng mát. Bé nhà mình được chăm sóc tận
                  tình. Giá cả hợp lý so với chất lượng dịch vụ.
                </p>
              </div>
            </div>
          </div>

          <button class="btn-load-more">Xem thêm đánh giá</button>
        </section>

        <!-- Related Services -->
        <section class="related-services">
          <div class="section-header">
            <h2 class="section-title">Dịch vụ liên quan</h2>
            <div class="nav-arrows">
              <button class="arrow-btn">←</button>
              <button class="arrow-btn">→</button>
            </div>
          </div>

          <div class="services-grid">
            <div class="service-card">
              <img
                src="../assets/icon/ChiTietDichVu/4.png"
                alt="Service"
                class="service-img"
              />
              <div class="service-card-content">
                <h3 class="service-card-title">
                  Tắm chăm sóc lộ chảnh 5 (spa)
                </h3>
                <p class="service-card-price">Từ 240.000đ</p>
              </div>
            </div>

            <div class="service-card">
              <img
                src="../assets/icon/ChiTietDichVu/6.png"
                alt="Service"
                class="service-img"
              />
              <div class="service-card-content">
                <h3 class="service-card-title">Khám sức khỏe thánh P(chặn)</h3>
                <p class="service-card-price">Từ 500.000đ</p>
              </div>
            </div>

            <div class="service-card">
              <img
                src="../assets/icon/ChiTietDichVu/7.png"
                alt="Service"
                class="service-img"
              />
              <div class="service-card-content">
                <h3 class="service-card-title">
                  Lấy cạo siêu nến giảm đàn bôn
                </h3>
                <p class="service-card-price">Từ 750.000đ</p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
