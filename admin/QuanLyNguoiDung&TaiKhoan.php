<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý người dùng - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLiNguoiDung&TaiKhoan.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Main Container -->
    <div class="admin-container">
      <!-- Sidebar -->
      
       <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
      
        <?php 
          $page_title = "Quản lý người dùng và tài khoản";
          include '../includes/topbar.php'; 
        ?>

        

        <!-- Content Area -->
        <div class="content-area">
          <!-- Filters Section -->
          <div class="filters-section">
            <div class="filters-left">
              <div class="filter-dropdown filter-active">
                <span class="filter-label">VÀI TRÒ:</span>
                <span class="filter-value">Nhân viên</span>
                <svg class="dropdown-arrow" viewBox="0 0 12 8" fill="none">
                  <path
                    d="M1 1L6 6L11 1"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </svg>
              </div>

              <div class="filter-dropdown">
                <span class="filter-label">TRẠNG THÁI:</span>
                <span class="filter-value">Đang hoạt động</span>
                <svg class="dropdown-arrow" viewBox="0 0 12 8" fill="none">
                  <path
                    d="M1 1L6 6L11 1"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </svg>
              </div>

              <a href="#" class="advanced-filter">
                <svg viewBox="0 0 16 16" fill="none">
                  <path
                    d="M2 4H14M4 8H12M6 12H10"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                  />
                </svg>
                Lọc nâng cao
              </a>
            </div>

            <div class="user-count"><strong>240</strong> người dùng</div>
          </div>

          <!-- Tabs Section -->
          <div class="tabs-section">
            <div class="tabs">
              <button class="tab active">Tất cả</button>
              <button class="tab">Admin</button>
              <button class="tab">Khách hàng</button>
              <button class="tab">Nhân viên</button>
            </div>

            <button class="btn-add-user">
              <svg viewBox="0 0 16 16" fill="none">
                <path
                  d="M8 3V13M3 8H13"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                />
              </svg>
              <a href="ThemNhanVien.html">Thêm nhân viên</a>
            </button>
          </div>

          <!-- Users Table -->
          <div class="table-container">
            <table class="users-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>TÊN NGƯỜI DÙNG</th>
                  <th>EMAIL</th>
                  <th>VAI TRÒ</th>
                  <th>TRẠNG THÁI</th>
                  <th>HÀNH ĐỘNG</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="td-id">#USR-1029</td>
                  <td class="td-user">
                    <span class="user-badge badge-blue">NM</span>
                    <span class="user-name">Nguyễn Nhật</span>
                  </td>
                  <td class="td-email">nhat.nguyen@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-admin">Admin</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1030</td>
                  <td class="td-user">
                    <span class="user-badge badge-orange">LT</span>
                    <span class="user-name">Lê Thảo</span>
                  </td>
                  <td class="td-email">thao.le@petshop.vn</td>
                  <td class="td-role">
                    <span class="role-badge role-staff">Nhân viên</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1031</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">PV</span>
                    <span class="user-name">Phạm Vân</span>
                  </td>
                  <td class="td-email">van.pham@customer.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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

                <!-- Repeat similar rows 7 more times with different data -->
                <tr>
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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
                  <td class="td-id">#USR-1032</td>
                  <td class="td-user">
                    <span class="user-badge badge-purple">HT</span>
                    <span class="user-name">Hoàng Trang</span>
                  </td>
                  <td class="td-email">trang.hoang@example.com</td>
                  <td class="td-role">
                    <span class="role-badge role-customer">Khách hàng</span>
                  </td>
                  <td class="td-status">
                    <label class="toggle-switch">
                      <input type="checkbox" checked />
                      <span class="toggle-slider"></span>
                    </label>
                  </td>
                  <td class="td-actions">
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

          <!-- Pagination -->
          <div class="pagination-section">
            <div class="pagination-info">Trang 1 trên 80</div>
            <div class="pagination">
              <button class="page-btn" disabled>
                <svg viewBox="0 0 16 16" fill="none">
                  <path
                    d="M10 12L6 8L10 4"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>
              <button class="page-btn active">1</button>
              <button class="page-btn">2</button>
              <button class="page-btn">3</button>
              <span class="page-dots">...</span>
              <button class="page-btn">7</button>
              <button class="page-btn">
                <svg viewBox="0 0 16 16" fill="none">
                  <path
                    d="M6 12L10 8L6 4"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
