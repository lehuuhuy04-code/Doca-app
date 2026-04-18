<?php
require_once 'connect.php'; 

// --- ĐOẠN CODE XỬ LÝ XÓA TỔNG QUÁT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete_pet'])) {
    $id = (int)$_POST['maThuCung'];
    
    // Kiểm tra xem đã tích vào ô checkbox xác nhận chưa
    if (isset($_POST['xacNhanXoa'])) {
        // 1. Xóa ảnh liên quan
        $conn->query("DELETE FROM anhthucung WHERE maThuCung = $id");
        // 2. Xóa lịch sử tiêm phòng
        $conn->query("DELETE FROM lichsutiemphong WHERE maThuCung = $id");
        // 3. Xóa thú cưng
        if ($conn->query("DELETE FROM thucung WHERE maThuCung = $id") === TRUE) {
            echo "<script>alert('Đã xóa thú cưng thành công!'); window.location.href = 'QuanLyHoSoThuCung.php';</script>";
        } else {
            echo "<script>alert('Lỗi: Không thể xóa bé này do dính dữ liệu hóa đơn!'); window.location.href = 'QuanLyHoSoThuCung.php';</script>";
        }
    }
}
?>

// ---------------------------
?><!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý thú cưng - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyHoSoThuCung.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
      /* Nền tối mờ phía sau Modal */
      .profile-modal-overlay {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: flex; align-items: center; justify-content: center;
        z-index: 9999;
        opacity: 0; visibility: hidden;
        transition: all 0.3s ease;
      }
      .profile-modal-overlay.show {
        opacity: 1; visibility: visible;
      }
      /* Thẻ Pet Card */
      .profile-card {
        background: #fff; width: 360px;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        position: relative; transform: translateY(20px);
        transition: all 0.3s ease;
      }
      .profile-modal-overlay.show .profile-card {
        transform: translateY(0);
      }
      .close-card-btn {
        position: absolute; top: 10px; right: 15px;
        background: none; border: none;
        font-size: 24px; color: #fff;
        cursor: pointer; z-index: 10;
      }
      .profile-card-header {
        height: 110px;
        /* Màu gradient xanh mướt mát mẻ cho Pet */
        background: linear-gradient(135deg, #1193D4 0%, #4facfe 100%); 
      }
      .profile-card-body {
        padding: 0 24px 24px; text-align: center; margin-top: -45px;
      }
      .profile-avatar-wrapper {
        width: 90px; height: 90px; border-radius: 50%;
        border: 4px solid #fff; background: #f1f5f9;
        margin: 0 auto 12px; overflow: hidden;
        position: relative; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
      }
      .profile-avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; }
      .profile-name { margin: 0 0 4px; font-size: 20px; color: #1e293b; font-weight: 700; }
      .profile-id { margin: 8px 0 16px; font-size: 13px; color: #64748b; }
      .profile-details { background: #f8fafc; border-radius: 12px; padding: 16px; text-align: left; }
      .detail-item { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
      .detail-item:last-child { margin-bottom: 0; }
      .detail-label { color: #64748b; font-weight: 500; }
      .detail-value { color: #0f172a; font-weight: 600; text-align: right; max-width: 60%; }
      /* Custom badge màu xanh cho chó, màu cam cho mèo */
      .badge-dog { background: #FFF7ED; color: #C2410C; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
      .badge-cat { background: #EEF2FF; color: #2563EB; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    </style>
  </head>
  <body>
    <!-- Main Container -->
    <div class="admin-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Top Header -->
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Quản lý thú cưng</h2>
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

        <!-- Content Area -->
        <div class="content-area">
          <!-- Filters Section -->
          <?php
          // --- XỬ LÝ TÌM KIẾM VÀ BỘ LỌC ---
          $loai_filter = isset($_GET['loai']) ? $_GET['loai'] : 'all';
          $tu_khoa = isset($_GET['search']) ? trim($_GET['search']) : '';

          // Câu lệnh gốc
          $sql_get_pets = "
              SELECT t.*, a.duongDanAnh 
              FROM thucung t
              LEFT JOIN anhthucung a ON t.maThuCung = a.maThuCung AND a.laAnhChinh = 1
              WHERE 1=1
          ";

          // 1. Áp dụng Lọc theo loài (Chó/Mèo) dựa vào SKU
          if ($loai_filter == 'dog') {
              $sql_get_pets .= " AND t.sku LIKE '%DOG%'";
          } elseif ($loai_filter == 'cat') {
              $sql_get_pets .= " AND t.sku LIKE '%CAT%'";
          }

          // 2. Áp dụng Tìm kiếm theo tên giống hoặc mã SKU
          if ($tu_khoa !== '') {
              $tu_khoa_safe = $conn->real_escape_string($tu_khoa);
              $sql_get_pets .= " AND (t.tenGiong LIKE '%$tu_khoa_safe%' OR t.sku LIKE '%$tu_khoa_safe%')";
          }

          // Sắp xếp mới nhất lên đầu
          $sql_get_pets .= " ORDER BY t.maThuCung DESC";

          $result_pets = $conn->query($sql_get_pets);
          $total_pets = ($result_pets) ? $result_pets->num_rows : 0;
          ?>

          <form method="GET" class="filters-section" id="filterForm" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
              <div class="search-bar-container">
                <input type="text" name="search" class="filter-search-input" placeholder="Tìm kiếm thú cưng..." 
                       value="<?php echo htmlspecialchars($tu_khoa); ?>" 
                       onkeypress="if(event.keyCode == 13) { this.form.submit(); }" />
                <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                  <svg class="filter-search-icon" viewBox="0 0 24 28" fill="none">
                    <path d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z" stroke="#94A3B8" stroke-width="2"/>
                    <path d="M21 21L16.65 16.65" stroke="#94A3B8" stroke-width="2" stroke-linecap="round"/>
                  </svg>
                </button>
              </div>

              <div class="filter-buttons">
                <input type="hidden" name="loai" id="loaiInput" value="<?php echo $loai_filter; ?>">

                <button type="button" class="filter-btn <?php echo $loai_filter == 'all' ? 'active' : ''; ?>" 
                        onclick="document.getElementById('loaiInput').value='all'; document.getElementById('filterForm').submit();">
                  Tất cả
                </button>
                
                <button type="button" class="filter-btn <?php echo $loai_filter == 'dog' ? 'active' : ''; ?>" 
                        onclick="document.getElementById('loaiInput').value='dog'; document.getElementById('filterForm').submit();">
                  <img src="/icon/Admin/QuanLyThuCung/Icon-1.svg" alt="" />
                  Chó
                </button>
                
                <button type="button" class="filter-btn <?php echo $loai_filter == 'cat' ? 'active' : ''; ?>" 
                        onclick="document.getElementById('loaiInput').value='cat'; document.getElementById('filterForm').submit();">
                  <img src="/icon/Admin/QuanLyThuCung/Icon-2.svg" alt="" />
                  Mèo
                </button>
              </div>
            </div>

            <a href="ThemThuCung.php" style="text-decoration: none;">
              <button type="button" class="btn-add-user" style="display: flex; align-items: center; justify-content: center; gap: 8px; background-color: #FF9800; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                  <path d="M8 3V13M3 8H13" stroke="white" stroke-width="2" stroke-linecap="round" />
                </svg>
                Thêm Thú Cưng
              </button>
            </a>

          </form>

          <?php
            // --- XỬ LÝ PHÂN TRANG (PAGINATION) ---
            $limit = 5; // Số thú cưng hiển thị trên 1 trang (em có thể đổi thành 10 hoặc 20)
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            // Đếm tổng số thú cưng có trong CSDL
            $sql_count = "SELECT COUNT(*) as total FROM thucung";
            $result_count = $conn->query($sql_count);
            $total_rows = $result_count->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $limit);

            // Lấy dữ liệu cho trang hiện tại (Dùng LIMIT và OFFSET)
            $sql_get_pets = "SELECT * FROM thucung ORDER BY maThuCung DESC LIMIT $limit OFFSET $offset";
            $result_pets = $conn->query($sql_get_pets);
            ?>

            <div class="table-container">
                <table class="pets-table">
                    <thead>
                        <tr>
                            <th class="th-name">TÊN THÚ CƯNG</th>
                            <th class="th-type">LOÀI</th>
                            <th class="th-owner">CHỦ SỞ HỮU</th>
                            <th class="th-status">TÌNH TRẠNG</th>
                            <th class="th-action">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_pets && $result_pets->num_rows > 0) {
                            while ($row = $result_pets->fetch_assoc()) {
                                
                                // 1. FIX LỖI "LOÀI": Lấy trực tiếp từ cột 'loai' trong CSDL
                                $loaiThuCung = !empty($row['loai']) ? $row['loai'] : "Khác";

                                // Xử lý Ảnh đại diện
                                $anhDaiDien = !empty($row['duongDanAnh']) ? '../' . $row['duongDanAnh'] : '/icon/Admin/QuanLyThuCung/6.png';

                                // Xử lý Trạng thái (Màu sắc)
                                $trangThai = $row['trangThai'] ?? 'Sẵn sàng'; 
                                $statusClass = 'status-healthy'; // Xanh lá
                                if ($trangThai == 'Đã bán') {
                                    $statusClass = 'status-monitor'; // Tím nhạt
                                }

                                $chuSoHuu = ($trangThai == 'Đã bán') ? 'Khách hàng' : 'Cửa hàng';
                                ?>
                                
                                <tr>
                                    <td class="td-name">
                                        <div class="pet-info">
                                            <div class="pet-avatar pet-avatar-blue">
                                                <img src="<?php echo htmlspecialchars($anhDaiDien); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" />
                                            </div>
                                            <span class="pet-name"><?php echo htmlspecialchars($row['tenGiong']); ?></span>
                                        </div>
                                    </td>
                                    <td class="td-type">
                                        <span class="type-badge"><?php echo htmlspecialchars($loaiThuCung); ?></span>
                                    </td>
                                    <td class="td-owner"><?php echo $chuSoHuu; ?></td>
                                    <td class="td-status">
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <span class="status-dot"></span>
                                            <?php echo htmlspecialchars($trangThai); ?>
                                        </span>
                                    </td>
                                    <td class="td-action">
                                        <a href="SuaThuCung.php?id=<?php echo $row['maThuCung']; ?>" class="action-btn edit-btn" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#1193D4" stroke-width="2"/>
                                                <path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#1193D4"/>
                                            </svg>
                                        </a>
                                        <button type="button" class="action-btn view-btn" 
                                                onclick="openPetCard(this)"
                                                data-name="<?php echo htmlspecialchars($row['tenGiong']); ?>"
                                                data-sku="<?php echo htmlspecialchars($row['sku'] ?? 'Chưa cập nhật'); ?>"
                                                data-type="<?php echo htmlspecialchars($loaiThuCung); ?>"
                                                data-status="<?php echo htmlspecialchars($trangThai); ?>"
                                                data-statusclass="<?php echo $statusClass; ?>"
                                                data-origin="<?php echo htmlspecialchars($row['nguonGoc'] ?? 'Đang cập nhật'); ?>"
                                                data-weight="<?php echo htmlspecialchars($row['canNang'] ?? '0'); ?> kg"
                                                data-dob="<?php echo htmlspecialchars($row['ngaySinh'] ?? 'Đang cập nhật'); ?>"
                                                data-price="<?php echo number_format($row['giaGoc'] ?? 0, 0, ',', '.'); ?> VNĐ"
                                                data-traits="<?php echo htmlspecialchars($row['tinhCach'] ?? 'Chưa cập nhật'); ?>"
                                                data-avatar="<?php echo htmlspecialchars($anhDaiDien); ?>">
                                            <svg viewBox="0 0 16 16" fill="none">
                                                <path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="orange" stroke-width="1.5" />
                                                <circle cx="8" cy="8" r="2" stroke="orange" stroke-width="1.5" />
                                            </svg>
                                        </button>
                                        <button type="button" class="action-btn delete-btn" style="border: none; background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center;"
        onclick="openDeleteModal(<?php echo $row['maThuCung']; ?>, '<?php echo htmlspecialchars(addslashes($row['tenGiong'])); ?>', '<?php echo htmlspecialchars(addslashes($row['sku'] ?? 'Chưa cập nhật')); ?>')">
    <svg viewBox="0 0 20 24" fill="none">
        <path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#FF0000"/>
    </svg>
</button>
                                    </td>
                                </tr>
                                <?php 
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center; padding: 30px; color: #64748B;">Chưa có dữ liệu thú cưng.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

          <div class="table-footer">
            <div class="footer-info">HIỂN THỊ <?= $result_pets->num_rows ?> TRÊN <?= $total_rows ?> KẾT QUẢ</div>
            
            <div class="pagination">
                <a href="?page=<?= ($page > 1) ? ($page - 1) : 1 ?>" class="page-btn" <?= ($page <= 1) ? 'style="pointer-events: none; opacity: 0.5;"' : '' ?> style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                        <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                </a>

                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="page-btn <?= ($page == $i) ? 'active' : '' ?>" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <a href="?page=<?= ($page < $total_pages) ? ($page + 1) : $total_pages ?>" class="page-btn" <?= ($page >= $total_pages) ? 'style="pointer-events: none; opacity: 0.5;"' : '' ?> style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                        <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                </a>
            </div>
        </div>
        </div>
      </main>
    </div>
    <div id="petCardModal" class="profile-modal-overlay">
      <div class="profile-card">
        <button class="close-card-btn" onclick="closePetCard()">&times;</button>
        <div class="profile-card-header"></div>
        <div class="profile-card-body">
          <div class="profile-avatar-wrapper">
            <img id="pet-avatar" src="" alt="Pet Avatar">
          </div>
          
          <h3 id="pet-name" class="profile-name">Tên Thú Cưng</h3>
          <span id="pet-type" class="badge-dog">Loài</span>
          <p id="pet-sku" class="profile-id">#SKU</p>
          
          <div class="profile-details">
            <div class="detail-item">
              <span class="detail-label">Nguồn gốc:</span>
              <span id="pet-origin" class="detail-value">...</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Cân nặng:</span>
              <span id="pet-weight" class="detail-value">...</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Ngày sinh:</span>
              <span id="pet-dob" class="detail-value">...</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Tính cách:</span>
              <span id="pet-traits" class="detail-value" style="color: #1193D4;">...</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Giá bán:</span>
              <span id="pet-price" class="detail-value" style="color: #EA580C; font-size: 16px;">...</span>
            </div>
            <div class="detail-item" style="border-top: 1px dashed #cbd5e1; padding-top: 12px; margin-top: 12px;">
              <span class="detail-label">Tình trạng:</span>
              <span id="pet-status" class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; width: auto; font-size: 12px; padding: 4px 8px;">...</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      function openPetCard(btn) {
        // Lấy dữ liệu
        document.getElementById('pet-name').innerText = btn.getAttribute('data-name');
        document.getElementById('pet-sku').innerText = btn.getAttribute('data-sku');
        document.getElementById('pet-origin').innerText = btn.getAttribute('data-origin');
        document.getElementById('pet-weight').innerText = btn.getAttribute('data-weight');
        document.getElementById('pet-dob').innerText = btn.getAttribute('data-dob');
        document.getElementById('pet-price').innerText = btn.getAttribute('data-price');
        document.getElementById('pet-traits').innerText = btn.getAttribute('data-traits');
        document.getElementById('pet-avatar').src = btn.getAttribute('data-avatar');

        // Set Loài và gán màu (Chó cam, Mèo xanh)
        const petType = btn.getAttribute('data-type');
        const typeSpan = document.getElementById('pet-type');
        typeSpan.innerText = petType;
        typeSpan.className = (petType === 'Chó') ? 'badge-dog' : 'badge-cat';

        // Set Trạng thái
        const statusSpan = document.getElementById('pet-status');
        statusSpan.innerText = btn.getAttribute('data-status');
        // Kế thừa cái class màu Sẵn sàng/Đã bán từ ngoài bảng
        statusSpan.className = 'status-badge ' + btn.getAttribute('data-statusclass');

        // Hiện modal
        document.getElementById('petCardModal').classList.add('show');
      }

      function closePetCard() {
        document.getElementById('petCardModal').classList.remove('show');
      }

      // Click ra ngoài khoảng tối để đóng Modal
      document.getElementById('petCardModal').addEventListener('click', function(e) {
        if (e.target === this) closePetCard();
      });
    </script>
    <style>
/* CSS cho Modal Xóa (Kế thừa từ XoaSanPham.css) */
.del-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s ease; }
.del-overlay.show { opacity: 1; visibility: visible; }
.del-modal { background-color: white; width: 420px; max-width: 90%; border-radius: 16px; box-shadow: 0px 25px 50px -12px rgba(0, 0, 0, 0.25); transform: scale(0.95); transition: transform 0.3s ease; overflow: hidden; }
.del-overlay.show .del-modal { transform: scale(1); }
.del-header { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 24px 16px 24px; gap: 16px; }
.del-icon { width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 8px rgba(254, 226, 226, 0.5); }
.del-title { font-weight: 800; font-size: 18px; color: #0f172a; text-align: center; }
.del-body { padding: 0 24px 24px 24px; text-align: center; }
.del-desc { font-weight: 500; font-size: 14px; line-height: 20px; color: #64748b; margin-bottom: 24px; }
.del-highlight { font-weight: 800; color: #0f172a; }
.del-confirm-box { display: flex; align-items: center; gap: 12px; padding: 12px 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: background-color 0.2s; text-align: left; }
.del-confirm-box:hover { background-color: #f1f5f9; }
.del-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #ef4444; }
.del-label { font-weight: 600; font-size: 13px; color: #334155; }
.del-actions { display: flex; gap: 12px; padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; }
.btn-del-cancel { flex: 1; padding: 10px; border-radius: 8px; font-weight: 700; font-size: 14px; background: white; border: 1px solid #cbd5e1; color: #475569; cursor: pointer; transition: 0.2s; }
.btn-del-cancel:hover { background: #f1f5f9; }
.btn-del-submit { flex: 1; padding: 10px; border-radius: 8px; font-weight: 700; font-size: 14px; background: #ef4444; border: none; color: white; cursor: pointer; transition: 0.2s; }
.btn-del-submit:hover { background: #dc2626; }
.btn-del-submit:disabled { background: #fca5a5; cursor: not-allowed; }
</style>

<div id="deletePetModal" class="del-overlay">
    <div class="del-modal">
        <div class="del-header">
            <div class="del-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"/>
                </svg>
            </div>
            <h2 class="del-title">Xóa thú cưng</h2>
        </div>

        <form action="" method="POST">
            <input type="hidden" name="action_delete_pet" value="1">
            <input type="hidden" name="maThuCung" id="del_maThuCung" value="">

            <div class="del-body">
                <div class="del-desc">
                    <p>Bạn sắp xóa vĩnh viễn bé thú cưng</p>
                    <p class="del-highlight" id="del_tenThuCung" style="font-size: 16px; margin: 4px 0;"></p>
                    <p>(SKU: <span id="del_skuThuCung"></span>)</p>
                </div>

                <label class="del-confirm-box">
                    <input type="checkbox" name="xacNhanXoa" class="del-checkbox" id="del_checkbox" required onchange="toggleDeleteBtn()">
                    <span class="del-label">Tôi xác nhận muốn xóa bé thú cưng này</span>
                </label>
            </div>

            <div class="del-actions">
                <button type="button" class="btn-del-cancel" onclick="closeDeleteModal()">Hủy bỏ</button>
                <button type="submit" class="btn-del-submit" id="btn_submit_delete" disabled>Xóa vĩnh viễn</button>
            </div>
        </form>
    </div>
</div>

<script>
    // JS điều khiển Modal Xóa
    function openDeleteModal(id, ten, sku) {
        document.getElementById('del_maThuCung').value = id;
        document.getElementById('del_tenThuCung').innerText = '"' + ten + '"';
        document.getElementById('del_skuThuCung').innerText = sku;
        
        // Reset checkbox và nút
        document.getElementById('del_checkbox').checked = false;
        document.getElementById('btn_submit_delete').disabled = true;

        document.getElementById('deletePetModal').classList.add('show');
    }

    function closeDeleteModal() {
        document.getElementById('deletePetModal').classList.remove('show');
    }

    function toggleDeleteBtn() {
        const checkbox = document.getElementById('del_checkbox');
        const btn = document.getElementById('btn_submit_delete');
        btn.disabled = !checkbox.checked;
    }

    // Bấm ra ngoài vùng đen để đóng
    document.getElementById('deletePetModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
</script>
  </body>
</html>
