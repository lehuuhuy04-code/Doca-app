<?php 
require_once '../includes/db_connect.php';
$currentTab = basename($_SERVER['PHP_SELF']);
$page_title = "Cửa hàng thú cưng";
$page_css = "../assets/css/CuaHangThuCung.css";  

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 12; 
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$loai_filter = $_GET['loai'] ?? ''; 
$age_filter = $_GET['age'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 50000000;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "tc.tenGiong LIKE :search";
    $params['search'] = "%$search%";
}

$where[] = "tc.giaGoc <= :max_price";
$params['max_price'] = $max_price;

if ($loai_filter === 'Chó' || $loai_filter === 'Mèo') {
    $where[] = "tc.loai = :loai";
    $params['loai'] = $loai_filter;
}

if ($age_filter === 'Sơ sinh') {
    $where[] = "TIMESTAMPDIFF(MONTH, tc.ngaySinh, CURDATE()) < 3";
} elseif ($age_filter === 'Trưởng thành') {
    $where[] = "TIMESTAMPDIFF(MONTH, tc.ngaySinh, CURDATE()) BETWEEN 3 AND 60";
} elseif ($age_filter === 'Già') {
    $where[] = "TIMESTAMPDIFF(MONTH, tc.ngaySinh, CURDATE()) > 60";
}

$whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$orderSql = "ORDER BY tc.maThuCung DESC";
if ($sort === 'price_asc') $orderSql = "ORDER BY tc.giaGoc ASC";
if ($sort === 'price_desc') $orderSql = "ORDER BY tc.giaGoc DESC";

$countSql = "SELECT COUNT(*) FROM thuCung tc $whereSql";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

