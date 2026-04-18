<?php
require_once 'connect.php'; 

// 1. LẤY DỮ LIỆU TỪ CSDL ĐỂ ĐỔ VÀO FORM
$maGiamGia = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$promo_data = null;
$message = "";

if ($maGiamGia > 0) {
    $sql_get = "SELECT * FROM magiamgia WHERE maGiamGia = $maGiamGia";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $promo_data = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy mã khuyến mãi!'); window.location.href='QuanLyKhuyenMai.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã khuyến mãi không hợp lệ!'); window.location.href='QuanLyKhuyenMai.php';</script>";
    exit;
}

// 2. XỬ LÝ CẬP NHẬT KHI ADMIN BẤM NÚT LƯU
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $maCode = strtoupper($conn->real_escape_string($_POST['maCode']));
    $tenChuongTrinh = $conn->real_escape_string($_POST['tenChuongTrinh']);
    $moTa = $conn->real_escape_string($_POST['moTa']);
    $loaiGiamGia = $conn->real_escape_string($_POST['loaiGiamGia']);
    
    // Loại bỏ dấu phẩy nếu Admin nhập số có định dạng
    $giaTriGiam = (float)str_replace(',', '', $_POST['giaTriGiam'] ?? '0');
    $giamToiDa = (float)str_replace(',', '', $_POST['giamToiDa'] ?? '0');
    $donHangToiThieu = (float)str_replace(',', '', $_POST['donHangToiThieu'] ?? '0');
    $soLuongToiDa = !empty($_POST['soLuongToiDa']) ? (int)$_POST['soLuongToiDa'] : "NULL";
    
    $phamViApDung = $conn->real_escape_string($_POST['phamViApDung']);
    $ngayBatDau = $conn->real_escape_string($_POST['ngayBatDau']);
    $ngayKetThuc = $conn->real_escape_string($_POST['ngayKetThuc']);
    $trangThai = $conn->real_escape_string($_POST['trangThai']);
    
    $gioiHanMotKhach = isset($_POST['gioiHanMotKhach']) ? 1 : 0;

    $sql_update = "UPDATE magiamgia SET 
        maCode = '$maCode', 
        tenChuongTrinh = '$tenChuongTrinh', 
        moTa = '$moTa', 
        loaiGiamGia = '$loaiGiamGia', 
        giaTriGiam = $giaTriGiam, 
        giamToiDa = $giamToiDa, 
        donHangToiThieu = $donHangToiThieu, 
        phamViApDung = '$phamViApDung', 
        soLuongToiDa = $soLuongToiDa, 
        ngayBatDau = '$ngayBatDau', 
        ngayKetThuc = '$ngayKetThuc', 
        trangThai = '$trangThai', 
        gioiHanMotKhach = $gioiHanMotKhach 
        WHERE maGiamGia = $maGiamGia";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Cập nhật chương trình khuyến mãi thành công!'); window.location.href='QuanLyKhuyenMai.php';</script>";
        exit;
    } else {
        $message = "Lỗi cập nhật: " . $conn->error;
    }
}

