<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. KIỂM TRA ĐĂNG NHẬP
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
$idUser = $_SESSION['maNguoiDung'];

// 2. BẮT CÁC THAM SỐ (Tab, Tìm kiếm, Trang)
$statusFilter = $_GET['status'] ?? '';
$searchQuery = $_GET['q'] ?? '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 4; // Số đơn hàng hiển thị trên 1 trang (Khớp với UI của em)
$offset = ($page - 1) * $limit;

// 3. TẠO CÂU LỆNH TRUY VẤN CƠ BẢN (Gộp bảng để tìm tên sản phẩm)
$sqlBase = "FROM donhang d
            LEFT JOIN chitietdonhang c ON d.maDonHang = c.maDonHang
            LEFT JOIN sanpham s ON c.maSanPham = s.maSanPham
            LEFT JOIN thucung t ON c.maThuCung = t.maThuCung
            WHERE d.maNguoiDung = ?";
$params = [$idUser];

if ($statusFilter !== '') {
    $sqlBase .= " AND d.trangThaiDonHang = ?";
    $params[] = $statusFilter;
}

if ($searchQuery !== '') {
    $sqlBase .= " AND (d.maDonCode LIKE ? OR s.tenSanPham LIKE ? OR t.tenGiong LIKE ?)";
    $searchWildcard = "%" . $searchQuery . "%";
    array_push($params, $searchWildcard, $searchWildcard, $searchWildcard);
}

// 4. ĐẾM TỔNG SỐ ĐƠN HÀNG (Để làm phân trang)
$stmtCountAll = $pdo->prepare("SELECT COUNT(DISTINCT d.maDonHang) " . $sqlBase);
$stmtCountAll->execute($params);
$totalRecords = $stmtCountAll->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// 5. LẤY DỮ LIỆU ĐƠN HÀNG THEO TRANG (Phân trang)
$sql = "SELECT DISTINCT d.* " . $sqlBase . " ORDER BY d.ngayDat DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 6. ĐẾM SỐ LƯỢNG CHO CÁC TABS (Không bị ảnh hưởng bởi thanh tìm kiếm)
$stmtTabCount = $pdo->prepare("SELECT trangThaiDonHang, COUNT(*) as sl FROM donhang WHERE maNguoiDung = ? GROUP BY trangThaiDonHang");
$stmtTabCount->execute([$idUser]);
$counts = $stmtTabCount->fetchAll(PDO::FETCH_KEY_PAIR); 
$totalOrders = array_sum($counts);

