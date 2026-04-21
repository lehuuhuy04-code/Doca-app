<?php 
session_start();
require_once '../includes/db_connect.php'; 

// Kiểm tra đăng nhập
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$idUser = $_SESSION['maNguoiDung'];

// 1. LẤY THÔNG KÊ SỐ LƯỢNG CHO BỘ LỌC SIDEBAR
$sql_stats = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN loaiThuCung = 'Chó' THEN 1 ELSE 0 END) as total_cho,
                SUM(CASE WHEN loaiThuCung = 'Mèo' THEN 1 ELSE 0 END) as total_meo
              FROM thucungkhachhang 
              WHERE maNguoiDung = :idUser";
$stmt_stats = $pdo->prepare($sql_stats);
$stmt_stats->execute(['idUser' => $idUser]);
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

$total_pets = $stats['total'] ?? 0;
$total_dogs = $stats['total_cho'] ?? 0;
$total_cats = $stats['total_meo'] ?? 0;

// 2. LẤY DANH SÁCH THÚ CƯNG CỦA KHÁCH + NGÀY KHÁM GẦN NHẤT/SẮP TỚI TỪ BẢNG LỊCH ĐẶT
$sql_pets = "SELECT tc.*, 
                (SELECT ngayHen FROM lichdat WHERE maThuCungKhach = tc.maThuCungKhach AND ngayHen <= CURDATE() AND trangThai = 'Đã hoàn thành' ORDER BY ngayHen DESC LIMIT 1) as lanKhamCuoi,
                (SELECT ngayHen FROM lichdat WHERE maThuCungKhach = tc.maThuCungKhach AND ngayHen > CURDATE() AND trangThai != 'Đã hủy' ORDER BY ngayHen ASC LIMIT 1) as henKhamTiepTheo
             FROM thucungkhachhang tc
             WHERE tc.maNguoiDung = :idUser
             ORDER BY tc.maThuCungKhach DESC";
$stmt_pets = $pdo->prepare($sql_pets);
$stmt_pets->execute(['idUser' => $idUser]);
$danhSachThuCung = $stmt_pets->fetchAll(PDO::FETCH_ASSOC);

$count_khoe_manh = 0;
$count_theo_doi = 0;
$count_tiem_phong = 0;

if (isset($danhSachThuCung) && count($danhSachThuCung) > 0) {
    foreach ($danhSachThuCung as $pet) {
        // Đếm trạng thái sức khỏe
        $tinhTrang = $pet['tinhTrangSucKhoe'] ?? 'Khỏe mạnh';
        if ($tinhTrang == 'Khỏe mạnh') {
            $count_khoe_manh++;
        } elseif ($tinhTrang == 'Cần theo dõi' || $tinhTrang == 'Đang bệnh' || $tinhTrang == 'Yếu') {
            $count_theo_doi++;
        }

        // Đếm cảnh báo tiêm phòng (Dưới 15 ngày hoặc quá hạn)
        if (!empty($pet['ngayTiemTiepTheo'])) {
            $ngayTiem = new DateTime($pet['ngayTiemTiepTheo']);
            $now = new DateTime();
            $daysLeft = (int)$now->diff($ngayTiem)->format('%R%a');
            if ($daysLeft <= 15) {
                $count_tiem_phong++;
            }
        }
    }
}

