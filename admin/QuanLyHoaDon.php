<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Hóa đơn - DoCa</title>
    <link rel="stylesheet" href="QuanLyHoaDon.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
      
        <?php 
          $page_title = "Quản lý người dùng và tài khoản";
          include '../includes/topbar.php'; 
        ?>

        <!-- Content -->
        <div class="content-wrapper">
          <!-- Page Header -->
          <div class="page-header">
            <div class="page-header-content">
              <h1 class="page-title">Quản lý Hóa đơn</h1>
              <p class="page-subtitle">
                Quản lý các chương trình ưu đãi, voucher và combo giảm giá
              </p>
            </div>
            <button class="btn-primary">
              <svg viewBox="0 0 18 22" fill="none">
                <path
                  d="M8.25 10.25H3.75V11.75H8.25V16.25H9.75V11.75H14.25V10.25H9.75V5.75H8.25V10.25Z"
                  fill="white"
                />
              </svg>
              <a
                href="TaoKhuyenMai.php"
                style="color: white; text-decoration: none"
                ><span>Tạo khuyến mãi mới</span></a
              >
            </button>
          </div>

          <!-- Stats Cards -->
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">TỔNG HÓA ĐƠN HÔM NAY</span>
                <div class="stat-icon green">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M11.2107 3.72917C11.3482 3.86667 11.4245 4.05208 11.4245 4.24479C11.4245 4.4375 11.3482 4.62292 11.2107 4.76042L5.00375 10.9674C4.86625 11.1049 4.68083 11.1811 4.48813 11.1811C4.29542 11.1811 4.11 11.1049 3.9725 10.9674L1.04417 8.03906C0.913016 7.90063 0.841406 7.71702 0.843506 7.52688C0.845606 7.33674 0.921262 7.15479 1.05552 7.01986C1.18979 6.88494 1.37143 6.80844 1.56157 6.80555C1.75171 6.80267 1.9357 6.87364 2.07458 7.00448L4.48813 9.42094L10.1796 3.72917C10.3171 3.59167 10.5025 3.51543 10.6952 3.51543C10.8879 3.51543 11.0733 3.59167 11.2107 3.72917Z"
                      fill="#10B981"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number">125</span>
                
              </div>
              <div class="stat-change negative">
                <span>-5%</span>
                <span class="stat-change-label">so với hôm qua</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">DOANH THU HÔM NAY</span>
                <div class="stat-icon blue">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M7.00833 15.6667C5.94306 15.6667 4.94167 15.4646 4.00417 15.0604C3.06667 14.6562 2.25 14.1187 1.55417 13.4479C0.858333 12.7771 0.305556 11.9812 0.895833 11.0604C0.486111 10.1396 0.28125 9.16667 0.28125 8.14583C0.28125 7.125 0.486111 6.15208 0.895833 5.22917C1.30556 4.30625 1.86111 3.51042 2.5625 2.84167C3.26389 2.17292 4.07986 1.65278 5.01042 1.28125C5.94097 0.909722 6.92708 0.723958 7.96875 0.723958C9.01042 0.723958 9.99653 0.909722 10.9271 1.28125C11.8576 1.65278 12.6736 2.17292 13.375 2.84167C14.0764 3.51042 14.6319 4.30625 15.0417 5.22917C15.4514 6.15208 15.6562 7.125 15.6562 8.14583C15.6562 9.16667 15.4514 10.1396 15.0417 11.0604C14.6319 11.9812 14.0764 12.7771 13.375 13.4479C12.6736 14.1187 11.8576 14.6562 10.9271 15.0604C9.99653 15.4646 9.01042 15.6667 7.96875 15.6667Z"
                      fill="#1D4ED8"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number">45,2M</span>
              </div>
              <div class="stat-change negative">
                <span>-8.4%</span>
                <span class="stat-change-label">so với hôm qua</span>
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-header">
                <span class="stat-label">ĐƠN ĐÃ HỦY</span>
                <div class="stat-icon orange">
                  <svg viewBox="0 0 14 16" fill="none">
                    <path
                      d="M7.00833 15.6667C5.94306 15.6667 4.94167 15.4646 4.00417 15.0604C3.06667 14.6562 2.25 14.1187 1.55417 13.4479C0.858333 12.7771 0.305556 11.9812 0.895833 11.0604C0.486111 10.1396 0.28125 9.16667 0.28125 8.14583C0.28125 7.125 0.486111 6.15208 0.895833 5.22917C1.30556 4.30625 1.86111 3.51042 2.5625 2.84167C3.26389 2.17292 4.07986 1.65278 5.01042 1.28125C5.94097 0.909722 6.92708 0.723958 7.96875 0.723958C9.01042 0.723958 9.99653 0.909722 10.9271 1.28125C11.8576 1.65278 12.6736 2.17292 13.375 2.84167C14.0764 3.51042 14.6319 4.30625 15.0417 5.22917C15.4514 6.15208 15.6562 7.125 15.6562 8.14583C15.6562 9.16667 15.4514 10.1396 15.0417 11.0604C14.6319 11.9812 14.0764 12.7771 13.375 13.4479C12.6736 14.1187 11.8576 14.6562 10.9271 15.0604C9.99653 15.4646 9.01042 15.6667 7.96875 15.6667Z"
                      fill="#FA8100"
                    />
                  </svg>
                </div>
              </div>
              <div class="stat-value">
                <span class="stat-number">8</span>
              </div>
              <div class="stat-change negative">
                
                <span>Cần kiểm tra lý do</span>
              </div>
            </div>
          </div>

          <!-- Filters -->
          <div class="filters-section">
            
            <div class="search-bar-container">
              <input type="text" name="search" class="filter-search-input" placeholder="Tìm kiếm thú cưng...">                     
              <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                <svg class="filter-search-icon" viewBox="0 0 24 28" fill="none">
                  <path d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z" stroke="#94A3B8" stroke-width="2"/>
                  <path d="M21 21L16.65 16.65" stroke="#94A3B8" stroke-width="2" stroke-linecap="round"/>
                </svg>
              </button>
            </div>

            <div class="filter-group">
              <label class="filter-label">KHOẢNG NGÀY</label>
              <input type="date" class="filter-input" />
            </div>

            <div class="filter-group">
              <label class="filter-label">TRẠNG THÁI</label>
              <select class="filter-select">
                <option>Tất cả trạng thái</option>
                <option>Hoàn thành</option>
                <option>Chưa TT</option>
                <option>Đã hủy</option>
              </select>
            </div>

            <div class="filter-group">
              <label class="filter-label">THANH TOÁN</label>
              <select class="filter-select">
                <option>Tất cả</option>
                <option>Đã TT</option>
                <option>Chưa TT</option>
              </select>
            </div>
        </div>

          <!-- Tabs -->
          <div class="tabs">
            <button class="tab active">Tất cả</button>
            <button class="tab">Đang chạy</button>
            <button class="tab">Sắp tới</button>
            <button class="tab">Kết thúc</button>
          </div>

          <!-- Table -->
          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>MÃ HĐ</th>
                  <th>KHÁCH HÀNG</th>
                  <th>SĐT</th>
                  <th>TỔNG TIỀN</th>
                  <th>THANH TOÁN</th>
                  <th>TRẠNG THÁI</th>
                  <th>NGÀY</th>
                  <th>THAO TÁC</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="program-name">#DC-1024</div>
                    
                  </td>
                  <td><div class="program-name">NGUYỄN VĂN AN</div></td>
                  
                  <td>0901 234 567</td>
                  <td>1,250,000₫</td>
                  <td>
                    <span class="status-badge status-active">Đã TT</span>
                  </td>
                  <td>
                    <span class="status-badge status-active">Hoàn thành</span>
                  </td>

                  <td>24/05/2024</td>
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
                    <div class="program-name">Khai Trương Chi Nhánh 5</div>
                    <div class="program-code">OPENING-5TH</div>
                  </td>
                  <td><span class="badge badge-purple">CỐ ĐỊNH</span></td>
                  <td><span class="value-highlight orange">500.000₫</span></td>
                  <td>Grooming trọn gói</td>
                  <td>
                    <div class="date-range">
                      <div>Bắt: 05/07/2024</div>
                      <div>KT: 20/07/2024</div>
                    </div>
                  </td>
                  <td>
                    <span class="status-badge status-upcoming">Sắp tới</span>
                  </td>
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
                    <div class="program-name">Combo Tiết Kiệm T5</div>
                    <div class="program-code">COMBO-T5</div>
                  </td>
                  <td><span class="badge badge-red">COMBO</span></td>
                  <td>
                    <span class="value-highlight orange">Mua 2 tặng 1</span>
                  </td>
                  <td>Thức ăn hạt Royal Canin</td>
                  <td>
                    <div class="date-range">
                      <div>Bắt: 01/06/2024</div>
                      <div>KT: 31/05/2024</div>
                    </div>
                  </td>
                  <td>
                    <span class="status-badge status-ended">Kết thúc</span>
                  </td>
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
                    <div class="program-name">Tri Ân Khách Hàng VIP</div>
                    <div class="program-code">VIP-RETSHOP</div>
                  </td>
                  <td><span class="badge badge-blue">GIẢM %</span></td>
                  <td><span class="value-highlight">20%</span></td>
                  <td>Toàn bộ cửa hàng</td>
                  <td>
                    <div class="date-range">
                      <div>Bắt: 01/06/2024</div>
                      <div>KT: 31/12/2024</div>
                    </div>
                  </td>
                  <td>
                    <span class="status-badge status-active">Đang chạy</span>
                  </td>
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

          <!-- Pagination -->
          <div class="pagination">
            <div class="pagination-info">
              Hiển thị 1 - 4 của 24 chương trình
            </div>
            <div class="pagination-controls">
              <button class="pagination-btn" disabled>&lt;</button>
              <button class="pagination-btn active">1</button>
              <button class="pagination-btn">2</button>
              <button class="pagination-btn">3</button>
              <button class="pagination-btn">&gt;</button>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
