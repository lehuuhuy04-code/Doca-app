<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
$idUser = $_SESSION['maNguoiDung'];

// 2. KÉO THÔNG TIN NGƯỜI DÙNG & HẠNG THÀNH VIÊN
$stmtUser = $pdo->prepare("
    SELECT n.*, h.tenHang 
    FROM nguoidung n 
    LEFT JOIN hangthanhvien h ON n.maHang = h.maHang 
    WHERE n.maNguoiDung = ?
");
$stmtUser->execute([$idUser]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// 3. TÍNH TỔNG CHI TIÊU (Các đơn hàng đã hoàn thành)
$stmtSpent = $pdo->prepare("SELECT SUM(tongTien) FROM donhang WHERE maNguoiDung = ? AND trangThaiDonHang = 'Hoàn thành'");
$stmtSpent->execute([$idUser]);
$totalSpent = $stmtSpent->fetchColumn() ?: 0;

// 4. KÉO DANH SÁCH THÚ CƯNG (Lấy 2 bé mới nhất để hiển thị tượng trưng)
$stmtPets = $pdo->prepare("SELECT * FROM thucungkhachhang WHERE maNguoiDung = ? ORDER BY maThuCungKhach DESC LIMIT 2");
$stmtPets->execute([$idUser]);
$pets = $stmtPets->fetchAll(PDO::FETCH_ASSOC);

// 5. KÉO ĐƠN HÀNG GẦN ĐÂY (Lấy 3 đơn mới nhất)
$stmtOrders = $pdo->prepare("SELECT * FROM donhang WHERE maNguoiDung = ? ORDER BY ngayDat DESC LIMIT 3");
$stmtOrders->execute([$idUser]);
$orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

// 6. KÉO LỊCH CHĂM SÓC SẮP TỚI (Lấy 2 lịch chưa hoàn thành)
$stmtCalendar = $pdo->prepare("
    SELECT l.*, tc.tenThuCung 
    FROM lichdat l 
    LEFT JOIN thucungkhachhang tc ON l.maThuCungKhach = tc.maThuCungKhach 
    WHERE l.maNguoiDung = ? AND l.ngayHen >= CURDATE() AND l.trangThai != 'Đã hủy' 
    ORDER BY l.ngayHen ASC LIMIT 2
");
$stmtCalendar->execute([$idUser]);
$calendars = $stmtCalendar->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Thông tin cá nhân - DoCa";
$page_css = "../assets/css/ThongTinCaNhan.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="<?= $page_css ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    <style>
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
            <div class="icon-button" onclick="window.location.href='GioHangCuaBan.php'" style="cursor: pointer;">
              <img src="../assets/icon/Basket.svg" alt="Giỏ hàng" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z" fill="#FBC02D"/>
              </svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= mb_substr($user['hoVaTen'], 0, 1, "UTF-8") ?></div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
          <div class="content-wrapper">
            
            <section class="profile-stats-section">
              <article class="profile-card">
                <div class="profile-image-wrapper">
                  <img src="<?= !empty($user['anhDaiDien']) ? '../assets/images/users/'.$user['anhDaiDien'] : 'https://ui-avatars.com/api/?name='.urlencode($user['hoVaTen']).'&background=0D8ABC&color=fff' ?>" alt="Avatar" class="profile-image" />
                  <div class="edit-badge" onclick="window.location.href='CapNhatHoSo.php'" style="cursor:pointer;">
                    <svg viewBox="0 0 14.02 16" fill="none">
                      <path d="M5.12111 2.16667L4.06556 3.94444L2.06556 4.38889L2.26 6.44444L0.898889 8L2.26 9.55556L2.06556 11.6111L4.06556 12.0556L5.12111 13.8333L7.01 13.0278L8.89889 13.8333L9.95444 12.0556L11.9544 11.6111L11.76 9.55556L13.1211 8L11.76 6.44444L11.9544 4.38889L9.95444 3.94444L8.89889 2.16667L7.01 2.97222L5.12111 2.16667ZM5.59333 3.58333L7.01 4.19444L8.45444 3.58333L9.23222 4.91667L10.76 5.27778L10.6211 6.83333L11.6489 8L10.6211 9.19444L10.76 10.75L9.23222 11.0833L8.42667 12.4167L7.01 11.8056L5.56556 12.4167L4.78778 11.0833L3.26 10.75L3.39889 9.19444L2.37111 8L3.39889 6.83333L3.26 5.25L4.78778 4.91667L5.59333 3.58333ZM6.42667 6.02778L9.56556 9.16667L8.78778 9.97222L6.42667 7.61111L5.23222 8.77778L4.45444 8L6.42667 6.02778Z" fill="white" transform="scale(1, -1) translate(0, -16)"/>
                    </svg>
                  </div>
                </div>
                <div class="profile-info">
                  <div class="profile-header">
                    <h2><?= htmlspecialchars($user['hoVaTen']) ?></h2>
                    <span class="vip-badge" style="<?= empty($user['tenHang']) ? 'background: #e2e8f0; color: #475569;' : '' ?>">
                        <?= htmlspecialchars($user['tenHang'] ?? 'THÀNH VIÊN MỚI') ?>
                    </span>
                  </div>
                  <p class="member-since">Khách hàng thành viên của DoCa</p>
                  <div class="profile-actions">
                    <button class="btn-edit" onclick="window.location.href='CapNhatHoSo.php'">Chỉnh sửa hồ sơ</button>
                    <button class="btn-change-password" onclick="window.location.href='DoiMatKhau.php'">Đổi mật khẩu</button>
                  </div>
                </div>
              </article>

              <div class="stats-cards">
                <div class="stat-card">
                  <div class="stat-icon stat-icon-points">
                    <img src="../assets/icon/ThongTinCaNhan/Icon-11.svg" alt="" />
                  </div>
                  <div class="stat-content">
                    <div class="stat-label">ĐIỂM TÍCH LŨY</div>
                    <div class="stat-value"><?= number_format($user['diemTichLuy']) ?> pts</div>
                  </div>
                </div>
                <div class="stat-card">
                  <div class="stat-icon stat-icon-money">
                    <img src="../assets/icon/ThongTinCaNhan/Icon-7.svg" alt="" />
                  </div>
                  <div class="stat-content">
                    <div class="stat-label">TỔNG CHI TIÊU</div>
                    <div class="stat-value"><?= number_format($totalSpent, 0, ',', '.') ?>đ</div>
                  </div>
                </div>
              </div>
            </section>

            <section class="pets-section">
              <div class="section-header">
                <h2>
                  <img src="../assets/icon/ThongTinCaNhan/Icon (1).svg" alt="" />
                  Thú cưng của tôi
                </h2>
                
              </div>

              <div class="pets-grid">
                <?php if(empty($pets)): ?>
                    <div style="grid-column: 1/-1; padding: 20px; text-align: center; color: #64748b; background: white; border-radius: 12px; border: 1px solid #e2e8f0;">
                        Bạn chưa cập nhật thú cưng nào. Hãy thêm ngay để tiện theo dõi sức khỏe nhé!
                    </div>
                <?php else: ?>
                    <?php foreach($pets as $p): 
                        $anhPet = !empty($p['anhThuCung']) ? '../assets/images/pets/'.$p['anhThuCung'] : '../assets/images/default-pet.png';
                        // Tính tuổi đơn giản
                        $tuoiStr = '';
                        if (!empty($p['ngaySinh'])) {
                            $diff = date_diff(date_create($p['ngaySinh']), date_create('today'));
                            if($diff->y > 0) $tuoiStr .= $diff->y . ' tuổi ';
                            if($diff->m > 0) $tuoiStr .= $diff->m . ' tháng';
                        }
                        if($tuoiStr == '') $tuoiStr = 'Chưa cập nhật';
                    ?>
                    <article class="pet-card">
                      <div class="pet-image" style="background-image: url('<?= $anhPet ?>'); background-size: cover; background-position: center;"></div>
                      <div class="pet-info">
                        <div class="pet-header">
                          <h3><?= htmlspecialchars($p['tenThuCung']) ?></h3>
                          <span class="pet-breed"><?= mb_strtoupper($p['loaiThuCung'], 'UTF-8') ?> <?= mb_strtoupper($p['giong'], 'UTF-8') ?></span>
                        </div>
                        <div class="pet-details">
                          <div class="pet-detail">
                            <img src="../assets/icon/ThongTinCaNhan/Icon-4.svg" alt="" />
                            <span><?= $tuoiStr ?></span>
                          </div>
                          <div class="pet-detail">
                            <img src="../assets/icon/ThongTinCaNhan/Icon-2.svg" alt="" />
                            <span><?= $p['canNang'] ? $p['canNang'] . ' kg' : 'Chưa cân' ?></span>
                          </div>
                        </div>
                        <button class="pet-action-btn" onclick="window.location.href='ChiTietThuCung.php?id=<?= $p['maThuCungKhach'] ?>'">Xem hồ sơ</button>
                      </div>
                    </article>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="add-pet-card" onclick="window.location.href='ThemThuCung.php'">
                  <div class="add-pet-icon">
                    <svg viewBox="0 0 36 44" fill="none"><path d="M16.5 20.5H7.5V23.5H16.5V32.5H19.5V23.5H28.5V20.5H19.5V11.5H16.5V20.5Z" fill="#A17C45" transform="scale(1, -1) translate(0, -44)"/></svg>
                  </div>
                  <p>Thêm thú cưng mới</p>
                </div>
              </div>
            </section>

            <section class="orders-calendar-section">
              <div class="orders-section">
                <h2>
                  <img src="../assets/icon/ThongTinCaNhan/Icon-10.svg" alt="" />
                  Đơn hàng gần đây
                </h2>
                <div class="orders-table-wrapper">
                  <table class="orders-table">
                    <thead>
                      <tr>
                        <th>MÃ ĐƠN</th>
                        <th>NGÀY ĐẶT</th>
                        <th>TỔNG CỘNG</th>
                        <th>TRẠNG THÁI</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if(empty($orders)): ?>
                        <tr><td colspan="4" style="text-align: center; padding: 20px;">Chưa có đơn hàng nào.</td></tr>
                      <?php else: ?>
                          <?php foreach($orders as $o): 
                              $statusClass = '';
                              if($o['trangThaiDonHang'] == 'Đã hủy') $statusClass = 'background: #fee2e2; color: #ef4444;';
                              elseif($o['trangThaiDonHang'] == 'Hoàn thành' || $o['trangThaiDonHang'] == 'Đã giao') $statusClass = 'background: #dcfce7; color: #0f766e;';
                              else $statusClass = 'background: #f8f7f5; color: #1d4ed8;';
                          ?>
                          <tr style="cursor:pointer;" onclick="window.location.href='DonHang.php?id=<?= $o['maDonHang'] ?>'">
                            <td class="order-id">#<?= $o['maDonCode'] ?></td>
                            <td class="order-date"><?= date('d/m/Y', strtotime($o['ngayDat'])) ?></td>
                            <td class="order-total"><?= number_format($o['tongTien'], 0, ',', '.') ?>đ</td>
                            <td>
                              <span class="status-badge" style="<?= $statusClass ?>"><?= $o['trangThaiDonHang'] ?></span>
                            </td>
                          </tr>
                          <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                  <div class="table-footer">
                    <a href="LichSuDonHang.php" class="view-all-link">Xem tất cả đơn hàng</a>
                  </div>
                </div>
              </div>

              <div class="calendar-section">
                <h2>
                  <img src="../assets/icon/ThongTinCaNhan/Icon-9.svg" alt="" />
                  Lịch chăm sóc sắp tới
                </h2>
                <div class="calendar-items">
                  <?php if(empty($calendars)): ?>
                    <div style="padding: 20px; text-align: center; color: #64748b;">Bạn không có lịch hẹn nào sắp tới.</div>
                  <?php else: ?>
                      <?php foreach($calendars as $idx => $cal): 
                          $isHighPriority = ($idx == 0) ? 'priority-high' : ''; // Lịch gần nhất cho viền đỏ
                      ?>
                      <div class="calendar-item <?= $isHighPriority ?>">
                        <div class="calendar-date">
                          <div class="date-month">Tháng <?= date('m', strtotime($cal['ngayHen'])) ?></div>
                          <div class="date-day"><?= date('d', strtotime($cal['ngayHen'])) ?></div>
                        </div>
                        <div class="calendar-details">
                          <h3><?= htmlspecialchars($cal['ghiChu'] ?: 'Khám định kỳ') ?></h3>
                          <p>Thú cưng: <strong><?= htmlspecialchars($cal['tenThuCung']) ?></strong></p>
                        </div>
                        <div class="calendar-action">
                           <span style="font-size:12px; font-weight: bold; color:#ef4444;"><?= date('H:i', strtotime($cal['gioHen'])) ?></span>
                        </div>
                      </div>
                      <?php endforeach; ?>
                  <?php endif; ?>
                  <button class="calendar-add-btn" onclick="window.location.href='LichChamSoc.php'">Xem toàn bộ lịch trình</button>
                </div>
              </div>
            </section>
            
          </div>
        </div>
      </main>
    </div>
</body>
</html>