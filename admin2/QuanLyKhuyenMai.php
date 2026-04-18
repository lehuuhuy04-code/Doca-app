<?php
// Gọi file kết nối cơ sở dữ liệu
require_once 'connect.php';

// Cài đặt múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete_promo'])) {
    $id_delete = (int)$_POST['maGiamGia'];
    if (isset($_POST['confirm_delete'])) {
        // Phải xóa khóa ngoại ở bảng liên kết trước khi xóa mã giảm giá
        $conn->query("DELETE FROM khuyenmai_sanpham WHERE maGiamGia = $id_delete");
        $conn->query("DELETE FROM khuyenmai_dichvu WHERE maGiamGia = $id_delete");
        
        $sql_del = "DELETE FROM magiamgia WHERE maGiamGia = $id_delete";
        if ($conn->query($sql_del) === TRUE) {
            echo "<script>alert('Đã xóa chương trình khuyến mãi thành công!'); window.location.href = 'QuanLyKhuyenMai.php';</script>";
            exit;
        } else {
            echo "<script>alert('Lỗi khi xóa: " . $conn->error . "');</script>";
        }
    }
}
$now = date('Y-m-d H:i:s'); // Giờ hiện tại để so sánh trạng thái

// 1. NHẬN CÁC THAM SỐ LỌC & PHÂN TRANG
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'tat_ca';
$loai = isset($_GET['loai']) ? $conn->real_escape_string($_GET['loai']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$total_rows = 0;
$total_pages = 1;

// 2. THỐNG KÊ CHUNG (KPI CARDS - Không bị ảnh hưởng bởi bộ lọc dưới)
// 2.1. Đang diễn ra: Kích hoạt + Còn hạn
$sql_active = "SELECT COUNT(*) as total_active FROM magiamgia WHERE trangThai = 'Kích hoạt' AND ngayBatDau <= '$now' AND ngayKetThuc >= '$now'";
$active_promos = $conn->query($sql_active)->fetch_assoc()['total_active'];

// 2.2. Tổng số khuyến mãi
$sql_uses = "SELECT SUM(soLuongDaDung) as total_uses FROM magiamgia";
$total_uses = $conn->query($sql_uses)->fetch_assoc()['total_uses'];
if (!$total_uses) $total_uses = 0;

// 2.4. Doanh thu đóng góp (Tổng tiền từ các đơn hàng có dùng mã giảm giá)
try {
    // Giả định bảng 'donhang' của em có cột 'maGiamGia' và 'tongTien'
    // Ta sẽ tính tổng doanh thu của những đơn đã giao thành công và có xài mã
    $sql_revenue = "SELECT SUM(tongTien) as total_rev FROM donhang WHERE maGiamGia IS NOT NULL AND trangThai = 'Hoàn thành'";
    $total_revenue = $conn->query($sql_revenue)->fetch_assoc()['total_rev'];
    if (!$total_revenue) $total_revenue = 0;
} catch (Exception $e) {
    // Đề phòng trường hợp bảng donhang chưa có dữ liệu hoặc chưa có cột này
    $total_revenue = 0; 
}

// 3. XÂY DỰNG CÂU LỆNH TÌM KIẾM & LỌC DỮ LIỆU
$where = " WHERE 1=1 ";

// Lọc theo Tab (Trạng thái thời gian thực)
if ($tab == 'dang_dien_ra') {
    $where .= " AND trangThai = 'Kích hoạt' AND ngayBatDau <= '$now' AND ngayKetThuc >= '$now' ";
} elseif ($tab == 'sap_toi') {
    $where .= " AND trangThai = 'Kích hoạt' AND ngayBatDau > '$now' ";
} elseif ($tab == 'tam_dung') {
    $where .= " AND (trangThai = 'Tạm dừng' OR ngayKetThuc < '$now') ";
}

// Lọc theo Loại khuyến mãi (Khớp với DB là 'Phần trăm' và 'Số tiền')
if ($loai != '') {
    $loai_safe = $conn->real_escape_string($loai);
    $where .= " AND loaiGiamGia = '$loai_safe' ";
}

// Lọc theo Từ khóa tìm kiếm
if ($search != '') {
    $where .= " AND (tenChuongTrinh LIKE '%$search%' OR maCode LIKE '%$search%') ";
}

// Lọc theo Sắp xếp (Khớp với Dropdown)
$order_by = " ORDER BY maGiamGia DESC "; // Mặc định: Mới nhất
if ($sort == 'oldest') $order_by = " ORDER BY maGiamGia ASC ";
elseif ($sort == 'value_desc') $order_by = " ORDER BY giaTriGiam DESC ";
elseif ($sort == 'ending_soon') $order_by = " ORDER BY ngayKetThuc ASC ";

// 4. TRUY VẤN DỮ LIỆU CUỐI CÙNG
try {
    $sql_count = "SELECT COUNT(*) as count FROM magiamgia $where";
    $total_rows = $conn->query($sql_count)->fetch_assoc()['count'];
    $total_pages = ceil($total_rows / $limit);

    $sql_data = "SELECT * FROM magiamgia $where $order_by LIMIT $limit OFFSET $offset";
    $result_promos = $conn->query($sql_data);
} catch (Exception $e) {
    $result_promos = false;
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Khuyến mãi - DoCa</title>
    <link rel="stylesheet" href="QuanLyKhuyenMai.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Top Header -->
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Quản lý khuyến mãi</h2>
            <div class="search-box">
              <svg class="search-icon" viewBox="0 0 24.01 27.9883" fill="none">
                <path
                  d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>
          <div class="header-right">
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M4.23222 7.19444V9.13889H6.17667V15.9444C6.17667 17.2894 6.58176 18.4844 7.39194 19.5295C8.20213 20.5747 9.25537 21.2593 10.5517 21.5833V22.2639C10.5517 22.669 10.6934 23.0133 10.977 23.2969C11.2606 23.5804 11.6049 23.7222 12.01 23.7222C12.4151 23.7222 12.7594 23.5804 13.043 23.2969C13.3266 23.0133 13.4683 22.669 13.4683 22.2639V21.5833C14.7646 21.2593 15.8179 20.5747 16.6281 19.5295C17.4382 18.4844 17.8433 17.2894 17.8433 15.9444V9.13889H19.7878V7.19444H4.23222ZM12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 9.13889H15.8989V15.9444C15.8989 17.0139 15.5181 17.9294 14.7565 18.691C13.995 19.4525 13.0794 19.8333 12.01 19.8333C10.9406 19.8333 10.025 19.4525 9.26347 18.691C8.5019 17.9294 8.12111 17.0139 8.12111 15.9444V9.13889Z"
                  fill="#475569"
                />
              </svg>
              <span class="notification-badge"></span>
            </button>
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M9.33639 4.27778L8.9475 7.38889C8.73685 7.46991 8.53836 7.56713 8.35201 7.68056C8.16567 7.79398 7.98338 7.91551 7.80514 8.04514L4.91278 6.82986L2.23917 11.4479L4.74264 13.3438C4.72644 13.4572 4.71833 13.5666 4.71833 13.6719C4.71833 13.7772 4.71833 13.8866 4.71833 14C4.71833 14.1134 4.71833 14.2228 4.71833 14.3281C4.71833 14.4334 4.72644 14.5428 4.74264 14.6563L2.23917 16.5521L4.91278 21.1701L7.80514 19.9549C7.98338 20.0845 8.16972 20.206 8.36417 20.3194C8.55861 20.4329 8.75306 20.5301 8.9475 20.6111L9.33639 23.7222H14.6836L15.0725 20.6111C15.2831 20.5301 15.4816 20.4329 15.668 20.3194C15.8543 20.206 16.0366 20.0845 16.2149 19.9549L19.1072 21.1701L21.7808 16.5521L19.2774 14.6563C19.2936 14.5428 19.3017 14.4334 19.3017 14.3281C19.3017 14.2228 19.3017 14.1134 19.3017 14C19.3017 13.8866 19.3017 13.7772 19.3017 13.6719C19.3017 13.5666 19.2855 13.4572 19.2531 13.3438L21.7565 11.4479L19.0829 6.82986L16.2149 8.04514C16.0366 7.91551 15.8503 7.79398 15.6558 7.68056C15.4614 7.56713 15.2669 7.46991 15.0725 7.38889L14.6836 4.27778H9.33639ZM11.0378 6.22222H12.9579L13.2982 8.79861C13.8005 8.92824 14.2664 9.11863 14.6958 9.36979C15.1252 9.62095 15.5181 9.92477 15.8746 10.2812L18.2808 9.28472L19.2288 10.9375L17.1385 12.5174C17.2195 12.7442 17.2762 12.9832 17.3086 13.2344C17.341 13.4855 17.3572 13.7407 17.3572 14C17.3572 14.2593 17.341 14.5145 17.3086 14.7656C17.2762 15.0168 17.2195 15.2558 17.1385 15.4826L19.2288 17.0625L18.2808 18.7153L15.8746 17.6944C15.5181 18.0671 15.1252 18.3791 14.6958 18.6302C14.2664 18.8814 13.8005 19.0718 13.2982 19.2014L12.9822 21.7778H11.0621L10.7218 19.2014C10.2195 19.0718 9.75363 18.8814 9.32424 18.6302C8.89484 18.3791 8.5019 18.0752 8.14542 17.7188L5.73917 18.7153L4.79125 17.0625L6.88153 15.5069C6.80051 15.2639 6.7438 15.0208 6.71139 14.7778C6.67898 14.5347 6.66278 14.2755 6.66278 14C6.66278 13.7407 6.67898 13.4896 6.71139 13.2465C6.7438 13.0035 6.80051 12.7604 6.88153 12.5174L4.79125 10.9375L5.73917 9.28472L8.14542 10.3056C8.5019 9.93287 8.89484 9.62095 9.32424 9.36979C9.75363 9.11863 10.2195 8.92824 10.7218 8.79861L11.0378 6.22222ZM12.0586 10.5972C12.9984 10.5972 13.8005 10.9294 14.4649 11.5938C15.1292 12.2581 15.4614 13.0602 15.4614 14C15.4614 14.9398 15.1292 15.7419 14.4649 16.4063C13.8005 17.0706 12.9984 17.4028 12.0586 17.4028C11.1026 17.4028 10.2965 17.0706 9.64021 16.4063C8.98396 15.7419 8.65583 14.9398 8.65583 14C8.65583 13.0602 8.98396 12.2581 9.64021 11.5938C10.2965 10.9294 11.1026 10.5972 12.0586 10.5972Z"
                  fill="#475569"
                />
              </svg>
            </button>
          </div>
        </header>

        <!-- Content -->
        <div class="content-wrapper">
          <!-- Page Header -->
          <div class="page-header">
            <div class="page-header-content">
              <h1 class="page-title">Quản lý Khuyến mãi</h1>
              <p class="page-subtitle">
                Quản lý các chương trình ưu đãi, voucher và combo giảm giá
              </p>
            </div>
            <button class="btn-primary">
              <svg viewBox="0 0 18 22" fill="none">
                <path
                  d="M8.25 10.25H3.75V11.75H8.25V16.25H9.75V11.75H14.25V10.25H9.75V5.75H8.25V10.25Z"
                  fill="white"
                />
              </svg>
              <a
                href="TaoKhuyenMai.php"
                style="color: white; text-decoration: none"
                ><span>Tạo khuyến mãi mới</span></a
              >
            </button>
          </div>

          <!-- Stats Cards -->
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">Đang hoạt động</span>
                <div class="stat-icon green">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M11.2107 3.72917C11.3482 3.86667 11.4245 4.05208 11.4245 4.24479C11.4245 4.4375 11.3482 4.62292 11.2107 4.76042L5.00375 10.9674C4.86625 11.1049 4.68083 11.1811 4.48813 11.1811C4.29542 11.1811 4.11 11.1049 3.9725 10.9674L1.04417 8.03906C0.913016 7.90063 0.841406 7.71702 0.843506 7.52688C0.845606 7.33674 0.921262 7.15479 1.05552 7.01986C1.18979 6.88494 1.37143 6.80844 1.56157 6.80555C1.75171 6.80267 1.9357 6.87364 2.07458 7.00448L4.48813 9.42094L10.1796 3.72917C10.3171 3.59167 10.5025 3.51543 10.6952 3.51543C10.8879 3.51543 11.0733 3.59167 11.2107 3.72917Z"
                      fill="#10B981"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number"><?php echo $active_promos; ?></span>
                <span class="stat-unit">chương trình</span>
              </div>
              <div class="stat-change positive">
                <span>+5%</span>
                <span class="stat-change-label">so với tháng trước</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">Lượt sử dụng</span>
                <div class="stat-icon blue">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M7.00833 15.6667C5.94306 15.6667 4.94167 15.4646 4.00417 15.0604C3.06667 14.6562 2.25 14.1187 1.55417 13.4479C0.858333 12.7771 0.305556 11.9812 0.895833 11.0604C0.486111 10.1396 0.28125 9.16667 0.28125 8.14583C0.28125 7.125 0.486111 6.15208 0.895833 5.22917C1.30556 4.30625 1.86111 3.51042 2.5625 2.84167C3.26389 2.17292 4.07986 1.65278 5.01042 1.28125C5.94097 0.909722 6.92708 0.723958 7.96875 0.723958C9.01042 0.723958 9.99653 0.909722 10.9271 1.28125C11.8576 1.65278 12.6736 2.17292 13.375 2.84167C14.0764 3.51042 14.6319 4.30625 15.0417 5.22917C15.4514 6.15208 15.6562 7.125 15.6562 8.14583C15.6562 9.16667 15.4514 10.1396 15.0417 11.0604C14.6319 11.9812 14.0764 12.7771 13.375 13.4479C12.6736 14.1187 11.8576 14.6562 10.9271 15.0604C9.99653 15.4646 9.01042 15.6667 7.96875 15.6667Z"
                      fill="#1D4ED8"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number"><?php echo number_format($total_uses, 0, ',', '.'); ?></span>
                <span class="stat-unit">lần</span>
              </div>
              <div class="stat-change negative">
                <span>-2%</span>
                <span class="stat-change-label">so với tháng trước</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">Doanh thu đóng góp</span>
                <div class="stat-icon orange">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M7.00833 15.6667C5.94306 15.6667 4.94167 15.4646 4.00417 15.0604C3.06667 14.6562 2.25 14.1187 1.55417 13.4479C0.858333 12.7771 0.305556 11.9812 0.895833 11.0604C0.486111 10.1396 0.28125 9.16667 0.28125 8.14583C0.28125 7.125 0.486111 6.15208 0.895833 5.22917C1.30556 4.30625 1.86111 3.51042 2.5625 2.84167C3.26389 2.17292 4.07986 1.65278 5.01042 1.28125C5.94097 0.909722 6.92708 0.723958 7.96875 0.723958C9.01042 0.723958 9.99653 0.909722 10.9271 1.28125C11.8576 1.65278 12.6736 2.17292 13.375 2.84167C14.0764 3.51042 14.6319 4.30625 15.0417 5.22917C15.4514 6.15208 15.6562 7.125 15.6562 8.14583C15.6562 9.16667 15.4514 10.1396 15.0417 11.0604C14.6319 11.9812 14.0764 12.7771 13.375 13.4479C12.6736 14.1187 11.8576 14.6562 10.9271 15.0604C9.99653 15.4646 9.01042 15.6667 7.96875 15.6667Z"
                      fill="#FA8100"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number"><?php echo number_format($total_revenue, 0, ',', '.'); ?> ₫</span>
              </div>
              <div class="stat-change positive">
                <span>+12%</span>
                <span class="stat-change-label">ROI từ khuyến mãi</span>
              </div>
            </div>
          </div>

          <!-- Filters -->
          <form action="" method="GET" id="filterForm" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
              
              <div style="position: relative; flex: 1; max-width: 450px;">
                <svg viewBox="0 0 24 28" fill="none" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%) rotate(90deg); transform-origin: center; width: 16px; pointer-events: none;">
                  <path d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z" fill="#94A3B8"/>
                </svg>
                <input 
                  type="text" 
                  name="search" 
                  value="<?php echo htmlspecialchars($search); ?>" 
                  placeholder="Tìm kiếm mã voucher, tên chương trình..." 
                  style="width: 100%; box-sizing: border-box; padding: 11px 15px 11px 40px; border: 1px solid #E2E8F0; border-radius: 8px; font-family: inherit; font-size: 14px; outline: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05);" 
                  onkeypress="if(event.keyCode == 13) { document.getElementById('page_input').value=1; this.form.submit(); }" 
                />
              </div>

              <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                <input type="hidden" name="page" id="page_input" value="<?php echo $page; ?>">
                
                <select name="loai" onchange="document.getElementById('page_input').value=1; this.form.submit()" style="padding: 11px 14px; border: 1px solid #E2E8F0; background-color: #fff; border-radius: 8px; color: #475569; font-weight: 500; font-family: inherit; font-size: 14px; outline: none; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05); min-width: 180px;">
                  <option value="">Bộ lọc: Tất cả</option>
                  <option value="Phần trăm" <?php echo $loai == 'Phần trăm' ? 'selected' : ''; ?>>Loại: Giảm phần trăm</option>
                  <option value="Số tiền" <?php echo $loai == 'Số tiền' ? 'selected' : ''; ?>>Loại: Giảm số tiền</option>
                </select>

                <select name="sort" onchange="document.getElementById('page_input').value=1; this.form.submit()" style="padding: 11px 14px; border: 1px solid #E2E8F0; background-color: #fff; border-radius: 8px; color: #475569; font-weight: 500; font-family: inherit; font-size: 14px; outline: none; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05); min-width: 180px;">
                  <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Sắp xếp: Mới nhất</option>
                  <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Sắp xếp: Cũ nhất</option>
                  <option value="value_desc" <?php echo $sort == 'value_desc' ? 'selected' : ''; ?>>Mức giảm: Cao đến thấp</option>
                  <option value="ending_soon" <?php echo $sort == 'ending_soon' ? 'selected' : ''; ?>>Hạn dùng: Sắp hết</option>
                </select>

                <?php if($search != '' || $loai != '' || $sort != 'newest'): ?>
                    <a href="QuanLyKhuyenMai.php?tab=<?php echo $tab; ?>" style="color: #EF4444; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; white-space: nowrap; margin-left: 4px; transition: 0.2s;">
                       ✕ Bỏ lọc
                    </a>
                <?php endif; ?>
              </div>
            </div>

            <div style="display: flex; gap: 24px; border-bottom: 1px solid #E2E8F0; margin-bottom: 24px; padding-bottom: 2px;">
              <?php 
                $current_params = "";
                if($search != '') $current_params .= "&search=".urlencode($search);
                if($loai != '') $current_params .= "&loai=".urlencode($loai);
                if($sort != 'newest') $current_params .= "&sort=".urlencode($sort);
              ?>
              <a href="?tab=tat_ca<?php echo $current_params; ?>" style="text-decoration: none; padding-bottom: 10px; color: <?php echo $tab == 'tat_ca' ? '#F59E0B' : '#64748B'; ?>; font-weight: <?php echo $tab == 'tat_ca' ? '600' : '500'; ?>; border-bottom: <?php echo $tab == 'tat_ca' ? '2px solid #F59E0B' : '2px solid transparent'; ?>; font-size: 15px; transition: 0.2s;">Tất cả</a>
              
              <a href="?tab=dang_dien_ra<?php echo $current_params; ?>" style="text-decoration: none; padding-bottom: 10px; color: <?php echo $tab == 'dang_dien_ra' ? '#F59E0B' : '#64748B'; ?>; font-weight: <?php echo $tab == 'dang_dien_ra' ? '600' : '500'; ?>; border-bottom: <?php echo $tab == 'dang_dien_ra' ? '2px solid #F59E0B' : '2px solid transparent'; ?>; font-size: 15px; transition: 0.2s;">Đang diễn ra</a>
              
              <a href="?tab=sap_toi<?php echo $current_params; ?>" style="text-decoration: none; padding-bottom: 10px; color: <?php echo $tab == 'sap_toi' ? '#F59E0B' : '#64748B'; ?>; font-weight: <?php echo $tab == 'sap_toi' ? '600' : '500'; ?>; border-bottom: <?php echo $tab == 'sap_toi' ? '2px solid #F59E0B' : '2px solid transparent'; ?>; font-size: 15px; transition: 0.2s;">Sắp diễn ra</a>
              
              <a href="?tab=tam_dung<?php echo $current_params; ?>" style="text-decoration: none; padding-bottom: 10px; color: <?php echo $tab == 'tam_dung' ? '#F59E0B' : '#64748B'; ?>; font-weight: <?php echo $tab == 'tam_dung' ? '600' : '500'; ?>; border-bottom: <?php echo $tab == 'tam_dung' ? '2px solid #F59E0B' : '2px solid transparent'; ?>; font-size: 15px; transition: 0.2s;">Tạm dừng / Kết thúc</a>
            </div>
          </form>
         

          <!-- Table -->
          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>TÊN CHƯƠNG TRÌNH & MÃ</th>
                  <th>LOẠI</th>
                  <th>GIÁ TRỊ</th>
                  <th>ÁP DỤNG CHO</th>
                  <th>THỜI GIAN</th>
                  <th>TRẠNG THÁI</th>
                  <th>THAO TÁC</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($result_promos && $result_promos->num_rows > 0): ?>
                    <?php while($row = $result_promos->fetch_assoc()): 
                        
                        // 1. Xử lý Ngày và Trạng Thái
                        $bd = strtotime($row['ngayBatDau']);
                        $kt = strtotime($row['ngayKetThuc']);
                        $hientai = time();
                        
                        $statusText = "Đang diễn ra";
                        $statusClass = "status-active";
                        
                        if ($row['trangThai'] == 'Tạm dừng') {
                            $statusText = "Tạm dừng";
                            $statusClass = "status-ended";
                        } elseif ($hientai > $kt) {
                            $statusText = "Đã kết thúc";
                            $statusClass = "status-ended";
                        } elseif ($hientai < $bd) {
                            $statusText = "Sắp diễn ra";
                            $statusClass = "status-upcoming";
                        }

                        // 2. Định dạng loại giảm giá
                        if ($row['loaiGiamGia'] == 'Phần trăm') {
                            $giaTri = (float)$row['giaTriGiam'] . '%';
                        } else {
                            $giaTri = number_format($row['giaTriGiam'], 0, ',', '.') . 'đ';
                        }

                        // 3. Tính phần trăm Progress Bar
                        $soLuongToiDa = (int)$row['soLuongToiDa'];
                        $soLuongDaDung = (int)$row['soLuongDaDung'];
                        $phantram = 0;
                        if ($soLuongToiDa > 0) {
                            $phantram = round(($soLuongDaDung / $soLuongToiDa) * 100);
                        }
                    ?>
                    <tr>
                      <td style="padding: 16px;">
                        <div class="promo-info" style="display: flex; gap: 12px; align-items: center;">
                          <div class="promo-icon" style="width: 40px; height: 40px; background: #fff7ed; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.41l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.36-.36.58-.86.58-1.41 0-.55-.22-1.05-.58-1.41zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z" fill="#FF9800"/></svg>
                          </div>
                          <div class="promo-details" style="display: flex; flex-direction: column;">
                            <span class="promo-name" style="font-weight: 700; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['tenChuongTrinh']) ?></span>
                            <span style="font-size: 12px; color: #64748b; margin-top: 4px; cursor: pointer; display: flex; align-items: center; gap: 4px;" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($row['maCode']) ?>'); alert('Đã copy mã: <?= htmlspecialchars($row['maCode']) ?>');">
                              Mã: <strong style="color: #ff9800; background: #f0f9ff; padding: 2px 6px; border-radius: 4px;"><?= htmlspecialchars($row['maCode']) ?></strong> 
                              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                            </span>
                          </div>
                        </div>
                      </td>
                      
                      <td style="color: #475569; font-weight: 500; font-size: 14px;"><?= htmlspecialchars($row['loaiGiamGia']) ?></td>
                      
                      <td class="discount-value" style="font-weight: 800; color: #ef4444; font-size: 15px;"><?= $giaTri ?></td>
                      
                      <td style="color: #475569; font-size: 13px;"><?= htmlspecialchars($row['phamViApDung']) ?></td>
                      
                      <td class="date-col" style="font-size: 13px; color: #475569;">
                        <div><?= date('d/m/Y', $bd) ?></div>
                        <div style="color: #94a3b8;">đến <?= date('d/m/Y', $kt) ?></div>
                      </td>
                      
                      <td>
                        <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                      </td>
                      
                      <td class="actions-col" style="padding: 16px;">
                        <div class="action-buttons" style="display: flex; gap: 10px;">
                          <a href="SuaKhuyenMai.php?id=<?= $row['maGiamGia'] ?>" style="text-decoration:none; display:flex; align-items:center;">
                            <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#0ea5e9" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#0ea5e9"/></svg>
                          </a>
                          
                          <button style="border:none; background:none; cursor:pointer;" 
                                  onclick="openViewPromoModal(<?= $row['maGiamGia'] ?>, '<?= htmlspecialchars(addslashes($row['tenChuongTrinh'])) ?>', '<?= htmlspecialchars($row['maCode']) ?>', '<?= htmlspecialchars($row['loaiGiamGia']) ?>', '<?= $giaTri ?>', '<?= htmlspecialchars($row['phamViApDung']) ?>', '<?= date('d/m/Y', $bd) ?>', '<?= date('d/m/Y', $kt) ?>', '<?= htmlspecialchars(addslashes($row['moTa'] ?? '')) ?>', <?= $row['gioiHanMotKhach'] ?>, '<?= $statusText ?>', <?= $soLuongDaDung ?>, '<?= htmlspecialchars($soLuongToiDa > 0 ? $soLuongToiDa : 'Không giới hạn') ?>')">
                            <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                          </button>
                          
                          <button style="border:none; background:none; cursor:pointer;" 
                                  onclick="openDeletePromoModal(<?= $row['maGiamGia'] ?>, '<?= htmlspecialchars(addslashes($row['tenChuongTrinh'])) ?>', '<?= htmlspecialchars($row['maCode']) ?>')">
                            <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 22px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center; padding: 40px; color: #64748B;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 48px; height: 48px; color: #cbd5e1; margin-bottom: 12px;"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <p style="font-weight: 600; font-size: 16px; margin: 0;">Không tìm thấy kết quả nào</p>
                        <p style="font-size: 13px; margin-top: 4px;">Vui lòng thử lại với từ khóa khác.</p>
                    </td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <?php
            $start_item = ($total_rows > 0) ? $offset + 1 : 0;
            $end_item = min($offset + $limit, $total_rows);
          ?>
          <div class="pagination">
            <div class="pagination-info">
              Hiển thị <?= $start_item ?> - <?= $end_item ?> của <?= $total_rows ?> chương trình
            </div>
            
            <div class="pagination-controls" style="display: flex; gap: 6px;">
              <a href="?page=<?= max(1, $page-1) ?>&tab=<?= $tab ?>&search=<?= urlencode($search) ?>&loai=<?= urlencode($loai) ?>&sort=<?= $sort ?>" class="pagination-btn" <?= ($page <= 1) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&lt;</a>
              
              <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>&tab=<?= $tab ?>&search=<?= urlencode($search) ?>&loai=<?= urlencode($loai) ?>&sort=<?= $sort ?>" class="pagination-btn <?= ($page == $i) ? 'active' : '' ?>" style="text-decoration:none; display:flex; align-items:center; justify-content:center;"><?= $i ?></a>
              <?php endfor; ?>
              
              <a href="?page=<?= min($total_pages, $page+1) ?>&tab=<?= $tab ?>&search=<?= urlencode($search) ?>&loai=<?= urlencode($loai) ?>&sort=<?= $sort ?>" class="pagination-btn" <?= ($page >= $total_pages) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&gt;</a>
            </div>
          </div>
        </div>
      </main>
    </div>
    <style>
        .del-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .del-overlay.show { opacity: 1; visibility: visible; }
        .del-modal { background: white; width: 420px; border-radius: 16px; padding: 24px; text-align: center; transform: scale(0.95); transition: transform 0.3s; font-family: 'Inter', sans-serif;}
        .del-overlay.show .del-modal { transform: scale(1); }
        .del-confirm-box { display: flex; align-items: center; gap: 10px; background: #f8fafc; padding: 12px; border-radius: 8px; margin: 20px 0; cursor: pointer; text-align: left; }
        .btn-del-submit { background: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; width: 100%; transition: 0.2s;}
        .btn-del-submit:hover { background: #dc2626; }
        .btn-del-submit:disabled { background: #fca5a5; cursor: not-allowed; }
    </style>

    <div id="deletePromoModal" class="del-overlay">
        <div class="del-modal">
            <div style="width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"/></svg>
            </div>
            <h2 style="margin-bottom:10px; font-weight: 800; font-size: 18px; color: #0f172a;">Xóa Khuyến Mãi</h2>
            <p style="color:#64748b; font-size: 14px;">Bạn sắp xóa vĩnh viễn chương trình: <br><strong id="del_pm_name" style="color: #0f172a; font-size: 15px;"></strong></p>
            <p style="font-size: 13px; color: #ef4444; margin-top: 4px;">Mã Voucher: <strong id="del_pm_code"></strong></p>
            
            <form action="" method="POST">
                <input type="hidden" name="action_delete_promo" value="1">
                <input type="hidden" name="maGiamGia" id="del_pm_input_id" value="">
                
                <label class="del-confirm-box">
                    <input type="checkbox" id="del_pm_check" name="confirm_delete" onchange="document.getElementById('del_pm_submit').disabled = !this.checked" style="width: 18px; height: 18px; accent-color: #ef4444;">
                    <span style="font-size:13px; font-weight:600; color: #334155;">Tôi xác nhận muốn xóa vĩnh viễn</span>
                </label>
                
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeDeletePromoModal()" style="flex:1; padding:10px; border-radius:8px; border:1px solid #cbd5e1; background: #fff; cursor:pointer; font-weight: 700; color: #475569;">Hủy bỏ</button>
                    <button type="submit" id="del_pm_submit" class="btn-del-submit" disabled>Xóa vĩnh viễn</button>
                </div>
            </form>
        </div>
    </div>

    <div id="viewPromoModal" class="del-overlay">
        <div class="del-modal" style="width: 550px; padding: 0; text-align: left; transform: scale(0.95); max-height: 90vh; display: flex; flex-direction: column;">
            
            <div style="position: relative; padding: 24px; background: linear-gradient(135deg, #f59e0b, #ea580c); flex-shrink: 0; border-radius: 16px 16px 0 0;">
                <button onclick="closeViewPromoModal()" style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.2); color: #fff; border: none; border-radius: 50%; width: 32px; height: 32px; cursor: pointer; font-weight: bold; transition: 0.2s; display: flex; align-items: center; justify-content: center;">✕</button>
                
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div style="width: 56px; height: 56px; background: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px;"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.41l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.36-.36.58-.86.58-1.41 0-.55-.22-1.05-.58-1.41zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z" fill="#f59e0b"/></svg>
                    </div>
                    <div>
                        <span style="background: rgba(255,255,255,0.2); color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;" id="view_pm_id"></span>
                        <h2 id="view_pm_ten" style="font-size: 20px; font-weight: 800; color: #fff; margin: 4px 0 0 0;"></h2>
                    </div>
                </div>
            </div>

            <div style="padding: 24px; overflow-y: auto; flex: 1;">
                
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; border-bottom: 1px dashed #e2e8f0; padding-bottom: 16px;">
                    <div>
                        <div style="font-size: 13px; color: #64748b; margin-bottom: 4px; font-weight: 600;">MÃ VOUCHER:</div>
                        <div id="view_pm_code" style="font-size: 24px; font-weight: 800; color: #0ea5e9; font-family: monospace; background: #f0f9ff; padding: 4px 12px; border-radius: 8px; border: 2px dashed #bae6fd; display: inline-block;"></div>
                    </div>
                    <div style="text-align: right;">
                        <div id="view_pm_loai" style="font-size: 12px; font-weight: 700; color: #f59e0b; background: #fef3c7; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 4px;"></div>
                        <div id="view_pm_giatri" style="font-size: 24px; font-weight: 800; color: #ef4444;"></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #f1f5f9;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Phạm vi áp dụng</span>
                        <div id="view_pm_phamvi" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #f1f5f9;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Trạng thái</span>
                        <div id="view_pm_trangthai" style="font-size: 14px; font-weight: 700; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #f1f5f9;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Lượt dùng</span>
                        <div id="view_pm_luotdung" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #f1f5f9;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Thời hạn</span>
                        <div id="view_pm_thoihan" style="font-size: 13px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                </div>
                
                <div>
                    <strong style="color: #0f172a; font-size: 14px;">Mô tả & Điều kiện:</strong>
                    <div id="view_pm_mota" style="font-size: 13px; color: #475569; line-height: 1.6; margin-top: 6px; background: #fff; border: 1px solid #e2e8f0; padding: 12px; border-radius: 8px;"></div>
                </div>
                
                <div id="view_pm_warning" style="display: none; margin-top: 12px; font-size: 13px; color: #dc2626; font-weight: 600; background: #fef2f2; padding: 10px; border-radius: 8px; border: 1px dashed #fca5a5;">
                    * Giới hạn: Mỗi khách hàng chỉ được sử dụng mã này 1 lần duy nhất.
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal Xóa
        function openDeletePromoModal(id, name, code) {
            document.getElementById('del_pm_input_id').value = id;
            document.getElementById('del_pm_name').innerText = name;
            document.getElementById('del_pm_code').innerText = code;
            
            document.getElementById('del_pm_check').checked = false;
            document.getElementById('del_pm_submit').disabled = true;
            document.getElementById('deletePromoModal').classList.add('show');
        }
        function closeDeletePromoModal() {
            document.getElementById('deletePromoModal').classList.remove('show');
        }

        // Modal Xem Chi Tiết
        function openViewPromoModal(id, ten, code, loai, giaTri, phamVi, bd, kt, moTa, gioiHan, status, daDung, toiDa) {
            document.getElementById('view_pm_id').innerText = "Mã nội bộ: #" + id;
            document.getElementById('view_pm_ten').innerText = ten;
            document.getElementById('view_pm_code').innerText = code;
            document.getElementById('view_pm_loai').innerText = loai.toUpperCase();
            document.getElementById('view_pm_giatri').innerText = giaTri;
            document.getElementById('view_pm_phamvi').innerText = phamVi;
            document.getElementById('view_pm_thoihan').innerText = bd + " - " + kt;
            document.getElementById('view_pm_luotdung').innerText = daDung + " / " + toiDa;
            document.getElementById('view_pm_mota').innerText = moTa || 'Chưa có mô tả chi tiết.';
            
            let statusEl = document.getElementById('view_pm_trangthai');
            statusEl.innerText = status;
            if(status === 'Đang diễn ra') { statusEl.style.color = '#16a34a'; }
            else if(status === 'Sắp diễn ra') { statusEl.style.color = '#f59e0b'; }
            else { statusEl.style.color = '#dc2626'; }

            let warningEl = document.getElementById('view_pm_warning');
            if(gioiHan == 1) { warningEl.style.display = 'block'; }
            else { warningEl.style.display = 'none'; }

            document.getElementById('viewPromoModal').classList.add('show');
        }
        function closeViewPromoModal() {
            document.getElementById('viewPromoModal').classList.remove('show');
        }

        // Đóng modal khi click ra ngoài
        window.addEventListener('click', function(event) {
            if (event.target == document.getElementById('deletePromoModal')) closeDeletePromoModal();
            if (event.target == document.getElementById('viewPromoModal')) closeViewPromoModal();
        });
    </script>
  </body>
</html>
