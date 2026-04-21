<?php
// Lấy tên file hiện tại
$currentPage = basename($_SERVER['PHP_SELF']);

// Ánh xạ tiêu đề trang
$titles = [
    'TongQuanHeThong.php' => 'Tổng quan hệ thống',
    'QuanLyNguoiDung&TaiKhoan.php' => 'Quản lý người dùng và tài khoản',
    'ThemNhanVien.php' => 'Thêm nhân viên mới',
    'SuaTaiKhoan.php' => 'Sửa tài khoản',
    'QuanLyHoSoThuCung.php' => 'Quản lý hồ sơ thú cưng',
    'ThemThuCung.php' => 'Thêm thú cưng mới',
    'SuaThuCung.php' => 'Sửa hồ sơ thú cưng',
    'QuanLySanPham.php' => 'Quản lý sản phẩm',
    'ThemSanPham.php' => 'Thêm sản phẩm mới',
    'SuaSanPham.php' => 'Sửa sản phẩm',
    'QuanLyDichVu.php' => 'Quản lý dịch vụ',
    'ThemDichVu.php' => 'Thêm dịch vụ mới',
    'SuaDichVu.php' => 'Sửa dịch vụ',
    'QuanLyKhuyenMai.php' => 'Quản lý khuyến mãi',
    'SuaKhuyenMai.php' => 'Sửa khuyến mãi',
    'QuanLyHoaDon.php' => 'Quản lý hóa đơn',
    'QuanLyDonHang.php' => 'Quản lý đơn hàng',
    'PhanQuyenNhanVien.php' => 'Phân quyền hệ thống',
    'CaiDat.php' => 'Cài đặt hệ thống',
    'QuanLyTonKho.php' => 'Quản lý tồn kho',
    'QuanLyKhachHang.php' => 'Quản lý khách hàng',
    'TuVanBacSi.php' => 'Tư vấn',
    'LichHenBacSi.php' => 'Lịch làm việc'
    
];

$pageTitle = $titles[$currentPage] ?? 'Bảng điều khiển Admin';

// Giả lập dữ liệu thông báo theo vai trò (Sau này bạn có thể lấy từ Database)
$maVaiTro = $_SESSION['maVaiTro'] ?? 1;
$notifications = [];

if ($maVaiTro == 1 || $maVaiTro == 2) { // Admin & Quản lý
    $notifications = [
        ['title' => 'Cảnh báo tồn kho', 'desc' => 'Có 5 sản phẩm sắp hết hàng.', 'time' => '10 phút trước', 'icon' => '📦'],
        ['title' => 'Yêu cầu phân quyền', 'desc' => 'NV Bán hàng yêu cầu thêm quyền sửa đơn.', 'time' => '1 giờ trước', 'icon' => '🔑'],
        ['title' => 'Báo cáo tháng', 'desc' => 'Báo cáo doanh thu tháng 4 đã sẵn sàng.', 'time' => '5 giờ trước', 'icon' => '📈']
    ];
} elseif ($maVaiTro == 3) { // Nhân viên Bán hàng
    $notifications = [
        ['title' => 'Đơn hàng mới', 'desc' => 'Khách hàng vừa đặt đơn #ORD-1204.', 'time' => '2 phút trước', 'icon' => '🛒'],
        ['title' => 'Khuyến mãi mới', 'desc' => 'Chương trình "Hè Rực Rỡ" đã bắt đầu.', 'time' => '3 giờ trước', 'icon' => '🎁']
    ];
} elseif ($maVaiTro == 4) { // Nhân viên Kho
    $notifications = [
        ['title' => 'Nhập kho', 'desc' => 'Lô hàng thú cưng mới sẽ về lúc 14:00.', 'time' => '30 phút trước', 'icon' => '🐾'],
        ['title' => 'Kiểm kê', 'desc' => 'Đã đến lịch kiểm kê định kỳ khu vực A.', 'time' => '2 giờ trước', 'icon' => '📋']
    ];
}
?>

