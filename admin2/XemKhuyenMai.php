<?php
require_once 'connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ép kiểu số nguyên để bảo mật
    
    // Câu lệnh SQL lấy thông tin khuyến mãi
    $sql = "SELECT * FROM magiamgia WHERE maGiamGia = $id";
            
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $km = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy chương trình khuyến mãi!'); window.location.href='QuanLiKhuyenMai.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Không có mã ID khuyến mãi!'); window.location.href='QuanLiKhuyenMai.php';</script>";
    exit;
}

// Xử lý hiển thị Giá trị giảm
$giaTriHienThi = floatval($km['giaTriGiam']) . '%'; // Mặc định là %
if (strtolower($km['loaiGiamGia']) == 'cố định' || strtolower($km['loaiGiamGia']) == 'codinh') {
    $giaTriHienThi = number_format($km['giaTriGiam'], 0, ',', '.') . ' ₫';
}

// Xử lý hiển thị Ngày tháng
$ngayBatDau = date('d/m/Y', strtotime($km['ngayBatDau']));
$ngayKetThuc = date('d/m/Y', strtotime($km['ngayKetThuc']));

// Xử lý đường dẫn ảnh (Khuyến mãi thường không có ảnh riêng, dùng logo mặc định)
$hinhAnh = '/icon/Admin/aside/Logo.png';

// Xử lý màu sắc trạng thái (Kích hoạt -> Xanh, Ngừng kích hoạt -> Đỏ)
$trangThai = $km['trangThai'];
$is_active = ($trangThai == 'Kích hoạt');
$bg_color = $is_active ? '#F0FDF4' : '#FEF2F2';
$dot_color = $is_active ? '#22C55E' : '#EF4444';
$text_color = $is_active ? '#166534' : '#991B1B';

