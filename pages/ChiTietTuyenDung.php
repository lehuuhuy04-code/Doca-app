<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChiTietTuyenDung.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Header / Navigation -->
    <header class="header">
      <div class="container-header">
        <div class="logo-container">
          <div class="logo"></div>
          <span class="logo-text">DoCa</span>
        </div>

        <nav class="nav-menu">
          <a href="#" class="nav-item">Trang chủ</a>
          <a href="#" class="nav-item">Cửa hàng</a>
          <a href="#" class="nav-item">Dịch vụ</a>
          <a href="#" class="nav-item">Sự kiện</a>
          <a href="#" class="nav-item">Blog</a>
          <a href="#" class="nav-item">Liên hệ</a>
        </nav>

        <div class="action-group">
          <div class="search-box">
            <svg class="icon-search" viewBox="0 0 20 20" fill="none">
              <circle cx="9" cy="9" r="7" stroke="#666" stroke-width="2" />
              <path
                d="M14 14L18 18"
                stroke="#666"
                stroke-width="2"
                stroke-linecap="round"
              />
            </svg>
            <span class="search-text">Tìm kiếm</span>
          </div>
          <div class="basket-icon">
            <svg viewBox="0 0 40 40" fill="none">
              <path
                d="M20.8571 19.9189V25.7995C20.8571 26.0224 20.7668 26.236 20.6061 26.3936C20.4453 26.5511 20.2273 26.6396 20 26.6396C19.7727 26.6396 19.5547 26.5511 19.3939 26.3936C19.2332 26.236 19.1429 26.0224 19.1429 25.7995V19.9189C19.1429 19.6961 19.2332 19.4824 19.3939 19.3249C19.5547 19.1673 19.7727 19.0788 20 19.0788C20.2273 19.0788 20.4453 19.1673 20.6061 19.3249C20.7668 19.4824 20.8571 19.6961 20.8571 19.9189ZM24.8043 19.8349L24.2043 25.7155C24.1924 25.8256 24.2029 25.937 24.2351 26.0431C24.2672 26.1492 24.3205 26.248 24.3918 26.3339C24.4631 26.4198 24.551 26.491 24.6505 26.5435C24.7499 26.5959 24.859 26.6286 24.9714 26.6396C25.0003 26.6412 25.0293 26.6412 25.0582 26.6396C25.2705 26.6394 25.4751 26.5619 25.6325 26.4222C25.7899 26.2825 25.8887 26.0906 25.91 25.8836L26.51 20.0029C26.5327 19.7812 26.4646 19.5598 26.3208 19.3873C26.1769 19.2147 25.969 19.1053 25.7428 19.083C25.5166 19.0607 25.2907 19.1274 25.1147 19.2684C24.9387 19.4095 24.827 19.6132 24.8043 19.8349ZM15.1957 19.8349C15.173 19.6132 15.0613 19.4095 14.8853 19.2684C14.7093 19.1274 14.4834 19.0607 14.2572 19.083C14.031 19.1053 13.8231 19.2147 13.6792 19.3873C13.5354 19.5598 13.4673 19.7812 13.49 20.0029L14.09 25.8836C14.1113 26.0915 14.211 26.2842 14.3695 26.424C14.528 26.5638 14.7339 26.6407 14.9472 26.6396C14.9761 26.6412 15.005 26.6412 15.034 26.6396C15.146 26.6286 15.2546 26.5961 15.3538 26.5439C15.453 26.4917 15.5407 26.4208 15.6119 26.3354C15.6831 26.25 15.7365 26.1517 15.769 26.046C15.8014 25.9404 15.8123 25.8295 15.8011 25.7197L15.1957 19.8349ZM31.9924 16.6699L30.3778 28.5424C30.3215 28.9454 30.1185 29.3148 29.8062 29.5826C29.494 29.8505 29.0935 29.9987 28.6785 30H11.3215C10.9065 29.9987 10.506 29.8505 10.1938 29.5826C9.88151 29.3148 9.67852 28.9454 9.62219 28.5424L8.00756 16.6699C7.99137 16.5512 8.00125 16.4305 8.03654 16.3159C8.07183 16.2013 8.13171 16.0953 8.21216 16.0053C8.29262 15.9152 8.3918 15.843 8.50304 15.7935C8.61429 15.744 8.73504 15.7185 8.8572 15.7185H13.6111L19.3571 9.28442C19.4376 9.19503 19.5365 9.12344 19.6473 9.0744C19.7582 9.02536 19.8784 9 20 9C20.1216 9 20.2418 9.02536 20.3527 9.0744C20.4635 9.12344 20.5624 9.19503 20.6429 9.28442L26.3889 15.7185H31.1428C31.265 15.7185 31.3857 15.744 31.497 15.7935C31.6082 15.843 31.7074 15.9152 31.7878 16.0053C31.8683 16.0953 31.9282 16.2013 31.9635 16.3159C31.9987 16.4305 32.0086 16.5512 31.9924 16.6699ZM15.8889 15.7185H24.1111L20 11.1137L15.8889 15.7185ZM30.1635 17.3986H9.83648L11.3215 28.3198H28.6785L30.1635 17.3986Z"
                fill="#1A1A1A"
              />
            </svg>
          </div>
          <button class="btn-login">Đăng nhập</button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <!-- Breadcrumbs -->
        <nav class="breadcrumbs">
          <a href="#" class="breadcrumb-item">Trang chủ</a>
          <svg class="breadcrumb-arrow" viewBox="0 0 14.01 15.99" fill="none">
            <path
              d="M7.3381 7.99429L4.78436 10.548L5.56159 11.3252L8.89254 7.99429L5.56159 4.66334L4.78436 5.44056L7.3381 7.99429Z"
              fill="#1D150C"
              opacity="0.4"
            />
          </svg>
          <a href="#" class="breadcrumb-item">Tuyển dụng</a>
          <svg class="breadcrumb-arrow" viewBox="0 0 14.02 16" fill="none">
            <path
              d="M7.34333 8L4.78778 10.5556L5.56556 11.3333L8.89889 8L5.56556 4.66667L4.78778 5.44444L7.34333 8Z"
              fill="#1D150C"
              opacity="0.4"
            />
          </svg>
          <span class="breadcrumb-item active">Chi tiết công việc</span>
        </nav>

        <!-- Hero Header -->
        <div class="hero-header">
          <div class="hero-content">
            <div class="hero-left">
              <span class="badge-hot">Hot Job</span>
              <h1 class="job-title">Bác sĩ Thú y / Chuyên gia<br />Điều trị</h1>
              <div class="job-meta">
                <div class="meta-item">
                  <svg class="meta-icon" viewBox="0 0 20 24" fill="none">
                    <path
                      d="M10 12C10.4583 12 10.8507 12.1632 11.1771 12.4896C11.5035 12.816 11.6667 13.2083 11.6667 13.6667C11.6667 14.125 11.5035 14.5174 11.1771 14.8438C10.8507 15.1701 10.4583 15.3333 10 15.3333C9.54167 15.3333 9.14931 15.1701 8.82292 14.8438C8.49653 14.5174 8.33333 14.125 8.33333 13.6667C8.33333 13.2083 8.49653 12.816 8.82292 12.4896C9.14931 12.1632 9.54167 12 10 12ZM10 5.875C11.6944 7.43056 12.9514 8.84375 13.7708 10.1146C14.5903 11.3854 15 12.5139 15 13.5C15 15.0139 14.5174 16.2535 13.5521 17.2188C12.5868 18.184 11.4028 18.6667 10 18.6667C8.59722 18.6667 7.41319 18.184 6.44792 17.2188C5.48264 16.2535 5 15.0139 5 13.5C5 12.5139 5.40972 11.3854 6.22917 10.1146C7.04861 8.84375 8.30556 7.43056 10 5.875ZM10 3.66667C7.76389 5.56944 6.09375 7.33681 4.98958 8.96875C3.88542 10.6007 3.33333 12.1111 3.33333 13.5C3.33333 15.5833 4.00347 17.2431 5.34375 18.4792C6.68403 19.7153 8.23611 20.3333 10 20.3333C11.7639 20.3333 13.316 19.7153 14.6563 18.4792C15.9965 17.2431 16.6667 15.5833 16.6667 13.5C16.6667 12.1111 16.1146 10.6007 15.0104 8.96875C13.9062 7.33681 12.2361 5.56944 10 3.66667Z"
                      fill="#FA8100"
                    />
                  </svg>
                  <span>Hà Nội</span>
                </div>
                <div class="meta-item">
                  <svg class="meta-icon" viewBox="0 0 20 24" fill="none">
                    <path
                      d="M3.33333 4.5C2.875 4.5 2.48264 4.66319 2.15625 4.98958C1.82986 5.31597 1.66667 5.70833 1.66667 6.16667V15.3333C1.66667 15.7917 1.82986 16.184 2.15625 16.5104C2.48264 16.8368 2.875 17 3.33333 17H6.66667V18.6667C6.66667 19.125 6.82986 19.5174 7.15625 19.8438C7.48264 20.1701 7.875 20.3333 8.33333 20.3333H11.6667C12.125 20.3333 12.5174 20.1701 12.8438 19.8438C13.1701 19.5174 13.3333 19.125 13.3333 18.6667V17H16.6667C17.125 17 17.5174 16.8368 17.8438 16.5104C18.1701 16.184 18.3333 15.7917 18.3333 15.3333V6.16667C18.3333 5.70833 18.1701 5.31597 17.8438 4.98958C17.5174 4.66319 17.125 4.5 16.6667 4.5H3.33333ZM3.33333 6.16667H16.6667V15.3333H3.33333V6.16667ZM8.33333 17H11.6667V18.6667H8.33333V17Z"
                      fill="#FA8100"
                    />
                  </svg>
                  <span>Toàn thời gian</span>
                </div>
                <div class="meta-item">
                  <svg class="meta-icon" viewBox="0 0 20 24" fill="none">
                    <path
                      d="M10 4C11.1046 4 12 4.89543 12 6V8H8V6C8 4.89543 8.89543 4 10 4ZM14 8V6C14 3.79086 12.2091 2 10 2C7.79086 2 6 3.79086 6 6V8H4C2.89543 8 2 8.89543 2 10V20C2 21.1046 2.89543 22 4 22H16C17.1046 22 18 21.1046 18 20V10C18 8.89543 17.1046 8 16 8H14ZM4 10H16V20H4V10Z"
                      fill="#FA8100"
                    />
                  </svg>
                  <span>Đăng 2 ngày trước</span>
                </div>
              </div>
            </div>
            <div class="hero-right">
              <button class="btn-apply">
                <svg class="btn-icon" viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M3.26 6.22222V21.7778L21.7322 14L3.26 6.22222ZM5.20444 9.13889L16.7253 14L5.20444 18.8611V15.4583L11.0378 14L5.20444 12.5417V9.13889ZM5.20444 9.13889V14V18.8611V15.4583V12.5417V9.13889Z"
                    fill="white"
                  />
                </svg>
                <span>Ứng tuyển ngay</span>
              </button>
            </div>
          </div>
          <div class="hero-bg-icon">
            <svg viewBox="0 0 120 144" fill="none">
              <path
                d="M20 22C17.25 22 14.8958 22.9792 12.9375 24.9375C10.9792 26.8958 10 29.25 10 32V92C10 94.75 10.9792 97.1042 12.9375 99.0625C14.8958 101.021 17.25 102 20 102H40V112C40 114.75 40.9792 117.104 42.9375 119.062C44.8958 121.021 47.25 122 50 122H70C72.75 122 75.1042 121.021 77.0625 119.062C79.0208 117.104 80 114.75 80 112V102H100C102.75 102 105.104 101.021 107.062 99.0625C109.021 97.1042 110 94.75 110 92V32C110 29.25 109.021 26.8958 107.062 24.9375C105.104 22.9792 102.75 22 100 22H20ZM20 32H100V92H20V32ZM50 102H70V112H50V102ZM55 57V42H65V57H80V67H65V82H55V67H40V57H55Z"
                fill="#1D160C"
                opacity="0.05"
              />
            </svg>
          </div>
        </div>

        <!-- Two Column Layout -->
        <div class="content-layout">
          <!-- Left Column -->
          <div class="left-column">
            <!-- Job Description -->
            <section class="content-section">
              <div class="section-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M5.20444 5.25C4.66972 5.25 4.21197 5.44039 3.83118 5.82118C3.45039 6.20197 3.26 6.65972 3.26 7.19444V20.8056C3.26 21.3403 3.45039 21.798 3.83118 22.1788C4.21197 22.5596 4.66972 22.75 5.20444 22.75H9.28778C9.49843 23.3333 9.85086 23.8032 10.3451 24.1597C10.8393 24.5162 11.3943 24.6944 12.01 24.6944C12.6257 24.6944 13.1807 24.5162 13.6749 24.1597C14.1691 23.8032 14.5216 23.3333 14.7322 22.75H18.8156C19.3503 22.75 19.808 22.5596 20.1888 22.1788C20.5696 21.798 20.76 21.3403 20.76 20.8056V7.19444C20.76 6.65972 20.5696 6.20197 20.1888 5.82118C19.808 5.44039 19.3503 5.25 18.8156 5.25H5.20444ZM5.20444 7.19444H18.8156V20.8056H5.20444V7.19444ZM7.14889 9.13889H13.9544V11.0833H7.14889V9.13889ZM7.14889 13.0278H16.8711V14.9722H7.14889V13.0278ZM7.14889 16.9167H16.8711V18.8611H7.14889V16.9167ZM12.01 21.5347C12.2206 21.5347 12.3948 21.6036 12.5326 21.7413C12.6703 21.8791 12.7392 22.0532 12.7392 22.2639C12.7392 22.4745 12.6703 22.6487 12.5326 22.7865C12.3948 22.9242 12.2206 22.9931 12.01 22.9931C11.7994 22.9931 11.6252 22.9242 11.4874 22.7865C11.3497 22.6487 11.2808 22.4745 11.2808 22.2639C11.2808 22.0532 11.3497 21.8791 11.4874 21.7413C11.6252 21.6036 11.7994 21.5347 12.01 21.5347Z"
                    fill="#FA8100"
                  />
                </svg>
                <h2>Mô tả công việc</h2>
              </div>
              <div class="section-content">
                <p class="content-intro">
                  Chào đón và tiếp nhận thú cưng từ khách hàng, thực hiện các
                  bước thăm khám lâm sàng<br />tổng quát.
                </p>
                <ul class="content-list">
                  <li>
                    Thực hiện các xét nghiệm cần thiết (máu, siêu âm, X-quang)
                    để đưa ra chẩn đoán<br />chính xác.
                  </li>
                  <li>
                    Trực tiếp thực hiện các ca phẫu thuật từ cơ bản đến phức tạp
                    và điều trị nội trú.
                  </li>
                  <li>
                    Tư vấn cho chủ nuôi về chế độ dinh dưỡng, chăm sóc sức khỏe
                    định kỳ và phòng ngừa<br />bệnh tật.
                  </li>
                  <li>
                    Quản lý hồ sơ bệnh án điện tử của thú cưng trên hệ thống của
                    DoCa.
                  </li>
                </ul>
              </div>
            </section>

            <!-- Requirements -->
            <section class="content-section">
              <div class="section-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M6.1741 4.276C5.6396 4.276 5.18203 4.46631 4.8014 4.84694C4.42077 5.22757 4.23046 5.68513 4.23046 6.21963V17.8814C4.23046 18.4159 4.42077 18.8735 4.8014 19.2541C5.18203 19.6348 5.6396 19.8251 6.1741 19.8251H8.11773C8.11773 20.8941 8.49836 21.8092 9.25962 22.5705C10.0209 23.3317 10.936 23.7123 12.005 23.7123C13.074 23.7123 13.9891 23.3317 14.7504 22.5705C15.5116 21.8092 15.8923 20.8941 15.8923 19.8251H17.8359C18.3704 19.8251 18.828 19.6348 19.2086 19.2541C19.5892 18.8735 19.7795 18.4159 19.7795 17.8814V6.21963C19.7795 5.68513 19.5892 5.22757 19.2086 4.84694C18.828 4.46631 18.3704 4.276 17.8359 4.276H6.1741ZM6.1741 6.21963H17.8359V17.8814H15.8923V15.9378C15.8923 15.6625 15.7991 15.4317 15.6129 15.2454C15.4266 15.0591 15.1958 14.966 14.9205 14.966C14.6451 14.966 14.4143 15.0591 14.228 15.2454C14.0418 15.4317 13.9486 15.6625 13.9486 15.9378V17.8814H10.0614V15.9378C10.0614 15.6625 9.96823 15.4317 9.78197 15.2454C9.5957 15.0591 9.3649 14.966 9.08955 14.966C8.8142 14.966 8.58339 15.0591 8.39713 15.2454C8.21086 15.4317 8.11773 15.6625 8.11773 15.9378V17.8814H6.1741V6.21963ZM10.0614 19.8251H13.9486C13.9486 20.3596 13.7583 20.8171 13.3777 21.1978C12.9971 21.5784 12.5395 21.7687 12.005 21.7687C11.4705 21.7687 11.0129 21.5784 10.6323 21.1978C10.2517 20.8171 10.0614 20.3596 10.0614 19.8251Z"
                    fill="#FA8100"
                  />
                </svg>
                <h2>Yêu cầu ứng viên</h2>
              </div>
              <div class="section-content">
                <p class="content-intro">
                  Tốt nghiệp Đại học chuyên ngành Thú y (Bác thú y).
                </p>
                <ul class="content-list">
                  <li>
                    Ít nhất 01 năm kinh nghiệm trong lĩnh vực điều trị thú nhỏ
                    (chó, mèo).
                  </li>
                </ul>
                <div class="highlight-box">
                  <p class="highlight-title">
                    Đặc biệt: Yêu thương thú cưng, kiên nhẫn và có tinh thần
                    nghề.
                  </p>
                  <p class="highlight-desc">
                    Kỹ năng giao tiếp tốt, có khả năng xử lý tình huống khẩn
                    cấp.
                  </p>
                </div>
              </div>
            </section>

            <!-- Benefits -->
            <section class="content-section">
              <div class="section-header">
                <svg class="section-icon" viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M12.005 5.24781L5.20228 8.94072V14.7716L1.31501 16.9096L12.005 22.7405L22.695 16.9096V9.13508H20.7514V15.8406L18.8077 14.7716V8.94072L12.005 5.24781ZM12.005 13.3139L18.6619 16.9096L12.005 20.5053L5.34805 16.9096L12.005 13.3139ZM12.005 7.4587L16.8641 10.0826V13.7512L12.005 11.0787L7.14591 13.7512V10.0826L12.005 7.4587Z"
                    fill="#FA8100"
                  />
                </svg>
                <h2>Quyền lợi</h2>
              </div>
              <div class="section-content">
                <div class="benefits-grid">
                  <div class="benefit-item">
                    <div class="benefit-icon">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z"
                          fill="#FA8100"
                        />
                      </svg>
                    </div>
                    <div class="benefit-content">
                      <h4>Lương hấp dẫn</h4>
                      <p>Thỏa thuận theo năng lực</p>
                    </div>
                  </div>
                  <div class="benefit-item">
                    <div class="benefit-icon">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path
                          d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z"
                          fill="#FA8100"
                        />
                      </svg>
                    </div>
                    <div class="benefit-content">
                      <h4>Các khóa học chuyên sâu</h4>
                      <p>Giám giá cho nhân viên</p>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <!-- Right Column (Sidebar) -->
          <aside class="right-column">
            <!-- Quick Info Card -->
            <div class="info-card">
              <h3 class="info-title">Thông tin nhanh</h3>

              <div class="info-item">
                <span class="info-label">MỨC LƯƠNG</span>
                <p class="info-value highlight">15.000.000 - 25.000.000 VND</p>
              </div>

              <div class="info-item">
                <span class="info-label">KINH NGHIỆM</span>
                <p class="info-value">Trên 1 năm</p>
              </div>

              <div class="info-item">
                <span class="info-label">HẠN NỘP HỒ SƠ</span>
                <p class="info-value">30/11/2023</p>
              </div>

              <div class="info-item">
                <span class="info-label">SỐ LƯỢNG TUYỂN</span>
                <p class="info-value">03 (người)</p>
              </div>

              <div class="info-item">
                <span class="info-label">Chia sẻ vị trí này:</span>
                <div class="share-buttons">
                  <button class="share-btn" aria-label="Share">
                    <svg viewBox="0 0 24 24" fill="none">
                      <path
                        d="M18 16.08C17.24 16.08 16.56 16.38 16.04 16.85L8.91 12.7C8.96 12.47 9 12.24 9 12C9 11.76 8.96 11.53 8.91 11.3L15.96 7.19C16.5 7.69 17.21 8 18 8C19.66 8 21 6.66 21 5C21 3.34 19.66 2 18 2C16.34 2 15 3.34 15 5C15 5.24 15.04 5.47 15.09 5.7L8.04 9.81C7.5 9.31 6.79 9 6 9C4.34 9 3 10.34 3 12C3 13.66 4.34 15 6 15C6.79 15 7.5 14.69 8.04 14.19L15.16 18.35C15.11 18.56 15.08 18.78 15.08 19C15.08 20.61 16.39 21.92 18 21.92C19.61 21.92 20.92 20.61 20.92 19C20.92 17.39 19.61 16.08 18 16.08Z"
                        fill="#1D160C"
                        opacity="0.6"
                      />
                    </svg>
                  </button>
                  <button class="share-btn" aria-label="Copy link">
                    <svg viewBox="0 0 24 24" fill="none">
                      <path
                        d="M16 1H4C2.9 1 2 1.9 2 3V17H4V3H16V1ZM19 5H8C6.9 5 6 5.9 6 7V21C6 22.1 6.9 23 8 23H19C20.1 23 21 22.1 21 21V7C21 5.9 20.1 5 19 5ZM19 21H8V7H19V21Z"
                        fill="#1D160C"
                        opacity="0.6"
                      />
                    </svg>
                  </button>
                  <button class="share-btn" aria-label="Print">
                    <svg viewBox="0 0 24 24" fill="none">
                      <path
                        d="M19 8H5C3.34 8 2 9.34 2 11V17H6V21H18V17H22V11C22 9.34 20.66 8 19 8ZM16 19H8V14H16V19ZM19 12C18.45 12 18 11.55 18 11C18 10.45 18.45 10 19 10C19.55 10 20 10.45 20 11C20 11.55 19.55 12 19 12ZM18 3H6V7H18V3Z"
                        fill="#1D160C"
                        opacity="0.6"
                      />
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Contact Card -->
            <div class="contact-card">
              <h3 class="contact-title">Hỗ trợ ứng viên</h3>
              <p class="contact-desc">
                Bạn cần tư vấn về vị trí này? Hãy liên hệ với chúng tôi!
              </p>

              <div class="contact-info">
                <svg class="contact-icon" viewBox="0 0 24 24" fill="none">
                  <path
                    d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.69 14.9 16.08 14.82 16.43 14.93C17.55 15.3 18.75 15.5 20 15.5C20.55 15.5 21 15.95 21 16.5V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z"
                    fill="white"
                  />
                </svg>
                <span>0901 23 4567</span>
              </div>

              <div class="contact-info">
                <svg class="contact-icon" viewBox="0 0 24 24" fill="none">
                  <path
                    d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z"
                    fill="white"
                  />
                </svg>
                <span>tuyendung@doca.vn</span>
              </div>
            </div>
          </aside>
        </div>

        <!-- Similar Positions Section -->
        <section class="similar-positions">
          <div class="section-header-main">
            <h2>Vị trí tương đương</h2>
            <a href="#" class="view-all">Xem tất cả →</a>
          </div>

          <div class="positions-grid">
            <div class="position-card">
              <span class="position-badge">Full-time</span>
              <svg class="position-icon" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="24" r="24" fill="#FFF5E6" />
                <path
                  d="M24 16L18 20V28L24 32L30 28V20L24 16Z"
                  fill="#FA8100"
                />
              </svg>
              <h3 class="position-title">Chuyên viên Grooming</h3>
              <p class="position-location">📍 TP. Hồ Chí Minh</p>
              <p class="position-salary">12 - 18 TRIỆU</p>
              <a href="#" class="position-link">→</a>
            </div>

            <div class="position-card">
              <span class="position-badge">Full-time</span>
              <svg class="position-icon" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="24" r="24" fill="#FFE6E6" />
                <path
                  d="M24 16L30 20V28L24 32L18 28V20L24 16Z"
                  fill="#FA8100"
                />
              </svg>
              <h3 class="position-title">Cửa hàng trưởng</h3>
              <p class="position-location">📍 Hà Nội</p>
              <p class="position-salary">15 - 20 TRIỆU</p>
              <a href="#" class="position-link">→</a>
            </div>

            <div class="position-card">
              <span class="position-badge">Full-time</span>
              <svg class="position-icon" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="24" r="24" fill="#E6F4FF" />
                <path
                  d="M24 16L30 20V28L24 32L18 28V20L24 16Z"
                  fill="#FA8100"
                />
              </svg>
              <h3 class="position-title">Nhân viên Tư vấn</h3>
              <p class="position-location">📍 Đà Nẵng</p>
              <p class="position-salary">7 - 10 TRIỆU</p>
              <a href="#" class="position-link">→</a>
            </div>
          </div>
        </section>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
