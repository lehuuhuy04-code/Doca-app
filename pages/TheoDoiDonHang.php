<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/TheoDoiDonHang.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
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
          <a href="ThongTinCaNhan.html" class="nav-link">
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
          <a href="LichSuDonHang.html" class="nav-link active">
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

        <div class="content-wrapper">
          <!-- Breadcrumb -->
          <div class="breadcrumb-area">
            <img src="../assets/icon/TheoDoiDonHang/1.svg" alt="" />
            <span class="breadcrumb-text">Hành trình vận chuyển</span>
          </div>

          <div class="header-row">
            <div>
              <h1 class="page-title">Theo dõi hành trình đơn hàng</h1>
              <div class="order-meta">
                Mã đơn hàng: <span class="order-code">#PET123456789</span> •
                Ngày đặt: 20/11/2023
              </div>
            </div>
            <div class="action-buttons">
              <button class="btn btn-outline">
                <svg viewBox="0 0 18 22" width="18" height="22">
                  <path
                    d="M12 14V16.25H6V14H4.5V17.75H13.5V14H12ZM3 12.5C3 12.5 3.07187 12.5 3.21562 12.5C3.35937 12.5 3.5375 12.5 3.75 12.5H14.25C14.4625 12.5 14.6406 12.5 14.7844 12.5C14.9281 12.5 15 12.5 15 12.5H13.5H4.5H3ZM13.5 10.625C13.7125 10.625 13.8906 10.6969 14.0344 10.8406C14.1781 10.9844 14.25 11.1625 14.25 11.375C14.25 11.5875 14.1781 11.7656 14.0344 11.9094C13.8906 12.0531 13.7125 12.125 13.5 12.125C13.2875 12.125 13.1094 12.0531 12.9656 11.9094C12.8219 11.7656 12.75 11.5875 12.75 11.375C12.75 11.1625 12.8219 10.9844 12.9656 10.8406C13.1094 10.6969 13.2875 10.625 13.5 10.625ZM12 5.75V8.75H6V5.75H12ZM13.5 4.25H4.5V7.25H1.5V11.75C1.5 12.3875 1.71875 12.9219 2.15625 13.3531C2.59375 13.7844 3.125 14 3.75 14H14.25C14.8875 14 15.4219 13.7844 15.8531 13.3531C16.2844 12.9219 16.5 12.3875 16.5 11.75V7.25H13.5V4.25ZM15 8.75V11.75C15 11.9625 14.9281 12.1406 14.7844 12.2844C14.6406 12.4281 14.4625 12.5 14.25 12.5H3.75C3.5375 12.5 3.35937 12.4281 3.21562 12.2844C3.07187 12.1406 3 11.9625 3 11.75V8.75H4.5V10.25H13.5V8.75H15Z"
                    fill="#0D121B"
                  />
                </svg>
                In hóa đơn
              </button>
              <button class="btn btn-primary">
                <svg viewBox="0 0 18 22" width="18" height="22">
                  <path
                    d="M1.5 3.5V17C1.5 17.4125 1.64687 17.7656 1.94062 18.0594C2.23437 18.3531 2.5875 18.5 3 18.5H15C15.4125 18.5 15.7656 18.3531 16.0594 18.0594C16.3531 17.7656 16.5 17.4125 16.5 17V8C16.5 7.5875 16.3531 7.23437 16.0594 6.94062C15.7656 6.64687 15.4125 6.5 15 6.5H4.5L1.5 3.5ZM3.8625 8H15V17H3V7.15625L3.8625 8Z"
                    fill="white"
                  />
                </svg>
                Chat hỗ trợ
              </button>
            </div>
          </div>

          <div class="dashboard-grid">
            <div class="left-column">
              <div class="tracking-card card">
                <div class="tracking-header">
                  <svg viewBox="0 0 24 28" width="24" height="28">
                    <path
                      d="M7.14889 9.13889H9.09333V14H7.14889V9.13889ZM14.9267 9.13889H16.8711V18.8611H14.9267V9.13889ZM11.0378 9.13889H12.9822V12.0556H11.0378V9.13889ZM11.0378 14H12.9822V15.9444H11.0378V14ZM5.20444 5.25C4.66972 5.25 4.21197 5.44039 3.83118 5.82118C3.45039 6.20197 3.26 6.65972 3.26 7.19444V20.8056C3.26 21.3403 3.45039 21.798 3.83118 22.1788C4.21197 22.5596 4.66972 22.75 5.20444 22.75H18.8156C19.3503 22.75 19.808 22.5596 20.1888 22.1788C20.5696 21.798 20.76 21.3403 20.76 20.8056V7.19444C20.76 6.65972 20.5696 6.20197 20.1888 5.82118C19.808 5.44039 19.3503 5.25 18.8156 5.25H5.20444ZM5.20444 7.19444H18.8156V20.8056H5.20444V7.19444Z"
                      fill="#FF9800"
                    />
                  </svg>
                  <span
                    >Trạng thái hiện tại:
                    <span class="tracking-status-text"
                      >Đang giao hàng</span
                    ></span
                  >
                </div>

                <div class="timeline">
                  <!-- Step 1 -->
                  <div class="timeline-item completed">
                    <div class="timeline-line"></div>
                    <div class="timeline-icon">
                      <img src="../assets/icon/TheoDoiDonHang/Icon-11.svg" alt="" />
                    </div>
                    <div class="timeline-content">
                      <div class="timeline-row">
                        <div class="timeline-title">Đã đặt đơn</div>
                        <div class="timeline-date">20/11 - 10:30</div>
                      </div>
                      <div class="timeline-desc">
                        Đơn hàng đã được tiếp nhận hệ thống và thanh toán thành
                        công.
                      </div>
                    </div>
                  </div>

                  <!-- Step 2 -->
                  <div class="timeline-item completed">
                    <div class="timeline-line"></div>
                    <div class="timeline-icon">
                      <!-- Box Icon in Orange Circle -->
                      <img src="../assets/icon/TheoDoiDonHang/Icon-6.svg" alt="" />
                    </div>
                    <div class="timeline-content">
                      <div class="timeline-row">
                        <div class="timeline-title">Đang xử lý</div>
                        <div class="timeline-date">20/11 - 14:15</div>
                      </div>
                      <div class="timeline-desc">
                        Nhân viên kho đang soạn hàng, đóng gói và kiểm tra chất
                        lượng.
                      </div>
                    </div>
                  </div>

                  <!-- Step 3 (Active) -->
                  <div class="timeline-item active">
                    <div class="timeline-line"></div>
                    <div class="timeline-icon active-bg">
                      <img src="../assets/icon/TheoDoiDonHang/Icon-7.svg" alt="" />
                    </div>
                    <div class="timeline-content">
                      <div class="timeline-row">
                        <div class="timeline-title active">Dang giao hàng</div>
                        <div
                          class="timeline-date"
                          style="background-color: #fff3e0; color: #ff9800"
                        >
                          21/11 - 08:00
                        </div>
                      </div>
                      <div class="timeline-desc">
                        Shipper đang trên đường giao đến bạn.
                      </div>
                      <div class="shipper-info-highlight">
                        <svg viewBox="0 0 24 24" width="16" height="16">
                          <path
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                            fill="#FF9800"
                          />
                        </svg>
                        Tài xế Nguyễn Văn A
                      </div>
                    </div>
                  </div>

                  <!-- Step 4 -->
                  <div class="timeline-item">
                    <div class="timeline-line"></div>
                    <div
                      class="timeline-icon"
                      style="background-color: #f1f5f9"
                    >
                      <svg viewBox="0 0 24 24" width="20" height="20">
                        <path
                          d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </div>
                    <div class="timeline-content">
                      <div class="timeline-row">
                        <div class="timeline-title" style="color: #94a3b8">
                          Hoàn thành
                        </div>
                        <!-- No date -->
                      </div>
                      <div class="timeline-desc">
                        Dự kiến nhận hàng vào Thứ 2, 22/11/2023.
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="payment-row">
                <div class="payment-card">
                  <div class="payment-label">TỔNG THANH TOÁN</div>
                  <div class="payment-value">1.250.000đ</div>
                </div>
                <div class="payment-card">
                  <div class="payment-label">PHƯƠNG THỨC</div>
                  <div class="payment-method">
                    <svg viewBox="0 0 24 24" width="24" height="24">
                      <path
                        d="M21 4H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H3V12h18v6zm0-10H3V6h18v2z"
                        fill="#FF9800"
                      />
                    </svg>
                    Thẻ tín dụng
                  </div>
                </div>
              </div>
            </div>

            <div class="right-column">
              <div class="info-card">
                <div class="info-card-header">
                  <span class="info-title">Thông tin giao hàng</span>
                  <span class="status-badge">ĐANG DI CHUYỂN</span>
                </div>
                <div class="shipper-profile">
                  <img
                    src="../assets/icon/MemBerShip/Avt.jpg"
                    alt="Shipper"
                    class="shipper-avatar"
                  />
                  <div class="shipper-details">
                    <h3>Nguyễn Văn A</h3>
                    <div class="shipper-role">
                      Shipper chuyên nghiệp •
                      <span class="rating"
                        >4.9 <span class="rating-star">★</span></span
                      >
                    </div>
                  </div>
                </div>
                <div class="info-row">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"
                      fill="currentColor"
                    />
                  </svg>
                  <span>Dự kiến nhận: <strong>22 Tháng 11</strong></span>
                </div>
                <div class="info-row">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                      fill="currentColor"
                    />
                  </svg>
                  <span>123 Đường Nguyễn Huệ, Quận 1, TP. HCM</span>
                </div>
                <div class="contact-actions">
                  <button class="action-btn">
                    <svg viewBox="0 0 24 24" width="16" height="16">
                      <path
                        d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-2.2 2.2a15.161 15.161 0 01-6.59-6.59l2.2-2.21c.28-.26.36-.65.25-1.01A11.36 11.36 0 018.59 3.96c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 15.44 15.44 0 0015.44 15.44c.55 0 1-.45 1-1v-3.55c0-.55-.45-1-1-1z"
                        fill="currentColor"
                      />
                    </svg>
                    Gọi điện
                  </button>
                  <button class="action-btn">
                    <svg viewBox="0 0 24 24" width="16" height="16">
                      <path
                        d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"
                        fill="currentColor"
                      />
                    </svg>
                    Nhắn tin
                  </button>
                </div>
              </div>

              <div class="map-card">
                <div class="map-placeholder">
                  <div class="map-dot"></div>
                  <span
                    style="
                      position: absolute;
                      bottom: 10px;
                      font-size: 10px;
                      color: #64748b;
                    "
                    >Map Placeholder</span
                  >
                </div>
              </div>

              <div class="insurance-card">
                <div class="insurance-icon">
                  <svg viewBox="0 0 24 24" width="16" height="16">
                    <path
                      d="M12 2L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-3zm-2 16l-4-4 1.41-1.41L10 15.17l6.59-6.59L18 10l-8 8z"
                      fill="white"
                    />
                  </svg>
                </div>
                <div class="insurance-text">
                  <h4>Gói bảo hiểm vận chuyển</h4>
                  <p>
                    Đơn hàng của bạn đã được bảo hiểm 100% giá trị. Nếu có vấn
                    đề phát sinh, vui lòng liên hệ ngay bộ phận hỗ trợ.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
