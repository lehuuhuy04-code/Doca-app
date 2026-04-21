<?php 
require_once '../includes/db_connect.php';

$page_title = "Dịch vụ Chăm sóc & Y tế";
$page_css = "../assets/css/DichVu.css";  

$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
if ($page < 1) $page = 1;
$limit = 6; 
$offset = ($page - 1) * $limit;

$category = $_POST['category'] ?? ''; 
$sort = $_POST['sort'] ?? 'popular';

$where = ["trangThai = 1"];
$params = [];

if ($category !== '') {
    $where[] = "maNhomDichVu = :category";
    $params['category'] = $category;
}

$whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$orderSql = "ORDER BY laNoiBat DESC, maDichVu DESC";
if ($sort === 'price_asc') $orderSql = "ORDER BY giaNiemYet ASC";
if ($sort === 'price_desc') $orderSql = "ORDER BY giaNiemYet DESC";
if ($sort === 'rating') $orderSql = "ORDER BY maDichVu DESC"; 

$countSql = "SELECT COUNT(*) FROM dichVu $whereSql";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

$sql = "SELECT * FROM dichVu $whereSql $orderSql LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$danhSachDichVu = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlNhom = "SELECT * FROM nhomDichVu";
$stmtNhom = $pdo->query($sqlNhom);
$danhSachNhom = $stmtNhom->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="<?= $page_css ?>" />
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <div class="main-body" style="margin-top: 100px;">
      <div class="container">
        
        <div class="page-header">
          <h1 class="page-title">Dịch vụ Chăm sóc & Y tế</h1>
          <p class="page-subtitle">Chuyên nghiệp - Tận tâm - Chất lượng hàng đầu giúp thú cưng của bạn luôn khỏe mạnh và xinh đẹp.</p>
        </div>

        <form id="filterForm" method="POST" action="DichVu.php" class="layout-grid">
          <input type="hidden" name="category" id="inputCategory" value="<?= htmlspecialchars($category) ?>">
          <input type="hidden" name="sort" id="inputSort" value="<?= htmlspecialchars($sort) ?>">
          <input type="hidden" name="page" id="inputPage" value="<?= $page ?>">

          <aside class="sidebar">
            <div class="sidebar-box">
              <h3 class="sidebar-title">DANH MỤC DỊCH VỤ</h3>
              <nav class="sidebar-nav">
                <button type="button" class="sidebar-link <?= $category === '' ? 'sidebar-link--active' : '' ?>" onclick="document.getElementById('inputCategory').value=''; submitForm();" style="border:none; background:transparent; width:100%; text-align:left; cursor:pointer; font-family:inherit; font-size:inherit;">
                  <span class="sidebar-icon">
                    <svg viewBox="0 0 20 24" fill="none"><path d="M2.5 12.8333V19.5H9.16667V12.8333H2.5ZM2.5 4.5V11.1667H9.16667V4.5H2.5ZM10.8333 12.8333V19.5H17.5V12.8333H10.8333ZM10.8333 4.5V11.1667H17.5V4.5H10.8333ZM4.16667 14.5H7.5V17.8333H4.16667V14.5ZM12.5 14.5H15.8333V17.8333H12.5V14.5ZM12.5 6.16667H15.8333V9.5H12.5V6.16667ZM4.16667 6.16667H7.5V9.5H4.16667V6.16667Z" fill="currentColor"/></svg>
                  </span>
                  Tất cả dịch vụ
                </button>

                <?php 
                $icons = [
                    1 => '<path d="M12,22c-3.86,0-7-3.14-7-7c0-4.08,6.13-11.83,6.47-12.32c0.25-0.35,0.81-0.35,1.06,0 C12.87,3.17,19,10.92,19,15C19,18.86,15.86,22,12,22z M12,5.18C10.53,7.31,7,12.22,7,15c0,2.76,2.24,5,5,5s5-2.24,5-5 C17,12.22,13.47,7.31,12,5.18z"/>', // Giọt nước
                    2 => '<path d="M9.64,7.64c0.23-0.5,0.36-1.05,0.36-1.64c0-2.21-1.79-4-4-4S2,3.79,2,6s1.79,4,4,4c0.59,0,1.14-0.13,1.64-0.36L10,12 l-2.36,2.36C7.14,14.13,6.59,14,6,14c-2.21,0-4,1.79-4,4s1.79,4,4,4s4-1.79,4-4c0-0.59-0.13-1.14-0.36-1.64L12,14l7,7h3v-1L9.64,7.64 z M6,8C4.9,8,4,7.1,4,6s0.9-2,2-2s2,0.9,2,2S7.1,8,6,8z M6,20c-1.1,0-2-0.9-2-2s0.9-2,2-2s2,0.9,2,2S7.1,20,6,20z M19,3l-6,6l1.5,1.5L22,3L19,3z"/>', // Cái kéo
                    3 => '<path d="M19,3H5C3.9,3,3,3.9,3,5v14c0,1.1,0.9,2,2,2h14c1.1,0,2-0.9,2-2V5C21,3.9,20.1,3,19,3z M17,13h-4v4h-2v-4H7v-2h4V7h2v4h4V13z"/>', // Dấu thập Y tế
                    4 => '<path d="M12,3L2,12h3v8h6v-6h2v6h6v-8h3L12,3z M11,10c0-1.1,0.9-2,2-2s2,0.9,2,2S14.1,12,13,12S11,11.1,11,10z"/>', // Ngôi nhà lưu trú
                    5 => '<path d="M19.3,4.71c-0.39-0.39-1.02-0.39-1.41,0l-1.06,1.06l1.41,1.41l1.06-1.06C19.69,5.73,19.69,5.1,19.3,4.71z M4.79,15.67 L3.56,16.9l5.54,5.54l1.23-1.23L4.79,15.67z M16.12,9.54L9.05,16.61l-1.41-1.41 l7.07-7.07L16.12,9.54z"/>' // Ống tiêm
                ];
                ?>

                <?php foreach ($danhSachNhom as $nhom): ?>
                <button type="button" class="sidebar-link <?= $category == $nhom['maNhomDichVu'] ? 'sidebar-link--active' : '' ?>" onclick="document.getElementById('inputCategory').value='<?= $nhom['maNhomDichVu'] ?>'; submitForm();" style="border:none; background:transparent; width:100%; text-align:left; cursor:pointer; font-family:inherit; font-size:inherit;">
                  <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" width="20" height="24" fill="currentColor">
                        <?= $icons[$nhom['maNhomDichVu']] ?? '<path d="M12 2L2 22h20L12 2z"/>' ?>
                    </svg>
                  </span>
                  <?= htmlspecialchars($nhom['tenNhomDichVu']) ?>
                </button>
                <?php endforeach; ?>
              </nav>
            </div>

            <div class="support-box">
              <h4 class="support-title">Cần hỗ trợ?</h4>
              <p class="support-text">Liên hệ với bác sĩ thú y ngay để được tư vấn miễn phí.</p>
              <a href="TuVan.php" class="support-btn" style="text-decoration: none;">
                <svg class="phone-icon" viewBox="0 0 24 24" fill="none" width="18" height="22">
                  <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Tư vấn ngay
              </a>
            </div>
          </aside>

          <div class="content-area">
            <div class="filters-bar">
              <div class="filter-buttons">
                <button type="button" class="filter-btn" style="<?= $sort == 'popular' ? 'background: #ff9800; color: white; border-color: #ff9800;' : '' ?>" onclick="setSort('popular')">
                  Phổ biến nhất
                </button>
                <button type="button" class="filter-btn" style="<?= in_array($sort, ['price_asc', 'price_desc']) ? 'background: #ff9800; color: white; border-color: #ff9800;' : '' ?>" onclick="setSort('<?= $sort == 'price_asc' ? 'price_desc' : 'price_asc' ?>')">
                  Mức giá <?= $sort == 'price_asc' ? '↑' : ($sort == 'price_desc' ? '↓' : '') ?>
                </button>
                <button type="button" class="filter-btn" style="<?= $sort == 'rating' ? 'background: #ff9800; color: white; border-color: #ff9800;' : '' ?>" onclick="setSort('rating')">
                  Đánh giá tốt nhất
                </button>
              </div>
              <span class="result-count">Hiển thị <?= $totalRecords ?> dịch vụ</span>
            </div>

            <div class="services-grid">
              <?php if (count($danhSachDichVu) > 0): ?>
                  <?php foreach ($danhSachDichVu as $dv): ?>
                  <div class="service-card">
                    <div class="service-img-wrapper">
                      <img src="<?= htmlspecialchars($dv['hinhAnh'] ?: '../assets/images/default-service.png') ?>" alt="<?= htmlspecialchars($dv['tenDichVu']) ?>" class="service-img" />
                    </div>
                    <div class="service-content">
                      <div class="service-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(<?= rand(20, 300) ?> đánh giá)</span>
                      </div>
                      <h3 class="service-title"><?= htmlspecialchars($dv['tenDichVu']) ?></h3>
                      <p class="service-desc"><?= htmlspecialchars(mb_strimwidth($dv['moTa'], 0, 70, "...")) ?></p>
                      <div class="service-meta">
                        <div class="meta-item">
                          <svg class="meta-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2" /><path d="M12 6v6l4 2" stroke-width="2" /></svg>
                          <?= htmlspecialchars($dv['thoiGianThucHien'] ?: 'Liên hệ') ?>
                        </div>
                        <div class="meta-item meta-price">
                          <svg class="meta-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-width="2" /></svg>
                          <?= number_format($dv['giaNiemYet'], 0, ',', '.') ?>đ
                        </div>
                      </div>
                      <a href="DatLichChamsoc.php?id=<?= $dv['maDichVu'] ?>" style="text-decoration: none;">
                <button type="button" class="btn btn--primary btn--full">Đặt lịch ngay</button>
            </a>
                    </div>
                  </div>
                  <?php endforeach; ?>
              <?php else: ?>
                  <p style="text-align: center; grid-column: 1/-1; padding: 40px 0;">Không tìm thấy dịch vụ nào phù hợp.</p>
              <?php endif; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <div class="pagination">
              <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                  <button type="button" class="pagination__btn <?= $i === $page ? 'pagination__btn--active' : '' ?>" onclick="document.getElementById('inputPage').value=<?= $i ?>; submitForm();"><?= $i ?></button>
              <?php endfor; ?>
            </div>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script>
        function submitForm() {
            document.getElementById('inputPage').value = 1;
            document.getElementById('filterForm').submit();
        }
        function setSort(sortValue) {
            document.getElementById('inputSort').value = sortValue;
            submitForm();
        }
    </script>
  </body>
</html>