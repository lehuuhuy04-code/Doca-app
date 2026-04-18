<?php
require_once 'connect.php';

// 1. LẤY DỮ LIỆU SẢN PHẨM TỪ CSDL ĐỂ HIỂN THỊ LÊN FORM
$maSanPham = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product_data = null;
$message = "";

if ($maSanPham > 0) {
    $sql_get = "SELECT sp.*, a.duongDanAnh 
                FROM sanpham sp 
                LEFT JOIN anhsanpham a ON sp.maSanPham = a.maSanPham AND a.laAnhChinh = 1 
                WHERE sp.maSanPham = $maSanPham";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $product_data = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy sản phẩm!'); window.location.href='QuanLySanPham.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã sản phẩm không hợp lệ!'); window.location.href='QuanLySanPham.php';</script>";
    exit;
}

// 2. XỬ LÝ CẬP NHẬT KHI BẤM NÚT LƯU
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenSanPham = $conn->real_escape_string($_POST['tenSanPham'] ?? '');
    $sku = $conn->real_escape_string($_POST['sku'] ?? '');
    $maDanhMuc = (int)($_POST['maDanhMuc'] ?? 1);
    $thuongHieu = $conn->real_escape_string($_POST['thuongHieu'] ?? '');
    $xuatXu = $conn->real_escape_string($_POST['xuatXu'] ?? '');
    $chatLieu = $conn->real_escape_string($_POST['chatLieu'] ?? '');
    $thoiGianBaoHanh = $conn->real_escape_string($_POST['thoiGianBaoHanh'] ?? '');
    $moTa = $conn->real_escape_string($_POST['moTa'] ?? '');
    $trangThai = $conn->real_escape_string($_POST['trangThai'] ?? 'Còn hàng');
    
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;
    $choPhepDatTruoc = isset($_POST['choPhepDatTruoc']) ? 1 : 0;
    
    $giaGoc = (float)str_replace(',', '', $_POST['giaGoc'] ?? '0');
    $giaCu = !empty($_POST['giaCu']) ? (float)str_replace(',', '', $_POST['giaCu']) : "NULL";

    $sql_update = "UPDATE sanpham SET 
        tenSanPham = '$tenSanPham', sku = '$sku', maDanhMuc = $maDanhMuc, thuongHieu = '$thuongHieu', 
        xuatXu = '$xuatXu', chatLieu = '$chatLieu', thoiGianBaoHanh = '$thoiGianBaoHanh', moTa = '$moTa', 
        trangThai = '$trangThai', laNoiBat = $laNoiBat, choPhepDatTruoc = $choPhepDatTruoc, 
        giaGoc = $giaGoc, giaCu = $giaCu 
        WHERE maSanPham = $maSanPham";

    if ($conn->query($sql_update) === TRUE) {
        // Hiện thông báo và chuyển hướng thẳng về trang Quản lý
        echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location.href='QuanLySanPham.php';</script>";
        exit;
    } else {
        $message = "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản Phẩm - DoCa Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 950px; margin: 30px auto; }
        
        /* Đã cập nhật CSS cho thẻ Badge */
        .edit-badge { 
            background: rgba(255, 152, 0, 0.15); /* Màu cam nhạt */
            color: #FF9800; /* Chữ cam đậm */
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 700; 
            margin-bottom: 12px; 
            display: inline-block; 
            width: fit-content; /* Ngăn thẻ bị kéo dài */
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="form-container">
                <div class="edit-badge">Mã SP: #<?= $maSanPham ?></div>
                <h2 style="font-weight: 800; margin-bottom: 8px;">Cập nhật Sản phẩm</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Chỉnh sửa thông tin hàng hóa trong hệ thống</p>

                <?php if($message): ?>
                    <div style="padding:15px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="tenSanPham" id="tenSP" class="form-control" value="<?= htmlspecialchars($product_data['tenSanPham'] ?? '') ?>" required oninput="generateProductSKU()">
                        </div>
                        <div class="form-group">
                            <label>Mã SKU</label>
                            <input type="text" name="sku" id="sku" class="form-control" style="background:#f8fafc; font-weight:800; color:#FF9800;" value="<?= htmlspecialchars($product_data['sku'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Danh mục</label>
                            <select name="maDanhMuc" class="form-select">
                                <option value="1" <?= ($product_data['maDanhMuc'] == 1) ? 'selected' : '' ?>>Thức ăn</option>
                                <option value="2" <?= ($product_data['maDanhMuc'] == 2) ? 'selected' : '' ?>>Phụ kiện</option>
                                <option value="3" <?= ($product_data['maDanhMuc'] == 3) ? 'selected' : '' ?>>Đồ chơi</option>
                                <option value="4" <?= ($product_data['maDanhMuc'] == 4) ? 'selected' : '' ?>>Y tế</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Thương hiệu</label>
                            <input type="text" name="thuongHieu" class="form-control" value="<?= htmlspecialchars($product_data['thuongHieu'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Giá bán (VND)</label>
                            <input type="text" name="giaGoc" class="form-control" value="<?= number_format($product_data['giaGoc'] ?? 0, 0, '', '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Giá cũ (Khuyến mãi)</label>
                            <input type="text" name="giaCu" class="form-control" value="<?= !empty($product_data['giaCu']) ? number_format($product_data['giaCu'], 0, '', '') : '' ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:20px;">
                        <label>Mô tả sản phẩm</label>
                        <textarea name="moTa" class="form-control" rows="4"><?= htmlspecialchars($product_data['moTa'] ?? '') ?></textarea>
                    </div>

                    <div class="form-grid" style="margin-top:20px;">
                        <div class="form-group">
                            <label>Trạng thái kho</label>
                            <select name="trangThai" class="form-select">
                                <option value="Còn hàng" <?= ($product_data['trangThai'] == 'Còn hàng') ? 'selected' : '' ?>>Còn hàng</option>
                                <option value="Sắp hết" <?= ($product_data['trangThai'] == 'Sắp hết') ? 'selected' : '' ?>>Sắp hết</option>
                                <option value="Hết hàng" <?= ($product_data['trangThai'] == 'Hết hàng') ? 'selected' : '' ?>>Hết hàng</option>
                            </select>
                        </div>
                        <div class="form-group">
                             <div class="toggle-group" style="margin-top:25px;">
                                <span class="toggle-label">Sản phẩm nổi bật (HOT)</span>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="laNoiBat" value="1" <?= ($product_data['laNoiBat'] == 1) ? 'checked' : '' ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 32px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLySanPham.php'">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        function generateProductSKU() {
            const name = document.getElementById('tenSP').value;
            const skuInput = document.getElementById('sku');
            if (name.length >= 2) {
                let code = name.normalize("NFD").replace(/[\u0300-\u036f]/g, "").substring(0, 3).toUpperCase();
                let randomNum = Math.floor(1000 + Math.random() * 9000);
                skuInput.value = `PROD-${code}-${randomNum}`;
            }
        }
    </script>
</body>
</html>