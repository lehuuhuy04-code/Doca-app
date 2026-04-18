<?php
require_once 'connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ép kiểu số nguyên để bảo mật
    
    // Nâng cấp lệnh SQL: Lấy thông tin sản phẩm + Tên danh mục + Đường dẫn ảnh chính
    $sql = "SELECT s.*, d.tenDanhMuc, a.duongDanAnh 
            FROM sanpham s 
            LEFT JOIN danhmucsanpham d ON s.maDanhMuc = d.maDanhMuc 
            LEFT JOIN anhsanpham a ON s.maSanPham = a.maSanPham AND a.laAnhChinh = 1
            WHERE s.maSanPham = $id";
            
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $sp = $result->fetch_assoc();
    } else {
        echo "<script>alert('Không tìm thấy sản phẩm!'); window.location.href='QuanLySanPham.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Không có mã sản phẩm!'); window.location.href='QuanLySanPham.php';</script>";
    exit;
}

// Xử lý đường dẫn ảnh (Nếu không có ảnh thì lấy ảnh mặc định)
$hinhAnh = !empty($sp['duongDanAnh']) ? '../' . $sp['duongDanAnh'] : '/icon/Admin/QuanLySanPham/1.png';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết - <?= htmlspecialchars($sp['tenSanPham']) ?></title>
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
                    <div class="header-icon">
                        <svg width="30" height="36" viewBox="0 0 30 36" fill="none">
                            <path d="M15 13C15 13 15.3906 13 16.1719 13C16.9531 13 17.8906 13.5469 18.9844 14.6406C20.0781 15.7344 20.625 17.0625 20.625 18.625C20.625 20.1875 20.0781 21.5156 18.9844 22.6094C17.8906 23.7031 16.5625 24.25 15 24.25C13.4375 24.25 12.1094 23.7031 11.0156 22.6094C9.92188 21.5156 9.375 20.1875 9.375 18.625C9.375 17.0625 9.92188 15.7344 11.0156 14.6406C12.1094 13.5469 13.4375 13 15 13ZM15 15.25C15 15.25 14.7656 15.25 14.2969 15.25C13.8281 15.25 13.2656 15.5781 12.6094 16.2344C11.9531 16.8906 11.625 17.6875 11.625 18.625C11.625 19.5625 11.9531 20.3594 12.6094 21.0156C13.2656 21.6719 14.0625 22 15 22C15.9375 22 16.7344 21.6719 17.3906 21.0156C18.0469 20.3594 18.375 19.5625 18.375 18.625C18.375 17.6875 18.0469 16.8906 17.3906 16.2344C16.7344 15.5781 15.9375 15.25 15 15.25ZM15 9.25C15 9.25 14.2396 9.25 12.7188 9.25C11.1979 9.25 9.1875 10.099 6.6875 11.7969C4.1875 13.4948 2.375 15.7708 1.25 18.625C2.375 21.4792 4.1875 23.7552 6.6875 25.4531C9.1875 27.151 11.9583 28 15 28C18.0417 28 20.8125 27.151 23.3125 25.4531C25.8125 23.7552 27.625 21.4792 28.75 18.625C27.625 15.7708 25.8125 13.4948 23.3125 11.7969C20.8125 10.099 18.0417 9.25 15 9.25ZM15 11.75C15 11.75 15.5885 11.75 16.7656 11.75C17.9427 11.75 19.5156 12.3698 21.4844 13.6094C23.4531 14.849 24.9583 16.5208 26 18.625C24.9583 20.7292 23.4531 22.401 21.4844 23.6406C19.5156 24.8802 17.3542 25.5 15 25.5C12.6458 25.5 10.4844 24.8802 8.51562 23.6406C6.54688 22.401 5.04167 20.7292 4 18.625C5.04167 16.5208 6.54688 14.849 8.51562 13.6094C10.4844 12.3698 12.6458 11.75 15 11.75Z" fill="#FF9800"/>
                        </svg>
                    </div>
                    <div class="header-text">
                        <h1 class="modal-title">Chi tiết sản phẩm (Chế độ xem)</h1>
                        <p class="modal-subtitle">Xem thông tin hệ thống của sản phẩm</p>
                    </div>
                </div>
                <a href="QuanLySanPham.php" class="close-button" aria-label="Đóng" style="text-decoration: none;">
                    <svg width="24" height="28" viewBox="0 0 24.02 28" fill="none">
                        <path d="M6.56556 7.19444L5.20444 8.55556L10.6489 14L5.20444 19.4444L6.56556 20.8056L12.01 15.3611L17.4544 20.8056L18.8156 19.4444L13.3711 14L18.8156 8.55556L17.4544 7.19444L12.01 12.6389L6.56556 7.19444Z" fill="#554434" transform="scale(1, -1) translate(0, -28)"/>
                    </svg>
                </a>
            </header>

            <div class="modal-content">
                <div class="content-grid">
                    <div class="left-column">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('<?= htmlspecialchars($hinhAnh) ?>'); background-size: cover; background-position: center;"></div>
                            <div class="zoom-overlay">
                                <svg width="24" height="28" viewBox="0 0 24.02 28" fill="none">
                                    <path d="M19.3989 5.25L13.2739 11.375C12.7878 10.9861 12.2287 10.6782 11.5968 10.4514C10.9649 10.2245 10.2924 10.1111 9.57944 10.1111C7.81324 10.1111 6.31845 10.7228 5.09507 11.9462C3.87169 13.1696 3.26 14.6644 3.26 16.4306C3.26 18.1968 3.87169 19.6916 5.09507 20.9149C6.31845 22.1383 7.81324 22.75 9.57944 22.75C11.3456 22.75 12.8404 22.1383 14.0638 20.9149C15.2872 19.6916 15.8989 18.1968 15.8989 16.4306C15.8989 15.7176 15.7855 15.0451 15.5586 14.4132C15.3318 13.7813 15.0239 13.2222 14.635 12.7361L20.76 6.61111L19.3989 5.25ZM9.57944 12.0556C10.7947 12.0556 11.8277 12.4809 12.6784 13.3316C13.5291 14.1823 13.9544 15.2153 13.9544 16.4306C13.9544 17.6458 13.5291 18.6788 12.6784 19.5295C11.8277 20.3802 10.7947 20.8056 9.57944 20.8056C8.36417 20.8056 7.33118 20.3802 6.48049 19.5295C5.62979 18.6788 5.20444 17.6458 5.20444 16.4306C5.20444 15.2153 5.62979 14.1823 6.48049 13.3316C7.33118 12.4809 8.36417 12.0556 9.57944 12.0556ZM8.60722 13.5139V15.4583H6.66278V17.4028H8.60722V19.3472H10.5517V17.4028H12.4961V15.4583H10.5517V13.5139H8.60722Z" fill="#554434" transform="scale(1, -1) translate(0, -28)"/>
                                </svg>
                            </div>
                        </div>

                        <div class="status-badge" style="background: <?= ($sp['trangThai'] == 'Còn hàng') ? '#F0FDF4' : '#FEF2F2' ?>;">
                            <span class="status-indicator" style="background: <?= ($sp['trangThai'] == 'Còn hàng') ? '#22C55E' : '#EF4444' ?>;"></span>
                            <span class="status-text" style="color: <?= ($sp['trangThai'] == 'Còn hàng') ? '#166534' : '#991B1B' ?>;">
                                TÌNH TRẠNG: <?= mb_strtoupper($sp['trangThai']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="right-column">
                        <div class="brand-title">
                            <p class="brand">THƯƠNG HIỆU: <?= mb_strtoupper(htmlspecialchars($sp['thuongHieu'] ?? 'Đang cập nhật')) ?></p>
                            <h2 class="product-title"><?= htmlspecialchars($sp['tenSanPham']) ?></h2>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <p class="info-label">Loại sản phẩm</p>
                                <span class="info-badge"><?= htmlspecialchars($sp['tenDanhMuc'] ?? 'Chưa phân loại') ?></span>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Mã SKU</p>
                                <p class="info-value"><?= htmlspecialchars($sp['sku']) ?></p>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Giá niêm yết</p>
                                <p class="info-price"><?= number_format($sp['giaGoc'], 0, ',', '.') ?>đ</p>
                            </div>
                            <div class="info-item">
                                <p class="info-label">Xuất xứ</p>
                                <p class="info-quantity"><?= htmlspecialchars($sp['xuatXu'] ?? 'Đang cập nhật') ?></p>
                            </div>
                        </div>

                        <div class="description-section">
                            <p class="description-label">Mô tả chi tiết</p>
                            <p class="description-text" style="line-height: 1.6;">
                                <?= nl2br(htmlspecialchars($sp['moTa'] ?? 'Chưa có thông tin mô tả cho sản phẩm này.')) ?>
                            </p>
                        </div>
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
                            <span class="metadata-text">ID hệ thống: <strong>#<?= $sp['maSanPham'] ?></strong></span>
                        </div>
                        <div class="metadata-item">
                            <svg width="14" height="16" viewBox="0 0 14.02 16" fill="none">
                                <path d="M6.42667 6.02778L9.56556 9.16667L8.77389 9.95833L6.42667 7.61111L5.26 8.77778L4.46833 7.98611L6.42667 6.02778ZM7.01 2.44444C5.72296 2.76852 4.66046 3.50694 3.8225 4.65972C2.98454 5.8125 2.56556 7.09259 2.56556 8.5V11.8889L7.01 13.5556L11.4544 11.8889V8.5C11.4544 7.09259 11.0355 5.8125 10.1975 4.65972C9.35954 3.50694 8.29704 2.76852 7.01 2.44444ZM7.01 3.61111C7.97296 3.91667 8.76926 4.52778 9.39889 5.44444C10.0285 6.36111 10.3433 7.37963 10.3433 8.5V11.125L7.01 12.375L3.67667 11.125V8.5C3.67667 7.37963 3.99148 6.36111 4.62111 5.44444C5.25074 4.52778 6.04704 3.91667 7.01 3.61111Z" fill="#554434" fill-opacity="0.4"/>
                            </svg>
                            <span class="metadata-text">Đã bán: <strong><?= htmlspecialchars($sp['soLuongDaBan']) ?> sản phẩm</strong></span>
                        </div>
                    </div>
                    <a href="QuanLySanPham.php" style="text-decoration: none;">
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