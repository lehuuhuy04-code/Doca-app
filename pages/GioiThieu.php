<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/GioiThieu.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-container">
        <div class="hero-content">
          <p class="hero-label">Chào mừng đến với DoCa Petshop</p>
          <h1 class="hero-title">
            DoCa – Chăm thú<br />
            cưng như người<br />
            thân
          </h1>
          <p class="hero-description">
            Cung cấp sản phẩm & dịch vụ chăm sóc thú cưng an toàn,<br />
            tận tâm và đáng tin cậy nhất hiện nay.
          </p>
          <div class="hero-buttons">
            <button class="btn btn-primary">Xem dịch vụ</button>
            <button class="btn btn-secondary">Liên hệ DoCa</button>
          </div>
        </div>
        <div class="hero-image">
          <div class="image-blur image-blur-top"></div>
          <div class="image-blur image-blur-bottom"></div>
          <div
            class="user-avatar"
            style="
              width: 580px;
              height: 435px;
              border-radius: 10%;
              overflow: hidden;
              display: flex;
              align-items: center;
              justify-content: center;
              background: #eee;
            "
          >
            <img
              src="../assets/Icon/GioiThieu/LuLu.png"
              alt="Avatar"
              style="width: 100%; height: 100%; object-fit: cover"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
      <div class="stats-container">
        <div class="stat-item">
          <div class="stat-number">98%</div>
          <div class="stat-label">Khách hàng hài lòng</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <div class="stat-number">1000+</div>
          <div class="stat-label">Bé được chăm sóc</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <div class="stat-number">15+</div>
          <div class="stat-label">Năm kinh nghiệm</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <div class="stat-number">24/7</div>
          <div class="stat-label">Hỗ trợ khẩn cấp</div>
        </div>
      </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose-section">
      <div class="section-container">
        <div class="section-header">
          <div class="section-heading">
            <h2 class="section-title">Tại sao chọn DoCa?</h2>
            <p class="section-subtitle">
              Chúng tôi không chỉ cung cấp dịch vụ, chúng tôi xây dựng một gia
              đình cho<br />
              thú cưng của bạn.
            </p>
          </div>
          <a href="#" class="section-link">
            <span>Tìm hiểu thêm</span>
            <img src="../assets/icon/GioiThieu/Icon-3.svg" alt="" />
          </a>
        </div>

        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">
              <img src="../assets/icon/GioiThieu/Icon-2.svg" alt="" />
            </div>
            <h3 class="feature-title">Nguồn gốc rõ ràng</h3>
            <p class="feature-desc">
              Sản phẩm chính hãng chất lượng cao, nhập<br />
              khẩu từ các thương hiệu hàng đầu thế giới.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <img src="../assets/icon/GioiThieu/Icon-1.svg" alt="" />
            </div>
            <h3 class="feature-title">Đội ngũ yêu thú cưng</h3>
            <p class="feature-desc">
              Nhân viên được đào tạo chuyên sâu và quan<br />
              trọng nhất là tấm lòng yêu thương động vật.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <img src="../assets/icon/GioiThieu/Icon.svg" alt="" />
            </div>
            <h3 class="feature-title">Chăm sóc tận tâm</h3>
            <p class="feature-desc">
              Mỗi bé thú cưng khi đến DoCa đều được hưởng<br />
              quy trình chăm sóc cá nhân hóa tuyệt đối.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
      <div class="section-container">
        <h2 class="section-title">Dịch vụ chuyên nghiệp</h2>

        <div class="services-grid">
          <div class="service-card">
            <div
              class="user-avatar"
              style="
                width: 276px;
                height: 276px;
                border-radius: 10%;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #eee;
              "
            >
              <img
                src="../assets/Icon/GioiThieu/MiMi.png"
                alt="Avatar"
                style="width: 100%; height: 100%; object-fit: cover"
              />
            </div>
            <div class="service-content">
              <h3 class="service-title">Grooming (Spa)</h3>
              <p class="service-desc">Dịch vụ Spa cao cấp</p>
              <a href="#" class="service-link">Xem chi tiết →</a>
            </div>
          </div>

          <div class="service-card">
            <div
              class="user-avatar"
              style="
                width: 276px;
                height: 276px;
                border-radius: 10%;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #eee;
              "
            >
              <img
                src="../assets/Icon/GioiThieu/ThucAn.png"
                alt="Avatar"
                style="width: 100%; height: 100%; object-fit: cover"
              />
            </div>
            <div class="service-content">
              <h3 class="service-title">Cửa hàng đồ dùng</h3>
              <p class="service-desc">Phụ kiện & thức ăn</p>
              <a href="#" class="service-link">Xem chi tiết →</a>
            </div>
          </div>

          <div class="service-card">
            <div
              class="user-avatar"
              style="
                width: 276px;
                height: 276px;
                border-radius: 10%;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #eee;
              "
            >
              <img
                src="../assets/Icon/GioiThieu/TuVan.png"
                alt="Avatar"
                style="width: 100%; height: 100%; object-fit: cover"
              />
            </div>
            <div class="service-content">
              <h3 class="service-title">Tư vấn sức khỏe</h3>
              <p class="service-desc">Bác sĩ thú y uy tín</p>
              <a href="#" class="service-link">Xem chi tiết →</a>
            </div>
          </div>

          <div class="service-card service-card-special">
            <div class="service-special-icon">
              <svg viewBox="0 0 80 80" fill="none">
                <circle
                  cx="40"
                  cy="40"
                  r="35"
                  stroke="#2E7D32"
                  stroke-width="3"
                />
                <path
                  d="M50 30L35 45L25 35"
                  stroke="#2E7D32"
                  stroke-width="3"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
            </div>
            <div class="service-special-content">
              <h3 class="service-special-title">Đảm bảo dịch vụ chất lượng</h3>
              <p class="service-special-desc">
                Hài lòng 100% hoặc hoàn lại chi phí
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
      <div class="section-container">
        <h2 class="section-title">Phản hồi từ khách hàng</h2>

        <div class="testimonials-grid">
          <div class="testimonial-card">
            <div class="testimonial-stars">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
            <p class="testimonial-text">
              Mình rất ấn tượng với cách DoCa chăm sóc bé Cún nhà mình! Bé được
              tắm rửa, cắt tỉa lông rất kỹ càng và tận tình. Sẽ ủng hộ tiếp.
            </p>
            <div class="testimonial-author">
              <div
                class="user-avatar"
                style="
                  width: 48px;
                  height: 48px;
                  border-radius: 10%;
                  overflow: hidden;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  background: #eee;
                "
              >
                <img
                  src="../assets/Icon/GioiThieu/User1.png"
                  alt="Avatar"
                  style="width: 100%; height: 100%; object-fit: cover"
                />
              </div>
              <div class="author-info">
                <div class="author-name">Chị Mai Anh</div>
                <div class="author-date">Chủ bé Mochi (Corgi)</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="testimonial-stars">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
            <p class="testimonial-text">
              Dịch vụ rất tốt, chuyên nghiệp. Đội ngũ bác sĩ và nhân viên nhiệt
              tình tư vấn. Mình yên tâm gửi bé Meo ở đây khi đi du lịch.
            </p>
            <div class="testimonial-author">
              <div
                class="user-avatar"
                style="
                  width: 48px;
                  height: 48px;
                  border-radius: 10%;
                  overflow: hidden;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  background: #eee;
                "
              >
                <img
                  src="../assets/Icon/GioiThieu/User2.png"
                  alt="Avatar"
                  style="width: 100%; height: 100%; object-fit: cover"
                />
              </div>
              <div class="author-info">
                <div class="author-name">Anh Tuấn</div>
                <div class="author-date">Chủ bé Lu (Poodle)</div>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="testimonial-stars">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
            <p class="testimonial-text">
              Bé chó nhà mình rất thích không khí ở đây. Nhân viên chăm sóc chu
              đáo, giá cả hợp lý. Sẽ giới thiệu cho bạn bè.
            </p>
            <div class="testimonial-author">
              <div
                class="user-avatar"
                style="
                  width: 48px;
                  height: 48px;
                  border-radius: 10%;
                  overflow: hidden;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  background: #eee;
                "
              >
                <img
                  src="../assets/Icon/GioiThieu/User3.png"
                  alt="Avatar"
                  style="width: 100%; height: 100%; object-fit: cover"
                />
              </div>
              <div class="author-info">
                <div class="author-name">Anh Thu Thảo</div>
                <div class="author-date">Chủ bé Bơ (Mèo Anh)</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- App Section -->
    <section class="app-section">
      <div class="app-container">
        <div class="app-content">
          <h2 class="app-title">Quản lý sức khỏe thú cưng<br />thông minh</h2>
          <p class="app-description">
            Ứng dụng giúp bạn quản lý lịch khám, tiêm chủng và theo dõi<br />
            tình trạng sức khỏe của thú cưng một cách khoa học và dễ dàng.
          </p>

          <div class="app-features">
            <div class="app-feature">
              <div class="app-feature-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <rect
                    x="3"
                    y="4"
                    width="18"
                    height="16"
                    rx="2"
                    stroke="#FA8100"
                    stroke-width="2"
                  />
                  <path d="M3 8H21" stroke="#FA8100" stroke-width="2" />
                </svg>
              </div>
              <div class="app-feature-text">
                <div class="app-feature-title">Theo dõi lịch hẹn</div>
                <div class="app-feature-desc">
                  Nhắc nhở đúng giờ, không bao giờ bỏ lỡ lịch hẹn
                </div>
              </div>
            </div>

            <div class="app-feature">
              <div class="app-feature-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path
                    d="M12 2C9.24 2 7 4.24 7 7C7 9.76 9.24 12 12 12C14.76 12 17 9.76 17 7C17 4.24 14.76 2 12 2ZM12 14C7.33 14 3 16.34 3 19V21H21V19C21 16.34 16.67 14 12 14Z"
                    stroke="#FA8100"
                    stroke-width="2"
                  />
                </svg>
              </div>
              <div class="app-feature-text">
                <div class="app-feature-title">Nhật ký sức khỏe</div>
                <div class="app-feature-desc">
                  Ghi chú và theo dõi tình trạng sức khỏe dễ dàng
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="app-phone">
          <div class="phone-mockup">
            <div class="phone-screen">
              <div class="screen-header">Lịch hẹn của bé</div>
              <div class="screen-item">
                <div class="item-icon"></div>
                <div class="item-text">Grooming đã xong</div>
              </div>
              <div class="screen-item">
                <div class="item-icon"></div>
                <div class="item-text">Tiêm phòng</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php include '../includes/footer.php'; ?>
  </body>
</html>
