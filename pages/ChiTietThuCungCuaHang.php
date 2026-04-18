<?php 
  $page_title = "DoCa - Trang chủ";
  $page_css = "../assets/css/ChiTietThuCungCuaHang.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Main Content -->
    <main class="main-content">
      <!-- Breadcrumb -->
      <nav class="breadcrumb">
        <a href="#">Trang chủ</a>
        <span>/</span>
        <a href="#">Cửa hàng</a>
        <span>/</span>
        <span class="current">Golden Retriever Thuần Chủng (Premium Line)</span>
      </nav>

      <!-- Product Section -->
      <section class="product-section">
        <!-- Product Gallery -->
        <div class="product-gallery">
          <div class="main-image">
            <img
              src="../assets/icon/ChiTietThuCung/5.png"
              alt="Golden Retriever Puppy"
            />
          </div>
          <div class="thumbnail-list">
            <div class="thumbnail active">
              <img
                src="../assets/icon/ChiTietThuCung/3.png"
                alt="Thumbnail 1"
              />
            </div>
            <div class="thumbnail">
              <img
                src="../assets/icon/ChiTietThuCung/2.png"
                alt="Thumbnail 2"
              />
            </div>
            <div class="thumbnail">
              <img
                src="../assets/icon/ChiTietThuCung/1.png"
                alt="Thumbnail 3"
              />
            </div>
            <div class="thumbnail more">
              <img
                src="../assets/icon/ChiTietThuCung/4.png"
                alt="Thumbnail 4"
              />
              <div class="overlay">+5</div>
            </div>
          </div>
        </div>

        <!-- Product Info -->
        <div class="product-info">
          <div class="product-header">
            <h1 class="product-title">
              Golden Retriever Thuần<br />Chủng (Premium Line)
            </h1>
            <p class="product-sku">Mã định danh: <span>GR-2024-089</span></p>
          </div>

          <div class="product-rating">
            <div class="stars">
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star half">★</span>
            </div>
            <span class="rating-count">4.8 (127 đánh giá)</span>
          </div>

          <div class="product-price">
            <span class="current-price">25.000.000₫</span>
            <span class="original-price">28.500.000₫</span>
            <p class="savings">Tiết kiệm 3.500.000₫ (Ưu đãi tháng này)</p>
          </div>

          <div class="product-actions">
            <button class="btn-buy">
              <img src="../assets/icon/ChiTietThuCung/Icon-5.svg" alt="">
              Mua ngay
            </button>
            <button class="btn-cart">
              <img src="../assets/icon/Header/Basket.svg" alt="">
              Giỏ hàng
            </button>
          </div>          

          <!-- Additional Info -->
          <div class="additional-info">
            <div class="warranty-info">
          <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
            <path
              d="M9.125 9.04167L13.8333 13.75L12.6458 14.9375L9.125 11.4167L7.375 13.1667L6.1875 11.9792L9.125 9.04167ZM10 3.66667C8.06944 4.15278 6.47569 5.26042 5.21875 6.98958C3.96181 8.71875 3.33333 10.6389 3.33333 12.75V17.8333L10 20.3333L16.6667 17.8333V12.75C16.6667 10.6389 16.0382 8.71875 14.7813 6.98958C13.5243 5.26042 11.9306 4.15278 10 3.66667ZM10 5.41667C11.4444 5.875 12.6389 6.79167 13.5833 8.16667C14.5278 9.54167 15 11.0694 15 12.75V16.6875L10 18.5625L5 16.6875V12.75C5 11.0694 5.47222 9.54167 6.41667 8.16667C7.36111 6.79167 8.55556 5.875 10 5.41667Z"
              fill="#1193D4"
            />
          </svg>
          <div class="warranty-text">
            <h3>Bảo hành sức khỏe 365 ngày</h3>
            <p>
              Cam kết thuần chủng 100%, bảo hành 2 bệnh nguy hiểm (Care, Parvo)
              và lỗi di truyền.
            </p>
          </div>
        </div>

        <div class="document-actions">
          <button class="btn-download">
            <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
              <path
                d="M7.5 11.5833H8.33333V13.25H9.16667C9.40278 13.25 9.6007 13.3299 9.76042 13.4896C9.92014 13.6493 10 13.8472 10 14.0833V14.9167C10 15.1528 9.92014 15.3507 9.76042 15.5104C9.6007 15.6701 9.40278 15.75 9.16667 15.75H7.5V11.5833ZM8.33333 14.0833V14.9167H9.16667V14.0833H8.33333ZM10.8333 11.5833H12.5C12.7361 11.5833 12.934 11.6632 13.0938 11.8229C13.2535 11.9826 13.3333 12.1806 13.3333 12.4167V14.9167C13.3333 15.1528 13.2535 15.3507 13.0938 15.5104C12.934 15.6701 12.7361 15.75 12.5 15.75H10.8333V11.5833ZM11.6667 12.4167V14.9167H12.5V12.4167H11.6667ZM14.1667 11.5833H15V13.25H15.8333V14.0833H15V14.9167H15.8333V15.75H14.1667V11.5833ZM6.66667 7C6.20833 7 5.81597 7.16319 5.48958 7.48958C5.16319 7.81597 5 8.20833 5 8.66667V18.6667C5 19.125 5.16319 19.5174 5.48958 19.8438C5.81597 20.1701 6.20833 20.3333 6.66667 20.3333H16.6667C17.125 20.3333 17.5174 20.1701 17.8438 19.8438C18.1701 19.5174 18.3333 19.125 18.3333 18.6667V8.66667C18.3333 8.20833 18.1701 7.81597 17.8438 7.48958C17.5174 7.16319 17.125 7 16.6667 7H6.66667ZM6.66667 8.66667H16.6667V18.6667H6.66667V8.66667ZM3.33333 3.66667C2.875 3.66667 2.48264 3.82986 2.15625 4.15625C1.82986 4.48264 1.66667 4.875 1.66667 5.33333V17H3.33333V5.33333H15V3.66667H3.33333Z"
                fill="#475569"
              />
            </svg>
            Tải hồ sơ PDF
          </button>
          <button class="btn-share">
            <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
              <path
                d="M14.1667 3.66667C13.4722 3.66667 12.8819 3.90972 12.3958 4.39583C11.9097 4.88194 11.6667 5.47222 11.6667 6.16667C11.6667 6.25 11.6875 6.44444 11.7292 6.75L5.875 10.1667C5.65278 9.95833 5.39583 9.79514 5.10417 9.67708C4.8125 9.55903 4.5 9.5 4.16667 9.5C3.47222 9.5 2.88194 9.74306 2.39583 10.2292C1.90972 10.7153 1.66667 11.3056 1.66667 12C1.66667 12.6944 1.90972 13.2847 2.39583 13.7708C2.88194 14.2569 3.47222 14.5 4.16667 14.5C4.5 14.5 4.8125 14.441 5.10417 14.3229C5.39583 14.2049 5.65278 14.0417 5.875 13.8333L11.7292 17.25C11.7014 17.3472 11.684 17.441 11.6771 17.5313C11.6701 17.6215 11.6667 17.7222 11.6667 17.8333C11.6667 18.5278 11.9097 19.1181 12.3958 19.6042C12.8819 20.0903 13.4722 20.3333 14.1667 20.3333C14.8611 20.3333 15.4514 20.0903 15.9375 19.6042C16.4236 19.1181 16.6667 18.5278 16.6667 17.8333C16.6667 17.1389 16.4236 16.5486 15.9375 16.0625C15.4514 15.5764 14.8611 15.3333 14.1667 15.3333C13.8333 15.3333 13.5208 15.3924 13.2292 15.5104C12.9375 15.6285 12.6806 15.7917 12.4583 16L6.60417 12.5833C6.63194 12.4861 6.64931 12.3924 6.65625 12.3021C6.66319 12.2118 6.66667 12.1111 6.66667 12C6.66667 11.8889 6.66319 11.7882 6.65625 11.6979C6.64931 11.6076 6.63194 11.5139 6.60417 11.4167L12.4583 8C12.6806 8.20833 12.9375 8.37153 13.2292 8.48958C13.5208 8.60764 13.8333 8.66667 14.1667 8.66667C14.8611 8.66667 15.4514 8.42361 15.9375 7.9375C16.4236 7.45139 16.6667 6.86111 16.6667 6.16667C16.6667 5.47222 16.4236 4.88194 15.9375 4.39583C15.4514 3.90972 14.8611 3.66667 14.1667 3.66667Z"
                fill="#475569"
              />
            </svg>
            Chia sẻ
          </button>
        </div>
        </div>
      </section>

      <!-- Pet Information -->
      <div class="pet-info-section">
        <div class="info-cards">
          <div class="info-card">
            <div class="info-icon">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
                <path
                  d="M3.33333 3.66667C3.09722 3.66667 2.89931 3.74653 2.73958 3.90625C2.57986 4.06597 2.5 4.26389 2.5 4.5V8.66667C2.5 9.125 2.66319 9.51736 2.98958 9.84375C3.31597 10.1701 3.70833 10.3333 4.16667 10.3333V13.6667C4.16667 14.125 4.32986 14.5174 4.65625 14.8438C4.98264 15.1701 5.375 15.3333 5.83333 15.3333H9.16667V16.5417C8.91667 16.7083 8.71528 16.9097 8.5625 17.1458C8.40972 17.3819 8.33333 17.6667 8.33333 18C8.33333 18.2083 8.375 18.4132 8.45833 18.6146C8.54167 18.816 8.66667 19 8.83333 19.1667L10 20.3333L11.1667 19.1667C11.3333 19 11.4583 18.816 11.5417 18.6146C11.625 18.4132 11.6667 18.2083 11.6667 18C11.6667 17.6667 11.5903 17.3819 11.4375 17.1458C11.2847 16.9097 11.0833 16.7083 10.8333 16.5417V15.3333H14.1667C14.625 15.3333 15.0174 15.1701 15.3438 14.8438C15.6701 14.5174 15.8333 14.125 15.8333 13.6667V10.3333C16.2917 10.3333 16.684 10.1701 17.0104 9.84375C17.3368 9.51736 17.5 9.125 17.5 8.66667V4.5C17.5 4.26389 17.4201 4.06597 17.2604 3.90625C17.1007 3.74653 16.9028 3.66667 16.6667 3.66667H3.33333ZM5.83333 10.3333H14.1667V13.6667H5.83333V10.3333ZM4.16667 5.33333H15.8333V8.66667H4.16667V5.33333Z"
                  fill="#ff9800"
                />
              </svg>
            </div>
            <div class="info-content">
              <p class="info-label">Ngày sinh</p>
              <p class="info-value">15/10/2023</p>
            </div>
          </div>

          <div class="info-card">
            <div class="info-icon">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
                <path
                  d="M5.83333 3.66667V11.2917C5.125 11.4861 4.53125 11.875 4.05208 12.4583C3.57292 13.0417 3.33333 13.7222 3.33333 14.5V20.3333H5V14.5H5.83333V20.3333H7.5V14.5H8.33333V20.3333H10V14.5C10 13.7222 9.76042 13.0417 9.28125 12.4583C8.80208 11.875 8.20833 11.4861 7.5 11.2917V3.66667H5.83333ZM14.1667 3.66667V10.3333H11.6667V16.1667C11.6667 17.3194 12.0729 18.3021 12.8854 19.1146C13.6979 19.9271 14.6806 20.3333 15.8333 20.3333V3.66667H14.1667Z"
                  fill="#ff9800"
                />
              </svg>
            </div>
            <div class="info-content">
              <p class="info-label">Cân nặng</p>
              <p class="info-value">8.5 kg</p>
            </div>
          </div>

          <div class="info-card">
            <div class="info-icon">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
                <path
                  d="M4.16667 4.5V18.6667H11.6667L12 17H16.6667V8.66667H10.8333L10.5 10.3333H5.83333V4.5H4.16667ZM12.2083 10.3333H15V15.3333H10.625L10.2917 17H5.83333V12H11.875L12.2083 10.3333Z"
                  fill="#ff9800"
                />
              </svg>
            </div>
            <div class="info-content">
              <p class="info-label">Nguồn gốc</p>
              <p class="info-value">Thái Lan (VKA)</p>
            </div>
          </div>

          <div class="info-card">
            <div class="info-icon">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none">
                <path
                  d="M9 4.25L7.9125 5.225C6.65 6.3625 5.60625 7.34375 4.78125 8.16875C3.95625 8.99375 3.3 9.73437 2.8125 10.3906C2.325 11.0469 1.98437 11.65 1.79062 12.2C1.59687 12.75 1.5 13.3125 1.5 13.8875C1.5 15.0625 1.89375 16.0437 2.68125 16.8313C3.46875 17.6188 4.45 18.0125 5.625 18.0125C6.275 18.0125 6.89375 17.875 7.48125 17.6C8.06875 17.325 8.575 16.9375 9 16.4375C9.425 16.9375 9.93125 17.325 10.5188 17.6C11.1063 17.875 11.725 18.0125 12.375 18.0125C13.55 18.0125 14.5313 17.6188 15.3188 16.8313C16.1063 16.0437 16.5 15.0625 16.5 13.8875C16.5 13.3125 16.4031 12.75 16.2094 12.2C16.0156 11.65 15.675 11.0469 15.1875 10.3906C14.7 9.73437 14.0438 8.99375 13.2188 8.16875C12.3938 7.34375 11.35 6.3625 10.0875 5.225L9 4.25Z"
                  fill="#ff9800"
                />
              </svg>
            </div>
            <div class="info-content">
              <p class="info-label">Tính cách</p>
              <p class="info-value">Năng động, Hiền</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Product Details Tabs -->
      <section class="product-details">
        <div class="tabs">
          <button class="tab active">Thông tin chi tiết</button>

        </div>

        <div class="tab-content">
          <h3>Mô tả</h3>
          <p>
            Golden Retriever là giống chó có nguồn gốc từ Scotland, nổi tiếng
            với bộ lông vàng óng ánh và tính cách thân thiện. Chúng rất thông
            minh, dễ huấn luyện và là người bạn tuyệt vời cho gia đình.
          </p>

          <h4>Đặc điểm nổi bật:</h4>
          <ul>
            <li>Giống chó thuần chủng, có giấy tờ VKA đầy đủ</li>
            <li>Tính cách hiền lành, thân thiện với trẻ em</li>
            <li>Dễ huấn luyện, thông minh</li>
            <li>Sức khỏe tốt, đã tiêm phòng đầy đủ</li>
            <li>Bảo hành sức khỏe 30 ngày</li>
          </ul>

          <h4>Bảng giá tiêm phòng:</h4>
          <table class="info-table">
            <thead>
              <tr>
                <th>Ngày tiêm</th>
                <th>Vaccine</th>
                <th>Ghi chú</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>15/10/2024</td>
                <td>Nobivac 5 in 1</td>
                <td>Mũi đầu</td>
              </tr>
              <tr>
                <td>05/11/2024</td>
                <td>Nobivac 5 in 1</td>
                <td>Mũi 2</td>
              </tr>
              <tr>
                <td>25/11/2024</td>
                <td>Nobivac Rabies</td>
                <td>Dại</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Related Products -->
      <section class="related-products">
        <h2 class="section-title">Thú cưng tương tự</h2>

        <div class="products-grid">
          <div class="product-card">
            <div class="product-image">
              <img
                src="../assets/icon/ChiTietThuCung/9.png"
                alt="Golden Retriever"
              />
              <span class="badge">HOT</span>
            </div>
            <div class="product-card-info">
              <span class="product-category">Golden Retriever</span>
              <h3 class="product-name">Labrador Vàng Chuẩn</h3>
              <div class="product-price-tag">
                <span class="price">28.000.000₫</span>
              </div>
            </div>
          </div>

          <div class="product-card">
            <div class="product-image">
              <img
                src="../assets/icon/ChiTietThuCung/8.png"
                alt="Chihuahua"
              />
            </div>
            <div class="product-card-info">
              <span class="product-category">Chihuahua</span>
              <h3 class="product-name">Chó Poodle Nâu</h3>
              <div class="product-price-tag">
                <span class="price">12.000.000₫</span>
              </div>
            </div>
          </div>

          <div class="product-card">
            <div class="product-image">
              <img
                src="../assets/icon/ChiTietThuCung/7.png"
                alt="Husky"
              />
            </div>
            <div class="product-card-info">
              <span class="product-category">Husky</span>
              <h3 class="product-name">Husky Xanh Con Mắt Xanh</h3>
              <div class="product-price-tag">
                <span class="price">18.500.000₫</span>
              </div>
            </div>
          </div>

          <div class="product-card">
            <div class="product-image">
              <img
                src="../assets/icon/ChiTietThuCung/6.png"
                alt="Pomeranian"
              />
            </div>
            <div class="product-card-info">
              <span class="product-category">Corgi</span>
              <h3 class="product-name">Shiba Inu Nhật Bản</h3>
              <div class="product-price-tag">
                <span class="price">22.000.000₫</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Reviews Section -->
      <section class="reviews-section">
        <div class="reviews-header">
          <h2>Đánh giá & Nhận xét</h2>
          <button class="btn-review">Viết đánh giá</button>
        </div>

        <div class="reviews-summary">
          <div class="rating-overview">
            <div class="rating-score">4.9</div>
            <div class="rating-stars">
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star half">★</span>
            </div>
            <p class="rating-text">Dựa trên 127 đánh giá</p>
          </div>

          <div class="rating-breakdown">
            <div class="rating-bar-item">
              <span class="rating-label">5 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 85%"></div>
              </div>
              <span class="rating-percent">85%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">4 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 10%"></div>
              </div>
              <span class="rating-percent">10%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">3 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 3%"></div>
              </div>
              <span class="rating-percent">3%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">2 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 1%"></div>
              </div>
              <span class="rating-percent">1%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">1 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 1%"></div>
              </div>
              <span class="rating-percent">1%</span>
            </div>
          </div>
        </div>

        <div class="reviews-list">
          <div class="review-item">
            <div class="review-header">
              <div class="reviewer-avatar">
                <img src="https://i.pravatar.cc/60?img=1" alt="Reviewer" />
              </div>
              <div class="reviewer-info">
                <h4 class="reviewer-name">Lê Minh Tân</h4>
                <div class="review-meta">
                  <div class="review-stars">
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                  </div>
                  <span class="review-date">2 tuần trước</span>
                </div>
              </div>
            </div>
            <div class="review-content">
              <p class="review-text">
                Bé cún rất đáng yêu, tính tình dễ thương. Shop tư vấn rất nhiệt
                tình, hỗ trợ chu đáo. Giấy tờ đầy đủ, rõ ràng. Sẽ giới thiệu cho
                bạn bè.
              </p>
              <div class="review-images">
                <img
                  src="https://images.unsplash.com/photo-1633722715463-d30f4f325e24?w=150&h=150&fit=crop"
                  alt="Review image 1"
                />
                <img
                  src="https://images.unsplash.com/photo-1625316708582-7c38734be31d?w=150&h=150&fit=crop"
                  alt="Review image 2"
                />
              </div>
            </div>
            <div class="review-footer">
              <button class="review-helpful">Hữu ích (24)</button>
            </div>
          </div>

          <div class="review-item">
            <div class="review-header">
              <div class="reviewer-avatar">
                <img src="https://i.pravatar.cc/60?img=5" alt="Reviewer" />
              </div>
              <div class="reviewer-info">
                <h4 class="reviewer-name">Nguyễn Thúy Uyên</h4>
                <div class="review-meta">
                  <div class="review-stars">
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                  </div>
                  <span class="review-date">3 tuần trước</span>
                </div>
              </div>
            </div>
            <div class="review-content">
              <p class="review-text">
                Chó khỏe mạnh, đúng như mô tả. Đã về nhà được 2 tuần, ăn uống
                tốt, chơi vui vẻ. Cảm ơn DoCa đã tư vấn nhiệt tình.
              </p>
            </div>
            <div class="review-footer">
              <button class="review-helpful">Hữu ích (18)</button>
            </div>
          </div>
        </div>

        <button class="btn-load-more">Xem thêm 125 đánh giá khác</button>
      </section>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
