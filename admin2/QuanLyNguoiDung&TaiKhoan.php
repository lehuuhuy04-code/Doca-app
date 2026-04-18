<?php
require_once 'connect.php'; 
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý người dùng - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      .profile-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
      }

      .profile-modal-overlay.show {
        opacity: 1;
        visibility: visible;
      }

      /* Thẻ Profile Card */
      .profile-card {
        background: #fff;
        width: 350px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        position: relative;
        transform: translateY(20px);
        transition: all 0.3s ease;
      }

      .profile-modal-overlay.show .profile-card {
        transform: translateY(0);
      }

      .close-card-btn {
        position: absolute;
        top: 10px; right: 15px;
        background: none; border: none;
        font-size: 24px; color: #fff;
        cursor: pointer; z-index: 10;
      }

      .profile-card-header {
        height: 100px;
        background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
      }

      .profile-card-body {
        padding: 0 24px 24px;
        text-align: center;
        margin-top: -40px;
      }

      .profile-avatar-wrapper {
        width: 80px; height: 80px;
        border-radius: 50%;
        border: 4px solid #fff;
        background: #f1f5f9;
        margin: 0 auto 12px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .profile-avatar-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
      }

      .profile-name { margin: 0 0 4px; font-size: 18px; color: #1e293b; }
      .profile-id { margin: 8px 0 16px; font-size: 13px; color: #64748b; }

      .profile-details {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        text-align: left;
      }

      .detail-item {
        display: flex; justify-content: space-between;
        margin-bottom: 12px; font-size: 14px;
      }
      .detail-item:last-child { margin-bottom: 0; }
      .detail-label { color: #64748b; font-weight: 500; }
      .detail-value { color: #0f172a; font-weight: 600; }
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
            <h2 class="page-title">Quản lý người dùng và tài khoản</h2>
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
          
          <?php
          // 1. LẤY GIÁ TRỊ LỌC VÀ TRANG HIỆN TẠI TỪ URL
          $role_filter = isset($_GET['role']) ? $_GET['role'] : 'all';
          $status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
          
          // Thiết lập phân trang
          $limit = 8; // Số người dùng hiển thị trên 1 trang (bạn có thể đổi thành 10, 15...)
          $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
          if ($page < 1) $page = 1;
          $offset = ($page - 1) * $limit;

          // 2. XÂY DỰNG CÂU LỆNH SQL
          $condition = " WHERE 1=1";
          if ($role_filter !== 'all') {
              $condition .= " AND maVaiTro = " . intval($role_filter);
          }
          if ($status_filter !== 'all') {
              $condition .= " AND trangThaiHoatDong = " . intval($status_filter);
          }

          // Lệnh đếm tổng số người dùng (để tính ra số trang)
          $sql_count = "SELECT COUNT(*) as total FROM nguoidung" . $condition;
          $count_result = $conn->query($sql_count);
          $total_users = ($count_result && $row = $count_result->fetch_assoc()) ? $row['total'] : 0;
          
          // Tính tổng số trang
          $total_pages = ceil($total_users / $limit);
          if ($total_pages == 0) $total_pages = 1; // Đảm bảo luôn có ít nhất trang 1
          if ($page > $total_pages) $page = $total_pages; // Không cho user gõ trang ảo trên URL

          // Lệnh lấy dữ liệu cho trang hiện tại
          $sql_data = "SELECT * FROM nguoidung" . $condition . " ORDER BY maNguoiDungCode DESC LIMIT $limit OFFSET $offset";
          $result = $conn->query($sql_data);
          ?>

          <div class="filters-section">
            <form method="GET" id="filterForm" class="filters-left" style="display: flex; gap: 15px; align-items: center;">
              
              <select name="role" onchange="this.form.submit()" style="border: 1px solid #E2E8F0; padding: 8px 12px; border-radius: 8px; outline: none; cursor: pointer; color: #475569; font-weight: 500; font-family: inherit; background: white; font-size: 14px;">
                <option value="all" <?php echo $role_filter == 'all' ? 'selected' : ''; ?>>VAI TRÒ: Tất cả</option>
                <option value="1" <?php echo $role_filter == '1' ? 'selected' : ''; ?>>VAI TRÒ: Admin</option>
                <option value="2" <?php echo $role_filter == '2' ? 'selected' : ''; ?>>VAI TRÒ: Nhân viên</option>
                <option value="3" <?php echo $role_filter == '3' ? 'selected' : ''; ?>>VAI TRÒ: Khách hàng</option>
              </select>

              <select name="status" onchange="this.form.submit()" style="border: 1px solid #E2E8F0; padding: 8px 12px; border-radius: 8px; outline: none; cursor: pointer; color: #475569; font-weight: 500; font-family: inherit; background: white; font-size: 14px;">
                <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>TRẠNG THÁI: Tất cả</option>
                <option value="1" <?php echo $status_filter == '1' ? 'selected' : ''; ?>>TRẠNG THÁI: Đang hoạt động</option>
                <option value="0" <?php echo $status_filter == '0' ? 'selected' : ''; ?>>TRẠNG THÁI: Đã khóa</option>
              </select>

              <a href="QuanLyNguoiDung&TaiKhoan.php" class="advanced-filter" style="text-decoration: none; color: #1193D4; display: flex; align-items: center;">
                <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px; margin-right: 4px;">
                  <path d="M2 4H14M4 8H12M6 12H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                Xóa bộ lọc
              </a>
            </form>

            <div class="user-count"><strong><?php echo $total_users; ?></strong> người dùng</div>
          </div>

          <div class="tabs-section">
            <div class="tabs">
              <a href="?role=all&status=<?php echo $status_filter; ?>" style="text-decoration: none;">
                <button class="tab <?php echo $role_filter == 'all' ? 'active' : ''; ?>">Tất cả</button>
              </a>
              <a href="?role=1&status=<?php echo $status_filter; ?>" style="text-decoration: none;">
                <button class="tab <?php echo $role_filter == '1' ? 'active' : ''; ?>">Admin</button>
              </a>
              <a href="?role=3&status=<?php echo $status_filter; ?>" style="text-decoration: none;">
                <button class="tab <?php echo $role_filter == '3' ? 'active' : ''; ?>">Khách hàng</button>
              </a>
              <a href="?role=2&status=<?php echo $status_filter; ?>" style="text-decoration: none;">
                <button class="tab <?php echo $role_filter == '2' ? 'active' : ''; ?>">Nhân viên</button>
              </a>
            </div>

            <button class="btn-add-user">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M8 3V13M3 8H13" stroke="white" stroke-width="2" stroke-linecap="round" />
              </svg>
              <a href="ThemNhanVien.php" style="color: white; text-decoration: none;">Thêm Tài Khoản</a>
            </button>
          </div>

          

          <div class="table-container">
            <table class="users-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>TÊN NGƯỜI DÙNG</th>
                  <th>EMAIL</th>
                  <th>VAI TRÒ</th>
                  <th>TRẠNG THÁI</th>
                  <th>HÀNH ĐỘNG</th>
                </tr>
              </thead>
              <tbody>
                <?php
                // DO TRUY VẤN ĐÃ ĐƯỢC CHẠY Ở TRÊN NÊN CHỈ CẦN LẶP DỮ LIỆU IN RA
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        
                        // Lấy 2 chữ cái đầu của tên để làm Avatar nhỏ
                        $nameParts = explode(' ', $row['hoVaTen']);
                        $initials = '';
                        if (count($nameParts) >= 2) {
                            $initials = strtoupper(substr(end($nameParts), 0, 1) . substr($nameParts[count($nameParts)-2], 0, 1));
                        } else {
                            $initials = strtoupper(substr($row['hoVaTen'], 0, 2));
                        }

                        // Xử lý hiển thị Vai trò
                        $roleName = "Chưa rõ";
                        $roleClass = "badge-blue"; // Màu mặc định
                        if ($row['maVaiTro'] == 1) {
                            $roleName = "Admin";
                            $roleClass = "role-admin";
                        } elseif ($row['maVaiTro'] == 2) {
                            $roleName = "Nhân viên";
                            $roleClass = "role-staff";
                        } elseif ($row['maVaiTro'] == 3) {
                            $roleName = "Khách hàng";
                            $roleClass = "role-customer";
                        }

                        // Xử lý hiển thị Trạng thái (Nút gạt toggle)
                        $checked = ($row['trangThaiHoatDong'] == 1) ? 'checked' : '';
                        
                        // ĐÓNG THẺ PHP ĐỂ DÙNG HTML THUẦN CHO DỄ ĐỌC
                        ?>
                        
                        <tr>
                          <td class="td-id"><?php echo htmlspecialchars($row['maNguoiDungCode']); ?></td>
                          <td class="td-user">
                            <span class="user-badge badge-blue"><?php echo htmlspecialchars($initials); ?></span>
                            <span class="user-name"><?php echo htmlspecialchars($row['hoVaTen']); ?></span>
                          </td>
                          <td class="td-email"><?php echo htmlspecialchars($row['email']); ?></td>
                          <td class="td-role">
                            <span class="role-badge <?php echo $roleClass; ?>"><?php echo htmlspecialchars($roleName); ?></span>
                          </td>
                          <td class="td-status">
                            <label class="toggle-switch">
                              <input type="checkbox" <?php echo $checked; ?> disabled />
                              <span class="toggle-slider"></span>
                            </label>
                          </td>
                          <td class="td-actions">
                            <a href="SuaTaiKhoan.php?id=<?php echo htmlspecialchars($row['maNguoiDungCode']); ?>" class="action-btn edit-btn" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                                  <svg viewBox="0 0 24 24" fill="none">
                                  <path
                                      d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"
                                      stroke="#1193D4"
                                      stroke-width="2"
                                  />
                                  <path
                                      d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z"
                                      fill="#1193D4"
                                  />
                                  </svg>
                              </a>
                            <button class="action-btn view-btn" 
                                    onclick="openProfileCard(this)"
                                    data-id="<?php echo htmlspecialchars($row['maNguoiDungCode']); ?>"
                                    data-name="<?php echo htmlspecialchars($row['hoVaTen']); ?>"
                                    data-email="<?php echo htmlspecialchars($row['email']); ?>"
                                    data-phone="<?php echo htmlspecialchars($row['soDienThoai'] ?? 'Chưa cập nhật'); ?>"
                                    data-role="<?php echo htmlspecialchars($roleName); ?>"
                                    data-roleclass="<?php echo htmlspecialchars($roleClass); ?>"
                                    data-status="<?php echo ($row['trangThaiHoatDong'] == 1) ? 'Đang hoạt động' : 'Đã khóa'; ?>"
                                    data-avatar="<?php echo !empty($row['anhDaiDien']) ? 'assets/images/users/' . $row['anhDaiDien'] : ''; ?>"
                                    data-initials="<?php echo htmlspecialchars($initials); ?>">
                              <svg viewBox="0 0 16 16" fill="none">
                                <path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="orange" stroke-width="1.5" />
                                <circle cx="8" cy="8" r="2" stroke="orange" stroke-width="1.5" />
                              </svg>
                            </button>
                            <button type="button" class="action-btn delete-btn" style="border: none; background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center;"
        onclick="openDeleteUserModal(<?php echo $row['maNguoiDung']; ?>, '<?php echo htmlspecialchars(addslashes($row['hoVaTen'])); ?>', '<?php echo htmlspecialchars(addslashes($row['email'])); ?>')">
    <svg viewBox="0 0 20 24" fill="none" style="width: 24px; height: 24px;">
        <path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#FF0000"/>
    </svg>
</button>
                          </td>
                        </tr>
                        
                        <?php // MỞ LẠI THẺ PHP ĐỂ TIẾP TỤC VÒNG LẶP
                    }
                } else {
                    echo '<tr><td colspan="6" style="text-align:center; padding: 20px;">Chưa có người dùng nào.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>

          <div class="pagination-section">
            <div class="pagination-info">Trang <?php echo $page; ?> trên <?php echo $total_pages; ?></div>
            <div class="pagination">
              <?php
              // Tạo đường dẫn cơ sở giữ lại bộ lọc hiện tại
              $base_url = "?role=$role_filter&status=$status_filter&page=";

              // NÚT PREV (Trở về trước)
              $prev_disabled = ($page <= 1) ? 'disabled' : '';
              $prev_page = $page - 1;
              echo '<button class="page-btn" '.$prev_disabled.' onclick="window.location.href=\''.$base_url.$prev_page.'\'">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </button>';

              // CÁC NÚT SỐ TRANG
              // Thuật toán để chỉ hiện tối đa 5 nút (ví dụ: 1 ... 4 5 6 ... 10)
              $start_page = max(1, $page - 1);
              $end_page = min($total_pages, $page + 1);

              if ($start_page > 1) {
                  echo '<button class="page-btn" onclick="window.location.href=\''.$base_url.'1\'">1</button>';
                  if ($start_page > 2) echo '<span class="page-dots">...</span>';
              }

              for ($i = $start_page; $i <= $end_page; $i++) {
                  $active_class = ($i == $page) ? 'active' : '';
                  echo '<button class="page-btn '.$active_class.'" onclick="window.location.href=\''.$base_url.$i.'\'">'.$i.'</button>';
              }

              if ($end_page < $total_pages) {
                  if ($end_page < $total_pages - 1) echo '<span class="page-dots">...</span>';
                  echo '<button class="page-btn" onclick="window.location.href=\''.$base_url.$total_pages.'\'">'.$total_pages.'</button>';
              }

              // NÚT NEXT (Đi tới sau)
              $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
              $next_page = $page + 1;
              echo '<button class="page-btn" '.$next_disabled.' onclick="window.location.href=\''.$base_url.$next_page.'\'">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </button>';
              ?>
            </div>
          </div>
        </div>
      </main>
    </div>
    <div id="profileCardModal" class="profile-modal-overlay">
      <div class="profile-card">
        <button class="close-card-btn" onclick="closeProfileCard()">&times;</button>
        
        <div class="profile-card-header">
          </div>
        
        <div class="profile-card-body">
          <div class="profile-avatar-wrapper">
            <img id="pc-avatar" src="" alt="Avatar" style="display:none;">
            <span id="pc-initials" class="user-badge" style="display:flex; width: 100%; height: 100%; font-size: 24px;"></span>
          </div>
          
          <h3 id="pc-name" class="profile-name">Nguyễn Văn A</h3>
          <span id="pc-role" class="role-badge">Admin</span>
          <p id="pc-id" class="profile-id">#USR-0000</p>
          
          <div class="profile-details">
            <div class="detail-item">
              <span class="detail-label">Email:</span>
              <span id="pc-email" class="detail-value">email@example.com</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Số điện thoại:</span>
              <span id="pc-phone" class="detail-value">090xxxxxxx</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Trạng thái:</span>
              <span id="pc-status" class="detail-value status-active">Đang hoạt động</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      function openProfileCard(btn) {
        // Lấy dữ liệu từ các thuộc tính data- của nút được bấm
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const email = btn.getAttribute('data-email');
        const phone = btn.getAttribute('data-phone');
        const role = btn.getAttribute('data-role');
        const roleClass = btn.getAttribute('data-roleclass');
        const status = btn.getAttribute('data-status');
        const avatarUrl = btn.getAttribute('data-avatar');
        const initials = btn.getAttribute('data-initials');

        // Đổ dữ liệu vào Modal
        document.getElementById('pc-id').innerText = id;
        document.getElementById('pc-name').innerText = name;
        document.getElementById('pc-email').innerText = email;
        document.getElementById('pc-phone').innerText = phone;
        document.getElementById('pc-status').innerText = status;
        
        // Set Vai trò
        const roleSpan = document.getElementById('pc-role');
        roleSpan.innerText = role;
        roleSpan.className = 'role-badge ' + roleClass;

        // Xử lý Avatar (nếu có ảnh thì hiện ảnh, không thì hiện chữ cái đầu)
        const imgEl = document.getElementById('pc-avatar');
        const initEl = document.getElementById('pc-initials');
        
        if (avatarUrl !== '') {
          imgEl.src = avatarUrl;
          imgEl.style.display = 'block';
          initEl.style.display = 'none';
        } else {
          imgEl.style.display = 'none';
          initEl.style.display = 'flex';
          initEl.innerText = initials;
          initEl.className = 'user-badge ' + roleClass; // Lấy màu background giống role
        }

        // Hiển thị Modal với hiệu ứng mờ
        document.getElementById('profileCardModal').classList.add('show');
      }

      function closeProfileCard() {
        document.getElementById('profileCardModal').classList.remove('show');
      }

      // Bấm ra ngoài vùng tối để đóng thẻ
      document.getElementById('profileCardModal').addEventListener('click', function(e) {
        if (e.target === this) {
          closeProfileCard();
        }
      });
      </script>
      <style>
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

<div id="deleteUserModal" class="del-overlay">
    <div class="del-modal">
        <div class="del-header">
            <div class="del-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                </svg>
            </div>
            <h2 class="del-title">Xóa tài khoản</h2>
        </div>

        <form action="" method="POST">
            <input type="hidden" name="action_delete_user" value="1">
            <input type="hidden" name="maNguoiDung" id="del_maNguoiDung" value="">

            <div class="del-body">
                <div class="del-desc">
                    <p>Bạn sắp xóa vĩnh viễn người dùng</p>
                    <p class="del-highlight" id="del_tenNguoiDung" style="font-size: 16px; margin: 4px 0;"></p>
                    <p>(Email: <span id="del_emailNguoiDung"></span>)</p>
                </div>

                <label class="del-confirm-box">
                    <input type="checkbox" name="xacNhanXoa" class="del-checkbox" id="del_checkbox_user" required onchange="toggleDeleteUserBtn()">
                    <span class="del-label">Tôi xác nhận muốn xóa tài khoản này</span>
                </label>
            </div>

            <div class="del-actions">
                <button type="button" class="btn-del-cancel" onclick="closeDeleteUserModal()">Hủy bỏ</button>
                <button type="submit" class="btn-del-submit" id="btn_submit_delete_user" disabled>Xóa vĩnh viễn</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeleteUserModal(id, name, email) {
        document.getElementById('del_maNguoiDung').value = id;
        document.getElementById('del_tenNguoiDung').innerText = '"' + name + '"';
        document.getElementById('del_emailNguoiDung').innerText = email;
        
        document.getElementById('del_checkbox_user').checked = false;
        document.getElementById('btn_submit_delete_user').disabled = true;

        document.getElementById('deleteUserModal').classList.add('show');
    }

    function closeDeleteUserModal() {
        document.getElementById('deleteUserModal').classList.remove('show');
    }

    function toggleDeleteUserBtn() {
        const checkbox = document.getElementById('del_checkbox_user');
        const btn = document.getElementById('btn_submit_delete_user');
        btn.disabled = !checkbox.checked;
    }

    document.getElementById('deleteUserModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteUserModal();
    });
</script>
  </body>
</html>
