<?php
require_once 'connect.php';

$message = "";

// XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT "LƯU DỊCH VỤ"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Lấy dữ liệu và chống SQL Injection
    $tenDichVu = $conn->real_escape_string($_POST['tenDichVu'] ?? '');
    $maNhomDichVu = (int)($_POST['maNhomDichVu'] ?? 1);
    $giaNiemYet = (float)str_replace(',', '', $_POST['giaNiemYet'] ?? '0');
    $thoiGianThucHien = $conn->real_escape_string($_POST['thoiGianThucHien'] ?? '');
    $tanSuat = $conn->real_escape_string($_POST['tanSuat'] ?? '');
    $apDungCho = $conn->real_escape_string($_POST['apDungCho'] ?? 'Tất cả');
    $moTa = $conn->real_escape_string($_POST['moTa'] ?? '');
    $loiIch = $conn->real_escape_string($_POST['loiIch'] ?? '');
    $dieuKienApDung = $conn->real_escape_string($_POST['dieuKienApDung'] ?? '');
    $trangThai = (int)($_POST['trangThai'] ?? 1);
    
    // Nút gạt Tùy chọn nâng cao
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;
    $canDatLichTruoc = isset($_POST['canDatLichTruoc']) ? 1 : 0;

    // 2. Xử lý upload ảnh
    $duongDanMoi = "NULL";
    if (isset($_FILES['hinhAnh']) && $_FILES['hinhAnh']['error'] == 0) {
        $thuMucLuu = "assets/images/DichVu/"; 
        if (!file_exists($thuMucLuu)) mkdir($thuMucLuu, 0777, true);
        
        $tenFileAnh = time() . "_" . basename($_FILES["hinhAnh"]["name"]);
        $duongDanMoiPath = $thuMucLuu . $tenFileAnh;
        if (move_uploaded_file($_FILES["hinhAnh"]["tmp_name"], $duongDanMoiPath)) {
            $duongDanMoi = "'$duongDanMoiPath'"; 
        }
    }

    // 3. Câu lệnh Insert vào CSDL
    $sql_insert = "INSERT INTO dichvu (maNhomDichVu, tenDichVu, giaNiemYet, hinhAnh, thoiGianThucHien, tanSuat, moTa, loiIch, apDungCho, dieuKienApDung, trangThai, laNoiBat, canDatLichTruoc) 
                   VALUES ($maNhomDichVu, '$tenDichVu', $giaNiemYet, $duongDanMoi, '$thoiGianThucHien', '$tanSuat', '$moTa', '$loiIch', '$apDungCho', '$dieuKienApDung', $trangThai, $laNoiBat, $canDatLichTruoc)";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>alert('Thêm dịch vụ mới thành công!'); window.location.href = 'QuanLyDichVu.php';</script>";
        exit;
    } else {
        $message = "Lỗi CSDL: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Dịch Vụ Mới - DoCa Admin</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 1000px; margin: 30px auto; }
        .section-title { font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 16px 0; border-left: 4px solid #FF9800; padding-left: 12px; }
    </style>
    
    <script>
        function previewServiceImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    let img = document.getElementById('serviceImagePreview');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    document.getElementById('uploadPlaceholder').style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="form-container">
                <h2 style="font-weight: 800; margin-bottom: 8px;">Thêm Dịch vụ mới</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Nhập các gói chăm sóc thú cưng để phục vụ khách hàng</p>

                <?php if($message): ?>
                    <div style="padding:15px; background:#fee2e2; color:#991b1b; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="content-grid">
                        
                        <div class="left-column">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-header-marker"></div>
                                    <h2>Thông tin gói dịch vụ</h2>
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group span-2">
                                        <label class="required">Tên dịch vụ</label>
                                        <input type="text" name="tenDichVu" class="form-control" placeholder="VD: Tắm spa 5 bước cao cấp..." required>
                                    </div>
                                    <div class="form-group">
                                        <label class="required">Nhóm dịch vụ</label>
                                        <select name="maNhomDichVu" class="form-select" required>
                                            <option value="1">Tắm & Sấy</option>
                                            <option value="2">Cắt tỉa tạo kiểu</option>
                                            <option value="3">Khám & Y tế</option>
                                            <option value="4">Spa & Nghỉ dưỡng</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="required">Giá niêm yết (VND)</label>
                                        <input type="text" name="giaNiemYet" class="form-control" placeholder="VD: 250,000" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Thời gian (phút)</label>
                                        <input type="text" name="thoiGianThucHien" class="form-control" placeholder="VD: 45">
                                    </div>
                                    <div class="form-group">
                                        <label>Tần suất nên làm</label>
                                        <input type="text" name="tanSuat" class="form-control" placeholder="VD: 1 lần/tháng">
                                    </div>
                                    <div class="form-group">
                                        <label>Áp dụng cho</label>
                                        <select name="apDungCho" class="form-select">
                                            <option value="Tất cả">Tất cả thú cưng</option>
                                            <option value="Chó">Chỉ dành cho Chó</option>
                                            <option value="Mèo">Chỉ dành cho Mèo</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Trạng thái</label>
                                        <select name="trangThai" class="form-select">
                                            <option value="1">● Đang hiển thị</option>
                                            <option value="0">○ Tạm ẩn</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-header-marker"></div>
                                    <h2>Nội dung chi tiết</h2>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label>Giới thiệu dịch vụ</label>
                                    <textarea name="moTa" class="form-control" rows="3" placeholder="Viết mô tả hấp dẫn khách hàng..."></textarea>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label>Lợi ích mang lại</label>
                                    <textarea name="loiIch" class="form-control" rows="3" placeholder="Các lợi ích về sức khỏe, thẩm mỹ..."></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Điều kiện áp dụng</label>
                                    <textarea name="dieuKienApDung" class="form-control" rows="3" placeholder="Ví dụ: Chỉ nhận bé dưới 15kg..."></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="right-sidebar">
                            <div class="card">
                                <h3>Hình ảnh đại diện</h3>
                                <div class="upload-area" onclick="document.getElementById('hinhAnh').click();" style="cursor:pointer; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 24px; text-align: center; background: #f8fafc; transition: 0.2s;">
                                    <div id="uploadPlaceholder">
                                        <svg viewBox="0 0 28 34" style="width: 44px; height: 44px; margin: 0 auto 12px;"><path d="M3.5025 6.4925C2.86037 6.4925 2.31068 6.72114 1.85341 7.17841C1.39614 7.63568 1.1675 8.18537 1.1675 8.8275V22.8375C1.1675 23.4796 1.39614 24.0293 1.85341 24.4866C2.31068 24.9439 2.86037 25.1725 3.5025 25.1725H7.18013L9.34 27.5075H16.345V25.1725H10.3616L8.23088 22.8375H3.5025V8.8275H22.1825V19.335H24.5175V8.8275C24.5175 8.18537 24.2889 7.63568 23.8316 7.17841C23.3743 6.72114 22.8246 6.4925 22.1825 6.4925H3.5025ZM22.1825 22.8375V25.1725H19.8475V27.5075H22.1825V29.8425H24.5175V27.5075H26.8525V25.1725H24.5175V22.8375H22.1825Z" fill="#FF9800"/></svg>
                                        <p style="font-weight: 600; font-size: 14px; color: #1e293b;">Tải ảnh minh họa</p>
                                        <p style="font-size: 12px; color: #64748b;">Khuyên dùng ảnh vuông 1:1</p>
                                    </div>
                                    <img id="serviceImagePreview" src="" alt="Preview" style="display: none; width: 100%; border-radius: 8px; aspect-ratio: 1; object-fit: cover;" />
                                    <input type="file" id="hinhAnh" name="hinhAnh" accept="image/*" style="display:none;" onchange="previewServiceImage(this)">
                                </div>
                            </div>
                            
                            <div class="card">
                                <h3>Thiết lập nâng cao</h3>
                                <div class="toggle-group" style="margin-top: 16px;">
                                    <span class="toggle-label">
                                        <strong>Gói HOT nổi bật</strong><br>
                                        <span style="font-size: 12px; color: #64748b; font-weight: 400;">Ưu tiên hiển thị lên đầu</span>
                                    </span>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="laNoiBat" value="1">
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                                <div class="toggle-group" style="margin-top: 16px;">
                                    <span class="toggle-label">
                                        <strong>Cho đặt lịch trước</strong><br>
                                        <span style="font-size: 12px; color: #64748b; font-weight: 400;">Bắt buộc khách chọn giờ</span>
                                    </span>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="canDatLichTruoc" value="1" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions" style="margin-top: 40px; border-top: 1px solid #e2e8f0; padding-top: 24px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyDichVu.php'">Quay lại</button>
                        <button type="submit" class="btn btn-primary">Lưu dịch vụ mới</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>