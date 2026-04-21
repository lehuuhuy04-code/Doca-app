<?php
require_once 'connect.php';
require_once 'auth.php'; // Đảm bảo đã đăng nhập

// 1. LẤY THÔNG TIN CÁ NHÂN CỦA NGƯỜI ĐANG ĐĂNG NHẬP
$idUser = $_SESSION['maNguoiDung'];
$sql_user = "SELECT * FROM nguoidung WHERE maNguoiDung = $idUser";
$result_user = $conn->query($sql_user);
$user_info = $result_user->fetch_assoc();

$message = "";
// 2. XỬ LÝ LƯU THÔNG TIN (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lưu hồ sơ cá nhân
    if (isset($_POST['update_profile'])) {
        $name = $conn->real_escape_string($_POST['hoVaTen']);
        $phone = $conn->real_escape_string($_POST['soDienThoai']);
        $address = $conn->real_escape_string($_POST['diaChi']);
        $dob = !empty($_POST['ngaySinh']) ? "'" . $conn->real_escape_string($_POST['ngaySinh']) . "'" : "NULL";
        $gender = $conn->real_escape_string($_POST['gioiTinh']);
        
        $sql_update = "UPDATE nguoidung SET 
                        hoVaTen='$name', 
                        soDienThoai='$phone', 
                        diaChi='$address', 
                        ngaySinh=$dob, 
                        gioiTinh='$gender' 
                      WHERE maNguoiDung=$idUser";
                      
        if ($conn->query($sql_update)) {
            $message = "Cập nhật hồ sơ cá nhân thành công!";
            // Cập nhật lại biến để hiển thị ngay lập tức
            $user_info['hoVaTen'] = $name;
            $user_info['soDienThoai'] = $phone;
            $user_info['diaChi'] = $address;
            $user_info['ngaySinh'] = $_POST['ngaySinh'];
            $user_info['gioiTinh'] = $gender;
            
            $_SESSION['hoVaTen'] = $name; // Để cập nhật Avatar Sidebar
        } else {
            $message = "Lỗi cập nhật: " . $conn->error;
        }
    }
    
    // Lưu cấu hình hệ thống (Chỉ Admin)
    if (isset($_POST['update_system']) && $_SESSION['maVaiTro'] == 1) {
        $message = "Đã lưu cấu hình thương hiệu DoCa!";
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cài đặt hệ thống - DoCa</title>
    <link rel="stylesheet" href="ThemNhanVien.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <style>
        /* Ép Main Content sát lề để Header tràn viền */
        .main-content {
            padding: 0 !important; 
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }
        
        /* Căn chỉnh lại Header chuẩn Dashboard, sát mí trên và 2 bên */
        .header {
            padding: 16px 32px !important;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            margin: 0 !important;
            box-sizing: border-box;
            flex-shrink: 0;
            z-index: 10;
        }
        
        /* Chống margin mặc định của thẻ h2 đẩy Header xuống */
        .header .page-title {
            margin: 0 !important;
        }

        /* Trả lại khoảng trống 32px cho phần nội dung cuộn phía dưới */
        .content-wrapper {
            padding: 32px;
            overflow-y: auto;
            flex: 1;
            background-color: var(--color-background);
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <?php include '../includes/header-admin.php'; ?>

            <div class="content-wrapper">
                <?php if($message): ?> 
                    <div style="padding: 16px; background: #dcfce7; color: #166534; border-radius: 12px; margin-bottom: 24px; font-weight: 500; border: 1px solid #bbf7d0;">
                        <?= $message ?>
                    </div> 
                <?php endif; ?>

                <div class="form-container" style="max-width: 900px; margin: 0 auto;">
                    <div class="form-header">
                        <h2 class="form-title">Cài đặt tài khoản</h2>
                        <p class="form-subtitle">Quản lý thông tin cá nhân và cấu hình hệ thống</p>
                    </div>

                    <form method="POST" action="" class="employee-form">
                        
                        <div class="form-section">
                            <h3 class="form-section-title">Hồ sơ cá nhân</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Họ và tên <span class="required">*</span></label>
                                    <input type="text" name="hoVaTen" class="form-control" value="<?= htmlspecialchars($user_info['hoVaTen']) ?>" required />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email đăng nhập</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($user_info['email']) ?>" readonly style="background: var(--color-neutral-200); cursor: not-allowed; color: var(--color-text-secondary);" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input type="text" name="soDienThoai" class="form-control" value="<?= htmlspecialchars($user_info['soDienThoai'] ?? '') ?>" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ngày sinh</label>
                                    <input type="date" name="ngaySinh" class="form-control" value="<?= htmlspecialchars($user_info['ngaySinh'] ?? '') ?>" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Giới tính</label>
                                    <select name="gioiTinh" class="form-control">
                                        <option value="">Chọn giới tính</option>
                                        <option value="Nam" <?= ($user_info['gioiTinh'] == 'Nam') ? 'selected' : '' ?>>Nam</option>
                                        <option value="Nữ" <?= ($user_info['gioiTinh'] == 'Nữ') ? 'selected' : '' ?>>Nữ</option>
                                        <option value="Khác" <?= ($user_info['gioiTinh'] == 'Khác') ? 'selected' : '' ?>>Khác</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input type="text" name="diaChi" class="form-control" value="<?= htmlspecialchars($user_info['diaChi'] ?? '') ?>" />
                                </div>
                            </div>
                            <div class="form-actions" style="justify-content: flex-end; padding: 16px 0 0 0;">
                                <button type="submit" name="update_profile" class="btn btn-primary">Lưu hồ sơ cá nhân</button>
                            </div>
                        </div>

                        <?php if ($_SESSION['maVaiTro'] == 1): ?>
                        <div class="form-section" style="margin-top: 32px;">
                            <h3 class="form-section-title">Cấu hình Thương hiệu (Dành cho Admin)</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Tên thương hiệu</label>
                                    <input type="text" class="form-control" value="DoCa Pet Shop" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hotline hệ thống</label>
                                    <input type="text" class="form-control" value="1900 6868" />
                                </div>
                                <div class="form-group" style="grid-column: 1 / -1;">
                                    <label class="form-label">Khẩu hiệu (Slogan)</label>
                                    <input type="text" class="form-control" value="Trao yêu thương - Nhận nụ cười" />
                                </div>
                            </div>
                            <div class="form-actions" style="justify-content: flex-end; padding: 16px 0 0 0;">
                                <button type="submit" name="update_system" class="btn btn-primary">Lưu cấu hình hệ thống</button>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="form-section" style="margin-top: 32px; border-top: 1px solid var(--color-border); padding-top: 32px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                                <div>
                                    <h3 class="form-section-title" style="margin-bottom: 4px; border: none; padding: 0;">Đăng xuất hệ thống</h3>
                                    <p style="color: var(--color-text-secondary); font-size: 14px;">Bạn sẽ cần đăng nhập lại bằng Email và Mật khẩu để truy cập.</p>
                                </div>
                                <a href="../Logout.php" style="text-decoration: none;">
                                    <button type="button" class="btn" style="background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5;">
                                        <svg viewBox="0 0 24 24" fill="none" style="width: 18px; margin-right: 8px; vertical-align: text-bottom;"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" fill="currentColor"/></svg>
                                        Đăng xuất tài khoản
                                    </button>
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>