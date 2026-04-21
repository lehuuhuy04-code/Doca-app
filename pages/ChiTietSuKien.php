<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// 1. LẤY THÔNG TIN SỰ KIỆN TỪ URL
$idSuKien = $_GET['id'] ?? 1;

$sqlEvent = "SELECT * FROM suKien WHERE maSuKien = :id LIMIT 1";
$stmtEvent = $pdo->prepare($sqlEvent);
$stmtEvent->execute(['id' => $idSuKien]);
$suKien = $stmtEvent->fetch(PDO::FETCH_ASSOC);

if (!$suKien) {
    header("Location: Event.php");
    exit();
}

// 2. LẤY 4 BÉ THÚ CƯNG TỪ BẢNG thuCung ĐỂ HIỂN THỊ Ở CUỐI TRANG
$sqlPets = "SELECT tc.*, (SELECT duongDanAnh FROM anhThuCung atc WHERE atc.maThuCung = tc.maThuCung LIMIT 1) as anhDaiDien 
            FROM thuCung tc ORDER BY maThuCung DESC LIMIT 4";
$stmtPets = $pdo->query($sqlPets);
$danhSachPets = $stmtPets->fetchAll(PDO::FETCH_ASSOC);

// TÍNH TOÁN ĐẾM NGƯỢC THỜI GIAN
$targetDate = strtotime($suKien['ngayKetThuc'] ?? $suKien['ngayToChuc'] ?? date('Y-m-d'));
$now = time();
$diff = $targetDate - $now;

if ($diff > 0) {
    $days = floor($diff / (60 * 60 * 24));
    $hours = floor(($diff % (60 * 60 * 24)) / (60 * 60));
    $mins = floor(($diff % (60 * 60)) / 60);
} else {
    $days = $hours = $mins = 0;
}

