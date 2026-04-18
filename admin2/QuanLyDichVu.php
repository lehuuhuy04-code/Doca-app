<?php
// Gọi file kết nối cơ sở dữ liệu
require_once 'connect.php'; 

// ==========================================
// 1. TÍNH TOÁN CÁC CON SỐ THỐNG KÊ DỊCH VỤ
// ==========================================
$sql_count_total = "SELECT COUNT(*) as total FROM dichvu";
$res_total = $conn->query($sql_count_total);
$total_services = $res_total ? $res_total->fetch_assoc()['total'] : 0;

$sql_count_active = "SELECT COUNT(*) as active FROM dichvu WHERE trangThai = 1";
$res_active = $conn->query($sql_count_active);
$active_services = $res_active ? $res_active->fetch_assoc()['active'] : 0;

$hidden_services = $total_services - $active_services;
$active_percent = $total_services > 0 ? round(($active_services / $total_services) * 100) : 0;

// ==========================================
// 2. KHỞI TẠO BIẾN PHÂN TRANG & LỌC
// ==========================================
$limit = 8; 
// Ưu tiên nhận POST, nếu không có thì nhận GET (để phòng hờ), mặc định là 1
$page = isset($_POST['page']) ? (int)$_POST['page'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$active_tab = isset($_POST['tab']) ? $_POST['tab'] : (isset($_GET['tab']) ? $_GET['tab'] : 'tat_ca');
$search = isset($_POST['search']) ? trim($_POST['search']) : (isset($_GET['search']) ? trim($_GET['search']) : '');
$status_filter = isset($_POST['status']) ? $_POST['status'] : (isset($_GET['status']) ? $_GET['status'] : '');

$total_rows = 0;
$total_pages = 1;

// ==========================================
// 3. XỬ LÝ XÓA DỊCH VỤ BẰNG MODAL
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete_service'])) {
    $id = (int)$_POST['maDichVu'];
    if (isset($_POST['xacNhanXoa'])) {
        $sql_del = "DELETE FROM dichvu WHERE maDichVu = $id";
        if ($conn->query($sql_del) === TRUE) {
            echo "<script>alert('Đã xóa dịch vụ thành công!'); window.location.href = 'QuanLyDichVu.php';</script>";
        }
    }
}

// ==========================================
// 4. XÂY DỰNG TRUY VẤN VÀ LẤY DỮ LIỆU
// ==========================================
$where = " WHERE 1=1 ";

// 4.1. LỌC THEO TAB DANH MỤC (Đã khôi phục lại logic của em)
if ($active_tab == 'tam_say') {
    $where .= " AND (tenDichVu LIKE '%Tắm%' OR tenDichVu LIKE '%Sấy%') ";
} elseif ($active_tab == 'cat_tia') {
    $where .= " AND tenDichVu LIKE '%Cắt tỉa%' ";
} elseif ($active_tab == 'kham_yte') {
    $where .= " AND (tenDichVu LIKE '%Khám%' OR tenDichVu LIKE '%Tiêm%' OR tenDichVu LIKE '%Vắc xin%') ";
} elseif ($active_tab == 'spa') {
    $where .= " AND (tenDichVu LIKE '%Khách sạn%' OR tenDichVu LIKE '%Spa%') ";
}

// LỌC THEO DROPDOWN TRẠNG THÁI (Đã thêm lại)
if ($status_filter === '1') {
    $where .= " AND trangThai = 1 ";
} elseif ($status_filter === '0') {
    $where .= " AND trangThai = 0 ";
}

if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $where .= " AND (tenDichVu LIKE '%$search_safe%' OR moTa LIKE '%$search_safe%') ";
}
// Lọc theo tìm kiếm (nếu có ô search)
if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $where .= " AND (tenDichVu LIKE '%$search_safe%' OR moTa LIKE '%$search_safe%') ";
}

