<?php
require_once 'connect.php'; 
require_once 'auth.php';
requirePermission('QL_NHANVIEN');
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete_user'])) {
    if (hasPermission('QL_NHANVIEN', 'xoa')) {
        if (isset($_POST['xacNhanXoa'])) {
            $id_delete = $conn->real_escape_string($_POST['maNguoiDung']);
            $sql_delete = "DELETE FROM nguoidung WHERE maNguoiDungCode = '$id_delete'";
            
            if ($conn->query($sql_delete) === TRUE) {
                echo "<script>alert('Xóa tài khoản thành công!'); window.location.href = 'QuanLyNguoiDung&TaiKhoan.php';</script>";
                exit;
            } else {
                echo "<script>alert('Lỗi khi xóa: " . $conn->error . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Bạn không có quyền thực hiện hành động này!');</script>";
    }
}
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
        <?php include '../includes/header-admin.php'; ?>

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

            <?php if (hasPermission('QL_NHANVIEN', 'them')): ?>
              <a href="ThemNhanVien.php" style="text-decoration: none; display: inline-block;">
                  <button class="btn-add-user" style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                      <path d="M8 3V13M3 8H13" stroke="white" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span style="color: white;">Thêm Tài Khoản</span>
                  </button>
              </a>
            <?php endif; ?>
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

                        // XỬ LÝ HIỂN THỊ VAI TRÒ CHUẨN 5 CHỨC VỤ MỚI
                        $roleName = "Chưa rõ";
                        $roleClass = "badge-blue"; // Màu mặc định
                        
                        switch ($row['maVaiTro']) {
                            case 1:
                                $roleName = "Admin";
                                $roleClass = "role-admin";
                                break;
                            case 2:
                                $roleName = "Quản lý cửa hàng";
                                $roleClass = "role-admin"; // Có thể dùng chung màu với Admin hoặc đổi class CSS khác
                                break;
                            case 3:
                                $roleName = "Nhân viên Bán hàng";
                                $roleClass = "role-staff";
                                break;
                            case 4:
                                $roleName = "Nhân viên Kho";
                                $roleClass = "role-staff";
                                break;
                            case 5:
                                $roleName = "Khách hàng";
                                $roleClass = "role-customer";
                                break;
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
                          <td class="td-actions" style="text-align: center;">
                            <div class="action-buttons" style="display: flex; gap: 10px; justify-content: center;">
                              
                              <?php if (hasPermission('QL_NHANVIEN', 'sua')): ?>
                              <a href="SuaTaiKhoan.php?id=<?php echo htmlspecialchars($row['maNguoiDungCode']); ?>" style="text-decoration:none; display:flex; align-items:center;" title="Sửa tài khoản">
                                  <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#0ea5e9" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#0ea5e9"/></svg>
                              </a>
                              <?php endif; ?>
                              <button style="border:none; background:none; cursor:pointer;" title="Xem chi tiết" 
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
                                  <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                              </button>


                              <?php if (hasPermission('QL_NHANVIEN', 'xoa')): ?>
                                <button type="button" style="border:none; background:none; cursor:pointer; display:flex; align-items:center;" title="Xóa tài khoản"
                                        onclick="openDeleteUserModal('<?php echo htmlspecialchars($row['maNguoiDungCode']); ?>', '<?php echo htmlspecialchars(addslashes($row['hoVaTen'])); ?>', '<?php echo htmlspecialchars(addslashes($row['email'])); ?>')">
                                    <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 22px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                                </button>
                                <?php endif; ?>

                            </div>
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
<style>
        .del-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s ease; }
        .del-overlay.show { opacity: 1; visibility: visible; }
        .del-modal { background-color: white; width: 420px; max-width: 90%; border-radius: 16px; box-shadow: 0px 25px 50px -12px rgba(0, 0, 0, 0.25); transform: scale(0.95); transition: transform 0.3s ease; overflow: hidden; font-family: 'Inter', sans-serif;}
        .del-overlay.show .del-modal { transform: scale(1); }
        .del-header { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 24px 16px 24px; gap: 16px; }
        .del-icon { width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 8px rgba(254, 226, 226, 0.5); }
        .del-title { font-weight: 800; font-size: 18px; color: #0f172a; text-align: center; margin: 0;}
        .del-body { padding: 0 24px 24px 24px; text-align: center; }
        .del-desc { font-weight: 500; font-size: 14px; line-height: 20px; color: #64748b; margin-bottom: 24px; }
        .del-highlight { font-weight: 800; color: #0f172a; font-size: 16px; display: block; margin: 4px 0;}
        .del-confirm-box { display: flex; align-items: center; gap: 12px; padding: 12px 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: background-color 0.2s; text-align: left; }
        .del-confirm-box:hover { background-color: #f1f5f9; }
        .del-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #ef4444; flex-shrink: 0;}
        .del-label { font-weight: 600; font-size: 13px; color: #334155; }
        .del-actions { display: flex; gap: 12px; padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; }
        .btn-del-cancel { flex: 1; padding: 12px; border-radius: 8px; font-weight: 700; font-size: 14px; background: white; border: 1px solid #cbd5e1; color: #475569; cursor: pointer; transition: 0.2s; }
        .btn-del-cancel:hover { background: #f1f5f9; }
        .btn-del-submit { flex: 1; padding: 12px; border-radius: 8px; font-weight: 700; font-size: 14px; background: #ef4444; border: none; color: white; cursor: pointer; transition: 0.2s; }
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
                        Bạn sắp xóa vĩnh viễn người dùng
                        <span class="del-highlight" id="del_tenNguoiDung"></span>
                        <span style="font-size: 13px;">(Email: <span id="del_emailNguoiDung"></span>)</span>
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
            
            // Reset form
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

        // Bấm ra ngoài bóng mờ thì đóng Modal
        document.getElementById('deleteUserModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteUserModal();
        });
    </script>
  </body>
</html>
