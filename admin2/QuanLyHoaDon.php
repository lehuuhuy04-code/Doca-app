<?php
require_once 'connect.php';

// Cài đặt múi giờ và ngày
date_default_timezone_set('Asia/Ho_Chi_Minh');
$today = date('Y-m-d');

// --- 1. LẤY THAM SỐ TÌM KIẾM & LỌC ---
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$trangThai = isset($_GET['trangThai']) ? $conn->real_escape_string($_GET['trangThai']) : '';
$thanhToan = isset($_GET['thanhToan']) ? $conn->real_escape_string($_GET['thanhToan']) : '';

// --- 2. CẤU HÌNH PHÂN TRANG ---
$limit = 10; // Số hóa đơn trên 1 trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- 3. XÂY DỰNG TRUY VẤN LỌC ---
$where = " WHERE 1=1 ";
if ($search != '') {
    $where .= " AND (maHoaDonCode LIKE '%$search%' OR tenKhachHang LIKE '%$search%' OR soDienThoai LIKE '%$search%') ";
}
if ($trangThai != '') {
    $where .= " AND trangThaiHoaDon = '$trangThai' ";
}
if ($thanhToan != '') {
    $where .= " AND trangThaiThanhToan = '$thanhToan' ";
}

// --- 4. TÍNH NĂNG XUẤT EXCEL (Chạy trước khi render HTML) ---
if (isset($_GET['action']) && $_GET['action'] == 'export_excel') {
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=BaoCaoHoaDon_" . date('d_m_Y') . ".xls");
    
    echo "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:x='urn:schemas-microsoft-com:office:excel' xmlns='http://www.w3.org/TR/REC-html40'>";
    echo "<head><meta charset='utf-8'></head><body>";
    echo "<h2 style='text-align:center;'>BÁO CÁO HÓA ĐƠN DOCA - NGÀY ".date('d/m/Y')."</h2>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: center;'>";
    echo "<tr style='background-color: #f59e0b; color: white;'><th>STT</th><th>Mã HĐ</th><th>Khách hàng</th><th>Số điện thoại</th><th>Tổng tiền (VND)</th><th>Thanh toán</th><th>Trạng thái</th><th>Ngày xuất</th></tr>";
    
    $sql_export = "SELECT * FROM hoadon $where ORDER BY maHoaDon DESC";
    $res_export = $conn->query($sql_export);
    $stt = 1;
    if($res_export && $res_export->num_rows > 0) {
        while($rowE = $res_export->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$stt++."</td>";
            echo "<td>".$rowE['maHoaDonCode']."</td>";
            echo "<td>".$rowE['tenKhachHang']."</td>";
            echo "<td>'".$rowE['soDienThoai']."</td>"; // Thêm nháy đơn để Excel không mất số 0 đầu
            echo "<td>".$rowE['tongTien']."</td>";
            echo "<td>".$rowE['trangThaiThanhToan']."</td>";
            echo "<td>".$rowE['trangThaiHoaDon']."</td>";
            echo "<td>".date('d/m/Y H:i', strtotime($rowE['ngayXuat']))."</td>";
            echo "</tr>";
        }
    }
    echo "</table></body></html>";
    exit; // Dừng chạy đoạn HTML bên dưới để tải file về
}

// --- 5. THỐNG KÊ KPI ---
$sql_count_today = "SELECT COUNT(*) as total FROM hoadon WHERE DATE(ngayXuat) = '$today'";
$total_today = $conn->query($sql_count_today)->fetch_assoc()['total'];

$sql_rev_today = "SELECT SUM(tongTien) as rev FROM hoadon WHERE DATE(ngayXuat) = '$today' AND trangThaiThanhToan = 'Đã TT'";
$rev_today = $conn->query($sql_rev_today)->fetch_assoc()['rev'] ?? 0;

$sql_canceled = "SELECT COUNT(*) as total FROM hoadon WHERE trangThaiHoaDon = 'Đã hủy'";
$total_canceled = $conn->query($sql_canceled)->fetch_assoc()['total'];

