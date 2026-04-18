<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChinhSachBaoHanh.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Header -->
    
    <!-- Main Content -->
    <main class="main-content">
      <!-- Hero Section -->
      <section class="hero-section">
        <div class="hero-content">
          <div class="badge-orange">
            <img src="/icon/ChinhSachBaoHanh/Icon-20.svg" alt="" />
            <span>CAM KẾT CHẤT LƯỢNG</span>
          </div>

          <h1 class="hero-title">
            Chính sách bảo hành<br />
            <span class="text-orange">& cam kết dịch vụ</span>
          </h1>

          <p class="hero-description">
            Tại DoCa, chúng tôi coi thú cưng là người thân. Chính sách bảo<br />
            hành minh bạch là lời cam kết của chúng tôi về một trải nghiệm
            spa<br />
            và chăm sóc sức khỏe tuyệt vời nhất.
          </p>

          <div class="hero-buttons">
            <button class="btn-primary">
              <span>Liên hệ hỗ trợ ngay</span>
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M16.062 13.022H4.23v1.944h11.832l-5.442 5.442 1.385 1.361 7.774-7.775-7.774-7.774-1.385 1.36 5.442 5.442z"
                  fill="white"
                />
              </svg>
            </button>
            <button class="btn-secondary">
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M12.01 10.111L7.149 14.972l1.361 1.41 2.528-2.528v7.924h1.944v-7.924l2.528 2.528 1.361-1.41-4.861-4.861zm-5.833-3.889c-.535 0-.993.19-1.374.571-.381.38-.571.839-.571 1.374v2.916h1.945V8.167h11.666v2.916h1.945V8.167c0-.535-.19-.993-.571-1.374-.381-.38-.839-.571-1.374-.571H6.177z"
                  fill="#334155"
                />
              </svg>
              <span>Tải về bản PDF</span>
            </button>
          </div>
        </div>

        <div class="hero-image-container">
          <div class="image-blur-bg"></div>
          <div class="hero-image">
            <img src="/icon/ChinhSachBaoHanh/ChinhSach.png" alt="Happy dog" />
          </div>
          <div class="stats-overlay">
            <div class="stats-icon">
              <img src="/icon/ChinhSachBaoHanh/Icon-15.svg" alt="" />
            </div>
            <div class="stats-content">
              <div class="stats-number">99.8%</div>
              <div class="stats-label">Khách hàng hài lòng</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Warranty Detail Section -->
      <section class="warranty-section">
        <h2 class="section-title">Chi tiết chính sách bảo hành</h2>

        <div class="accordion-container">
          <!-- Accordion Item 1 - Open -->
          <div class="accordion-item active">
            <div class="accordion-header">
              <div class="accordion-title-wrapper">
                <div class="accordion-icon">
                  <img src="/icon/ChinhSachBaoHanh/Icon-12.svg" alt="" />
                </div>
                <h3 class="accordion-title">
                  1. Phạm vi bảo hành (Spa, Grooming, Health packages)
                </h3>
              </div>
              <svg
                class="accordion-chevron"
                width="24"
                height="28"
                viewBox="0 0 24 28"
                fill="none"
              >
                <path
                  d="M12.01 10.719L6.177 16.552l1.361 1.361 4.472-4.472 4.472 4.472 1.361-1.361-5.833-5.833z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
            <div class="accordion-content">
              <p>
                Chính sách bảo hành áp dụng cho tất cả khách hàng sử dụng dịch
                vụ tại hệ thống DoCa, bao gồm:
              </p>
              <ul class="warranty-list">
                <li>Dịch vụ cắt tỉa lông tạo kiểu (Grooming).</li>
                <li>Dịch vụ tắm Spa thảo dược, vệ sinh tai, cắt móng.</li>
                <li>
                  Các gói chăm sóc sức khỏe định kỳ và kiểm tra tổng quát.
                </li>
              </ul>
            </div>
          </div>

          <!-- Accordion Item 2 -->
          <div class="accordion-item">
            <div class="accordion-header">
              <div class="accordion-title-wrapper">
                <div class="accordion-icon">
                  <img src="/icon/ChinhSachBaoHanh/Icon-11.svg" alt="" />
                </div>
                <h3 class="accordion-title">
                  2. Thời gian bảo hành (Chi tiết 24h - 72h)
                </h3>
              </div>
              <svg
                class="accordion-chevron"
                width="24"
                height="28"
                viewBox="0 0 24 28"
                fill="none"
              >
                <path
                  d="M12.01 10.719L6.177 16.552l1.361 1.361 4.472-4.472 4.472 4.472 1.361-1.361-5.833-5.833z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>

          <!-- Accordion Item 3 -->
          <div class="accordion-item">
            <div class="accordion-header">
              <div class="accordion-title-wrapper">
                <div class="accordion-icon">
                  <img src="/icon/ChinhSachBaoHanh/Icon-10.svg" alt="" />
                </div>
                <h3 class="accordion-title">
                  3. Nội dung được bảo hành (Kích ứng, tạo kiểu)
                </h3>
              </div>
              <svg
                class="accordion-chevron"
                width="24"
                height="28"
                viewBox="0 0 24 28"
                fill="none"
              >
                <path
                  d="M12.01 10.719L6.177 16.552l1.361 1.361 4.472-4.472 4.472 4.472 1.361-1.361-5.833-5.833z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>

          <!-- Accordion Item 4 -->
          <div class="accordion-item">
            <div class="accordion-header">
              <div class="accordion-title-wrapper">
                <div class="accordion-icon">
                  <img src="/icon/ChinhSachBaoHanh/Icon-9.svg" alt="" />
                </div>
                <h3 class="accordion-title">4. Trường hợp từ chối bảo hành</h3>
              </div>
              <svg
                class="accordion-chevron"
                width="24"
                height="28"
                viewBox="0 0 24 28"
                fill="none"
              >
                <path
                  d="M12.01 10.719L6.177 16.552l1.361 1.361 4.472-4.472 4.472 4.472 1.361-1.361-5.833-5.833z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>
        </div>
      </section>

      <!-- Process Section -->
      <section class="process-section">
        <div class="process-header">
          <span class="process-label">WORKFLOW</span>
          <h2 class="section-title">Quy trình xử lý bảo hành chuyên nghiệp</h2>
        </div>

        <div class="process-container">
          <div class="process-line"></div>
          <div class="process-steps">
            <div class="process-step">
              <div class="step-icon">
                <img src="/icon/ChinhSachBaoHanh/Icon-8.svg" alt="" />
              </div>
              <h3 class="step-title">1. Liên hệ</h3>
              <p class="step-description">
                Phản hồi qua hotline hoặc fanpage<br />của DoCa
              </p>
            </div>

            <div class="process-step">
              <div class="step-icon">
                <img src="/icon/ChinhSachBaoHanh/Icon-6.svg" alt="" />
              </div>
              <h3 class="step-title">2. Cung cấp mã</h3>
              <p class="step-description">
                Cung cấp số điện thoại hoặc mã<br />hóa đơn dịch vụ
              </p>
            </div>

            <div class="process-step">
              <div class="step-icon">
                <img src="/icon/ChinhSachBaoHanh/Icon-5.svg" alt="" />
              </div>
              <h3 class="step-title">3. Kiểm tra</h3>
              <p class="step-description">
                Chuyên gia DoCa đánh giá tình<br />trạng thực tế
              </p>
            </div>

            <div class="process-step">
              <div class="step-icon">
                <img src="/icon/ChinhSachBaoHanh/Icon-14.svg" alt="" />
              </div>
              <h3 class="step-title">4. Xử lý</h3>
              <p class="step-description">
                Thực hiện bảo hành hoặc hoàn phí<br />theo quy định
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Commitment Section -->
      <section class="commitment-section">
        <div class="commitment-content">
          <div class="commitment-left">
            <div class="commitment-badge">
              <img src="/icon/ChinhSachBaoHanh/Icon-7.svg" alt="" />
            </div>
            <h2 class="commitment-title">Cam kết vàng từ DoCa<br />Petshop</h2>
            <p class="commitment-description">
              Hơn cả một dịch vụ, chúng tôi xây dựng niềm<br />
              tin từ sự thấu hiểu và tình yêu vô điều kiện với<br />
              động vật.
            </p>
          </div>

          <div class="commitment-grid">
            <div class="commitment-card">
              <img src="/icon/ChinhSachBaoHanh/Icon-16.svg" alt="" />
              <h3>Trách nhiệm tối đa</h3>
              <p>
                Luôn chịu trách nhiệm 100% với chất<br />lượng dịch vụ đã thực
                hiện.
              </p>
            </div>

            <div class="commitment-card">
              <img src="/icon/ChinhSachBaoHanh/Icon-4.svg" alt="" />
              <h3>Minh bạch tuyệt đối</h3>
              <p>
                Quy trình công khai, báo giá rõ ràng,<br />không chi phí ẩn.
              </p>
            </div>

            <div class="commitment-card">
              <img src="/icon/ChinhSachBaoHanh/Icon-3.svg" alt="" />
              <h3>Thú cưng là ưu tiên</h3>
              <p>
                Sử dụng sản phẩm cao cấp, an toàn<br />tuyệt đối cho da và lông.
              </p>
            </div>

            <div class="commitment-card">
              <img src="/icon/ChinhSachBaoHanh/Icon-13.svg" alt="" />
              <h3>Chất lượng chuyên gia</h3>
              <p>
                Đội ngũ kỹ thuật viên được đào tạo<br />chuyên sâu và bài bản.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="cta-section">
        <h2 class="cta-title">Bạn vẫn còn thắc mắc về chính sách?</h2>
        <div class="cta-buttons">
          <a href="tel:0123456789" class="btn-cta-primary">
            <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
              <path
                d="M19.739 5.25c-1.994 0-3.996.442-5.973 1.325-1.977.883-3.776 2.135-5.397 3.755-1.62 1.62-2.872 3.419-3.755 5.396-.883 1.977-1.325 3.979-1.325 6.004 0 .223.097.466.292.661.195.194.438.291.661.291h3.938c.227 0 .43-.077.608-.231.178-.154.284-.336.316-.547l.632-3.403c.032-.259.024-.478-.024-.656-.049-.179-.138-.333-.268-.463l-2.357-2.382c.324-.6.709-1.179 1.155-1.738.446-.559.936-1.098 1.471-1.616.502-.503 1.029-.968 1.58-1.398.55-.43 1.134-.822 1.75-1.179l2.285 2.285c.146.146.336.255.571.328.235.073.466.093.693.061l3.354-.681c.227-.065.413-.182.56-.352.146-.17.219-.361.219-.571v-3.938c0-.292-.097-.535-.292-.73-.194-.194-.438-.291-.661-.291z"
                fill="white"
              />
            </svg>
            <span>Hotline: 0123 456 789</span>
          </a>
          <button class="btn-cta-secondary">
            <img src="/icon/ChinhSachBaoHanh/Icon-1.svg" alt="" />
            <span>Chat với chúng tôi</span>
          </button>
        </div>
        <div class="cta-hours">
          <img src="/icon/ChinhSachBaoHanh/Icon.svg" alt="" />
          <span
            >Thời gian làm việc: 8:00 - 21:00 (Tất cả các ngày trong tuần)</span
          >
        </div>
      </section>
    </main>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
  </body>
</html>