$page_title = "Lịch sử đơn hàng - DoCa";
$page_css = "../assets/css/LichSuDonHang.css";  
?>
    <div class="page">
      <!-- Navbar (Global) -->
      
      <div class="app-container">
      <?php include '../includes/header-profile.php'; ?> 
      <!-- Sidebar -->
      <?php include '../includes/sidebar-profile.php'; ?>

      <!-- Main Content -->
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
            <div class="icon-button">
              <img src="../assets/icon/Basket.svg" alt="" />
            </div>
            <div class="notification-bell">
              <svg viewBox="0 0 24 24" fill="none">
                <path
                  d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z"
                  fill="#FBC02D"
                />
              </svg>
            </div>
            <div class="user-dropdown">
              <div class="avatar-small"><?= isset($_SESSION['hoVaTen']) ? mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") : 'U' ?></div>
            </div>
          </div>
        </header>

        <div class="content-wrapper">
          <div class="page-title-section">
            <div class="title-text">
              <h1>Lịch Sử Đơn Hàng</h1>
              <p>
                Theo dõi và quản lý tất cả các đơn hàng bạn đã thực hiện tại
                PetStore.
              </p>
            </div>            
          </div>

          <div class="card">
            <div class="tabs">
              <a href="LichSuDonHang.php" class="tab <?= ($statusFilter == '') ? 'active' : '' ?>">Tất cả (<?= $totalOrders ?>)</a>
              <a href="LichSuDonHang.php?status=Chờ xác nhận" class="tab <?= ($statusFilter == 'Chờ xác nhận') ? 'active' : '' ?>">Chờ xác nhận (<?= $counts['Chờ xác nhận'] ?? 0 ?>)</a>
              <a href="LichSuDonHang.php?status=Đang giao" class="tab <?= ($statusFilter == 'Đang giao') ? 'active' : '' ?>">Đang giao (<?= $counts['Đang giao'] ?? 0 ?>)</a>
              <a href="LichSuDonHang.php?status=Hoàn thành" class="tab <?= ($statusFilter == 'Hoàn thành') ? 'active' : '' ?>">Đã hoàn thành (<?= $counts['Hoàn thành'] ?? 0 ?>)</a>
              <a href="LichSuDonHang.php?status=Đã hủy" class="tab <?= ($statusFilter == 'Đã hủy') ? 'active' : '' ?>">Đã hủy (<?= $counts['Đã hủy'] ?? 0 ?>)</a>
            </div>

            <form method="GET" action="" class="filter-bar">
              <?php if($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
              <?php endif; ?>

              <div class="search-input-wrapper">
                <div class="search-icon-wrapper">
                  <img src="../assets/icon/LichSuDatHang/3.svg" alt="" />
                </div>
                <input
                  type="text"
                  name="q"
                  value="<?= htmlspecialchars($searchQuery) ?>"
                  placeholder="Tìm kiếm theo mã đơn hàng hoặc tên sản phẩm..."
                  onkeypress="if(event.keyCode == 13) this.form.submit();"
                />
              </div>
              
            </form>

            <table class="orders-table">
              <thead>
                <tr>
                  <th style="width: 15%">MÃ ĐƠN HÀNG</th>
                  <th style="width: 15%">NGÀY ĐẶT</th>
                  <th style="width: 30%">SẢN PHẨM</th>
                  <th style="width: 15%">TỔNG TIỀN</th>
                  <th style="width: 15%">TRẠNG THÁI</th>
                  <th style="width: 10%; text-align: right">THAO TÁC</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #64748b;">Bạn chưa có đơn hàng nào ở trạng thái này.</td>
                    </tr>
                <?php else: foreach ($orders as $o): 
                    // Tùy biến màu sắc trạng thái
                    $statusClass = 'status-pending'; // Mặc định
                    if ($o['trangThaiDonHang'] == 'Hoàn thành') $statusClass = 'status-completed';
                    if ($o['trangThaiDonHang'] == 'Đang giao' || $o['trangThaiDonHang'] == 'Đang xử lý') $statusClass = 'status-shipping';
                    if ($o['trangThaiDonHang'] == 'Đã hủy') $statusClass = 'status-cancelled';

                    // Lôi chi tiết các món trong đơn hàng này ra
                    $stmtDet = $pdo->prepare("
                        SELECT c.soLuong, 
                               COALESCE(s.tenSanPham, t.tenGiong) as tenHienThi,
                               COALESCE(a.duongDanAnh, at.duongDanAnh) as anhHienThi
                        FROM chitietdonhang c
                        LEFT JOIN sanpham s ON c.maSanPham = s.maSanPham
                        LEFT JOIN anhsanpham a ON s.maSanPham = a.maSanPham AND a.laAnhChinh = 1
                        LEFT JOIN thucung t ON c.maThuCung = t.maThuCung
                        LEFT JOIN anhthucung at ON t.maThuCung = at.maThuCung AND at.laAnhChinh = 1
                        WHERE c.maDonHang = ?
                    ");
                    $stmtDet->execute([$o['maDonHang']]);
                    $details = $stmtDet->fetchAll(PDO::FETCH_ASSOC);
                    
                    $firstItem = $details[0] ?? null;
                    $extraCount = count($details) - 1;
                    
                    // Xử lý ảnh
                    $anh = !empty($firstItem['anhHienThi']) ? '../assets/images/' . $firstItem['anhHienThi'] : '../assets/images/default.png';
                    // Xử lý tên
                    $tenMon = htmlspecialchars($firstItem['tenHienThi'] ?? 'Sản phẩm/Thú cưng');
                    if ($extraCount > 0) {
                        // Rút gọn tên nếu dài và thêm (+X)
                        $tenMon = mb_substr($tenMon, 0, 30, "UTF-8") . "... (+$extraCount)";
                    }
                ?>
                <tr>
                  <td class="order-id">#<?= htmlspecialchars($o['maDonCode']) ?></td>
                  <td class="date"><?= date('d/m/Y', strtotime($o['ngayDat'])) ?></td>
                  <td class="product-cell">
                    <img src="<?= $anh ?>" alt="Img" style="object-fit: cover;" />
                    <span><?= $tenMon ?></span>
                  </td>
                  <td class="price"><?= number_format($o['tongTien'], 0, ',', '.') ?> ₫</td>
                  <td>
                    <span class="status-pill <?= $statusClass ?>">
                        ● <?= mb_strtoupper($o['trangThaiDonHang'], 'UTF-8') ?>
                    </span>
                  </td>
                  <td class="action">
                    <a href="DonHang.php?id=<?= $o['maDonHang'] ?>">Xem chi tiết</a>
                    
                    <?php if ($o['trangThaiDonHang'] == 'Đã hủy' || $o['trangThaiDonHang'] == 'Hoàn thành'): ?>
                        <br><a href="CuaHangThuCung.php" class="rebuy" style="font-size: 12px; margin-top: 5px; display: inline-block;">Mua lại</a>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>

            <?php if ($totalRecords > 0): ?>
            <div class="pagination">
              <span class="page-info">
                Hiển thị <strong><?= $offset + 1 ?></strong> đến <strong><?= min($offset + $limit, $totalRecords) ?></strong> trong
                <strong><?= $totalRecords ?></strong> đơn hàng
              </span>
              
              <div class="page-controls">
                <?php 
                  // Tạo đường link cơ sở để giữ nguyên từ khóa tìm kiếm và tab
                  $baseUrl = "?status=" . urlencode($statusFilter) . "&q=" . urlencode($searchQuery) . "&page="; 
                ?>
                
                <button type="button" class="page-btn prev" <?= $page <= 1 ? 'disabled' : '' ?> 
                        onclick="window.location.href='<?= $baseUrl . ($page - 1) ?>'">&lt;</button>
                
                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                    <button type="button" class="page-btn <?= $i == $page ? 'active' : '' ?>" 
                            onclick="window.location.href='<?= $baseUrl . $i ?>'"><?= $i ?></button>
                <?php endfor; ?>

                <button type="button" class="page-btn next" <?= $page >= $totalPages ? 'disabled' : '' ?> 
                        onclick="window.location.href='<?= $baseUrl . ($page + 1) ?>'">&gt;</button>
              </div>
            </div>
            <?php endif; ?>
          </div>

          
        </div>
      </main>
    </div>
  </body>
</html>
