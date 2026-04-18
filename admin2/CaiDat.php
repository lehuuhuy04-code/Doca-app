<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cài đặt - DoCa</title>
    <link rel="stylesheet" href="CaiDat.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Top Header -->
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Cài đặt</h2>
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
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M9.33639 4.27778L8.9475 7.38889C8.73685 7.46991 8.53836 7.56713 8.35201 7.68056C8.16567 7.79398 7.98338 7.91551 7.80514 8.04514L4.91278 6.82986L2.23917 11.4479L4.74264 13.3438C4.72644 13.4572 4.71833 13.5666 4.71833 13.6719C4.71833 13.7772 4.71833 13.8866 4.71833 14C4.71833 14.1134 4.71833 14.2228 4.71833 14.3281C4.71833 14.4334 4.72644 14.5428 4.74264 14.6563L2.23917 16.5521L4.91278 21.1701L7.80514 19.9549C7.98338 20.0845 8.16972 20.206 8.36417 20.3194C8.55861 20.4329 8.75306 20.5301 8.9475 20.6111L9.33639 23.7222H14.6836L15.0725 20.6111C15.2831 20.5301 15.4816 20.4329 15.668 20.3194C15.8543 20.206 16.0366 20.0845 16.2149 19.9549L19.1072 21.1701L21.7808 16.5521L19.2774 14.6563C19.2936 14.5428 19.3017 14.4334 19.3017 14.3281C19.3017 14.2228 19.3017 14.1134 19.3017 14C19.3017 13.8866 19.3017 13.7772 19.3017 13.6719C19.3017 13.5666 19.2855 13.4572 19.2531 13.3438L21.7565 11.4479L19.0829 6.82986L16.2149 8.04514C16.0366 7.91551 15.8503 7.79398 15.6558 7.68056C15.4614 7.56713 15.2669 7.46991 15.0725 7.38889L14.6836 4.27778H9.33639ZM11.0378 6.22222H12.9579L13.2982 8.79861C13.8005 8.92824 14.2664 9.11863 14.6958 9.36979C15.1252 9.62095 15.5181 9.92477 15.8746 10.2812L18.2808 9.28472L19.2288 10.9375L17.1385 12.5174C17.2195 12.7442 17.2762 12.9832 17.3086 13.2344C17.341 13.4855 17.3572 13.7407 17.3572 14C17.3572 14.2593 17.341 14.5145 17.3086 14.7656C17.2762 15.0168 17.2195 15.2558 17.1385 15.4826L19.2288 17.0625L18.2808 18.7153L15.8746 17.6944C15.5181 18.0671 15.1252 18.3791 14.6958 18.6302C14.2664 18.8814 13.8005 19.0718 13.2982 19.2014L12.9822 21.7778H11.0621L10.7218 19.2014C10.2195 19.0718 9.75363 18.8814 9.32424 18.6302C8.89484 18.3791 8.5019 18.0752 8.14542 17.7188L5.73917 18.7153L4.79125 17.0625L6.88153 15.5069C6.80051 15.2639 6.7438 15.0208 6.71139 14.7778C6.67898 14.5347 6.66278 14.2755 6.66278 14C6.66278 13.7407 6.67898 13.4896 6.71139 13.2465C6.7438 13.0035 6.80051 12.7604 6.88153 12.5174L4.79125 10.9375L5.73917 9.28472L8.14542 10.3056C8.5019 9.93287 8.89484 9.62095 9.32424 9.36979C9.75363 9.11863 10.2195 8.92824 10.7218 8.79861L11.0378 6.22222ZM12.0586 10.5972C12.9984 10.5972 13.8005 10.9294 14.4649 11.5938C15.1292 12.2581 15.4614 13.0602 15.4614 14C15.4614 14.9398 15.1292 15.7419 14.4649 16.4063C13.8005 17.0706 12.9984 17.4028 12.0586 17.4028C11.1026 17.4028 10.2965 17.0706 9.64021 16.4063C8.98396 15.7419 8.65583 14.9398 8.65583 14C8.65583 13.0602 8.98396 12.2581 9.64021 11.5938C10.2965 10.9294 11.1026 10.5972 12.0586 10.5972Z"
                  fill="#475569"
                />
              </svg>
            </button>
          </div>
        </header>

        <!-- Content -->
        <div class="content-wrapper">
          <div class="content-grid">
            <!-- Left Column -->
            <div class="left-column">
              <!-- Brand Image Section -->
              <section class="section">
                <div class="section-header">
                  <svg class="section-icon" viewBox="0 0 24 24" fill="none">
                    <rect
                      x="4"
                      y="4"
                      width="16"
                      height="16"
                      rx="2"
                      stroke="#fa8100"
                      stroke-width="2"
                      fill="none"
                    />
                    <circle cx="9" cy="9" r="1.5" fill="#fa8100" />
                    <path
                      d="M4 16L8 12L11 15L16 10L20 14V18C20 19.1 19.1 20 18 20H6C4.9 20 4 19.1 4 18V16Z"
                      fill="#fa8100"
                    />
                  </svg>
                  <h3 class="section-title">Hình ảnh thương hiệu</h3>
                </div>

                <div class="form-group">
                  <label class="form-label">Logo cửa hàng</label>
                  <div class="upload-area">
                    <img src="/icon/Admin/CaiDat/Icon-3.svg" alt="" />
                    <p class="upload-text">Kích thước khuyến nghị 512×512px</p>
                  </div>
                </div>
              </section>
            </div>

            <!-- Right Column -->
            <div class="right-column">
              <!-- Basic Info Section -->
              <section class="section">
                <div class="section-header">
                  <img src="/icon/Admin/CaiDat/Icon-1.svg" alt="" />
                  <h3 class="section-title">Thông tin cơ bản</h3>
                </div>

                <div class="form-group">
                  <label class="form-label">Tên cửa hàng</label>
                  <input
                    type="text"
                    class="form-input"
                    value="Petshop Cao Cấp Happy Tails"
                  />
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label">Số điện thoại</label>
                    <input type="tel" class="form-input" value="090 123 4567" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Email hỗ trợ</label>
                    <input
                      type="email"
                      class="form-input"
                      value="contact@happytails.vn"
                    />
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Địa chỉ trụ sở</label>
                  <input
                    type="text"
                    class="form-input"
                    value="123 Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP.HCM"
                  />
                </div>
              </section>

              <!-- Social Networks Section -->
              <section class="section">
                <h3 class="subsection-title">MẠNG XÃ HỘI</h3>
                <div class="form-row">
                  <div class="form-group">
                    <div class="input-with-icon">
                      <svg
                        class="input-icon facebook"
                        viewBox="0 0 24 24"
                        fill="none"
                      >
                        <path
                          d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                          fill="#1877F2"
                        />
                      </svg>
                      <input
                        type="url"
                        class="form-input"
                        placeholder="Facebook URL"
                      />
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-with-icon">
                      <svg
                        class="input-icon instagram"
                        viewBox="0 0 24 24"
                        fill="none"
                      >
                        <path
                          d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"
                          fill="url(#instagram-gradient)"
                        />
                        <defs>
                          <linearGradient
                            id="instagram-gradient"
                            x1="0"
                            y1="24"
                            x2="24"
                            y2="0"
                          >
                            <stop offset="0%" stop-color="#FD5949" />
                            <stop offset="50%" stop-color="#D6249F" />
                            <stop offset="100%" stop-color="#285AEB" />
                          </linearGradient>
                        </defs>
                      </svg>
                      <input
                        type="url"
                        class="form-input"
                        placeholder="Instagram URL"
                      />
                    </div>
                  </div>
                </div>
              </section>

              <!-- Staff Section -->
              <section class="section staff-section">
                <div class="section-header-inline">
                  <div class="section-header">
                    <img src="/icon/Admin/CaiDat/Icon.svg" alt="" />
                    <h3 class="section-title">Nhân viên hệ thống</h3>
                  </div>
                  <button class="view-all-link">Xem tất cả</button>
                </div>

                <div class="table-container">
                  <table class="data-table">
                    <thead>
                      <tr>
                        <th>HỌ VÀ TÊN</th>
                        <th>VAI TRÒ</th>
                        <th>TRẠNG THÁI</th>
                        <th>THAO TÁC</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <div class="user-cell">
                            <div class="avatar blue">NV</div>
                            <span>Nguyễn Văn A</span>
                          </div>
                        </td>
                        <td><span class="role-badge">QUẢN LÝ</span></td>
                        <td>
                          <div class="status-cell">
                            <span class="status-dot active"></span>
                            <span>Đang hoạt động</span>
                          </div>
                        </td>
                        <td><button class="action-btn">Phân quyền</button></td>
                      </tr>
                      <tr>
                        <td>
                          <div class="user-cell">
                            <div class="avatar purple">LT</div>
                            <span>Lê Thị B</span>
                          </div>
                        </td>
                        <td><span class="role-badge">THU NGÂN</span></td>
                        <td>
                          <div class="status-cell">
                            <span class="status-dot active"></span>
                            <span>Đang hoạt động</span>
                          </div>
                        </td>
                        <td><button class="action-btn">Phân quyền</button></td>
                      </tr>
                      <tr>
                        <td>
                          <div class="user-cell">
                            <div class="avatar orange">PM</div>
                            <span>Phạm Minh C</span>
                          </div>
                        </td>
                        <td><span class="role-badge">NHÂN VIÊN KHO</span></td>
                        <td>
                          <div class="status-cell">
                            <span class="status-dot inactive"></span>
                            <span>Nghỉ phép</span>
                          </div>
                        </td>
                        <td><button class="action-btn">Phân quyền</button></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </section>
            </div>
          </div>
        </div>

        <!-- Bottom Actions Bar -->
        <div class="bottom-actions">
          <button class="btn-logout">
            <a href="Login.php" style="color: white; text-decoration: none">
              <svg viewBox="0 0 24 24" fill="none">
                <path
                  d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"
                  fill="white"
                />
              </svg>
              Đăng xuất
            </a>
          </button>
          <div class="btn-group">
            <button class="btn-cancel">Hủy bỏ</button>
            <button class="btn-save">
              <img src="/icon/Admin/CaiDat/1.svg" alt="" />
              Lưu thay đổi
            </button>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
