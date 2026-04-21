<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
$idUser = $_SESSION['maNguoiDung'];

// 2. KÉO THÔNG TIN NGƯỜI DÙNG
$stmtUser = $pdo->prepare("SELECT * FROM nguoidung WHERE maNguoiDung = ?");
$stmtUser->execute([$idUser]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$currentPoints = $user['diemTichLuy'] ?? 0;

// 3. THUẬT TOÁN TÍNH HẠNG THÀNH VIÊN VÀ TIẾN TRÌNH
$stmtTiers = $pdo->query("SELECT * FROM hangthanhvien ORDER BY diemToiThieu ASC");
$tiers = $stmtTiers->fetchAll(PDO::FETCH_ASSOC);

$currentTierName = 'Thành viên Mới';
$nextTierName = '';
$nextTierPoints = 0;
$pointsNeeded = 0;
$progressPercent = 0;

foreach ($tiers as $index => $tier) {
    if ($currentPoints >= $tier['diemToiThieu']) {
        $currentTierName = $tier['tenHang'];
        // Xác định hạng tiếp theo
        if (isset($tiers[$index + 1])) {
            $nextTierName = $tiers[$index + 1]['tenHang'];
            $nextTierPoints = $tiers[$index + 1]['diemToiThieu'];
        } else {
            $nextTierName = 'MAX'; // Đã đạt hạng cao nhất (Kim Cương)
        }
    }
}

if ($nextTierName !== 'MAX' && $nextTierName !== '') {
    $pointsNeeded = $nextTierPoints - $currentPoints;
    // Tính phần trăm (%): (Điểm hiện tại / Điểm cần để lên hạng) * 100
    $progressPercent = min(100, round(($currentPoints / $nextTierPoints) * 100));
} else {
    $progressPercent = 100;
    $pointsNeeded = 0;
}

// 4. KÉO DANH SÁCH VOUCHER ĐANG KÍCH HOẠT
$stmtVouchers = $pdo->query("SELECT * FROM magiamgia WHERE trangThai = 'Kích hoạt' AND ngayKetThuc >= NOW() ORDER BY ngayKetThuc ASC LIMIT 4");
$vouchers = $stmtVouchers->fetchAll(PDO::FETCH_ASSOC);

// 5. KÉO LỊCH SỬ TÍCH ĐIỂM (Giả lập từ các Đơn hàng đã Hoàn thành)
$stmtHistory = $pdo->prepare("
    SELECT maDonCode, ngayDat, tongTien 
    FROM donhang 
    WHERE maNguoiDung = ? AND trangThaiDonHang = 'Hoàn thành'
    ORDER BY ngayDat DESC LIMIT 4
");
$stmtHistory->execute([$idUser]);
$history = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Membership - DoCa";
$page_css = "../assets/css/MemBerShip.css";  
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
              <img src="../assets/icon/Basket.svg" alt="" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z" fill="#FBC02D"/>
              </svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
          <div class="content-wrapper">
            <div class="content-columns">
              
              <div class="left-column">
                
                <div class="welcome-card">
                  <div class="welcome-header">
                    <div class="avatar-badge">
                      <img src="<?= !empty($user['anhDaiDien']) ? '../assets/images/users/'.$user['anhDaiDien'] : 'https://ui-avatars.com/api/?name='.urlencode($user['hoVaTen']).'&background=0D8ABC&color=fff' ?>" alt="User" />
                    </div>
                    <div class="welcome-info">
                      <div class="welcome-text">CHÀO MỪNG TRỞ LẠI,</div>
                      <h2 class="user-fullname"><?= htmlspecialchars($user['hoVaTen']) ?></h2>
                      <div class="member-info">
                        <span class="member-tier">
                          <img src="../assets/icon/MemBerShip/Icon-10.svg" alt="" />
                          HẠNG <?= mb_strtoupper($currentTierName, 'UTF-8') ?>
                        </span>
                        <span class="member-id">#ID<?= $user['maNguoiDung'] ?></span>
                      </div>
                    </div>
                    <div class="points-card">
                      <div class="points-label">Điểm thưởng hiện tại</div>
                      <div class="points-display">
                        <span class="points-number"><?= number_format($currentPoints) ?></span>
                        <span class="points-text">Điểm</span>
                      </div>
                      <div class="points-earned">
                        <img src="../assets/icon/MemBerShip/Icon-8.svg" alt="" />
                        <span>Tích lũy từ đơn hàng</span>
                      </div>
                    </div>
                  </div>
                  
                  <div class="progress-section">
                    <div class="progress-header">
                      <div class="progress-text">
                        <?php if ($nextTierName === 'MAX'): ?>
                            <div class="progress-title">Bạn đã đạt hạng cao nhất!</div>
                            <div class="progress-subtitle">Tiếp tục mua sắm để duy trì đặc quyền hạng Kim Cương.</div>
                        <?php else: ?>
                            <div class="progress-title">Tiến trình thăng hạng <?= $nextTierName ?></div>
                            <div class="progress-subtitle">Còn <strong><?= number_format($pointsNeeded) ?> điểm</strong> nữa để đạt quyền lợi mới</div>
                        <?php endif; ?>
                      </div>
                      <div class="progress-percent"><?= $progressPercent ?>%</div>
                    </div>
                    <div class="progress-bar">
                      <div class="progress-fill" style="width: <?= $progressPercent ?>%"></div>
                    </div>
                  </div>
                </div>

                <div class="vouchers-section">
                  <div class="section-header">
                    <h3>Voucher hiện có</h3>
                    <button class="btn-see-all">Xem tất cả</button>
                  </div>
                  <div class="vouchers-grid">
                    <?php if(empty($vouchers)): ?>
                        <p style="padding: 10px; color: #64748b;">Hiện chưa có mã giảm giá nào khả dụng.</p>
                    <?php else: ?>
                        <?php foreach($vouchers as $index => $vc): 
                            $isGold = ($index % 2 != 0) ? 'gold' : ''; 
                        ?>
                        <div class="voucher-card <?= $isGold ?>">
                          <div class="voucher-left <?= $isGold ?>">
                            <div class="voucher-icon">
                              <img src="../assets/icon/MemBerShip/Icon-<?= $isGold ? '6' : '7' ?>.svg" alt="" />
                            </div>
                            <div class="voucher-value">
                                <?php 
                                    if ($vc['loaiGiamGia'] == 'Phần trăm') echo (float)$vc['giaTriGiam'].'% OFF';
                                    else echo number_format($vc['giaTriGiam'] / 1000) . 'K OFF';
                                ?>
                            </div>
                          </div>
                          <div class="voucher-right">
                            <div class="voucher-details">
                              <h4><?= htmlspecialchars($vc['tenChuongTrinh']) ?></h4>
                              <p>Mã: <strong><?= htmlspecialchars($vc['maCode']) ?></strong></p>
                              <p style="font-size: 11px;">HSD: <?= date('d/m/Y', strtotime($vc['ngayKetThuc'])) ?></p>
                            </div>
                            <button class="btn-use" onclick="navigator.clipboard.writeText('<?= $vc['maCode'] ?>'); alert('Đã chép mã: <?= $vc['maCode'] ?>');">Chép mã</button>
                          </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="history-section">
                  <div class="history-header">
                    <h3>Lịch sử tích điểm</h3>
                    <button class="btn-filter">
                      <svg width="24" height="28" viewBox="0 0 24 28" fill="none"><path fill="#94A3B8" d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
                    </button>
                  </div>
                  <table class="history-table">
                    <thead>
                      <tr>
                        <th>NGÀY</th>
                        <th>HOẠT ĐỘNG</th>
                        <th class="text-right">SỐ ĐIỂM</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if(empty($history)): ?>
                          <tr><td colspan="3" style="text-align:center;">Chưa có lịch sử tích điểm.</td></tr>
                      <?php else: ?>
                          <?php foreach($history as $h): 
                              // Giả lập tính điểm: Cứ 10,000đ = 1 điểm
                              $diemCong = floor($h['tongTien'] / 10000);
                          ?>
                          <tr>
                            <td><?= date('d/m/Y', strtotime($h['ngayDat'])) ?></td>
                            <td>
                              <div class="activity-title">Đơn hàng #<?= htmlspecialchars($h['maDonCode']) ?></div>
                              <div class="activity-subtitle">Mua sắm trực tuyến</div>
                            </td>
                            <td class="points-positive">+<?= $diemCong ?></td>
                          </tr>
                          <?php endforeach; ?>
                      <?php endif; ?>
                      <tr>
                        <td><?= date('d/m/Y', strtotime('-30 days')) ?></td>
                        <td>
                          <div class="activity-title">Quà tặng thành viên</div>
                          <div class="activity-subtitle">Hệ thống DoCa</div>
                        </td>
                        <td class="points-positive">+50</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <div class="right-column">
                
                <div class="payment-section">
                  <div class="payment-header">
                    <h3>Thanh toán</h3>
                    <button class="btn-edit"><img src="../assets/icon/MemBerShip/Icon-5.svg" alt="" /></button>
                  </div>

                  <div class="credit-card">
                    <div class="card-header">
                      <div class="card-chip"><img src="../assets/icon/MemBerShip/Icon-3.svg" alt="" /></div>
                      <div class="card-brand">VISA</div>
                    </div>
                    <div class="card-footer">
                      <div class="card-number">**** 1234</div>
                      <div class="card-expiry">EXP: 12/26</div>
                    </div>
                  </div>

                  <div class="payment-method">
                    <div class="payment-icon"><div class="momo-badge">Momo</div></div>
                    <div class="payment-info">
                      <div class="payment-name">MoMo Wallet</div>
                      <div class="payment-number">098***<?= substr($user['soDienThoai'], -4) ?></div>
                    </div>
                    <button class="btn-check"><img src="../assets/icon/MemBerShip/Icon-9.svg" alt="" /></button>
                  </div>

                  <button class="btn-add-payment">
                    <img src="../assets/icon/MemBerShip/Icon-2.svg" alt="" /> Thêm phương thức mới
                  </button>
                </div>

                

              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
</body>
</html>