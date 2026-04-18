<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/DoiNguBacSi.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-overlay">
        <div class="hero-content">
          <h1 class="hero-title">
            Đội ngũ bác sĩ DoCa – Chăm sóc thú cưng bằng cả chuyên môn và yêu
            thương
          </h1>
          <p class="hero-subtitle">
            Nơi quy tụ những chuyên gia tận tâm, mang lại giải pháp sức khỏe
            toàn diện cho người bạn nhỏ của bạn.
          </p>
          <button class="btn-hero">Tìm hiểu chuyên môn</button>
        </div>
      </div>
    </section>

    <!-- Core Values Section -->
    <section class="core-values-section">
      <div class="container">
        <h2 class="section-title">Giá trị cốt lõi của chúng tôi</h2>
        <p class="section-subtitle">
          Tại DoCa, chúng tôi cam kết mang lại chất lượng phục vụ tốt nhất dựa
          trên ba<br />trụ cột chính.
        </p>

        <div class="values-grid">
          <div class="value-card">
            <div class="icon-wrapper">
              <svg class="value-icon" viewBox="0 0 30 36" fill="none">
                <path
                  d="M15 6.75L6.25 11.5V19L1.25 21.75L15 29.25L28.75 21.75V11.75H26.25V20.375L23.75 19V11.5L15 6.75ZM15 17.125L23.5625 21.75L15 26.375L6.4375 21.75L15 17.125ZM15 9.59375L21.25 12.9688V17.6875L15 14.25L8.75 17.6875V12.9688L15 9.59375Z"
                  fill="#FA8100"
                />
              </svg>
            </div>
            <h3 class="value-title">Đào tạo chính quy</h3>
            <p class="value-description">
              Đội ngũ tốt nghiệp từ các trường đại<br />học thú y danh tiếng
              trong và ngoài<br />nước.
            </p>
          </div>

          <div class="value-card">
            <div class="icon-wrapper">
              <svg class="value-icon" viewBox="0 0 30 36" fill="none">
                <path
                  d="M5 5.5C4.3125 5.5 3.72396 5.74479 3.23438 6.23438C2.74479 6.72396 2.5 7.3125 2.5 8V23C2.5 23.6875 2.74479 24.276 3.23438 24.7656C3.72396 25.2552 4.3125 25.5 5 25.5H10V28C10 28.6875 10.2448 29.276 10.7344 29.7656C11.224 30.2552 11.8125 30.5 12.5 30.5H17.5C18.1875 30.5 18.776 30.2552 19.2656 29.7656C19.7552 29.276 20 28.6875 20 28V25.5H25C25.6875 25.5 26.276 25.2552 26.7656 24.7656C27.2552 24.276 27.5 23.6875 27.5 23V8C27.5 7.3125 27.2552 6.72396 26.7656 6.23438C26.276 5.74479 25.6875 5.5 25 5.5H5ZM5 8H25V23H5V8ZM12.5 25.5H17.5V28H12.5V25.5ZM13.75 14.25V10.5H16.25V14.25H20V16.75H16.25V20.5H13.75V16.75H10V14.25H13.75Z"
                  fill="#FA8100"
                />
              </svg>
            </div>
            <h3 class="value-title">Kinh nghiệm thực tế</h3>
            <p class="value-description">
              Hàng ngàn ca điều trị thành công với<br />chuyên môn cao và trang
              thiết bị hiện<br />đại.
            </p>
          </div>

          <div class="value-card">
            <div class="icon-wrapper">
              <svg class="value-icon" viewBox="0 0 30 36" fill="none">
                <path
                  d="M15 6.75L13.1875 8.375C11.0833 10.2708 9.34375 11.9062 7.96875 13.2812C6.59375 14.6562 5.5 15.8906 4.6875 16.9844C3.875 18.0781 3.30729 19.0833 2.98438 20C2.66146 20.9167 2.5 21.8542 2.5 22.8125C2.5 24.7708 3.15625 26.4062 4.46875 27.7188C5.78125 29.0312 7.41667 29.6875 9.375 29.6875C10.4583 29.6875 11.4896 29.4583 12.4688 29C13.4479 28.5417 14.2917 27.8958 15 27.0625C15.7083 27.8958 16.5521 28.5417 17.5312 29C18.5104 29.4583 19.5417 29.6875 20.625 29.6875C22.5833 29.6875 24.2188 29.0312 25.5312 27.7188C26.8438 26.4062 27.5 24.7708 27.5 22.8125C27.5 21.8542 27.3385 20.9167 27.0156 20C26.6927 19.0833 26.125 18.0781 25.3125 16.9844C24.5 15.8906 23.4062 14.6562 22.0312 13.2812C20.6562 11.9062 18.9167 10.2708 16.8125 8.375L15 6.75ZM15 10.125C17 11.9167 18.6458 13.4531 19.9375 14.7344C21.2292 16.0156 22.25 17.1302 23 18.0781C23.75 19.026 24.2708 19.8698 24.5625 20.6094C24.8542 21.349 25 22.0833 25 22.8125C25 24.0625 24.5833 25.1042 23.75 25.9375C22.9167 26.7708 21.875 27.1875 20.625 27.1875C19.6458 27.1875 18.7396 26.9115 17.9062 26.3594C17.0729 25.8073 16.5 25.1042 16.1875 24.25H13.8125C13.5 25.1042 12.9271 25.8073 12.0938 26.3594C11.2604 26.9115 10.3542 27.1875 9.375 27.1875C8.125 27.1875 7.08333 26.7708 6.25 25.9375C5.41667 25.1042 5 24.0625 5 22.8125C5 22.0833 5.14583 21.349 5.4375 20.6094C5.72917 19.8698 6.25 19.026 7 18.0781C7.75 17.1302 8.77083 16.0156 10.0625 14.7344C11.3542 13.4531 13 11.9167 15 10.125Z"
                  fill="#FA8100"
                />
              </svg>
            </div>
            <h3 class="value-title">Yêu thương thú cưng</h3>
            <p class="value-description">
              Chúng tôi coi thú cưng của bạn như<br />thành viên trong gia đình
              mình.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
      <div class="container">
        <div class="team-header">
          <div class="team-title-wrapper">
            <p class="team-eyebrow">Chuyên gia của chúng tôi</p>
            <h2 class="team-title">Gặp gỡ đội ngũ bác sĩ DoCa</h2>
          </div>
          <div class="team-nav">
            <button class="nav-arrow nav-arrow-left">
              <svg viewBox="0 0 24.01 27.9883" fill="none">
                <path
                  d="M13.9486 8.16327L8.11773 13.9942L13.9486 19.8251L15.3092 18.4645L10.8388 13.9942L15.3092 9.52381L13.9486 8.16327Z"
                  fill="#1D160C"
                />
              </svg>
            </button>
            <button class="nav-arrow nav-arrow-right">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M12.5933 14L8.12111 18.4722L9.48222 19.8333L15.3156 14L9.48222 8.16667L8.12111 9.52778L12.5933 14Z"
                  fill="#1D160C"
                />
              </svg>
            </button>
          </div>
        </div>

        <div class="doctors-grid">
          <div class="doctor-card">
            <div class="doctor-image">
              <div class="doctor-badge">10+ Năm</div>
            </div>
            <h3 class="doctor-name">BS. Nguyễn Văn A</h3>
            <p class="doctor-specialty">Trưởng khoa Nội khoa</p>
            <p class="doctor-quote">
              "Mỗi bé thú cưng khỏe mạnh là niềm vui lớn<br />nhất của tôi."
            </p>
          </div>

          <div class="doctor-card">
            <div class="doctor-image doctor-image-2">
              <div class="doctor-badge">8+ Năm</div>
            </div>
            <h3 class="doctor-name">BS. Trần Thị B</h3>
            <p class="doctor-specialty">Chuyên gia Phẫu thuật</p>
            <p class="doctor-quote">
              "Chăm sóc bằng cả trái tim và đôi bàn tay<br />khéo léo."
            </p>
          </div>

          <div class="doctor-card">
            <div class="doctor-image doctor-image-3">
              <div class="doctor-badge">12+ Năm</div>
            </div>
            <h3 class="doctor-name">BS. Lê Văn C</h3>
            <p class="doctor-specialty">Chuyên gia Chẩn đoán hình ảnh</p>
            <p class="doctor-quote">
              "Sức khỏe thú cưng là ưu tiên hàng đầu trong<br />mọi chẩn đoán."
            </p>
          </div>

          <div class="doctor-card">
            <div class="doctor-image doctor-image-4">
              <div class="doctor-badge">5+ Năm</div>
            </div>
            <h3 class="doctor-name">BS. Phạm Minh D</h3>
            <p class="doctor-specialty">Bác sĩ Đa khoa</p>
            <p class="doctor-quote">
              "Tận tâm trong từng quy trình nhỏ nhất để bé<br />mau khỏi."
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Process Timeline Section -->
    <section class="process-section">
      <div class="container">
        <h2 class="section-title-center">Quy trình chuyên nghiệp</h2>

        <div class="process-timeline">
          <div class="timeline-line"></div>
          <div class="step">
            <div class="step-number">1</div>
            <h3 class="step-title">Tiếp nhận</h3>
            <p class="step-description">Khám sàng lọc ban đầu</p>
          </div>

          <div class="step">
            <div class="step-number">2</div>
            <h3 class="step-title">Tư vấn</h3>
            <p class="step-description">Phác đồ điều trị chi tiết</p>
          </div>

          <div class="step">
            <div class="step-number">3</div>
            <h3 class="step-title">Chăm sóc</h3>
            <p class="step-description">Theo dõi bởi chuyên gia</p>
          </div>

          <div class="step">
            <div class="step-number">4</div>
            <h3 class="step-title">Hướng dẫn</h3>
            <p class="step-description">Chăm sóc phục hồi tại nhà</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Commitment Section -->
    <section class="commitment-section">
      <div class="commitment-box">
        <div class="commitment-content">
          <h2 class="commitment-title">Cam kết từ DoCa</h2>
          <ul class="commitment-list">
            <li class="commitment-item">
              <svg class="check-icon" viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M10.6489 9.52778L17.5031 16.3819L16.1419 17.7431L10.6489 12.25L7.87806 15.0208L6.51694 13.6597L10.6489 9.52778ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                  fill="#FA8100"
                />
              </svg>
              <span>Sức khỏe thú cưng là ưu tiên trên hết</span>
            </li>
            <li class="commitment-item">
              <svg class="check-icon" viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M10.6489 9.52778L17.5031 16.3819L16.1419 17.7431L10.6489 12.25L7.87806 15.0208L6.51694 13.6597L10.6489 9.52778ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                  fill="#FA8100"
                />
              </svg>
              <span>Không chỉ định xét nghiệm/điều trị dư thừa</span>
            </li>
            <li class="commitment-item">
              <svg class="check-icon" viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M10.6489 9.52778L17.5031 16.3819L16.1419 17.7431L10.6489 12.25L7.87806 15.0208L6.51694 13.6597L10.6489 9.52778ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                  fill="#FA8100"
                />
              </svg>
              <span>Tư vấn trung thực, giải pháp tối ưu chi phí</span>
            </li>
          </ul>
        </div>
        <button class="btn-commitment">ĐẶT LỊCH KHÁM NGAY</button>
      </div>
    </section>

    <!-- CTA Bottom Section -->
    <section class="cta-bottom-section">
      <div class="container">
        <h3 class="cta-title">Cần tư vấn trực tiếp từ chuyên gia?</h3>
        <p class="cta-subtitle">Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7</p>

        <div class="cta-buttons">
          <a href="tel:1900xxxx" class="cta-button cta-phone">
            <img src="../assets/icon/DoiNguBacSi/Icon (1).svg" alt="" />
            <span>1900 xxxx</span>
          </a>
          <a href="#" class="cta-button cta-chat">
            <img src="../assets/icon/DoiNguBacSi/Icon.svg" alt="" />
            <span>Chat với chúng tôi</span>
          </a>
        </div>
      </div>
    </section>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