$page_title = "Thú cưng của tôi";
$page_css = "../assets/css/ThuCungCuaToi.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($page_title) ? $page_title : 'DoCa - Thú cưng thuần chủng'; ?></title>
    
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo $page_css; ?>">
    <?php endif; ?>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    
    <style>
        /* Khóa hiệu ứng "bóng nảy" (rubber-banding) kéo trang xuống khi cuộn chuột quá đà */
        html, body {
            overscroll-behavior-y: none;
            margin: 0;
            padding: 0;
        }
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
            <div class="icon-button">
              <img src="../assets/icon/Basket.svg" alt="" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none">
                <path
                  d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z"
                  fill="#FBC02D"
                />
              </svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
            <div class="content-area">
              <aside class="filter-sidebar">
                <div class="filter-section">
                  <h3 class="filter-title">
                    <img src="../assets/icon/ThuCungCuaToi/1.svg" alt="" />
                    Bộ lọc
                  </h3>
                  <div class="filter-options">
                    <button class="filter-btn active">
                      <img src="../assets/icon/ThuCungCuaToi/2.svg" alt="" />
                      <span>Tất cả thú cưng</span>
                      <span class="badge"><?= $total_pets ?></span>
                    </button>
                    <button class="filter-btn">
                      <img src="../assets/icon/ThuCungCuaToi/3.svg" alt="" />
                      <span>Chó</span>
                      <span class="count"><?= $total_dogs ?></span>
                    </button>
                    <button class="filter-btn">
                      <img src="../assets/icon/ThuCungCuaToi/3.svg" alt="" />
                      <span>Mèo</span>
                      <span class="count"><?= $total_cats ?></span>
                    </button>
                  </div>
                </div>
              </aside>

              <div class="main-content-area">
                <div class="page-header">
                  <div class="header-text">
                    <h1>Thú cưng của tôi</h1>
                    <p>
                      Quản lý sức khỏe và lịch trình sinh hoạt của các thành viên
                      bốn chân.
                    </p>
                  </div>
                  <div class="view-toggle"></div>
                </div>

                <div class="filter-pills">
                  <button class="pill active" data-filter="all">Tất cả</button>
                  <button class="pill" data-filter="khoe-manh">
                    Khỏe mạnh
                    <span class="pill-badge green"><?= $count_khoe_manh ?></span>
                  </button>
                  <button class="pill" data-filter="theo-doi">
                    Cần theo dõi
                    <span class="pill-badge orange"><?= $count_theo_doi ?></span>
                  </button>
                  <button class="pill" data-filter="tiem-phong">
                    Sắp tiêm phòng
                    <span class="pill-badge red"><?= $count_tiem_phong ?></span>
                  </button>
                </div>

                <div class="pets-grid">
                  <?php if (count($danhSachThuCung) > 0): ?>
                      <?php foreach ($danhSachThuCung as $pet): ?>
                      <?php 
                          // 1. TÍNH TUỔI THÚ CƯNG
                          $tuoiStr = 'Chưa rõ';
                          if (!empty($pet['ngaySinh'])) {
                              $dob = new DateTime($pet['ngaySinh']);
                              $now = new DateTime();
                              $diff = $now->diff($dob);
                              $tuoiStr = '';
                              if ($diff->y > 0) $tuoiStr .= $diff->y . ' tuổi ';
                              if ($diff->m > 0) $tuoiStr .= $diff->m . ' tháng';
                              if ($tuoiStr === '') $tuoiStr = $diff->d . ' ngày';
                          }

                          // 2. XỬ LÝ TRẠNG THÁI VÀ MÀU SẮC BADGE
                          $tinhTrang = $pet['tinhTrangSucKhoe'] ?? 'Khỏe mạnh';
                          $badgeClass = 'green';
                          if ($tinhTrang == 'Cần theo dõi') $badgeClass = 'orange';
                          if ($tinhTrang == 'Đang bệnh' || $tinhTrang == 'Yếu') $badgeClass = 'red';

                          // 3. XỬ LÝ CẢNH BÁO TIÊM PHÒNG (Dựa vào ngayTiemTiepTheo)
                          $warning = null;
                          if (!empty($pet['ngayTiemTiepTheo'])) {
                              $ngayTiem = new DateTime($pet['ngayTiemTiepTheo']);
                              $now = new DateTime();
                              $daysLeft = (int)$now->diff($ngayTiem)->format('%R%a'); 
                              
                              if ($daysLeft < 0) {
                                  $warning = ['class' => 'red', 'msg' => 'CẢNH BÁO: QUÁ HẠN TIÊM PHÒNG'];
                              } elseif ($daysLeft <= 15) {
                                  $warning = ['class' => 'orange', 'msg' => 'SẮP ĐẾN HẠN TIÊM PHÒNG (' . $daysLeft . ' ngày)'];
                              }
                          }

                          // 4. XỬ LÝ ẢNH ĐẠI DIỆN
                          $anhDaiDien = !empty($pet['anhThuCung']) ? '../assets/images/pets/' . $pet['anhThuCung'] : '../assets/images/default-pet.png';
                          
                          // 5. KHỞI TẠO DATA ĐỂ JAVASCRIPT LỌC
                          $data_status = ($tinhTrang == 'Khỏe mạnh') ? 'khoe-manh' : 'theo-doi';
                          $data_warning = ($warning) ? 'tiem-phong' : 'none';
                      ?>
                      
                      <a href="ChiTietThuCung.php?id=<?= $pet['maThuCungKhach'] ?>" class="pet-item-link" data-status="<?= $data_status ?>" data-warning="<?= $data_warning ?>" style="text-decoration: none; color: inherit; display: block;">
                          <div class="pet-card">
                              <div class="pet-image">
                                  <img src="<?= htmlspecialchars($anhDaiDien) ?>" alt="<?= htmlspecialchars($pet['tenThuCung']) ?>" />
                                  <div class="status-badge <?= $badgeClass ?>"><?= mb_strtoupper($tinhTrang, 'UTF-8') ?></div>
                                  
                                  <button class="favorite-btn" title="Tùy chọn" onclick="event.preventDefault();">
                                      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#1D160C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                          <circle cx="12" cy="5" r="1"></circle>
                                          <circle cx="12" cy="12" r="1"></circle>
                                          <circle cx="12" cy="19" r="1"></circle>
                                      </svg>
                                  </button>
                              </div>
                              
                              <div class="pet-info">
                                  <div class="pet-header">
                                      <div>
                                          <h3 class="pet-name"><?= htmlspecialchars($pet['tenThuCung']) ?></h3>
                                          <p class="pet-breed"><?= htmlspecialchars($pet['giong'] ?? 'Đang cập nhật') ?> • <?= htmlspecialchars($pet['gioiTinh'] ?? 'Không rõ') ?></p>
                                      </div>
                                      <span class="pet-age"><?= $tuoiStr ?></span>
                                  </div>

                                  <?php if ($warning): ?>
                                  <div class="warning-banner" style="border-color: <?= $warning['class'] == 'red' ? '#fee2e2' : '#fed7aa' ?>;">
                                      <svg viewBox="0 0 24 24" fill="<?= $warning['class'] == 'red' ? '#dc2626' : '#ea580c' ?>" style="width: 16px; height: 16px;"><path d="M12 2L1 21h22L12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
                                      <span style="color: <?= $warning['class'] == 'red' ? '#b91c1c' : '#c2410c' ?>;"><?= $warning['msg'] ?></span>
                                  </div>
                                  <?php endif; ?>

                                  <div class="pet-footer">
                                      <div class="pet-date">
                                          <img src="../assets/icon/ThuCungCuaToi/4.svg" alt="" />
                                          <?php if (!empty($pet['henKhamTiepTheo'])): ?>
                                              <span style="color: #ea580c; font-weight: 600;">Hẹn khám: <?= date('d/m/Y', strtotime($pet['henKhamTiepTheo'])) ?></span>
                                          <?php elseif (!empty($pet['lanKhamCuoi'])): ?>
                                              <span>Khám cuối: <?= date('d/m/Y', strtotime($pet['lanKhamCuoi'])) ?></span>
                                          <?php else: ?>
                                              <span>Chưa có lịch sử khám</span>
                                          <?php endif; ?>
                                      </div>
                                      <div class="pet-actions">
                                          <button class="action-btn" title="Hồ sơ y tế">
                                              <img src="../assets/icon/ThuCungCuaToi/5.svg" alt="" />
                                          </button>
                                          <button class="action-btn" title="Chế độ dinh dưỡng">
                                              <img src="../assets/icon/ThuCungCuaToi/6.svg" alt="" />
                                          </button>
                                          <button class="action-btn primary" title="Đặt lịch Spa/Khám">
                                              <img src="../assets/icon/ThuCungCuaToi/7.svg" alt="" />
                                          </button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </a>
                      <?php endforeach; ?>
                  <?php endif; ?>

                  <div class="add-pet-card" onclick="window.location.href='ThemThuCung.php'">
                      <button class="add-pet-btn">
                          <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                          <circle cx="24" cy="24" r="24" fill="#F1F5F9" />
                          <path fill="#94A3B8" d="M24 16v16M16 24h16" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" />
                          </svg>
                          <h3>Thêm thú cưng mới</h3>
                          <p>Cập nhật hồ sơ thành viên mới nhất</p>
                      </button>
                  </div>
                </div> </div> </div> </div> </main> </div> <script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterPills = document.querySelectorAll('.pill');
        const petCards = document.querySelectorAll('.pet-item-link');

        filterPills.forEach(pill => {
            pill.addEventListener('click', function() {
                // 1. Đổi màu nút (Xóa active cũ, thêm active vào nút mới bấm)
                filterPills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');

                // 2. Lấy giá trị bộ lọc
                const filterValue = this.getAttribute('data-filter');

                // 3. Duyệt qua từng thẻ Pet và quyết định Ẩn/Hiện
                petCards.forEach(card => {
                    const status = card.getAttribute('data-status');
                    const warning = card.getAttribute('data-warning');

                    if (filterValue === 'all') {
                        card.style.display = 'block';
                    } else if (filterValue === 'tiem-phong') {
                        if (warning === 'tiem-phong') {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    } else {
                        if (status === filterValue) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        });
    });
    </script>
</body>
</html>