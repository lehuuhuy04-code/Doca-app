<?php
require_once 'connect.php'; 
// require_once 'auth.php'; // Nhớ mở comment nếu em có dùng file phân quyền

// 1. BẮT ĐĂNG NHẬP VÀ GIẢ LẬP BÁC SĨ
session_start();
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

// LƯU Ý: Do bảng nguoidung chưa link với bảng bacsi, thầy giả lập bác sĩ số 1 đang đăng nhập
// Sau này em thêm cột maBacSi vào bảng nguoidung thì đổi thành: $maBacSi = $user['maBacSi'];
$maBacSiHienTai = 1; 

// Kéo thông tin bác sĩ hiện tại
$stmtBS = $conn->query("SELECT * FROM bacsi WHERE maBacSi = $maBacSiHienTai");
$bacSiInfo = $stmtBS->fetch_assoc();

// 2. XỬ LÝ CẬP NHẬT TRẠNG THÁI (KHI BÁC SĨ BẤM NÚT "ĐÃ KHÁM XONG")
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_complete_appointment'])) {
    $maLich_update = (int)$_POST['maLichDat'];
    // Cập nhật trạng thái thành 'Đã hoàn thành'
    $conn->query("UPDATE lichdat SET trangThai = 'Đã hoàn thành' WHERE maLichDat = $maLich_update");
    echo "<script>alert('Đã cập nhật trạng thái hoàn thành!'); window.location.href='LichHenBacSi.php';</script>";
    exit();
}

// 3. TÍNH TOÁN NGÀY THÁNG ĐỂ LỌC
$ngayXem = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : date('Y-m-d');
$trangThaiLoc = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'Tất cả';

// 4. CÂU LỆNH KÉO DỮ LIỆU LỊCH KHÁM CỦA BÁC SĨ
$sql_lich = "
    SELECT l.*, tc.tenThuCung, tc.loaiThuCung, tc.giong, tc.canNang, tc.anhThuCung, kh.hoVaTen as tenKhachHang, kh.soDienThoai as sdtKhach 
    FROM lichdat l
    JOIN thucungkhachhang tc ON l.maThuCungKhach = tc.maThuCungKhach
    JOIN nguoidung kh ON l.maNguoiDung = kh.maNguoiDung
    WHERE l.maBacSi = $maBacSiHienTai AND l.ngayHen = '$ngayXem'
";

if ($trangThaiLoc != 'Tất cả') {
    $sql_lich .= " AND l.trangThai = '$trangThaiLoc'";
}

$sql_lich .= " ORDER BY l.gioHen ASC";
$result_lich = $conn->query($sql_lich);

