<?php
require_once 'connect.php';

// 1. LẤY THÔNG TIN TÀI KHOẢN CŨ TỪ DATABASE DỰA VÀO ID TRÊN URL
$maNguoiDung = isset($_GET['id']) ? $_GET['id'] : '';
$user_data = null;

if ($maNguoiDung != '') {
    $sql_get = "SELECT * FROM nguoidung WHERE maNguoiDungCode = '$maNguoiDung'";
    $result_get = $conn->query($sql_get);
    if ($result_get && $result_get->num_rows > 0) {
        $user_data = $result_get->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy người dùng!'); window.location.href = 'QuanLiNguoiDung&TaiKhoan.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã người dùng không hợp lệ!'); window.location.href = 'QuanLiNguoiDung&TaiKhoan.php';</script>";
    exit;
}

// 2. XỬ LÝ KHI BẤM NÚT CẬP NHẬT (FORM SUBMIT)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoVaTen = $_POST['hoVaTen'];
    $email = $_POST['email'];
    $soDienThoai = $_POST['soDienThoai'];
    $maVaiTro = $_POST['maVaiTro'];
    $trangThaiHoatDong = isset($_POST['trangThaiHoatDong']) ? 1 : 0;
    
    // Xử lý mật khẩu: Nếu nhập pass mới thì đổi, không nhập thì giữ pass cũ
    $matKhau = !empty($_POST['matKhau']) ? $_POST['matKhau'] : $user_data['matKhau']; 

    // --- XỬ LÝ TẢI ẢNH (Giữ ảnh cũ nếu không up ảnh mới) ---
    $tenFileAnh = $user_data['anhDaiDien']; // Mặc định giữ tên ảnh cũ
    if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] == 0) {
        $thuMucLuu = "assets/images/users/"; 
        
        if (!file_exists($thuMucLuu)) {
            mkdir($thuMucLuu, 0777, true);
        }

        $duoiFile = pathinfo($_FILES['anhDaiDien']['name'], PATHINFO_EXTENSION);
        $tenFileAnh = $maNguoiDung . "_" . time() . "." . $duoiFile; // Thêm time() để tránh trùng tên khi sửa
        
        if (!move_uploaded_file($_FILES['anhDaiDien']['tmp_name'], $thuMucLuu . $tenFileAnh)) {
            echo "<script>alert('Lỗi: Không thể lưu file ảnh mới!');</script>";
        }
    }
    // ---------------------

    // Kiểm tra email trùng (loại trừ email của chính user này)
    $check_email = $conn->query("SELECT email FROM nguoidung WHERE email = '$email' AND maNguoiDungCode != '$maNguoiDung'");
    if($check_email->num_rows > 0) {
        echo "<script>alert('Lỗi: Email này đã được sử dụng bởi người khác!');</script>";
    } else {
        // Lệnh UPDATE vào CSDL
        $sql_update = "UPDATE nguoidung SET 
                        maVaiTro = '$maVaiTro', 
                        hoVaTen = '$hoVaTen', 
                        anhDaiDien = '$tenFileAnh', 
                        email = '$email', 
                        soDienThoai = '$soDienThoai', 
                        matKhau = '$matKhau', 
                        trangThaiHoatDong = '$trangThaiHoatDong'
                       WHERE maNguoiDungCode = '$maNguoiDung'";
        
        if ($conn->query($sql_update) === TRUE) {
            echo "<script>alert('Cập nhật thành công!'); window.location.href = 'QuanLiNguoiDung&TaiKhoan.php';</script>";
        } else {
            echo "Lỗi SQL: " . $conn->error;
        }
    }
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa tài khoản - DoCa</title>
    <link rel="stylesheet" href="ThemNhanVien.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            let avatarImg = document.querySelector('.avatar-placeholder img');
            if (avatarImg) {
                avatarImg.src = e.target.result;
            } else {
                avatarImg = document.createElement('img');
                avatarImg.src = e.target.result;
                avatarImg.style.width = '100%';
                avatarImg.style.height = '100%';
                avatarImg.style.borderRadius = '50%';
                avatarImg.style.objectFit = 'cover';
                document.querySelector('.avatar-placeholder').appendChild(avatarImg);
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
  <body>
    <div class="app-container">
      <aside class="sidebar">
          </aside>

      <main class="main-content">
        <header class="header">
           </header>

        <div class="content-wrapper">
            <div class="page-header">
              <h1 class="main-heading">Chỉnh sửa tài khoản: <?php echo htmlspecialchars($user_data['maNguoiDungCode']); ?></h1>
              <p class="main-description">Cập nhật thông tin cá nhân và quyền truy cập hệ thống.</p>
            </div>

            <form action="SuaTaiKhoan.php?id=<?php echo $maNguoiDung; ?>" method="POST" enctype="multipart/form-data" class="form-container">
              
              <div class="form-section">
                <div class="section-header">
                  <h3 class="section-title">Thông tin cơ bản</h3>
                </div>

                <div class="avatar-upload">
                  <div class="avatar-preview">
                    <div class="avatar-placeholder">
                      <?php 
                        $img_src = !empty($user_data['anhDaiDien']) ? "assets/images/users/" . $user_data['anhDaiDien'] : "";
                      ?>
                      <img src="<?php echo $img_src; ?>" alt="" style="width:100%; height:100%; border-radius:50%; object-fit:cover; <?php echo empty($img_src) ? 'display:none;' : ''; ?>">
                    </div>
                    <button type="button" class="avatar-edit-btn" onclick="document.getElementById('anhDaiDien').click()">
                      <svg viewBox="0 0 14.02 16" fill="none">
                        <path d="M7.01 4.94444C7.70444 4.94444 8.29472 5.1875 8.78083 5.67361C9.26694 6.15972 9.51 6.75 9.51 7.44444C9.51 8.13889 9.26694 8.72917 8.78083 9.21528C8.29472 9.70139 7.70444 9.94444 7.01 9.94444C6.31556 9.94444 5.72528 9.70139 5.23917 9.21528C4.75306 8.72917 4.51 8.13889 4.51 7.44444C4.51 6.75 4.75306 6.15972 5.23917 5.67361C5.72528 5.1875 6.31556 4.94444 7.01 4.94444ZM7.01 6.05556C6.62111 6.05556 6.29241 6.18981 6.02389 6.45833C5.75537 6.72685 5.62111 7.05556 5.62111 7.44444C5.62111 7.83333 5.75537 8.16204 6.02389 8.43056C6.29241 8.69907 6.62111 8.83333 7.01 8.83333C7.39889 8.83333 7.72759 8.69907 7.99611 8.43056C8.26463 8.16204 8.39889 7.83333 8.39889 7.44444C8.39889 7.05556 8.26463 6.72685 7.99611 6.45833C7.72759 6.18981 7.39889 6.05556 7.01 6.05556ZM2.56556 3C2.26 3 1.99843 3.1088 1.78083 3.32639C1.56324 3.54398 1.45444 3.80556 1.45444 4.11111V10.7778C1.45444 11.0833 1.56324 11.3449 1.78083 11.5625C1.99843 11.7801 2.26 11.8889 2.56556 11.8889H4.31556L5.34333 13H8.67667L9.70445 11.8889H11.4544C11.76 11.8889 12.0216 11.7801 12.2392 11.5625C12.4568 11.3449 12.5656 11.0833 12.5656 10.7778V4.11111C12.5656 3.80556 12.4568 3.54398 12.2392 3.32639C12.0216 3.1088 11.76 3 11.4544 3H2.56556ZM2.56556 4.11111H11.4544V10.7778H9.20444L8.19056 11.8889H5.82944L4.81556 10.7778H2.56556V4.11111Z" fill="white"/>
                      </svg>
                    </button>
                  </div>
                  <div class="avatar-info">
                    <h4 class="avatar-title">Ảnh đại diện</h4>
                    <p class="avatar-subtitle">Chấp nhận JPG, PNG. Tối đa 2MB.</p>
                    <input type="file" name="anhDaiDien" id="anhDaiDien" style="display: none;" accept="image/*" onchange="previewImage(this)">
                    <button type="button" class="upload-btn" onclick="document.getElementById('anhDaiDien').click()">Đổi ảnh mới</button>
                  </div>
                </div>
                <div class="form-grid">
                  <div class="form-group">
                    <label class="form-label">Họ và tên <span class="required">*</span></label>
                    <input type="text" name="hoVaTen" class="form-input" value="<?php echo htmlspecialchars($user_data['hoVaTen']); ?>" required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($user_data['email']); ?>" required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Số điện thoại <span class="required">*</span></label>
                    <input type="tel" name="soDienThoai" class="form-input" value="<?php echo htmlspecialchars($user_data['soDienThoai']); ?>" required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="matKhau" class="form-input" placeholder="Bỏ trống nếu giữ nguyên mật khẩu cũ" />
                  </div>
                </div>
              </div>

              <div class="form-section">
                <div class="form-full">
                  <label class="form-label">Vai trò chính <span class="required">*</span></label>
                  <div class="select-wrapper">
                    <select name="maVaiTro" class="form-select">
                      <option value="1" <?php echo ($user_data['maVaiTro'] == 1) ? 'selected' : ''; ?>>Quản trị viên (Admin)</option>
                      <option value="2" <?php echo ($user_data['maVaiTro'] == 2) ? 'selected' : ''; ?>>Nhân viên bán hàng</option>
                      <option value="4" <?php echo ($user_data['maVaiTro'] == 4) ? 'selected' : ''; ?>>Quản lý kho</option>
                      <option value="5" <?php echo ($user_data['maVaiTro'] == 5) ? 'selected' : ''; ?>>Chăm sóc khách hàng</option>
                      <option value="3" <?php echo ($user_data['maVaiTro'] == 3) ? 'selected' : ''; ?>>Khách hàng</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-section">
                <div class="toggle-group">
                  <div class="toggle-item">
                    <span class="toggle-label">Trạng thái hoạt động</span>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" name="trangThaiHoatDong" value="1" <?php echo ($user_data['trangThaiHoatDong'] == 1) ? 'checked' : ''; ?> />
                    <span class="toggle-slider"></span>
                  </label>
                </div>
              </div>

              <div class="form-actions">
                <a href="QuanLiNguoiDung&TaiKhoan.php"><button type="button" class="btn btn-secondary">Hủy bỏ</button></a>
                <button type="submit" class="btn btn-primary-solid">
                  Cập nhật tài khoản
                </button>
              </div>
              
            </form> 
          </div>
        </div>
      </main>
    </div>
  </body>
</html>