<?php
require_once 'connect.php';

$message = "";
$status = "";

// 1. LẤY THÔNG TIN TÀI KHOẢN HIỆN TẠI TỪ URL
if (!isset($_GET['id'])) {
    echo "<script>alert('Không có mã tài khoản!'); window.location.href='QuanLyNguoiDung&TaiKhoan.php';</script>";
    exit;
}

$idCode = $conn->real_escape_string($_GET['id']);
$sql_get = "SELECT * FROM nguoidung WHERE maNguoiDungCode = '$idCode'";
$result_get = $conn->query($sql_get);

if ($result_get && $result_get->num_rows > 0) {
    $user = $result_get->fetch_assoc();
} else {
    echo "<script>alert('Không tìm thấy tài khoản này!'); window.location.href='QuanLyNguoiDung&TaiKhoan.php';</script>";
    exit;
}

// 2. XỬ LÝ LƯU DỮ LIỆU KHI BẤM NÚT "LƯU THAY ĐỔI"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoVaTen = $conn->real_escape_string($_POST['hoVaTen'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $soDienThoai = $conn->real_escape_string($_POST['soDienThoai'] ?? '');
    $maVaiTro = (int)($_POST['maVaiTro'] ?? 3);
    
    // Xử lý nút gạt trạng thái
    $trangThaiHoatDong = isset($_POST['trangThaiHoatDong']) ? 1 : 0;
    $trangThai = $trangThaiHoatDong ? 'Hoạt động' : 'Đã khóa';

    // Cập nhật CSDL
    $sql_update = "UPDATE nguoidung SET 
                   hoVaTen = '$hoVaTen', 
                   email = '$email', 
                   soDienThoai = '$soDienThoai', 
                   maVaiTro = $maVaiTro, 
                   trangThaiHoatDong = $trangThaiHoatDong, 
                   trangThai = '$trangThai'
                   WHERE maNguoiDungCode = '$idCode'";

    if ($conn->query($sql_update) === TRUE) {
        $message = "Cập nhật thông tin tài khoản thành công!";
        $status = "success";
        
        // Tải lại dữ liệu mới để hiển thị lên form
        $user['hoVaTen'] = $hoVaTen;
        $user['email'] = $email;
        $user['soDienThoai'] = $soDienThoai;
        $user['maVaiTro'] = $maVaiTro;
        $user['trangThaiHoatDong'] = $trangThaiHoatDong;
    } else {
        $message = "Lỗi khi cập nhật: " . $conn->error;
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Tài Khoản - DoCa Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 950px; margin: 30px auto; background: white; padding: 40px; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        
        /* CSS riêng cho nút Toggle (Gạt bật tắt) */
        .toggle-group { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; }
        .toggle-label { font-weight: 600; color: #334155; font-size: 14px; }
        .toggle-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .3s; border-radius: 24px; }
        .toggle-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; }
        input:checked + .toggle-slider { background-color: #10b981; }
        input:checked + .toggle-slider:before { transform: translateX(20px); }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content" style="background-color: #f1f5f9; min-height: 100vh;">
            <div class="form-container">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                    <div style="width: 48px; height: 48px; background: #e0f2fe; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    </div>
                    <h2 style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0;">Sửa thông tin hồ sơ</h2>
                </div>
                <p style="color: #64748b; margin-bottom: 32px; font-size: 15px; margin-left: 60px;">Cập nhật quyền hạn và dữ liệu cá nhân của nhân sự</p>

                <?php if($message): ?>
                    <div style="padding:16px 20px; border-radius:10px; margin-bottom:24px; font-weight:600; font-size: 14px;
                                background: <?= $status == 'success' ? '#dcfce7' : '#fee2e2' ?>; 
                                color: <?= $status == 'success' ? '#166534' : '#991b1b' ?>; 
                                border: 1px solid <?= $status == 'success' ? '#bbf7d0' : '#fecaca' ?>;">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-grid">
                        
                        <div class="form-group">
                            <label>Mã hệ thống (ID định danh)</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['maNguoiDungCode']) ?>" readonly 
                                   style="background: #f8fafc; font-weight: 800; color: #ff9800; border-color: #e2e8f0; cursor: not-allowed;">
                            <small style="color: #94a3b8; font-size: 12px; margin-top: 4px; display: block;">Mã này là duy nhất và không thể thay đổi.</small>
                        </div>

                        <div class="form-group">
                            <label>Họ và Tên đầy đủ</label>
                            <input type="text" name="hoVaTen" class="form-control" value="<?= htmlspecialchars($user['hoVaTen']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Địa chỉ Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại liên hệ</label>
                            <input type="text" name="soDienThoai" class="form-control" value="<?= htmlspecialchars($user['soDienThoai']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Vai trò</label>
                            <select name="maVaiTro" class="form-select" style="font-weight: 600; color: #334155;">
                                <?php
                                // Truy vấn bảng Vai trò để đổ vào Dropdown
                                $roles_query = $conn->query("SELECT * FROM vaitro");
                                while($r = $roles_query->fetch_assoc()) {
                                    $selected = ($user['maVaiTro'] == $r['maVaiTro']) ? 'selected' : '';
                                    echo "<option value='".$r['maVaiTro']."' $selected>".$r['tenVaiTro']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label style="opacity: 0;">Trạng thái</label> <div class="toggle-group" style="margin-top: 2px;">
                                <span class="toggle-label">Cho phép tài khoản hoạt động</span>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="trangThaiHoatDong" value="1" <?= ($user['trangThaiHoatDong'] == 1) ? 'checked' : '' ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div style="margin-top: 24px; padding: 16px; background: #fffbeb; border-radius: 8px; border: 1px dashed #fcd34d; display: flex; gap: 12px; align-items: flex-start;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" style="width: 24px; height: 24px; flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <p style="margin: 0; color: #92400e; font-size: 13px; line-height: 1.5;">
                            <strong>Lưu ý:</strong> Việc đổi chức vụ (Vai trò) sẽ lập tức thay đổi quyền truy cập của nhân viên này trên hệ thống. Nếu tắt công tắc hoạt động, nhân viên sẽ bị văng ra khỏi hệ thống và không thể đăng nhập lại.
                        </p>
                    </div>

                    <div class="form-actions" style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyNguoiDung&TaiKhoan.php'" style="padding: 12px 24px; background: white; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer;">Hủy bỏ & Quay lại</button>
                        <button type="submit" class="btn btn-primary" style="padding: 12px 24px; background: #ff9800; border: none; border-radius: 8px; font-weight: 700; color: white; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.3);">Lưu Cập Nhật</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>