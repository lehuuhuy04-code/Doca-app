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

// 4. Kéo danh sách Chi tiết đơn hàng (Gộp cả Thú cưng và Sản phẩm)
$sqlDetails = "
    SELECT c.*, 
           COALESCE(s.tenSanPham, t.tenGiong) as tenHienThi,
           COALESCE(a.duongDanAnh, at.duongDanAnh) as anhHienThi,
           IF(c.maSanPham IS NOT NULL, 'Sản phẩm', 'Thú cưng') as loaiHang,
           s.sku as skuSP, t.sku as skuTC
    FROM chitietdonhang c
    LEFT JOIN sanpham s ON c.maSanPham = s.maSanPham
    LEFT JOIN anhsanpham a ON s.maSanPham = a.maSanPham AND a.laAnhChinh = 1
    LEFT JOIN thucung t ON c.maThuCung = t.maThuCung
    LEFT JOIN anhthucung at ON t.maThuCung = at.maThuCung AND at.laAnhChinh = 1
    WHERE c.maDonHang = ?
";
$stmtDetails = $pdo->prepare($sqlDetails);
$stmtDetails->execute([$maDonHang]);
$items = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);

// 5. Thuật toán xác định Timeline (Tiến trình)
$status = $order['trangThaiDonHang'];
$s1 = 'timeline-step-complete'; 
$s2 = in_array($status, ['Đang xử lý', 'Đang giao', 'Hoàn thành']) ? 'timeline-step-complete' : ($status == 'Chờ xác nhận' ? 'timeline-step-active' : '');
$s3 = in_array($status, ['Đang giao', 'Hoàn thành']) ? 'timeline-step-complete' : ($status == 'Đang xử lý' ? 'timeline-step-active' : '');
$s4 = ($status == 'Hoàn thành') ? 'timeline-step-complete' : ($status == 'Đang giao' ? 'timeline-step-active' : '');

// 6. Tính tiền Tạm tính
$tamTinh = $order['tongTien'] - $order['phiVanChuyen'] + $order['soTienGiam'];

