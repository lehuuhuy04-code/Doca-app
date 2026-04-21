<?php 

  require_once '../includes/check_login_user.php'; 
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  $page_title = "Đặt lịch chăm sóc";
  $page_css = "../assets/css/DatLichChamsoc.css";  

  require_once '../includes/db_connect.php'; // Đường dẫn file kết nối của em

  // 1. Kiểm tra đăng nhập
  if (!isset($_SESSION['maNguoiDung'])) {
      header("Location: ../Login.php");
      exit();
  }
  $idUser = $_SESSION['maNguoiDung'];

  // 2. Lấy danh sách thú cưng của khách
  $stmtPets = $pdo->prepare("SELECT maThuCungKhach, tenThuCung, anhThuCung FROM thucungkhachhang WHERE maNguoiDung = ?");
  $stmtPets->execute([$idUser]);
  $listPets = $stmtPets->fetchAll(PDO::FETCH_ASSOC);

  // 3. Lấy danh sách dịch vụ
  $listServices = $pdo->query("SELECT * FROM dichvu WHERE trangThai = 1")->fetchAll(PDO::FETCH_ASSOC);

  // 4. Lấy danh sách bác sĩ
  $listDoctors = $pdo->query("SELECT * FROM bacsi")->fetchAll(PDO::FETCH_ASSOC);

  if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_booking'])) {
    $maThuCung = $_POST['selected_pet_id'];
    $maDichVu = $_POST['selected_service_id'];
    $maBacSi = !empty($_POST['selected_doctor_id']) ? $_POST['selected_doctor_id'] : null;
    $ngayHen = $_POST['booking_date'];
    $gioHen = $_POST['booking_time'];
    $ghiChu = $_POST['booking_note'];

    // --- HỆ THỐNG KIỂM TRA TRÙNG LỊCH (VALIDATION) ---

    // 1. Kiểm tra thú cưng bận (Bé này đã có lịch ở giờ này chưa?)
    $checkPet = $pdo->prepare("SELECT COUNT(*) FROM lichdat WHERE maThuCungKhach = ? AND ngayHen = ? AND gioHen = ? AND trangThai != 'Đã hủy'");
    $checkPet->execute([$maThuCung, $ngayHen, $gioHen]);
    if ($checkPet->fetchColumn() > 0) {
        echo "<script>alert('LỖI: Thú cưng này đã có lịch hẹn vào đúng khung giờ bạn chọn. Vui lòng chọn giờ khác!'); history.back();</script>";
        exit(); // Dừng toàn bộ hệ thống, không cho chạy lệnh INSERT bên dưới
    }

    // 2. Kiểm tra bác sĩ bận (Bác sĩ này có đang kẹt khách khác không?)
    if ($maBacSi) {
        $checkBS = $pdo->prepare("SELECT COUNT(*) FROM lichdat WHERE maBacSi = ? AND ngayHen = ? AND gioHen = ? AND trangThai != 'Đã hủy'");
        $checkBS->execute([$maBacSi, $ngayHen, $gioHen]);
        if ($checkBS->fetchColumn() > 0) {
            echo "<script>alert('LỖI: Bác sĩ bạn chọn đã kín lịch vào giờ này. Vui lòng chọn bác sĩ hoặc khung giờ khác!'); history.back();</script>";
            exit(); // Dừng hệ thống
        }
    }

    // --- NẾU KHÔNG TRÙNG LỊCH, TIẾN HÀNH LƯU DATABASE ---
    $stmtPrice = $pdo->prepare("SELECT giaNiemYet FROM dichvu WHERE maDichVu = ?");
    $stmtPrice->execute([$maDichVu]);
    $price = $stmtPrice->fetchColumn();

    $maCode = 'LICH' . strtoupper(substr(md5(uniqid()), 0, 6));
    
    $sql = "INSERT INTO lichdat (maLichCode, maNguoiDung, maThuCungKhach, maBacSi, ngayHen, gioHen, tamTinh, phiDichVu, tongTien, trangThaiThanhToan, trangThai, ghiChu) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, 'Chưa thanh toán', 'Chờ xác nhận', ?)";
    $stmtIns = $pdo->prepare($sql);
    
    if ($stmtIns->execute([$maCode, $idUser, $maThuCung, $maBacSi, $ngayHen, $gioHen, $price, $price, $ghiChu])) {
        echo "<script>alert('Đặt lịch thành công!'); window.location.href='LichChamSoc.php';</script>";
    }
}
    
