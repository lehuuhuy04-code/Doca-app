<?php
// Gọi file kết nối
require_once 'connect.php'; 

// --- 1. KHỞI TẠO BIẾN TÌM KIẾM, LỌC VÀ PHÂN TRANG ---
$tu_khoa = isset($_GET['search']) ? trim($_GET['search']) : '';
$sap_xep = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// ĐÂY LÀ CÁC BIẾN BỊ THIẾU GÂY LỖI CHIA CHO 0:
$limit = 10; // Số sản phẩm hiển thị trên 1 trang (em sửa thành 8, 12, 20 tùy ý)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$total_rows = 0;
$total_pages = 1;

// --- 2. XỬ LÝ XÓA SẢN PHẨM BẰNG MODAL ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete_prod'])) {
    $id = (int)$_POST['maSanPham'];
    if (isset($_POST['xacNhanXoa'])) {
        try {
            $sql_del = "DELETE FROM sanpham WHERE maSanPham = $id";
            if ($conn->query($sql_del) === TRUE) {
                echo "<script>alert('Đã xóa sản phẩm thành công!'); window.location.href = 'QuanLySanPham.php';</script>";
            }
        } catch (Exception $e) {
            echo "<script>alert('Lỗi: Sản phẩm này đã có trong đơn hàng, không thể xóa!');</script>";
        }
    }
}

// --- 3. LẤY DỮ LIỆU ĐỂ HIỂN THỊ (CÓ TÌM KIẾM & PHÂN TRANG) ---
$where = " WHERE 1=1 ";
if ($tu_khoa !== '') {
    $tu_khoa_safe = $conn->real_escape_string($tu_khoa);
    $where .= " AND (sp.tenSanPham LIKE '%$tu_khoa_safe%' OR sp.sku LIKE '%$tu_khoa_safe%') ";
}