// Xử lý định dạng datetime-local (HTML5 cần định dạng YYYY-MM-DDThh:mm)
$ngayBatDau_hienthi = date('Y-m-d\TH:i', strtotime($promo_data['ngayBatDau']));
$ngayKetThuc_hienthi = date('Y-m-d\TH:i', strtotime($promo_data['ngayKetThuc']));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Khuyến Mãi - DoCa Admin</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 950px; margin: 30px auto; }
        
        .edit-badge { 
            background: rgba(255, 152, 0, 0.15); 
            color: #FF9800; 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 700; 
            margin-bottom: 12px; 
            display: inline-block; 
            width: fit-content; 
        }
        .section-title { font-size: 16px; font-weight: 700; color: #0f172a; margin: 28px 0 16px 0; border-left: 4px solid #ff9800; padding-left: 12px; }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="form-container">
                <div class="edit-badge">Mã Nội Bộ: #<?= $maGiamGia ?></div>
                <h2 style="font-weight: 800; margin-bottom: 8px;">Cập nhật Chương trình Khuyến mãi</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Điều chỉnh luật áp dụng và thời gian diễn ra của Voucher</p>

                <?php if($message): ?>
                    <div style="padding:15px; background:#fee2e2; color:#991b1b; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="section-title" style="margin-top: 0;">Thông tin cơ bản</div>
                    <div class="form-grid">
                        <div class="form-group span-2">
                            <label>Tên chương trình (Sẽ hiển thị cho khách)</label>
                            <input type="text" name="tenChuongTrinh" class="form-control" value="<?= htmlspecialchars($promo_data['tenChuongTrinh'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Mã Voucher (Nhập khi thanh toán)</label>
                            <input type="text" name="maCode" class="form-control" style="background:#f8fafc; font-weight:800; color:#FF9800; text-transform: uppercase;" value="<?= htmlspecialchars($promo_data['maCode'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phạm vi áp dụng</label>
                            <select name="phamViApDung" class="form-select">
                                <option value="Toàn shop" <?= ($promo_data['phamViApDung'] == 'Toàn shop') ? 'selected' : '' ?>>Toàn bộ cửa hàng</option>
                                <option value="Sản phẩm nhất định" <?= ($promo_data['phamViApDung'] == 'Sản phẩm nhất định') ? 'selected' : '' ?>>Chỉ Sản phẩm nhất định</option>
                                <option value="Dịch vụ nhất định" <?= ($promo_data['phamViApDung'] == 'Dịch vụ nhất định') ? 'selected' : '' ?>>Chỉ Dịch vụ nhất định</option>
                            </select>
                        </div>
                        <div class="form-group span-2" style="margin-bottom: 8px;">
                            <label>Mô tả chi tiết</label>
                            <textarea name="moTa" class="form-control" rows="2"><?= htmlspecialchars($promo_data['moTa'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="section-title">Cấu hình giảm giá</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Loại giảm giá</label>
                            <select name="loaiGiamGia" class="form-select">
                                <option value="Phần trăm" <?= ($promo_data['loaiGiamGia'] == 'Phần trăm') ? 'selected' : '' ?>>Giảm theo Phần trăm (%)</option>
                                <option value="Số tiền" <?= ($promo_data['loaiGiamGia'] == 'Số tiền') ? 'selected' : '' ?>>Giảm tiền mặt (VND)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Giá trị giảm (VD: 20 hoặc 50000)</label>
                            <input type="text" name="giaTriGiam" class="form-control" value="<?= number_format($promo_data['giaTriGiam'] ?? 0, 0, '', '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Giảm tối đa (VND) - Bỏ qua nếu giảm cố định</label>
                            <input type="text" name="giamToiDa" class="form-control" value="<?= number_format($promo_data['giamToiDa'] ?? 0, 0, '', '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Đơn hàng tối thiểu (VND) để áp dụng</label>
                            <input type="text" name="donHangToiThieu" class="form-control" value="<?= number_format($promo_data['donHangToiThieu'] ?? 0, 0, '', '') ?>">
                        </div>
                    </div>

                    <div class="section-title">Thời gian & Trạng thái</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Ngày & Giờ bắt đầu</label>
                            <input type="datetime-local" name="ngayBatDau" class="form-control" value="<?= $ngayBatDau_hienthi ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Ngày & Giờ kết thúc</label>
                            <input type="datetime-local" name="ngayKetThuc" class="form-control" value="<?= $ngayKetThuc_hienthi ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tổng lượt sử dụng tối đa (Bỏ trống = Vô hạn)</label>
                            <input type="number" name="soLuongToiDa" class="form-control" value="<?= htmlspecialchars($promo_data['soLuongToiDa'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Trạng thái chương trình</label>
                            <select name="trangThai" class="form-select">
                                <option value="Kích hoạt" <?= ($promo_data['trangThai'] == 'Kích hoạt') ? 'selected' : '' ?>>● Kích hoạt (Đang chạy)</option>
                                <option value="Tạm dừng" <?= ($promo_data['trangThai'] == 'Tạm dừng') ? 'selected' : '' ?>>○ Tạm dừng</option>
                            </select>
                        </div>
                    </div>

                    <div class="toggle-group" style="margin-top: 24px; padding: 16px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <span class="toggle-label">
                            <strong>Giới hạn mỗi khách hàng</strong><br>
                            <span style="font-size: 12px; color: #64748b; font-weight: 400;">Mỗi tài khoản chỉ được áp dụng mã này 1 lần duy nhất.</span>
                        </span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="gioiHanMotKhach" value="1" <?= ($promo_data['gioiHanMotKhach'] == 1) ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="form-actions" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyKhuyenMai.php'">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi voucher</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>