<?php
require_once 'connect.php'; 
require_once 'auth.php'; // 1. CHÈN HỆ THỐNG PHÂN QUYỀN

// 2. YÊU CẦU QUYỀN XEM: Không có quyền là bị đá văng ngay
requirePermission('QL_THUCUNG');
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
        <?php include '../includes/header-admin.php'; ?>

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

            <?php if (hasPermission('QL_THUCUNG', 'them')): ?>
            <a href="ThemThuCung.php" style="text-decoration: none;">
              <button type="button" class="btn-add-user" style="display: flex; align-items: center; justify-content: center; gap: 8px; background-color: #FF9800; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                <svg viewBox="0 0 16 16" fill="none" style="width: 16px; height: 16px;">
                  <path d="M8 3V13M3 8H13" stroke="white" stroke-width="2" stroke-linecap="round" />
                </svg>
                Thêm Thú Cưng
              </button>
            </a>
            <?php endif; ?>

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
                                        <?php if (hasPermission('QL_THUCUNG', 'sua')): ?>
                                        <a href="SuaThuCung.php?id=<?php echo $row['maThuCung']; ?>" class="action-btn edit-btn" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#1193D4" stroke-width="2"/>
                                                <path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#1193D4"/>
                                            </svg>
                                        </a>
                                        <?php endif; ?>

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

                                        <?php if (hasPermission('QL_THUCUNG', 'xoa')): ?>
                                        <button type="button" class="action-btn delete-btn" style="border: none; background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                                                onclick="openDeleteModal(<?php echo $row['maThuCung']; ?>, '<?php echo htmlspecialchars(addslashes($row['tenGiong'])); ?>', '<?php echo htmlspecialchars(addslashes($row['sku'] ?? 'Chưa cập nhật')); ?>')">
                                            <svg viewBox="0 0 20 24" fill="none">
                                                <path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#FF0000"/>
                                            </svg>
                                        </button>
                                        <?php endif; ?>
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
