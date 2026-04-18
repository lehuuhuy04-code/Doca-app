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
        <div class="breadcrumbs">
          <a href="../index.php" style="text-decoration: none; color: inherit;"><span class="breadcrumbs__item">Trang chủ</span></a>
          <span class="breadcrumbs__separator">/</span>
          <span class="breadcrumbs__item breadcrumbs__item--active">Dịch vụ</span>
        </div>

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
                <?php foreach ($danhSachNhom as $nhom): ?>
                <button type="button" class="sidebar-link <?= $category == $nhom['maNhomDichVu'] ? 'sidebar-link--active' : '' ?>" onclick="document.getElementById('inputCategory').value='<?= $nhom['maNhomDichVu'] ?>'; submitForm();" style="border:none; background:transparent; width:100%; text-align:left; cursor:pointer; font-family:inherit; font-size:inherit;">
                  <span class="sidebar-icon">
                    <svg viewBox="0 0 20 24" fill="none"><path d="M15.8333 4.5L10 10.3333L8.04167 8.375C8.15278 8.16667 8.22917 7.94444 8.27083 7.70833C8.3125 7.47222 8.33333 7.23611 8.33333 7C8.33333 6.08333 8.00694 5.29861 7.35417 4.64583C6.70139 3.99306 5.91667 3.66667 5 3.66667C4.08333 3.66667 3.29861 3.99306 2.64583 4.64583C1.99306 5.29861 1.66667 6.08333 1.66667 7C1.66667 7.91667 1.99306 8.70139 2.64583 9.35417C3.29861 10.0069 4.08333 10.3333 5 10.3333C5.23611 10.3333 5.47222 10.3125 5.70833 10.2708C5.94444 10.2292 6.16667 10.1528 6.375 10.0417L8.33333 12L6.375 13.9583C6.16667 13.8472 5.94444 13.7708 5.70833 13.7292C5.47222 13.6875 5.23611 13.6667 5 13.6667C4.08333 13.6667 3.29861 13.9931 2.64583 14.6458C1.99306 15.2986 1.66667 16.0833 1.66667 17C1.66667 17.9167 1.99306 18.7014 2.64583 19.3542C3.29861 20.0069 4.08333 20.3333 5 20.3333C5.91667 20.3333 6.70139 20.0069 7.35417 19.3542C8.00694 18.7014 8.33333 17.9167 8.33333 17C8.33333 16.7639 8.3125 16.5278 8.27083 16.2917C8.22917 16.0556 8.15278 15.8333 8.04167 15.625L18.3333 5.33333V4.5H15.8333ZM12.5 12.8333L10.8333 14.5L15.8333 19.5H18.3333V18.6667L12.5 12.8333Z" fill="currentColor"/></svg>
                  </span>
                  <?= htmlspecialchars($nhom['tenNhomDichVu']) ?>
                </button>
                <?php endforeach; ?>
              </nav>
            </div>

            <div class="support-box">
              <h4 class="support-title">Cần hỗ trợ?</h4>
              <p class="support-text">Liên hệ với bác sĩ thú y ngay để được tư vấn miễn phí.</p>
              <a href="tel:19001234" class="support-btn">
                <svg class="phone-icon" viewBox="0 0 18 22" fill="none"><path d="M14.9625 4.25C13.4 4.25 11.8563 4.59062 10.3313 5.27187C8.80625 5.95312 7.41875 6.91875 6.16875 8.16875C4.91875 9.41875 3.95312 10.8062 3.27187 12.3312C2.59062 13.8562 2.25 15.4 2.25 16.9625C2.25 17.1875 2.325 17.375 2.475 17.525C2.625 17.675 2.8125 17.75 3.0375 17.75H6.075C6.25 17.75 6.40625 17.6906 6.54375 17.5719C6.68125 17.4531 6.7625 17.3125 6.7875 17.15L7.275 14.525C7.3 14.325 7.29375 14.1562 7.25625 14.0187C7.21875 13.8812 7.15 13.7625 7.05 13.6625L5.23125 11.825C5.48125 11.3625 5.77812 10.9156 6.12187 10.4844C6.46562 10.0531 6.84375 9.6375 7.25625 9.2375C7.64375 8.85 8.05 8.49062 8.475 8.15937C8.9 7.82812 9.35 7.525 9.825 7.25L11.5875 9.0125C11.7 9.125 11.8469 9.20937 12.0281 9.26562C12.2094 9.32187 12.3875 9.3375 12.5625 9.3125L15.15 8.7875C15.325 8.7375 15.4688 8.64687 15.5813 8.51562C15.6938 8.38437 15.75 8.2375 15.75 8.075V5.0375C15.75 4.8125 15.675 4.625 15.525 4.475C15.375 4.325 15.1875 4.25 14.9625 4.25ZM4.51875 13.25L5.75625 14.4875L5.4375 16.25H3.76875C3.83125 15.7375 3.91875 15.2312 4.03125 14.7312C4.14375 14.2312 4.30625 13.7375 4.51875 13.25ZM11.2313 6.5375C11.7188 6.325 12.2156 6.15625 12.7219 6.03125C13.2281 5.90625 13.7375 5.825 14.25 5.7875V7.4375L12.4875 7.79375L11.2313 6.5375Z" fill="white"/></svg>
                1900 1234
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