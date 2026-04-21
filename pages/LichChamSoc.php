<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$idUser = $_SESSION['maNguoiDung'];
$today = date('Y-m-d');
$nowTime = date('H:i:s');

// 2. Lấy dữ liệu (Đã JOIN bảng Bác sĩ)
$sql_all = "SELECT ld.*, tc.tenThuCung, tc.anhThuCung, bs.tenBacSi 
            FROM lichdat ld
            JOIN thucungkhachhang tc ON ld.maThuCungKhach = tc.maThuCungKhach
            LEFT JOIN bacsi bs ON ld.maBacSi = bs.maBacSi
            WHERE ld.maNguoiDung = :idUser
            ORDER BY ld.ngayHen ASC, ld.gioHen ASC";
$stmt = $pdo->prepare($sql_all);
$stmt->execute(['idUser' => $idUser]);
$all_appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Phân loại Logic mới
$banner_today = null;
$appointments_upcoming = [];
$appointments_past = [];

foreach ($all_appointments as $app) {
    $is_active = ($app['trangThai'] != 'Đã hủy' && $app['trangThai'] != 'Đã hoàn thành');
    
    // Lấy lịch đầu tiên của HÔM NAY chưa diễn ra để làm Banner
    if ($app['ngayHen'] == $today && $is_active && $app['gioHen'] >= $nowTime && !$banner_today) {
        $banner_today = $app;
    } 
    // Các lịch TƯƠNG LAI (Hoặc lịch hôm nay nhưng xếp sau cái Banner)
    elseif (($app['ngayHen'] > $today || ($app['ngayHen'] == $today && $app['gioHen'] >= $nowTime)) && $is_active) {
        $appointments_upcoming[] = $app;
    } 
    // Còn lại tống vào LỊCH SỬ
    else {
        $appointments_past[] = $app;
    }
}
$booked_dates = [];
foreach ($all_appointments as $app) {
    if ($app['trangThai'] != 'Đã hủy') {
        $booked_dates[] = $app['ngayHen']; // Gom tất cả các ngày có lịch vào mảng
    }
}
$booked_dates_json = json_encode(array_unique($booked_dates));

// 4. Tính đếm ngược cho Banner Hôm Nay
$timeLeftStr = "";
if ($banner_today) {
    $target = strtotime($banner_today['ngayHen'] . ' ' . $banner_today['gioHen']);
    $diff = $target - time();
    if ($diff > 0) {
        $hours = floor($diff / 3600);
        $mins = floor(($diff % 3600) / 60);
        $timeLeftStr = ($hours > 0 ? $hours . " giờ " : "") . $mins . " phút";
    }
}

