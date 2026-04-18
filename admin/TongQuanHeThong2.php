<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Dashboard</title>
    <link rel="stylesheet" href="TongQuanHeThong2.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="logo-container">
          <img
            src="/icon/Admin/aside/Logo.png"
            alt="DoCa Logo"
            class="logo-img"
          />
          <h1 class="brand-name">DoCa</h1>
        </div>

        <nav class="nav-menu">
          <a href="TongQuanHeThong2.php" class="nav-link active">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M10.8333 14.5V19.5H17.5V14.5H10.8333ZM2.5 11.1667V19.5H9.16667V11.1667H2.5ZM10.8333 4.5V12.8333H17.5V4.5H10.8333ZM2.5 4.5V9.5H9.16667V4.5H2.5ZM4.16667 12.8333H7.5V17.8333H4.16667V12.8333ZM12.5 6.16667H15.8333V11.1667H12.5V6.16667ZM12.5 16.1667H15.8333V17.8333H12.5V16.1667ZM4.16667 6.16667H7.5V7.83333H4.16667V6.16667Z"
                fill="white"
              />
            </svg>
            <span>Dashboard</span>
          </a>

          <a href="QuanLiNguoiDung&TaiKhoan.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M0.833333 5.33333V7.66667C0.833333 8.13889 0.954861 8.57292 1.19792 8.96875C1.44097 9.36458 1.76389 9.66667 2.16667 9.875C3.02778 10.3056 3.90278 10.6285 4.79167 10.8437C5.68056 11.059 6.58333 11.1667 7.5 11.1667C8.41667 11.1667 9.31944 11.059 10.2083 10.8437C11.0972 10.6285 11.9722 10.3056 12.8333 9.875C13.2361 9.66667 13.559 9.36458 13.8021 8.96875C14.0451 8.57292 14.1667 8.13889 14.1667 7.66667V5.33333H0.833333ZM15.8333 5.33333V7.83333C15.8333 8.44444 15.6632 9.03125 15.3229 9.59375C14.9826 10.1562 14.5 10.6389 13.875 11.0417C14.5833 10.9583 15.25 10.816 15.875 10.6146C16.5 10.4132 17.0833 10.1667 17.625 9.875C18.125 9.59722 18.5069 9.28819 18.7708 8.94792C19.0347 8.60764 19.1667 8.23611 19.1667 7.83333V5.33333H15.8333ZM7.5 12C6.58333 12 5.79861 12.3264 5.14583 12.9792C4.49306 13.6319 4.16667 14.4167 4.16667 15.3333C4.16667 16.25 4.49306 17.0347 5.14583 17.6875C5.79861 18.3403 6.58333 18.6667 7.5 18.6667C8.41667 18.6667 9.20139 18.3403 9.85417 17.6875C10.5069 17.0347 10.8333 16.25 10.8333 15.3333C10.8333 14.4167 10.5069 13.6319 9.85417 12.9792C9.20139 12.3264 8.41667 12 7.5 12ZM15.8333 15.3333C15.8333 14.4167 15.5069 13.6319 14.8542 12.9792C14.2014 12.3264 13.4167 12 12.5 12C12.3472 12 12.1528 12.0174 11.9167 12.0521C11.6806 12.0868 11.4861 12.125 11.3333 12.1667C11.7083 12.6111 11.9965 13.1042 12.1979 13.6458C12.3993 14.1875 12.5 14.75 12.5 15.3333C12.5 15.9167 12.3993 16.4792 12.1979 17.0208C11.9965 17.5625 11.7083 18.0556 11.3333 18.5C11.5278 18.5694 11.7222 18.6146 11.9167 18.6354C12.1111 18.6563 12.3056 18.6667 12.5 18.6667C13.4167 18.6667 14.2014 18.3403 14.8542 17.6875C15.5069 17.0347 15.8333 16.25 15.8333 15.3333ZM2.5 7H12.5V7.66667C12.5 7.81944 12.4618 7.95833 12.3854 8.08333C12.309 8.20833 12.2083 8.30556 12.0833 8.375C11.3333 8.75 10.5764 9.03125 9.8125 9.21875C9.04861 9.40625 8.27778 9.5 7.5 9.5C6.72222 9.5 5.95139 9.40625 5.1875 9.21875C4.42361 9.03125 3.66667 8.75 2.91667 8.375C2.79167 8.30556 2.69097 8.20833 2.61458 8.08333C2.53819 7.95833 2.5 7.81944 2.5 7.66667V7ZM7.5 13.6667C7.95833 13.6667 8.35069 13.8299 8.67708 14.1562C9.00347 14.4826 9.16667 14.875 9.16667 15.3333C9.16667 15.7917 9.00347 16.184 8.67708 16.5104C8.35069 16.8368 7.95833 17 7.5 17C7.04167 17 6.64931 16.8368 6.32292 16.5104C5.99653 16.184 5.83333 15.7917 5.83333 15.3333C5.83333 14.875 5.99653 14.4826 6.32292 14.1562C6.64931 13.8299 7.04167 13.6667 7.5 13.6667Z"
                fill="#475569"
              />
            </svg>
            <span>Người dùng</span>
          </a>

          <a href="QuanLiHoSoThuCung.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M5 3.66667C4.54167 3.66667 4.14931 3.82986 3.82292 4.15625C3.49653 4.48264 3.33333 4.875 3.33333 5.33333V15.3333C3.33333 15.7917 3.49653 16.184 3.82292 16.5104C4.14931 16.8368 4.54167 17 5 17H6.66667C6.66667 17.9167 6.99306 18.7014 7.64583 19.3542C8.29861 20.0069 9.08333 20.3333 10 20.3333C10.9167 20.3333 11.7014 20.0069 12.3542 19.3542C13.0069 18.7014 13.3333 17.9167 13.3333 17H15C15.4583 17 15.8507 16.8368 16.1771 16.5104C16.5035 16.184 16.6667 15.7917 16.6667 15.3333V5.33333C16.6667 4.875 16.5035 4.48264 16.1771 4.15625C15.8507 3.82986 15.4583 3.66667 15 3.66667H5ZM5 5.33333H15V15.3333H13.3333V13.6667C13.3333 13.4306 13.2535 13.2326 13.0937 13.0729C12.934 12.9132 12.7361 12.8333 12.5 12.8333C12.2639 12.8333 12.066 12.9132 11.9062 13.0729C11.7465 13.2326 11.6667 13.4306 11.6667 13.6667V15.3333H8.33333V13.6667C8.33333 13.4306 8.25347 13.2326 8.09375 13.0729C7.93403 12.9132 7.73611 12.8333 7.5 12.8333C7.26389 12.8333 7.06597 12.9132 6.90625 13.0729C6.74653 13.2326 6.66667 13.4306 6.66667 13.6667V15.3333H5V5.33333ZM8.33333 17H11.6667C11.6667 17.4583 11.5035 17.8507 11.1771 18.1771C10.8507 18.5035 10.4583 18.6667 10 18.6667C9.54167 18.6667 9.14931 18.5035 8.82292 18.1771C8.49653 17.8507 8.33333 17.4583 8.33333 17Z"
                fill="#475569"
              />
            </svg>
            <span>Thú cưng</span>
          </a>

          <a href="QuanLySanPham.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M7.125 5.33333H12.875L13.7083 8.66667H6.29167L7.125 5.33333ZM7.125 3.66667C6.73611 3.66667 6.39583 3.78472 6.10417 4.02083C5.8125 4.25694 5.61806 4.5625 5.52083 4.9375L4.58333 8.66667H15.4167L14.4792 4.9375C14.3819 4.5625 14.1875 4.25694 13.8958 4.02083C13.6042 3.78472 13.2639 3.66667 12.875 3.66667H7.125ZM4.16667 10.3333H15.8333V12H4.16667V10.3333ZM10 15.3333C10 16.7222 10.4861 17.9028 11.4583 18.875C12.4306 19.8472 13.6111 20.3333 15 20.3333C15 19.0833 14.6042 18 13.8125 17.0833C13.0208 16.1667 12.0278 15.6111 10.8333 15.4167V13.6667H17.5V10.3333C17.5 9.875 17.3368 9.48264 17.0104 9.15625C16.684 8.82986 16.2917 8.66667 15.8333 8.66667H4.16667C3.70833 8.66667 3.31597 8.82986 2.98958 9.15625C2.66319 9.48264 2.5 9.875 2.5 10.3333V13.6667H9.16667V15.4167C7.97222 15.6111 6.97917 16.1667 6.1875 17.0833C5.39583 18 5 19.0833 5 20.3333C6.38889 20.3333 7.56944 19.8472 8.54167 18.875C9.51389 17.9028 10 16.7222 10 15.3333Z"
                fill="#475569"
              />
            </svg>
            <span>Sản phẩm</span>
          </a>

          <a href="QuanLySanPham.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M15.8333 4.5L10 10.3333L8.04167 8.375C8.15278 8.16667 8.22917 7.94444 8.27083 7.70833C8.3125 7.47222 8.33333 7.23611 8.33333 7C8.33333 6.08333 8.00694 5.29861 7.35417 4.64583C6.70139 3.99306 5.91667 3.66667 5 3.66667C4.08333 3.66667 3.29861 3.99306 2.64583 4.64583C1.99306 5.29861 1.66667 6.08333 1.66667 7C1.66667 7.91667 1.99306 8.70139 2.64583 9.35417C3.29861 10.0069 4.08333 10.3333 5 10.3333C5.23611 10.3333 5.47222 10.3125 5.70833 10.2708C5.94444 10.2292 6.16667 10.1528 6.375 10.0417L8.33333 12L6.375 13.9583C6.16667 13.8472 5.94444 13.7708 5.70833 13.7292C5.47222 13.6875 5.23611 13.6667 5 13.6667C4.08333 13.6667 3.29861 13.9931 2.64583 14.6458C1.99306 15.2986 1.66667 16.0833 1.66667 17C1.66667 17.9167 1.99306 18.7014 2.64583 19.3542C3.29861 20.0069 4.08333 20.3333 5 20.3333C5.91667 20.3333 6.70139 20.0069 7.35417 19.3542C8.00694 18.7014 8.33333 17.9167 8.33333 17C8.33333 16.7639 8.3125 16.5278 8.27083 16.2917C8.22917 16.0556 8.15278 15.8333 8.04167 15.625L18.3333 5.33333V4.5H15.8333ZM12.5 12.8333L10.8333 14.5L15.8333 19.5H18.3333V18.6667L12.5 12.8333ZM5 15.3333C5.45833 15.3333 5.85069 15.4965 6.17708 15.8229C6.50347 16.1493 6.66667 16.5417 6.66667 17C6.66667 17.4583 6.50347 17.8507 6.17708 18.1771C5.85069 18.5035 5.45833 18.6667 5 18.6667C4.54167 18.6667 4.14931 18.5035 3.82292 18.1771C3.49653 17.8507 3.33333 17.4583 3.33333 17C3.33333 16.5417 3.49653 16.1493 3.82292 15.8229C4.14931 15.4965 4.54167 15.3333 5 15.3333ZM10 11.5833C10.1111 11.5833 10.2083 11.625 10.2917 11.7083C10.375 11.7917 10.4167 11.8889 10.4167 12C10.4167 12.1111 10.375 12.2083 10.2917 12.2917C10.2083 12.375 10.1111 12.4167 10 12.4167C9.88889 12.4167 9.79167 12.375 9.70833 12.2917C9.625 12.2083 9.58333 12.1111 9.58333 12C9.58333 11.8889 9.625 11.7917 9.70833 11.7083C9.79167 11.625 9.88889 11.5833 10 11.5833ZM5 5.33333C5.45833 5.33333 5.85069 5.49653 6.17708 5.82292C6.50347 6.14931 6.66667 6.54167 6.66667 7C6.66667 7.45833 6.50347 7.85069 6.17708 8.17708C5.85069 8.50347 5.45833 8.66667 5 8.66667C4.54167 8.66667 4.14931 8.50347 3.82292 8.17708C3.49653 7.85069 3.33333 7.45833 3.33333 7C3.33333 6.54167 3.49653 6.14931 3.82292 5.82292C4.14931 5.49653 4.54167 5.33333 5 5.33333Z"
                fill="#475569"
              />
            </svg>
            <span>Dịch vụ</span>
          </a>

          <a href="QuanLiKhuyenMai.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20.5714 20.5714" fill="none">
              <path
                d="M10.9629 18.0002L2.57148 9.60882V11.3231C2.57148 11.7774 2.75148 12.2145 3.0772 12.5317L9.75434 19.2088C10.4229 19.8774 11.5115 19.8774 12.1801 19.2088L17.5029 13.886C18.1715 13.2174 18.1715 12.1288 17.5029 11.4602L10.9629 18.0002Z"
                fill="#484751"
              />
              <path
                d="M9.75434 14.9223C10.4229 15.5909 11.5115 15.5909 12.1801 14.9223L17.5029 9.59944C18.1715 8.93087 18.1715 7.8423 17.5029 7.17373L10.8258 0.496585C10.5002 0.178844 10.0636 0.000509387 9.60862 -0.000558036L4.28577 -0.000558036C3.34291 -0.000558036 2.57148 0.770871 2.57148 1.71373V7.03658C2.57148 7.49087 2.75148 7.92801 3.0772 8.24516L9.75434 14.9223ZM6.21434 2.57087C6.4985 2.57087 6.77102 2.68375 6.97195 2.88468C7.17288 3.08562 7.28577 3.35814 7.28577 3.6423C7.28577 3.92646 7.17288 4.19898 6.97195 4.39991C6.77102 4.60085 6.4985 4.71373 6.21434 4.71373C5.93018 4.71373 5.65766 4.60085 5.45672 4.39991C5.25579 4.19898 5.14291 3.92646 5.14291 3.6423C5.14291 3.35814 5.25579 3.08562 5.45672 2.88468C5.65766 2.68375 5.93018 2.57087 6.21434 2.57087Z"
                fill="#475569"
              />
            </svg>
            <span>Khuyến mãi</span>
          </a>


          <a href="PhanQuyenNhanVien.php" class="nav-link">
            <svg class="nav-icon" viewBox="0 0 20 24" fill="none">
              <path
                d="M14.1667 7.83333C14.5139 7.83333 14.809 7.95486 15.0521 8.19792C15.2951 8.44097 15.4167 8.73611 15.4167 9.08333C15.4167 9.43056 15.2951 9.7257 15.0521 9.96875C14.809 10.2118 14.5139 10.3333 14.1667 10.3333C13.8194 10.3333 13.5243 10.2118 13.2812 9.96875C13.0382 9.7257 12.9167 9.43056 12.9167 9.08333C12.9167 8.73611 13.0382 8.44097 13.2812 8.19792C13.5243 7.95486 13.8194 7.83333 14.1667 7.83333ZM14.1667 5.33333C14.5972 5.33333 14.9931 5.43403 15.3542 5.63542C15.7153 5.83681 16.0069 6.10417 16.2292 6.4375C15.9236 6.61806 15.5972 6.75694 15.25 6.85417C14.9028 6.95139 14.5417 7 14.1667 7C13.7917 7 13.4306 6.95139 13.0833 6.85417C12.7361 6.75694 12.4097 6.61806 12.1042 6.4375C12.3264 6.10417 12.6181 5.83681 12.9792 5.63542C13.3403 5.43403 13.7361 5.33333 14.1667 5.33333ZM10 3.66667C8.06944 4.15278 6.47569 5.26042 5.21875 6.98958C3.96181 8.71875 3.33333 10.6389 3.33333 12.75V17.8333L10 20.3333L16.6667 17.8333V13.1042C16.4028 13.2153 16.1319 13.316 15.8542 13.4063C15.5764 13.4965 15.2917 13.5625 15 13.6042V16.6667L10 18.5417L5 16.6667V12.75C5 12.0972 5.08681 11.4444 5.26042 10.7917C5.43403 10.1389 5.67708 9.51736 5.98958 8.92708C6.30208 8.33681 6.68056 7.79167 7.125 7.29167C7.56944 6.79167 8.0625 6.375 8.60417 6.04167C8.75694 5.59722 8.95833 5.17361 9.20833 4.77083C9.45833 4.36806 9.74306 4.00694 10.0625 3.6875C10.0486 3.6875 10.0382 3.68403 10.0312 3.67708C10.0243 3.67014 10.0139 3.66667 10 3.66667ZM14.1667 3.66667C13.0139 3.66667 12.0312 4.07292 11.2187 4.88542C10.4062 5.69792 10 6.68056 10 7.83333C10 8.98611 10.4062 9.96875 11.2187 10.7813C12.0312 11.5938 13.0139 12 14.1667 12C15.3194 12 16.3021 11.5938 17.1146 10.7813C17.9271 9.96875 18.3333 8.98611 18.3333 7.83333C18.3333 6.68056 17.9271 5.69792 17.1146 4.88542C16.3021 4.07292 15.3194 3.66667 14.1667 3.66667Z"
                fill="#475569"
              />
            </svg>
            <span>Phân quyền</span>
          </a>
        </nav>

        <div class="user-profile">
          <div class="user-avatar">
            <img
              src="/icon/Admin/Aside/Admin.png"
              alt="Avatar"
              style="width: 100%; height: 100%; border-radius: 50%"
            />
          </div>
          <div class="user-info">
            <div class="user-name">Admin User</div>
            <div class="user-email">admin@petshop.vn</div>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Header -->
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Tổng quan hệ thống</h2>
            <div class="search-box">
              <svg class="search-icon" viewBox="0 0 24.01 27.9883" fill="none">
                <path
                  d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>
          <div class="header-right">
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M4.23222 7.19444V9.13889H6.17667V15.9444C6.17667 17.2894 6.58176 18.4844 7.39194 19.5295C8.20213 20.5747 9.25537 21.2593 10.5517 21.5833V22.2639C10.5517 22.669 10.6934 23.0133 10.977 23.2969C11.2606 23.5804 11.6049 23.7222 12.01 23.7222C12.4151 23.7222 12.7594 23.5804 13.043 23.2969C13.3266 23.0133 13.4683 22.669 13.4683 22.2639V21.5833C14.7646 21.2593 15.8179 20.5747 16.6281 19.5295C17.4382 18.4844 17.8433 17.2894 17.8433 15.9444V9.13889H19.7878V7.19444H4.23222ZM12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 9.13889H15.8989V15.9444C15.8989 17.0139 15.5181 17.9294 14.7565 18.691C13.995 19.4525 13.0794 19.8333 12.01 19.8333C10.9406 19.8333 10.025 19.4525 9.26347 18.691C8.5019 17.9294 8.12111 17.0139 8.12111 15.9444V9.13889Z"
                  fill="#475569"
                />
              </svg>
              <span class="notification-badge"></span>
            </button>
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

        <!-- Stats Cards -->
        <!-- Page Header -->
            

            <!-- Category Tabs -->
            <div class="category-tabs">
                <button class="tab-item">                    
                    <span>Sản phẩm</span>
                </button>
                <button class="tab-item">                  
                    <span>Dịch vụ</span>
                </button>
                <button class="tab-item">
                    <span>Khách hàng</span>
                </button>
                <button class="tab-item">
                    <span>Thú cưng</span>
                </button>
            </div>
            
            <section class="chart-section">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Biến động doanh thu sản phẩm (30 ngày)</h2>
                        <p class="section-subtitle">Dữ liệu doanh thu tổng hợp từ tất cả các kênh bán lẻ</p>
                    </div>            
                </div>

                <div class="chart-container">
                    <div class="chart-bars">
                        <div class="bar-group">
                            <div class="bar" style="height: 45%; background: linear-gradient(180deg, #e5e7eb 0%, #f3f4f6 100%);"></div>
                            <div class="bar-label">01/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 60%; background: linear-gradient(180deg, #fcd34d 0%, #fde68a 100%);"></div>
                            <div class="bar-label">05/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 40%; background: linear-gradient(180deg, #e5e7eb 0%, #f3f4f6 100%);"></div>
                            <div class="bar-label"></div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 75%; background: linear-gradient(180deg, #fbbf24 0%, #fcd34d 100%);"></div>
                            <div class="bar-label">10/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 95%; background: linear-gradient(180deg, #f59e0b 0%, #fbbf24 100%);"></div>
                            <div class="bar-label">16/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 50%; background: linear-gradient(180deg, #e5e7eb 0%, #f3f4f6 100%);"></div>
                            <div class="bar-label">20/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 55%; background: linear-gradient(180deg, #fde68a 0%, #fef3c7 100%);"></div>
                            <div class="bar-label">25/10</div>
                        </div>
                        <div class="bar-group">
                            <div class="bar" style="height: 48%; background: linear-gradient(180deg, #e5e7eb 0%, #f3f4f6 100%);"></div>
                            <div class="bar-label"></div>
                        </div>
                        <div class="bar-group">
                            <div class="bar highlighted" style="height: 90%; background: linear-gradient(180deg, #f59e0b 0%, #fbbf24 100%);"></div>
                            <div class="bar-label active">HÔM NAY</div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="category-tabs">
    <button class="tab-item active" onclick="switchTab(event, 'tab-sanpham')">
        <span>Sản phẩm</span>
    </button>
    <button class="tab-item" onclick="switchTab(event, 'tab-dichvu')">
        <span>Dịch vụ</span>
    </button>
    <button class="tab-item" onclick="switchTab(event, 'tab-khachhang')">
        <span>Khách hàng</span>
    </button>
    <button class="tab-item" onclick="switchTab(event, 'tab-thucung')">
        <span>Thú cưng</span>
    </button>
</div>

<div class="tab-content">
    <div id="tab-sanpham" class="tab-panel active">
        <section class="chart-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Biến động doanh thu sản phẩm (30 ngày)</h2>
                    <p class="section-subtitle">Dữ liệu doanh thu tổng hợp từ tất cả các kênh bán lẻ</p>
                </div>
            </div>
            <div class="chart-container">
                <div class="chart-bars">
                    <div class="bar-group"><div class="bar" style="height: 45%; background: linear-gradient(180deg, #e5e7eb 0%, #f3f4f6 100%);"></div><div class="bar-label">01/10</div></div>
                    <div class="bar-group"><div class="bar" style="height: 75%; background: linear-gradient(180deg, #fbbf24 0%, #fcd34d 100%);"></div><div class="bar-label">10/10</div></div>
                    <div class="bar-group"><div class="bar highlighted" style="height: 90%; background: linear-gradient(180deg, #f59e0b 0%, #fbbf24 100%);"></div><div class="bar-label active">HÔM NAY</div></div>
                </div>
            </div>
        </section>
    </div>

    <div id="tab-dichvu" class="tab-panel">
        <section class="chart-section">
            <div class="section-header">
                <h2 class="section-title">Thống kê Dịch vụ Spa & Tiêm chủng</h2>
            </div>
            <div class="chart-container">
                <div class="chart-placeholder">Nội dung biểu đồ Dịch vụ</div>
            </div>
        </section>
    </div>

    <div class="chart-card pie-chart-card">
                    <h3 class="chart-title">Tỷ lệ loại sản phẩm</h3>
                    <p class="chart-subtitle">Phân bổ danh mục hàng hóa</p>
                    
                    <div class="pie-chart-container">
                        <svg class="pie-chart" viewBox="0 0 200 200">
                            <circle cx="100" cy="100" r="70" fill="none" stroke="#f1f5f9" stroke-width="40"/>
                            <!-- 55% slice - Thức ăn -->
                            <circle cx="100" cy="100" r="70" fill="none" stroke="#e65100" stroke-width="40" 
                                    stroke-dasharray="242 440" transform="rotate(-90 100 100)"/>
                            <!-- 30% slice - Phụ kiện -->
                            <circle cx="100" cy="100" r="70" fill="none" stroke="#ff9800" stroke-width="40" 
                                    stroke-dasharray="132 440" stroke-dashoffset="-242" transform="rotate(-90 100 100)"/>
                            <!-- 15% slice - Đồ chơi -->
                            <circle cx="100" cy="100" r="70" fill="none" stroke="#ffe0b2" stroke-width="40" 
                                    stroke-dasharray="66 440" stroke-dashoffset="-374" transform="rotate(-90 100 100)"/>
                            <text x="100" y="100" text-anchor="middle" dy=".3em" font-size="32" font-weight="700" fill="#1a1c1c">100%</text>
                        </svg>
                    </div>

                    <div class="pie-legend">
                        <div class="legend-item">
                            <div class="legend-color" style="background: #e65100;"></div>
                            <span class="legend-label">Thức ăn</span>
                            <span class="legend-value">55%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #ff9800;"></div>
                            <span class="legend-label">Phụ kiện</span>
                            <span class="legend-value">30%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #ffe0b2;"></div>
                            <span class="legend-label">Đồ chơi</span>
                            <span class="legend-value">15%</span>
                        </div>
                    </div>
                </div>

    </div>
                      
            <!-- Transactions Table -->
            <section class="transactions-section">
                <div class="section-header">
                    <h2 class="section-title">Giao dịch mới nhất theo phân loại</h2>
                    <div class="table-filters">
                        <button class="filter-btn active">Tất cả</button>
                        <button class="filter-btn">Sản phẩm</button>
                        <button class="filter-btn">Dịch vụ</button>
                    </div>
                </div>

                <div class="table-container">
                    <table class="transactions-table">
                        <thead>
                            <tr>
                                <th>MÃ / LOẠI</th>
                                <th>ĐỐI TƯỢNG</th>
                                <th>CHI TIẾT NỘI DUNG</th>
                                <th>THỜI GIAN</th>
                                <th>GIÁ TRỊ</th>
                                <th>TRẠNG THÁI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="order-code">#ORD-9921</div>
                                    <span class="order-type product">SẢN PHẨM</span>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-icon">LM</div>
                                        <div>
                                            <div class="customer-name">Lê Minh</div>
                                            <div class="customer-meta">Khí cạnh (Golden)</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="content-detail">Gói Spa Toàn diện & Vệ sinh tắm ba</div>
                                </td>
                                <td>
                                    <div class="time-info">24/10, 15:45</div>
                                </td>
                                <td>
                                    <div class="price">1.250.000₫</div>
                                </td>
                                <td>
                                    <span class="status-badge completed">XONG</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-code">#ORD-9918</div>
                                    <span class="order-type service">DỊCH VỤ</span>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-icon">TH</div>
                                        <div>
                                            <div class="customer-name">Trần Hạnh</div>
                                            <div class="customer-meta">Pet cảnh (Golden)</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="content-detail">Hạt Royal Canin & Cát vệ sinh</div>
                                </td>
                                <td>
                                    <div class="time-info">24/10, 14:10</div>
                                </td>
                                <td>
                                    <div class="price">850.000₫</div>
                                </td>
                                <td>
                                    <span class="status-badge completed">XONG</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-code">#ORD-9915</div>
                                    <span class="order-type pet">THÚ</span>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-icon">VA</div>
                                        <div>
                                            <div class="customer-name">Vương Anh</div>
                                            <div class="customer-meta">Khí cạnh (Golden)</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="content-detail">Tiêm chủng giá đình kỳ</div>
                                </td>
                                <td>
                                    <div class="time-info">24/10, 11:30</div>
                                </td>
                                <td>
                                    <div class="price">350.000₫</div>
                                </td>
                                <td>
                                    <span class="status-badge pending">ĐANG CHỜ</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <a href="#" class="load-more-link">Xem toàn bộ lịch trở trước gần đây</a>
                </div>
            </section>
        </div>
      </main>
    </div>
    <script>
function switchTab(evt, tabId) {
    // 1. Ẩn hết các panel
    var panels = document.getElementsByClassName("tab-panel");
    for (var i = 0; i < panels.length; i++) {
        panels[i].classList.remove("active");
    }

    // 2. Bỏ active ở tất cả các nút
    var tabs = document.getElementsByClassName("tab-item");
    for (var i = 0; i < tabs.length; i++) {
        tabs[i].classList.remove("active");
    }

    // 3. Hiện đúng cái panel cần và active nút vừa bấm
    document.getElementById(tabId).classList.add("active");
    evt.currentTarget.classList.add("active");
}
</script>
  </body>
</html>