<header class="header">
    <div class="header-left">
        <h2 class="page-title"><?= htmlspecialchars($pageTitle) ?></h2>
    </div>
    <div class="header-right">
        <div class="notification-container">
            <button class="icon-button">
                <svg viewBox="0 0 24.02 28" fill="none">
                    <path d="M4.23222 7.19444V9.13889H6.17667V15.9444C6.17667 17.2894 6.58176 18.4844 7.39194 19.5295C8.20213 20.5747 9.25537 21.2593 10.5517 21.5833V22.2639C10.5517 22.669 10.6934 23.0133 10.977 23.2969C11.2606 23.5804 11.6049 23.7222 12.01 23.7222C12.4151 23.7222 12.7594 23.5804 13.043 23.2969C13.3266 23.0133 13.4683 22.669 13.4683 22.2639V21.5833C14.7646 21.2593 15.8179 20.5747 16.6281 19.5295C17.4382 18.4844 17.8433 17.2894 17.8433 15.9444V9.13889H19.7878V7.19444H4.23222ZM12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 9.13889H15.8989V15.9444C15.8989 17.0139 15.5181 17.9294 14.7565 18.691C13.995 19.4525 13.0794 19.8333 12.01 19.8333C10.9406 19.8333 10.025 19.4525 9.26347 18.691C8.5019 17.9294 8.12111 17.0139 8.12111 15.9444V9.13889Z" fill="#475569" />
                </svg>
                <?php if (count($notifications) > 0): ?>
                    <span class="notification-badge"><?= count($notifications) ?></span>
                <?php endif; ?>
            </button>
            
            <div class="noti-card">
                <div class="noti-header">Thông báo mới</div>
                <div class="noti-body">
                    <?php if (count($notifications) > 0): ?>
                        <?php foreach ($notifications as $noti): ?>
                            <div class="noti-item">
                                <span class="noti-icon"><?= $noti['icon'] ?></span>
                                <div class="noti-content">
                                    <p class="noti-title"><?= htmlspecialchars($noti['title']) ?></p>
                                    <p class="noti-desc"><?= htmlspecialchars($noti['desc']) ?></p>
                                    <span class="noti-time"><?= htmlspecialchars($noti['time']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?> <?php else: ?>
                        <div style="padding: 20px; text-align: center; color: #94a3b8;">Không có thông báo mới</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <a href="CaiDat.php">
            <button class="icon-button">
                <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M9.33639 4.27778L8.9475 7.38889C8.73685 7.46991 8.53836 7.56713 8.35201 7.68056C8.16567 7.79398 7.98338 7.91551 7.80514 8.04514L4.91278 6.82986L2.23917 11.4479L4.74264 13.3438C4.72644 13.4572 4.71833 13.5666 4.71833 13.6719C4.71833 13.7772 4.71833 13.8866 4.71833 14C4.71833 14.1134 4.71833 14.2228 4.71833 14.3281C4.71833 14.4334 4.72644 14.5428 4.74264 14.6563L2.23917 16.5521L4.91278 21.1701L7.80514 19.9549C7.98338 20.0845 8.16972 20.206 8.36417 20.3194C8.55861 20.4329 8.75306 20.5301 8.9475 20.6111L9.33639 23.7222H14.6836L15.0725 20.6111C15.2831 20.5301 15.4816 20.4329 15.668 20.3194C15.8543 20.206 16.0366 20.0845 16.2149 19.9549L19.1072 21.1701L21.7808 16.5521L19.2774 14.6563C19.2936 14.5428 19.3017 14.4334 19.3017 14.3281C19.3017 14.2228 19.3017 14.1134 19.3017 14C19.3017 13.8866 19.3017 13.7772 19.3017 13.6719C19.3017 13.5666 19.2855 13.4572 19.2531 13.3438L21.7565 11.4479L19.0829 6.82986L16.2149 8.04514C16.0366 7.91551 15.8503 7.79398 15.6558 7.68056C15.4614 7.56713 15.2669 7.46991 15.0725 7.38889L14.6836 4.27778H9.33639ZM11.0378 6.22222H12.9579L13.2982 8.79861C13.8005 8.92824 14.2664 9.11863 14.6958 9.36979C15.1252 9.62095 15.5181 9.92477 15.8746 10.2812L18.2808 9.28472L19.2288 10.9375L17.1385 12.5174C17.2195 12.7442 17.2762 12.9832 17.3086 13.2344C17.341 13.4855 17.3572 13.7407 17.3572 14C17.3572 14.2593 17.341 14.5145 17.3086 14.7656C17.2762 15.0168 17.2195 15.2558 17.1385 15.4826L19.2288 17.0625L18.2808 18.7153L15.8746 17.6944C15.5181 18.0671 15.1252 18.3791 14.6958 18.6302C14.2664 18.8814 13.8005 19.0718 13.2982 19.2014L12.9822 21.7778H11.0621L10.7218 19.2014C10.2195 19.0718 9.75363 18.8814 9.32424 18.6302C8.89484 18.3791 8.5019 18.0752 8.14542 17.7188L5.73917 18.7153L4.79125 17.0625L6.88153 15.5069C6.80051 15.2639 6.7438 15.0208 6.71139 14.7778C6.67898 14.5347 6.66278 14.2755 6.66278 14C6.66278 13.7407 6.67898 13.4896 6.71139 13.2465C6.7438 13.0035 6.80051 12.7604 6.88153 12.5174L4.79125 10.9375L5.73917 9.28472L8.14542 10.3056C8.5019 9.93287 8.89484 9.62095 9.32424 9.36979C9.75363 9.11863 10.2195 8.92824 10.7218 8.79861L11.0378 6.22222ZM12.0586 10.5972C12.9984 10.5972 13.8005 10.9294 14.4649 11.5938C15.1292 12.2581 15.4614 13.0602 15.4614 14C15.4614 14.9398 15.1292 15.7419 14.4649 16.4063C13.8005 17.0706 12.9984 17.4028 12.0586 17.4028C11.1026 17.4028 10.2965 17.0706 9.64021 16.4063C8.98396 15.7419 8.65583 14.9398 8.65583 14C8.65583 13.0602 8.98396 12.2581 9.64021 11.5938C10.2965 10.9294 11.1026 10.5972 12.0586 10.5972Z"
                  fill="#475569"
                />
              </svg>
            </button>
        </a>
    </div>
</header>

<style>
    /* CSS cho Notification Hover */
    .notification-container { position: relative; }
    .noti-card {
        position: absolute; top: 120%; right: 0; width: 320px;
        background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        display: none; flex-direction: column; z-index: 9999; border: 1px solid #e2e8f0;
    }
    .notification-container:hover .noti-card { display: flex; }
    .noti-header { padding: 12px 16px; font-weight: 800; border-bottom: 1px solid #f1f5f9; color: #0f172a; }
    .noti-body { max-height: 400px; overflow-y: auto; }
    .noti-item { padding: 12px 16px; display: flex; gap: 12px; border-bottom: 1px solid #f8fafc; transition: background 0.2s; cursor: pointer; }
    .noti-item:hover { background: #f8fafc; }
    .noti-icon { font-size: 20px; }
    .noti-title { margin: 0; font-size: 14px; font-weight: 700; color: #1e293b; }
    .noti-desc { margin: 2px 0; font-size: 13px; color: #64748b; line-height: 1.4; }
    .noti-time { font-size: 11px; color: #94a3b8; }
</style>