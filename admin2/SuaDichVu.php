<?php
require_once 'connect.php'; // Sử dụng connect.php như các file trước

// 1. LẤY DỮ LIỆU DỊCH VỤ TỪ URL ĐỂ ĐỔ VÀO FORM
$maDichVu = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$service_data = null;

if ($maDichVu > 0) {
    $sql_get = "SELECT * FROM dichvu WHERE maDichVu = $maDichVu";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $service_data = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy dịch vụ!'); window.location.href='QuanLyDichVu.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã dịch vụ không hợp lệ!'); window.location.href='QuanLyDichVu.php';</script>";
    exit;
}

// 2. XỬ LÝ CẬP NHẬT KHI ADMIN BẤM NÚT LƯU
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenDichVu = $conn->real_escape_string($_POST['tenDichVu'] ?? '');
    $giaNiemYet = (float)str_replace(',', '', $_POST['giaNiemYet'] ?? '0');
    $thoiGianThucHien = $conn->real_escape_string($_POST['thoiGianThucHien'] ?? '');
    $tanSuat = $conn->real_escape_string($_POST['tanSuat'] ?? '');
    $apDungCho = $conn->real_escape_string($_POST['apDungCho'] ?? 'Tất cả');
    $moTa = $conn->real_escape_string($_POST['moTa'] ?? '');
    $loiIch = $conn->real_escape_string($_POST['loiIch'] ?? '');
    $dieuKienApDung = $conn->real_escape_string($_POST['dieuKienApDung'] ?? '');
    $trangThai = (int)$_POST['trangThai'];
    
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;
    $canDatLichTruoc = isset($_POST['canDatLichTruoc']) ? 1 : 0;

    $sql_update = "UPDATE dichvu SET 
        tenDichVu = '$tenDichVu', 
        giaNiemYet = $giaNiemYet, 
        thoiGianThucHien = '$thoiGianThucHien', 
        tanSuat = '$tanSuat', 
        apDungCho = '$apDungCho', 
        moTa = '$moTa', 
        loiIch = '$loiIch', 
        dieuKienApDung = '$dieuKienApDung', 
        trangThai = $trangThai, 
        laNoiBat = $laNoiBat, 
        canDatLichTruoc = $canDatLichTruoc 
        WHERE maDichVu = $maDichVu";

    if ($conn->query($sql_update) === TRUE) {
        // Thông báo thành công và quay về trang danh sách
        echo "<script>alert('Cập nhật dịch vụ thành công!'); window.location.href='QuanLyDichVu.php';</script>";
        exit;
    } else {
        $message = "Lỗi cập nhật: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Dịch Vụ - DoCa Admin</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 950px; margin: 30px auto; }
        
        /* CSS Badge mã dịch vụ theo yêu cầu */
        .edit-badge { 
            background: rgba(255, 152, 0, 0.15); /* Màu cam nhạt */
            color: #FF9800; /* Chữ cam đậm */
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 700; 
            margin-bottom: 12px; 
            display: inline-block; 
            width: fit-content; 
        }
        .section-title { font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 16px 0; border-left: 4px solid #FF9800; padding-left: 12px; }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="form-container">
                <div class="edit-badge">Mã Dịch Vụ: #<?= $maDichVu ?></div>
                <h2 style="font-weight: 800; margin-bottom: 8px;">Cập nhật Dịch vụ</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Chỉnh sửa gói dịch vụ chăm sóc thú cưng tại DoCa</p>

                <?php if(isset($message)): ?>
                    <div style="padding:15px; background:#fee2e2; color:#991b1b; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="section-title">Thông tin cơ bản</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên dịch vụ</label>
                            <input type="text" name="tenDichVu" class="form-control" value="<?= htmlspecialchars($service_data['tenDichVu'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Giá niêm yết (VND)</label>
                            <input type="text" name="giaNiemYet" class="form-control" value="<?= number_format($service_data['giaNiemYet'] ?? 0, 0, '', '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Thời gian thực hiện (Phút)</label>
                            <input type="text" name="thoiGianThucHien" class="form-control" value="<?= htmlspecialchars($service_data['thoiGianThucHien'] ?? '') ?>" placeholder="VD: 30-45">
                        </div>
                        <div class="form-group">
                            <label>Tần suất khuyên dùng</label>
                            <input type="text" name="tanSuat" class="form-control" value="<?= htmlspecialchars($service_data['tanSuat'] ?? '') ?>" placeholder="VD: 1 lần/tháng">
                        </div>
                        <div class="form-group">
                            <label>Áp dụng cho đối tượng</label>
                            <select name="apDungCho" class="form-select">
                                <option value="Tất cả" <?= ($service_data['apDungCho'] == 'Tất cả') ? 'selected' : '' ?>>Tất cả thú cưng</option>
                                <option value="Chó" <?= ($service_data['apDungCho'] == 'Chó') ? 'selected' : '' ?>>Chỉ dành cho Chó</option>
                                <option value="Mèo" <?= ($service_data['apDungCho'] == 'Mèo') ? 'selected' : '' ?>>Chỉ dành cho Mèo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái hiển thị</label>
                            <select name="trangThai" class="form-select">
                                <option value="1" <?= ($service_data['trangThai'] == 1) ? 'selected' : '' ?>>● Đang cung cấp (Hiện)</option>
                                <option value="0" <?= ($service_data['trangThai'] == 0) ? 'selected' : '' ?>>○ Tạm ngưng (Ẩn)</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-title">Nội dung chi tiết</div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Mô tả dịch vụ (Giới thiệu chung)</label>
                        <textarea name="moTa" class="form-control" rows="3"><?= htmlspecialchars($service_data['moTa'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Lợi ích mang lại</label>
                        <textarea name="loiIch" class="form-control" rows="3"><?= htmlspecialchars($service_data['loiIch'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Điều kiện áp dụng</label>
                        <textarea name="dieuKienApDung" class="form-control" rows="3"><?= htmlspecialchars($service_data['dieuKienApDung'] ?? '') ?></textarea>
                    </div>

                    <div class="form-grid" style="margin-top: 24px;">
                        <div class="toggle-group">
                            <span class="toggle-label">Đánh dấu Dịch vụ nổi bật</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="laNoiBat" value="1" <?= ($service_data['laNoiBat'] == 1) ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="toggle-group">
                            <span class="toggle-label">Cho phép khách đặt lịch trước</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="canDatLichTruoc" value="1" <?= ($service_data['canDatLichTruoc'] == 1) ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyDichVu.php'">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>