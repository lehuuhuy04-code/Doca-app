<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
$idUser = $_SESSION['maNguoiDung'];

$error_msg = '';
$success_msg = '';

// 2. BẮT ID THÚ CƯNG CẦN SỬA (Dùng REQUEST để nhận được cả GET lẫn POST)
$idPet = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

if ($idPet == 0) {
    echo "<script>alert('Không tìm thấy thú cưng!'); window.location.href='ThuCungCuaToi.php';</script>";
    exit();
}

// 3. KÉO DỮ LIỆU CŨ TỪ CSDL ĐỂ ĐỔ VÀO FORM
$stmtPet = $pdo->prepare("SELECT * FROM thucungkhachhang WHERE maThuCungKhach = ? AND maNguoiDung = ?");
$stmtPet->execute([$idPet, $idUser]);
$petData = $stmtPet->fetch(PDO::FETCH_ASSOC);

// Bảo mật: Nếu thú cưng không tồn tại hoặc không phải của User này thì đuổi ra
if (!$petData) {
    echo "<script>alert('Thú cưng này không thuộc quyền quản lý của bạn!'); window.location.href='ThuCungCuaToi.php';</script>";
    exit();
}

// 4. XỬ LÝ KHI SUBMIT FORM (CẬP NHẬT DỮ LIỆU BẰNG POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenThuCung = trim($_POST['tenThuCung'] ?? '');
    $loaiThuCung = trim($_POST['loaiThuCung'] ?? '');
    $giong = trim($_POST['giong'] ?? '');
    $ngaySinh = !empty($_POST['ngaySinh']) ? $_POST['ngaySinh'] : null;
    $gioiTinh = trim($_POST['gioiTinh'] ?? '');
    $canNang = !empty($_POST['canNang']) ? (float)$_POST['canNang'] : null;
    $tinhTrangSucKhoe = trim($_POST['tinhTrangSucKhoe'] ?? '');
    $ngayTiemTiepTheo = !empty($_POST['ngayTiemTiepTheo']) ? $_POST['ngayTiemTiepTheo'] : null;
    $ghiChu = trim($_POST['ghiChu'] ?? '');
    
    // Mặc định giữ lại tên ảnh cũ
    $anhThuCung = $petData['anhThuCung'];

    if (empty($tenThuCung) || empty($loaiThuCung)) {
        $error_msg = "Vui lòng nhập Tên và Chọn Loại thú cưng!";
    } else {
        // Xử lý Upload Ảnh Mới (Nếu khách có chọn ảnh)
        if (isset($_FILES['anhThuCung']) && $_FILES['anhThuCung']['error'] == 0) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $fileName = $_FILES['anhThuCung']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (in_array($fileExt, $allowedExt)) {
                $newFileName = uniqid() . '.' . $fileExt;
                $uploadPath = '../assets/images/pets/' . $newFileName;
                
                if (!is_dir('../assets/images/pets/')) {
                    mkdir('../assets/images/pets/', 0777, true);
                }

                if (move_uploaded_file($_FILES['anhThuCung']['tmp_name'], $uploadPath)) {
                    $anhThuCung = $newFileName; // Ghi đè tên ảnh mới
                } else {
                    $error_msg = "Không thể tải ảnh lên. Vui lòng kiểm tra quyền thư mục.";
                }
            } else {
                $error_msg = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP).";
            }
        }

        if (empty($error_msg)) {
            try {
                $sql = "UPDATE thucungkhachhang 
                        SET tenThuCung = ?, loaiThuCung = ?, giong = ?, ngaySinh = ?, canNang = ?, 
                            gioiTinh = ?, anhThuCung = ?, tinhTrangSucKhoe = ?, ngayTiemTiepTheo = ?, ghiChu = ?
                        WHERE maThuCungKhach = ? AND maNguoiDung = ?";
                $stmtUpdate = $pdo->prepare($sql);
                $stmtUpdate->execute([
                    $tenThuCung, $loaiThuCung, $giong, $ngaySinh, $canNang, 
                    $gioiTinh, $anhThuCung, $tinhTrangSucKhoe, $ngayTiemTiepTheo, $ghiChu,
                    $idPet, $idUser
                ]);
                
                echo "<script>alert('Cập nhật hồ sơ thú cưng thành công!'); window.location.href='ThuCungCuaToi.php';</script>";
                exit();
            } catch (PDOException $e) {
                $error_msg = "Lỗi CSDL: " . $e->getMessage();
            }
        }
    }
}

