<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$authPath = __DIR__ . '/../admin2/auth.php';
if (file_exists($authPath)) {
    require_once $authPath;
}

$currentPage = basename($_SERVER['PHP_SELF']);

// 2. LẤY THÔNG TIN TỪ SESSION
$hoVaTen = $_SESSION['hoVaTen'] ?? 'Khách hàng';
$email = $_SESSION['email'] ?? 'chưa cập nhật';
$anhDaiDien = !empty($_SESSION['anhDaiDien']) ? '../assets/images/users/'.$_SESSION['anhDaiDien'] : '../assets/icon/Admin/Aside/Admin.png';
$maVaiTro = $_SESSION['maVaiTro'] ?? 5; 

// 3. LOGIC VIẾT TẮT TÊN VAI TRÒ
$tenVaiTroHienThi = "Khách hàng";
switch ($maVaiTro) {
    case 1: $tenVaiTroHienThi = "Admin"; break;
    case 2: $tenVaiTroHienThi = "QL Cửa hàng"; break;
    case 3: $tenVaiTroHienThi = "NV Bán Hàng"; break;
    case 4: $tenVaiTroHienThi = "NV Kho"; break;
    case 6: $tenVaiTroHienThi = "Bác sĩ Thú y"; break;
}

// Khởi tạo trạng thái Active thông minh cho các nhóm menu
$isNhanVien = in_array($currentPage, ['QuanLyNguoiDung&TaiKhoan.php', 'ThemNhanVien.php', 'SuaTaiKhoan.php']);
$isKhachHang = in_array($currentPage, ['QuanLyKhachHang.php']);
$isThuCung = in_array($currentPage, ['QuanLyHoSoThuCung.php', 'ThemThuCung.php', 'SuaThuCung.php']);
$isSanPham = in_array($currentPage, ['QuanLySanPham.php', 'ThemSanPham.php', 'SuaSanPham.php']);
$isTonKho = in_array($currentPage, ['QuanLyTonKho.php']);
$isDichVu = in_array($currentPage, ['QuanLyDichVu.php', 'ThemDichVu.php', 'SuaDichVu.php']);
$isLichHen = in_array($currentPage, ['LichHenBacSi.php', 'HoSoYTeBacSi.php']);
$isTuVan = in_array($currentPage, ['TuVanBacSi.php']);
$isLienHe = in_array($currentPage, ['QuanLyLienHe.php']);
$isDonHang = in_array($currentPage, ['QuanLyDonHang.php']);
$isPOS = in_array($currentPage, ['BanHangPOS.php']);
?>
<aside class="sidebar">
  <div class="logo-container">
    <img src="../assets/icon/Admin/Aside/Logo.png" alt="DoCa Logo" class="logo-img" />
    <h1 class="brand-name">DoCa</h1>
  </div>

  <nav class="nav-menu">
    
    <?php if (hasPermission('QL_TONQUAN', 'xem')): ?>
    <a href="TongQuanHeThong.php" class="nav-link <?= ($currentPage == 'TongQuanHeThong.php') ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 20 24" fill="none"><path d="M10.8333 14.5V19.5H17.5V14.5H10.8333ZM2.5 11.1667V19.5H9.16667V11.1667H2.5ZM10.8333 4.5V12.8333H17.5V4.5H10.8333ZM2.5 4.5V9.5H9.16667V4.5H2.5ZM4.16667 12.8333H7.5V17.8333H4.16667V12.8333ZM12.5 6.16667H15.8333V11.1667H12.5V6.16667ZM12.5 16.1667H15.8333V17.8333H12.5V16.1667ZM4.16667 6.16667H7.5V7.83333H4.16667V6.16667Z" fill="currentColor"/></svg>
      <span>Bảng điều khiển</span>
    </a>
    <?php endif; ?>

    <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin: 16px 0 8px 16px; letter-spacing: 0.5px;">BÁN HÀNG & KHO</div>

    <?php if (hasPermission('QL_HOADON', 'xem')): ?>
    <a href="BanHangPOS.php" class="nav-link <?= $isPOS ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
      <span>Bán hàng POS</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_DONHANG', 'xem')): ?>
    <a href="QuanLyDonHang.php" class="nav-link <?= $isDonHang ? 'active' : '' ?>">
      <img src="<?= $isDonHang ? '../assets/icon/Admin/Aside/Products.svg' : '../assets/icon/Admin/Aside/Products 2.svg' ?>" class="nav-icon" style="width: 20px; height: 24px; object-fit: contain; transform: none !important;">
      <span>Đơn hàng online</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_TONKHO', 'xem')): ?>
    <a href="QuanLyTonKho.php" class="nav-link <?= $isTonKho ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
      <span>Quản lý Tồn kho</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_SANPHAM', 'xem')): ?>
    <a href="QuanLySanPham.php" class="nav-link <?= $isSanPham ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 20 24" fill="none"><path d="M7.125 5.33333H12.875L13.7083 8.66667H6.29167L7.125 5.33333ZM7.125 3.66667C6.73611 3.66667 6.39583 3.78472 6.10417 4.02083C5.8125 4.25694 5.61806 4.5625 5.52083 4.9375L4.58333 8.66667H15.4167L14.4792 4.9375C14.3819 4.5625 14.1875 4.25694 13.8958 4.02083C13.6042 3.78472 13.2639 3.66667 12.875 3.66667H7.125ZM4.16667 10.3333H15.8333V12H4.16667V10.3333ZM10 15.3333C10 16.7222 10.4861 17.9028 11.4583 18.875C12.4306 19.8472 13.6111 20.3333 15 20.3333C15 19.0833 14.6042 18 13.8125 17.0833C13.0208 16.1667 12.0278 15.6111 10.8333 15.4167V13.6667H17.5V10.3333C17.5 9.875 17.3368 9.48264 17.0104 9.15625C16.684 8.82986 16.2917 8.66667 15.8333 8.66667H4.16667C3.70833 8.66667 3.31597 8.82986 2.98958 9.15625C2.66319 9.48264 2.5 9.875 2.5 10.3333V13.6667H9.16667V15.4167C7.97222 15.6111 6.97917 16.1667 6.1875 17.0833C5.39583 18 5 19.0833 5 20.3333C6.38889 20.3333 7.56944 19.8472 8.54167 18.875C9.51389 17.9028 10 16.7222 10 15.3333Z" fill="currentColor"/></svg>
      <span>Sản phẩm</span>
    </a>
    <?php endif; ?>

    <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin: 16px 0 8px 16px; letter-spacing: 0.5px;">Y TẾ & KHÁCH HÀNG</div>

    <?php if (hasPermission('QL_LICHHEN', 'xem')): ?>
    <a href="LichHenBacSi.php" class="nav-link <?= $isLichHen ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
      <span>Lịch khám & Y tế</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_TUVAN', 'xem')): ?>
    <a href="TuVanBacSi.php" class="nav-link <?= $isTuVan ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
      <span>Tư vấn trực tuyến</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_KHACHHANG', 'xem')): ?>
    <a href="QuanLyKhachHang.php" class="nav-link <?= $isKhachHang ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <span>Khách hàng CRM</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_LIENHE', 'xem')): ?>
    <a href="QuanLyLienHe.php" class="nav-link <?= $isLienHe ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
      <span>Liên hệ</span>
    </a>
    <?php endif; ?>

    <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin: 16px 0 8px 16px; letter-spacing: 0.5px;">QUẢN TRỊ NỘI BỘ</div>

    <?php if (hasPermission('QL_NHANVIEN', 'xem')): ?>
    <a href="QuanLyNguoiDung&TaiKhoan.php" class="nav-link <?= $isNhanVien ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 20 24" fill="none"><path d="M0.833333 5.33333V7.66667C0.833333 8.13889 0.954861 8.57292 1.19792 8.96875C1.44097 9.36458 1.76389 9.66667 2.16667 9.875C3.02778 10.3056 3.90278 10.6285 4.79167 10.8437C5.68056 11.059 6.58333 11.1667 7.5 11.1667C8.41667 11.1667 9.31944 11.059 10.2083 10.8437C11.0972 10.6285 11.9722 10.3056 12.8333 9.875C13.2361 9.66667 13.559 9.36458 13.8021 8.96875C14.0451 8.57292 14.1667 8.13889 14.1667 7.66667V5.33333H0.833333ZM15.8333 5.33333V7.83333C15.8333 8.44444 15.6632 9.03125 15.3229 9.59375C14.9826 10.1562 14.5 10.6389 13.875 11.0417C14.5833 10.9583 15.25 10.816 15.875 10.6146C16.5 10.4132 17.0833 10.1667 17.625 9.875C18.125 9.59722 18.5069 9.28819 18.7708 8.94792C19.0347 8.60764 19.1667 8.23611 19.1667 7.83333V5.33333H15.8333ZM7.5 12C6.58333 12 5.79861 12.3264 5.14583 12.9792C4.49306 13.6319 4.16667 14.4167 4.16667 15.3333C4.16667 16.25 4.49306 17.0347 5.14583 17.6875C5.79861 18.3403 6.58333 18.6667 7.5 18.6667C8.41667 18.6667 9.20139 18.3403 9.85417 17.6875C10.5069 17.0347 10.8333 16.25 10.8333 15.3333C10.8333 14.4167 10.5069 13.6319 9.85417 12.9792C9.20139 12.3264 8.41667 12 7.5 12ZM15.8333 15.3333C15.8333 14.4167 15.5069 13.6319 14.8542 12.9792C14.2014 12.3264 13.4167 12 12.5 12C12.3472 12 12.1528 12.0174 11.9167 12.0521C11.6806 12.0868 11.4861 12.125 11.3333 12.1667C11.7083 12.6111 11.9965 13.1042 12.1979 13.6458C12.3993 14.1875 12.5 14.75 12.5 15.3333C12.5 15.9167 12.3993 16.4792 12.1979 17.0208C11.9965 17.5625 11.7083 18.0556 11.3333 18.5C11.5278 18.5694 11.7222 18.6146 11.9167 18.6354C12.1111 18.6563 12.3056 18.6667 12.5 18.6667C13.4167 18.6667 14.2014 18.3403 14.8542 17.6875C15.5069 17.0347 15.8333 16.25 15.8333 15.3333ZM2.5 7H12.5V7.66667C12.5 7.81944 12.4618 7.95833 12.3854 8.08333C12.309 8.20833 12.2083 8.30556 12.0833 8.375C11.3333 8.75 10.5764 9.03125 9.8125 9.21875C9.04861 9.40625 8.27778 9.5 7.5 9.5C6.72222 9.5 5.95139 9.40625 5.1875 9.21875C4.42361 9.03125 3.66667 8.75 2.91667 8.375C2.79167 8.30556 2.69097 8.20833 2.61458 8.08333C2.53819 7.95833 2.5 7.81944 2.5 7.66667V7ZM7.5 13.6667C7.95833 13.6667 8.35069 13.8299 8.67708 14.1562C9.00347 14.4826 9.16667 14.875 9.16667 15.3333C9.16667 15.7917 9.00347 16.184 8.67708 16.5104C8.35069 16.8368 7.95833 17 7.5 17C7.04167 17 6.64931 16.8368 6.32292 16.5104C5.99653 16.184 5.83333 15.7917 5.83333 15.3333C5.83333 14.875 5.99653 14.4826 6.32292 14.1562C6.64931 13.8299 7.04167 13.6667 7.5 13.6667Z" fill="currentColor"/></svg>
      <span>Nhân sự</span>
    </a>
    <?php endif; ?>

    <?php if (hasPermission('QL_PHANQUYEN', 'xem')): ?>
    <a href="PhanQuyenNhanVien.php" class="nav-link <?= ($currentPage == 'PhanQuyenNhanVien.php') ? 'active' : '' ?>">
      <svg class="nav-icon" style="transform: rotate(360deg);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
      <span>Phân quyền</span>
    </a>
    <?php endif; ?>

  </nav>

  <div class="user-profile">
    <div class="user-avatar">
      <img src="<?= htmlspecialchars($anhDaiDien) ?>" alt="Avatar" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;" />
    </div>
    <div class="user-info">
      <div class="user-name">
        <?= htmlspecialchars($hoVaTen) ?>
        <span style="font-size: 10px; color: #ff9800; font-weight: 800; display: block; margin-top: 2px;">
            (<?= $tenVaiTroHienThi ?>)
        </span>
      </div>
      <div class="user-email" style="font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;"><?= htmlspecialchars($email) ?></div>
    </div>
  </div>
</aside>