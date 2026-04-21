<?php
require_once 'connect.php';
require_once 'auth.php'; // 1. BỌC HỆ THỐNG PHÂN QUYỀN

// 2. YÊU CẦU QUYỀN XEM TRANG ĐƠN HÀNG
requirePermission('QL_DONHANG');

// Cài đặt múi giờ
date_default_timezone_set('Asia/Ho_Chi_Minh');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_update_order'])) {
    $maDonHang_update = (int)$_POST['maDonHang_update'];
    $ttDonHang_moi = $conn->real_escape_string($_POST['trangThaiDonHang_moi']);
    $ttThanhToan_moi = $conn->real_escape_string($_POST['trangThaiThanhToan_moi']);

    $sql_update = "UPDATE donhang SET trangThaiDonHang = '$ttDonHang_moi', trangThaiThanhToan = '$ttThanhToan_moi' WHERE maDonHang = $maDonHang_update";
    
    if ($conn->query($sql_update) === TRUE) {
        // Tự động sinh Hóa Đơn nếu đơn hàng chuyển sang "Hoàn thành" và chưa có hóa đơn
        if ($ttDonHang_moi == 'Hoàn thành' && $ttThanhToan_moi == 'Đã TT') {
            $check_invoice = $conn->query("SELECT * FROM hoadon WHERE maDonHang = $maDonHang_update");
            if ($check_invoice->num_rows == 0) {
                // Tạo mã Hóa đơn tự động
                $maHDCode = "INV-" . date('Ymd') . rand(100,999);
                $sql_create_invoice = "INSERT INTO hoadon (maHoaDonCode, maDonHang, tenKhachHang, soDienThoai, tongTien, phuongThucThanhToan, trangThaiThanhToan, trangThaiHoaDon, ngayXuat) 
                SELECT '$maHDCode', maDonHang, tenNguoiNhan, sdtNhan, tongTien, phuongThucThanhToan, 'Đã TT', 'Hoàn thành', NOW() 
                FROM donhang WHERE maDonHang = $maDonHang_update";
                $conn->query($sql_create_invoice);
            }
        }
        echo "<script>alert('Cập nhật trạng thái đơn hàng thành công!'); window.location.href = 'QuanLyDonHang.php';</script>";
        exit;
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $conn->error . "');</script>";
    }
}

// --- 1. LẤY THAM SỐ TÌM KIẾM & LỌC ---
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$tab = isset($_GET['tab']) ? $conn->real_escape_string($_GET['tab']) : 'tat_ca';
$thanhToan = isset($_GET['thanhToan']) ? $conn->real_escape_string($_GET['thanhToan']) : '';

// --- 2. CẤU HÌNH PHÂN TRANG ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- 3. XÂY DỰNG TRUY VẤN LỌC ---
$where = " WHERE 1=1 ";
if ($search != '') {
    $where .= " AND (maDonCode LIKE '%$search%' OR tenNguoiNhan LIKE '%$search%' OR sdtNhan LIKE '%$search%') ";
}

if ($tab == 'cho_xac_nhan') $where .= " AND trangThaiDonHang = 'Chờ xác nhận' ";
if ($tab == 'dang_xu_ly') $where .= " AND trangThaiDonHang = 'Đang xử lý' ";
if ($tab == 'dang_giao') $where .= " AND trangThaiDonHang = 'Đang giao' ";
if ($tab == 'hoan_thanh') $where .= " AND trangThaiDonHang = 'Hoàn thành' ";
if ($tab == 'da_huy') $where .= " AND trangThaiDonHang = 'Đã hủy' ";

if ($thanhToan != '') {
    $where .= " AND trangThaiThanhToan = '$thanhToan' ";
}

// --- 4. THỐNG KÊ KPI ---
$sql_count_all = "SELECT COUNT(*) as total FROM donhang";
$total_orders = $conn->query($sql_count_all)->fetch_assoc()['total'];

