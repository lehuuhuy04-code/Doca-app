<?php 
session_start();
require_once '../includes/db_connect.php'; 

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$idLichDat = $_GET['id'] ?? null;
if (!$idLichDat) {
    echo "<script>alert('Không tìm thấy mã lịch hẹn!'); window.location.href='LichChamSoc.php';</script>";
    exit();
}

$sql = "SELECT ld.*, 
               tc.tenThuCung, tc.anhThuCung, tc.giong, tc.ngaySinh, tc.canNang, tc.gioiTinh,
               bs.tenBacSi, bs.chuyenKhoa, bs.hinhAnh AS anhBacSi
        FROM lichdat ld
        JOIN thucungkhachhang tc ON ld.maThuCungKhach = tc.maThuCungKhach
        LEFT JOIN bacsi bs ON ld.maBacSi = bs.maBacSi
        WHERE ld.maLichDat = ? AND ld.maNguoiDung = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idLichDat, $_SESSION['maNguoiDung']]);
$lichHen = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lichHen) {
    echo "<script>alert('Lịch hẹn không tồn tại!'); window.location.href='LichChamSoc.php';</script>";
    exit();
}

// --- TÍNH NĂNG MỚI: TỰ ĐỘNG XẾP BÁC SĨ NẾU CHƯA CÓ ---
if (empty($lichHen['maBacSi'])) {
    // Tìm ngẫu nhiên 1 bác sĩ
    $randDoc = $pdo->query("SELECT * FROM bacsi ORDER BY RAND() LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if ($randDoc) {
        $maBS = $randDoc['maBacSi'];
        // Lưu thẳng vào Database
        $update = $pdo->prepare("UPDATE lichdat SET maBacSi = ? WHERE maLichDat = ?");
        $update->execute([$maBS, $idLichDat]);
        
        // Cập nhật lại mảng để hiển thị ngay lập tức
        $lichHen['maBacSi'] = $maBS;
        $lichHen['tenBacSi'] = $randDoc['tenBacSi'];
        $lichHen['chuyenKhoa'] = $randDoc['chuyenKhoa'];
        $lichHen['anhBacSi'] = $randDoc['hinhAnh'];
    }
}

$tuoi = "Chưa rõ";
if (!empty($lichHen['ngaySinh'])) {
    $diff = date_diff(date_create($lichHen['ngaySinh']), date_create('today'));
    $tuoi = $diff->y > 0 ? $diff->y . ' tuổi' : $diff->m . ' tháng';
}

