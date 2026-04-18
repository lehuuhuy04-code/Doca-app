<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ThongTinCaNhan.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
    <div class="app-container">
      <!-- Sidebar -->
      <aside class="sidebar">
        <!-- Logo -->
        <a href="Test.html" style="text-decoration: none; color: #1a1a1a">
          <div class="logo-container">
            <img
              src="../assets/icon/Admin/aside/Logo.png"
              alt="DoCa Logo"
              class="logo-img"
            />
            <h1 class="brand-name">DoCa</h1>
          </div>
        </a>
        <!-- Navigation -->
        <nav class="sidebar-nav">
          <a href="ThongTinCaNhan.html" class="nav-link active">
            <svg class="nav-icon" viewBox="0 0 20 23" fill="none">
              <path
                d="M10 11.5C9.10954 11.5 8.34725 11.8128 7.71313 12.4384C7.07902 13.0639 6.76196 13.816 6.76196 14.6944C6.76196 15.5729 7.07902 16.3249 7.71313 16.9505C8.34725 17.5761 9.10954 17.8889 10 17.8889C10.8905 17.8889 11.6528 17.5761 12.2869 16.9505C12.921 16.3249 13.238 15.5729 13.238 14.6944C13.238 13.816 12.921 13.0639 12.2869 12.4384C11.6528 11.8128 10.8905 11.5 10 11.5ZM3.52392 5.11111V7.34722C3.52392 7.79977 3.64197 8.21571 3.87808 8.59505C4.11418 8.97439 4.42787 9.26389 4.81913 9.46354C5.65563 9.87616 6.50561 10.1856 7.36909 10.3919C8.23257 10.5982 9.10954 10.7014 10 10.7014C10.8905 10.7014 11.7674 10.5982 12.6309 10.3919C13.4944 10.1856 14.3444 9.87616 15.1809 9.46354C15.5722 9.26389 15.8858 8.97439 16.1219 8.59505C16.358 8.21571 16.4761 7.79977 16.4761 7.34722V5.11111H3.52392ZM10 2.11111C10.6747 2.11111 11.3133 2.22222 11.9157 2.44444C12.5181 2.66667 13.0663 2.97453 13.5602 3.36806C14.054 3.76158 14.4753 4.22222 14.824 4.75C15.1727 5.27778 15.4307 5.84722 15.598 6.45833H4.40201C4.56928 5.84722 4.82731 5.27778 5.17608 4.75C5.52485 4.22222 5.946 3.76158 6.43976 3.36806C6.93351 2.97453 7.48193 2.66667 8.08434 2.44444C8.68675 2.22222 9.32531 2.11111 10 2.11111Z"
                fill="currentColor"
                transform="scale(1, -1) translate(0, -20)"
              />
            </svg>
            <span>Thông tin cá nhân</span>
          </a>
          <a href="ThuCungCuaToi.html" class="nav-link">
            <img src="../assets/icon/Paw.svg" alt="" />
            <span>Thú cưng của tôi</span>
          </a>
          <a href="LichSuDonHang.html" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 24.02 28" fill="none">
              <path
                d="M6.17667 4.27778C5.64194 4.27778 5.18419 4.46817 4.8034 4.84896C4.42262 5.22975 4.23222 5.6875 4.23222 6.22222V17.8889C4.23222 18.4236 4.42262 18.8814 4.8034 19.2622C5.18419 19.6429 5.64194 19.8333 6.17667 19.8333H8.12111C8.12111 20.9028 8.5019 21.8183 9.26347 22.5799C10.025 23.3414 10.9406 23.7222 12.01 23.7222C13.0794 23.7222 13.995 23.3414 14.7565 22.5799C15.5181 21.8183 15.8989 20.9028 15.8989 19.8333H17.8433C18.3781 19.8333 18.8358 19.6429 19.2166 19.2622C19.5974 18.8814 19.7878 18.4236 19.7878 17.8889V6.22222C19.7878 5.6875 19.5974 5.22975 19.2166 4.84896C18.8358 4.46817 18.3781 4.27778 17.8433 4.27778H6.17667ZM6.17667 6.22222H17.8433V17.8889H15.8989V15.9444C15.8989 15.669 15.8057 15.4381 15.6194 15.2517C15.433 15.0654 15.2021 14.9722 14.9267 14.9722C14.6512 14.9722 14.4203 15.0654 14.234 15.2517C14.0476 15.4381 13.9544 15.669 13.9544 15.9444V17.8889H10.0656V15.9444C10.0656 15.669 9.97238 15.4381 9.78604 15.2517C9.5997 15.0654 9.3688 14.9722 9.09333 14.9722C8.81787 14.9722 8.58697 15.0654 8.40062 15.2517C8.21428 15.4381 8.12111 15.669 8.12111 15.9444V17.8889H6.17667V6.22222ZM10.0656 19.8333H13.9544C13.9544 20.3681 13.7641 20.8258 13.3833 21.2066C13.0025 21.5874 12.5447 21.7778 12.01 21.7778C11.4753 21.7778 11.0175 21.5874 10.6367 21.2066C10.2559 20.8258 10.0656 20.3681 10.0656 19.8333Z"
                fill="currentColor"
                transform="scale(1, -1) translate(0, -28)"
              />
            </svg>
            <span>Đơn hàng của tôi</span>
          </a>
          <a href="LichChamSoc.html" class="nav-link">
            <img src="../assets/icon/Lic.svg" alt="" />
            <span>Lịch chăm sóc</span>
          </a>
          <a href="MemBerShip.html" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none">
              <path
                d="M10.7884 9.86219C10.7573 9.76874 10.7448 9.67008 10.7518 9.57183C10.7588 9.47357 10.7851 9.37766 10.8291 9.28956C10.8732 9.20146 10.9341 9.12289 11.0086 9.05836C11.083 8.99382 11.1694 8.94458 11.2628 8.91344L12.3878 8.53844C12.5006 8.50085 12.6206 8.4906 12.7381 8.50852C12.8556 8.52645 12.9671 8.57203 13.0635 8.64152C13.16 8.71102 13.2385 8.80243 13.2926 8.90822C13.3468 9.01401 13.375 9.13115 13.375 9.25V13C13.375 13.1989 13.296 13.3897 13.1553 13.5303C13.0147 13.671 12.8239 13.75 12.625 13.75C12.4261 13.75 12.2353 13.671 12.0947 13.5303C11.954 13.3897 11.875 13.1989 11.875 13V10.2906L11.7372 10.3366C11.6437 10.3677 11.5451 10.3802 11.4468 10.3732C11.3486 10.3662 11.2527 10.3399 11.1646 10.2959C11.0765 10.2518 10.9979 10.1909 10.9334 10.1164C10.8688 10.042 10.8196 9.95564 10.7884 9.86219ZM23.5 19.75C23.5 19.9489 23.421 20.1397 23.2803 20.2803C23.1397 20.421 22.9489 20.5 22.75 20.5H1.75C1.55109 20.5 1.36032 20.421 1.21967 20.2803C1.07902 20.1397 1 19.9489 1 19.75C1 19.5511 1.07902 19.3603 1.21967 19.2197C1.36032 19.079 1.55109 19 1.75 19H2.5V10C2.5 9.60218 2.65804 9.22064 2.93934 8.93934C3.22064 8.65804 3.60218 8.5 4 8.5H7.75V5.5C7.75 5.10218 7.90804 4.72064 8.18934 4.43934C8.47064 4.15804 8.85218 4 9.25 4H15.25C15.6478 4 16.0294 4.15804 16.3107 4.43934C16.592 4.72064 16.75 5.10218 16.75 5.5V12.25H20.5C20.8978 12.25 21.2794 12.408 21.5607 12.6893C21.842 12.9706 22 13.3522 22 13.75V19H22.75C22.9489 19 23.1397 19.079 23.2803 19.2197C23.421 19.3603 23.5 19.5511 23.5 19.75ZM16.75 13.75V19H20.5V13.75H16.75ZM9.25 19H15.25V5.5H9.25V19ZM4 19H7.75V10H4V19Z"
                fill="currentColor"
              />
            </svg>
            <span>Membership</span>
          </a>
          <!-- <a href="#" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 24.02 28" fill="none">
              <path
                d="M11.9614 8.16667C12.3017 8.16667 12.5893 8.28414 12.8242 8.5191C13.0592 8.75405 13.1767 9.04167 13.1767 9.38194C13.1767 9.72222 13.0592 10.0098 12.8242 10.2448C12.5893 10.4797 12.3017 10.5972 11.9614 10.5972C11.6211 10.5972 11.3335 10.4797 11.0985 10.2448C10.8636 10.0098 10.7461 9.72222 10.7461 9.38194C10.7461 9.04167 10.8636 8.75405 11.0985 8.5191C11.3335 8.28414 11.6211 8.16667 11.9614 8.16667ZM11.0864 11.9097H12.885C12.885 12.4444 12.9458 12.8657 13.0673 13.1736C13.1888 13.4815 13.5331 13.9028 14.1003 14.4375C14.5216 14.8588 14.8538 15.2598 15.0968 15.6406C15.3399 16.0214 15.4614 16.4792 15.4614 17.0139C15.4614 17.9213 15.1292 18.6181 14.4649 19.1042C13.8005 19.5903 13.0146 19.8333 12.1072 19.8333C11.1836 19.8333 10.4342 19.5903 9.85896 19.1042C9.28373 18.6181 8.88269 18.0347 8.65583 17.3542L10.26 16.7222C10.341 17.0139 10.5233 17.3299 10.8069 17.6701C11.0904 18.0104 11.5239 18.1806 12.1072 18.1806C12.6257 18.1806 13.0146 18.0388 13.2739 17.7552C13.5331 17.4716 13.6628 17.1597 13.6628 16.8194C13.6628 16.4954 13.5656 16.1916 13.3711 15.908C13.1767 15.6244 12.9336 15.3611 12.6419 15.1181C11.929 14.4861 11.4915 14.0081 11.3294 13.684C11.1674 13.36 11.0864 12.7685 11.0864 11.9097ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                fill="currentColor"
                transform="scale(1, -1) translate(0, -28)"
              />
            </svg>
            <span>Yêu cầu hỗ trợ</span>
          </a> -->
        </nav>

        <!-- User Info -->
        <div class="user-info">
          <img src="../assets/icon/ThongTinCaNhan/user.png" alt="" />
          <div class="user-details">
            <div class="user-name">User</div>
            <div class="user-email">user@petshop.vn</div>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Top Navigation -->
        <header class="top-nav">
          <nav class="top-menu">
            <a href="#" class="menu-item">Trang chủ</a>
            <a href="#" class="menu-item">Cửa hàng</a>
            <a href="#" class="menu-item">Dịch vụ</a>
            <a href="#" class="menu-item">Sự kiện</a>
            <a href="#" class="menu-item">Blog</a>
            <a href="#" class="menu-item">Liên hệ</a>
          </nav>
          <div class="action-group">
            <div class="search-box">
              <svg viewBox="0 0 24 24" fill="none">
                <path
                  d="M21.7748 20.6875L16.9656 15.8793C18.3595 14.2058 19.0546 12.0594 18.9062 9.88649C18.7579 7.7136 17.7775 5.68155 16.1691 4.21306C14.5607 2.74457 12.448 1.9527 10.2707 2.00219C8.09327 2.05167 6.01878 2.9387 4.47874 4.47874C2.9387 6.01878 2.05167 8.09327 2.00219 10.2707C1.9527 12.448 2.74457 14.5607 4.21306 16.1691C5.68155 17.7775 7.7136 18.7579 9.88649 18.9062C12.0594 19.0546 14.2058 18.3595 15.8793 16.9656L20.6875 21.7748C20.7589 21.8462 20.8437 21.9028 20.937 21.9415C21.0302 21.9801 21.1302 22 21.2312 22C21.3321 22 21.4321 21.9801 21.5254 21.9415C21.6187 21.9028 21.7034 21.8462 21.7748 21.7748C21.8462 21.7034 21.9028 21.6187 21.9415 21.5254C21.9801 21.4321 22 21.3321 22 21.2312C22 21.1302 21.9801 21.0302 21.9415 20.937C21.9028 20.8437 21.8462 20.7589 21.7748 20.6875ZM3.55803 10.4736C3.55803 9.10583 3.96362 7.76878 4.72351 6.63151C5.4834 5.49425 6.56347 4.60787 7.82713 4.08444C9.09078 3.56102 10.4813 3.42407 11.8228 3.69091C13.1643 3.95775 14.3965 4.61639 15.3637 5.58355C16.3308 6.55071 16.9895 7.78295 17.2563 9.12444C17.5231 10.4659 17.3862 11.8564 16.8628 13.1201C16.3393 14.3837 15.453 15.4638 14.3157 16.2237C13.1784 16.9836 11.8414 17.3892 10.4736 17.3892C8.6401 17.3872 6.88228 16.6579 5.5858 15.3614C4.28932 14.0649 3.56006 12.3071 3.55803 10.4736Z"
                  fill="#666666"
                />
              </svg>
              <span>Tìm kiếm</span>
            </div>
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
              <div class="avatar-small">H</div>
              <svg class="dropdown-arrow" viewBox="0 0 12 24" fill="none">
                <path
                  d="M10.157 12.711L4.5 18.368L3.086 16.954L8.036 12.004L3.086 7.054L4.5 5.64L10.157 11.297C10.3445 11.4845 10.4498 11.7388 10.4498 12.004C10.4498 12.2692 10.3445 12.5235 10.157 12.711Z"
                  fill="black"
                />
              </svg>
            </div>
          </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
          <div class="content-wrapper">
            <!-- Profile and Stats Section -->
            <section class="profile-stats-section">
              <!-- User Profile Card -->
              <article class="profile-card">
                <div class="profile-image-wrapper">
                  <img
                    src="../assets/icon/ThongTinCaNhan/1.png"
                    alt="Nguyễn Thị D"
                    class="profile-image"
                  />
                  <div class="edit-badge">
                    <svg viewBox="0 0 14.02 16" fill="none">
                      <path
                        d="M5.12111 2.16667L4.06556 3.94444L2.06556 4.38889L2.26 6.44444L0.898889 8L2.26 9.55556L2.06556 11.6111L4.06556 12.0556L5.12111 13.8333L7.01 13.0278L8.89889 13.8333L9.95444 12.0556L11.9544 11.6111L11.76 9.55556L13.1211 8L11.76 6.44444L11.9544 4.38889L9.95444 3.94444L8.89889 2.16667L7.01 2.97222L5.12111 2.16667ZM5.59333 3.58333L7.01 4.19444L8.45444 3.58333L9.23222 4.91667L10.76 5.27778L10.6211 6.83333L11.6489 8L10.6211 9.19444L10.76 10.75L9.23222 11.0833L8.42667 12.4167L7.01 11.8056L5.56556 12.4167L4.78778 11.0833L3.26 10.75L3.39889 9.19444L2.37111 8L3.39889 6.83333L3.26 5.25L4.78778 4.91667L5.59333 3.58333ZM6.42667 6.02778L9.56556 9.16667L8.78778 9.97222L6.42667 7.61111L5.23222 8.77778L4.45444 8L6.42667 6.02778Z"
                        fill="white"
                        transform="scale(1, -1) translate(0, -16)"
                      />
                    </svg>
                  </div>
                </div>
                <div class="profile-info">
                  <div class="profile-header">
                    <h2>Nguyễn Thị D</h2>
                    <span class="vip-badge">HẠNG VÀNG (VIP)</span>
                  </div>
                  <p class="member-since">Thành viên từ: 12/05/2022</p>
                  <div class="profile-actions">
                    <button class="btn-edit">Chỉnh sửa hồ sơ</button>
                    <button class="btn-change-password">Đổi mật khẩu</button>
                  </div>
                </div>
              </article>

              <!-- Stats Cards -->
              <div class="stats-cards">
                <div class="stat-card">
                  <div class="stat-icon stat-icon-points">
                    <img src="../assets/icon/ThongTinCaNhan/Icon-11.svg" alt="" />
                  </div>
                  <div class="stat-content">
                    <div class="stat-label">ĐIỂM TÍCH LŨY</div>
                    <div class="stat-value">2,450 pts</div>
                    <div class="stat-change positive">
                      <svg viewBox="0 0 14.01 15.9886" fill="none">
                        <path
                          d="M2.23063 4.66334L1.45341 5.44056L5.56159 9.5765L7.78222 7.35586L10.6691 10.2149H9.22564V11.3252H12.5566V7.99429H11.4463V9.43771L7.78222 5.77366L5.56159 7.99429L2.23063 4.66334Z"
                          fill="#0D9488"
                          transform="scale(1, -1) translate(0, -15.9886)"
                        />
                      </svg>
                      <span>+12% tháng này</span>
                    </div>
                  </div>
                </div>
                <div class="stat-card">
                  <div class="stat-icon stat-icon-money">
                    <img src="../assets/icon/ThongTinCaNhan/Icon-7.svg" alt="" />
                  </div>
                  <div class="stat-content">
                    <div class="stat-label">TỔNG CHI TIÊU</div>
                    <div class="stat-value">15.800.000đ</div>
                    <div class="stat-change positive">
                      <svg viewBox="0 0 14.01 15.9886" fill="none">
                        <path
                          d="M2.23063 4.66334L1.45341 5.44056L5.56159 9.5765L7.78222 7.35586L10.6691 10.2149H9.22564V11.3252H12.5566V7.99429H11.4463V9.43771L7.78222 5.77366L5.56159 7.99429L2.23063 4.66334Z"
                          fill="#0D9488"
                          transform="scale(1, -1) translate(0, -15.9886)"
                        />
                      </svg>
                      <span>+5% tháng này</span>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- Pets Section -->
            <section class="pets-section">
              <div class="section-header">
                <h2>
                  <img src="../assets/icon/ThongTinCaNhan/Icon (1).svg" alt="" />
                  Thú cưng của tôi
                </h2>
                <button class="add-pet-btn">
                  <img src="../assets/icon/ThongTinCaNhan/Icon-6.svg" alt="" />
                  Thêm thú cưng mới
                </button>
              </div>

              <div class="pets-grid">
                <!-- Pet Card 1 -->
                <article class="pet-card">
                  <div
                    class="pet-image"
                    style="background-image: url(/icon/ThongTinCaNhan/2.png)"
                  ></div>
                  <div class="pet-info">
                    <div class="pet-header">
                      <h3>Milo</h3>
                      <span class="pet-breed">CHÓ GOLDEN</span>
                    </div>
                    <div class="pet-details">
                      <div class="pet-detail">
                        <img src="../assets/icon/ThongTinCaNhan/Icon-4.svg" alt="" />
                        <span>2 tuổi 4 tháng</span>
                      </div>
                      <div class="pet-detail">
                        <img src="../assets/icon/ThongTinCaNhan/Icon-2.svg" alt="" />
                        <span>24.5 kg</span>
                      </div>
                    </div>
                    <button class="pet-action-btn">Xem hồ sơ sức khỏe</button>
                  </div>
                </article>

                <!-- Pet Card 2 -->
                <article class="pet-card">
                  <div
                    class="pet-image"
                    style="background-image: url(/icon/ThongTinCaNhan/3.png)"
                  ></div>
                  <div class="pet-info">
                    <div class="pet-header">
                      <h3>Luna</h3>
                      <span class="pet-breed">MÈO ANH LÔNG NGẮN</span>
                    </div>
                    <div class="pet-details">
                      <div class="pet-detail">
                        <img src="../assets/icon/ThongTinCaNhan/Icon-4.svg" alt="" />
                        <span>1 tuổi 2 tháng</span>
                      </div>
                      <div class="pet-detail">
                        <img src="../assets/icon/ThongTinCaNhan/Icon-2.svg" alt="" />
                        <span>4.2 kg</span>
                      </div>
                    </div>
                    <button class="pet-action-btn">Xem hồ sơ sức khỏe</button>
                  </div>
                </article>

                <!-- Add Pet Card -->
                <div class="add-pet-card">
                  <div class="add-pet-icon">
                    <svg viewBox="0 0 36 44" fill="none">
                      <path
                        d="M16.5 20.5H7.5V23.5H16.5V32.5H19.5V23.5H28.5V20.5H19.5V11.5H16.5V20.5Z"
                        fill="#A17C45"
                        transform="scale(1, -1) translate(0, -44)"
                      />
                    </svg>
                  </div>
                  <p>Thêm thú cưng mới</p>
                </div>
              </div>
            </section>

            <!-- Orders and Calendar Section -->
            <section class="orders-calendar-section">
              <!-- Orders -->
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
                      <tr>
                        <td class="order-id">#ORD-9021</td>
                        <td class="order-date">22/10/2023</td>
                        <td class="order-total">1,250,000đ</td>
                        <td>
                          <span class="status-badge status-delivered"
                            >Đã giao</span
                          >
                        </td>
                      </tr>
                      <tr>
                        <td class="order-id">#ORD-8854</td>
                        <td class="order-date">15/10/2023</td>
                        <td class="order-total">450,000đ</td>
                        <td>
                          <span class="status-badge status-shipping"
                            >Đang vận chuyển</span
                          >
                        </td>
                      </tr>
                      <tr>
                        <td class="order-id">#ORD-8712</td>
                        <td class="order-date">08/10/2023</td>
                        <td class="order-total">2,100,000đ</td>
                        <td>
                          <span class="status-badge status-delivered"
                            >Đã giao</span
                          >
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="table-footer">
                    <a href="#" class="view-all-link">Xem tất cả đơn hàng</a>
                  </div>
                </div>
              </div>

              <!-- Calendar -->
              <div class="calendar-section">
                <h2>
                  <img src="../assets/icon/ThongTinCaNhan/Icon-9.svg" alt="" />
                  Lịch chăm sóc sắp tới
                </h2>
                <div class="calendar-items">
                  <div class="calendar-item priority-high">
                    <div class="calendar-date">
                      <div class="date-month">Tháng 11</div>
                      <div class="date-day">05</div>
                    </div>
                    <div class="calendar-details">
                      <h3>Tiêm phòng dại</h3>
                      <p>Thú cưng: <strong>Milo</strong></p>
                    </div>
                    <div class="calendar-action">
                      <svg viewBox="0 0 24.01 27.9883" fill="none">
                        <path
                          d="M12.005 5.24781C11.4705 5.24781 11.0129 5.43813 10.6323 5.81876C10.2517 6.19939 10.0614 6.65695 10.0614 7.19145C10.0614 7.72595 10.2517 8.18351 10.6323 8.56414C11.0129 8.94477 11.4705 9.13508 12.005 9.13508C12.5395 9.13508 12.9971 8.94477 13.3777 8.56414C13.7583 8.18351 13.9486 7.72595 13.9486 7.19145C13.9486 6.65695 13.7583 6.19939 13.3777 5.81876C12.9971 5.43813 12.5395 5.24781 12.005 5.24781ZM10.0614 11.0787V22.7405H13.9486V11.0787H10.0614Z"
                          fill="#EF4444"
                          transform="scale(1, -1) translate(0, -27.9883)"
                        />
                      </svg>
                    </div>
                  </div>
                  <div class="calendar-item">
                    <div class="calendar-date">
                      <div class="date-month">Tháng 11</div>
                      <div class="date-day">12</div>
                    </div>
                    <div class="calendar-details">
                      <h3>Spa & Grooming</h3>
                      <p>Thú cưng: <strong>Luna</strong></p>
                    </div>
                    <div class="calendar-action">
                      <img src="../assets/icon/ThongTinCaNhan/Icon.svg" alt="" />
                    </div>
                  </div>
                  <button class="calendar-add-btn">Đặt lịch hẹn mới</button>
                </div>
              </div>
            </section>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
