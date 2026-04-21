<?php 
  session_start();
  // Giả sử có logic kiểm tra đăng nhập ở đây
  $idPet = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  $page_title = "Chi tiết thú cưng - DoCa";
  $page_css = "../assets/css/ChiTietThuCung.css";  
  
  // GỌI HEADER SẠCH (Y hệt trang ThuCungCuaToi)
  include '../includes/header-profile.php'; 
?>
    
<div class="app-container">
    <?php include '../includes/sidebar-profile.php'; ?>

    <div class="main-wrapper">
        <header class="top-nav">
          <nav class="top-menu">
            <a href="../index.php" class="menu-item">Trang chủ</a>
            <a href="CuaHangThuCung.php" class="menu-item">Cửa hàng</a>
            <a href="CuaHangDichVu.php" class="menu-item">Dịch vụ</a>
            <a href="SuKien.php" class="menu-item">Sự kiện</a>
            <a href="Blog.php" class="menu-item">Blog</a>
            <a href="LienHe.php" class="menu-item">Liên hệ</a>
          </nav>
          <div class="action-group">
            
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

        <main class="content-area">
            <div class="profile-container">
              
              <div class="breadcrumb">
                  <a href="ThuCungCuaToi.php" class="breadcrumb-link" style="text-decoration: none; color: #a17c45; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                      Quay lại danh sách
                  </a>
              </div>

              <div class="profile-header-card">
                  <div class="cover-image">
                      <button class="cover-action-btn">
                          <img src="../assets/icon/ChiTietThuCungProfile/Heart.svg" alt="" />
                      </button>
                      <button class="cover-action-btn share">
                          <img src="../assets/icon/ChiTietThuCungProfile/Upload.svg" alt="" />
                      </button>
                  </div>
                  
                  <div class="profile-main-info">
                      <div class="avatar-wrapper">
                          <img src="../assets/images/ChiTietThuCungProfile/1.png" alt="Golden Retriever" />
                      </div>
                      <div class="basic-info">
                          <div class="title-row">
                              <h1>Milo</h1>
                              <span class="gender-icon male">♂</span>
                          </div>
                          <p class="breed">Golden Retriever</p>
                      </div>
                      <div class="quick-actions">
                          <button class="btn btn-outline" onclick="window.location.href='CapNhatThuCungKhach.php?id=<?= $idPet ?>'">Cập nhật hồ sơ</button>
                          
                          <button class="btn btn-primary" onclick="window.location.href='DatLichChamsoc.php?pet_id=<?= $idPet ?>'">Đặt lịch chăm sóc</button>
                      </div>
                  </div>
              </div>

              <div class="content-grid">
                  
                  <div class="main-info-column">
                      <div class="info-card">
                          <div class="card-header">
                              <h2>Về thú cưng</h2>
                          </div>
                          <p class="description">
                              Milo là một chú chó Golden Retriever rất năng động và thân thiện. Cậu chàng thích chơi nhặt bóng và tắm biển. Milo rất thông minh, đã học được một số lệnh cơ bản như "Ngồi", "Nằm" và "Bắt tay". Cần chú ý chế độ ăn uống vì Milo hơi tham ăn và dễ tăng cân.
                          </p>
                          <div class="details-grid">
                              <div class="detail-item">
                                  <span class="label">Ngày sinh:</span>
                                  <span class="value">12/05/2021 (2 tuổi 4 tháng)</span>
                              </div>
                              <div class="detail-item">
                                  <span class="label">Màu lông:</span>
                                  <span class="value">Vàng đồng (Golden)</span>
                              </div>
                              <div class="detail-item">
                                  <span class="label">Vi mạch (Microchip):</span>
                                  <span class="value">981020000123456</span>
                              </div>
                              <div class="detail-item">
                                  <span class="label">Tính cách:</span>
                                  <span class="value">Thân thiện, Năng động, Quấn chủ</span>
                              </div>
                          </div>
                      </div>

                      <div class="info-card">
                          <div class="card-header">
                              <h2>Hồ sơ y tế gần đây</h2>
                              <a href="#" style="font-size: 14px; color: #ff9800; text-decoration: none; font-weight: 600;">Xem đầy đủ</a>
                          </div>
                          <p style="color: #64748b; font-size: 14px;">Chưa có dữ liệu y tế hiển thị.</p>
                      </div>
                  </div>

                  <aside class="sidebar-info-column">
                      
                      <div class="alert-box">
                          <div class="alert-header">
                              <img src="../assets/icon/ChiTietThuCungProfile/Alert.svg" alt="" />
                              <h3>Lưu ý quan trọng</h3>
                          </div>
                          <p>Milo sắp đến lịch tiêm phòng dại định kỳ hàng năm. Vui lòng đặt lịch trước ngày 20/11.</p>
                          <button class="btn btn-outline" style="width: 100%; border-color: #ff9800; color: #ff9800;">Lên lịch ngay</button>
                      </div>

                      <div class="traits-card">
                          <h3>Đặc điểm</h3>
                          
                          <div class="info-item">
                              <div class="info-icon-wrapper">
                                  <img src="../assets/icon/ChiTietThuCungProfile/Icon-2.svg" alt="" />
                              </div>
                              <div>
                                  <div class="info-title">Mức độ rụng lông: Trung bình</div>
                                  <div class="info-subtitle">(Cần chải lông 2-3 lần/tuần)</div>
                              </div>
                          </div>

                          <div class="info-item">
                              <div class="info-icon-wrapper">
                                  <img src="../assets/icon/ChiTietThuCungProfile/Icon-3.svg" alt="" />
                              </div>
                              <div>
                                  <div class="info-title">Mức độ năng động: Cao</div>
                                  <div class="info-subtitle">(Cần vận động tối thiểu 1h/ngày)</div>
                              </div>
                          </div>
                      </div>

                      <div class="stats-cards-vertical">
                          <div class="stat-card-small">
                              <img src="../assets/icon/ChiTietThuCungProfile/Icon.svg" alt="" />
                              <div class="stat-label">Cân nặng hiện tại</div>
                              <div class="stat-number">24.5 kg</div>
                              <div class="stat-change positive">
                                  <span style="color: #10b981; font-weight: 700; font-size: 12px;">+0.5kg</span> (So với tháng trước)
                              </div>
                          </div>

                          <div class="stat-card-small">
                              <img src="../assets/icon/ChiTietThuCungProfile/Icon-10.svg" alt="" />
                              <div class="stat-label">Điểm sức khỏe</div>
                              <div class="stat-number">95/100</div>
                              <div class="stat-change">Khỏe mạnh tuyệt vời</div>
                          </div>
                      </div>

                  </aside>

              </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>