<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Lấy tên trang hiện tại để làm sáng menu (active)
$currentPage = basename($_SERVER['PHP_SELF']);

// Lấy thông tin user từ Session
$hoVaTen = $_SESSION['hoVaTen'] ?? 'Khách hàng';
$email = $_SESSION['email'] ?? 'chưa cập nhật';

// Xử lý avatar (Nếu không có ảnh thì xài ảnh mặc định)
$anhDaiDien = !empty($_SESSION['anhDaiDien']) ? $_SESSION['anhDaiDien'] : '../assets/icon/ThongTinCaNhan/user.png';
?>

<aside class="sidebar">
  <a href="../index.php" style="text-decoration: none; color: #1a1a1a">
    <div class="logo-container">
      <img src="../assets/icon/Admin/aside/Logo.png" alt="DoCa Logo" class="logo-img" />
      <h1 class="brand-name">DoCa</h1>
    </div>
  </a>
  
  <nav class="sidebar-nav">
    <a href="ThongTinCaNhan.php" class="nav-link <?= ($currentPage == 'ThongTinCaNhan.php') ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 20 23" fill="none">
        <path d="M10 11.5C9.10954 11.5 8.34725 11.8128 7.71313 12.4384C7.07902 13.0639 6.76196 13.816 6.76196 14.6944C6.76196 15.5729 7.07902 16.3249 7.71313 16.9505C8.34725 17.5761 9.10954 17.8889 10 17.8889C10.8905 17.8889 11.6528 17.5761 12.2869 16.9505C12.921 16.3249 13.238 15.5729 13.238 14.6944C13.238 13.816 12.921 13.0639 12.2869 12.4384C11.6528 11.8128 10.8905 11.5 10 11.5ZM3.52392 5.11111V7.34722C3.52392 7.79977 3.64197 8.21571 3.87808 8.59505C4.11418 8.97439 4.42787 9.26389 4.81913 9.46354C5.65563 9.87616 6.50561 10.1856 7.36909 10.3919C8.23257 10.5982 9.10954 10.7014 10 10.7014C10.8905 10.7014 11.7674 10.5982 12.6309 10.3919C13.4944 10.1856 14.3444 9.87616 15.1809 9.46354C15.5722 9.26389 15.8858 8.97439 16.1219 8.59505C16.358 8.21571 16.4761 7.79977 16.4761 7.34722V5.11111H3.52392ZM10 2.11111C10.6747 2.11111 11.3133 2.22222 11.9157 2.44444C12.5181 2.66667 13.0663 2.97453 13.5602 3.36806C14.054 3.76158 14.4753 4.22222 14.824 4.75C15.1727 5.27778 15.4307 5.84722 15.598 6.45833H4.40201C4.56928 5.84722 4.82731 5.27778 5.17608 4.75C5.52485 4.22222 5.946 3.76158 6.43976 3.36806C6.93351 2.97453 7.48193 2.66667 8.08434 2.44444C8.68675 2.22222 9.32531 2.11111 10 2.11111Z" fill="currentColor" transform="scale(1, -1) translate(0, -20)"/>
      </svg>
      <span>Thông tin cá nhân</span>
    </a>
    
    <a href="ThuCungCuaToi.php" class="nav-link <?= ($currentPage == 'ThuCungCuaToi.php' || $currentPage == 'ChiTietThuCung.php') ? 'active' : '' ?>">
      <img src="../assets/icon/<?= ($currentPage == 'ThuCungCuaToi.php' || $currentPage == 'ChiTietThuCung.php') ? 'Paw-white.svg' : 'Paw.svg' ?>" alt="Paw" style="width:24px; height:24px;"/>
      <span>Thú cưng của tôi</span>
    </a>
    
    <a href="LichSuDonHang.php" class="nav-link <?= ($currentPage == 'LichSuDonHang.php') ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24.02 28" fill="none">
        <path d="M6.17667 4.27778C5.64194 4.27778 5.18419 4.46817 4.8034 4.84896C4.42262 5.22975 4.23222 5.6875 4.23222 6.22222V17.8889C4.23222 18.4236 4.42262 18.8814 4.8034 19.2622C5.18419 19.6429 5.64194 19.8333 6.17667 19.8333H8.12111C8.12111 20.9028 8.5019 21.8183 9.26347 22.5799C10.025 23.3414 10.9406 23.7222 12.01 23.7222C13.0794 23.7222 13.995 23.3414 14.7565 22.5799C15.5181 21.8183 15.8989 20.9028 15.8989 19.8333H17.8433C18.3781 19.8333 18.8358 19.6429 19.2166 19.2622C19.5974 18.8814 19.7878 18.4236 19.7878 17.8889V6.22222C19.7878 5.6875 19.5974 5.22975 19.2166 4.84896C18.8358 4.46817 18.3781 4.27778 17.8433 4.27778H6.17667ZM6.17667 6.22222H17.8433V17.8889H15.8989V15.9444C15.8989 15.669 15.8057 15.4381 15.6194 15.2517C15.433 15.0654 15.2021 14.9722 14.9267 14.9722C14.6512 14.9722 14.4203 15.0654 14.234 15.2517C14.0476 15.4381 13.9544 15.669 13.9544 15.9444V17.8889H10.0656V15.9444C10.0656 15.669 9.97238 15.4381 9.78604 15.2517C9.5997 15.0654 9.3688 14.9722 9.09333 14.9722C8.81787 14.9722 8.58697 15.0654 8.40062 15.2517C8.21428 15.4381 8.12111 15.669 8.12111 15.9444V17.8889H6.17667V6.22222ZM10.0656 19.8333H13.9544C13.9544 20.3681 13.7641 20.8258 13.3833 21.2066C13.0025 21.5874 12.5447 21.7778 12.01 21.7778C11.4753 21.7778 11.0175 21.5874 10.6367 21.2066C10.2559 20.8258 10.0656 20.3681 10.0656 19.8333Z" fill="currentColor" transform="scale(1, -1) translate(0, -28)"/>
      </svg>
      <span>Đơn hàng của tôi</span>
    </a>
    
    <a href="LichChamSoc.php" class="nav-link <?= ($currentPage == 'LichChamSoc.php') ? 'active' : '' ?>">
      <img src="../assets/icon/Lic.svg" alt="Lich" style="width:24px; height:24px;"/>
      <span>Lịch chăm sóc</span>
    </a>
    
    <a href="MemBerShip.php" class="nav-link <?= ($currentPage == 'MemBerShip.php') ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none">
        <path d="M10.7884 9.86219C10.7573 9.76874 10.7448 9.67008 10.7518 9.57183C10.7588 9.47357 10.7851 9.37766 10.8291 9.28956C10.8732 9.20146 10.9341 9.12289 11.0086 9.05836C11.083 8.99382 11.1694 8.94458 11.2628 8.91344L12.3878 8.53844C12.5006 8.50085 12.6206 8.4906 12.7381 8.50852C12.8556 8.52645 12.9671 8.57203 13.0635 8.64152C13.16 8.71102 13.2385 8.80243 13.2926 8.90822C13.3468 9.01401 13.375 9.13115 13.375 9.25V13C13.375 13.1989 13.296 13.3897 13.1553 13.5303C13.0147 13.671 12.8239 13.75 12.625 13.75C12.4261 13.75 12.2353 13.671 12.0947 13.5303C11.954 13.3897 11.875 13.1989 11.875 13V10.2906L11.7372 10.3366C11.6437 10.3677 11.5451 10.3802 11.4468 10.3732C11.3486 10.3662 11.2527 10.3399 11.1646 10.2959C11.0765 10.2518 10.9979 10.1909 10.9334 10.1164C10.8688 10.042 10.8196 9.95564 10.7884 9.86219ZM23.5 19.75C23.5 19.9489 23.421 20.1397 23.2803 20.2803C23.1397 20.421 22.9489 20.5 22.75 20.5H1.75C1.55109 20.5 1.36032 20.421 1.21967 20.2803C1.07902 20.1397 1 19.9489 1 19.75C1 19.5511 1.07902 19.3603 1.21967 19.2197C1.36032 19.079 1.55109 19 1.75 19H2.5V10C2.5 9.60218 2.65804 9.22064 2.93934 8.93934C3.22064 8.65804 3.60218 8.5 4 8.5H7.75V5.5C7.75 5.10218 7.90804 4.72064 8.18934 4.43934C8.47064 4.15804 8.85218 4 9.25 4H15.25C15.6478 4 16.0294 4.15804 16.3107 4.43934C16.592 4.72064 16.75 5.10218 16.75 5.5V12.25H20.5C20.8978 12.25 21.2794 12.408 21.5607 12.6893C21.842 12.9706 22 13.3522 22 13.75V19H22.75C22.9489 19 23.1397 19.079 23.2803 19.2197C23.421 19.3603 23.5 19.5511 23.5 19.75ZM16.75 13.75V19H20.5V13.75H16.75ZM9.25 19H15.25V5.5H9.25V19ZM4 19H7.75V10H4V19Z" fill="currentColor"/>
      </svg>
      <span>Membership</span>
    </a>
  </nav>

  <div class="user-info" style="display: flex; align-items: center; gap: 12px; padding: 16px 24px; border-top: 1px solid #e2e8f0; margin-top: auto;">
    <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #f1f5f9; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
        <?php if (!empty($_SESSION['anhDaiDien'])): ?>
            <img src="<?= htmlspecialchars($_SESSION['anhDaiDien']) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;" />
        <?php else: ?>
            <span style="font-weight: bold; color: #64748b; font-size: 16px;"><?= mb_substr($hoVaTen, 0, 1, "UTF-8") ?></span>
        <?php endif; ?>
    </div>
    
    <div class="user-details" style="overflow: hidden;">
      <div class="user-name" style="font-weight: 700; color: #0f172a; font-size: 14px; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
          <?= htmlspecialchars($hoVaTen) ?>
      </div>
      <div class="user-email" style="font-size: 12px; color: #64748b; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
          <?= htmlspecialchars($email) ?>
      </div>
    </div>
  </div>
</aside>