// --- 6. TRUY VẤN LẤY DỮ LIỆU BẢNG & TÍNH SỐ TRANG ---
$sql_count = "SELECT COUNT(*) as count FROM hoadon $where";
$total_rows = $conn->query($sql_count)->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);

$sql_list = "SELECT * FROM hoadon $where ORDER BY maHoaDon DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql_list);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Hóa đơn - DoCa</title>
    <link rel="stylesheet" href="QuanLyHoaDon.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  </head>
  <body>
    <div class="app-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content" style="background-color: #f8fafc; height: 100vh; overflow-y: auto;">
        
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Quản lý hóa đơn</h2>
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


        <div class="content-wrapper" style="padding: 32px 40px; box-sizing: border-box;">
            
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px;">
              <div>
                <h2 class="page-title" style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Quản lý hóa đơn khách hàng</h2>
                <p class="page-subtitle" style="color: #64748b; margin: 0; font-size: 15px;">Theo dõi, in ấn và xuất dữ liệu các giao dịch của khách hàng</p>
              </div>
              <div class="header-actions" style="display: flex; gap: 12px;">
                <a href="?action=export_excel&search=<?= urlencode($search) ?>&trangThai=<?= urlencode($trangThai) ?>&thanhToan=<?= urlencode($thanhToan) ?>" class="btn btn-outline" style="padding: 10px 20px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; font-weight: 600; color: #334155; cursor: pointer; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M14 3H17V6H14V3ZM3 9H17V11H3V9ZM3 14H11V16H3V14Z" fill="#16a34a"/>
                  </svg>
                  Xuất báo cáo Excel
                </a>
              </div>
            </div>

            <div class="kpi-section" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">
              <div class="kpi-card" style="background: #fff7ed; padding: 24px; border-radius: 12px; border: 1px solid #ffedd5;">
                <div class="kpi-header" style="color: #ea580c; font-weight: 700; font-size: 13px; margin-bottom: 12px;">TỔNG HÓA ĐƠN HÔM NAY</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= $total_today ?></div>
              </div>

              <div class="kpi-card" style="background: #fff7ed; padding: 24px; border-radius: 12px; border: 1px solid #ffedd5;">
                <div class="kpi-header" style="color: #ea580c; font-weight: 700; font-size: 13px; margin-bottom: 12px;">DOANH THU HÔM NAY</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= number_format($rev_today, 0, ',', '.') ?>₫</div>
              </div>

              <div class="kpi-card" style="background: #fef2f2; padding: 24px; border-radius: 12px; border: 1px solid #fee2e2;">
                <div class="kpi-header" style="color: #dc2626; font-weight: 700; font-size: 13px; margin-bottom: 12px;">ĐƠN ĐÃ HỦY</div>
                <div class="kpi-value" style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= $total_canceled ?></div>
              </div>
            </div>

            <form action="" method="GET" id="filterForm">
                <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                  
                  <div style="position: relative; flex: 1; max-width: 450px;">
                    <svg viewBox="0 0 24 28" fill="none" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%) rotate(90deg); width: 16px; pointer-events: none;">
                      <path d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z" fill="#94A3B8"/>
                    </svg>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm kiếm theo Mã HĐ, Tên khách, SĐT..." style="width: 100%; padding: 11px 15px 11px 40px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 14px; outline: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05);" onkeypress="if(event.keyCode == 13) this.form.submit();" />
                  </div>

                  <select name="trangThai" onchange="this.form.submit()" style="padding: 11px 14px; border: 1px solid #E2E8F0; border-radius: 8px; background: white; font-size: 14px; outline: none; color: #475569; font-weight: 500; cursor: pointer;">
                    <option value="">Lọc theo Trạng thái Đơn</option>
                    <option value="Hoàn thành" <?= $trangThai == 'Hoàn thành' ? 'selected' : '' ?>>Hoàn thành</option>
                    <option value="Chờ xác nhận" <?= $trangThai == 'Chờ xác nhận' ? 'selected' : '' ?>>Chờ xác nhận</option>
                    <option value="Đang giao" <?= $trangThai == 'Đang giao' ? 'selected' : '' ?>>Đang giao</option>
                    <option value="Đã hủy" <?= $trangThai == 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                  </select>

                  <select name="thanhToan" onchange="this.form.submit()" style="padding: 11px 14px; border: 1px solid #E2E8F0; border-radius: 8px; background: white; font-size: 14px; outline: none; color: #475569; font-weight: 500; cursor: pointer;">
                    <option value="">Lọc theo Thanh toán</option>
                    <option value="Đã TT" <?= $thanhToan == 'Đã TT' ? 'selected' : '' ?>>Đã thanh toán</option>
                    <option value="Chưa TT" <?= $thanhToan == 'Chưa TT' ? 'selected' : '' ?>>Chưa thanh toán</option>
                  </select>

                  <?php if($search != '' || $trangThai != '' || $thanhToan != ''): ?>
                    <a href="QuanLyHoaDon.php" style="color: #EF4444; text-decoration: none; font-weight: 600; font-size: 14px; margin-left: 8px;">✕ Bỏ lọc</a>
                  <?php endif; ?>
                </div>
            </form>

            <div class="table-container" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05);">
              <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background-color: #1e293b;">
                  <tr>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">MÃ HĐ</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">KHÁCH HÀNG</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">SĐT LIÊN HỆ</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">TỔNG THANH TOÁN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">THANH TOÁN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">TRẠNG THÁI</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase;">THỜI GIAN</th>
                    <th style="padding: 16px; font-size: 11px; font-weight: 700; color: white; text-transform: uppercase; text-align: center;">HÀNH ĐỘNG</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                      <td style="padding: 20px 16px; font-weight: 800; color: #f59e0b; font-size: 15px;"><?= $row['maHoaDonCode'] ?></td>
                      <td style="padding: 20px 16px; font-weight: 600; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['tenKhachHang']) ?></td>
                      <td style="padding: 20px 16px; color: #475569; font-size: 14px; font-weight: 500;"><?= htmlspecialchars($row['soDienThoai']) ?></td>
                      <td style="padding: 20px 16px; font-weight: 800; color: #ef4444; font-size: 16px;"><?= number_format($row['tongTien'], 0, ',', '.') ?>₫</td>
                      
                      <td style="padding: 20px 16px;">
                        <?php if($row['trangThaiThanhToan'] == 'Đã TT'): ?>
                            <span style="background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 700;">Đã Thanh Toán</span>
                        <?php else: ?>
                            <span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 700;">Chưa TT</span>
                        <?php endif; ?>
                      </td>

                      <td style="padding: 20px 16px;">
                        <?php 
                          $ttColor = "background: #f1f5f9; color: #475569;";
                          if($row['trangThaiHoaDon'] == 'Hoàn thành') $ttColor = "background: #d1fae5; color: #059669;";
                          if($row['trangThaiHoaDon'] == 'Chờ xác nhận') $ttColor = "background: #fef3c7; color: #d97706;";
                          if($row['trangThaiHoaDon'] == 'Đang giao') $ttColor = "background: #dbeafe; color: #2563eb;";
                          if($row['trangThaiHoaDon'] == 'Đã hủy') $ttColor = "background: #fee2e2; color: #dc2626;";
                        ?>
                        <span style="<?= $ttColor ?> padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 700;"><?= $row['trangThaiHoaDon'] ?></span>
                      </td>

                      <td style="padding: 20px 16px; color: #475569; font-size: 13px;">
                        <div style="font-weight: 600; color: #334155;"><?= date('d/m/Y', strtotime($row['ngayXuat'])) ?></div>
                        <div style="font-size: 11px; color: #94a3b8;"><?= date('H:i', strtotime($row['ngayXuat'])) ?></div>
                      </td>

                      <td class="actions-col" style="padding: 20px 16px; text-align: center;">
                        <div class="action-buttons" style="display: flex; gap: 8px; justify-content: center;">
                          <button class="action-btn view-btn" style="border:none; background:none; cursor:pointer;" title="Xem chi tiết" 
                                  onclick="openViewInvoiceModal('<?= $row['maHoaDonCode'] ?>', '<?= htmlspecialchars(addslashes($row['tenKhachHang'])) ?>', '<?= htmlspecialchars($row['soDienThoai']) ?>', '<?= number_format($row['tongTien'], 0, ',', '.') ?>₫', '<?= $row['trangThaiThanhToan'] ?>', '<?= date('d/m/Y H:i', strtotime($row['ngayXuat'])) ?>')">
                            <svg viewBox="0 0 16 16" fill="none" style="width: 22px; height: 22px;"><path d="M8 3C4.5 3 1.73 5.11 1 8C1.73 10.89 4.5 13 8 13C11.5 13 14.27 10.89 15 8C14.27 5.11 11.5 3 8 3Z" stroke="#f59e0b" stroke-width="1.5"/><circle cx="8" cy="8" r="2" stroke="#f59e0b" stroke-width="1.5"/></svg>
                          </button>
                          
                          <button class="action-btn print-btn" style="border:none; background:none; cursor:pointer;" title="In Hóa đơn"
                                  onclick="printInvoice('<?= $row['maHoaDonCode'] ?>', '<?= htmlspecialchars(addslashes($row['tenKhachHang'])) ?>', '<?= htmlspecialchars($row['soDienThoai']) ?>', '<?= number_format($row['tongTien'], 0, ',', '.') ?>₫', '<?= date('d/m/Y H:i', strtotime($row['ngayXuat'])) ?>')">
                            <svg viewBox="0 0 24 24" fill="none" style="width: 22px; height: 22px;"><path d="M6 9V3H18V9M6 15H4C2.89543 15 2 14.1046 2 13V9C2 7.89543 2.89543 7 4 7H20C21.1046 7 22 7.89543 22 9V13C22 14.1046 21.1046 15 20 15H18M8 11H16V21H8V11Z" stroke="#0ea5e9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="8" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 15px;">Không tìm thấy hóa đơn nào!</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <?php
              $start_item = ($total_rows > 0) ? $offset + 1 : 0;
              $end_item = min($offset + $limit, $total_rows);
              $current_params = "&search=".urlencode($search)."&trangThai=".urlencode($trangThai)."&thanhToan=".urlencode($thanhToan);
            ?>
            <div class="pagination" style="display: flex; justify-content: space-between; align-items: center; margin-top: 24px; padding: 0 10px;">
              <div class="pagination-info" style="font-size: 14px; font-weight: 600; color: #64748b;">
                Hiển thị <?= $start_item ?> - <?= $end_item ?> của <?= $total_rows ?> hóa đơn
              </div>
              
              <div class="pagination-controls" style="display: flex; gap: 6px;">
                <a href="?page=<?= max(1, $page-1) ?><?= $current_params ?>" class="page-btn" style="padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #64748b; font-weight: 600; background: #fff;" <?= ($page <= 1) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&lt;</a>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                  <a href="?page=<?= $i ?><?= $current_params ?>" class="page-btn" style="padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 700; color: <?= ($page == $i) ? '#fff' : '#64748b' ?>; background: <?= ($page == $i) ? '#ff9800' : '#fff' ?>; border: 1px solid <?= ($page == $i) ? '#ff9800' : '#e2e8f0' ?>;"><?= $i ?></a>
                <?php endfor; ?>
                
                <a href="?page=<?= min($total_pages, $page+1) ?><?= $current_params ?>" class="page-btn" style="padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #64748b; font-weight: 600; background: #fff;" <?= ($page >= $total_pages) ? 'style="pointer-events:none; opacity:0.5"' : '' ?>>&gt;</a>
              </div>
            </div>

        </div>      
      </main>
    </div>
    <style>
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-content { background: white; width: 450px; border-radius: 16px; padding: 30px; transform: scale(0.95); transition: transform 0.3s; font-family: 'Inter', sans-serif;}
        .modal-overlay.show .modal-content { transform: scale(1); }
        .inv-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: #475569; }
        .inv-row strong { color: #0f172a; }
    </style>

    <div id="viewInvoiceModal" class="modal-overlay">
        <div class="modal-content">
            <div style="text-align: center; margin-bottom: 24px; border-bottom: 2px dashed #e2e8f0; padding-bottom: 20px;">
                <h2 style="font-weight: 900; color: #0f172a; font-size: 24px; letter-spacing: 1px;">DOCA PETSHOP</h2>
                <p style="color: #64748b; font-size: 12px; margin-top: 4px;">Chi tiết hóa đơn mua hàng</p>
            </div>

            <div class="inv-row"><span>Mã hóa đơn:</span><strong id="v_code" style="color: #ea580c;"></strong></div>
            <div class="inv-row"><span>Ngày xuất:</span><strong id="v_date"></strong></div>
            <div class="inv-row"><span>Khách hàng:</span><strong id="v_name"></strong></div>
            <div class="inv-row"><span>Số điện thoại:</span><strong id="v_phone"></strong></div>
            <div class="inv-row"><span>Trạng thái TT:</span><strong id="v_status"></strong></div>
            
            <div style="margin-top: 24px; padding-top: 16px; border-top: 2px dashed #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; color: #0f172a; font-size: 16px;">TỔNG CỘNG:</span>
                <strong id="v_total" style="font-size: 24px; color: #ef4444; font-weight: 900;"></strong>
            </div>

            <button onclick="document.getElementById('viewInvoiceModal').classList.remove('show')" style="width: 100%; margin-top: 30px; padding: 12px; background: #f1f5f9; border: none; border-radius: 8px; font-weight: 700; color: #475569; cursor: pointer; transition: 0.2s;">ĐÓNG</button>
        </div>
    </div>

    <script>
        function openViewInvoiceModal(code, name, phone, total, status, date) {
            document.getElementById('v_code').innerText = code;
            document.getElementById('v_name').innerText = name;
            document.getElementById('v_phone').innerText = phone;
            document.getElementById('v_total').innerText = total;
            document.getElementById('v_status').innerText = status;
            document.getElementById('v_date').innerText = date;
            document.getElementById('viewInvoiceModal').classList.add('show');
        }

        // Đóng modal khi click ra ngoài
        window.addEventListener('click', function(event) {
            if (event.target == document.getElementById('viewInvoiceModal')) {
                document.getElementById('viewInvoiceModal').classList.remove('show');
            }
        });

        // Hàm tạo Bill In (Giả lập in bill nhiệt máy POS)
        function printInvoice(code, name, phone, total, date) {
            let printWindow = window.open('', '', 'height=600,width=400');
            printWindow.document.write('<html><head><title>In Biên Lai - ' + code + '</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('body { font-family: "Courier New", Courier, monospace; color: #000; padding: 20px; font-size: 14px;}');
            printWindow.document.write('.receipt { border: 1px solid #000; padding: 20px; width: 300px; margin: 0 auto;}');
            printWindow.document.write('.center { text-align: center; }');
            printWindow.document.write('.line { border-bottom: 1px dashed #000; margin: 10px 0; }');
            printWindow.document.write('</style></head><body>');
            
            printWindow.document.write('<div class="receipt">');
            printWindow.document.write('<h2 class="center" style="margin:0 0 5px 0;">DOCA PETSHOP</h2>');
            printWindow.document.write('<div class="center" style="font-size:12px;">Hotline: 1900 6868</div>');
            printWindow.document.write('<div class="line"></div>');
            
            printWindow.document.write('<div><strong>Mã HĐ:</strong> ' + code + '</div>');
            printWindow.document.write('<div><strong>Ngày:</strong> ' + date + '</div>');
            printWindow.document.write('<div><strong>Khách:</strong> ' + name + '</div>');
            printWindow.document.write('<div><strong>SĐT:</strong> ' + phone + '</div>');
            
            printWindow.document.write('<div class="line"></div>');
            printWindow.document.write('<div style="font-size: 18px; font-weight: bold; display: flex; justify-content: space-between;"><span>TỔNG:</span> <span>' + total + '</span></div>');
            printWindow.document.write('<div class="line"></div>');
            printWindow.document.write('<div class="center" style="margin-top: 15px;">Cảm ơn quý khách!<br>Hẹn gặp lại.</div>');
            
            printWindow.document.write('</div></body></html>');
            printWindow.document.close();
            printWindow.focus();
            
            // Đợi 250ms cho font tải xong rồi mới gọi máy in
            setTimeout(function() {
                printWindow.print();
                printWindow.close();
            }, 250);
        }
    </script>
  </body>
</html>