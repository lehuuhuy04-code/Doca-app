<?php
require_once '../includes/db_connect.php'; // Điều chỉnh đường dẫn file kết nối của em

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $loai = $_POST['loai'] ?? '';
    $tenGiong = $_POST['tenGiong'] ?? '';
    $sku = $_POST['sku'] ?? '';
    $nguonGoc = $_POST['nguonGoc'] ?? '';
    $ngaySinh = $_POST['ngaySinh'] ?? '';
    $canNang = (float)($_POST['canNang'] ?? 0);
    $tinhCach = $_POST['tinhCach'] ?? '';
    $moTa = $_POST['moTa'] ?? '';
    $trangThai = $_POST['trangThai'] ?? 'Sẵn sàng';
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;

    // Xử lý giá
    $giaGoc = (float)str_replace(',', '', $_POST['giaGoc'] ?? '0');
    $giaCu = !empty($_POST['giaCu']) ? (float)str_replace(',', '', $_POST['giaCu']) : NULL;

    try {
        $sql = "INSERT INTO thucung (sku, tenGiong, loai, giaGoc, giaCu, ngaySinh, canNang, nguonGoc, tinhCach, moTa, trangThai, laNoiBat) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        // Đã sửa $pdo thành $conn cho khớp với CSDL của em
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sku, $tenGiong, $loai, $giaGoc, $giaCu, $ngaySinh, $canNang, $nguonGoc, $tinhCach, $moTa, $trangThai, $laNoiBat]);
        
        $message = "Thêm bé " . htmlspecialchars($tenGiong) . " thành công!";
    } catch (Exception $e) {
        $message = "Lỗi: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thêm Thú Cưng Mới - DoCa Admin</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css"> 
    
    <style>
        /* Ép font chữ toàn trang về Inter */
        body, input, select, textarea, button { 
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; 
        }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .tag-input-hint { font-size: 12px; color: #64748b; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="admin-container app-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="form-container">
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 24px; font-weight: 800;">Nhập giống thú cưng mới</h2>
                    <p style="color: #64748b;">Đăng tải thông tin bé vào kho hàng của hệ thống DoCa</p>
                </div>

                <?php if($message): ?>
                    <div style="padding:15px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-weight:600;">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="petForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên giống (Breed)</label>
                            <input type="text" name="tenGiong" id="tenGiong" class="form-control" placeholder="VD: Corgi, Poodle..." required oninput="generateSKU()">
                        </div>
                        <div class="form-group">
                            <label>Loài</label>
                            <select name="loai" id="loai" class="form-select" required onchange="generateSKU()">
                                <option value="Chó">Chó 🐕</option>
                                <option value="Mèo">Mèo 🐱</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Mã định danh (SKU)</label>
                            <input type="text" name="sku" id="sku" class="form-control" style="background: #f8fafc; font-weight: 700; color: #f59e0b;" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nguồn gốc</label>
                            <input type="text" name="nguonGoc" class="form-control" placeholder="VD: Thái Lan, Việt Nam...">
                        </div>

                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="ngaySinh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Cân nặng (kg)</label>
                            <input type="number" step="0.1" name="canNang" class="form-control" placeholder="0.0">
                        </div>

                        <div class="form-group">
                            <label>Giá bán (VNĐ)</label>
                            <input type="text" name="giaGoc" class="form-control" placeholder="15,000,000" required>
                        </div>
                        <div class="form-group">
                            <label>Giá sau giảm (Nếu có)</label>
                            <input type="text" name="giaCu" class="form-control" placeholder="12,000,000">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label>Đặc điểm nổi bật (Traits)</label>
                        <input type="text" name="tinhCach" class="form-control" placeholder="VD: Hiếu động, Thông minh, Quấn chủ...">
                        <p class="tag-input-hint">Các từ khóa ngắn, cách nhau bằng dấu phẩy để hiện lên Card.</p>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label>Mô tả chi tiết</label>
                        <textarea name="moTa" class="form-control" rows="4" placeholder="Viết vài dòng giới thiệu về bé..."></textarea>
                    </div>

                    <div class="form-grid">
                         <div class="form-group">
                            <label>Trạng thái hiển thị</label>
                            <select name="trangThai" class="form-select">
                                <option value="Sẵn sàng">Sẵn sàng nhận nuôi</option>
                                <option value="Đã bán">Đã tìm được chủ</option>
                                <option value="Đặt cọc">Đã có người đặt cọc</option>
                            </select>
                        </div>
                        <div class="toggle-group" style="margin-bottom: 0;">
                            <span class="toggle-label">Đánh dấu bé Nổi bật (Hot)</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="laNoiBat" value="1">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 32px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyHoSoThuCung.php'">Quay lại</button>
                        <button type="submit" class="btn btn-primary">Lưu hồ sơ bé</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Hàm tự động sinh mã SKU thông minh
        function generateSKU() {
            const giong = document.getElementById('tenGiong').value;
            const loai = document.getElementById('loai').value;
            const skuInput = document.getElementById('sku');
            
            // Tự động tạo mã nếu người dùng gõ Tên giống
            if (giong.length >= 2) {
                // Lấy 3 chữ cái đầu của giống, viết hoa, không dấu
                let breedCode = giong.normalize("NFD").replace(/[\u0300-\u036f]/g, "").substring(0, 3).toUpperCase();
                let typeCode = (loai === "Chó") ? "DOG" : "CAT";
                let randomNum = Math.floor(1000 + Math.random() * 9000); // 4 số ngẫu nhiên
                
                skuInput.value = `${typeCode}-${breedCode}-${randomNum}`;
            }
        }
    </script>
</body>
</html>