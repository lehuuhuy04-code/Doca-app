<?php
require_once 'connect.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenSanPham = $conn->real_escape_string($_POST['tenSanPham'] ?? '');
    $sku = $conn->real_escape_string($_POST['sku'] ?? '');
    $maDanhMuc = (int)($_POST['maDanhMuc'] ?? 1);
    $thuongHieu = $conn->real_escape_string($_POST['thuongHieu'] ?? '');
    $xuatXu = $conn->real_escape_string($_POST['xuatXu'] ?? '');
    $chatLieu = $conn->real_escape_string($_POST['chatLieu'] ?? '');
    $thoiGianBaoHanh = $conn->real_escape_string($_POST['thoiGianBaoHanh'] ?? '');
    $moTa = $conn->real_escape_string($_POST['moTa'] ?? '');
    $trangThai = $_POST['trangThai'] ?? 'Còn hàng';
    
    $laNoiBat = isset($_POST['laNoiBat']) ? 1 : 0;
    $choPhepDatTruoc = isset($_POST['choPhepDatTruoc']) ? 1 : 0;
    $giaGoc = (float)str_replace(',', '', $_POST['giaGoc'] ?? '0');
    $giaCu = !empty($_POST['giaCu']) ? (float)str_replace(',', '', $_POST['giaCu']) : "NULL";

    $sql = "INSERT INTO sanpham (tenSanPham, sku, maDanhMuc, thuongHieu, xuatXu, chatLieu, thoiGianBaoHanh, moTa, trangThai, laNoiBat, choPhepDatTruoc, giaGoc, giaCu) 
            VALUES ('$tenSanPham', '$sku', $maDanhMuc, '$thuongHieu', '$xuatXu', '$chatLieu', '$thoiGianBaoHanh', '$moTa', '$trangThai', $laNoiBat, $choPhepDatTruoc, $giaGoc, $giaCu)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='QuanLySanPham.php';</script>";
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
    <title>Thêm Sản Phẩm Mới - DoCa Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="ThemNhanVien.css">
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        .form-container { max-width: 950px; margin: 30px auto; }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="form-container">
                <h2 style="font-weight: 800; margin-bottom: 8px;">Thêm sản phẩm mới</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Nhập thông tin chi tiết để bày bán trên website DoCa</p>

                <?php if($message): ?>
                    <div style="padding:15px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-weight:600;"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="tenSanPham" id="tenSP" class="form-control" placeholder="VD: Hạt Royal Canin cho mèo..." required oninput="generateProductSKU()">
                        </div>
                        <div class="form-group">
                            <label>Mã SKU</label>
                            <input type="text" name="sku" id="sku" class="form-control" style="background:#f8fafc; font-weight:700; color:#0ea5e9;" readonly>
                        </div>
                        <div class="form-group">
                            <label>Danh mục</label>
                            <select name="maDanhMuc" class="form-select">
                                <option value="1">Thức ăn</option>
                                <option value="2">Phụ kiện</option>
                                <option value="3">Đồ chơi</option>
                                <option value="4">Y tế</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Thương hiệu</label>
                            <input type="text" name="thuongHieu" class="form-control" placeholder="VD: Royal Canin, Pedigree...">
                        </div>
                        <div class="form-group">
                            <label>Giá bán (VND)</label>
                            <input type="text" name="giaGoc" class="form-control" placeholder="500.000" required>
                        </div>
                        <div class="form-group">
                            <label>Giá cũ (Khuyến mãi)</label>
                            <input type="text" name="giaCu" class="form-control" placeholder="600.000">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:20px;">
                        <label>Mô tả sản phẩm</label>
                        <textarea name="moTa" class="form-control" rows="4" placeholder="Nhập mô tả sản phẩm..."></textarea>
                    </div>

                    <div class="form-grid" style="margin-top:20px;">
                        <div class="form-group">
                            <label>Trạng thái kho</label>
                            <select name="trangThai" class="form-select">
                                <option value="Còn hàng">Còn hàng</option>
                                <option value="Sắp hết">Sắp hết</option>
                                <option value="Hết hàng">Hết hàng</option>
                            </select>
                        </div>
                        <div class="form-group">
                             <div class="toggle-group" style="margin-top:25px;">
                                <span class="toggle-label">Sản phẩm nổi bật (HOT)</span>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="laNoiBat" value="1">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 32px;">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='QuanLySanPham.php'">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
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