$sql = "
    SELECT tc.*, 
           (SELECT duongDanAnh FROM anhThuCung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS anhDaiDien 
    FROM thuCung tc 
    $whereSql 
    $orderSql 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$danhSachThuCung = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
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
    
    <div class="container">
        <section class="store" id="store" aria-labelledby="store-title">
            <form id="filterForm" method="GET" action="CuaHangThuCung.php" class="store__inner">
                
                <input type="hidden" name="loai" id="inputLoai" value="<?= htmlspecialchars($loai_filter) ?>">
                <input type="hidden" name="age" id="inputAge" value="<?= htmlspecialchars($age_filter) ?>">
                <input type="hidden" name="page" id="inputPage" value="<?= $page ?>">

                <div class="store__top">
                    <div class="store__search-tabs">
                        <div class="store__search-row">
                            <div class="store__search-wrap">
                                <img src="../assets/icon/CuaHangThuCung/Icon-8.svg" alt="Tìm kiếm" class="store__search-icon-img" />
                                <input type="search" name="search" class="store__search-input" placeholder="Tìm kiếm thú cưng..." value="<?= htmlspecialchars($search) ?>" />
                            </div>
                        </div>
                        <div class="store__tabs">
                            <a href="CuaHangThuCung.php" class="store__tab <?= ($currentTab == 'CuaHangThuCung.php') ? 'store__tab--active' : '' ?>">
                                <img src="../assets/icon/CuaHangThuCung/Icon-7.svg" alt="" width="24" height="28" />
                                <span>Thú cưng</span>
                            </a>
                            
                            <a href="CuaHangPhuKien.php" class="store__tab <?= ($currentTab == 'CuaHangPhuKien.php') ? 'store__tab--active' : '' ?>">
                                <img src="../assets/icon/CuaHangThuCung/Icon-5.svg" alt="" width="24" height="28" />
                                <span>Phụ kiện</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="store__body">
                    <aside class="store__aside" aria-label="Bộ lọc">
                        <div class="store__aside-header">
                            <h2 class="store__aside-title" id="store-title">Bộ lọc</h2>
                            <img src="../assets/icon/CuaHangThuCung/Icon-6.svg" alt="Lọc" />
                        </div>
                        
                        <div class="store__filter-group">
                            <span class="store__filter-label">Loài</span>
                            <div class="store__filter-options">
                                <button type="button" class="store__filter-option filter-loai <?= $loai_filter === '' ? 'store__filter-option--selected' : '' ?>" data-value="">
                                    <span class="store__filter-check"></span><span>Tất cả</span>
                                </button>
                                <button type="button" class="store__filter-option filter-loai <?= $loai_filter === 'Chó' ? 'store__filter-option--selected' : '' ?>" data-value="Chó">
                                    <span class="store__filter-check"></span><span>Chó</span>
                                </button>
                                <button type="button" class="store__filter-option filter-loai <?= $loai_filter === 'Mèo' ? 'store__filter-option--selected' : '' ?>" data-value="Mèo">
                                    <span class="store__filter-check"></span><span>Mèo</span>
                                </button>
                            </div>
                        </div>

                        <span class="store__filter-label">Khoảng giá</span>
                        <div class="store__price-range">
                            <span>200k</span>
                            <span id="priceDisplay"><?= number_format($max_price, 0, ',', '.') ?>đ</span>
                        </div>
                        <input type="range" name="max_price" min="200000" max="50000000" step="100000" value="<?= $max_price ?>" class="price-slider" id="priceSlider" oninput="document.getElementById('priceDisplay').innerText = new Intl.NumberFormat('vi-VN').format(this.value) + 'đ'" />

                        <div class="store__filter-group">
                            <span class="store__filter-label">Lứa tuổi</span>
                            <div class="store__age-btns">
                                <button type="button" class="store__age-btn filter-age <?= $age_filter === '' ? 'store__age-btn--active' : '' ?>" data-value="">Tất cả</button>
                                <button type="button" class="store__age-btn filter-age <?= $age_filter === 'Sơ sinh' ? 'store__age-btn--active' : '' ?>" data-value="Sơ sinh">Sơ sinh</button>
                                <button type="button" class="store__age-btn filter-age <?= $age_filter === 'Trưởng thành' ? 'store__age-btn--active' : '' ?>" data-value="Trưởng thành">Trưởng thành</button>
                                <button type="button" class="store__age-btn filter-age <?= $age_filter === 'Già' ? 'store__age-btn--active' : '' ?>" data-value="Già">Già</button>
                            </div>
                        </div>
                        
                        <button type="submit" class="store__apply" style="margin-top: 20px;">Áp dụng lọc</button>
                    </aside>

                    <div class="store__main">
                        <div class="store__toolbar">
                            <span class="store__count">Hiển thị <strong><?= $totalRecords ?></strong> thú cưng</span>
                            <div class="store__sort">
                                <span class="store__sort-label">Sắp xếp:</span>
                                <select name="sort" class="store__sort-select-styled" aria-label="Sắp xếp" onchange="document.getElementById('inputPage').value=1; document.getElementById('filterForm').submit();">
                                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                                </select>
                            </div>
                        </div>

                        <div class="store__grid">
                            <?php if (count($danhSachThuCung) > 0): ?>
                                <?php foreach ($danhSachThuCung as $pet): ?>
                                    <?php 
                                        $ngaySinh = new DateTime($pet['ngaySinh']);
                                        $hienTai = new DateTime();
                                        $thangTuoi = ($hienTai->diff($ngaySinh)->y * 12) + $hienTai->diff($ngaySinh)->m;
                                        $hinhAnh = !empty($pet['anhDaiDien']) ? $pet['anhDaiDien'] : '../assets/images/default-pet.png';
                                    ?>
                                    <article class="store__card">
                                        <div class="store__card-media">
                                            <?php if($pet['trangThai'] === 'Đã bán'): ?>
                                                <span class="store__card-badge" style="background: #ef4444;">Đã bán</span>
                                            <?php elseif($pet['laNoiBat'] == 1): ?>
                                                <span class="store__card-badge store__card-badge--new">Nổi bật</span>
                                            <?php endif; ?>
                                            <img src="<?= htmlspecialchars($hinhAnh) ?>" alt="<?= htmlspecialchars($pet['tenGiong']) ?>" width="339" height="254" style="object-fit: cover;" />
                                        </div>
                                        <div class="store__card-body">
                                            <h3 class="store__card-title"><?= htmlspecialchars($pet['tenGiong']) ?></h3>
                                            <div class="store__card-meta">
                                                <span><?= htmlspecialchars($pet['loai']) ?></span>
                                                <span class="store__card-dot" aria-hidden="true"></span>
                                                <span><?= $thangTuoi ?> tháng tuổi</span>
                                            </div>
                                            <div class="store__card-footer">
                                                <p class="store__card-price"><?= number_format($pet['giaGoc'], 0, ',', '.') ?>đ</p>
                                                <div class="store__card-actions">
                                                    <a href="ChiTietThuCungCuaHang.php?id=<?= $pet['maThuCung'] ?>" style="text-decoration: none; width: 100%;">
                                                        <button type="button" class="store__card-btn store__card-btn--detail" style="width: 100%;">Chi tiết</button>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="grid-column: 1 / -1; text-align: center; padding: 40px 0;">Không tìm thấy thú cưng nào phù hợp.</p>
                            <?php endif; ?>
                        </div>

                        <?php if ($totalPages > 1): ?>
                        <nav class="store__pagination" aria-label="Phân trang">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <button type="button" class="store__page-btn <?= $i === $page ? 'store__page-btn--active' : '' ?>" onclick="document.getElementById('inputPage').value=<?= $i ?>; document.getElementById('filterForm').submit();"><?= $i ?></button>
                            <?php endfor; ?>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </section>

        <?php include '../includes/footer.php'; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loaiBtns = document.querySelectorAll('.filter-loai');
    const inputLoai = document.getElementById('inputLoai');
    const inputPage = document.getElementById('inputPage');

    loaiBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            loaiBtns.forEach(b => b.classList.remove('store__filter-option--selected'));
            this.classList.add('store__filter-option--selected');
            inputLoai.value = this.getAttribute('data-value');
            inputPage.value = 1; 
        });
    });

    const ageBtns = document.querySelectorAll('.filter-age');
    const inputAge = document.getElementById('inputAge');

    ageBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            ageBtns.forEach(b => b.classList.remove('store__age-btn--active'));
            this.classList.add('store__age-btn--active');
            inputAge.value = this.getAttribute('data-value');
            inputPage.value = 1; 
        });
    });
});
</script>
</body>
</html>