$page_title = "Lịch chăm sóc của tôi - DoCa";
$page_css = "../assets/css/LichChamSoc.css";  
include '../includes/header-profile.php'; 
?>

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

        <div class="content-wrapper">
            <aside class="left-panel">
                <div class="service-filters" style="margin-bottom: 24px;">
                    <h3 class="filter-title">Lọc theo trạng thái</h3>
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="all">Tất cả lịch hẹn</button>
                        <button class="filter-btn" data-filter="chờ xác nhận">⏳ Chờ xác nhận</button>
                        <button class="filter-btn" data-filter="đã hoàn thành">✅ Đã hoàn thành</button>
                        <button class="filter-btn" data-filter="đã hủy">❌ Đã hủy</button>
                    </div>
                </div>

                <div class="calendar-widget">
                    <div class="calendar-header">
                        <h4 class="calendar-title" id="mini-calendar-month">Tháng --</h4>
                    </div>
                    <table class="calendar-table" id="mini-calendar">
                        <thead>
                            <tr>
                                <th>CN</th><th>T2</th><th>T3</th><th>T4</th><th>T5</th><th>T6</th><th>T7</th>
                            </tr>
                        </thead>
                        <tbody>
                            </tbody>
                    </table>
                    <div style="margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span style="width: 8px; height: 8px; background: #ff9800; border-radius: 50%; display: inline-block;"></span>
                        <span style="font-size: 12px; color: #64748b;">Ngày có lịch hẹn</span>
                    </div>
                </div>
            </aside>

            <section class="schedule-content">
                <div class="schedule-header">
                    <h2 class="page-title">Lịch chăm sóc của tôi</h2>
                    <p class="page-subtitle">Theo dõi và quản lý các cuộc hẹn cho thú cưng của bạn.</p>
                    <!-- <div class="schedule-actions">
                        <a href="DatLichChamsoc.php"><button class="btn-primary">+ Đặt lịch mới</button></a>
                    </div> -->
                </div>

                <?php if ($banner_today): ?>
                <div class="upcoming-banner" style="background: linear-gradient(135deg, #fa8100 0%, #ff9800 100%);">
                    <div class="user-avatar" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; background: #fff; border: 3px solid rgba(255,255,255,0.3);">
                        <img src="../assets/images/pets/<?= $banner_today['anhThuCung'] ?? 'default.png' ?>" style="width: 100%; height: 100%; object-fit: cover" />
                    </div>
                    <div class="upcoming-info">
                        <p class="upcoming-label" style="color: #fff; font-weight: 700; margin-bottom: 5px;">🔥 LỊCH HẸN HÔM NAY</p>
                        <h3 class="upcoming-title" style="color: #fff;"><?= htmlspecialchars($banner_today['tenThuCung']) ?> - <?= htmlspecialchars($banner_today['ghiChu'] ?: 'Dịch vụ chăm sóc') ?></h3>
                        <div class="upcoming-details" style="color: #fff; margin-bottom: 12px;">
                            <span class="upcoming-badge">Bắt đầu lúc <?= date('H:i', strtotime($banner_today['gioHen'])) ?></span>
                            <?php if ($timeLeftStr): ?>
                                <span class="upcoming-time" style="font-weight: 600; margin-left: 10px;">(Còn <?= $timeLeftStr ?>)</span>
                            <?php endif; ?>
                        </div>
                        <div class="upcoming-actions">
                            <a href="ChiTietLichHen.php?id=<?= $banner_today['maLichDat'] ?>"><button class="btn-action">Xem chi tiết</button></a>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="upcoming-banner" style="background: #f1f5f9; border: 2px dashed #cbd5e1; color: #64748b; flex-direction: column; align-items: center; text-align: center; padding: 30px;">
                    <h3 style="color: #475569; margin-bottom: 8px;">Hôm nay bé yêu chưa có lịch hẹn nào</h3>
                    <p style="font-size: 14px; margin-bottom: 15px;">Hãy đặt lịch Spa, Khám bệnh để DoCa chăm sóc bé nhé!</p>
                    <a href="DatLichChamsoc.php"><button class="btn-action" style="background: #ff9800; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">+ Đặt lịch ngay</button></a>
                </div>
                <?php endif; ?>

                <div class="schedule-section">
                    <h3 class="section-date">CÁC LỊCH HẸN SẮP TỚI</h3>
                    <?php if (empty($appointments_upcoming)): ?>
                        <p style="color: #94a3b8; font-size: 14px; padding: 10px;">Không có lịch hẹn nào sắp tới.</p>
                    <?php else: foreach ($appointments_upcoming as $app): ?>
                        <article class="appointment-card">
                            <div class="user-avatar" style="width: 60px; height: 60px; border-radius: 50%; overflow: hidden;">
                                <img src="../assets/images/pets/<?= $app['anhThuCung'] ?? 'default.png' ?>" style="width:100%; height:100%; object-fit:cover" />
                            </div>
                            <div class="appointment-info">
                                <div class="appointment-header">
                                    <h4 class="appointment-name"><?= htmlspecialchars($app['tenThuCung']) ?></h4>
                                    <span class="appointment-tag tag-morning">Sắp tới</span>
                                </div>
                                <p class="appointment-detail">BS: <strong><?= htmlspecialchars($app['tenBacSi'] ?? 'Chưa xếp') ?></strong> | <?= htmlspecialchars($app['ghiChu'] ?: 'Dịch vụ') ?></p>
                                <div class="appointment-meta">
                                    <span>📅 <?= date('d/m/Y', strtotime($app['ngayHen'])) ?></span>
                                    <span style="margin-left: 15px;">⏰ <?= date('H:i', strtotime($app['gioHen'])) ?></span>
                                    <span style="margin-left: 15px;">💰 <?= number_format($app['tongTien'], 0, ',', '.') ?>đ</span>
                                </div>
                            </div>
                            <div class="appointment-actions">
                                <a href="MaLichHen.php?id=<?= $app['maLichDat'] ?>">
                                    <button class="btn-edit">Xem chi tiết</button>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; endif; ?>
                </div>

                <div class="schedule-section">
                    <h3 class="section-date">LỊCH SỬ HẸN</h3>
                    <?php if (empty($appointments_past)): ?>
                         <p style="color: #94a3b8; font-size: 14px; padding: 10px;">Chưa có dữ liệu cũ.</p>
                    <?php else: foreach ($appointments_past as $app): ?>
                        <article class="appointment-card past">
                            <div class="user-avatar" style="width: 60px; height: 60px; border-radius: 50%; overflow: hidden; opacity: 0.8;">
                                <img src="../assets/images/pets/<?= $app['anhThuCung'] ?? 'default.png' ?>" style="width:100%; height:100%; object-fit:cover" />
                            </div>
                            <div class="appointment-info">
                                <div class="appointment-header">
                                    <h4 class="appointment-name"><?= htmlspecialchars($app['tenThuCung']) ?></h4>
                                    <span class="appointment-tag <?= ($app['trangThai'] == 'Đã hủy') ? 'tag-not-today' : 'tag-completed' ?>"><?= $app['trangThai'] ?></span>
                                </div>
                                <p class="appointment-detail"><?= htmlspecialchars($app['ghiChu'] ?: 'Dịch vụ chăm sóc') ?></p>
                                <div class="appointment-meta">
                                    <span>📅 <?= date('d/m/Y', strtotime($app['ngayHen'])) ?></span>
                                </div>
                            </div>
                            <div class="appointment-actions">
                                <a href="MaLichHen.php?id=<?= $app['maLichDat'] ?>">
                                    <button class="btn-edit">Chi tiết</button>
                                </a>
                                <?php if ($app['trangThai'] == 'Đã hoàn thành'): ?>
                                <a href="DatLichChamsoc.php">
                                    <button class="btn-primary-small" style="margin-top: 5px;">Đặt lại</button>
                                </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; endif; ?>
                </div>
            </section>
        </div>
    </main>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // --- 1. CHỨC NĂNG LỌC LỊCH HẸN ---
    const filterBtns = document.querySelectorAll('.filter-btn');
    const appointmentCards = document.querySelectorAll('.appointment-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Đổi màu nút được bấm
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Lấy từ khóa lọc (VD: 'chờ xác nhận')
            const filterValue = this.getAttribute('data-filter').toLowerCase();

            // Ẩn/Hiện các thẻ lịch hẹn dựa vào từ khóa
            appointmentCards.forEach(card => {
                if (filterValue === 'all') {
                    card.style.display = 'flex'; // Hiện tất cả
                } else {
                    // Lấy chữ trong thẻ tag (class .appointment-tag)
                    const statusTag = card.querySelector('.appointment-tag');
                    if (statusTag && statusTag.innerText.toLowerCase().includes(filterValue)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none'; // Ẩn đi
                    }
                }
            });
        });
    });

    // --- 2. CHỨC NĂNG VẼ LỊCH MINI ĐỘNG ---
    // Lấy mảng các ngày có lịch từ PHP
    const bookedDates = <?= $booked_dates_json ?>;
    
    const today = new Date();
    const year = today.getFullYear();
    const month = today.getMonth(); // 0-11
    
    // In tên tháng
    document.getElementById('mini-calendar-month').innerText = `Tháng ${month + 1}, ${year}`;
    
    // Tính ngày đầu tiên của tháng là thứ mấy và tháng có bao nhiêu ngày
    const firstDay = new Date(year, month, 1).getDay(); // 0(CN) - 6(T7)
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    const tbody = document.querySelector('#mini-calendar tbody');
    let dateNum = 1;
    
    // Vẽ 6 tuần
    for (let i = 0; i < 6; i++) {
        let row = document.createElement('tr');
        for (let j = 0; j < 7; j++) {
            let cell = document.createElement('td');
            
            // Nếu chưa đến ngày mùng 1 hoặc đã vẽ hết ngày của tháng
            if (i === 0 && j < firstDay) {
                // Ô trống
            } else if (dateNum > daysInMonth) {
                break;
            } else {
                cell.innerText = dateNum;
                
                // Format ngày hiện tại thành YYYY-MM-DD để so sánh với Database
                let m = String(month + 1).padStart(2, '0');
                let d = String(dateNum).padStart(2, '0');
                let dateStr = `${year}-${m}-${d}`;
                
                // Đánh dấu ngày Hôm nay (Cam chìm)
                if (dateNum === today.getDate()) {
                    cell.classList.add('today');
                }
                
                // Đánh dấu ngày CÓ LỊCH HẸN (Chấm cam ở dưới) - Class này CSS của em đã có sẵn!
                if (bookedDates.includes(dateStr)) {
                    cell.classList.add('has-event');
                }
                
                dateNum++;
            }
            row.appendChild(cell);
        }
        tbody.appendChild(row);
        if (dateNum > daysInMonth) break;
    }
});
</script>
</body>
</html>