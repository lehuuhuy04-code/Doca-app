<?php 
session_start();
require_once '../includes/db_connect.php';

$success_msg = '';
$error_msg = '';

// XỬ LÝ KHI KHÁCH HÀNG BẤM GỬI LỜI NHẮN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoVaTen = trim($_POST['hoVaTen'] ?? '');
    $soDienThoai = trim($_POST['soDienThoai'] ?? '');
    $noiDung = trim($_POST['noiDung'] ?? '');

    if (!empty($hoVaTen) && !empty($soDienThoai) && !empty($noiDung)) {
        try {
            // Lưu vào bảng lienhe trong CSDL
            $stmt = $pdo->prepare("INSERT INTO lienhe (hoVaTen, soDienThoai, noiDung) VALUES (?, ?, ?)");
            $stmt->execute([$hoVaTen, $soDienThoai, $noiDung]);
            $success_msg = "Cảm ơn bạn! Lời nhắn đã được gửi thành công. Đội ngũ DoCa sẽ liên hệ lại sớm nhất.";
        } catch (PDOException $e) {
            $error_msg = "Có lỗi hệ thống xảy ra, vui lòng thử lại sau.";
        }
    } else {
        $error_msg = "Vui lòng điền đầy đủ Họ tên, Số điện thoại và Nội dung.";
    }
}

