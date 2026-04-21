<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
$idUser = $_SESSION['maNguoiDung'];

// 2. Bắt ID đơn hàng từ thanh URL
$maDonHang = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($maDonHang <= 0) {
    echo "<script>alert('Mã đơn hàng không hợp lệ!'); window.location.href='LichSuDonHang.php';</script>";
    exit();
}

// 3. Kéo thông tin Đơn hàng
$stmtOrder = $pdo->prepare("SELECT * FROM donhang WHERE maDonHang = ? AND maNguoiDung = ?");
$stmtOrder->execute([$maDonHang, $idUser]);
$order = $stmtOrder->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<script>alert('Không tìm thấy đơn hàng!'); window.location.href='LichSuDonHang.php';</script>";
    exit();
}

// 4. Thuật toán xác định Timeline tô màu động
$status = $order['trangThaiDonHang'];

$s1_class = ''; $s1_icon = ''; $s1_title = '';
$s2_class = ''; $s2_icon = ''; $s2_title = '';
$s3_class = ''; $s3_icon = ''; $s3_title = '';
$s4_class = ''; $s4_icon = ''; $s4_title = '';

if ($status == 'Hoàn thành') {
    $s1_class = 'completed'; $s2_class = 'completed'; $s3_class = 'completed'; $s4_class = 'completed';
    $s4_icon = 'active-bg'; $s4_title = 'active';
} elseif ($status == 'Đang giao') {
    $s1_class = 'completed'; $s2_class = 'completed'; $s3_class = 'active'; 
    $s3_icon = 'active-bg'; $s3_title = 'active';
} elseif ($status == 'Đang xử lý' || $status == 'Đã xác nhận') {
    $s1_class = 'completed'; $s2_class = 'active';
    $s2_icon = 'active-bg'; $s2_title = 'active';
} elseif ($status == 'Chờ xác nhận') {
    $s1_class = 'active';
    $s1_icon = 'active-bg'; $s1_title = 'active';
}