$page_title = "Chi tiết mã lịch - " . $lichHen['maLichCode'];
$page_css = "../assets/css/MaLichHen.css";  
?>
    <div class="app-container">
      <?php include '../includes/header-profile.php'; ?> 
      
      <?php include '../includes/sidebar-profile.php'; ?>

      <main class="main-content">
        <header class="top-nav">
          <nav class="top-menu">
            <a href="../index.php" class="menu-item">Trang chủ</a>
            <a href="CuaHangThuCung.php" class="menu-item">Cửa hàng</a>
            <a href="DichVu.php" class="menu-item">Dịch vụ</a>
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
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="content-wrapper" style="padding: 32px; width: 100%; box-sizing: border-box;">
          <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div class="page-title-section">
              <h1 class="page-title" style="font-size: 24px; color: #1d150c; margin-bottom: 8px;">Mã lịch hẹn #<?= htmlspecialchars($lichHen['maLichCode']) ?></h1>              
            </div>
            <button class="back-button" onclick="history.back()" style="display: flex; align-items: center; gap: 8px; padding: 10px 16px; background: #1d150c; color: white; border-radius: 8px; border: none; cursor: pointer;">
              Quay lại
            </button>
          </div>

          <div class="content-grid" style="display: grid; grid-template-columns: 1fr 380px; gap: 24px; align-items: start;">
            <div class="left-column">
              <div class="card">
                <div class="appointment-info">
                  <div class="info-item">
                    <div class="info-label">Thời gian bắt đầu</div>
                    <div class="info-value"><?= date('H:i', strtotime($lichHen['gioHen'])) ?></div>
                  </div>
                  <div class="info-item">
                    <div class="info-label">Ngày thực hiện</div>
                    <div class="info-value"><?= date('d/m/Y', strtotime($lichHen['ngayHen'])) ?></div>
                  </div>
                  <div class="info-item">
                    <div class="info-label">Trạng thái</div>
                    <div class="status-badge" style="background: <?= ($lichHen['trangThai'] == 'Đã hủy') ? '#fee2e2' : '#e0f2fe' ?>; color: <?= ($lichHen['trangThai'] == 'Đã hủy') ? '#ef4444' : '#0284c7' ?>;">
                        <?= htmlspecialchars($lichHen['trangThai']) ?>
                    </div>
                  </div>
                  <div class="info-item">
                    <div class="info-label">Tổng tiền</div>
                    <div class="info-value" style="font-weight: bold; color: #ea580c;"><?= number_format($lichHen['tongTien'], 0, ',', '.') ?>đ</div>
                  </div>
                </div>
              </div>
              <!-- Service Details Card -->
              <div class="card service-card">
                <div class="service-header">
                  <svg
                    class="service-icon"
                    viewBox="0 0 24.02 28"
                    fill="#FA8100"
                  >
                    <path
                      d="M12.01 4.27778C10.8271 4.42361 9.65236 4.74363 8.48569 5.23785C7.31903 5.73206 6.27794 6.44097 5.36243 7.36458C4.44692 8.28819 3.7056 9.45486 3.13847 10.8646C2.57134 12.2743 2.28778 13.9676 2.28778 15.9444V16.9167H3.26C4.08639 16.9167 4.93708 16.8113 5.81208 16.6007C6.68708 16.39 7.50537 16.0741 8.26694 15.6528C8.46139 17.0463 8.90294 18.4763 9.5916 19.9427C10.2803 21.4091 11.0864 22.669 12.01 23.7222C12.9336 22.669 13.7397 21.4091 14.4284 19.9427C15.1171 18.4763 15.5586 17.0463 15.7531 15.6528C16.5146 16.0741 17.3329 16.39 18.2079 16.6007C19.0829 16.8113 19.9336 16.9167 20.76 16.9167H21.7322V15.9444C21.7322 13.9676 21.4487 12.2743 20.8815 10.8646C20.3144 9.45486 19.5731 8.28819 18.6576 7.36458C17.7421 6.44097 16.705 5.73206 15.5465 5.23785C14.3879 4.74363 13.2091 4.42361 12.01 4.27778ZM11.9614 6.27083C11.7831 8.96065 10.9851 10.9942 9.56729 12.3715C8.14947 13.7488 6.38731 14.5995 4.28083 14.9236C4.45907 12.1528 5.28141 10.0868 6.74785 8.72569C8.21428 7.36458 9.95213 6.5463 11.9614 6.27083ZM12.01 12.4444C12.2531 12.8009 12.5488 13.1696 12.8972 13.5503C13.2455 13.9311 13.5818 14.2593 13.9058 14.5347C13.8734 15.4583 13.6911 16.4225 13.359 17.4271C13.0268 18.4317 12.5771 19.412 12.01 20.3681C11.4429 19.412 10.9932 18.4317 10.661 17.4271C10.3289 16.4225 10.1466 15.4583 10.1142 14.5347C10.4382 14.2593 10.7785 13.9311 11.135 13.5503C11.4915 13.1696 11.7831 12.8009 12.01 12.4444ZM13.9058 6.70833C14.5054 6.90278 15.1292 7.18634 15.7774 7.55903C16.4255 7.93171 17.0291 8.43808 17.5881 9.07812C18.1472 9.71817 18.6252 10.5162 19.0222 11.4722C19.4191 12.4282 19.6581 13.5787 19.7392 14.9236C18.216 14.6968 16.8792 14.1904 15.7288 13.4045C14.5783 12.6186 13.6952 11.6181 13.0794 10.4028C13.2739 9.88426 13.44 9.31713 13.5777 8.70139C13.7154 8.08565 13.8248 7.4213 13.9058 6.70833Z"
                    />
                  </svg>
                  <h2 class="service-title">Dịch vụ: Tắm - Spa Toàn diện</h2>
                </div>
                <div class="service-content">
                  <div class="service-steps">
                    <div class="service-step">
                      <div class="step-number">1</div>
                      <div class="step-content">
                        <h3 class="step-title">Kiểm tra da và lông</h3>
                        <p class="step-description">
                          Phát hiện các vấn đề về ký sinh trùng hoặc viêm da.
                          Kết quả: Da khỏe mạnh, không có dấu hiệu viêm nhiễm.
                        </p>
                      </div>
                    </div>
                    <div class="service-step">
                      <div class="step-number">2</div>
                      <div class="step-content">
                        <h3 class="step-title">Gội sấy & Vệ sinh tai</h3>
                        <p class="step-description">
                          Sử dụng dầu gội dược liệu hữu cơ cao cấp. Làm sạch sâu
                          ống tai ngoài.
                        </p>
                      </div>
                    </div>
                    <div class="service-step">
                      <div class="step-number">3</div>
                      <div class="step-content">
                        <h3 class="step-title">Cắt tỉa tạo kiểu</h3>
                        <p class="step-description">
                          Tỉa lông theo phong cách Teddy Bear. Cắt mài móng an
                          toàn.
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="expert-note">
                    <div class="note-header">
                      <svg
                        class="note-icon"
                        viewBox="0 0 14.02 16"
                        fill="#1D160C"
                      >
                        <path
                          d="M3.33333 10.3333V12H9.16667V10.3333H3.33333ZM3.33333 13.6667V15.3333H12.5V13.6667H3.33333ZM3.33333 17V18.6667H12.5V17H3.33333ZM10.8333 5.33333V7.89583L15.4375 12.4792C15.5625 12.6042 15.7014 12.6944 15.8542 12.75C16.0069 12.8056 16.1597 12.8333 16.3125 12.8333C16.4792 12.8333 16.6389 12.8021 16.7917 12.7396C16.9444 12.6771 17.0833 12.5833 17.2083 12.4583L17.9792 11.6875C18.0903 11.5625 18.1771 11.4236 18.2396 11.2708C18.3021 11.1181 18.3333 10.9653 18.3333 10.8125C18.3333 10.6597 18.3056 10.5035 18.25 10.3437C18.1944 10.184 18.1042 10.0417 17.9792 9.91667L13.3958 5.33333H10.8333ZM12.0833 6.58333H12.875L15.3958 9.125L15.0208 9.52083L14.625 9.89583L12.0833 7.375V6.58333ZM15.0208 9.52083L14.625 9.89583L15.3958 9.125L15.0208 9.52083Z"
                          transform="scale(1, -1) translate(0, -16)"
                        />
                      </svg>
                      <h4 class="note-title">Ghi chú từ chuyên gia:</h4>
                    </div>
                    <p class="note-text">
                      "Bé rất ngoan trong suốt quá trình tắm. Tuy nhiên vùng
                      lông quanh mắt hơi bị ố, chủ nuôi nên vệ sinh mắt hàng
                      ngày bằng nước muối sinh lý chuyên dụng."
                    </p>
                  </div>
                </div>
              </div>

              <!-- Suggestions Card -->
              <div class="card suggestions-card">
                <div class="suggestions-header">
                  <svg
                    class="suggestions-icon"
                    viewBox="0 0 24.02 28"
                    fill="#FA8100"
                  >
                    <path
                      d="M12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 7.19444V9.13889H15.8989V7.19444H8.12111ZM8.36417 10.1111C7.24611 10.7755 6.35896 11.6667 5.70271 12.7847C5.04646 13.9028 4.71833 15.1181 4.71833 16.4306C4.71833 18.456 5.42725 20.1777 6.84507 21.5955C8.26289 23.0133 9.98454 23.7222 12.01 23.7222C14.0355 23.7222 15.7571 23.0133 17.1749 21.5955C18.5928 20.1777 19.3017 18.456 19.3017 16.4306C19.3017 15.1181 18.9735 13.9028 18.3173 12.7847C17.661 11.6667 16.7739 10.7755 15.6558 10.1111H8.36417ZM8.9475 12.0556H15.0725C15.8017 12.5741 16.3647 13.2141 16.7617 13.9757C17.1587 14.7373 17.3572 15.5556 17.3572 16.4306C17.3572 17.9213 16.8387 19.1852 15.8017 20.2222C14.7646 21.2593 13.5007 21.7778 12.01 21.7778C10.5193 21.7778 9.25537 21.2593 8.21833 20.2222C7.1813 19.1852 6.66278 17.9213 6.66278 16.4306C6.66278 15.5556 6.86127 14.7373 7.25826 13.9757C7.65525 13.2141 8.21833 12.5741 8.9475 12.0556Z"
                      transform="scale(1, -1) translate(0, -28)"
                    />
                  </svg>
                  <h2 class="suggestions-title">Gợi ý chăm sóc tiếp theo</h2>
                </div>
                <div class="suggestions-grid">
                  <div class="suggestion-card">
                    <div class="suggestion-header">
                      <h3 class="suggestion-title">Tiêm nhắc lại 5-trong-1</h3>
                      <span class="badge badge-upcoming">Sắp tới</span>
                    </div>
                    <p class="suggestion-description">
                      Dựa trên lịch sử tiêm chủng, bé cần được nhắc lại mũi đa
                      giá để duy trì miễn dịch.
                    </p>
                    <p class="suggestion-date">Dự kiến: 15/11/2023</p>
                  </div>
                  <div class="suggestion-card">
                    <div class="suggestion-header">
                      <h3 class="suggestion-title">Tẩy giun định kỳ</h3>
                      <span class="badge badge-recommended">Khuyên dùng</span>
                    </div>
                    <p class="suggestion-description">
                      Đã 3 tháng kể từ lần tẩy giun cuối. Nên thực hiện để bảo
                      vệ sức khỏe đường ruột.
                    </p>
                    <button class="suggestion-button">Đặt lịch ngay</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="right-column">
              <div class="card pet-info-card">
                <h2 class="card-title">Thông tin thú cưng</h2>
                <div class="pet-profile">
                  <div class="pet-avatar" style="background-image: url('../assets/images/pets/<?= $lichHen['anhThuCung'] ?? 'default.png' ?>'); background-size: cover; background-position: center;"></div>
                  <h3 class="pet-name"><?= htmlspecialchars($lichHen['tenThuCung']) ?></h3>
                  <p class="pet-breed"><?= htmlspecialchars($lichHen['giong'] ?? 'Chưa rõ giống') ?> • <?= $tuoi ?></p>
                  <div class="pet-tags">
                    <span class="tag tag-healthy">Của bạn</span>
                  </div>
                </div>
                <div class="pet-details">
                  <div class="detail-row">
                    <span class="detail-label">Cân nặng</span>
                    <span class="detail-value"><?= htmlspecialchars($lichHen['canNang'] ?? '--') ?> kg</span>
                  </div>
                  <div class="detail-row">
                    <span class="detail-label">Giới tính</span>
                    <span class="detail-value"><?= htmlspecialchars($lichHen['gioiTinh'] ?? '--') ?></span>
                  </div>
                </div>
              </div>

              <div class="card specialist-card">
                <h2 class="card-title">Chuyên viên phụ trách</h2>
                <div class="specialist-info">
                  <div class="specialist-avatar" style="background-image: url('../assets/images/doctors/<?= $lichHen['anhBacSi'] ?? 'default-doc.png' ?>'); background-size: cover; background-position: center;"></div>
                  <div class="specialist-details">
                    <h3 class="specialist-name">BS. <?= htmlspecialchars($lichHen['tenBacSi'] ?? 'Hệ thống tự xếp') ?></h3>
                    <p class="specialist-title"><?= htmlspecialchars($lichHen['chuyenKhoa'] ?? 'Bác sĩ thú y') ?></p>
                  </div>
                </div>
                <button class="message-button" onclick="alert('Đang mở khung chat với BS. <?= htmlspecialchars($lichHen['tenBacSi']) ?>...')">Gửi tin nhắn</button>
              </div>

              <div class="card actions-card">
                <div class="actions-grid">
                  <button class="action-button" onclick="showNote('<?= htmlspecialchars($lichHen['ghiChu']) ?>')">
                    <div class="action-icon">
                      <svg viewBox="0 0 20 24" fill="#1D160C">
                        <path d="M3.33333 10.3333V12H9.16667V10.3333H3.33333ZM3.33333 13.6667V15.3333H12.5V13.6667H3.33333ZM3.33333 17V18.6667H12.5V17H3.33333ZM10.8333 5.33333V7.89583L15.4375 12.4792C15.5625 12.6042 15.7014 12.6944 15.8542 12.75C16.0069 12.8056 16.1597 12.8333 16.3125 12.8333C16.4792 12.8333 16.6389 12.8021 16.7917 12.7396C16.9444 12.6771 17.0833 12.5833 17.2083 12.4583L17.9792 11.6875C18.0903 11.5625 18.1771 11.4236 18.2396 11.2708C18.3021 11.1181 18.3333 10.9653 18.3333 10.8125C18.3333 10.6597 18.3056 10.5035 18.25 10.3437C18.1944 10.184 18.1042 10.0417 17.9792 9.91667L13.3958 5.33333H10.8333ZM12.0833 6.58333H12.875L15.3958 9.125L15.0208 9.52083L14.625 9.89583L12.0833 7.375V6.58333ZM15.0208 9.52083L14.625 9.89583L15.3958 9.125L15.0208 9.52083Z" />
                      </svg>
                    </div>
                    <span>Ghi chú</span>
                  </button>
                  
                  <button class="action-button" onclick="reviewService('<?= $lichHen['trangThai'] ?>')">
                    <div class="action-icon">
                      <svg viewBox="0 0 20 24" fill="#1D160C">
                        <path d="M7.375 7.97917L10 9.5625L12.625 7.95833L11.9375 10.9583L14.25 12.9583L11.2083 13.2292L10 16.0625L8.79167 13.25L5.75 12.9792L8.0625 10.9583L7.375 7.97917ZM4.85417 4.5L6.20833 10.3542L1.66667 14.2917L7.66667 14.8125L10 20.3333L12.3333 14.8125L18.3333 14.2917L13.7917 10.3542L15.1458 4.5L10 7.60417L4.85417 4.5Z" />
                      </svg>
                    </div>
                    <span>Đánh giá</span>
                  </button>

                  <button class="action-button" onclick="showInvoice('<?= $lichHen['maLichCode'] ?>', '<?= number_format($lichHen['tongTien'], 0, ',', '.') ?>')">
                    <div class="action-icon">
                      <svg viewBox="0 0 20 24" fill="#1D160C">
                        <path d="M10 8.66667L5.83333 12.8333L7 14.0417L9.16667 11.875V18.6667H10.8333V11.875L13 14.0417L14.1667 12.8333L10 8.66667ZM5 5.33333C4.54167 5.33333 4.14931 5.49653 3.82292 5.82292C3.49653 6.14931 3.33333 6.54167 3.33333 7V9.5H5V7H15V9.5H16.6667V7C16.6667 6.54167 16.5035 6.14931 16.1771 5.82292C15.8507 5.49653 15.4583 5.33333 15 5.33333H5Z" />
                      </svg>
                    </div>
                    <span>Hóa đơn</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
    <script>
    // 1. Xử lý nút Ghi chú
    function showNote(noteText) {
        if (!noteText || noteText.trim() === '') {
            alert('Bạn chưa để lại ghi chú nào cho đơn này.');
        } else {
            alert('Ghi chú của bạn:\n\n' + noteText);
        }
    }

    // 2. Xử lý nút Đánh giá (Tính năng UX an toàn: Không cho đánh giá nếu chưa khám)
    function reviewService(status) {
        if (status === 'Đã hoàn thành') {
            // Mở khung nhập đánh giá
            let review = prompt("Cảm ơn bạn đã sử dụng dịch vụ! Vui lòng nhập đánh giá của bạn (1-5 sao hoặc nhận xét):");
            if (review) {
                alert("Đánh giá '" + review + "' của bạn đã được ghi nhận!");
                // (Sau này em có thể chuyển hướng bằng: window.location.href = 'DanhGia.php')
            }
        } else if (status === 'Đã hủy') {
            alert("Lịch hẹn này đã bị hủy. Không thể đánh giá!");
        } else {
            alert("Bạn chỉ có thể đánh giá SAU KHI dịch vụ đã hoàn thành nhé!");
        }
    }

    // 3. Xử lý nút Hóa đơn
    function showInvoice(maCode, tongTien) {
        alert("HÓA ĐƠN ĐIỆN TỬ\n--------------------------\nMã đơn: " + maCode + "\nTổng thanh toán: " + tongTien + " VNĐ\n\n(Hệ thống đang xuất file PDF...)");
    }
</script>
  </body>

</html>
