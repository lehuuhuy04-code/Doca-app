<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// YÊU CẦU ĐĂNG NHẬP
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../login/Login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

$maNguoiDung = $_SESSION['maNguoiDung'];
$currentTab = $_GET['tab'] ?? 'TatCa';

// 1. TRUY VẤN THÔNG BÁO TỪ DATABASE (Đã khớp với tên cột của em)
$sqlTB = "SELECT * FROM thongBao WHERE maNguoiDung = :maNguoiDung";
$paramsTB = ['maNguoiDung' => $maNguoiDung];

if ($currentTab === 'DonHang') {
    $sqlTB .= " AND loaiThongBao = 'Đơn hàng'";
} elseif ($currentTab === 'LichHen') {
    $sqlTB .= " AND loaiThongBao = 'Lịch hẹn'";
} elseif ($currentTab === 'KhuyenMai') {
    $sqlTB .= " AND loaiThongBao = 'Khuyến mãi'";
}

$sqlTB .= " ORDER BY ngayTao DESC";
$stmtTB = $pdo->prepare($sqlTB);
$stmtTB->execute($paramsTB);
$danhSachThongBao = $stmtTB->fetchAll(PDO::FETCH_ASSOC);

// Đếm tổng số thông báo chưa đọc (Sử dụng cột daDoc)
$stmtUnread = $pdo->prepare("SELECT COUNT(*) FROM thongBao WHERE maNguoiDung = ? AND daDoc = 0");
$stmtUnread->execute([$maNguoiDung]);
$unreadCount = $stmtUnread->fetchColumn();

// 2. TRUY VẤN LỊCH TRÌNH SẮP TỚI TỪ BẢNG LichDat
$sqlLich = "SELECT * FROM LichDat 
            WHERE maNguoiDung = :maNguoiDung AND ngayHen >= CURDATE() AND trangThai != 'Đã hủy'
            ORDER BY ngayHen ASC, gioHen ASC LIMIT 2";
$stmtLich = $pdo->prepare($sqlLich);
$stmtLich->execute(['maNguoiDung' => $maNguoiDung]);
$danhSachLich = $stmtLich->fetchAll(PDO::FETCH_ASSOC);

// Hàm tính thời gian hiển thị
function timeAgo($datetime) {
    if (empty($datetime)) return "";
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return "Vừa xong";
    if ($diff < 3600) return floor($diff / 60) . " phút trước";
    if ($diff < 86400) return floor($diff / 3600) . " giờ trước";
    if ($diff < 172800) return "Hôm qua";
    return floor($diff / 86400) . " ngày trước";
}