// Lấy thông tin số lượng
$soLuongDaDung = $km['soLuongDaDung'] ?? 0;
$soLuongToiDa = empty($km['soLuongToiDa']) ? 'Không giới hạn' : $km['soLuongToiDa'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Khuyến mãi - <?= htmlspecialchars($km['tenChuongTrinh']) ?></title>
    <link rel="stylesheet" href="XemSanPham.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="modal-backdrop">
        <div class="modal-window">
            <header class="modal-header">
                <div class="header-content">
                    <div class="header-icon" style="background-color: #FEF3C7;">
                        <svg width="30" height="36" viewBox="0 0 24 24" fill="none" style="transform: scale(1.1)">
                            <path d="M21 11.5C21 12.3284 21.6716 13 22.5 13V18C22.5 19.1046 21.6046 20 20.5 20H3.5C2.39543 20 1.5 19.1046 1.5 18V13C2.32843 13 3 12.3284 3 11.5C3 10.6716 2.32843 10 1.5 10V5C1.5 3.89543 2.39543 3 3.5 3H20.5C21.6046 3 22.5 3.89543 22.5 5V10C21.6716 10 21 10.6716 21 11.5Z" stroke="#D97706" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9 9L15 15M15 9L9 15" stroke="#D97706" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="header-text">
                        <h1 class="modal-title">Chi tiết Khuyến mãi (Chế độ xem)</h1>
                        <p class="modal-subtitle">Xem thông tin hệ thống của mã giảm giá</p>
                    </div>
                </div>
                <a href="QuanLiKhuyenMai.php" class="close-button" aria-label="Đóng" style="text-decoration: none;">
                    <svg width="24" height="28" viewBox="0 0 24.02 28" fill="none">
                        <path d="M6.56556 7.19444L5.20444 8.55556L10.6489 14L5.20444 19.4444L6.56556 20.8056L12.01 15.3611L17.4544 20.8056L18.8156 19.4444L13.3711 14L18.8156 8.55556L17.4544 7.19444L12.01 12.6389L6.56556 7.19444Z" fill="#554434" transform="scale(1, -1) translate(0, -28)"/>
                    </svg>
                </a>
            </header>

            <div class="modal-content">
                <div class="content-grid">
                    <div class="left-column">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('<?= htmlspecialchars($hinhAnh) ?>'); background-size: contain; background-repeat: no-repeat; background-position: center; background-color: #F8FAFC;"></div>
                            <div class="zoom-overlay">
                                <svg width="24" height="28" viewBox="0 0 24.02 28" fill="none">
                                    <path d="M19.3989 5.25L13.2739 11.375C12.7878 10.9861 12.2287 10.6782 11.5968 10.4514C10.9649 10.2245 10.2924 10.1111 9.57944 10.1111C7.81324 10.1111 6.31845 10.7228 5.09507 11.9462C3.87169 13.1696 3.26 14.6644 3.26 16.4306C3.26 18.1968 3.87169 19.6916 5.09507 20.9149C6.31845 22.1383 7.81324 22.75 9.57944 22.75C11.3456 22.75 12.8404 22.1383 14.0638 20.9149C15.2872 19.6916 15.8989 18.1968 15.8989 16.4306C15.8989 15.7176 15.7855 15.0451 15.5586 14.4132C15.3318 13.7813 15.0239 13.2222 14.635 12.7361L20.76 6.61111L19.3989 5.25ZM9.57944 12.0556C10.7947 12.0556 11.8277 12.4809 12.6784 13.3316C13.5291 14.1823 13.9544 15.2153 13.9544 16.4306C13.9544 17.6458 13.5291 18.6788 12.6784 19.5295C11.8277 20.3802 10.7947 20.8056 9.57944 20.8056C8.36417 20.8056 7.33118 20.3802 6.48049 19.5295C5.62979 18.6788 5.20444 17.6458 5.20444 16.4306C5.20444 15.2153 5.62979 14.1823 6.48049 13.3316C7.33118 12.4809 8.36417 12.0556 9.57944 12.0556ZM8.60722 13.5139V15.4583H6.66278V17.4028H8.60722V19.3472H10.5517V17.4028H12.4961V15.4583H10.5517V13.5139H8.60722Z" fill="#554434" transform="scale(1, -1) translate(0, -28)"/>
                                </svg>
                            </div>
                        </div>

                        <div class="status-badge" style="background: <?= $bg_color ?>;">
                            <span class="status-indicator" style="background: <?= $dot_color ?>;"></span>
                            <span class="status-text" style="color: <?= $text_color ?>;">
                                TRẠNG THÁI: <?= mb_strtoupper($trangThai) ?>
                            </span>
                        </div>
                    </div>

                    <div class="right-column">
                        <div class="brand-title">
                            <p class="brand" style="color: #D97706; font-size: 16px;">MÃ CODE: <?= mb_strtoupper(htmlspecialchars($km['maCode'])) ?></p>
                            <h2 class="product-title"><?= htmlspecialchars($km['tenChuongTrinh']) ?></h2>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <p class="info-label">Loại khuyến mãi</p>
                                <span class="info-badge" style="background: #FEF3C7; color: #D97706;"><?= htmlspecialchars($km['loaiGiamGia']) ?></span>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Giá trị giảm</p>
                                <p class="info-price" style="color: #EF4444;"><?= $giaTriHienThi ?></p>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Phạm vi áp dụng</p>
                                <p class="info-value"><?= htmlspecialchars($km['phamViApDung']) ?></p>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Thời hạn áp dụng</p>
                                <p class="info-quantity" style="font-size: 13px;"><?= $ngayBatDau ?> - <?= $ngayKetThuc ?></p>
                            </div>
                        </div>

                        <div class="description-section">
                            <p class="description-label">Điều kiện & Mô tả chi tiết</p>
                            <p class="description-text" style="line-height: 1.6;">
                                <?= nl2br(htmlspecialchars($km['moTa'] ?? 'Chưa có thông tin mô tả chi tiết.')) ?>
                            </p>
                        </div>
                        
                        <?php if($km['gioiHanMotKhach'] == 1): ?>
                        <div class="description-section" style="margin-top: 15px;">
                            <p class="description-text" style="line-height: 1.6; color: #DC2626; font-style: italic;">
                                * Lưu ý: Khuyến mãi này giới hạn mỗi khách hàng chỉ được sử dụng 1 lần.
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <footer class="modal-footer">
                <div class="footer-content">
                    <div class="metadata">
                        <div class="metadata-item">
                            <svg width="14" height="16" viewBox="0 0 14.02 16" fill="none">
                                <path d="M7.01 3C6.31556 3 5.66509 3.13194 5.05861 3.39583C4.45213 3.65972 3.92435 4.0162 3.47528 4.46528C3.0262 4.91435 2.66972 5.44213 2.40583 6.04861C2.14194 6.65509 2.01 7.30556 2.01 8C2.01 8.69444 2.14194 9.34491 2.40583 9.95139C2.66972 10.5579 3.0262 11.0856 3.47528 11.5347C3.92435 11.9838 4.45213 12.3403 5.05861 12.6042C5.66509 12.8681 6.31556 13 7.01 13C7.76926 13 8.48917 12.838 9.16972 12.5139C9.85028 12.1898 10.4267 11.7315 10.8989 11.1389V12.4444H12.01V9.11111H8.67667V10.2222H10.2044C9.82481 10.7407 9.35722 11.1481 8.80167 11.4444C8.24611 11.7407 7.64889 11.8889 7.01 11.8889C5.92667 11.8889 5.00769 11.5116 4.25306 10.7569C3.49843 10.0023 3.12111 9.08333 3.12111 8C3.12111 6.91667 3.49843 5.99769 4.25306 5.24306C5.00769 4.48843 5.92667 4.11111 7.01 4.11111C7.98222 4.11111 8.83176 4.42593 9.55861 5.05556C10.2855 5.68519 10.7137 6.48148 10.8433 7.44444H11.9822C11.8433 6.17593 11.2994 5.11806 10.3503 4.27083C9.4012 3.42361 8.28778 3 7.01 3ZM8.56556 5.66667L6.45444 7.77778V10.7778H7.56556V8.22222L9.34333 6.44444L8.56556 5.66667Z" fill="#554434" fill-opacity="0.4"/>
                            </svg>
                            <span class="metadata-text">ID hệ thống: <strong>#<?= $km['maGiamGia'] ?></strong></span>
                        </div>
                        <div class="metadata-item">
                            <svg width="14" height="16" viewBox="0 0 14.02 16" fill="none">
                                <path d="M6.42667 6.02778L9.56556 9.16667L8.77389 9.95833L6.42667 7.61111L5.26 8.77778L4.46833 7.98611L6.42667 6.02778ZM7.01 2.44444C5.72296 2.76852 4.66046 3.50694 3.8225 4.65972C2.98454 5.8125 2.56556 7.09259 2.56556 8.5V11.8889L7.01 13.5556L11.4544 11.8889V8.5C11.4544 7.09259 11.0355 5.8125 10.1975 4.65972C9.35954 3.50694 8.29704 2.76852 7.01 2.44444ZM7.01 3.61111C7.97296 3.91667 8.76926 4.52778 9.39889 5.44444C10.0285 6.36111 10.3433 7.37963 10.3433 8.5V11.125L7.01 12.375L3.67667 11.125V8.5C3.67667 7.37963 3.99148 6.36111 4.62111 5.44444C5.25074 4.52778 6.04704 3.91667 7.01 3.61111Z" fill="#554434" fill-opacity="0.4"/>
                            </svg>
                            <span class="metadata-text">Đã sử dụng: <strong><?= $soLuongDaDung ?> / <?= $soLuongToiDa ?></strong></span>
                        </div>
                    </div>
                    
                    <a href="QuanLiKhuyenMai.php" style="text-decoration: none;">
                        <button type="button" class="action-button">
                            <span>Đóng cửa sổ</span>
                            <svg width="24" height="28" viewBox="0 0 24.02 28" fill="none">
                                <path d="M16.069 13.0278H4.23222V14.9722H16.069L10.6246 20.4167L12.01 21.7778L19.7878 14L12.01 6.22222L10.6246 7.58333L16.069 13.0278Z" fill="white" transform="scale(1, -1) translate(0, -28)"/>
                            </svg>
                        </button>
                    </a>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>