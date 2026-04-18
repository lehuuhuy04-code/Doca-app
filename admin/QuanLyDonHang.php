<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Khuyến mãi - DoCa</title>
    <link rel="stylesheet" href="QuanLyDonHang.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
      
        <?php 
          $page_title = "Quản lý người dùng và tài khoản";
          include '../includes/topbar.php'; 
        ?>

        <!-- Content -->

        <!-- KPI Cards -->
        <div class="kpi-section">
          <div class="kpi-card">
            <div class="kpi-icon kpi-icon-blue">
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M2.28778 4.27778V21.7778C2.28778 22.3125 2.47817 22.7703 2.85896 23.151C3.23975 23.5318 3.6975 23.7222 4.23222 23.7222H19.7878C20.3225 23.7222 20.7803 23.5318 21.161 23.151C21.5418 22.7703 21.7322 22.3125 21.7322 21.7778V10.1111C21.7322 9.57639 21.5418 9.11863 21.161 8.73785C20.7803 8.35706 20.3225 8.16667 19.7878 8.16667H6.17667L2.28778 4.27778Z"
                  fill="#2563EB"
                />
              </svg>
            </div>
            <div class="kpi-change positive">+10% so với tháng trước</div>
            <div class="kpi-label">Tổng đơn hàng này</div>
            <div class="kpi-value">128</div>
          </div>

          <div class="kpi-card">
            <div class="kpi-icon kpi-icon-orange">
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M4.71833 13.8785C4.03778 13.8785 3.46255 14.1134 2.99264 14.5833C2.52273 15.0532 2.28778 15.6285 2.28778 16.309C2.28778 16.9896 2.52273 17.5648 2.99264 18.0347C3.46255 18.5046 4.03778 18.7396 4.71833 18.7396C5.39889 18.7396 5.97412 18.5046 6.44403 18.0347C6.91394 17.5648 7.14889 16.9896 7.14889 16.309C7.14889 15.6285 6.91394 15.0532 6.44403 14.5833C5.97412 14.1134 5.39889 13.8785 4.71833 13.8785Z"
                  fill="#EA580C"
                />
              </svg>
            </div>
            <div class="kpi-change positive">+8% tháng nay</div>
            <div class="kpi-label">Doanh thu</div>
            <div class="kpi-value">45.500.000đ</div>
          </div>

          <div class="kpi-card">
            <div class="kpi-icon kpi-icon-yellow">
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M4.23222 7.19145V9.13509H6.1741V15.9378C6.1741 17.2822 6.57902 18.4767 7.38887 19.5214C8.19871 20.5661 9.25152 21.2504 10.5473 21.5743V22.2546C10.5473 22.6595 10.689 23.0037 10.9724 23.2872C11.2559 23.5706 11.6001 23.7123 12.005 23.7123C12.4099 23.7123 12.7541 23.5706 13.0376 23.2872C13.321 23.0037 13.4627 22.6595 13.4627 22.2546V21.5743C14.7585 21.2504 15.8113 20.5661 16.6211 19.5214C17.431 18.4767 17.8359 17.2822 17.8359 15.9378V9.13509H19.7795V7.19145H4.23046Z"
                  fill="#FACC15"
                />
              </svg>
            </div>
            <div class="kpi-label">Đơn chờ duyệt</div>
            <div class="kpi-value">15</div>
            <div class="kpi-status pending">Cần xử lý sớm</div>
          </div>

          <div class="kpi-card">
            <div class="kpi-icon kpi-icon-red">
              <svg width="24" height="28" viewBox="0 0 24 28" fill="none">
                <path
                  d="M8.51 9.13889L12.01 12.6389L15.51 9.13889L16.8711 10.5L13.3711 14L16.8711 17.5L15.51 18.8611L12.01 15.3611L8.51 18.8611L7.14889 17.5L10.6489 14L7.14889 10.5L8.51 9.13889Z"
                  fill="#DC2626"
                />
              </svg>
            </div>
            <div class="kpi-change negative">-2% so với tuần trước</div>
            <div class="kpi-label">Đơn bị hủy</div>
            <div class="kpi-value">3</div>
          </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
          <div class="filter-group">
            <label class="filter-label">THÔNG THAI ĐƠN HÀNG</label>
            <select class="filter-select">
              <option>Tất cả trạng thái</option>
              <option>Chờ xử lý</option>
              <option>Đang xử lý</option>
              <option>Hoàn thành</option>
              <option>Đã hủy</option>
            </select>
          </div>

          <div class="filter-group">
            <label class="filter-label">KHOẢNG THỜI GIAN</label>
            <input type="date" class="filter-input" value="2024-05-24" />
          </div>

          <div class="filter-group">
            <label class="filter-label">PHƯƠNG THỨC THANH TOÁN</label>
            <select class="filter-select">
              <option>Tất cả</option>
              <option>Tiền mặt</option>
              <option>Chuyển khoản</option>
              <option>Thẻ</option>
            </select>
          </div>

          <button class="btn-link">Làm mới bộ lọc</button>
        </div>

        <!-- Table -->
        <div class="table-container">
          <table class="orders-table">
            <thead>
              <tr>
                <th>MÃ ĐƠN</th>
                <th>KHÁCH HÀNG</th>
                <th>SỐ ĐIỆN THOẠI</th>
                <th>TỔNG TIỀN</th>
                <th>TRẠNG THÁI</th>
                <th>NGÀY ĐẶT</th>
                <th>THANH TOÁN</th>
                <th>HÀNH ĐỘNG</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="order-code">
                    <strong>#DOCA-8B91</strong>
                    <span class="order-tag error">THỦ TƯỚNG ĐÀI</span>
                  </div>
                </td>
                <td>Nguyễn Văn An</td>
                <td>0901.234.567</td>
                <td>12.500.000đ</td>
                <td>
                  <span class="status-badge status-pending">Chờ xác nhận</span>
                </td>
                <td>14:20, 24/05/2024</td>
                <td>
                  <span class="payment-status error">Chưa thanh toán</span>
                </td>
                <td>
                  <div class="actions">
                    <button class="btn-icon" title="Xem">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M10 6C8.34 6 7 7.34 7 9C7 10.66 8.34 12 10 12C11.66 12 13 10.66 13 9C13 7.34 11.66 6 10 6ZM10 4C7.24 4 5 6.24 5 9C5 11.76 7.24 14 10 14C12.76 14 15 11.76 15 9C15 6.24 12.76 4 10 4Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                    <button class="btn-action">Xác nhận</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td>
                  <div class="order-code">
                    <strong>#DOCA-8B92</strong>
                  </div>
                </td>
                <td>Trần Thị Bích</td>
                <td>0988.776.055</td>
                <td>850.000đ</td>
                <td>
                  <span class="status-badge status-processing"
                    >Đã xác nhận</span
                  >
                </td>
                <td>12:15, 24/05/2024</td>
                <td>
                  <span class="payment-status success">Đã thanh toán</span>
                </td>
                <td>
                  <div class="actions">
                    <button class="btn-icon" title="Xem">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M10 6C8.34 6 7 7.34 7 9C7 10.66 8.34 12 10 12C11.66 12 13 10.66 13 9C13 7.34 11.66 6 10 6Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                    <button class="btn-icon" title="Thêm">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M9 9V5H11V9H15V11H11V15H9V11H5V9H9Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              <tr>
                <td>
                  <div class="order-code">
                    <strong>#DOCA-8B93</strong>
                  </div>
                </td>
                <td>Lê Minh Tuấn</td>
                <td>0332.111.999</td>
                <td>22.000.000đ</td>
                <td>
                  <span class="status-badge status-delivering"
                    >Đang giao hàng</span
                  >
                </td>
                <td>09:35, 24/05/2024</td>
                <td>
                  <span class="payment-status success">Đã thanh toán</span>
                </td>
                <td>
                  <div class="actions">
                    <button class="btn-icon" title="Xem">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M10 6C8.34 6 7 7.34 7 9C7 10.66 8.34 12 10 12C11.66 12 13 10.66 13 9C13 7.34 11.66 6 10 6Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                    <button class="btn-icon" title="Thêm">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M9 9V5H11V9H15V11H11V15H9V11H5V9H9Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              <tr>
                <td>
                  <div class="order-code">
                    <strong>#DOCA-8B94</strong>
                  </div>
                </td>
                <td>Phạm Hoàng Nam</td>
                <td>0777.666.555</td>
                <td>1.200.000đ</td>
                <td>
                  <span class="status-badge status-completed">Thành công</span>
                </td>
                <td>08:02, 24/05/2024</td>
                <td>
                  <span class="payment-status success">Đã thanh toán</span>
                </td>
                <td>
                  <div class="actions">
                    <button class="btn-icon" title="Xem">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M10 6C8.34 6 7 7.34 7 9C7 10.66 8.34 12 10 12C11.66 12 13 10.66 13 9C13 7.34 11.66 6 10 6Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                    <button class="btn-icon" title="In">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                      >
                        <path
                          d="M15 8V4H5V8H3V14H5V18H15V14H17V8H15ZM7 6H13V8H7V6ZM13 16H7V12H13V16Z"
                          fill="#94A3B8"
                        />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
          <span class="pagination-info"
            >Hiển thị 1 - 4 trong tổng số 128 đơn hàng</span
          >
          <div class="pagination-controls">
            <span>Trang:</span>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <span>...</span>
            <button class="page-btn">Sau</button>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