$sql_count_pending = "SELECT COUNT(*) as total FROM donhang WHERE trangThaiDonHang IN ('Chờ xác nhận', 'Đang xử lý')";
$total_pending = $conn->query($sql_count_pending)->fetch_assoc()['total'];

$sql_rev_total = "SELECT SUM(tongTien) as rev FROM donhang WHERE trangThaiDonHang = 'Hoàn thành'";
$total_revenue = $conn->query($sql_rev_total)->fetch_assoc()['rev'] ?? 0;

// --- 5. TRUY VẤN LẤY DỮ LIỆU BẢNG & TÍNH SỐ TRANG ---
$sql_count = "SELECT COUNT(*) as count FROM donhang $where";
$total_rows = $conn->query($sql_count)->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);

$sql_list = "SELECT * FROM donhang $where ORDER BY maDonHang DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql_list);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý đơn hàng - DoCa</title>
    <link rel="stylesheet" href="QuanLyHoaDon.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  </head>
  <body>
    <div class="app-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content" style="background-color: #f8fafc; height: 100vh; overflow-y: auto;">
        
        <?php include '../includes/header-admin.php'; ?>

        <div class="content-wrapper" style="padding: 32px 40px; box-sizing: border-box;">
            
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px;">
              <div>
                <h2 class="page-title" style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Đơn hàng hệ thống</h2>
                <p class="page-subtitle" style="color: #64748b; margin: 0; font-size: 15px;">Theo dõi, xét duyệt và cập nhật tình trạng giao nhận</p>
              </div>            
            </div>

            <div class="kpi-section" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">
              <div class="kpi-card" style="background: #eff6ff; padding: 24px; border-radius: 12px; border: 1px solid #dbeafe;">
                <div class="kpi-header" style="color: #2563eb; font-weight: 700; font-size: 13px; margin-bottom: 12px;">TỔNG ĐƠN TRÊN HỆ THỐNG</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= $total_orders ?></div>
              </div>
              <div class="kpi-card" style="background: #fff7ed; padding: 24px; border-radius: 12px; border: 1px solid #ffedd5;">
                <div class="kpi-header" style="color: #ea580c; font-weight: 700; font-size: 13px; margin-bottom: 12px;">CẦN XỬ LÝ (Chờ duyệt)</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #ef4444;"><?= $total_pending ?></div>
              </div>
              <div class="kpi-card" style="background: #f0fdf4; padding: 24px; border-radius: 12px; border: 1px solid #dcfce7;">
                <div class="kpi-header" style="color: #16a34a; font-weight: 700; font-size: 13px; margin-bottom: 12px;">TỔNG DOANH THU ĐÃ CHỐT</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= number_format($total_revenue, 0, ',', '.') ?>₫</div>
              </div>
            </div>

            <form action="" method="GET" id="filterForm">
                <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                  <div style="position: relative; flex: 1; max-width: 450px;">
                    <svg viewBox="0 0 24 28" fill="none" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%) rotate(90deg); width: 16px; pointer-events: none;">
                      <path d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z" fill="#94A3B8"/>
                    </svg>
                    <input type="hidden" name="tab" value="<?= htmlspecialchars($tab) ?>">
                    <input type="hidden" name="page" id="page_input" value="<?= $page ?>">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm theo Mã đơn, Khách hàng, SĐT..." style="width: 100%; padding: 11px 15px 11px 40px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 14px; outline: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05);" onkeypress="if(event.keyCode == 13) { document.getElementById('page_input').value=1; this.form.submit(); }" />
                  </div>

                  <select name="thanhToan" onchange="document.getElementById('page_input').value=1; this.form.submit()" style="padding: 11px 14px; border: 1px solid #E2E8F0; border-radius: 8px; background: white; font-size: 14px; outline: none; color: #475569; font-weight: 500; cursor: pointer;">
                    <option value="">Lọc theo Thanh toán</option>
                    <option value="Đã TT" <?= $thanhToan == 'Đã TT' ? 'selected' : '' ?>>Đã thanh toán</option>
                    <option value="Chưa TT" <?= $thanhToan == 'Chưa TT' ? 'selected' : '' ?>>Chưa thanh toán</option>
                  </select>

                  <?php if($search != '' || $thanhToan != ''): ?>
                    <a href="QuanLyDonHang.php?tab=<?= $tab ?>" style="color: #EF4444; text-decoration: none; font-weight: 600; font-size: 14px; margin-left: 8px;">✕ Bỏ lọc</a>
                  <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 24px; border-bottom: 1px solid #E2E8F0; margin-bottom: 24px; padding-bottom: 2px;">
                  <?php 
                    $current_params = "";
                    if($search != '') $current_params .= "&search=".urlencode($search);
                    if($thanhToan != '') $current_params .= "&thanhToan=".urlencode($thanhToan);
                  ?>
                  <a href="?tab=tat_ca<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'tat_ca' ? '#F59E0B' : '#64748B' ?>; font-weight: <?= $tab == 'tat_ca' ? '700' : '500' ?>; border-bottom: <?= $tab == 'tat_ca' ? '2px solid #F59E0B' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Tất cả đơn</a>
                  <a href="?tab=cho_xac_nhan<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'cho_xac_nhan' ? '#F59E0B' : '#64748B' ?>; font-weight: <?= $tab == 'cho_xac_nhan' ? '700' : '500' ?>; border-bottom: <?= $tab == 'cho_xac_nhan' ? '2px solid #F59E0B' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Chờ xác nhận</a>
                  <a href="?tab=dang_xu_ly<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'dang_xu_ly' ? '#F59E0B' : '#64748B' ?>; font-weight: <?= $tab == 'dang_xu_ly' ? '700' : '500' ?>; border-bottom: <?= $tab == 'dang_xu_ly' ? '2px solid #F59E0B' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Đang xử lý</a>
                  <a href="?tab=dang_giao<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'dang_giao' ? '#F59E0B' : '#64748B' ?>; font-weight: <?= $tab == 'dang_giao' ? '700' : '500' ?>; border-bottom: <?= $tab == 'dang_giao' ? '2px solid #F59E0B' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Đang giao hàng</a>
                  <a href="?tab=hoan_thanh<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'hoan_thanh' ? '#F59E0B' : '#64748B' ?>; font-weight: <?= $tab == 'hoan_thanh' ? '700' : '500' ?>; border-bottom: <?= $tab == 'hoan_thanh' ? '2px solid #F59E0B' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Hoàn thành</a>
                  <a href="?tab=da_huy<?= $current_params ?>" style="text-decoration: none; padding-bottom: 10px; color: <?= $tab == 'da_huy' ? '#EF4444' : '#64748B' ?>; font-weight: <?= $tab == 'da_huy' ? '700' : '500' ?>; border-bottom: <?= $tab == 'da_huy' ? '2px solid #EF4444' : '2px solid transparent' ?>; font-size: 14px; transition: 0.2s;">Đã hủy</a>
                </div>
            </form>

            <div class="table-container" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05);">
              <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background-color: #1e293b;">
                  <tr>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">MÃ ĐƠN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">NGƯỜI NHẬN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">TỔNG TIỀN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">THANH TOÁN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">TRẠNG THÁI GIAO</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">NGÀY ĐẶT</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase; text-align: center;">THAO TÁC</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                      
                      <td style="padding: 20px 16px;">
                        <span style="font-weight: 800; color: #ff9800; font-size: 14px; background: #fffcf0; padding: 4px 8px; border-radius: 6px;"><?= htmlspecialchars($row['maDonCode'] ?? '#ORD-'.$row['maDonHang']) ?></span>
                      </td>
                      
                      <td style="padding: 20px 16px;">
                        <div style="font-weight: 600; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['tenNguoiNhan']) ?></div>
                        <div style="color: #64748b; font-size: 12px; margin-top: 2px;"><?= htmlspecialchars($row['sdtNhan']) ?></div>
                      </td>
                      
                      <td style="padding: 20px 16px; font-weight: 800; color: #ef4444; font-size: 15px;">
                        <?= number_format($row['tongTien'], 0, ',', '.') ?>₫
                        <div style="color: #64748b; font-size: 11px; font-weight: 500; margin-top: 2px;"><?= htmlspecialchars($row['phuongThucThanhToan']) ?></div>
                      </td>
                      
                      <td style="padding: 20px 16px;">
                        <?php if($row['trangThaiThanhToan'] == 'Đã TT'): ?>
                            <span style="background: #dcfce7; color: #166534; padding: 6px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">Đã Thanh Toán</span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #991b1b; padding: 6px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">Chưa TT</span>
                        <?php endif; ?>
                      </td>

                      <td style="padding: 20px 16px;">
                        <?php 
                          $ttColor = "background: #f1f5f9; color: #475569;";
                          if($row['trangThaiDonHang'] == 'Hoàn thành') $ttColor = "background: #d1fae5; color: #059669;";
                          if($row['trangThaiDonHang'] == 'Chờ xác nhận') $ttColor = "background: #fef3c7; color: #d97706;";
                          if($row['trangThaiDonHang'] == 'Đang xử lý') $ttColor = "background: #e0e7ff; color: #4f46e5;";
                          if($row['trangThaiDonHang'] == 'Đang giao') $ttColor = "background: #dbeafe; color: #2563eb;";
                          if($row['trangThaiDonHang'] == 'Đã hủy') $ttColor = "background: #fee2e2; color: #dc2626;";
                        ?>
                        <span style="<?= $ttColor ?> padding: 6px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;"><?= $row['trangThaiDonHang'] ?></span>
                      </td>

                      <td style="padding: 20px 16px; color: #475569; font-size: 13px;">
                        <div style="font-weight: 600; color: #334155;"><?= date('d/m/Y', strtotime($row['ngayDat'])) ?></div>
                        <div style="font-size: 11px; color: #94a3b8;"><?= date('H:i', strtotime($row['ngayDat'])) ?></div>
                      </td>

                      <td class="actions-col" style="padding: 20px 16px; text-align: center;">
                        <div class="action-buttons" style="display: flex; gap: 8px; justify-content: center;">
                          
                          <?php if (hasPermission('QL_DONHANG', 'sua')): ?>
                          <button class="action-btn" style="border:none; background:none; cursor:pointer;" title="Cập nhật trạng thái"
                                  onclick="openUpdateOrderModal(<?= $row['maDonHang'] ?>, '<?= htmlspecialchars($row['maDonCode'] ?? '#ORD-'.$row['maDonHang']) ?>', '<?= $row['trangThaiDonHang'] ?>', '<?= $row['trangThaiThanhToan'] ?>')">
                            <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z" stroke="#f59e0b" stroke-width="2"/><path d="M20.71 5.63l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83a1 1 0 000-1.41z" fill="#f59e0b"/></svg>
                          </button>
                          <?php endif; ?>
                          
                          <button class="action-btn" style="border:none; background:none; cursor:pointer;" title="Xem chi tiết đơn"
                                  onclick="openViewOrderModal('<?= htmlspecialchars($row['maDonCode'] ?? '#ORD-'.$row['maDonHang']) ?>', '<?= htmlspecialchars(addslashes($row['tenNguoiNhan'])) ?>', '<?= htmlspecialchars($row['sdtNhan']) ?>', '<?= htmlspecialchars(addslashes($row['diaChiNhan'])) ?>', '<?= number_format($row['tongTien'], 0, ',', '.') ?>₫', '<?= htmlspecialchars($row['phuongThucThanhToan']) ?>', '<?= $row['trangThaiDonHang'] ?>', '<?= $row['trangThaiThanhToan'] ?>', '<?= date('d/m/Y H:i', strtotime($row['ngayDat'])) ?>')">
                            <svg viewBox="0 0 16 16" fill="none" style="width: 20px; height: 20px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#0ea5e9" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#0ea5e9" stroke-width="1.5"/></svg>
                          </button>

                        </div>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="7" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 15px;">Không tìm thấy đơn hàng nào!</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <?php
              $start_item = ($total_rows > 0) ? $offset + 1 : 0;
              $end_item = min($offset + $limit, $total_rows);
            ?>
            <div class="pagination" style="display: flex; justify-content: space-between; align-items: center; margin-top: 24px; padding: 0 10px;">
              <div class="pagination-info" style="font-size: 14px; font-weight: 600; color: #64748b;">
                Hiển thị <?= $start_item ?> - <?= $end_item ?> của <?= $total_rows ?> đơn hàng
              </div>
              
              <div class="pagination-controls" style="display: flex; gap: 6px;">
                <a href="?page=<?= max(1, $page-1) ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>&thanhToan=<?= urlencode($thanhToan) ?>" class="page-btn" style="padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #64748b; font-weight: 600; background: #fff;" <?= ($page <= 1) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&lt;</a>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                  <a href="?page=<?= $i ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>&thanhToan=<?= urlencode($thanhToan) ?>" class="page-btn" style="padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 700; color: <?= ($page == $i) ? '#fff' : '#64748b' ?>; background: <?= ($page == $i) ? '#ff9800' : '#fff' ?>; border: 1px solid <?= ($page == $i) ? '#ff9800' : '#e2e8f0' ?>;"><?= $i ?></a>
                <?php endfor; ?>
                
                <a href="?page=<?= min($total_pages, $page+1) ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>&thanhToan=<?= urlencode($thanhToan) ?>" class="page-btn" style="padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #64748b; font-weight: 600; background: #fff;" <?= ($page >= $total_pages) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&gt;</a>
              </div>
            </div>

        </div>
      </main>
    </div>
    <style>
        .ord-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .ord-overlay.show { opacity: 1; visibility: visible; }
        .ord-modal { background: white; width: 500px; border-radius: 16px; padding: 24px; transform: scale(0.95); transition: transform 0.3s; font-family: 'Inter', sans-serif;}
        .ord-overlay.show .ord-modal { transform: scale(1); }
        .ord-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: #475569; border-bottom: 1px dashed #f1f5f9; padding-bottom: 8px;}
        .ord-row strong { color: #0f172a; text-align: right; max-width: 60%; line-height: 1.4;}
        .form-group-modal { margin-bottom: 16px; text-align: left; }
        .form-group-modal label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-control-modal { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 14px; outline: none; box-sizing: border-box; }
    </style>

    <div id="updateOrderModal" class="ord-overlay">
        <div class="ord-modal" style="width: 400px; text-align: center;">
            <div style="width: 48px; height: 48px; background: #fef3c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </div>
            <h2 style="margin-bottom:8px; font-weight: 800; font-size: 18px; color: #0f172a;">Cập nhật Đơn hàng</h2>
            <p style="color:#64748b; font-size: 14px; margin-bottom: 20px;">Mã đơn: <strong id="upd_ord_code" style="color:#0ea5e9;"></strong></p>
            
            <form action="" method="POST">
                <input type="hidden" name="action_update_order" value="1">
                <input type="hidden" name="maDonHang_update" id="upd_ord_id" value="">
                
                <div class="form-group-modal">
                    <label>Trạng thái Giao hàng</label>
                    <select name="trangThaiDonHang_moi" id="upd_ord_status" class="form-control-modal">
                        <option value="Chờ xác nhận">Chờ xác nhận</option>
                        <option value="Đang xử lý">Đang xử lý</option>
                        <option value="Đang giao">Đang giao hàng</option>
                        <option value="Hoàn thành">Hoàn thành (Giao thành công)</option>
                        <option value="Đã hủy">Đã hủy đơn</option>
                    </select>
                </div>

                <div class="form-group-modal" style="margin-bottom: 24px;">
                    <label>Trạng thái Thanh toán</label>
                    <select name="trangThaiThanhToan_moi" id="upd_pay_status" class="form-control-modal">
                        <option value="Chưa TT">Chưa thanh toán</option>
                        <option value="Đã TT">Đã thanh toán</option>
                    </select>
                </div>
                
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeUpdateOrderModal()" style="flex:1; padding:10px; border-radius:8px; border:1px solid #cbd5e1; background: #fff; cursor:pointer; font-weight: 700; color: #475569;">Hủy bỏ</button>
                    <button type="submit" style="flex:1; padding:10px; border-radius:8px; border:none; background: #f59e0b; color: white; cursor:pointer; font-weight: 700;">Lưu Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>

    <div id="viewOrderModal" class="ord-overlay">
        <div class="ord-modal">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 16px;">
                <h2 style="font-weight: 800; font-size: 18px; color: #0f172a;">Chi tiết Đơn hàng</h2>
                <button onclick="closeViewOrderModal()" style="background:none; border:none; font-size:20px; cursor:pointer; color:#94a3b8;">✕</button>
            </div>

            <div class="ord-row"><span>Mã Đơn hàng:</span><strong id="v_ord_code" style="color: #0ea5e9; background: #f0f9ff; padding: 2px 8px; border-radius: 4px;"></strong></div>
            <div class="ord-row"><span>Ngày đặt:</span><strong id="v_ord_date"></strong></div>
            <div class="ord-row"><span>Tên người nhận:</span><strong id="v_ord_name"></strong></div>
            <div class="ord-row"><span>Số điện thoại:</span><strong id="v_ord_phone"></strong></div>
            <div class="ord-row"><span>Địa chỉ giao hàng:</span><strong id="v_ord_address"></strong></div>
            
            <div style="margin: 16px 0; padding: 12px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div class="ord-row" style="border:none;"><span>Phương thức thanh toán:</span><strong id="v_ord_method"></strong></div>
                <div class="ord-row" style="border:none;"><span>Trạng thái TT:</span><strong id="v_ord_paystatus"></strong></div>
                <div class="ord-row" style="border:none; margin-bottom:0;"><span>Trạng thái Giao:</span><strong id="v_ord_status"></strong></div>
            </div>

            <div style="padding-top: 12px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; color: #0f172a; font-size: 14px;">TỔNG THANH TOÁN:</span>
                <strong id="v_ord_total" style="font-size: 22px; color: #ef4444; font-weight: 900;"></strong>
            </div>
        </div>
    </div>

    <script>
        // Modal Cập Nhật
        function openUpdateOrderModal(id, code, status, payStatus) {
            document.getElementById('upd_ord_id').value = id;
            document.getElementById('upd_ord_code').innerText = code;
            document.getElementById('upd_ord_status').value = status;
            document.getElementById('upd_pay_status').value = payStatus;
            document.getElementById('updateOrderModal').classList.add('show');
        }
        function closeUpdateOrderModal() {
            document.getElementById('updateOrderModal').classList.remove('show');
        }

        // Modal Xem Chi Tiết
        function openViewOrderModal(code, name, phone, address, total, method, status, payStatus, date) {
            document.getElementById('v_ord_code').innerText = code;
            document.getElementById('v_ord_name').innerText = name;
            document.getElementById('v_ord_phone').innerText = phone;
            document.getElementById('v_ord_address').innerText = address || 'Không có';
            document.getElementById('v_ord_method').innerText = method;
            document.getElementById('v_ord_paystatus').innerText = payStatus;
            document.getElementById('v_ord_status').innerText = status;
            document.getElementById('v_ord_total').innerText = total;
            document.getElementById('v_ord_date').innerText = date;
            document.getElementById('viewOrderModal').classList.add('show');
        }
        function closeViewOrderModal() {
            document.getElementById('viewOrderModal').classList.remove('show');
        }

        // Đóng khi click ngoài
        window.addEventListener('click', function(event) {
            if (event.target == document.getElementById('updateOrderModal')) closeUpdateOrderModal();
            if (event.target == document.getElementById('viewOrderModal')) closeViewOrderModal();
        });
    </script>
  </body>
</html>