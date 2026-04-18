<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChinhSachDoiTra.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <!-- Hero Section -->
        <section class="hero-section">
          <div class="hero-background">
            <div class="hero-content">
              <h1 class="hero-title">Chính sách Đổi trả & Hoàn tiền</h1>
              <p class="hero-description">
                Sự hài lòng của khách hàng và sức khỏe của thú cưng là ưu tiên
                hàng đầu tại<br />
                DoCa. Chúng tôi cam kết quy trình minh bạch, nhanh chóng và tận
                tâm.
              </p>
              <div class="hero-buttons">
                <button class="btn btn-primary">Gửi yêu cầu ngay</button>
                <button class="btn btn-outline">Tải PDF chính sách</button>
              </div>
            </div>
          </div>
        </section>

        <!-- Section Header -->
        <section class="section-header">
          <h2 class="section-title">Điều kiện & Quy định chung</h2>
        </section>

        <!-- Policy Cards -->
        <section class="policy-cards">
          <!-- Card 1: Điều kiện đổi trả -->
          <div class="card">
            <div class="card-icon orange">
              <img src="/icon/ChinhSachDoiTra/Icon-18.svg" alt="" />
            </div>
            <div class="card-content">
              <h3 class="card-title">Điều kiện đổi trả</h3>
              <ul class="card-list">
                <li class="card-list-item green">
                  Lỗi sản xuất hoặc từ phía DoCa.
                </li>
                <li class="card-list-item green">
                  Sản phẩm giao không đúng kích<br />thước, mẫu mã.
                </li>
                <li class="card-list-item green">
                  Hàng bị hỏng hóc hoặc hết hạn sử<br />dụng.
                </li>
              </ul>
            </div>
          </div>

          <!-- Card 2: Trường hợp từ chối -->
          <div class="card">
            <div class="card-icon red">
              <img src="../assets/icon/ChinhSachDoiTra/Icon-15.svg" alt="" />
            </div>
            <div class="card-content">
              <h3 class="card-title">Trường hợp từ chối</h3>
              <ul class="card-list">
                <li class="card-list-item red">
                  Thức ăn đã mở bao bì không do lỗi<br />chất lượng.
                </li>
                <li class="card-list-item red">
                  Sản phẩm vệ sinh đã qua sử dụng.
                </li>
                <li class="card-list-item red">
                  Hàng khuyến mãi trong các chương<br />trình xả kho.
                </li>
              </ul>
            </div>
          </div>

          <!-- Card 3: Chính sách hoàn tiền -->
          <div class="card">
            <div class="card-icon blue">
              <img src="../assets/icon/ChinhSachDoiTra/Icon-13.svg" alt="" />
            </div>
            <div class="card-content">
              <h3 class="card-title">Chính sách hoàn tiền</h3>
              <ul class="card-list">
                <li class="card-list-item blue">
                  Hoàn tiền 100% qua chuyển khoản<br />ngân hàng.
                </li>
                <li class="card-list-item blue">
                  Xử lý nhanh trong vòng 3-5 ngày<br />làm việc.
                </li>
                <li class="card-list-item blue">
                  Gửi thông báo xác nhận qua<br />email/SMS.
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Process Section -->
        <section class="process-section">
          <h2 class="process-title">Quy trình 4 bước đơn giản</h2>
          <div class="process-steps">
            <div class="step">
              <div class="step-icon">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-7.svg" alt="" />
              </div>
              <h4 class="step-title">1. Liên hệ DoCa</h4>
              <p class="step-description">
                Gọi hotline hoặc nhắn qua<br />Zalo/Fanpage
              </p>
            </div>
            <div class="step-divider"></div>
            <div class="step">
              <div class="step-icon">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-6.svg" alt="" />
              </div>
              <h4 class="step-title">2. Cung cấp hóa<br />đơn</h4>
              <p class="step-description">
                Gửi ảnh sản phẩm và hóa<br />đơn mua hàng
              </p>
            </div>
            <div class="step-divider"></div>
            <div class="step">
              <div class="step-icon">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-5.svg" alt="" />
              </div>
              <h4 class="step-title">3. Xác nhận</h4>
              <p class="step-description">
                Hệ thống kiểm tra và xác<br />nhận trong 24h
              </p>
            </div>
            <div class="step-divider"></div>
            <div class="step">
              <div class="step-icon">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-4.svg" alt="" />
              </div>
              <h4 class="step-title">4. Hoàn tất</h4>
              <p class="step-description">
                Nhận sản phẩm mới hoặc<br />tiền hoàn trả
              </p>
            </div>
          </div>
        </section>

        <!-- Service Exchange Panel -->
        <section class="service-exchange">
          <div class="service-box">
            <div class="service-content">
              <div class="service-header">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-17.svg" alt="" />
                <h3>Trao đổi Dịch vụ Grooming/Spa</h3>
              </div>
              <p class="service-description">
                Quý khách có thể đổi sang các gói dịch vụ có giá trị tương đương
                hoặc cao<br />hơn (bù chênh lệch) nếu chưa sử dụng dịch vụ đã
                đặt trước 24 giờ.
              </p>
            </div>
            <button class="btn btn-service">Xem bảng giá dịch vụ</button>
          </div>
        </section>

        <!-- Commitment Banner -->
        <section class="commitment-banner">
          <div class="commitment-content">
            <div class="commitment-text">
              <h2 class="commitment-title">Cam kết của DoCa Petshop</h2>
              <p class="commitment-description">
                Chúng tôi không chỉ bán sản phẩm, chúng tôi mang đến niềm vui<br />
                cho gia đình bạn. Mỗi phản hồi của khách hàng đều được lắng<br />
                nghe và xử lý với tinh thần trách nhiệm cao nhất.
              </p>
              <div class="commitment-badges">
                <div class="badge">
                  <img src="../assets/icon/ChinhSachDoiTra/Icon-3.svg" alt="" />
                  <span>Tin cậy 100%</span>
                </div>
                <div class="badge">
                  <img src="../assets/icon/ChinhSachDoiTra/Icon-2.svg" alt="" />
                  <span>Xử lý thần tốc</span>
                </div>
                <div class="badge">
                  <img src="../assets/icon/ChinhSachDoiTra/Icon-1.svg" alt="" />
                  <span>Thú cưng là trên hết</span>
                </div>
              </div>
            </div>
            <div class="commitment-icon">
              <div class="icon-circle">
                <img src="../assets/icon/ChinhSachDoiTra/Icon-12.svg" alt="" />
              </div>
            </div>
          </div>
        </section>

        <!-- Footer Help -->
        <section class="footer-help">
          <p class="help-text">Bạn vẫn còn thắc mắc?</p>
          <div class="help-buttons">
            <a href="#" class="help-btn">
              <img src="../assets/icon/ChinhSachDoiTra/Icon-10.svg" alt="" />
              <span>Hotline: 1900 1234</span>
            </a>
            <a href="#" class="help-btn">
              <img src="../assets/icon/ChinhSachDoiTra/Icon.svg" alt="" />
              <span>Chat trực tuyến</span>
            </a>
          </div>
        </section>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