?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header-profile.php'; ?> 
      
    <!-- Sidebar -->
    <?php include '../includes/sidebar-profile.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Header -->
      <header class="top-nav">
          <nav class="top-menu">
            <a href="#" class="menu-item">Trang chủ</a>
            <a href="#" class="menu-item">Cửa hàng</a>
            <a href="#" class="menu-item">Dịch vụ</a>
            <a href="#" class="menu-item">Sự kiện</a>
            <a href="#" class="menu-item">Blog</a>
            <a href="#" class="menu-item">Liên hệ</a>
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
              <div class="avatar-small"><?= mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") ?></div>
              <svg class="dropdown-arrow" viewBox="0 0 12 24" fill="none">
                <path
                  d="M10.157 12.711L4.5 18.368L3.086 16.954L8.036 12.004L3.086 7.054L4.5 5.64L10.157 11.297C10.3445 11.4845 10.4498 11.7388 10.4498 12.004C10.4498 12.2692 10.3445 12.5235 10.157 12.711Z"
                  fill="black"
                />
              </svg>
            </div>
          </div>
        </header>

        <form method="POST" action="">
          <input type="hidden" name="selected_pet_id" id="input_pet_id" required>
          <input type="hidden" name="selected_service_id" id="input_service_id" required>
          <input type="hidden" name="selected_doctor_id" id="input_doctor_id">
          <input type="hidden" name="booking_date" id="input_date" required>
          <input type="hidden" name="booking_time" id="input_time" required>
      <!-- Booking Content -->
      <div class="booking-wrapper">
        <div class="booking-content">          

          <!-- Step 1: Choose Pet -->
          <section class="booking-section">
            <div class="section-header">
              <span class="section-number">1</span>
              <h3 class="section-title">Chọn thú cưng của bạn</h3>
            </div>

            <div class="pet-grid">
              <?php foreach($listPets as $index => $pet): ?>
              <?php 
                  // Mặc định chọn bé đầu tiên
                  $isSelected = ($index == 0) ? 'selected' : ''; 
                  // Xử lý ảnh
                  $anhDaiDien = !empty($pet['anhThuCung']) ? '../assets/images/pets/' . $pet['anhThuCung'] : '../assets/images/default-pet.png';
                  $giong = $pet['giong'] ?? 'Chưa rõ';
                  // Tính tuổi nếu CSDL của em có cột ngaySinh (nếu không có thì ẩn đi)
                  $tuoi = "Không rõ tuổi";
                  if (!empty($pet['ngaySinh'])) {
                      $diff = date_diff(date_create($pet['ngaySinh']), date_create('today'));
                      $tuoi = $diff->y > 0 ? $diff->y . ' tuổi' : $diff->m . ' tháng';
                  }
              ?>
              <div class="pet-card <?= $isSelected ?>" onclick="selectPet(this, '<?= $pet['maThuCungKhach'] ?>', '<?= htmlspecialchars($pet['tenThuCung']) ?>', '<?= $anhDaiDien ?>')">
                <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #eee;">
                  <img src="<?= $anhDaiDien ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover" />
                </div>
                <div class="pet-info">
                  <h4 class="pet-name"><?= htmlspecialchars($pet['tenThuCung']) ?></h4>
                  <p class="pet-details"><?= htmlspecialchars($giong) ?> • <?= $tuoi ?></p>
                </div>
              </div>
              <?php endforeach; ?>

              
            </div>
          </section>

          <!-- Step 2: Choose Service -->
          <section class="booking-section">
            <div class="section-header">
              <span class="section-number">2</span>
              <h3 class="section-title">Chọn loại chăm sóc</h3>
            </div>

            <div class="service-grid" style="display: flex; flex-direction: column; gap: 15px;">
              <?php foreach($listServices as $index => $sv): ?>
              <?php 
                  // Mặc định chọn dịch vụ đầu tiên
                  $isSelected = ($index == 0) ? 'selected' : ''; 
                  $giaTien = number_format($sv['giaNiemYet'], 0, ',', '.') . 'đ';
              ?>
              <div class="service-card <?= $isSelected ?>" onclick="selectService(this, '<?= $sv['maDichVu'] ?>', '<?= htmlspecialchars($sv['tenDichVu']) ?>', '<?= $giaTien ?>')">
                
                <div class="service-info">
                  <h4 class="service-name"><?= htmlspecialchars($sv['tenDichVu']) ?></h4>
                  <p class="service-description"><?= htmlspecialchars($sv['moTa'] ?? 'Dịch vụ chất lượng cao') ?></p>
                </div>
                <div class="service-price"><?= $giaTien ?></div>
                
                <button type="button" class="remove-service-btn">
                  <svg viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px;">
                    <circle cx="10" cy="10" r="10" fill="<?= ($isSelected == 'selected') ? '#FF9800' : '#E2E8F0' ?>" />
                    <path d="M6 10l3 3 6-6" stroke="white" stroke-width="2" stroke-linecap="round" />
                  </svg>
                </button>
              </div>
              <?php endforeach; ?>
            </div>
          </section>

          <!-- Step 3: Choose Date & Time -->
          <section class="booking-section">
            <div class="section-header">
              <span class="section-number">3</span>
              <h3 class="section-title">Chọn ngày & giờ</h3>
            </div>

            <div class="datetime-selector">
              <div class="calendar-wrapper">
                <div class="calendar-header">
                  <button type="button" class="calendar-nav">&lt;</button>
                  <h4 class="calendar-month">Tháng <?= date('m, Y') ?></h4>
                  <button type="button" class="calendar-nav">&gt;</button>
                </div>

                <table class="calendar">
                  <thead>
                    <tr>
                      <th>CN</th>
                      <th>T2</th>
                      <th>T3</th>
                      <th>T4</th>
                      <th>T5</th>
                      <th>T6</th>
                      <th>T7</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td></td><td></td><td></td><td></td><td></td><td></td><td>1</td>
                    </tr>
                    <tr>
                      <td>2</td><td>3</td><td>4</td><td>5</td><td>6</td><td>7</td><td>8</td>
                    </tr>
                    <tr>
                      <td>9</td><td>10</td><td>11</td><td>12</td><td>13</td><td>14</td><td class="selected">15</td>
                    </tr>
                    <tr>
                      <td>16</td><td>17</td><td>18</td><td>19</td><td>20</td><td>21</td><td>22</td>
                    </tr>
                    <tr>
                      <td>23</td><td>24</td><td>25</td><td>26</td><td>27</td><td>28</td><td>29</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="time-selector">
                <div class="time-section">
                  <h5 class="time-label">Khung giờ chọn</h5>
                  <input 
                    type="time" 
                    id="user_picked_time" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 16px; color: #1d150c; outline: none; background: white;"
                    required
                  >
                </div>

                <div class="time-section">
                  <h5 class="time-label">Ghi chú cho nhân viên</h5>
                  <textarea
                    name="booking_note"
                    class="note-textarea"
                    placeholder="Nhập ghi chú..."
                  ></textarea>
                </div>
              </div>
            </div>
          </section>

          <!-- Step 4: Choose Staff -->
          <section class="booking-section">
            <div class="section-header">
              <span class="section-number">4</span>
              <h3 class="section-title">Chọn bác sĩ / Nhân viên</h3>
            </div>

            <div class="staff-grid">
              <?php foreach($listDoctors as $index => $doc): ?>
              <?php 
                  $isSelected = ($index == 0) ? 'selected' : ''; 
                  $anhDoc = !empty($doc['hinhAnh']) ? '../assets/images/doctors/' . $doc['hinhAnh'] : '../assets/DoCaUser/Icon/DatLichChamSoc/BacSi.png';
                  $danhGia = $doc['danhGiaTrungBinh'] ?? '5.0';
              ?>
              <div class="staff-card <?= $isSelected ?>" onclick="selectStaff(this, '<?= $doc['maBacSi'] ?>', '<?= htmlspecialchars($doc['tenBacSi']) ?>')">
                <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #eee;">
                  <img src="<?= $anhDoc ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover" />
                </div>
                <div class="staff-info">
                  <h4 class="staff-name"><?= htmlspecialchars($doc['tenBacSi']) ?></h4>
                  <p class="staff-specialty"><?= htmlspecialchars($doc['chuyenKhoa']) ?></p>
                  <div class="staff-rating">
                    <span>⭐</span>
                    <span><?= $danhGia ?></span>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </section>
        </div>

        <!-- Booking Summary Sidebar -->
        <aside class="booking-summary">
          <div class="summary-header">
            <h3>Tóm tắt đặt lịch</h3>
            <p>Xác nhận thông tin trước khi đặt lịch</p>
          </div>

          <div class="summary-pet">
            <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #eee;">
              <img id="sum-pet-img" src="../assets/DoCaUser/Icon/DatLichChamSoc/MiMi.png" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover" />
            </div>
            <div class="summary-pet-info">
              <p class="summary-label">Thú cưng</p>
              <h4 class="summary-value" id="sum-pet-name">Chưa chọn</h4>
            </div>
          </div>

          <div class="summary-detail">
            <p class="summary-label">Dịch vụ:</p>
            <p class="summary-value" id="sum-service">Chưa chọn</p>
          </div>

          <div class="summary-detail">
            <p class="summary-label">Ngày hẹn:</p>
            <p class="summary-value" id="sum-date">--/--/----</p>
          </div>

          <div class="summary-detail">
            <p class="summary-label">Giờ hẹn:</p>
            <p class="summary-value" id="sum-time">--:--</p>
          </div>

          <div class="summary-detail">
            <p class="summary-label">Bác sĩ phụ trách:</p>
            <p class="summary-value highlight" id="sum-doctor">Hệ thống tự sắp xếp</p>
          </div>

          <div class="summary-divider"></div>

          <div class="summary-price">
            <p class="summary-label">Tạm tính:</p>
            <p class="summary-value price" id="sum-subtotal">0đ</p>
          </div>

          <div class="summary-price">
            <p class="summary-label">Phí dịch vụ:</p>
            <p class="summary-value">Miễn phí</p>
          </div>

          <div class="summary-total">
            <p>Tổng cộng:</p>
            <p class="total-price" id="sum-total">0đ</p>
          </div>

          <button type="submit" name="confirm_booking" class="confirm-btn">
            <svg viewBox="0 0 20 20" fill="none">
              <path d="M4 10L8 14L16 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            XÁC NHẬN ĐẶT LỊCH
          </button>
          
        </aside>
      </div>
      </form>
    </main>
    <script>