try {
    // Đếm tổng số sản phẩm để chia trang
    $sql_count = "SELECT COUNT(*) as total FROM sanpham sp $where";
    $res_count = $conn->query($sql_count);
    if ($res_count) {
        $total_rows = $res_count->fetch_assoc()['total'];
        // Bây giờ đã có $limit = 10, sẽ không còn lỗi chia cho 0 nữa
        $total_pages = ceil($total_rows / $limit); 
    }

    // Lấy dữ liệu sản phẩm (Kèm ảnh)
    $sql_main = "SELECT sp.*, a.duongDanAnh 
                 FROM sanpham sp 
                 LEFT JOIN anhsanpham a ON sp.maSanPham = a.maSanPham AND a.laAnhChinh = 1 
                 $where ";

    if ($sap_xep == 'price_asc') $sql_main .= " ORDER BY sp.giaGoc ASC ";
    elseif ($sap_xep == 'price_desc') $sql_main .= " ORDER BY sp.giaGoc DESC ";
    else $sql_main .= " ORDER BY sp.maSanPham DESC ";

    // Ráp Limit và Offset vào để chỉ lấy 10 sản phẩm
    $sql_main .= " LIMIT $limit OFFSET $offset";
    
    // Gán dữ liệu vào biến (Để tương thích với mọi loại vòng lặp while của em ở HTML dưới)
    $result = $conn->query($sql_main);
    $result_pets = $result; 
    
} catch (Exception $e) {
    $result = false; 
    $result_pets = false;
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Quản lý sản phẩm</title>
    <link rel="stylesheet" href="QuanLySanPham.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="stylesheet" href="QuanLyHoSoThuCung.css" />
    
    <style>
        body, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
        
        /* CSS Modal Xóa Đen */
        .del-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .del-overlay.show { opacity: 1; visibility: visible; }
        .del-modal { background: white; width: 420px; border-radius: 16px; padding: 24px; text-align: center; transform: scale(0.95); transition: transform 0.3s; }
        .del-overlay.show .del-modal { transform: scale(1); }
        .del-confirm-box { display: flex; align-items: center; gap: 10px; background: #f8fafc; padding: 12px; border-radius: 8px; margin: 20px 0; cursor: pointer; text-align: left; }
        .btn-del-submit { background: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; width: 100%; transition: 0.2s;}
        .btn-del-submit:hover { background: #dc2626; }
        .btn-del-submit:disabled { background: #fca5a5; cursor: not-allowed; }
    </style>
  </head>
  <body>
    <div class="app-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content">
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Quản lý sản phẩm</h2>
            <div class="search-box">
              <svg class="search-icon" viewBox="0 0 24.01 27.9883" fill="none">
                <path
                  d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>
          <div class="header-right">
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M4.23222 7.19444V9.13889H6.17667V15.9444C6.17667 17.2894 6.58176 18.4844 7.39194 19.5295C8.20213 20.5747 9.25537 21.2593 10.5517 21.5833V22.2639C10.5517 22.669 10.6934 23.0133 10.977 23.2969C11.2606 23.5804 11.6049 23.7222 12.01 23.7222C12.4151 23.7222 12.7594 23.5804 13.043 23.2969C13.3266 23.0133 13.4683 22.669 13.4683 22.2639V21.5833C14.7646 21.2593 15.8179 20.5747 16.6281 19.5295C17.4382 18.4844 17.8433 17.2894 17.8433 15.9444V9.13889H19.7878V7.19444H4.23222ZM12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 9.13889H15.8989V15.9444C15.8989 17.0139 15.5181 17.9294 14.7565 18.691C13.995 19.4525 13.0794 19.8333 12.01 19.8333C10.9406 19.8333 10.025 19.4525 9.26347 18.691C8.5019 17.9294 8.12111 17.0139 8.12111 15.9444V9.13889Z"
                  fill="#475569"
                />
              </svg>
              <span class="notification-badge"></span>
            </button>
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M9.33639 4.27778L8.9475 7.38889C8.73685 7.46991 8.53836 7.56713 8.35201 7.68056C8.16567 7.79398 7.98338 7.91551 7.80514 8.04514L4.91278 6.82986L2.23917 11.4479L4.74264 13.3438C4.72644 13.4572 4.71833 13.5666 4.71833 13.6719C4.71833 13.7772 4.71833 13.8866 4.71833 14C4.71833 14.1134 4.71833 14.2228 4.71833 14.3281C4.71833 14.4334 4.72644 14.5428 4.74264 14.6563L2.23917 16.5521L4.91278 21.1701L7.80514 19.9549C7.98338 20.0845 8.16972 20.206 8.36417 20.3194C8.55861 20.4329 8.75306 20.5301 8.9475 20.6111L9.33639 23.7222H14.6836L15.0725 20.6111C15.2831 20.5301 15.4816 20.4329 15.668 20.3194C15.8543 20.206 16.0366 20.0845 16.2149 19.9549L19.1072 21.1701L21.7808 16.5521L19.2774 14.6563C19.2936 14.5428 19.3017 14.4334 19.3017 14.3281C19.3017 14.2228 19.3017 14.1134 19.3017 14C19.3017 13.8866 19.3017 13.7772 19.3017 13.6719C19.3017 13.5666 19.2855 13.4572 19.2531 13.3438L21.7565 11.4479L19.0829 6.82986L16.2149 8.04514C16.0366 7.91551 15.8503 7.79398 15.6558 7.68056C15.4614 7.56713 15.2669 7.46991 15.0725 7.38889L14.6836 4.27778H9.33639ZM11.0378 6.22222H12.9579L13.2982 8.79861C13.8005 8.92824 14.2664 9.11863 14.6958 9.36979C15.1252 9.62095 15.5181 9.92477 15.8746 10.2812L18.2808 9.28472L19.2288 10.9375L17.1385 12.5174C17.2195 12.7442 17.2762 12.9832 17.3086 13.2344C17.341 13.4855 17.3572 13.7407 17.3572 14C17.3572 14.2593 17.341 14.5145 17.3086 14.7656C17.2762 15.0168 17.2195 15.2558 17.1385 15.4826L19.2288 17.0625L18.2808 18.7153L15.8746 17.6944C15.5181 18.0671 15.1252 18.3791 14.6958 18.6302C14.2664 18.8814 13.8005 19.0718 13.2982 19.2014L12.9822 21.7778H11.0621L10.7218 19.2014C10.2195 19.0718 9.75363 18.8814 9.32424 18.6302C8.89484 18.3791 8.5019 18.0752 8.14542 17.7188L5.73917 18.7153L4.79125 17.0625L6.88153 15.5069C6.80051 15.2639 6.7438 15.0208 6.71139 14.7778C6.67898 14.5347 6.66278 14.2755 6.66278 14C6.66278 13.7407 6.67898 13.4896 6.71139 13.2465C6.7438 13.0035 6.80051 12.7604 6.88153 12.5174L4.79125 10.9375L5.73917 9.28472L8.14542 10.3056C8.5019 9.93287 8.89484 9.62095 9.32424 9.36979C9.75363 9.11863 10.2195 8.92824 10.7218 8.79861L11.0378 6.22222ZM12.0586 10.5972C12.9984 10.5972 13.8005 10.9294 14.4649 11.5938C15.1292 12.2581 15.4614 13.0602 15.4614 14C15.4614 14.9398 15.1292 15.7419 14.4649 16.4063C13.8005 17.0706 12.9984 17.4028 12.0586 17.4028C11.1026 17.4028 10.2965 17.0706 9.64021 16.4063C8.98396 15.7419 8.65583 14.9398 8.65583 14C8.65583 13.0602 8.98396 12.2581 9.64021 11.5938C10.2965 10.9294 11.1026 10.5972 12.0586 10.5972Z"
                  fill="#475569"
                />
              </svg>
            </button>
          </div>
        </header>

        <div class="content">
          <div class="toolbar">
            <div class="toolbar-spacer"></div>
            <a href="ThemSanPham.php" style="text-decoration: none;">
                <button class="add-button">
                  <svg viewBox="0 0 18 22" fill="none">
                    <path
                      d="M8.25 10.25H3.75V11.75H8.25V16.25H9.75V11.75H14.25V10.25H9.75V5.75H8.25V10.25Z"
                      fill="white"
                    />
                  </svg>
                  <span>Thêm sản phẩm</span>
                </button>
            </a>
          </div>

          <form method="GET" class="table-search" id="filterForm" style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; width: 100%;">
            
            <div style="position: relative; flex: 1; max-width: 400px; display: flex; align-items: center;">
                <input type="text" name="search" class="table-search-input" placeholder="Tìm kiếm theo tên sản phẩm..." 
                       value="<?php echo htmlspecialchars($tu_khoa); ?>" 
                       style="width: 100%; padding: 10px 15px 10px 40px; border: 1px solid #E2E8F0; border-radius: 8px; outline: none; font-family: inherit; font-size: 14px;"
                       onkeypress="if(event.keyCode == 13) { this.form.submit(); }" />
                
                <svg class="table-search-icon" viewBox="0 0 24.02 28" fill="none" style="position: absolute; left: 12px; width: 18px; height: 18px; cursor: pointer;" onclick="document.getElementById('filterForm').submit();">
                  <path d="M19.3989 5.25L13.2739 11.375C12.7878 10.9861 12.2287 10.6782 11.5968 10.4514C10.9649 10.2245 10.2924 10.1111 9.57944 10.1111C7.81324 10.1111 6.31845 10.7228 5.09507 11.9462C3.87169 13.1696 3.26 14.6644 3.26 16.4306C3.26 18.1968 3.87169 19.6916 5.09507 20.9149C6.31845 22.1383 7.81324 22.75 9.57944 22.75C11.3456 22.75 12.8404 22.1383 14.0638 20.9149C15.2872 19.6916 15.8989 18.1968 15.8989 16.4306C15.8989 15.7176 15.7855 15.0451 15.5586 14.4132C15.3318 13.7813 15.0239 13.2222 14.635 12.7361L20.76 6.61111L19.3989 5.25ZM9.57944 12.0556C10.7947 12.0556 11.8277 12.4809 12.6784 13.3316C13.5291 14.1823 13.9544 15.2153 13.9544 16.4306C13.9544 17.6458 13.5291 18.6788 12.6784 19.5295C11.8277 20.3802 10.7947 20.8056 9.57944 20.8056C8.36417 20.8056 7.33118 20.3802 6.48049 19.5295C5.62979 18.6788 5.20444 17.6458 5.20444 16.4306C5.20444 15.2153 5.62979 14.1823 6.48049 13.3316C7.33118 12.4809 8.36417 12.0556 9.57944 12.0556Z" fill="#94A3B8"/>
                </svg>
            </div>

            <div style="display: flex; align-items: center; background: white; border: 1px solid #E2E8F0; border-radius: 8px; padding: 0 12px; height: 40px; box-sizing: border-box;">
                <svg viewBox="0 0 18 22" fill="none" style="width: 14px; height: 14px; margin-right: 8px;">
                  <path d="M7.5 6.5V8H10.5V6.5H7.5ZM4.5 10.25V11.75H13.5V10.25H4.5ZM2.25 14V15.5H15.75V14H2.25Z" fill="#334155"/>
                </svg>
                <span style="font-weight: 600; color: #334155; margin-right: 5px; font-size: 14px;">Lọc:</span>
                
                <select name="sort" onchange="this.form.submit()" style="border: none; outline: none; background: transparent; padding: 0; color: #475569; font-family: inherit; font-size: 14px; cursor: pointer;">
                    <option value="newest" <?php echo $sap_xep == 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                    <option value="price_asc" <?php echo $sap_xep == 'price_asc' ? 'selected' : ''; ?>>Giá: Thấp đến cao</option>
                    <option value="price_desc" <?php echo $sap_xep == 'price_desc' ? 'selected' : ''; ?>>Giá: Cao đến thấp</option>
                </select>
            </div>
            
            <?php if($tu_khoa != '' || $sap_xep != 'newest'): ?>
                <a href="QuanLySanPham.php" style="color: #EF4444; font-size: 14px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                    <svg viewBox="0 0 24 24" fill="none" style="width: 16px; height: 16px;">
                        <path d="M18 6L6 18M6 6L18 18" stroke="#EF4444" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Bỏ lọc
                </a>
            <?php endif; ?>

          </form>

          <div class="table-container">
                <table class="products-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #e2e8f0; color: #94a3b8; font-size: 12px;">
                            <th class="checkbox-col" style="padding: 16px;"><input type="checkbox" /></th>
                            <th style="padding: 16px;">TÊN SẢN PHẨM</th>
                            <th style="padding: 16px;">GIÁ NIÊM YẾT</th>
                            <th style="padding: 16px;">SỐ LƯỢNG TỒN</th>
                            <th style="padding: 16px;">TRẠNG THÁI</th>
                            <th style="padding: 16px;">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_pets && $result_pets->num_rows > 0) {
                            while($row = $result_pets->fetch_assoc()) {
                                
                                // 1. Xử lý giá HIỂN THỊ BẢNG (Có HTML)
                                $giaBang = number_format($row['giaGoc'], 0, ',', '.') . '₫';
                                $giaChinhTruyenJS = number_format($row['giaGoc'], 0, ',', '.') . '₫';
                                $giaCuTruyenJS = ''; // Giá cũ thuần túy để truyền vào JS
                                
                                if (!empty($row['giaKhuyenMai']) || !empty($row['giaCu'])) {
                                    $giaUuDai = !empty($row['giaKhuyenMai']) ? $row['giaKhuyenMai'] : $row['giaCu'];
                                    
                                    // HTML để in ra bảng
                                    $giaBang = number_format($giaUuDai, 0, ',', '.') . '₫ <br><span style="text-decoration: line-through; font-size: 11px; color: #94a3b8;">' . number_format($row['giaGoc'], 0, ',', '.') . '₫</span>';
                                    
                                    // Dữ liệu thuần để truyền vào JS (Không có HTML)
                                    $giaChinhTruyenJS = number_format($giaUuDai, 0, ',', '.') . '₫';
                                    $giaCuTruyenJS = number_format($row['giaGoc'], 0, ',', '.') . '₫';
                                }

                                // 2. Màu trạng thái
                                $badgeClass = 'badge-success'; 
                                if ($row['trangThai'] == 'Sắp hết') $badgeClass = 'badge-warning';
                                elseif ($row['trangThai'] == 'Hết hàng') $badgeClass = 'badge-danger';

                                $anh = !empty($row['duongDanAnh']) ? '../' . $row['duongDanAnh'] : '/icon/Admin/QuanLySanPham/1.png';
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="checkbox-col" style="padding: 16px;"><input type="checkbox" /></td>
                            <td style="padding: 16px;">
                                <div class="product-info" style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?= htmlspecialchars($anh) ?>" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:8px; border: 1px solid #e2e8f0;" />
                                    <div class="product-details">
                                        <div class="product-name" style="font-weight: 700; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['tenSanPham']) ?></div>
                                        <div class="product-sku" style="font-size: 12px; color: #64748b;">SKU: <?= htmlspecialchars($row['sku']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="price" style="padding: 16px; font-weight: 700; color: #0f172a;"><?= $giaBang ?></td>
                            <td class="quantity" style="padding: 16px; font-weight: 600; color: #64748b;">--</td>
                            <td style="padding: 16px;">
                                <span class="badge <?= $badgeClass ?>" style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;"><?= htmlspecialchars($row['trangThai'] ?? 'Còn hàng') ?></span>
                            </td>
                            <td style="padding: 16px;">
                                <div class="actions" style="display:flex; gap:10px;">
                                    <a href="SuaSanPham.php?id=<?= $row['maSanPham'] ?>" class="action-btn edit-btn" style="border:none; background:none; cursor:pointer; text-decoration: none; display: flex; align-items: center;">
                                        <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#0ea5e9" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#0ea5e9"/></svg>
                                    </a>
                                    
                                    <button type="button" class="action-btn view-btn" style="border:none; background:none; cursor:pointer;"
                                            onclick="openViewProdModal('<?= htmlspecialchars(addslashes($row['tenSanPham'])) ?>', '<?= htmlspecialchars($row['sku'] ?? 'N/A') ?>', '<?= $giaChinhTruyenJS ?>', '<?= $giaCuTruyenJS ?>', '<?= htmlspecialchars($row['trangThai'] ?? 'Còn hàng') ?>', '<?= $anh ?>', '<?= htmlspecialchars(addslashes($row['moTa'] ?? 'Chưa cập nhật')) ?>', '<?= htmlspecialchars(addslashes($row['thuongHieu'] ?? 'Khác')) ?>')">
                                        <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                                    </button>
                                    
                                    <button type="button" class="action-btn delete-btn" style="border:none; background:none; cursor:pointer;"
                                            onclick="openDeleteProdModal(<?= $row['maSanPham'] ?>, '<?= htmlspecialchars(addslashes($row['tenSanPham'])) ?>')">
                                        <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 22px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #64748b;'>Không có sản phẩm nào. Hãy thêm mới!</td></tr>";
                        }
                        ?>       </tbody>
                </table>
            </div>
            <?php
            $start_item = ($total_rows > 0) ? $offset + 1 : 0;
            $end_item = min($offset + $limit, $total_rows);
            ?>
            <div class="pagination" style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #fff; border-top: 1px solid #e2e8f0; border-radius: 0 0 16px 16px;">
                <div class="pagination-info" style="font-size: 13px; font-weight: 600; color: #64748b;">
                    Hiển thị từ <?= $start_item ?> đến <?= $end_item ?> trong <?= $total_rows ?> sản phẩm
                </div>
                <div class="pagination-controls" style="display: flex; gap: 8px;">
                    <a href="?page=<?= max(1, $page-1) ?>&search=<?= $tu_khoa ?>&sort=<?= $sap_xep ?>" class="page-btn" <?= $page <= 1 ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>
                        <svg viewBox="0 0 18 24" fill="none" style="width: 14px;"><path d="M10.5 6.5L6 11L10.5 15.5L11.55 14.45L8.1 11L11.55 7.55L10.5 6.5Z" fill="#64748B"/></svg>
                    </a>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= $tu_khoa ?>&sort=<?= $sap_xep ?>" class="page-btn <?= ($page == $i) ? 'active' : '' ?>" style="padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: 700; color: <?= ($page == $i) ? '#fff' : '#64748b' ?>; background: <?= ($page == $i) ? '#ff9800' : '#f1f5f9' ?>;"><?= $i ?></a>
                    <?php endfor; ?>
                    
                    <a href="?page=<?= min($total_pages, $page+1) ?>&search=<?= $tu_khoa ?>&sort=<?= $sap_xep ?>" class="page-btn" <?= $page >= $total_pages ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>
                        <svg viewBox="0 0 18 24" fill="none" style="width: 14px;"><path d="M9.45 11L6 14.45L7.05 15.5L11.55 11L7.05 6.5L6 7.55L9.45 11Z" fill="#64748B"/></svg>
                    </a>
                </div>
            </div>
          
        </div>
      </main>
    </div>
    
    <div id="deleteProdModal" class="del-overlay">
        <div class="del-modal">
            <div style="width: 48px; height: 48px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"/></svg>
            </div>
            <h2 style="margin-bottom:10px; font-weight: 800; font-size: 18px;">Xóa sản phẩm</h2>
            <p style="color:#64748b; font-size: 14px;">Bạn sắp xóa vĩnh viễn <br><strong id="del_name" style="color: #0f172a; font-size: 16px;"></strong></p>
            
            <form action="" method="POST">
                <input type="hidden" name="action_delete_prod" value="1">
                <input type="hidden" name="maSanPham" id="del_id" value="">
                
                <label class="del-confirm-box">
                    <input type="checkbox" id="del_check" name="xacNhanXoa" onchange="document.getElementById('del_submit').disabled = !this.checked" style="width: 18px; height: 18px; accent-color: #ef4444;">
                    <span style="font-size:13px; font-weight:600; color: #334155;">Tôi xác nhận muốn xóa vĩnh viễn</span>
                </label>
                
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeDeleteProdModal()" style="flex:1; padding:10px; border-radius:8px; border:1px solid #cbd5e1; background: #fff; cursor:pointer; font-weight: 700; color: #475569;">Hủy bỏ</button>
                    <button type="submit" id="del_submit" class="btn-del-submit" disabled>Xóa vĩnh viễn</button>
                </div>
            </form>
        </div>
    </div>

    <div id="viewProdModal" class="del-overlay">
        <div class="del-modal" style="width: 480px; padding: 0; text-align: left; transform: scale(0.95);">
            <div style="position: relative; height: 240px; background: #f8fafc; display: flex; justify-content: center; align-items: center;">
                <img id="view_anh" src="" alt="Product" style="height: 100%; object-fit: contain;">
                <button onclick="closeViewProdModal()" style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.3); color: #fff; border: none; border-radius: 50%; width: 32px; height: 32px; cursor: pointer; font-weight: bold; transition: 0.2s;">✕</button>
            </div>
            <div style="padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                        <span id="view_thuongHieu" style="font-size: 12px; font-weight: 700; color: #0ea5e9; text-transform: uppercase;"></span>
                        <h2 id="view_ten" style="font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 4px;"></h2>
                    </div>
                    <span id="view_trangThai" style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #e2e8f0; color: #334155;"></span>
                </div>
                <div style="font-size: 13px; color: #64748b; margin-bottom: 16px;">Mã SKU: <strong id="view_sku" style="color: #334155;"></strong></div>
                <div id="view_gia" style="font-size: 22px; font-weight: 800; color: #ef4444; margin-bottom: 20px;"></div>
                
                <div style="background: #f8fafc; padding: 16px; border-radius: 12px; font-size: 13px; color: #475569; line-height: 1.6; max-height: 120px; overflow-y: auto;">
                    <strong style="color: #0f172a;">Mô tả chi tiết:</strong><br>
                    <span id="view_moTa"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal Xóa
        function openDeleteProdModal(id, name) {
            document.getElementById('del_id').value = id;
            document.getElementById('del_name').innerText = name;
            document.getElementById('del_check').checked = false;
            document.getElementById('del_submit').disabled = true;
            document.getElementById('deleteProdModal').classList.add('show');
        }
        function closeDeleteProdModal() {
            document.getElementById('deleteProdModal').classList.remove('show');
        }

        // Modal Xem Chi Tiết
       function openViewProdModal(ten, sku, giaChinh, giaCu, trangThai, anh, moTa, thuongHieu) {
            document.getElementById('view_ten').innerText = ten;
            document.getElementById('view_sku').innerText = sku;
            
            // Tự ghép HTML giá tiền ở đây thay vì ghép ở PHP
            let hienThiGia = giaChinh;
            if (giaCu !== '') {
                hienThiGia += ' <br><span style="text-decoration: line-through; font-size: 13px; color: #94a3b8;">' + giaCu + '</span>';
            }
            document.getElementById('view_gia').innerHTML = hienThiGia;
            
            document.getElementById('view_trangThai').innerText = trangThai;
            document.getElementById('view_anh').src = anh;
            document.getElementById('view_moTa').innerText = moTa;
            document.getElementById('view_thuongHieu').innerText = thuongHieu;
            document.getElementById('viewProdModal').classList.add('show');
        }
        function closeViewProdModal() {
            document.getElementById('viewProdModal').classList.remove('show');
        }

        // Bấm ra ngoài vùng tối thì đóng popup
        window.onclick = function(event) {
            if (event.target == document.getElementById('deleteProdModal')) { closeDeleteProdModal(); }
            if (event.target == document.getElementById('viewProdModal')) { closeViewProdModal(); }
        }
    </script>
  </body>
</html>