$page_title = "Cập nhật thông tin - " . htmlspecialchars($petData['tenThuCung']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    
    <style>
        /* RESET & BASE */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Inter", sans-serif; background-color: #f8fafc; color: #0f172a; display: flex; min-height: 100vh; overscroll-behavior-y: none; }
        
        /* KHUNG XƯƠNG CHUẨN */
        .app-container { display: flex; width: 100%; min-height: 100vh; background: #f8fafc; }
        .main-content { margin-left: 288px; width: calc(100% - 288px); display: flex; flex-direction: column; min-height: 100vh; min-width: 0; }
        .dashboard-content { flex: 1; overflow-y: auto; background: #f8fafc; width: 100%; }
        .content-wrapper { max-width: 1024px; width: 100%; margin: 0 auto; padding: 32px; display: flex; flex-direction: column; gap: 32px; }
        
        /* SIDEBAR CSS (Bổ sung đầy đủ) */
        .sidebar { width: 288px; background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; height: 100vh; position: fixed; left: 0; top: 0; z-index: 100; }
        .logo-container { display: flex; align-items: center; gap: 12px; padding: 24px; }
        .logo-icon { width: 48px; height: 48px; overflow: hidden; position: relative; }
        .logo-icon img { position: absolute; left: -41px; top: -3px; width: 130px; height: 71px; object-fit: cover; }
        .logo-text { font-family: "Manrope", sans-serif; font-weight: 700; font-size: 25.5px; color: #0f172a; line-height: 23.906px; }
        
        .sidebar-nav { flex: 1; padding: 16px; display: flex; flex-direction: column; gap: 4px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #475569; font-family: "Manrope", sans-serif; font-weight: 500; font-size: 14px; line-height: 20px; transition: all 0.2s; }
        .nav-link:hover { background: #f8fafc; }
        .nav-link.active { background: #ff9800; color: white; box-shadow: 0px 4px 6px -1px rgba(17, 82, 212, 0.2), 0px 2px 4px -2px rgba(17, 82, 212, 0.2); }
        .nav-icon { width: 24px; height: 28px; flex-shrink: 0; }
        .nav-link.active .nav-icon { color: white; }
        
        .user-info { border-top: 1px solid #e2e8f0; padding: 16px; display: flex; align-items: center; gap: 12px; background: #f8fafc; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid white; }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .user-details { flex: 1; }
        .user-name { font-family: "Manrope", sans-serif; font-weight: 700; font-size: 14px; color: #0f172a; line-height: 20px; }
        .user-email { font-family: "Manrope", sans-serif; font-size: 12px; color: #64748b; line-height: 16px; }

        /* TOP NAV */
        .top-nav { background: white; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05); padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; width: 100%; }
        .top-menu { display: flex; gap: 32px; align-items: center; }
        .menu-item { padding: 10px; font-family: "Inter", sans-serif; font-size: 16px; color: #666; text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .menu-item:hover { color: #ff9800; }
        .action-group { display: flex; align-items: center; gap: 24px; }
        .search-box { display: flex; align-items: center; gap: 8px; background: #f5f7fa; padding: 0 16px; height: 40px; border-radius: 20px; width: 240px; }
        .search-box svg, .icon-button svg, .notification-bell svg { width: 24px; height: 24px; }
        .search-box span { font-weight: 500; font-size: 12px; color: #666; }
        .icon-button, .notification-bell { display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .user-dropdown { display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 4px 7px; border-radius: 8px; height: 41px; }
        .user-dropdown:hover { background: #f5f7fa; }
        .avatar-small { width: 32px; height: 32px; border-radius: 16px; background: #2e7d32; color: white; display: flex; align-items: center; justify-content: center; font-weight: 500; font-size: 12px; }
        
        /* PAGE HEADER */
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; }
        .header-text h1 { font-family: "Poppins", sans-serif; font-size: 30px; font-weight: 700; color: #1d160c; line-height: 36px; letter-spacing: -0.75px; margin-bottom: 8px; }
        .header-text p { font-size: 16px; color: #64748b; }
        .btn-back { display: flex; align-items: center; gap: 8px; text-decoration: none; color: #a17c45; font-weight: 600; font-size: 14px; }
        .btn-back:hover { text-decoration: underline; }

        /* FORM BỐ CỤC 2 CỘT */
        .form-card { background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .form-column { display: flex; flex-direction: column; gap: 20px; }
        
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-label { font-weight: 600; font-size: 14px; color: #1e293b; }
        .form-label span { color: #ef4444; }
        .form-control { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: "Inter", sans-serif; font-size: 14px; color: #0f172a; transition: all 0.2s; background: white; }
        .form-control:focus { border-color: #ff9800; outline: none; box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.1); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        
        /* UPLOAD ZONE */
        .upload-zone { border: 2px dashed #cbd5e1; border-radius: 12px; padding: 32px; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; overflow: hidden; background: #f8fafc; height: 200px; display: flex; align-items: center; justify-content: center; }
        .upload-zone:hover, .upload-zone.dragover { border-color: #ff9800; background: #fff7ed; }
        .upload-content { display: flex; flex-direction: column; align-items: center; gap: 12px; z-index: 1; }
        .upload-content svg { width: 48px; height: 48px; color: #94a3b8; }
        .upload-text { font-size: 14px; color: #64748b; }
        .upload-text strong { color: #ff9800; }
        .file-input { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 3; }
        .image-preview { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 2; }
        
        /* ACTIONS */
        .form-actions { display: flex; justify-content: flex-end; gap: 16px; margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0; }
        .btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; font-family: "Inter", sans-serif; }
        .btn-cancel { background: white; border: 1px solid #cbd5e1; color: #475569; text-decoration: none; }
        .btn-cancel:hover { background: #f1f5f9; }
        .btn-submit { background: #ff9800; border: 1px solid #ff9800; color: white; }
        .btn-submit:hover { background: #f57c00; }
        
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; margin-bottom: 24px; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; gap: 24px; }
            .top-nav { flex-wrap: wrap; justify-content: center; gap: 16px; }
            .top-menu { display: none; }
            .search-box { display: none; }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar-profile.php'; ?>  

        <main class="main-content">
            <header class="top-nav">
                <nav class="top-menu">
                    <a href="../index.php" class="menu-item">Trang chủ</a>
                    <a href="CuaHangThuCung.php" class="menu-item">Cửa hàng</a>
                    <a href="DichVu.php" class="menu-item">Dịch vụ</a>
                    <a href="SuKien.php" class="menu-item">Sự kiện</a>
                    <a href="Blog.php" class="menu-item">Blog</a>
                    <a href="LienHe.php" class="menu-item">Liên hệ</a>
                </nav>
                <div class="action-group">            
                    <div class="icon-button"><img src="../assets/icon/Basket.svg" alt="Giỏ hàng" /></div>
                    <div class="notification-bell">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z" fill="#FBC02D"/></svg>
                    </div>
                    <div class="user-dropdown">
                        <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
                    </div>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="content-wrapper">
                    
                    <div class="page-header">
                        <div class="header-text">
                            <a href="ThuCungCuaToi.php" class="btn-back">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                                Quay lại danh sách
                            </a>
                            <h1 style="margin-top: 12px;">Cập Nhật Thông Tin: <?= htmlspecialchars($petData['tenThuCung']) ?></h1>
                            <p>Thay đổi thông tin sức khỏe và lịch trình của thú cưng.</p>
                        </div>
                    </div>

                    <div class="form-card">
                        <?php if ($error_msg): ?>
                            <div class="alert alert-error">⚠️ <?= $error_msg ?></div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="form-grid">
                                <div class="form-column">
                                    <div class="form-group">
                                        <label class="form-label">Tên thú cưng <span>*</span></label>
                                        <input type="text" name="tenThuCung" class="form-control" value="<?= htmlspecialchars($petData['tenThuCung']) ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Loại thú cưng <span>*</span></label>
                                        <select name="loaiThuCung" class="form-control" required>
                                            <option value="Chó" <?= ($petData['loaiThuCung'] == 'Chó') ? 'selected' : '' ?>>Chó</option>
                                            <option value="Mèo" <?= ($petData['loaiThuCung'] == 'Mèo') ? 'selected' : '' ?>>Mèo</option>
                                            <option value="Khác" <?= ($petData['loaiThuCung'] == 'Khác') ? 'selected' : '' ?>>Khác</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Giống loài</label>
                                        <input type="text" name="giong" class="form-control" value="<?= htmlspecialchars($petData['giong']) ?>">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Giới tính</label>
                                        <select name="gioiTinh" class="form-control">
                                            <option value="Đực" <?= ($petData['gioiTinh'] == 'Đực') ? 'selected' : '' ?>>Đực</option>
                                            <option value="Cái" <?= ($petData['gioiTinh'] == 'Cái') ? 'selected' : '' ?>>Cái</option>
                                            <option value="Chưa rõ" <?= ($petData['gioiTinh'] == 'Chưa rõ') ? 'selected' : '' ?>>Chưa rõ</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Ngày sinh</label>
                                        <input type="date" name="ngaySinh" class="form-control" value="<?= htmlspecialchars($petData['ngaySinh']) ?>">
                                    </div>
                                </div>

                                <div class="form-column">
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                        <div class="form-group">
                                            <label class="form-label">Cân nặng (kg)</label>
                                            <input type="number" step="0.1" name="canNang" class="form-control" value="<?= htmlspecialchars($petData['canNang']) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Tình trạng sức khỏe</label>
                                            <select name="tinhTrangSucKhoe" class="form-control">
                                                <option value="Khỏe mạnh" <?= ($petData['tinhTrangSucKhoe'] == 'Khỏe mạnh') ? 'selected' : '' ?>>Khỏe mạnh</option>
                                                <option value="Cần theo dõi" <?= ($petData['tinhTrangSucKhoe'] == 'Cần theo dõi') ? 'selected' : '' ?>>Cần theo dõi</option>
                                                <option value="Đang bệnh" <?= ($petData['tinhTrangSucKhoe'] == 'Đang bệnh') ? 'selected' : '' ?>>Đang bệnh</option>
                                                <option value="Yếu" <?= ($petData['tinhTrangSucKhoe'] == 'Yếu') ? 'selected' : '' ?>>Yếu</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Ngày tiêm phòng tiếp theo</label>
                                        <input type="date" name="ngayTiemTiepTheo" class="form-control" value="<?= htmlspecialchars($petData['ngayTiemTiepTheo']) ?>">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Ảnh đại diện</label>
                                        <div class="upload-zone" id="uploadZone">
                                            <?php if (!empty($petData['anhThuCung'])): ?>
                                                <img src="../assets/images/pets/<?= htmlspecialchars($petData['anhThuCung']) ?>" id="imagePreview" class="image-preview" alt="Preview" style="display: block;">
                                                <div class="upload-content" id="uploadContent" style="opacity: 0;">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    <p class="upload-text"><strong>Nhấn để chọn ảnh mới</strong> hoặc kéo thả vào đây</p>
                                                </div>
                                            <?php else: ?>
                                                <img src="" id="imagePreview" class="image-preview" alt="Preview">
                                                <div class="upload-content" id="uploadContent">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    <p class="upload-text"><strong>Nhấn để tải ảnh lên</strong> hoặc kéo thả vào đây</p>
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="anhThuCung" id="fileInput" class="file-input" accept="image/*">
                                        </div>
                                        <p style="font-size: 12px; color: #64748b; margin-top: 4px;">* Để trống nếu không muốn thay đổi ảnh hiện tại.</p>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Ghi chú thêm</label>
                                        <textarea name="ghiChu" class="form-control" placeholder="Thói quen ăn uống, dị ứng, tính cách..."><?= htmlspecialchars($petData['ghiChu']) ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <a href="ThuCungCuaToi.php" class="btn btn-cancel">Hủy bỏ</a>
                                <button type="submit" class="btn btn-submit">Lưu thay đổi</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        // Xử lý kéo thả và Preview ảnh siêu mượt
        const uploadZone = document.getElementById('uploadZone');
        const fileInput = document.getElementById('fileInput');
        const imagePreview = document.getElementById('imagePreview');
        const uploadContent = document.getElementById('uploadContent');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    uploadContent.style.opacity = '0'; // Ẩn chữ đi để nhường chỗ cho ảnh
                }
                reader.readAsDataURL(file);
            }
        });

        // Hiệu ứng hover khi kéo thả
        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });
        uploadZone.addEventListener('dragleave', () => {
            uploadZone.classList.remove('dragover');
        });
        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                const event = new Event('change');
                fileInput.dispatchEvent(event);
            }
        });
    </script>
</body>
</html>