$page_title = "Theo dõi đơn hàng #" . $order['maDonCode'];
$page_css = "../assets/css/TheoDoiDonHang.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="<?= $page_css ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    <style> html, body { overscroll-behavior-y: none; margin: 0; padding: 0; } </style>
</head>
<body>
    <div class="app-container">
      
      <?php include '../includes/sidebar-profile.php'; ?>
      
      <main class="main-content">
        <header class="top-nav">
          <nav class="top-menu">
            <a href="../index.php" class="menu-item">Trang chủ</a>
            <a href="CuaHangThuCung.php" class="menu-item">Cửa hàng</a>
            <a href="DichVu.php" class="menu-item">Dịch vụ</a>
            <a href="SuKien.php" class="menu-item">Sự kiện</a>
            <a href="Blog.php" class="menu-item">Blog</a>
            <a href="LienHe.php" class="menu-item">Liên hệ</a>
          </nav>
          <div class="action-group">
            <div class="icon-button" onclick="window.location.href='GioHangCuaBan.php'" style="cursor:pointer;">
              <img src="../assets/icon/Basket.svg" alt="" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none"><path d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z" fill="#FBC02D"/></svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
          <div class="content-wrapper">
            
            <div class="breadcrumb-area">
              <img src="../assets/icon/TheoDoiDonHang/1.svg" alt="" />
              <span class="breadcrumb-text">Hành trình vận chuyển</span>
            </div>

            <div class="header-row">
              <div>
                <h1 class="page-title">Theo dõi hành trình đơn hàng</h1>
                <div class="order-meta">
                  Mã đơn hàng: <span class="order-code">#<?= htmlspecialchars($order['maDonCode']) ?></span> •
                  Ngày đặt: <?= date('d/m/Y', strtotime($order['ngayDat'])) ?>
                </div>
              </div>
              <div class="action-buttons">
                <button class="btn btn-outline" onclick="window.location.href='DonHang.php?id=<?= $maDonHang ?>'">
                  Quay lại chi tiết
                </button>
              </div>
            </div>

            <?php if($status == 'Đã hủy'): ?>
                <div class="card" style="padding: 20px; background: #fee2e2; border-color: #fecaca; color: #ef4444; margin-bottom: 24px; text-align: center; font-weight: bold;">
                    Đơn hàng này đã bị hủy.
                </div>
            <?php else: ?>
            <div class="dashboard-grid">
              
              <div class="left-column">
                <div class="tracking-card card">
                  <div class="tracking-header">
                    <svg viewBox="0 0 24 28" width="24" height="28"><path d="M7.14889 9.13889H9.09333V14H7.14889V9.13889ZM14.9267 9.13889H16.8711V18.8611H14.9267V9.13889ZM11.0378 9.13889H12.9822V12.0556H11.0378V9.13889ZM11.0378 14H12.9822V15.9444H11.0378V14ZM5.20444 5.25C4.66972 5.25 4.21197 5.44039 3.83118 5.82118C3.45039 6.20197 3.26 6.65972 3.26 7.19444V20.8056C3.26 21.3403 3.45039 21.798 3.83118 22.1788C4.21197 22.5596 4.66972 22.75 5.20444 22.75H18.8156C19.3503 22.75 19.808 22.5596 20.1888 22.1788C20.5696 21.798 20.76 21.3403 20.76 20.8056V7.19444C20.76 6.65972 20.5696 6.20197 20.1888 5.82118C19.808 5.44039 19.3503 5.25 18.8156 5.25H5.20444ZM5.20444 7.19444H18.8156V20.8056H5.20444V7.19444Z" fill="#FF9800"/></svg>
                    <span>Trạng thái hiện tại: <span class="tracking-status-text"><?= htmlspecialchars($status) ?></span></span>
                  </div>

                  <div class="timeline">
                    <div class="timeline-item <?= $s1_class ?>">
                      <div class="timeline-line"></div>
                      <div class="timeline-icon <?= $s1_icon ?>">
                        <img src="../assets/icon/TheoDoiDonHang/Icon-11.svg" alt="" style="filter: brightness(0) invert(1);" />
                      </div>
                      <div class="timeline-content">
                        <div class="timeline-row">
                          <div class="timeline-title <?= $s1_title ?>">Đã đặt đơn</div>
                          <div class="timeline-date"><?= date('H:i - d/m', strtotime($order['ngayDat'])) ?></div>
                        </div>
                        <div class="timeline-desc">Đơn hàng đã được tiếp nhận hệ thống.</div>
                      </div>
                    </div>

                    <div class="timeline-item <?= $s2_class ?>">
                      <div class="timeline-line"></div>
                      <div class="timeline-icon <?= $s2_icon ?>">
                        <img src="../assets/icon/TheoDoiDonHang/Icon-6.svg" alt="" style="filter: brightness(0) invert(1);" />
                      </div>
                      <div class="timeline-content">
                        <div class="timeline-row">
                          <div class="timeline-title <?= $s2_title ?>">Đang xử lý</div>
                        </div>
                        <div class="timeline-desc">Nhân viên kho đang soạn hàng, đóng gói.</div>
                      </div>
                    </div>

                    <div class="timeline-item <?= $s3_class ?>">
                      <div class="timeline-line"></div>
                      <div class="timeline-icon <?= $s3_icon ?>">
                        <img src="../assets/icon/TheoDoiDonHang/Icon-7.svg" alt="" style="filter: brightness(0) invert(1);" />
                      </div>
                      <div class="timeline-content">
                        <div class="timeline-row">
                          <div class="timeline-title <?= $s3_title ?>">Đang giao hàng</div>
                        </div>
                        <div class="timeline-desc">Shipper đang trên đường giao đến bạn.</div>
                      </div>
                    </div>

                    <div class="timeline-item <?= $s4_class ?>">
                      <div class="timeline-line"></div>
                      <div class="timeline-icon <?= $s4_icon ?>" style="<?= empty($s4_icon) ? 'background-color: #f1f5f9' : '' ?>">
                        <svg viewBox="0 0 24 24" width="20" height="20">
                          <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z" fill="<?= empty($s4_icon) ? '#94A3B8' : 'white' ?>"/>
                        </svg>
                      </div>
                      <div class="timeline-content">
                        <div class="timeline-row">
                          <div class="timeline-title <?= $s4_title ?>" style="<?= empty($s4_title) ? 'color: #94a3b8' : '' ?>">Hoàn thành</div>
                        </div>
                        <div class="timeline-desc">Giao hàng thành công.</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="payment-row">
                  <div class="payment-card">
                    <div class="payment-label">TỔNG THANH TOÁN</div>
                    <div class="payment-value"><?= number_format($order['tongTien'], 0, ',', '.') ?>đ</div>
                  </div>
                  <div class="payment-card">
                    <div class="payment-label">PHƯƠNG THỨC</div>
                    <div class="payment-method">
                      <svg viewBox="0 0 24 24" width="24" height="24"><path d="M21 4H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H3V12h18v6zm0-10H3V6h18v2z" fill="#FF9800"/></svg>
                      <?= htmlspecialchars($order['phuongThucThanhToan']) ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="right-column">
                <div class="info-card">
                  <div class="info-card-header">
                    <span class="info-title">Thông tin giao hàng</span>
                    <span class="status-badge"><?= mb_strtoupper($status, 'UTF-8') ?></span>
                  </div>
                  
                  <div class="info-row">
                    <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/></svg>
                    <span><?= htmlspecialchars($order['diaChiNhan']) ?></span>
                  </div>
                  <div class="info-row">
                    <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z" fill="currentColor"/></svg>
                    <span>SĐT: <?= htmlspecialchars($order['sdtNhan']) ?></span>
                  </div>
                  
                  <div class="contact-actions" style="margin-top: 20px;">
                    <button class="action-btn">
                      <svg viewBox="0 0 24 24" width="16" height="16"><path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-2.2 2.2a15.161 15.161 0 01-6.59-6.59l2.2-2.21c.28-.26.36-.65.25-1.01A11.36 11.36 0 018.59 3.96c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 15.44 15.44 0 0015.44 15.44c.55 0 1-.45 1-1v-3.55c0-.55-.45-1-1-1z" fill="currentColor"/></svg> Gọi hỗ trợ
                    </button>
                  </div>
                </div>

                <div class="insurance-card" style="margin-top: 24px;">
                  <div class="insurance-icon">
                    <svg viewBox="0 0 24 24" width="16" height="16"><path d="M12 2L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-3zm-2 16l-4-4 1.41-1.41L10 15.17l6.59-6.59L18 10l-8 8z" fill="white"/></svg>
                  </div>
                  <div class="insurance-text">
                    <h4>Gói bảo hiểm vận chuyển</h4>
                    <p>Đơn hàng của bạn đã được bảo hiểm 100% giá trị. Nếu có vấn đề phát sinh, vui lòng liên hệ ngay bộ phận hỗ trợ.</p>
                  </div>
                </div>
              </div>

            </div>
            <?php endif; ?>
          </div>
        </div>
      </main>
    </div>
</body>
</html>