// Đếm số lượng để làm KPI
$kpi_tong = $conn->query("SELECT COUNT(*) as c FROM lichdat WHERE maBacSi = $maBacSiHienTai AND ngayHen = '$ngayXem'")->fetch_assoc()['c'];
$kpi_cho = $conn->query("SELECT COUNT(*) as c FROM lichdat WHERE maBacSi = $maBacSiHienTai AND ngayHen = '$ngayXem' AND trangThai IN ('Chờ xác nhận', 'Đã xác nhận')")->fetch_assoc()['c'];
$kpi_xong = $conn->query("SELECT COUNT(*) as c FROM lichdat WHERE maBacSi = $maBacSiHienTai AND ngayHen = '$ngayXem' AND trangThai = 'Đã hoàn thành'")->fetch_assoc()['c'];

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lịch hẹn của tôi - DoCa Vet</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" /> <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        /* CSS CHUYÊN DỤNG CHO TRANG BÁC SĨ */
        .kpi-board { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px; }
        .kpi-card { padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; background: white; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .kpi-icon { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .kpi-info h4 { font-size: 13px; color: #64748b; margin: 0 0 4px 0; text-transform: uppercase; }
        .kpi-info span { font-size: 28px; font-weight: 800; color: #0f172a; line-height: 1; }

        .filter-strip { display: flex; justify-content: space-between; align-items: center; background: white; padding: 16px 24px; border-radius: 12px; margin-bottom: 24px; border: 1px solid #e2e8f0; }
        .date-picker { padding: 10px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-weight: 600; color: #0f172a; cursor: pointer; outline: none; }
        
        .tab-filters { display: flex; gap: 8px; }
        .tab-btn { padding: 8px 16px; border: none; background: #f1f5f9; border-radius: 8px; color: #475569; font-weight: 600; cursor: pointer; transition: 0.2s; text-decoration: none; font-size: 14px; }
        .tab-btn.active { background: #0ea5e9; color: white; } /* Màu xanh dương y tế */
        .tab-btn:hover:not(.active) { background: #e2e8f0; }

        /* Khung Lịch Hẹn */
        .appointment-list { display: flex; flex-direction: column; gap: 16px; padding-bottom: 40px; }
        .apt-card { background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; display: flex; gap: 24px; transition: 0.2s; border-left: 4px solid transparent; }
        .apt-card:hover { box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); transform: translateY(-2px); }
        
        /* Trạng thái đường viền trái */
        .apt-card.status-cho { border-left-color: #f59e0b; }
        .apt-card.status-xong { border-left-color: #10b981; opacity: 0.8; }
        .apt-card.status-huy { border-left-color: #ef4444; opacity: 0.6; }

        .apt-time { width: 100px; flex-shrink: 0; text-align: center; display: flex; flex-direction: column; justify-content: center; border-right: 1px dashed #e2e8f0; padding-right: 20px; }
        .apt-time strong { font-size: 24px; font-weight: 800; color: #0f172a; }
        .apt-time span { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 4px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;}

        .apt-pet-info { display: flex; gap: 16px; flex: 2; align-items: center; }
        .apt-avatar { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #e0f2fe; }
        .apt-details h3 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0; }
        .apt-details p { font-size: 13px; color: #64748b; margin: 0; display: flex; align-items: center; gap: 6px; }
        .apt-badge { background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }

        .apt-owner-info { flex: 1.5; display: flex; flex-direction: column; justify-content: center; border-left: 1px dashed #e2e8f0; padding-left: 24px; }
        .apt-owner-info .label { font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
        .apt-owner-info .value { font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 8px; }
        
        .apt-actions { display: flex; flex-direction: column; gap: 8px; justify-content: center; flex-shrink: 0; width: 140px; }
        .btn-action { padding: 10px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; text-align: center; border: none; transition: 0.2s; width: 100%; }
        .btn-kham { background: #0ea5e9; color: white; }
        .btn-kham:hover { background: #0284c7; }
        .btn-hoan-thanh { background: #10b981; color: white; }
        .btn-hoan-thanh:hover { background: #059669; }
        
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content" style="background-color: #f8fafc; display: flex; flex-direction: column; height: 100vh; overflow: hidden;">
            <?php include '../includes/header-admin.php'; ?>

            <div style="flex: 1; overflow-y: auto; padding: 24px 40px;">
                
                <div style="margin-bottom: 24px;">
                    <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Lịch làm việc hôm nay</h1>
                    <p style="color: #64748b; margin: 0;">Bác sĩ phụ trách: <strong style="color: #0ea5e9;"><?= htmlspecialchars($bacSiInfo['tenBacSi'] ?? 'BS. Lê Quốc Minh') ?></strong></p>
                </div>

                <div class="kpi-board">
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        </div>
                        <div class="kpi-info">
                            <h4>TỔNG CA TRONG NGÀY</h4>
                            <span><?= $kpi_tong ?></span>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        <div class="kpi-info">
                            <h4>CHỜ KHÁM</h4>
                            <span style="color: #d97706;"><?= $kpi_cho ?></span>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        <div class="kpi-info">
                            <h4>ĐÃ HOÀN THÀNH</h4>
                            <span style="color: #059669;"><?= $kpi_xong ?></span>
                        </div>
                    </div>
                </div>

                <div class="filter-strip">
                    <form action="" method="GET" id="filterForm" style="display: flex; gap: 20px; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <label style="font-weight: 600; color: #475569; font-size: 14px;">Ngày xem:</label>
                            <input type="date" name="date" class="date-picker" value="<?= $ngayXem ?>" onchange="document.getElementById('filterForm').submit();">
                        </div>
                        <input type="hidden" name="status" value="<?= $trangThaiLoc ?>">
                    </form>

                    <div class="tab-filters">
                        <a href="?date=<?= $ngayXem ?>&status=Tất cả" class="tab-btn <?= $trangThaiLoc == 'Tất cả' ? 'active' : '' ?>">Tất cả ca</a>
                        <a href="?date=<?= $ngayXem ?>&status=Chờ xác nhận" class="tab-btn <?= $trangThaiLoc == 'Chờ xác nhận' ? 'active' : '' ?>">Chờ khám</a>
                        <a href="?date=<?= $ngayXem ?>&status=Đã hoàn thành" class="tab-btn <?= $trangThaiLoc == 'Đã hoàn thành' ? 'active' : '' ?>">Đã xong</a>
                    </div>
                </div>

                <div class="appointment-list">
                    <?php if ($result_lich && $result_lich->num_rows > 0): ?>
                        <?php while($row = $result_lich->fetch_assoc()): 
                            // Định dạng màu sắc dựa theo trạng thái
                            $statusCardClass = 'status-cho';
                            if ($row['trangThai'] == 'Đã hoàn thành') $statusCardClass = 'status-xong';
                            if ($row['trangThai'] == 'Đã hủy') $statusCardClass = 'status-huy';
                            
                            $anhPet = !empty($row['anhThuCung']) ? '../assets/images/pets/' . $row['anhThuCung'] : '../assets/images/default-pet.png';
                        ?>
                        <div class="apt-card <?= $statusCardClass ?>">
                            <div class="apt-time">
                                <strong><?= date('H:i', strtotime($row['gioHen'])) ?></strong>
                                <span><?= htmlspecialchars($row['maLichCode']) ?></span>
                            </div>

                            <div class="apt-pet-info">
                                <img src="<?= $anhPet ?>" alt="Pet" class="apt-avatar">
                                <div class="apt-details">
                                    <h3><?= htmlspecialchars($row['tenThuCung']) ?></h3>
                                    <p>
                                        <span class="apt-badge"><?= htmlspecialchars($row['loaiThuCung']) ?></span> 
                                        <?= htmlspecialchars($row['giong']) ?> • <?= $row['canNang'] ?>kg
                                    </p>
                                    <p style="margin-top: 6px; color: #d97706; font-weight: 500;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                        <?= htmlspecialchars($row['ghiChu'] ?: 'Khám bệnh lý thông thường') ?>
                                    </p>
                                </div>
                            </div>

                            <div class="apt-owner-info">
                                <div>
                                    <div class="label">Người đưa đến</div>
                                    <div class="value"><?= htmlspecialchars($row['tenKhachHang']) ?></div>
                                </div>
                                <div>
                                    <div class="label">Số điện thoại</div>
                                    <div class="value" style="color: #0ea5e9;"><?= htmlspecialchars($row['sdtKhach']) ?></div>
                                </div>
                            </div>

                            <div class="apt-actions">
                                <?php if ($row['trangThai'] != 'Đã hoàn thành' && $row['trangThai'] != 'Đã hủy'): ?>
                                    <button class="btn-action btn-kham" onclick="alert('Đang mở Hồ sơ bệnh án của <?= htmlspecialchars($row['tenThuCung']) ?>...')">Ghi Bệnh Án</button>
                                    
                                    <form action="" method="POST" onsubmit="return confirm('Xác nhận đã khám xong ca này?');">
                                        <input type="hidden" name="action_complete_appointment" value="1">
                                        <input type="hidden" name="maLichDat" value="<?= $row['maLichDat'] ?>">
                                        <button type="submit" class="btn-action btn-hoan-thanh">Hoàn Thành</button>
                                    </form>
                                <?php else: ?>
                                    <div style="text-align: center; color: #10b981; font-weight: 700; font-size: 14px;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                        Đã xong
                                    </div>
                                    <button class="btn-action" style="background: #f1f5f9; color: #475569; margin-top: 8px;" onclick="alert('Xem lại bệnh án...')">Xem Bệnh Án</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 60px; background: white; border-radius: 16px; border: 1px dashed #cbd5e1; color: #94a3b8;">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 16px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <h3 style="font-size: 18px; color: #475569;">Không có lịch khám nào!</h3>
                            <p>Không tìm thấy lịch khám nào khớp với bộ lọc trong ngày này.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>