function selectPet(el, id, name, imgSrc) {
    // Đổi màu thẻ
    document.querySelectorAll('.pet-card').forEach(card => card.classList.remove('selected'));
    el.classList.add('selected');
    
    // Đổ dữ liệu ngầm vào form
    document.getElementById('input_pet_id').value = id;
    
    // Cập nhật bảng bên phải
    document.getElementById('sum-pet-name').innerText = name;
    if(imgSrc) document.getElementById('sum-pet-img').src = imgSrc;
}

function selectService(el, id, name, price) {
    document.querySelectorAll('.service-card').forEach(card => {
        card.classList.remove('selected');
        let circle = card.querySelector('circle');
        if(circle) circle.setAttribute('fill', '#E2E8F0');
    });
    el.classList.add('selected');
    let circle = el.querySelector('circle');
    if(circle) circle.setAttribute('fill', '#FF9800');
    
    document.getElementById('input_service_id').value = id;
    document.getElementById('sum-service').innerText = name;
    document.getElementById('sum-subtotal').innerText = price;
    document.getElementById('sum-total').innerText = price;
}

function selectStaff(el, id, name) {
    document.querySelectorAll('.staff-card').forEach(card => card.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('input_doctor_id').value = id;
    document.getElementById('sum-doctor').innerText = name;
}

function updateDateTimeSummary() {
    let dateVal = document.getElementById('input_date').value;
    let timeVal = document.getElementById('input_time').value;
    
    if(dateVal) {
        let dateArr = dateVal.split('-');
        let displayDate = dateArr.length === 3 ? `${dateArr[2]} Tháng ${dateArr[1]}, ${dateArr[0]}` : dateVal;
        document.getElementById('sum-date').innerText = displayDate;
    }
    if(timeVal) {
        document.getElementById('sum-time').innerText = timeVal;
    }
}

// Bắt các sự kiện khi trang vừa load xong
document.addEventListener("DOMContentLoaded", function() {
    // 1. Xử lý click Calendar
    const calendarCells = document.querySelectorAll('.calendar tbody td');
    calendarCells.forEach(cell => {
        cell.addEventListener('click', function() {
            if(this.innerText.trim() === "") return; 
            calendarCells.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');

            // Tháng và năm giả định từ tiêu đề (Có thể làm động sau)
            let monthYearStr = document.querySelector('.calendar-month').innerText; // VD: "Tháng 04, 2026"
            let match = monthYearStr.match(/(\d+),\s*(\d+)/);
            let month = match ? match[1] : new Date().getMonth() + 1;
            let year = match ? match[2] : new Date().getFullYear();
            
            let day = this.innerText.trim().padStart(2, '0');
            month = String(month).padStart(2, '0');
            
            document.getElementById('input_date').value = `${year}-${month}-${day}`;
            updateDateTimeSummary();
        });
    });

    // 2. Xử lý click Giờ
    const timePicker = document.getElementById('user_picked_time');
    if (timePicker) {
        timePicker.addEventListener('change', function() {
            // Lấy giờ khách chọn ném vào thùng chứa ẩn
            document.getElementById('input_time').value = this.value;
            // Cập nhật bảng tổng kết
            updateDateTimeSummary();
        });
    }

    // 3. Tự động click mặc định để kích hoạt bảng Tổng kết bên phải
    let firstPet = document.querySelector('.pet-card');
    if(firstPet) firstPet.click();

    let firstService = document.querySelector('.service-card');
    if(firstService) firstService.click();

    let firstStaff = document.querySelector('.staff-card');
    if(firstStaff) firstStaff.click();

    let selectedDate = document.querySelector('.calendar tbody td.selected');
    if(selectedDate) selectedDate.click();

    let selectedTime = document.querySelector('.time-btn.selected');
    if(selectedTime) selectedTime.click();
});
</script>
  </body>
</html>
