<?php
require_once 'connect.php';

// 1. LẤY DỮ LIỆU THÚ CƯNG TỪ URL
$maThuCung = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pet_data = null;
$message = "";
$status = "";

if ($maThuCung > 0) {
    // Lấy thông tin thú cưng kèm theo ảnh đại diện
    $sql_get = "SELECT t.*, a.duongDanAnh FROM thucung t LEFT JOIN anhthucung a ON t.maThuCung = a.maThuCung AND a.laAnhChinh = 1 WHERE t.maThuCung = $maThuCung";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $pet_data = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy thú cưng!'); window.location.href='QuanLyHoSoThuCung.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã thú cưng không hợp lệ!'); window.location.href='QuanLyHoSoThuCung.php';</script>";
    exit;
}

// 2. XỬ LÝ LƯU CẬP NHẬT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenGiong = $conn->real_escape_string($_POST['tenGiong'] ?? '');
    $loai = $conn->real_escape_string($_POST['loai'] ?? '');
    $sku = $conn->real_escape_string($_POST['sku'] ?? '');
    $nguonGoc = $conn->real_escape_string($_POST['nguonGoc'] ?? '');
    $ngaySinh = $_POST['ngaySinh'] ?? '';
    $canNang = (float)($_POST['canNang'] ?? 0);
    $tinhCach = $conn->real_escape_string($_POST['tinhCach'] ?? '');
    $moTa = $conn->real_escape_string($_POST['moTa'] ?? '');
    $trangThai = $conn->real_escape_string($_POST['trangThai'] ?? 'Sẵn sàng');
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;

    // Xử lý giá (loại bỏ dấu phẩy)
    $giaGoc = (float)str_replace(',', '', $_POST['giaGoc'] ?? '0');
    $giaCu = !empty($_POST['giaCu']) ? (float)str_replace(',', '', $_POST['giaCu']) : "NULL";
    
    // Xử lý ngày sinh (Nếu rỗng thì lưu NULL)
    $ngaySinhSQL = !empty($ngaySinh) ? "'$ngaySinh'" : "NULL";

    // Câu lệnh Cập nhật
    $sql_update = "UPDATE thucung SET 
        tenGiong = '$tenGiong',
        loai = '$loai',
        sku = '$sku',
        nguonGoc = '$nguonGoc',
        ngaySinh = $ngaySinhSQL,
        canNang = $canNang,
        giaGoc = $giaGoc,
        giaCu = $giaCu,
        tinhCach = '$tinhCach',
        moTa = '$moTa',
        trangThai = '$trangThai',
        laNoiBat = $laNoiBat
        WHERE maThuCung = $maThuCung";

    if ($conn->query($sql_update) === TRUE) {
        // Hiện thông báo và chuyển hướng thẳng về trang Quản lý
        $status = "success";
        
        // Lấy lại dữ liệu mới để hiển thị ra form
        $result = $conn->query($sql_get);
        $pet_data = $result->fetch_assoc();
        echo "<script>alert('Cập nhật thông tin thú cưng thành công!'); window.location.href='QuanLyHoSoThuCung.php';</script>";
        exit;
    } else {
        $message = "Lỗi: " . $conn->error;
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh Sửa Thú Cưng - DoCa Admin</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css"> 
    
    <style>
        body, input, select, textarea, button { 
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; 
        }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .tag-input-hint { font-size: 12px; color: #64748b; margin-top: 4px; }
        .edit-badge { background: #feebc6; color: #ff9800; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 12px; display: inline-block; }
    </style>
</head>
<body>
    <div class="admin-container app-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="form-container">
                <div style="margin-bottom: 30px;">
                    <span class="edit-badge">Đang chỉnh sửa: #<?= $maThuCung ?></span>
                    <h2 style="font-size: 24px; font-weight: 800;">Cập nhật hồ sơ thú cưng</h2>
                    <p style="color: #64748b;">Chỉnh sửa thông tin chi tiết của bé trong hệ thống</p>
                </div>

                <?php if($message): ?>
                    <div style="padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600; 
                                background: <?= $status == 'success' ? '#dcfce7' : '#fee2e2' ?>; 
                                color: <?= $status == 'success' ? '#166534' : '#991b1b' ?>;">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên giống (Breed)</label>
                            <input type="text" name="tenGiong" id="tenGiong" class="form-control" value="<?= htmlspecialchars($pet_data['tenGiong'] ?? '') ?>" required oninput="generateSKU()">
                        </div>
                        <div class="form-group">
                            <label>Loài</label>
                            <select name="loai" id="loai" class="form-select" required onchange="generateSKU()">
                                <option value="Chó" <?= ($pet_data['loai'] ?? '') == 'Chó' ? 'selected' : '' ?>>Chó 🐕</option>
                                <option value="Mèo" <?= ($pet_data['loai'] ?? '') == 'Mèo' ? 'selected' : '' ?>>Mèo 🐱</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Mã định danh (SKU)</label>
                            <input type="text" name="sku" id="sku" class="form-control" style="background: #f8fafc; font-weight: 700; color: #f59e0b;" value="<?= htmlspecialchars($pet_data['sku'] ?? '') ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nguồn gốc</label>
                            <input type="text" name="nguonGoc" class="form-control" value="<?= htmlspecialchars($pet_data['nguonGoc'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="ngaySinh" class="form-control" value="<?= htmlspecialchars($pet_data['ngaySinh'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Cân nặng (kg)</label>
                            <input type="number" step="0.1" name="canNang" class="form-control" value="<?= (float)($pet_data['canNang'] ?? 0) ?>">
                        </div>

                        <div class="form-group">
                            <label>Giá bán (VNĐ)</label>
                            <input type="text" name="giaGoc" class="form-control" value="<?= number_format($pet_data['giaGoc'] ?? 0, 0, '', '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Giá sau giảm (Nếu có)</label>
                            <input type="text" name="giaCu" class="form-control" value="<?= !empty($pet_data['giaCu']) ? number_format($pet_data['giaCu'], 0, '', '') : '' ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label>Đặc điểm nổi bật (Traits)</label>
                        <input type="text" name="tinhCach" class="form-control" value="<?= htmlspecialchars($pet_data['tinhCach'] ?? '') ?>" placeholder="VD: Hiếu động, Thông minh...">
                        <p class="tag-input-hint">Các từ khóa ngắn, cách nhau bằng dấu phẩy để hiện lên Card.</p>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label>Mô tả chi tiết</label>
                        <textarea name="moTa" class="form-control" rows="4"><?= htmlspecialchars($pet_data['moTa'] ?? '') ?></textarea>
                    </div>

                    <div class="form-grid">
                         <div class="form-group">
                            <label>Trạng thái hiển thị</label>
                            <select name="trangThai" class="form-select">
                                <option value="Sẵn sàng" <?= ($pet_data['trangThai'] ?? '') == 'Sẵn sàng' ? 'selected' : '' ?>>Sẵn sàng gả</option>
                                <option value="Đã bán" <?= ($pet_data['trangThai'] ?? '') == 'Đã bán' ? 'selected' : '' ?>>Đã bán</option>
                                <option value="Đặt cọc" <?= ($pet_data['trangThai'] ?? '') == 'Đặt cọc' ? 'selected' : '' ?>>Đã có người đặt cọc</option>
                            </select>
                        </div>
                        <div class="toggle-group" style="margin-bottom: 0;">
                            <span class="toggle-label">Đánh dấu bé Nổi bật (Hot)</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="laNoiBat" value="1" <?= (!empty($pet_data['laNoiBat'])) ? 'checked' : '' ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 32px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLyHoSoThuCung.php'">Quay lại</button>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Hàm sinh mã SKU
        function generateSKU() {
            const giong = document.getElementById('tenGiong').value;
            const loai = document.getElementById('loai').value;
            const skuInput = document.getElementById('sku');
            
            if (giong.length >= 2) {
                let breedCode = giong.normalize("NFD").replace(/[\u0300-\u036f]/g, "").substring(0, 3).toUpperCase();
                let typeCode = (loai === "Chó") ? "DOG" : "CAT";
                let randomNum = Math.floor(1000 + Math.random() * 9000);
                
                skuInput.value = `${typeCode}-${breedCode}-${randomNum}`;
            }
        }

        // TỰ ĐỘNG CHẠY KHI MỞ TRANG: 
        // Nếu phát hiện bé này ngày xưa chưa có SKU (ô bị trống), hệ thống sẽ tự động đẻ ra mã mới luôn!
        window.onload = function() {
            const skuInput = document.getElementById('sku');
            if (skuInput.value.trim() === '') {
                generateSKU();
            }
        };
    </script>
</body>
</html>