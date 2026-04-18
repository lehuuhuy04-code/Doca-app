<?php
require_once '../includes/db_connect.php';

$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoVaTen = $_POST['hoVaTen'];
    $email = $_POST['email'];
    $soDienThoai = $_POST['soDienThoai'];
    $matKhau = $_POST['matKhau']; 
    
    // --- LẤY LOẠI TÀI KHOẢN TỪ TAB ---
    $accountType = $_POST['account_type']; // Nhận 'admin', 'staff', 'customer'
    
    if ($accountType === 'admin') {
        $maVaiTro = 1;
    } elseif ($accountType === 'customer') {
        $maVaiTro = 3;
    } else {
        // Nếu là tab Nhân viên, lấy từ Dropdown
        $maVaiTro = $_POST['maVaiTro_select']; 
    }

    $trangThaiHoatDong = isset($_POST['trangThaiHoatDong']) ? 1 : 0;
    $maNguoiDungCode = 'USR-' . strtoupper(substr(md5(uniqid()), 0, 5));

    // --- XỬ LÝ TẢI ẢNH ---
    $tenFileAnh = "default.png";
    if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] == 0) {
        // Sửa đường dẫn lưu ảnh cho khớp với thư mục hệ thống của em
        $thuMucLuu = "../assets/images/users/"; 
        if (!file_exists($thuMucLuu)) { mkdir($thuMucLuu, 0777, true); }

        $duoiFile = pathinfo($_FILES['anhDaiDien']['name'], PATHINFO_EXTENSION);
        $tenFileAnh = $maNguoiDungCode . "." . $duoiFile;
        move_uploaded_file($_FILES['anhDaiDien']['tmp_name'], $thuMucLuu . $tenFileAnh);
    }

    // --- THÊM VÀO DATABASE ---
    try {
        $sql = "INSERT INTO nguoiDung (maNguoiDungCode, hoVaTen, email, soDienThoai, matKhau, maVaiTro, trangThaiHoatDong, anhDaiDien)
                VALUES (:maNguoiDungCode, :hoVaTen, :email, :soDienThoai, :matKhau, :maVaiTro, :trangThaiHoatDong, :anhDaiDien)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':maNguoiDungCode' => $maNguoiDungCode,
            ':hoVaTen' => $hoVaTen,
            ':email' => $email,
            ':soDienThoai' => $soDienThoai,
            ':matKhau' => $matKhau,
            ':maVaiTro' => $maVaiTro,
            ':trangThaiHoatDong' => $trangThaiHoatDong,
            ':anhDaiDien' => $tenFileAnh
        ]);
        $message = "Thêm tài khoản thành công!";
        $status = "success";
    } catch (PDOException $e) {
        $message = "Lỗi: " . $e->getMessage();
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm mới tài khoản - DoCa Admin</title>
    <link rel="stylesheet" href="ThemNhanVien.css">
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css"> 
</head>
<body>
    <div class="app-container">
        
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="form-container">
                
                <div style="margin-bottom: 32px;">
                    <h2 style="font-size: 24px; font-weight: 800;">Tạo tài khoản mới</h2>
                    <p style="color: var(--color-text-light);">Thiết lập hồ sơ và phân quyền truy cập hệ thống</p>
                </div>

                <?php if ($message != ""): ?>
                    <div style="padding: 16px; margin-bottom: 24px; border-radius: 12px; font-weight: 600; 
                                background: <?= $status == 'success' ? '#dcfce7' : '#fee2e2' ?>; 
                                color: <?= $status == 'success' ? '#166534' : '#991b1b' ?>;">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <div class="account-type-tabs">
                    <button type="button" class="account-tab account-tab-active" onclick="switchAccountType('admin', this)">Quản trị viên (Admin)</button>
                    <button type="button" class="account-tab" onclick="switchAccountType('staff', this)">Nhân viên</button>
                    <button type="button" class="account-tab" onclick="switchAccountType('customer', this)">Khách hàng</button>
                </div>

                <form method="POST" action="" enctype="multipart/form-data">
                    
                    <input type="hidden" name="account_type" id="account_type" value="admin">

                    <div class="profile-upload">
                        <img id="avatar-preview" src="/assets/images/default-avatar.png" alt="Avatar Preview" class="avatar-preview">
                        <div>
                            <label for="anhDaiDien" class="upload-btn">Tải ảnh đại diện lên</label>
                            <input type="file" id="anhDaiDien" name="anhDaiDien" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
                            <div class="upload-desc">Định dạng JPG, PNG hoặc GIF. Tối đa 2MB.</div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Họ và Tên</label>
                            <input type="text" name="hoVaTen" class="form-control" placeholder="Nhập họ tên đầy đủ" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="example@doca.vn" required>
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="soDienThoai" class="form-control" placeholder="09xxxx..." required>
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu khởi tạo</label>
                            <input type="password" name="matKhau" class="form-control" placeholder="Nhập mật khẩu" required>
                        </div>
                        
                        <div class="form-group" id="staff-role-group" style="display: none;">
                            <label>Vị trí nhân viên</label>
                            <select name="maVaiTro_select" class="form-select">
                                <option value="2">Nhân viên Bán hàng</option>
                                <option value="4">Quản lý Kho</option>
                                <option value="5">Chăm sóc Khách hàng</option>
                            </select>
                        </div>
                    </div>

                    <div class="toggle-group">
                        <span class="toggle-label">Kích hoạt tài khoản ngay lập tức</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="trangThaiHoatDong" checked value="1">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyNguoiDung&TaiKhoan.php'">Quay lại</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit">Tạo tài khoản Admin</button>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
        function switchAccountType(type, btnElement) {
            // 1. Cập nhật giá trị vào Input Ẩn để gửi PHP
            document.getElementById('account_type').value = type;

            // 2. Đổi màu Tab đang được chọn
            let tabs = document.querySelectorAll('.account-tab');
            tabs.forEach(tab => tab.classList.remove('account-tab-active'));
            btnElement.classList.add('account-tab-active');

            // 3. Ẩn/Hiện Dropdown Chức vụ và Đổi chữ trên Nút Lưu
            let staffRoleGroup = document.getElementById('staff-role-group');
            let btnSubmit = document.getElementById('btn-submit');

            if (type === 'staff') {
                staffRoleGroup.style.display = 'flex';
                btnSubmit.innerText = 'Tạo tài khoản Nhân viên';
            } else if (type === 'admin') {
                staffRoleGroup.style.display = 'none';
                btnSubmit.innerText = 'Tạo tài khoản Admin';
            } else {
                staffRoleGroup.style.display = 'none';
                btnSubmit.innerText = 'Tạo tài khoản Khách hàng';
            }
        }

        // Tự động load ảnh xem trước khi người dùng chọn File
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>