<?php
require_once 'connect.php';

// 1. LẤY DỮ LIỆU THÚ CƯNG TỪ URL
$maThuCung = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pet_data = null;

if ($maThuCung > 0) {
    // Lấy thông tin thú cưng kèm theo ảnh đại diện
    $sql_get = "SELECT t.*, a.duongDanAnh FROM thucung t LEFT JOIN anhthucung a ON t.maThuCung = a.maThuCung AND a.laAnhChinh = 1 WHERE t.maThuCung = $maThuCung";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $pet_data = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy thú cưng!'); window.location.href='QuanLiHoSoThuCung.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã thú cưng không hợp lệ!'); window.location.href='QuanLiHoSoThuCung.php';</script>";
    exit;
}

// 2. XỬ LÝ LƯU CẬP NHẬT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenGiong = $conn->real_escape_string($_POST['tenGiong']);
    $sku = $conn->real_escape_string($_POST['sku']);
    $nguonGoc = $conn->real_escape_string($_POST['nguonGoc']);
    $ngaySinh = $_POST['ngaySinh'];
    $canNang = (float)$_POST['canNang'];
    $moTa = $conn->real_escape_string($_POST['moTa']);
    $trangThai = $conn->real_escape_string($_POST['trangThai']);
    
    // Xử lý giá (Loại bỏ dấu phẩy nếu người dùng nhập 15,000,000)
    $giaGoc = (float)str_replace(',', '', $_POST['giaGoc']);
    $giaCu = !empty($_POST['giaCu']) ? (float)str_replace(',', '', $_POST['giaCu']) : "NULL";

    // Lệnh Update CSDL chính
    $sql_update = "UPDATE thucung SET 
                    tenGiong = '$tenGiong', 
                    sku = '$sku', 
                    nguonGoc = '$nguonGoc', 
                    ngaySinh = '$ngaySinh', 
                    canNang = $canNang, 
                    moTa = '$moTa', 
                    trangThai = '$trangThai', 
                    giaGoc = $giaGoc, 
                    giaCu = $giaCu 
                   WHERE maThuCung = $maThuCung";

    if ($conn->query($sql_update) === TRUE) {
        // Xử lý thay ảnh (nếu có up ảnh mới)
        if (isset($_FILES['anhThuCung']) && $_FILES['anhThuCung']['error'] == 0) {
            $thuMucLuu = "assets/images/TrangChu/"; 
            if (!file_exists($thuMucLuu)) mkdir($thuMucLuu, 0777, true);
            
            $tenFileAnh = time() . "_" . basename($_FILES["anhThuCung"]["name"]);
            $duongDanMoi = $thuMucLuu . $tenFileAnh;

            if (move_uploaded_file($_FILES["anhThuCung"]["tmp_name"], $duongDanMoi)) {
                // Xóa ảnh cũ & cập nhật ảnh mới trong bảng anhthucung
                $conn->query("DELETE FROM anhthucung WHERE maThuCung = $maThuCung AND laAnhChinh = 1");
                $conn->query("INSERT INTO anhthucung (maThuCung, duongDanAnh, laAnhChinh) VALUES ($maThuCung, '$duongDanMoi', 1)");
            }
        }
        echo "<script>alert('Cập nhật thú cưng thành công!'); window.location.href = 'QuanLiHoSoThuCung.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa thú cưng - DoCa</title>
    <link rel="stylesheet" href="ThemThuCung.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">
    <script>
        // Script để preview ảnh ngay khi chọn
        function previewPetImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('petImagePreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                </div>
            <div class="logo-text">
                <div class="logo-title">Product Central</div>
                <div class="logo-subtitle">Management Portal</div>
            </div>
        </div>
    </aside>
    
    <main class="main-content">
        <form action="SuaThuCung.php?id=<?php echo $maThuCung; ?>" method="POST" enctype="multipart/form-data">
            <header class="header">
                <div class="header-left">
                    <a href="QuanLiHoSoThuCung.php" class="btn-back" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;">
                        <svg viewBox="0 0 24.02 28" width="24" height="28">
                            <path d="M7.95097 13.0278L13.3954 7.58333L12.01 6.22222L4.23222 14L12.01 21.7778L13.3954 20.4167L7.95097 14.9722H19.7878V13.0278H7.95097Z" fill="#554434"/>
                        </svg>
                    </a>
                    <h1 class="header-title">Chỉnh sửa thú cưng</h1>
                </div>
                <div class="header-right">
                    <a href="QuanLiHoSoThuCung.php" class="btn-secondary" style="text-decoration:none; display:inline-flex; align-items:center;">Hủy bỏ</a>
                    <button type="submit" class="btn-primary">
                        <svg viewBox="0 0 20 24" width="20" height="24">
                            <path d="M17.5 16.1667V6.16667C17.5 5.70833 17.3368 5.31597 17.0104 4.98958C16.684 4.66319 16.2917 4.5 15.8333 4.5H4.16667C3.70833 4.5 3.31597 4.66319 2.98958 4.98958C2.66319 5.31597 2.5 5.70833 2.5 6.16667V17.8333C2.5 18.2917 2.66319 18.684 2.98958 19.0104C3.31597 19.3368 3.70833 19.5 4.16667 19.5H14.1667L17.5 16.1667ZM15.8333 15.4583L13.4583 17.8333H4.16667V6.16667H15.8333V15.4583ZM10 7C10 7 10.1736 7 10.5208 7C10.8681 7 11.2847 7.24306 11.7708 7.72917C12.2569 8.21528 12.5 8.80556 12.5 9.5C12.5 10.1944 12.2569 10.7847 11.7708 11.2708C11.2847 11.7569 10.6944 12 10 12C9.30556 12 8.71528 11.7569 8.22917 11.2708C7.74306 10.7847 7.5 10.1944 7.5 9.5C7.5 8.80556 7.74306 8.21528 8.22917 7.72917C8.71528 7.24306 9.30556 7 10 7ZM5 13.6667H12.5V17H5V13.6667ZM4.16667 15.4583V6.16667V17.8333V15.4583Z" fill="white"/>
                        </svg>
                        Lưu thú cưng
                    </button>
                </div>
            </header>
            
            <div class="content-grid">
                <div class="left-column">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-marker"></div>
                            <h2>Thông tin cơ bản</h2>
                        </div>
                        
                        <div class="form-grid-2">
                            <div class="form-group span-2">
                                <label>Tên giống loài</label>
                                <input type="text" name="tenGiong" value="<?php echo htmlspecialchars($pet_data['tenGiong']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>SKU</label>
                                <input type="text" name="sku" value="<?php echo htmlspecialchars($pet_data['sku']); ?>" style="width: 100%; border: 1px solid #E2E8F0; padding: 12px; border-radius: 8px;">
                            </div>
                            
                            <div class="form-group">
                                <label>Nguồn gốc</label>
                                <div class="select-wrapper">
                                    <select name="nguonGoc">
                                        <option value="Việt Nam" <?php echo ($pet_data['nguonGoc'] == 'Việt Nam') ? 'selected' : ''; ?>>Việt Nam</option>
                                        <option value="Thái Lan" <?php echo ($pet_data['nguonGoc'] == 'Thái Lan') ? 'selected' : ''; ?>>Thái Lan</option>
                                        <option value="Châu Âu" <?php echo ($pet_data['nguonGoc'] == 'Châu Âu') ? 'selected' : ''; ?>>Châu Âu</option>
                                        <option value="Nga" <?php echo ($pet_data['nguonGoc'] == 'Nga') ? 'selected' : ''; ?>>Nga</option>
                                        <option value="Nhật Bản" <?php echo ($pet_data['nguonGoc'] == 'Nhật Bản') ? 'selected' : ''; ?>>Nhật Bản</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-marker"></div>
                            <h2>Đặc điểm hình thể</h2>
                        </div>
                        
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Ngày sinh</label>
                                <input type="date" name="ngaySinh" value="<?php echo htmlspecialchars($pet_data['ngaySinh']); ?>" style="width: 100%; border: 1px solid #E2E8F0; padding: 12px; border-radius: 8px; font-family: inherit;">
                            </div>
                            
                            <div class="form-group">
                                <label>Cân nặng</label>
                                <div class="input-with-unit">
                                    <input type="number" step="0.01" name="canNang" value="<?php echo htmlspecialchars($pet_data['canNang']); ?>">
                                    <span class="unit">kg</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-marker"></div>
                            <h2>Mô tả chi tiết</h2>
                        </div>
                        <div class="editor-wrapper">
                            <textarea name="moTa" style="width: 100%; min-height: 150px; border:none; outline:none; resize:vertical; font-family:inherit; padding:10px;"><?php echo htmlspecialchars($pet_data['moTa']); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="right-sidebar">
                    <div class="card">
                        <h3>Hình ảnh thú cưng</h3>
                        <div class="upload-area" onclick="document.getElementById('anhThuCung').click();" style="cursor:pointer;">
                            <div class="upload-icon">
                                <svg viewBox="0 0 28.02 34"><path d="M3.5025 6.4925C2.86037 6.4925 2.31068 6.72114 1.85341 7.17841C1.39614 7.63568 1.1675 8.18537 1.1675 8.8275V22.8375C1.1675 23.4796 1.39614 24.0293 1.85341 24.4866C2.31068 24.9439 2.86037 25.1725 3.5025 25.1725H7.18013L9.34 27.5075H16.345V25.1725H10.3616L8.23088 22.8375H3.5025V8.8275H22.1825V19.335H24.5175V8.8275C24.5175 8.18537 24.2889 7.63568 23.8316 7.17841C23.3743 6.72114 22.8246 6.4925 22.1825 6.4925H3.5025ZM22.1825 22.8375V25.1725H19.8475V27.5075H22.1825V29.8425H24.5175V27.5075H26.8525V25.1725H24.5175V22.8375H22.1825Z" fill="#FF9800"/></svg>
                            </div>
                            <p>Nhấp vào để đổi ảnh</p>
                            <input type="file" id="anhThuCung" name="anhThuCung" style="display:none;" accept="image/*" onchange="previewPetImage(this)">
                        </div>
                        
                        <div class="image-grid" style="display: flex; justify-content: center; margin-top: 15px;">
                            <div class="image-preview main-image" style="width: 100%; max-width: 250px; border-radius: 12px; overflow: hidden; position: relative;">
                                <?php $anhDaiDien = !empty($pet_data['duongDanAnh']) ? '../' . $pet_data['duongDanAnh'] : '/icon/Admin/QuanLyThuCung/6.png'; ?>
                                <img id="petImagePreview" src="<?php echo $anhDaiDien; ?>" style="width: 100%; aspect-ratio: 1; object-fit: cover;">
                                <div class="image-label">ẢNH CHÍNH</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3>Trạng thái</h3>
                        <div class="form-group">
                            <label class="label-small">TRẠNG THÁI</label>
                            <div class="select-wrapper">
                                <select name="trangThai">
                                    <option value="Sẵn sàng" <?php echo ($pet_data['trangThai'] == 'Sẵn sàng') ? 'selected' : ''; ?>>Sẵn sàng gả</option>
                                    <option value="Đã bán" <?php echo ($pet_data['trangThai'] == 'Đã bán') ? 'selected' : ''; ?>>Đã bán</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3>Thông tin giá</h3>
                        <div class="form-group">
                            <label class="label-small">GIÁ BÁN (VND)</label>
                            <input type="number" name="giaGoc" value="<?php echo (float)$pet_data['giaGoc']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="label-small">GIÁ CŨ (NẾU GIẢM GIÁ)</label>
                            <input type="number" name="giaCu" value="<?php echo $pet_data['giaCu'] ? (float)$pet_data['giaCu'] : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>
</body>
</html>