$page_title = $suKien['tieuDe'] . " - Chi tiết sự kiện";
$page_css = "../assets/css/ChiTietSuKien.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style> a { text-decoration: none !important; } </style>
    <link rel="stylesheet" href="<?= $page_css ?>">
    <link rel="stylesheet" href="../assets/css/Footer.css" />
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    
    <section class="hero-section" style="<?= !empty($suKien['hinhAnh']) ? 'background-image: url(\''.htmlspecialchars($suKien['hinhAnh']).'\');' : '' ?>">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="event-badge">🐾 <?= htmlspecialchars($suKien['theBadge'] ?? 'SỰ KIỆN') ?></div>
            <h2 class="hero-title">
                <?= nl2br(htmlspecialchars($suKien['tieuDe'])) ?>
            </h2>
            <div class="hero-meta">
                <div class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <rect x="2" y="3" width="12" height="11" rx="1" stroke="white" stroke-width="2" fill="none"/>
                        <path d="M5 1V5M11 1V5M2 7H14" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span><?= !empty($suKien['ngayToChuc']) ? date('d/m/Y', strtotime($suKien['ngayToChuc'])) : 'Đang diễn ra' ?></span>
                </div>
                <div class="meta-item">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 14C11.3137 14 14 11.3137 14 8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8C2 11.3137 4.68629 14 8 14Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 4V8L11 11" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span><?= htmlspecialchars($suKien['diaDiem'] ?? 'Hệ thống DoCa Pet Shop') ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="event-info-section">
        <div class="event-info-card">
            <div class="event-info-content">
                <h3 class="event-info-title">Về sự kiện ý nghĩa này</h3>
                <p class="event-info-text">
                    <?= nl2br(htmlspecialchars($suKien['noiDung'] ?? $suKien['tomTat'] ?? 'Nội dung đang được cập nhật...')) ?>
                </p>
                <div class="event-highlights">
                    <div class="highlight-item">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>Miễn phí vé vào cổng</span>
                    </div>
                    <div class="highlight-item">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>Nhiều quà tặng hấp dẫn</span>
                    </div>
                    <div class="highlight-item">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>Có bác sĩ thú y tư vấn</span>
                    </div>
                </div>
            </div>
            
            <div class="countdown-section">
                <div class="countdown-header">
                    <span class="countdown-label"><?= $diff > 0 ? 'Thời gian còn lại' : 'Trạng thái sự kiện' ?></span>
                    <div class="countdown-header">
                    <span class="countdown-label"><?= $diff > 0 ? 'Thời gian còn lại' : 'Trạng thái sự kiện' ?></span>
                    <button class="subscribe-btn" <?= $diff <= 0 ? 'style="background: #94A3B8; cursor: not-allowed;" disabled' : 'onclick="checkAuthAndRegister()"' ?>>
                        <?= $diff > 0 ? 'Đăng ký tham gia' : 'Đã kết thúc' ?>
                    </button>
                </div>
                </div>
                
                <?php if ($diff > 0): ?>
                <div class="countdown-timer">
                    <div class="time-block">
                        <span class="time-value"><?= sprintf("%02d", $days) ?></span>
                        <span class="time-label">Ngày</span>
                    </div>
                    <span class="time-separator">:</span>
                    <div class="time-block">
                        <span class="time-value"><?= sprintf("%02d", $hours) ?></span>
                        <span class="time-label">Giờ</span>
                    </div>
                    <span class="time-separator">:</span>
                    <div class="time-block">
                        <span class="time-value"><?= sprintf("%02d", $mins) ?></span>
                        <span class="time-label">Phút</span>
                    </div>
                </div>
                <?php else: ?>
                <div class="countdown-timer">
                    <span style="font-size: 20px; font-weight: bold; color: #ef4444; margin-top: 10px;">SỰ KIỆN ĐÃ KẾT THÚC</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <main class="main-container">
        <section class="activities-section">
            <h3 class="section-title">Hoạt động chính</h3>
            <div class="activities-grid">
                <div class="activity-card">
                    <div class="activity-icon">🐾</div>
                    <h4 class="activity-title">Giao lưu cộng đồng</h4>
                    <p class="activity-description">Gặp gỡ và tương tác với các bé thú cưng khác và chia sẻ kinh nghiệm chăm sóc.</p>
                </div>
                <div class="activity-card highlight">
                    <div class="activity-icon">❤️</div>
                    <h4 class="activity-title">Tư vấn sức khỏe</h4>
                    <p class="activity-description">Đội ngũ bác sĩ thú y luôn sẵn sàng khám lâm sàng và tư vấn miễn phí.</p>
                </div>
                <div class="activity-card">
                    <div class="activity-icon">🎁</div>
                    <h4 class="activity-title">Quà tặng hấp dẫn</h4>
                    <p class="activity-description">Nhận ngay những phần quà bất ngờ và voucher giảm giá từ DoCa.</p>
                </div>
            </div>
        </section>

        <section class="pets-section" style="margin-top: 40px;">
            <div class="pets-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px;">
                <div>
                    <div class="pets-label" style="color: #EA580C; font-weight: 700; font-size: 14px; margin-bottom: 8px;">NHỮNG NGƯỜI BẠN MỚI</div>
                    <h3 class="section-title" style="margin: 0;">Đang chờ bạn đón về</h3>
                </div>
                <a href="CuaHangThuCung.php" class="view-all-link" style="color: #EA580C; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                    Xem tất cả các bé 
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="#EA580C" stroke-width="2" stroke-linecap="round"/></svg>
                </a>
            </div>

            <div class="pets-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;">
                <?php foreach ($danhSachPets as $pet): 
                    // Xử lý ảnh: Chống gãy link
                    $anh = !empty($pet['anhDaiDien']) ? $pet['anhDaiDien'] : '../assets/images/default-pet.png';
                    if (strpos($anh, '../') !== 0 && strpos($anh, 'http') !== 0) {
                        $anh = '../' . $anh;
                    }
                ?>
                <div class="pet-card" onclick="window.location.href='ChiTietThuCungCuaHang.php?maThuCung=<?= $pet['maThuCung'] ?>'" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.2s;">
                    <div class="pet-image-container" style="height: 240px; overflow: hidden;">
                        <img src="<?= htmlspecialchars($anh) ?>" alt="<?= htmlspecialchars($pet['tenGiong']) ?>" class="pet-image" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="pet-info" style="padding: 16px;">
                        <h4 class="pet-name" style="margin: 0 0 8px 0; font-size: 18px; color: #1e293b;"><?= htmlspecialchars($pet['tenGiong']) ?></h4>
                        <div class="pet-details" style="display: flex; flex-direction: column; gap: 4px;">
                            <span class="pet-breed" style="color: #64748b; font-size: 14px;">🏷️ <?= htmlspecialchars($pet['loai']) ?></span>
                            <span class="pet-age" style="color: #EA580C; font-weight: 700;"><?= number_format($pet['giaGoc'], 0, ',', '.') ?> đ</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="testimonial-section">
            <div class="quote-icon">
                <svg width="48" height="40" viewBox="0 0 48 40" fill="none">
                    <path d="M0 20C0 12 4 6 10 2L14 6C10 10 8 14 8 20C8 22 8.9 23.9 10.3 25.3L14 29L10 33C4 32 0 26 0 20ZM24 20C24 12 28 6 34 2L38 6C34 10 32 14 32 20C32 22 32.9 23.9 34.3 25.3L38 29L34 33C28 32 24 26 24 20Z" fill="#FCE7F3"/>
                </svg>
            </div>
            <blockquote class="testimonial-quote">
                "Việc nhận nuôi một con vật không thay đổi thế giới, nhưng đối với con vật đó, thế giới đã thay đổi hoàn toàn."
            </blockquote>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>
    </div>
    <script>
        function checkAuthAndRegister() {
            <?php if(isset($_SESSION['maNguoiDung'])): ?>
                // Đã đăng nhập: Giả lập đăng ký thành công
                alert('Đăng ký tham gia sự kiện thành công! Chúng tôi sẽ gửi vé điện tử qua Email của bạn.');
            <?php else: ?>
                // Chưa đăng nhập: Yêu cầu login
                alert('Vui lòng đăng nhập để đăng ký tham gia sự kiện!');
                window.location.href = '../Login.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>