$page_title = "DoCa - Liên hệ";
$page_css = "../assets/css/LienHe.css";  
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
          <span class="breadcrumb-item">Trang chủ</span>
          <span class="breadcrumb-separator">/</span>
          <span class="breadcrumb-item active">Liên hệ</span>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
          <h2 class="hero-title">Liên hệ & Hỗ trợ Khách hàng</h2>
          <p class="hero-subtitle">
            Chúng tôi luôn sẵn sàng lắng nghe và chăm sóc thú cưng của bạn. Đừng
            ngần ngại liên hệ nếu bạn cần bất kỳ sự hỗ trợ nào.
          </p>
        </section>

        <!-- Contact Forms -->
        <div class="contact-grid">
          <!-- Contact Form -->
          <div class="contact-form-card">
            <h3 class="card-title">Gửi lời nhắn</h3>
            
            <?php if($success_msg): ?>
                <div style="background: #ecfdf5; color: #059669; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; font-size: 14px;">
                    ✅ <?= $success_msg ?>
                </div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div style="background: #fef2f2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; font-size: 14px;">
                    ⚠️ <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form class="contact-form" method="POST" action="">
              <div class="form-row">
                <div class="form-field">
                  <label class="form-label">Họ và tên <span style="color:red">*</span></label>
                  <input type="text" name="hoVaTen" class="form-input" placeholder="Vd: Nguyễn Văn A" required />
                </div>
                <div class="form-field">
                  <label class="form-label">Số điện thoại <span style="color:red">*</span></label>
                  <input type="tel" name="soDienThoai" class="form-input" placeholder="Vd: 0912345678" required />
                </div>
              </div>
              <div class="form-field">
                <label class="form-label">Nội dung tin nhắn <span style="color:red">*</span></label>
                <textarea
                  name="noiDung"
                  class="form-textarea"
                  rows="5"
                  placeholder="Bạn cần DoCa hỗ trợ vấn đề gì?"
                  required
                ></textarea>
              </div>
              <button type="submit" class="btn-submit">
                <span>Gửi lời nhắn</span>
                <svg
                  class="btn-icon"
                  width="24"
                  height="28"
                  viewBox="0 0 24 28"
                  fill="none"
                >
                  <path
                    d="M3.26 6.22222V21.7778L21.7322 14L3.26 6.22222ZM5.20444 9.13889L16.7253 14L5.20444 18.8611V15.4583L11.0378 14L5.20444 12.5417V9.13889ZM5.20444 9.13889V14V18.8611V15.4583V12.5417V9.13889Z"
                    fill="white"
                  />
                </svg>
              </button>
            </form>
          </div>

          <!-- Contact Info -->
          <div class="contact-info-card">
            <h3 class="card-title">Thông tin liên hệ</h3>
            <div class="info-list">
              <div class="info-item">
                <div class="info-icon">
                  <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                    <path
                      d="M12.01 14C12.5447 14 13.0025 14.1904 13.3833 14.5712C13.7641 14.952 13.9544 15.4097 13.9544 15.9444C13.9544 16.4792 13.7641 16.9369 13.3833 17.3177C13.0025 17.6985 12.5447 17.8889 12.01 17.8889C11.4753 17.8889 11.0175 17.6985 10.6367 17.3177C10.2559 16.9369 10.0656 16.4792 10.0656 15.9444C10.0656 15.4097 10.2559 14.952 10.6367 14.5712C11.0175 14.1904 11.4753 14 12.01 14ZM12.01 6.85417C13.9869 8.66898 15.4533 10.3177 16.4093 11.8003C17.3653 13.283 17.8433 14.5995 17.8433 15.75C17.8433 17.5162 17.2803 18.9624 16.1541 20.0885C15.0279 21.2147 13.6466 21.7778 12.01 21.7778C10.3734 21.7778 8.99206 21.2147 7.8659 20.0885C6.73975 18.9624 6.17667 17.5162 6.17667 15.75C6.17667 14.5995 6.65468 13.283 7.61069 11.8003C8.56671 10.3177 10.0331 8.66898 12.01 6.85417ZM12.01 4.27778C9.4012 6.49769 7.45271 8.55961 6.16451 10.4635C4.87632 12.3675 4.23222 14.1296 4.23222 15.75C4.23222 18.1806 5.01405 20.1169 6.57771 21.559C8.14137 23.0012 9.95213 23.7222 12.01 23.7222C14.0679 23.7222 15.8786 23.0012 17.4423 21.559C19.0059 20.1169 19.7878 18.1806 19.7878 15.75C19.7878 14.1296 19.1437 12.3675 17.8555 10.4635C16.5673 8.55961 14.6188 6.49769 12.01 4.27778Z"
                      fill="#FF9800"
                    />
                  </svg>
                </div>
                <div class="info-content">
                  <h4 class="info-title">Địa chỉ cửa hàng</h4>
                  <p class="info-text">
                    123 Đường Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh, Việt Nam
                  </p>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                    <path
                      d="M19.7392 5.25C17.7137 5.25 15.7125 5.69155 13.7357 6.57465C11.7588 7.45775 9.96023 8.70949 8.33986 10.3299C6.71949 11.9502 5.46775 13.7488 4.58465 15.7257C3.70155 17.7025 3.26 19.7037 3.26 21.7292C3.26 22.0208 3.35722 22.2639 3.55167 22.4583C3.74611 22.6528 3.98917 22.75 4.28083 22.75H8.21833C8.44519 22.75 8.64773 22.673 8.82597 22.5191C9.00421 22.3652 9.10954 22.1829 9.14194 21.9722L9.77389 18.5694C9.8063 18.3102 9.79819 18.0914 9.74958 17.9132C9.70097 17.735 9.61185 17.581 9.48222 17.4514L7.12458 15.0694C7.44866 14.4699 7.8335 13.8906 8.2791 13.3316C8.7247 12.7726 9.21486 12.2338 9.74958 11.7153C10.2519 11.213 10.7785 10.7471 11.3294 10.3177C11.8804 9.88831 12.4637 9.49537 13.0794 9.13889L15.3642 11.4236C15.51 11.5694 15.7004 11.6788 15.9353 11.7517C16.1703 11.8247 16.4012 11.8449 16.6281 11.8125L19.9822 11.1319C20.2091 11.0671 20.3954 10.9497 20.5413 10.7795C20.6871 10.6094 20.76 10.419 20.76 10.2083V6.27083C20.76 5.97917 20.6628 5.73611 20.4683 5.54167C20.2739 5.34722 20.0308 5.25 19.7392 5.25Z"
                      fill="#FF9800"
                    />
                  </svg>
                </div>
                <div class="info-content">
                  <h4 class="info-title">Hotline tư vấn</h4>
                  <p class="info-text info-phone">1900 123 456</p>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                    <path
                      d="M4.23222 6.22222C3.6975 6.22222 3.23975 6.41262 2.85896 6.7934C2.47817 7.17419 2.28778 7.63194 2.28778 8.16667V19.8333C2.28778 20.3681 2.47817 20.8258 2.85896 21.2066C3.23975 21.5874 3.6975 21.7778 4.23222 21.7778H19.7878C20.3225 21.7778 20.7803 21.5874 21.161 21.2066C21.5418 20.8258 21.7322 20.3681 21.7322 19.8333V8.16667C21.7322 7.63194 21.5418 7.17419 21.161 6.7934C20.7803 6.41262 20.3225 6.22222 19.7878 6.22222H4.23222ZM12.01 13.0278L4.23222 17.8889V8.16667H19.7878V17.8889L12.01 13.0278ZM12.01 14.9722L19.7878 19.8333H4.23222L12.01 14.9722Z"
                      fill="#FF9800"
                    />
                  </svg>
                </div>
                <div class="info-content">
                  <h4 class="info-title">Email hỗ trợ</h4>
                  <p class="info-text">contact@premiumpetshop.vn</p>
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                    <path
                      d="M15.2183 9.43056L16.5794 10.7917L12.9822 14.3889V18.8611H11.0378V13.6111L15.2183 9.43056ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1651 6.22222 16.0002 6.97975 17.5152 8.49479C19.0303 10.0098 19.7878 11.8449 19.7878 14C19.7878 16.1551 19.0303 17.9902 17.5152 19.5052C16.0002 21.0203 14.1651 21.7778 12.01 21.7778C9.85491 21.7778 8.01984 21.0203 6.50479 19.5052C4.98975 17.9902 4.23222 16.1551 4.23222 14C4.23222 11.8449 4.98975 10.0098 6.50479 8.49479C8.01984 6.97975 9.85491 6.22222 12.01 6.22222Z"
                      fill="#FF9800"
                    />
                  </svg>
                </div>
                <div class="info-content">
                  <h4 class="info-title">Giờ mở cửa</h4>
                  <p class="info-text">08:00 - 21:00 (Thứ 2 - Chủ Nhật)</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Map Section -->
    <section class="map-section">
      <div class="map-container">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4615903258745!2d106.70011831531387!3d10.77605869230033!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4b3330bcc7%3A0x5b8e3a5b3f3c8a1f!2zMTIzIMSQxrDhu51uZyBOZ3V54buFbiBIdeG7hywgUXXhuq1uIDEsIFRow6BuaCBwaOG7kSBI4buTIENow60gTWluaCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1620000000000!5m2!1svi!2s"
          width="100%"
          height="450"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
        >
        </iframe>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer" role="contentinfo">
      <div class="footer__main">
        <div class="footer__brand">
          <div class="footer__logo-row">
            <img
              class="footer__logo-icon"
              src="../assets/images/TrangChu/Logho-white-version 1.png"
              alt=""
              width="48"
              height="48"
            />
            <span class="footer__logo-text">DoCa</span>
          </div>
          <p class="footer__brand-desc">
            Chuỗi cửa hàng thú cưng cao cấp hàng đầu Việt Nam. Chúng tôi mang
            lại sự an tâm tuyệt đối cho chủ nuôi.
          </p>
          <div class="social-icons">
            <a href="#" class="social-icon">
              <img
                src="../assets/icon/Footer/Icon-14.svg"
                alt="Facebook"
                width="20"
                height="20"
              />
            </a>
            <a href="#" class="social-icon">
              <img
                src="../assets/icon/Footer/Icon-1.svg"
                alt="Instagram"
                width="20"
                height="20"
              />
            </a>
            <a href="#" class="social-icon">
              <img
                src="../assets/icon/Footer/Icon-10.svg"
                alt="Youtube"
                width="20"
                height="20"
              />
            </a>
          </div>
        </div>

        <div class="footer__links-group">
          <h3 class="footer__links-title">Về chúng tôi</h3>
          <nav class="footer__links">
            <a href="/gioi-thieu" class="footer__link">Giới thiệu cửa hàng</a>
            <a href="/bac-si" class="footer__link">Đội ngũ bác sĩ</a>
            <a href="/tuyen-dung" class="footer__link">Tuyển dụng</a>
            <a href="/tin-tuc" class="footer__link">Tin tức & Blog</a>
          </nav>
        </div>
        <div class="footer__links-group">
          <h3 class="footer__links-title">Chính sách</h3>
          <nav class="footer__links">
            <a href="/bao-hanh" class="footer__link">Chính sách bảo hành</a>
            <a href="/van-chuyen" class="footer__link">Chính sách vận chuyển</a>
            <a href="/doi-tra" class="footer__link">Đổi trả & Hoàn tiền</a>
            <a href="/bao-mat" class="footer__link">Bảo mật thông tin</a>
          </nav>
        </div>
        <div class="footer__links-group">
          <h3 class="footer__links-title">Liên hệ</h3>
          <div class="footer__links">
            <div class="footer__contact-item">
              <img
                src="../assets/icon/Footer/Icon-4.svg "
                alt="Địa chỉ"
                width="16"
                height="16"
              />
              <span class="footer__contact-text"
                >123 Đường Thú Cưng, Quận 1, TP. Hồ Chí Minh</span
              >
            </div>
            <div class="footer__contact-item">
              <img
                src="../assets/icon/Footer/Icon.svg"
                alt="Địa chỉ"
                width="16"
                height="16"
              />
              <span class="footer__contact-text">1900 8888 (Tư vấn 24/7)</span>
            </div>
            <div class="footer__contact-item">
              <img
                src="../assets/icon/Footer/Icon (1).svg"
                alt="Địa chỉ"
                width="16"
                height="16"
              />
              <a
                href="mailto:contact@petshoppro.vn"
                class="footer__link footer__contact-text"
                >contact@petshoppro.vn</a
              >
            </div>
          </div>
        </div>
      </div>
      <div class="footer__bottom">
        <p class="footer__copyright">
          © 2024 Petshop Pro. All rights reserved. Designed with ❤️ for pets.
        </p>
      </div>
    </footer>
  </body>
</html>
