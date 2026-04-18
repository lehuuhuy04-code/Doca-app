<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Quản lý dịch vụ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="QuanLyDichVu.css" />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
      
        <?php 
          $page_title = "Quản lý dịch vụ";
          include '../includes/topbar.php'; 
        ?>

        <div class="content-body">
          <div class="action-bar-right">
            <button class="btn-primary">
              <span class="icon">
                <svg viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M11.0378 9.13889H12.9822V13.0278H16.8711V14.9722H12.9822V18.8611H11.0378V14.9722H7.14889V13.0278H11.0378V9.13889ZM12.01 4.27778C10.6651 4.27778 9.4012 4.53299 8.21833 5.0434C7.03546 5.55382 6.00653 6.24653 5.13153 7.12153C4.25653 7.99653 3.56382 9.02546 3.0534 10.2083C2.54299 11.3912 2.28778 12.6551 2.28778 14C2.28778 15.3449 2.54299 16.6088 3.0534 17.7917C3.56382 18.9745 4.25653 20.0035 5.13153 20.8785C6.00653 21.7535 7.03546 22.4462 8.21833 22.9566C9.4012 23.467 10.6651 23.7222 12.01 23.7222C13.3549 23.7222 14.6188 23.467 15.8017 22.9566C16.9845 22.4462 18.0135 21.7535 18.8885 20.8785C19.7635 20.0035 20.4562 18.9745 20.9666 17.7917C21.477 16.6088 21.7322 15.3449 21.7322 14C21.7322 12.6551 21.477 11.3912 20.9666 10.2083C20.4562 9.02546 19.7635 7.99653 18.8885 7.12153C18.0135 6.24653 16.9845 5.55382 15.8017 5.0434C14.6188 4.53299 13.3549 4.27778 12.01 4.27778ZM12.01 6.22222C14.1813 6.22222 16.0204 6.97569 17.5274 8.48264C19.0343 9.98958 19.7878 11.8287 19.7878 14C19.7878 16.1713 19.0343 18.0104 17.5274 19.5174C16.0204 21.0243 14.1813 21.7778 12.01 21.7778C9.8387 21.7778 7.99958 21.0243 6.49264 19.5174C4.98569 18.0104 4.23222 16.1713 4.23222 14C4.23222 11.8287 4.98569 9.98958 6.49264 8.48264C7.99958 6.97569 9.8387 6.22222 12.01 6.22222Z"
                    fill="white"
                  />
                </svg>
              </span>
              <a
                href="ThemDichVuMoi.php"
                style="color: white; text-decoration: none"
                >Thêm dịch vụ mới</a
              >
            </button>
          </div>

          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">TỔNG DỊCH VỤ</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 24.02 28" fill="none">
                    <path
                      d="M6.66278 14.9722L12.01 23.7222L17.3572 14.9722H6.66278ZM17.3572 4.27778C16.1419 4.27778 15.109 4.70312 14.2583 5.55382C13.4076 6.40451 12.9822 7.4375 12.9822 8.65278C12.9822 9.86806 13.4076 10.901 14.2583 11.7517C15.109 12.6024 16.1419 13.0278 17.3572 13.0278C18.5725 13.0278 19.6055 12.6024 20.4562 11.7517C21.3069 10.901 21.7322 9.86806 21.7322 8.65278C21.7322 7.4375 21.3069 6.40451 20.4562 5.55382C19.6055 4.70312 18.5725 4.27778 17.3572 4.27778ZM3.26 4.76389V12.5417H11.0378V4.76389H3.26ZM17.3572 6.22222C18.0378 6.22222 18.613 6.45718 19.0829 6.92708C19.5528 7.39699 19.7878 7.97222 19.7878 8.65278C19.7878 9.33333 19.5528 9.90856 19.0829 10.3785C18.613 10.8484 18.0378 11.0833 17.3572 11.0833C16.6767 11.0833 16.1014 10.8484 15.6315 10.3785C15.1616 9.90856 14.9267 9.33333 14.9267 8.65278C14.9267 7.97222 15.1616 7.39699 15.6315 6.92708C16.1014 6.45718 16.6767 6.22222 17.3572 6.22222ZM5.20444 6.70833H9.09333V10.5972H5.20444V6.70833ZM10.1142 16.9167H13.9058L12.01 19.9792L10.1142 16.9167Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value">24</div>
              <div class="stat-footer">
                <span class="trend-icon">
                  <svg viewBox="0 0 14.02 16" fill="none">
                    <path
                      d="M2.23222 4.66667L1.45444 5.44444L5.56556 9.58333L7.78778 7.36111L10.6767 10.2222H9.23222V11.3333H12.5656V8H11.4544V9.44444L7.78778 5.77778L5.56556 8L2.23222 4.66667Z"
                      fill="#078829"
                    />
                  </svg>
                </span>
                <span class="trend-text">+2 từ tháng trước</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">THỜI GIAN TB</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 20 20" fill="none">
                    <path
                      d="M10 8.66667C11.0417 8.66667 11.9271 9.03125 12.6563 9.76042C13.3854 10.4896 13.75 11.375 13.75 12.4167C13.75 13.4583 13.3854 14.3438 12.6563 15.0729C11.9271 15.8021 11.0417 16.1667 10 16.1667C8.95833 16.1667 8.07292 15.8021 7.34375 15.0729C6.61458 14.3438 6.25 13.4583 6.25 12.4167C6.25 11.375 6.61458 10.4896 7.34375 9.76042C8.07292 9.03125 8.95833 8.66667 10 8.66667ZM10 10.1667C9.375 10.1667 8.84375 10.3854 8.40625 10.8229C7.96875 11.2604 7.75 11.7917 7.75 12.4167C7.75 13.0417 7.96875 13.5729 8.40625 14.0104C8.84375 14.4479 9.375 14.6667 10 14.6667C10.625 14.6667 11.1563 14.4479 11.5938 14.0104C12.0313 13.5729 12.25 13.0417 12.25 12.4167C12.25 11.7917 12.0313 11.2604 11.5938 10.8229C11.1563 10.3854 10.625 10.1667 10 10.1667ZM10 6.16667C7.97222 6.16667 6.125 6.73264 4.45833 7.86458C2.79167 8.99653 1.58333 10.5139 0.833333 12.4167C1.58333 14.3194 2.79167 15.8368 4.45833 16.9688C6.125 18.1007 7.97222 18.6667 10 18.6667C12.0278 18.6667 13.875 18.1007 15.5417 16.9688C17.2083 15.8368 18.4167 14.3194 19.1667 12.4167C18.4167 10.5139 17.2083 8.99653 15.5417 7.86458C13.875 6.73264 12.0278 6.16667 10 6.16667ZM10 7.83333C11.5694 7.83333 13.0104 8.24653 14.3229 9.07292C15.6354 9.89931 16.6389 11.0139 17.3333 12.4167C16.6389 13.8194 15.6354 14.934 14.3229 15.7604C13.0104 16.5868 11.5694 17 10 17C8.43056 17 6.98958 16.5868 5.67708 15.7604C4.36458 14.934 3.36111 13.8194 2.66667 12.4167C3.36111 11.0139 4.36458 9.89931 5.67708 9.07292C6.98958 8.24653 8.43056 7.83333 10 7.83333Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value">55 phút</div>
              <div class="stat-footer">
                <span class="stat-hint">Dựa trên tất cả gói</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-title">TỈ LỆ HIỂN THỊ</span>
                <span class="stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path
                      d="M12.005 10.1069C13.2198 10.1069 14.2523 10.5321 15.1027 11.3824C15.953 12.2328 16.3782 13.2653 16.3782 14.4801C16.3782 15.6949 15.953 16.7274 15.1027 17.5777C14.2523 18.4281 13.2198 18.8533 12.005 18.8533C10.7902 18.8533 9.75767 18.4281 8.90733 17.5777C8.05699 16.7274 7.63182 15.6949 7.63182 14.4801C7.63182 13.2653 8.05699 12.2328 8.90733 11.3824C9.75767 10.5321 10.7902 10.1069 12.005 10.1069ZM12.005 11.8562C11.2761 11.8562 10.6566 12.1113 10.1464 12.6215C9.63619 13.1317 9.38109 13.7512 9.38109 14.4801C9.38109 15.2089 9.63619 15.8285 10.1464 16.3387C10.6566 16.8489 11.2761 17.104 12.005 17.104C12.7339 17.104 13.3534 16.8489 13.8636 16.3387C14.3738 15.8285 14.6289 15.2089 14.6289 14.4801C14.6289 13.7512 14.3738 13.1317 13.8636 12.6215C13.3534 12.1113 12.7339 11.8562 12.005 11.8562ZM12.005 7.19145C9.64024 7.19145 7.48605 7.85148 5.54241 9.17153C3.59878 10.4916 2.18964 12.2611 1.31501 14.4801C2.18964 16.6991 3.59878 18.4686 5.54241 19.7886C7.48605 21.1087 9.64024 21.7687 12.005 21.7687C14.3698 21.7687 16.524 21.1087 18.4676 19.7886C20.4112 18.4686 21.8204 16.6991 22.695 14.4801C21.8204 12.2611 20.4112 10.4916 18.4676 9.17153C16.524 7.85148 14.3698 7.19145 12.005 7.19145ZM12.005 9.13508C13.8353 9.13508 15.5157 9.61694 17.0463 10.5807C18.5769 11.5444 19.7471 12.8442 20.557 14.4801C19.7471 16.116 18.5769 17.4158 17.0463 18.3795C15.5157 19.3432 13.8353 19.8251 12.005 19.8251C10.1747 19.8251 8.49431 19.3432 6.9637 18.3795C5.43308 17.4158 4.26285 16.116 3.45301 14.4801C4.26285 12.8442 5.43308 11.5444 6.9637 10.5807C8.49431 9.61694 10.1747 9.13508 12.005 9.13508Z"
                      fill="#64748B"
                    />
                  </svg>
                </span>
              </div>
              <div class="stat-value">92%</div>
              <div class="stat-footer">
                <span class="warning-text">~ 2 dịch vụ đang ẩn</span>
              </div>
            </div>
          </div>

          <div class="filter-bar">
            <div class="tabs">
              <button class="tab active">Tất cả</button>
              <button class="tab">Tắm & Sấy</button>
              <button class="tab">Cắt tỉa tạo kiểu</button>
              <button class="tab">Khám & Y tế</button>
              <button class="tab">Spa & Nghỉ dưỡng</button>
            </div>
            <button class="filter-btn">
              <span class="icon">
                <svg viewBox="0 0 20 20" fill="none">
                  <path
                    d="M10.0656 8.16667V10.1111H13.9544V8.16667H10.0656ZM6.17667 13.0278V14.9722H17.8433V13.0278H6.17667ZM3.26 17.8889V19.8333H20.76V17.8889H3.26Z"
                    fill="#64748B"
                  />
                </svg>
              </span>
              Lọc theo trạng thái
            </button>
          </div>

          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>TÊN DỊCH VỤ</th>
                  <th>GIÁ NIÊM YẾT (VNĐ)</th>
                  <th>THỜI GIAN THỰC HIỆN</th>
                  <th>TRẠNG THÁI</th>
                  <th>THAO TÁC</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="service-name-cell">
                      <div class="service-title">Tắm & Sấy cơ bản</div>
                      <div class="service-desc">
                        Vệ sinh lông, tai, cắt móng
                      </div>
                    </div>
                  </td>
                  <td>150.000</td>
                  <td>
                    <span class="time-badge">
                      <span class="time-icon">⏱</span> 30 phút
                    </span>
                  </td>
                  <td><span class="status-badge active">● Hiển thị</span></td>
                  <td class="td-action">
                    <button class="action-btn edit-btn">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"
                          stroke="#1193D4"
                          stroke-width="2"
                        />
                        <path
                          d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z"
                          fill="#1193D4"
                        />
                      </svg>
                    </button>
                    <button class="action-btn view-btn">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path
                          d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                        <circle
                          cx="8"
                          cy="8"
                          r="2"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                      </svg>
                    </button>
                    <button class="action-btn delete-btn">
                      <svg
                        viewBox="0 0 20 24"
                        fill="none"
                        xmlns="http://www.w3.org"
                      >
                        <path
                          d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z"
                          fill="#FF0000"
                        />
                      </svg>
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="service-name-cell">
                      <div class="service-title">Cắt tỉa tạo kiểu</div>
                      <div class="service-desc">
                        Tạo kiểu theo yêu cầu hoặc giống loài
                      </div>
                    </div>
                  </td>
                  <td>450.000</td>
                  <td>
                    <span class="time-badge">
                      <span class="time-icon">⏱</span> 90 phút
                    </span>
                  </td>
                  <td><span class="status-badge active">● Hiển thị</span></td>
                  <td class="td-action">
                    <button class="action-btn edit-btn">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"
                          stroke="#1193D4"
                          stroke-width="2"
                        />
                        <path
                          d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z"
                          fill="#1193D4"
                        />
                      </svg>
                    </button>
                    <button class="action-btn view-btn">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path
                          d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                        <circle
                          cx="8"
                          cy="8"
                          r="2"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                      </svg>
                    </button>
                    <button class="action-btn delete-btn">
                      <svg
                        viewBox="0 0 20 24"
                        fill="none"
                        xmlns="http://www.w3.org"
                      >
                        <path
                          d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z"
                          fill="#FF0000"
                        />
                      </svg>
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="service-name-cell">
                      <div class="service-title">Khám tổng quát</div>
                      <div class="service-desc">Kiểm tra sức khỏe định kỳ</div>
                    </div>
                  </td>
                  <td>200.000</td>
                  <td>
                    <span class="time-badge">
                      <span class="time-icon">⏱</span> 45 phút
                    </span>
                  </td>
                  <td><span class="status-badge active">● Hiển thị</span></td>
                  <td class="td-action">
                    <button class="action-btn edit-btn">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"
                          stroke="#1193D4"
                          stroke-width="2"
                        />
                        <path
                          d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z"
                          fill="#1193D4"
                        />
                      </svg>
                    </button>
                    <button class="action-btn view-btn">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path
                          d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                        <circle
                          cx="8"
                          cy="8"
                          r="2"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                      </svg>
                    </button>
                    <button class="action-btn delete-btn">
                      <svg
                        viewBox="0 0 20 24"
                        fill="none"
                        xmlns="http://www.w3.org"
                      >
                        <path
                          d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z"
                          fill="#FF0000"
                        />
                      </svg>
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="service-name-cell">
                      <div class="service-title">Lưu trú cao cấp</div>
                      <div class="service-desc">
                        Dành cho thú cưng nghỉ lại qua đêm
                      </div>
                    </div>
                  </td>
                  <td>600.000</td>
                  <td>
                    <span class="time-badge">
                      <span class="time-icon">⏱</span> 24 giờ
                    </span>
                  </td>
                  <td><span class="status-badge inactive">● Đang ẩn</span></td>
                  <td class="td-action">
                    <button class="action-btn edit-btn">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"
                          stroke="#1193D4"
                          stroke-width="2"
                        />
                        <path
                          d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z"
                          fill="#1193D4"
                        />
                      </svg>
                    </button>
                    <button class="action-btn view-btn">
                      <svg viewBox="0 0 16 16" fill="none">
                        <path
                          d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                        <circle
                          cx="8"
                          cy="8"
                          r="2"
                          stroke="orange"
                          stroke-width="1.5"
                        />
                      </svg>
                    </button>
                    <button class="action-btn delete-btn">
                      <svg
                        viewBox="0 0 20 24"
                        fill="none"
                        xmlns="http://www.w3.org"
                      >
                        <path
                          d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z"
                          fill="#FF0000"
                        />
                      </svg>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="pagination">
            <span class="page-info">Hiển thị 1-4 trong 24 dịch vụ</span>
            <div class="page-controls">
              <button class="page-btn">&lt;</button>
              <button class="page-btn active">1</button>
              <button class="page-btn">2</button>
              <button class="page-btn">3</button>
              <button class="page-btn">&gt;</button>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
