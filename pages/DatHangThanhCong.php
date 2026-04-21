<?php 
session_start();
require_once '../includes/db_connect.php'; 

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

// Bắt mã đơn hàng từ thanh địa chỉ (URL)
$orderCode = $_GET['code'] ?? '';

if (empty($orderCode)) {
    header("Location: ../index.php");
    exit();
}

// Lôi dữ liệu đơn hàng ra (Kiểm tra đúng mã người dùng để bảo mật)
$stmt = $pdo->prepare("SELECT maDonCode, ngayDat, trangThaiDonHang FROM donhang WHERE maDonCode = ? AND maNguoiDung = ?");
$stmt->execute([$orderCode, $_SESSION['maNguoiDung']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<script>alert('Đơn hàng không tồn tại hoặc bạn không có quyền xem!'); window.location.href='../index.php';</script>";
    exit();
}

$page_title = "Đặt hàng thành công - DoCa";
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
              <span class="detail-label">MÃ ĐƠN HÀNG</span>
              <div class="detail-value-wrap">
                <span class="detail-value">#<?= htmlspecialchars($order['maDonCode']) ?></span>
                <button type="button" class="copy-btn" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($order['maDonCode']) ?>'); alert('Đã chép mã đơn hàng: <?= htmlspecialchars($order['maDonCode']) ?>');">
                  <svg viewBox="0 0 16 16" fill="none">
                    <rect x="5" y="5" width="9" height="9" rx="1" stroke="#64748B" stroke-width="1.5" fill="none" />
                    <path d="M3 11V3C3 2.44772 3.44772 2 4 2H10" stroke="#64748B" stroke-width="1.5" stroke-linecap="round" />
                  </svg>
                </button>
              </div>
            </div>

            <div class="detail-row">
              <span class="detail-label">NGÀY ĐẶT</span>
              <span class="detail-value"><?= date('\N\g\à\y d \T\h\á\n\g m, Y', strtotime($order['ngayDat'])) ?></span>
            </div>

            <div class="detail-row">
              <span class="detail-label">TRẠNG THÁI</span>
              <span class="status-badge" style="display: flex; align-items: center; gap: 6px;">
                <span class="status-dot" style="background: #10b981; width: 8px; height: 8px; border-radius: 50%;"></span>
                <?= htmlspecialchars($order['trangThaiDonHang']) ?>
              </span>
            </div>
          </div>

          <div class="action-buttons" style="display: flex; gap: 12px; width: 100%;">
            <a href="LichSuDonHang.php" style="text-decoration: none; flex: 1;">
              <button class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; gap: 8px;">
                <svg viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                  <path d="M10 18C14.4183 18 18 14.4183 18 10C18 5.58172 14.4183 2 10 2C5.58172 2 2 5.58172 2 10C2 14.4183 5.58172 18 10 18Z" stroke="white" stroke-width="1.5" />
                  <path d="M10 6V10L13 13" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                Theo dõi đơn hàng
              </button>
            </a>
            
            <a href="CuaHangThuCung.php" style="text-decoration: none; flex: 1;">
              <button class="btn btn-secondary" style="width: 100%; display: flex; justify-content: center; gap: 8px;">
                <svg viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                  <path d="M9 2L7 7H13L11 2H9Z" stroke="currentColor" stroke-width="1.5" />
                  <path d="M6 7H14L15 17H5L6 7Z" stroke="currentColor" stroke-width="1.5" />
                </svg>
                Tiếp tục mua sắm
              </button>
            </a>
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