$page_title = "Thông báo - DoCa";
$page_css = "../assets/css/ThongBao.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style> a { text-decoration: none !important; } </style>
    <link rel="stylesheet" href="<?= $page_css ?>">
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <main class="main-wrapper" style="margin-top: 100px;">
      <div class="content-container">
        <div class="content-inner">
          <section class="main-section">
            <div class="page-header">
              <div>
                <h1 class="page-title">Thông báo</h1>
                <p class="page-subtitle">Cập nhật những tin tức mới nhất về thú cưng của bạn.</p>
              </div>
              <button class="mark-read-btn" onclick="alert('Tính năng đánh dấu đã đọc đang được cập nhật!');">
                <svg class="check-icon" viewBox="0 0 18 22" fill="none"><path d="M5.025 6.5L0.7875 10.7375L1.85625 11.7875L5.04375 8.6L6.09375 7.55L5.025 6.5ZM9.2625 6.5L5.025 10.7375L6.075 11.8063L9.2625 8.61875L16.1625 15.5188L17.2125 14.45L9.2625 6.5ZM9.2625 10.7375L8.19375 11.7875L11.9063 15.5L12.975 14.45L9.2625 10.7375Z" fill="#0D121B"/></svg>
                <span>Đánh dấu đã đọc tất cả (<?= $unreadCount ?>)</span>
              </button>
            </div>

            <div class="tabs">
              <a href="ThongBao.php?tab=TatCa" class="tab <?= $currentTab === 'TatCa' ? 'tab-active' : '' ?>">Tất cả</a>
              <a href="ThongBao.php?tab=DonHang" class="tab <?= $currentTab === 'DonHang' ? 'tab-active' : '' ?>">Đơn hàng</a>
              <a href="ThongBao.php?tab=LichHen" class="tab <?= $currentTab === 'LichHen' ? 'tab-active' : '' ?>">Lịch hẹn</a>
              <a href="ThongBao.php?tab=KhuyenMai" class="tab <?= $currentTab === 'KhuyenMai' ? 'tab-active' : '' ?>">Khuyến mãi</a>
            </div>

            <div class="notifications-list">
              <?php if (count($danhSachThongBao) > 0): ?>
                  <?php foreach ($danhSachThongBao as $tb): ?>
                      <?php 
                        // Phân loại màu Icon (Sử dụng daDoc thay vì trangThai)
                        $iconColorClass = 'notification-icon-gray';
                        if ($tb['daDoc'] == 1) {
                            $iconColorClass = 'notification-icon-gray'; 
                        } elseif ($tb['loaiThongBao'] == 'Đơn hàng') {
                            $iconColorClass = 'notification-icon-orange';
                        } elseif ($tb['loaiThongBao'] == 'Lịch hẹn') {
                            $iconColorClass = 'notification-icon-teal';
                        }
                      ?>
                      
                      <div class="notification-card <?= $tb['daDoc'] == 1 ? 'notification-read' : '' ?>">
                        <div class="notification-icon <?= $iconColorClass ?>">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        </div>
                        <div class="notification-content">
                          <div class="notification-title-row">
                            <h3 class="notification-title <?= $tb['daDoc'] == 1 ? 'notification-title-read' : '' ?>">
                              <a href="<?= htmlspecialchars($tb['duongDanLink'] ?? '#') ?>" style="color: inherit;"><?= htmlspecialchars($tb['tieuDe']) ?></a>
                            </h3>
                            <?php if ($tb['daDoc'] == 0): ?>
                                <span class="notification-dot"></span>
                            <?php endif; ?>
                          </div>
                          <p class="notification-text">
                            <?= htmlspecialchars(mb_strimwidth($tb['noiDung'], 0, 70, "...")) ?>
                          </p>
                        </div>
                        <div class="notification-time"><?= timeAgo($tb['ngayTao']) ?></div>
                      </div>
                  <?php endforeach; ?>
              <?php else: ?>
                  <p style="padding: 40px; text-align: center; color: #64748b;">Bạn không có thông báo nào trong mục này.</p>
              <?php endif; ?>
            </div>

            <div class="load-more-section">
              <button class="load-more-btn">Xem các thông báo cũ hơn</button>
            </div>
          </section>

          <aside class="sidebar">
            <div class="schedule-card">
              <h2 class="schedule-title">Lịch trình sắp tới</h2>
              <div class="schedule-items">
                <?php if (count($danhSachLich) > 0): ?>
                    <?php foreach ($danhSachLich as $index => $lich): ?>
                        <?php 
                            $dateObj = new DateTime($lich['ngayHen']);
                            $thu = "T" . ($dateObj->format('N') + 1); 
                            if ($thu == 'T8') $thu = 'CN';
                        ?>
                        <div class="schedule-item">
                          <div class="schedule-date <?= $index == 0 ? 'schedule-date-active' : '' ?>">
                            <div class="schedule-day"><?= $thu ?></div>
                            <div class="schedule-number"><?= $dateObj->format('d') ?></div>
                          </div>
                          <div class="schedule-info">
                            <div class="schedule-event">Dịch vụ Thú cưng</div>
                            <div class="schedule-time"><?= date('H:i', strtotime($lich['gioHen'])) ?> - Tại DoCa</div>
                          </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="font-size: 14px; color: #64748b;">Bạn chưa có lịch hẹn nào sắp tới.</p>
                <?php endif; ?>
              </div>
              <button class="schedule-btn" onclick="window.location.href='DatLichChamsoc.php'">Đặt lịch mới</button>
            </div>

            <div class="promo-card">
              <div class="promo-icon">
                <svg viewBox="0 0 100 120" fill="none"><path d="M8.3 18.3L29.2 76.7L66.7 39.2L8.3 18.3ZM22.1 32.1L51.5 42.5L32.5 61.5L22.1 32.1Z" fill="white"/></svg>
              </div>
              <div class="promo-content">
                <div class="promo-label">Khuyến mãi hot</div>
                <h3 class="promo-title">Giảm 20% cho gói Spa đầu tiên</h3>
                <button class="promo-btn" onclick="window.location.href='Event.php'">Nhận mã ngay</button>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>