try {
    // Đếm tổng số dòng ĐÃ LỌC để tính số trang
    $sql_count_filter = "SELECT COUNT(*) as total_filter FROM dichvu $where";
    $res_count_filter = $conn->query($sql_count_filter);
    if ($res_count_filter) {
        $total_rows = $res_count_filter->fetch_assoc()['total_filter'];
        $total_pages = ceil($total_rows / $limit);
    }

    // Truy vấn dữ liệu cuối cùng
    $sql_list = "SELECT * FROM dichvu $where ORDER BY maDichVu DESC LIMIT $limit OFFSET $offset";
    $result_services = $conn->query($sql_list);
} catch (Exception $e) {
    $result_services = false;
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Quản lý dịch vụ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="QuanLyDichVu.css" />
  </head>
  <body>
    <div class="app-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Quản lý dịch vụ</h2>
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

        <div class="content-body">
          <div class="action-bar-right">
            <button class="btn-primary">
              <span class="icon">
                <svg viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M11.0378 9.13889H12.9822V13.0278H16.8711V14.9722H12.9822V18.8611H11.0378V14.9722H7.14889V13.0278H11.0378V9.13889ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                    fill="white"
                  />
                </svg>
              </span>
              <a
                href="ThemDichVu.php"
                style="color: white; text-decoration: none"
                >Thêm dịch vụ mới</a
              >
            </button>
          </div>

          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">TỔNG DỊCH VỤ</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 24.02 28" fill="none">
                    <path
                      d="M6.66278 14.9722L12.01 23.7222L17.3572 14.9722H6.66278ZM17.3572 4.27778C16.1419 4.27778 15.109 4.70312 14.2583 5.55382C13.4076 6.40451 12.9822 7.4375 12.9822 8.65278C12.9822 9.86806 13.4076 10.901 14.2583 11.7517C15.109 12.6024 16.1419 13.0278 17.3572 13.0278C18.5725 13.0278 19.6055 12.6024 20.4562 11.7517C21.3069 10.901 21.7322 9.86806 21.7322 8.65278C21.7322 7.4375 21.3069 6.40451 20.4562 5.55382C19.6055 4.70312 18.5725 4.27778 17.3572 4.27778ZM3.26 4.76389V12.5417H11.0378V4.76389H3.26ZM17.3572 6.22222C18.0378 6.22222 18.613 6.45718 19.0829 6.92708C19.5528 7.39699 19.7878 7.97222 19.7878 8.65278C19.7878 9.33333 19.5528 9.90856 19.0829 10.3785C18.613 10.8484 18.0378 11.0833 17.3572 11.0833C16.6767 11.0833 16.1014 10.8484 15.6315 10.3785C15.1616 9.90856 14.9267 9.33333 14.9267 8.65278C14.9267 7.97222 15.1616 7.39699 15.6315 6.92708C16.1014 6.45718 16.6767 6.22222 17.3572 6.22222ZM5.20444 6.70833H9.09333V10.5972H5.20444V6.70833ZM10.1142 16.9167H13.9058L12.01 19.9792L10.1142 16.9167Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value"><?php echo $total_services; ?></div>
              <div class="stat-footer">
                <span class="trend-icon">
                  <svg viewBox="0 0 14.02 16" fill="none">
                    <path
                      d="M2.23222 4.66667L1.45444 5.44444L5.56556 9.58333L7.78778 7.36111L10.6767 10.2222H9.23222V11.3333H12.5656V8H11.4544V9.44444L7.78778 5.77778L5.56556 8L2.23222 4.66667Z"
                      fill="#078829"
                    />
                  </svg>
                </span>
                <span class="trend-text">+2 từ tháng trước</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">THỜI GIAN TB</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 20 20" fill="none">
                    <path
                      d="M10 8.66667C11.0417 8.66667 11.9271 9.03125 12.6563 9.76042C13.3854 10.4896 13.75 11.375 13.75 12.4167C13.75 13.4583 13.3854 14.3438 12.6563 15.0729C11.9271 15.8021 11.0417 16.1667 10 16.1667C8.95833 16.1667 8.07292 15.8021 7.34375 15.0729C6.61458 14.3438 6.25 13.4583 6.25 12.4167C6.25 11.375 6.61458 10.4896 7.34375 9.76042C8.07292 9.03125 8.95833 8.66667 10 8.66667ZM10 10.1667C9.375 10.1667 8.84375 10.3854 8.40625 10.8229C7.96875 11.2604 7.75 11.7917 7.75 12.4167C7.75 13.0417 7.96875 13.5729 8.40625 14.0104C8.84375 14.4479 9.375 14.6667 10 14.6667C10.625 14.6667 11.1563 14.4479 11.5938 14.0104C12.0313 13.5729 12.25 13.0417 12.25 12.4167C12.25 11.7917 12.0313 11.2604 11.5938 10.8229C11.1563 10.3854 10.625 10.1667 10 10.1667ZM10 6.16667C7.97222 6.16667 6.125 6.73264 4.45833 7.86458C2.79167 8.99653 1.58333 10.5139 0.833333 12.4167C1.58333 14.3194 2.79167 15.8368 4.45833 16.9688C6.125 18.1007 7.97222 18.6667 10 18.6667C12.0278 18.6667 13.875 18.1007 15.5417 16.9688C17.2083 15.8368 18.4167 14.3194 19.1667 12.4167C18.4167 10.5139 17.2083 8.99653 15.5417 7.86458C13.875 6.73264 12.0278 6.16667 10 6.16667ZM10 7.83333C11.5694 7.83333 13.0104 8.24653 14.3229 9.07292C15.6354 9.89931 16.6389 11.0139 17.3333 12.4167C16.6389 13.8194 15.6354 14.934 14.3229 15.7604C13.0104 16.5868 11.5694 17 10 17C8.43056 17 6.98958 16.5868 5.67708 15.7604C4.36458 14.934 3.36111 13.8194 2.66667 12.4167C3.36111 11.0139 4.36458 9.89931 5.67708 9.07292C6.98958 8.24653 8.43056 7.83333 10 7.83333Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value">55 phút</div>
              <div class="stat-footer">
                <span class="stat-hint">Dựa trên tất cả gói</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">TỈ LỆ HIỂN THỊ</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path
                      d="M12.005 10.1069C13.2198 10.1069 14.2523 10.5321 15.1027 11.3824C15.953 12.2328 16.3782 13.2653 16.3782 14.4801C16.3782 15.6949 15.953 16.7274 15.1027 17.5777C14.2523 18.4281 13.2198 18.8533 12.005 18.8533C10.7902 18.8533 9.75767 18.4281 8.90733 17.5777C8.05699 16.7274 7.63182 15.6949 7.63182 14.4801C7.63182 13.2653 8.05699 12.2328 8.90733 11.3824C9.75767 10.5321 10.7902 10.1069 12.005 10.1069ZM12.005 11.8562C11.2761 11.8562 10.6566 12.1113 10.1464 12.6215C9.63619 13.1317 9.38109 13.7512 9.38109 14.4801C9.38109 15.2089 9.63619 15.8285 10.1464 16.3387C10.6566 16.8489 11.2761 17.104 12.005 17.104C12.7339 17.104 13.3534 16.8489 13.8636 16.3387C14.3738 15.8285 14.6289 15.2089 14.6289 14.4801C14.6289 13.7512 14.3738 13.1317 13.8636 12.6215C13.3534 12.1113 12.7339 11.8562 12.005 11.8562ZM12.005 7.19145C9.64024 7.19145 7.48605 7.85148 5.54241 9.17153C3.59878 10.4916 2.18964 12.2611 1.31501 14.4801C2.18964 16.6991 3.59878 18.4686 5.54241 19.7886C7.48605 21.1087 9.64024 21.7687 12.005 21.7687C14.3698 21.7687 16.524 21.1087 18.4676 19.7886C20.4112 18.4686 21.8204 16.6991 22.695 14.4801C21.8204 12.2611 20.4112 10.4916 18.4676 9.17153C16.524 7.85148 14.3698 7.19145 12.005 7.19145ZM12.005 9.13508C13.8353 9.13508 15.5157 9.61694 17.0463 10.5807C18.5769 11.5444 19.7471 12.8442 20.557 14.4801C19.7471 16.116 18.5769 17.4158 17.0463 18.3795C15.5157 19.3432 13.8353 19.8251 12.005 19.8251C10.1747 19.8251 8.49431 19.3432 6.9637 18.3795C5.43308 17.4158 4.26285 16.116 3.45301 14.4801C4.26285 12.8442 5.43308 11.5444 6.9637 10.5807C8.49431 9.61694 10.1747 9.13508 12.005 9.13508Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value"><?php echo $active_percent; ?>%</div>
              <div class="stat-footer">
                <span class="warning-text">~ <?php echo $hidden_services; ?> dịch vụ đang ẩn</span>
              </div>
            </div>
          </div>

          <div class="filter-bar">
            <div class="tabs">
              <?php $current_status = ($status_filter !== '') ? '&status='.$status_filter : ''; ?>
              
              <a href="?tab=tat_ca<?php echo $current_status; ?>" class="tab <?php echo $active_tab == 'tat_ca' ? 'active' : ''; ?>">Tất cả</a>
              <a href="?tab=tam_say<?php echo $current_status; ?>" class="tab <?php echo $active_tab == 'tam_say' ? 'active' : ''; ?>">Tắm & Sấy</a>
              <a href="?tab=cat_tia<?php echo $current_status; ?>" class="tab <?php echo $active_tab == 'cat_tia' ? 'active' : ''; ?>">Cắt tỉa tạo kiểu</a>
              <a href="?tab=kham_yte<?php echo $current_status; ?>" class="tab <?php echo $active_tab == 'kham_yte' ? 'active' : ''; ?>">Khám & Y tế</a>
              <a href="?tab=spa<?php echo $current_status; ?>" class="tab <?php echo $active_tab == 'spa' ? 'active' : ''; ?>">Spa & Nghỉ dưỡng</a>
            </div>
            
            <form action="" method="POST" id="filterForm" style="margin: 0;">
              <input type="hidden" name="tab" value="<?= htmlspecialchars($active_tab) ?>">
              <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
              <input type="hidden" name="page" id="page_input" value="<?= $page ?>">
              
              <div style="position: relative; display: inline-block;">
                  <select name="status" onchange="document.getElementById('page_input').value=1; this.form.submit()" 
                          style="appearance: none; -webkit-appearance: none; padding: 8px 36px 8px 16px; font-size: 13px; font-weight: 600; color: #475569; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 20px; cursor: pointer; outline: none; font-family: 'Inter', sans-serif; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: all 0.2s;">
                      <option value="">Lọc theo trạng thái</option>
                      <option value="1" <?= $status_filter === '1' ? 'selected' : '' ?>>Đang hiển thị</option>
                      <option value="0" <?= $status_filter === '0' ? 'selected' : '' ?>>Đang ẩn</option>
                  </select>
                  <div style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #94a3b8; font-size: 10px;">▼</div>
              </div>
          </form>
          </div>

          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>TÊN DỊCH VỤ</th>
                  <th>GIÁ NIÊM YẾT (VNĐ)</th>
                  <th>THỜI GIAN THỰC HIỆN</th>
                  <th>TRẠNG THÁI</th>
                  <th>THAO TÁC</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($result_services && $result_services->num_rows > 0): ?>
                  <?php while($row = $result_services->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                      <td class="service-name-col" style="padding: 16px;">
                        <div class="service-info">
                          <div class="service-title" style="font-weight: 700; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['tenDichVu']) ?></div>
                          <div class="service-id" style="font-size: 12px; color: #64748b;">ID: #<?= $row['maDichVu'] ?></div>
                        </div>
                      </td>
                      
                      <td class="price-col" style="padding: 16px; font-weight: 700; color: #0f172a;">
                        <?= number_format($row['giaNiemYet'], 0, ',', '.') ?>₫
                      </td>
                      
                      <td class="duration-col" style="padding: 16px; font-weight: 600; color: #64748b;">
                        <?= htmlspecialchars($row['thoiGianThucHien'] ?? '--') ?> phút
                      </td>
                      
                      <td class="status-col" style="padding: 16px;">
                        <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; background: <?= ($row['trangThai'] == 1) ? '#dcfce7' : '#f1f5f9' ?>; color: <?= ($row['trangThai'] == 1) ? '#166534' : '#64748b' ?>;">
                          <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:currentColor; margin-right:4px;"></span>
                          <?= ($row['trangThai'] == 1) ? 'Đang hiển thị' : 'Đang ẩn' ?>
                        </span>
                      </td>
                      
                      <td class="actions-col" style="padding: 16px;">
                        <div class="action-buttons" style="display: flex; gap: 10px;">
                          <a href="SuaDichVu.php?id=<?= $row['maDichVu'] ?>" style="text-decoration:none;">
                            <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#0ea5e9" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#0ea5e9"/></svg>
                          </a>
                          
                          <?php
                            $anhModal = !empty($row['hinhAnh']) ? '../' . $row['hinhAnh'] : '/icon/Admin/aside/Logo.png';
                            // Cần lấy Tên nhóm dịch vụ (nếu em có JOIN bảng, nếu không tạm để ID)
                            $nhomDichVu = "Nhóm #" . $row['maNhomDichVu']; 
                          ?>
                          <button style="border:none; background:none; cursor:pointer;" 
                                  onclick="openViewServiceModal(<?= $row['maDichVu'] ?>, '<?= htmlspecialchars(addslashes($row['tenDichVu'])) ?>', '<?= number_format($row['giaNiemYet'], 0, ',', '.') ?>₫', '<?= htmlspecialchars(addslashes($row['moTa'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($row['loiIch'] ?? '')) ?>', '<?= htmlspecialchars($row['thoiGianThucHien'] ?? '--') ?> phút', '<?= htmlspecialchars($row['tanSuat'] ?? 'Chưa rõ') ?>', '<?= htmlspecialchars($row['apDungCho'] ?? 'Tất cả') ?>', <?= $row['trangThai'] ?>, '<?= $anhModal ?>', '<?= $nhomDichVu ?>', <?= $row['canDatLichTruoc'] ?>)">
                            <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                          </button>
                          
                          <button style="border:none; background:none; cursor:pointer;" 
                                  onclick="openDeleteServiceModal(<?= $row['maDichVu'] ?>, '<?= htmlspecialchars(addslashes($row['tenDichVu'])) ?>')">
                            <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 22px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">Không có dịch vụ nào phù hợp</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="pagination">
            <span class="page-info">Hiển thị 1-<?php echo min(10, $total_services); ?> trong <?php echo $total_services; ?> dịch vụ</span>
            <div class="page-controls" style="display: flex; gap: 6px;">
              <a href="#" onclick="submitPage(<?= max(1, $page-1) ?>); return false;" class="page-btn <?= ($page <= 1) ? 'disabled' : '' ?>" <?= ($page <= 1) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&lt;</a>
              
              <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="#" onclick="submitPage(<?= $i ?>); return false;" class="page-btn <?= ($page == $i) ? 'active' : '' ?>" style="padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: 700; color: <?= ($page == $i) ? '#fff' : '#64748b' ?>; background: <?= ($page == $i) ? '#ff9800' : '#f1f5f9' ?>;"><?= $i ?></a>
              <?php endfor; ?>
              
              <a href="#" onclick="submitPage(<?= min($total_pages, $page+1) ?>); return false;" class="page-btn <?= ($page >= $total_pages) ? 'disabled' : '' ?>" <?= ($page >= $total_pages) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&gt;</a>
            </div>

            <script>
                function submitPage(pageNum) {
                    // Gán số trang mới vào thẻ input ẩn
                    document.getElementById('page_input').value = pageNum;
                    // Bóp cò gửi Form (POST)
                    document.getElementById('filterForm').submit();
                }
            </script>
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

    <div id="deleteServiceModal" class="del-overlay">
        <div class="del-modal">
            <div style="width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"/></svg>
            </div>
            <h2 style="margin-bottom:10px; font-weight: 800; font-size: 18px; color: #0f172a;">Xóa dịch vụ</h2>
            <p style="color:#64748b; font-size: 14px;">Bạn sắp xóa vĩnh viễn dịch vụ <br><strong id="del_sv_name" style="color: #0f172a; font-size: 16px;"></strong></p>
            <p style="font-size: 12px; color: #94a3b8; margin-top: 4px;">(Mã DV: <span id="del_sv_id"></span>)</p>
            
            <form action="" method="POST">
                <input type="hidden" name="action_delete_service" value="1">
                <input type="hidden" name="maDichVu" id="del_sv_input_id" value="">
                
                <label class="del-confirm-box">
                    <input type="checkbox" id="del_sv_check" name="xacNhanXoa" onchange="document.getElementById('del_sv_submit').disabled = !this.checked" style="width: 18px; height: 18px; accent-color: #ef4444;">
                    <span style="font-size:13px; font-weight:600; color: #334155;">Tôi xác nhận muốn xóa vĩnh viễn</span>
                </label>
                
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeDeleteServiceModal()" style="flex:1; padding:10px; border-radius:8px; border:1px solid #cbd5e1; background: #fff; cursor:pointer; font-weight: 700; color: #475569;">Hủy bỏ</button>
                    <button type="submit" id="del_sv_submit" class="btn-del-submit" disabled>Xóa vĩnh viễn</button>
                </div>
            </form>
        </div>
    </div>

    <div id="viewServiceModal" class="del-overlay">
        <div class="del-modal" style="width: 550px; padding: 0; text-align: left; transform: scale(0.95); max-height: 90vh; display: flex; flex-direction: column;">
            
            <div style="position: relative; height: 200px; background: #f8fafc; flex-shrink: 0;">
                <img id="view_sv_anh" src="" alt="Service" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(15,23,42,0.8), transparent);"></div>
                
                <button onclick="closeViewServiceModal()" style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.4); color: #fff; border: none; border-radius: 50%; width: 32px; height: 32px; cursor: pointer; font-weight: bold; transition: 0.2s; display: flex; align-items: center; justify-content: center;">✕</button>
                
                <div style="position: absolute; bottom: 16px; left: 24px; right: 24px;">
                    <span id="view_sv_apdung" style="background: #0ea5e9; color: white; padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; text-transform: uppercase;"></span>
                    <h2 id="view_sv_ten" style="font-size: 22px; font-weight: 800; color: #fff; margin: 8px 0 0 0; text-shadow: 0 2px 4px rgba(0,0,0,0.5);"></h2>
                </div>
            </div>

            <div style="padding: 24px; overflow-y: auto; flex: 1;">
                
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px;">
                    <div>
                        <div style="font-size: 13px; color: #64748b; margin-bottom: 4px;">Mã Dịch vụ: <strong id="view_sv_id_text" style="color: #334155;"></strong></div>
                        <div id="view_sv_gia" style="font-size: 24px; font-weight: 800; color: #f59e0b;"></div>
                    </div>
                    <div id="view_sv_trangthai_box" style="padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                        <span id="view_sv_trangthai_dot" style="width: 8px; height: 8px; border-radius: 50%;"></span>
                        <span id="view_sv_trangthai_text"></span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Nhóm dịch vụ</span>
                        <div id="view_sv_nhom" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Thời gian</span>
                        <div id="view_sv_thoigian" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Tần suất</span>
                        <div id="view_sv_tansuat" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Đặt lịch trước</span>
                        <div id="view_sv_datlich" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;"></div>
                    </div>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <strong style="color: #0f172a; font-size: 14px;">Mô tả dịch vụ:</strong>
                    <div id="view_sv_mota" style="font-size: 13px; color: #475569; line-height: 1.6; margin-top: 4px; background: #fff; border: 1px solid #e2e8f0; padding: 12px; border-radius: 8px;"></div>
                </div>

                <div>
                    <strong style="color: #0f172a; font-size: 14px;">Lợi ích mang lại:</strong>
                    <div id="view_sv_loiich" style="font-size: 13px; color: #475569; line-height: 1.6; margin-top: 4px; background: #fff; border: 1px solid #e2e8f0; padding: 12px; border-radius: 8px;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal Xóa
        function openDeleteServiceModal(id, name) {
            document.getElementById('del_sv_input_id').value = id;
            document.getElementById('del_sv_id').innerText = id;
            document.getElementById('del_sv_name').innerText = name;
            
            document.getElementById('del_sv_check').checked = false;
            document.getElementById('del_sv_submit').disabled = true;
            document.getElementById('deleteServiceModal').classList.add('show');
        }
        function closeDeleteServiceModal() {
            document.getElementById('deleteServiceModal').classList.remove('show');
        }

        // Modal Xem Chi Tiết
        function openViewServiceModal(id, ten, gia, moTa, loiIch, thoiGian, tanSuat, apDung, trangThai, anh, nhom, datLich) {
            document.getElementById('view_sv_id_text').innerText = "#" + id;
            document.getElementById('view_sv_ten').innerText = ten;
            document.getElementById('view_sv_gia').innerText = gia;
            document.getElementById('view_sv_mota').innerText = moTa || 'Chưa có mô tả.';
            document.getElementById('view_sv_loiich').innerText = loiIch || 'Chưa có thông tin.';
            document.getElementById('view_sv_thoigian').innerText = thoiGian;
            document.getElementById('view_sv_tansuat').innerText = tanSuat;
            document.getElementById('view_sv_apdung').innerText = "ÁP DỤNG: " + apDung;
            document.getElementById('view_sv_nhom').innerText = nhom;
            document.getElementById('view_sv_datlich').innerText = datLich ? "Bắt buộc" : "Không yêu cầu";
            document.getElementById('view_sv_anh').src = anh;

            // Xử lý màu trạng thái
            let box = document.getElementById('view_sv_trangthai_box');
            let dot = document.getElementById('view_sv_trangthai_dot');
            let text = document.getElementById('view_sv_trangthai_text');

            if (trangThai == 1) {
                box.style.background = '#dcfce7'; box.style.color = '#166534';
                dot.style.background = '#16a34a'; text.innerText = 'ĐANG HIỂN THỊ';
            } else {
                box.style.background = '#fee2e2'; box.style.color = '#991b1b';
                dot.style.background = '#ef4444'; text.innerText = 'ĐANG ẨN';
            }

            document.getElementById('viewServiceModal').classList.add('show');
        }
        function closeViewServiceModal() {
            document.getElementById('viewServiceModal').classList.remove('show');
        }

        // Đóng modal khi click ra ngoài
        window.addEventListener('click', function(event) {
            if (event.target == document.getElementById('deleteServiceModal')) closeDeleteServiceModal();
            if (event.target == document.getElementById('viewServiceModal')) closeViewServiceModal();
        });
    </script>
  </body>
</html>