$page_title = "Chi tiết đơn hàng #" . $order['maDonCode'];
$page_css = "../assets/css/DonHang.css";  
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    <style>
        /* Khóa hiệu ứng kéo trang */
        html, body { overscroll-behavior-y: none; margin: 0; padding: 0; }
    </style>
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
            <div class="search-box">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M21.7748 20.6875L16.9656 15.8793C18.3595 14.2058 19.0546 12.0594 18.9062 9.88649C18.7579 7.7136 17.7775 5.68155 16.1691 4.21306C14.5607 2.74457 12.448 1.9527 10.2707 2.00219C8.09327 2.05167 6.01878 2.9387 4.47874 4.47874C2.9387 6.01878 2.05167 8.09327 2.00219 10.2707C1.9527 12.448 2.74457 14.5607 4.21306 16.1691C5.68155 17.7775 7.7136 18.7579 9.88649 18.9062C12.0594 19.0546 14.2058 18.3595 15.8793 16.9656L20.6875 21.7748C20.7589 21.8462 20.8437 21.9028 20.937 21.9415C21.0302 21.9801 21.1302 22 21.2312 22C21.3321 22 21.4321 21.9801 21.5254 21.9415C21.6187 21.9028 21.7034 21.8462 21.7748 21.7748C21.8462 21.7034 21.9028 21.6187 21.9415 21.5254C21.9801 21.4321 22 21.3321 22 21.2312C22 21.1302 21.9801 21.0302 21.9415 20.937C21.9028 20.8437 21.8462 20.7589 21.7748 20.6875ZM3.55803 10.4736C3.55803 9.10583 3.96362 7.76878 4.72351 6.63151C5.4834 5.49425 6.56347 4.60787 7.82713 4.08444C9.09078 3.56102 10.4813 3.42407 11.8228 3.69091C13.1643 3.95775 14.3965 4.61639 15.3637 5.58355C16.3308 6.55071 16.9895 7.78295 17.2563 9.12444C17.5231 10.4659 17.3862 11.8564 16.8628 13.1201C16.3393 14.3837 15.453 15.4638 14.3157 16.2237C13.1784 16.9836 11.8414 17.3892 10.4736 17.3892C8.6401 17.3872 6.88228 16.6579 5.5858 15.3614C4.28932 14.0649 3.56006 12.3071 3.55803 10.4736Z" fill="#666666" />
              </svg>
              <span>Tìm kiếm</span>
            </div>
            <div class="icon-button">
              <img src="../assets/icon/Basket.svg" alt="" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z" fill="#FBC02D" />
              </svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
            <div class="content-wrapper">
              
              <div class="page-header">
                <div class="title-section">
                  <h1 class="page-title">Đơn hàng #<?= htmlspecialchars($order['maDonCode']) ?></h1>
                  <span class="status-badge" style="background: <?= $order['trangThaiDonHang'] == 'Đã hủy' ? '#fee2e2' : '#e0f2fe' ?>; color: <?= $order['trangThaiDonHang'] == 'Đã hủy' ? '#ef4444' : '#0ea5e9' ?>;">
                      <?= htmlspecialchars($order['trangThaiDonHang']) ?>
                  </span>
                </div>
                <div class="action-buttons">
                  <button class="btn btn-secondary" onclick="window.location.href='LichSuDonHang.php'">
                    <svg viewBox="0 0 20 24" fill="none"><path d="M6.52083 11.1667L11.1875 6.5L10 5.33333L3.33333 12L10 18.6667L11.1875 17.5L6.52083 12.8333H16.6667V11.1667H6.52083Z" fill="#0F172A" /></svg>
                    Quay lại
                  </button>
                  <button class="btn btn-secondary" onclick="window.print()">
                    <svg viewBox="0 0 20 24" fill="none"><path d="M7.5 11.5833H8.33333V13.25H9.16667C9.40278 13.25 9.6007 13.3299 9.76042 13.4896C9.92014 13.6493 10 13.8472 10 14.0833V14.9167C10 15.1528 9.92014 15.3507 9.76042 15.5104C9.6007 15.6701 9.40278 15.75 9.16667 15.75H7.5V11.5833ZM8.33333 14.0833V14.9167H9.16667V14.0833H8.33333ZM10.8333 11.5833H12.5C12.7361 11.5833 12.934 11.6632 13.0938 11.8229C13.2535 11.9826 13.3333 12.1806 13.3333 12.4167V14.9167C13.3333 15.1528 13.2535 15.3507 13.0938 15.5104C12.934 15.6701 12.7361 15.75 12.5 15.75H10.8333V11.5833ZM11.6667 12.4167V14.9167H12.5V12.4167H11.6667ZM14.1667 11.5833H15V13.25H15.8333V14.0833H15V14.9167H15.8333V15.75H14.1667V11.5833ZM6.66667 7C6.20833 7 5.81597 7.16319 5.48958 7.48958C5.16319 7.81597 5 8.20833 5 8.66667V18.6667C5 19.125 5.16319 19.5174 5.48958 19.8438C5.81597 20.1701 6.20833 20.3333 6.66667 20.3333H16.6667C17.125 20.3333 17.5174 20.1701 17.8438 19.8438C18.1701 19.5174 18.3333 19.125 18.3333 18.6667V8.66667C18.3333 8.20833 18.1701 7.81597 17.8438 7.48958C17.5174 7.16319 17.125 7 16.6667 7H6.66667ZM6.66667 8.66667H16.6667V18.6667H6.66667V8.66667ZM3.33333 3.66667C2.875 3.66667 2.48264 3.82986 2.15625 4.15625C1.82986 4.48264 1.66667 4.875 1.66667 5.33333V17H3.33333V5.33333H15V3.66667H3.33333Z" fill="#0F172A" /></svg>
                    Tải hóa đơn PDF
                  </button>
                </div>
              </div>

              <?php if($order['trangThaiDonHang'] != 'Đã hủy'): ?>
              <div class="order-timeline-card">
                <div class="timeline-container">
                  <div class="timeline-step <?= $s1 ?>">
                    <div class="step-icon"><svg viewBox="0 0 20 24" fill="none"><path d="M7.95833 7L3.20833 11.75L4.39583 12.9375L7.95833 9.375L15.6042 17.0208L16.7917 15.8333L7.95833 7Z" fill="white" /></svg></div>
                    <div class="step-line"></div>
                    <div class="step-info <?= $s1 == 'timeline-step-active' ? 'step-info-active' : '' ?>">
                      <div class="step-title">Đặt hàng thành công</div>
                      <div class="step-time"><?= date('H:i, d/m/Y', strtotime($order['ngayDat'])) ?></div>
                    </div>
                  </div>
                  <div class="timeline-step <?= $s2 ?>">
                    <div class="step-icon <?= $s2 == 'timeline-step-active' ? 'step-icon-active' : '' ?>"><svg viewBox="0 0 20 24" fill="none"><path d="M7.95833 7L3.20833 11.75L4.39583 12.9375L7.95833 9.375L15.6042 17.0208L16.7917 15.8333L7.95833 7Z" fill="white" /></svg></div>
                    <div class="step-line"></div>
                    <div class="step-info <?= $s2 == 'timeline-step-active' ? 'step-info-active' : '' ?>">
                      <div class="step-title">Đã xác nhận</div>
                    </div>
                  </div>
                  <div class="timeline-step <?= $s3 ?>">
                    <div class="step-icon <?= $s3 == 'timeline-step-active' ? 'step-icon-active' : '' ?>"><svg viewBox="0 0 20 24" fill="none"><path d="M7.95833 7L3.20833 11.75L4.39583 12.9375L7.95833 9.375L15.6042 17.0208L16.7917 15.8333L7.95833 7Z" fill="white" /></svg></div>
                    <div class="step-line"></div>
                    <div class="step-info <?= $s3 == 'timeline-step-active' ? 'step-info-active' : '' ?>">
                      <div class="step-title">Đang xử lý / Vận chuyển</div>
                    </div>
                  </div>
                  <div class="timeline-step <?= $s4 ?>">
                    <div class="step-icon <?= $s4 == 'timeline-step-active' ? 'step-icon-active' : '' ?>"><svg viewBox="0 0 20 24" fill="none"><path d="M7.95833 7L3.20833 11.75L4.39583 12.9375L7.95833 9.375L15.6042 17.0208L16.7917 15.8333L7.95833 7Z" fill="white" /></svg></div>
                    <div class="step-info <?= $s4 == 'timeline-step-active' ? 'step-info-active' : '' ?>">
                      <div class="step-title">Hoàn thành</div>
                      <?php if($order['trangThaiDonHang'] == 'Hoàn thành'): ?>
                          <div class="step-time">Đã nhận hàng</div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
              <?php else: ?>
                  <div class="card" style="padding: 20px; background: #fee2e2; border: 1px solid #fecaca; border-radius: 8px; color: #ef4444; margin-bottom: 24px; text-align: center;">
                      Đơn hàng này đã bị hủy.
                  </div>
              <?php endif; ?>

              <div class="shipping-info">
                <div class="info-row">
                  <span class="info-label">Đơn vị vận chuyển:</span>
                  <span class="info-value">DoCa Express</span>
                </div>
                <div class="info-divider"></div>
                <div class="info-row">
                  <span class="info-label">Mã vận đơn:</span>
                  <span class="info-value"><?= htmlspecialchars($order['maDonCode']) ?>-VN</span>
                  <button class="copy-btn" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($order['maDonCode']) ?>-VN'); alert('Đã chép!');">
                    <svg viewBox="0 0 18 22" fill="none"><path d="M6.75 6.5C6.3375 6.5 5.98437 6.64687 5.69062 6.94062C5.39687 7.23437 5.25 7.5875 5.25 8V17C5.25 17.4125 5.39687 17.7656 5.69062 18.0594C5.98437 18.3531 6.3375 18.5 6.75 18.5H13.5C13.9125 18.5 14.2656 18.3531 14.5594 18.0594C14.8531 17.7656 15 17.4125 15 17V8C15 7.5875 14.8531 7.23437 14.5594 6.94062C14.2656 6.64687 13.9125 6.5 13.5 6.5H6.75ZM6.75 8H13.5V17H6.75V8ZM3.75 3.5C3.3375 3.5 2.98437 3.64687 2.69062 3.94062C2.39687 4.23437 2.25 4.5875 2.25 5V15.5H3.75V5H12V3.5H3.75Z" fill="#0D9488"/></svg>
                  </button>
                </div>
              </div>

              <div class="products-section">
                <div class="section-content">
                  <h2 class="section-title">Danh sách sản phẩm (<?= count($items) ?>)</h2>

                  <div class="products-card">
                    <?php foreach($items as $index => $item): 
                        $anh = !empty($item['anhHienThi']) ? '../assets/images/' . $item['anhHienThi'] : '../assets/images/default.png';
                    ?>
                    <div class="product-item <?= $index > 0 ? 'product-item-border' : '' ?>">
                      <div class="product-image">
                        <div class="user-avatar" style="width: 94px; height: 94px; border-radius: 10%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #eee;">
                          <img src="<?= $anh ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover" />
                        </div>
                      </div>
                      <div class="product-details">
                        <div class="product-header">
                          <h3 class="product-name"><?= htmlspecialchars($item['tenHienThi']) ?></h3>
                          <span class="product-badge <?= $item['loaiHang'] == 'Thú cưng' ? 'product-badge-pet' : 'product-badge-product' ?>">
                              <?= $item['loaiHang'] ?>
                          </span>
                        </div>
                        <p class="product-desc">Mã: <?= htmlspecialchars($item['skuSP'] ?? $item['skuTC']) ?></p>
                        <div class="product-footer">
                          <span class="product-quantity">Số lượng: <?= $item['soLuong'] ?></span>
                          <span class="product-price"><?= number_format($item['donGia'] * $item['soLuong'], 0, ',', '.') ?>đ</span>
                        </div>
                      </div>
                    </div>
                    <?php endforeach; ?>
                  </div>

                  <div class="product-actions">
                    <button class="btn btn-primary" onclick="window.location.href='TheoDoiDonHang.php?id=<?= $maDonHang ?>'">
                      <svg viewBox="0 0 24.02 28" fill="none"><path d="M12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222H12.9822V15.6771C13.2739 15.4988 13.5088 15.2679 13.6871 14.9844C13.8653 14.7008 13.9544 14.3727 13.9544 14C13.9544 13.4653 13.7641 13.0075 13.3833 12.6267C13.0025 12.2459 12.5447 12.0556 12.01 12.0556C11.4753 12.0556 11.0175 12.2459 10.6367 12.6267C10.2559 13.0075 10.0656 13.4653 10.0656 14C10.0656 14.3727 10.1547 14.7049 10.3329 14.9965C10.5112 15.2882 10.7461 15.515 11.0378 15.6771V17.7674C10.1952 17.5405 9.49843 17.0828 8.9475 16.3941C8.39657 15.7054 8.12111 14.9074 8.12111 14C8.12111 12.9306 8.5019 12.015 9.26347 11.2535C10.025 10.4919 10.9406 10.1111 12.01 10.1111C13.0794 10.1111 13.995 10.4919 14.7565 11.2535C15.5181 12.015 15.8989 12.9306 15.8989 14C15.8989 14.5833 15.7814 15.1221 15.5465 15.6163C15.3115 16.1105 14.9915 16.544 14.5864 16.9167L15.9718 18.3021C16.5389 17.7674 16.9926 17.1314 17.3329 16.3941C17.6732 15.6568 17.8433 14.8588 17.8433 14C17.8433 12.3796 17.2762 11.0023 16.1419 9.86806C15.0077 8.7338 13.6304 8.16667 12.01 8.16667C10.3896 8.16667 9.01231 8.7338 7.87806 9.86806C6.7438 11.0023 6.17667 12.3796 6.17667 14C6.17667 15.4583 6.63847 16.7263 7.56208 17.8038C8.48569 18.8814 9.64426 19.5336 11.0378 19.7604V21.7292C9.10954 21.4861 7.49322 20.6354 6.18882 19.1771C4.88442 17.7188 4.23222 15.9931 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 15.1181 19.569 16.1632 19.1315 17.1354C18.694 18.1076 18.0945 18.9502 17.3329 19.6632L18.7183 21.0486C19.6419 20.1574 20.3752 19.1082 20.918 17.901C21.4608 16.6939 21.7322 15.3935 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778Z" fill="white"/></svg>
                      Theo dõi vận đơn
                    </button>
                    <button class="btn btn-secondary" onclick="window.location.href='LienHe.php'">
                      <svg viewBox="0 0 24.01 27.9883" fill="none"><path d="M12.01 14C12.5447 14 13.0025 14.1904 13.3833 14.5712C13.7641 14.952 13.9544 15.4097 13.9544 15.9444C13.9544 16.4792 13.7641 16.9369 13.3833 17.3177C13.0025 17.6985 12.5447 17.8889 12.01 17.8889C11.4753 17.8889 11.0175 17.6985 10.6367 17.3177C10.2559 16.9369 10.0656 16.4792 10.0656 15.9444C10.0656 15.4097 10.2559 14.952 10.6367 14.5712C11.0175 14.1904 11.4753 14 12.01 14Z" fill="#0F172A"/></svg>
                      Liên hệ hỗ trợ
                    </button>
                  </div>
                </div>

                <div class="receiver-info">
                  <div class="info-header">
                    <svg viewBox="0 0 20 24" fill="none"><path d="M10 12C10.4583 12 10.8507 12.1632 11.1771 12.4896C11.5035 12.816 11.6667 13.2083 11.6667 13.6667C11.6667 14.125 11.5035 14.5174 11.1771 14.8438C10.8507 15.1701 10.4583 15.3333 10 15.3333C9.54167 15.3333 9.14931 15.1701 8.82292 14.8438C8.49653 14.5174 8.33333 14.125 8.33333 13.6667C8.33333 13.2083 8.49653 12.816 8.82292 12.4896C9.14931 12.1632 9.54167 12 10 12ZM10 5.875C11.6944 7.43056 12.9514 8.84375 13.7708 10.1146C14.5903 11.3854 15 12.5139 15 13.5C15 15.0139 14.5174 16.2535 13.5521 17.2188C12.5868 18.184 11.4028 18.6667 10 18.6667C8.59722 18.6667 7.41319 18.184 6.44792 17.2188C5.48264 16.2535 5 15.0139 5 13.5C5 12.5139 5.40972 11.3854 6.22917 10.1146C7.04861 8.84375 8.30556 7.43056 10 5.875ZM10 3.66667C7.76389 5.56944 6.09375 7.33681 4.98958 8.96875C3.88542 10.6007 3.33333 12.1111 3.33333 13.5C3.33333 15.5833 4.00347 17.2431 5.34375 18.4792C6.68403 19.7153 8.23611 20.3333 10 20.3333C11.7639 20.3333 13.316 19.7153 14.6563 18.4792C15.9965 17.2431 16.6667 15.5833 16.6667 13.5C16.6667 12.1111 16.1146 10.6007 15.0104 8.96875C13.9062 7.33681 12.2361 5.56944 10 3.66667Z" fill="#0D9488"/></svg>
                    <h3>Thông tin nhận hàng</h3>
                  </div>
                  <div class="info-details">
                    <div class="info-line">
                      <span class="info-name"><?= htmlspecialchars($order['tenNguoiNhan']) ?></span>
                    </div>
                    <div class="info-line"><?= htmlspecialchars($order['sdtNhan']) ?></div>
                    <div class="info-line"><?= htmlspecialchars($order['diaChiNhan']) ?></div>
                  </div>
                  
                  <div class="payment-section">
                    <h4>Thanh toán</h4>
                    <div class="payment-row">
                      <span>Phương thức</span>
                      <span><?= htmlspecialchars($order['phuongThucThanhToan']) ?> (<?= $order['trangThaiThanhToan'] ?>)</span>
                    </div>
                    <div class="payment-row">
                      <span>Tạm tính</span>
                      <span><?= number_format($tamTinh, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="payment-row">
                      <span>Phí vận chuyển</span>
                      <span><?= number_format($order['phiVanChuyen'], 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="payment-row">
                      <span>Giảm giá (Điểm thưởng)</span>
                      <span class="discount">-<?= number_format($order['soTienGiam'], 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="payment-total">
                      <span>Tổng cộng</span>
                      <span class="total-price"><?= number_format($order['tongTien'], 0, ',', '.') ?>đ</span>
                    </div>
                  </div>
                </div>
              </div>
              
            </div> </div> </main>
    </div>
</body>
</html>