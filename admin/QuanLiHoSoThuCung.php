<?php
require_once 'connect.php'; 

// --- ĐOẠN CODE XỬ LÝ XÓA TỔNG QUÁT ---
if (isset($_GET['idXoa'])) {
    $id = $_GET['idXoa'];
    
    // 1. Xóa ảnh liên quan trong bảng anhthucung trước để tránh lỗi khóa ngoại
    $sql_del_img = "DELETE FROM anhthucung WHERE maThuCung = $id";
    $conn->query($sql_del_img);

    // 2. Xóa lịch sử tiêm phòng (nếu có)
    $sql_del_history = "DELETE FROM lichsutiemphong WHERE maThuCung = $id";
    $conn->query($sql_del_history);
    
    // 3. Cuối cùng mới xóa thú cưng trong bảng chính
    $sql_delete = "DELETE FROM thucung WHERE maThuCung = $id";
    
    if ($conn->query($sql_delete) === TRUE) {
        echo "<script>alert('Đã xóa thú cưng thành công!'); window.location.href = 'QuanLiHoSoThuCung.php';</script>";
    } else {
        echo "<script>alert('Lỗi: Không thể xóa thú cưng này do dính dữ liệu hóa đơn!'); window.location.href = 'QuanLiHoSoThuCung.php';</script>";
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
    <link rel="stylesheet" href="QuanLiHoSoThuCung.css" />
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

      <main class="main-content">
      
        <?php 
          $page_title = "Quản lý người dùng và tài khoản";
          include '../includes/topbar.php'; 
        ?>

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

          <form method="GET" class="filters-section" id="filterForm">
            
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
          </form>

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
                // IN DỮ LIỆU SAU KHI ĐÃ LỌC
                if ($result_pets && $result_pets->num_rows > 0) {
                    while ($row = $result_pets->fetch_assoc()) {
                        
                        // Xử lý Loài (Dựa vào SKU)
                        $loaiThuCung = "Khác";
                        if (strpos($row['sku'], 'DOG') !== false) {
                            $loaiThuCung = "Chó";
                        } elseif (strpos($row['sku'], 'CAT') !== false) {
                            $loaiThuCung = "Mèo";
                        }

                        // Xử lý Ảnh đại diện
                        $anhDaiDien = !empty($row['duongDanAnh']) ? '../' . $row['duongDanAnh'] : '/icon/Admin/QuanLyThuCung/6.png';

                        // Xử lý Trạng thái (Màu sắc)
                        $trangThai = $row['trangThai']; 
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
                            <span class="type-badge"><?php echo $loaiThuCung; ?></span>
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
                                    data-sku="<?php echo htmlspecialchars($row['sku']); ?>"
                                    data-type="<?php echo $loaiThuCung; ?>"
                                    data-status="<?php echo htmlspecialchars($trangThai); ?>"
                                    data-statusclass="<?php echo $statusClass; ?>"
                                    data-origin="<?php echo htmlspecialchars($row['nguonGoc'] ?? 'Đang cập nhật'); ?>"
                                    data-weight="<?php echo htmlspecialchars($row['canNang'] ?? '0'); ?> kg"
                                    data-dob="<?php echo htmlspecialchars($row['ngaySinh'] ?? 'Đang cập nhật'); ?>"
                                    data-price="<?php echo number_format($row['giaGoc'], 0, ',', '.'); ?> VNĐ"
                                    data-traits="<?php echo htmlspecialchars($row['tinhCach'] ?? 'Chưa cập nhật'); ?>"
                                    data-avatar="<?php echo htmlspecialchars($anhDaiDien); ?>">
                              <svg viewBox="0 0 16 16" fill="none">
                                <path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="orange" stroke-width="1.5" />
                                <circle cx="8" cy="8" r="2" stroke="orange" stroke-width="1.5" />
                              </svg>
                            </button>
                            <a href="XoaThuCung.php?id=<?php echo $row['maThuCung']; ?>" class="action-btn delete-btn" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                              <svg viewBox="0 0 20 24" fill="none">
                                  <path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#FF0000"/>
                              </svg>
                          </a>
                          </td>
                        </tr>
                        <?php 
                    }
                } else {
                    echo '<tr><td colspan="5" style="text-align:center; padding: 30px; color: #64748B;">Không tìm thấy thú cưng nào phù hợp.</td></tr>';
                }
                ?>
              </tbody>
              <?php
              // Lấy danh sách thú cưng từ database để hiển thị động
              $sql_get_pets = "SELECT * FROM thucung ORDER BY maThuCung DESC";
              $result_pets = $conn->query($sql_get_pets);
              ?>
            </table>
          </div>

          <!-- Footer Info -->
          <div class="table-footer">
            <div class="footer-info">HIỂN THỊ 1 TRÊN 200 KẾT QUẢ</div>
            <div class="pagination">
              <button class="page-btn" disabled>
                <svg viewBox="0 0 16 16" fill="none">
                  <path
                    d="M10 12L6 8L10 4"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                </svg>
              </button>
              <button class="page-btn active">1</button>
              <button class="page-btn">2</button>
              <button class="page-btn">3</button>
              <button class="page-btn">4</button>
              <button class="page-btn">
                <svg viewBox="0 0 16 16" fill="none">
                  <path
                    d="M6 12L10 8L6 4"
                    stroke="currentColor"
                    stroke-width="1.5"
                  />
                </svg>
              </button>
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
  </body>
</html>
