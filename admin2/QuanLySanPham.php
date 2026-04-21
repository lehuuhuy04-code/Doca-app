<?php
// Gọi file kết nối
require_once 'connect.php'; 
require_once 'auth.php'; // 1. BỌC HỆ THỐNG PHÂN QUYỀN

// 2. YÊU CẦU QUYỀN XEM TRANG
requirePermission('QL_SANPHAM');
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
        <?php include '../includes/header-admin.php'; ?>

        <div class="content">
          <div class="toolbar">
            <div class="toolbar-spacer"></div>
            
            <?php if (hasPermission('QL_SANPHAM', 'them')): ?>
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
            <?php endif; ?>
            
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
                                    
                                    <?php if (hasPermission('QL_SANPHAM', 'sua')): ?>
                                    <a href="SuaSanPham.php?id=<?= $row['maSanPham'] ?>" class="action-btn edit-btn" style="border:none; background:none; cursor:pointer; text-decoration: none; display: flex; align-items: center;">
                                        <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#0ea5e9" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#0ea5e9"/></svg>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="action-btn view-btn" style="border:none; background:none; cursor:pointer;"
                                            onclick="openViewProdModal('<?= htmlspecialchars(addslashes($row['tenSanPham'])) ?>', '<?= htmlspecialchars($row['sku'] ?? 'N/A') ?>', '<?= $giaChinhTruyenJS ?>', '<?= $giaCuTruyenJS ?>', '<?= htmlspecialchars($row['trangThai'] ?? 'Còn hàng') ?>', '<?= $anh ?>', '<?= htmlspecialchars(addslashes($row['moTa'] ?? 'Chưa cập nhật')) ?>', '<?= htmlspecialchars(addslashes($row['thuongHieu'] ?? 'Khác')) ?>')">
                                        <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                                    </button>
                                    
                                    <?php if (hasPermission('QL_SANPHAM', 'xoa')): ?>
                                    <button type="button" class="action-btn delete-btn" style="border:none; background:none; cursor:pointer;"
                                            onclick="openDeleteProdModal(<?= $row['maSanPham'] ?>, '<?= htmlspecialchars(addslashes($row['tenSanPham'])) ?>')">
                                        <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 22px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                                    </button>
                                    <?php endif; ?>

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
                        <span id="view_thuongHieu" style="font-size: 12px; font-weight: 700; color: #ff9800; text-transform: uppercase;"></span>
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