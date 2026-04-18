<?php 
require_once '../includes/db_connect.php';
$currentTab = basename($_SERVER['PHP_SELF']);
$page_title = "Cửa hàng phụ kiện";
$page_css = "../assets/css/CuaHangPhuKien.css";  

$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
if ($page < 1) $page = 1;
$limit = 12; 
$offset = ($page - 1) * $limit;

$search = $_POST['search'] ?? '';
$category = $_POST['category'] ?? ''; 
$age_filter = $_POST['age'] ?? '';
$sort = $_POST['sort'] ?? 'newest';
$max_price = isset($_POST['max_price']) ? (int)$_POST['max_price'] : 50000000;

$where = ["sp.trangThai = 'Còn hàng'"];
$params = [];

if ($search !== '') {
    $where[] = "sp.tenSanPham LIKE :search";
    $params['search'] = "%$search%";
}

$where[] = "sp.giaGoc <= :max_price";
$params['max_price'] = $max_price;

if ($category === '1') {
    $where[] = "sp.maDanhMuc = 1";
} elseif ($category === '2') {
    $where[] = "sp.maDanhMuc = 2";
}

$whereSql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$orderSql = "ORDER BY sp.maSanPham DESC";
if ($sort === 'price_asc') $orderSql = "ORDER BY sp.giaGoc ASC";
if ($sort === 'price_desc') $orderSql = "ORDER BY sp.giaGoc DESC";

$countSql = "SELECT COUNT(*) FROM sanPham sp $whereSql";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

$sql = "
    SELECT sp.*, 
           (SELECT duongDanAnh FROM anhSanPham asp WHERE asp.maSanPham = sp.maSanPham AND asp.laAnhChinh = 1 LIMIT 1) AS anhDaiDien 
    FROM sanPham sp 
    $whereSql 
    $orderSql 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$danhSachSanPham = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlSuggest = "
    SELECT sp.*, 
           (SELECT duongDanAnh FROM anhSanPham asp WHERE asp.maSanPham = sp.maSanPham AND asp.laAnhChinh = 1 LIMIT 1) AS anhDaiDien 
    FROM sanPham sp 
    WHERE sp.trangThai = 'Còn hàng'
    ORDER BY RAND() 
    LIMIT 4
";
$stmtSuggest = $pdo->query($sqlSuggest);
$danhSachGoiY = $stmtSuggest->fetchAll(PDO::FETCH_ASSOC);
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
            <form id="filterForm" method="POST" action="CuaHangPhuKien.php" class="store__inner">
                
                <input type="hidden" name="category" id="inputCategory" value="<?= htmlspecialchars($category) ?>">
                <input type="hidden" name="age" id="inputAge" value="<?= htmlspecialchars($age_filter) ?>">
                <input type="hidden" name="page" id="inputPage" value="<?= $page ?>">

                

                <div class="store__top">
                    <div class="store__search-row">
                        <div class="store__search-large" style="display: flex; align-items: center; background: #f5f7fa; border-radius: 20px; padding: 0 16px; height: 56px; border: 1px solid #cfe5e7; width: 100%; max-width: 600px;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" style="margin-right: 12px;">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="search" name="search" placeholder="Tìm kiếm phụ kiện..." value="<?= htmlspecialchars($search) ?>" style="border: none; background: transparent; outline: none; width: 100%; font-size: 16px;" />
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

                <div class="store__body" style="display: flex; gap: 32px; align-items: flex-start; margin-top: 32px;">
                    <aside class="store__aside" aria-label="Bộ lọc">
    <div class="store__aside-header">
        <h2 class="store__aside-title" id="store-title">Bộ lọc</h2>
        
    </div>
    
    <div class="store__filter-group">
        <span class="store__filter-label">Loài</span>
        <div class="store__filter-options">
            <button type="button" class="store__filter-option filter-category <?= $category === '' ? 'store__filter-option--selected' : '' ?>" data-value="">
                <span class="store__filter-check"></span><span>Tất cả</span>
            </button>
            <button type="button" class="store__filter-option filter-category <?= $category === '1' ? 'store__filter-option--selected' : '' ?>" data-value="1">
                <span class="store__filter-check"></span><span>Chó</span>
            </button>
            <button type="button" class="store__filter-option filter-category <?= $category === '2' ? 'store__filter-option--selected' : '' ?>" data-value="2">
                <span class="store__filter-check"></span><span>Mèo</span>
            </button>
        </div>
    </div>

    <div class="store__filter-group">
        <span class="store__filter-label">Khoảng giá</span>
        <div class="store__price-range">
            <span>200k</span>
            <span id="priceDisplay"><?= number_format($max_price, 0, ',', '.') ?>đ</span>
        </div>
        <input type="range" name="max_price" min="200000" max="50000000" step="100000" value="<?= $max_price ?>" class="price-slider" id="priceSlider" oninput="document.getElementById('priceDisplay').innerText = new Intl.NumberFormat('vi-VN').format(this.value) + 'đ'" />
    </div>

    <button type="submit" class="store__apply">Áp dụng lọc</button>
</aside>

                    <div class="store__main" style="flex: 1; display: flex; flex-direction: column; gap: 24px;">
                        <div class="store__toolbar" style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="store__count" style="font-size: 14px;">Hiển thị <strong><?= $totalRecords ?></strong> sản phẩm</span>
                            <div class="store__sort" style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500;">
                                <span class="store__sort-label">Sắp xếp:</span>
                                <select name="sort" style="padding: 8px 36px 8px 16px; font-family: inherit; font-size: 14px; font-weight: 600; color: #0d1a1b; border: 1px solid #cfe5e7; border-radius: 8px; outline: none; cursor: pointer; appearance: none; background: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E') no-repeat right 8px center; background-size: 16px;" onchange="document.getElementById('inputPage').value=1; document.getElementById('filterForm').submit();">
                                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                                </select>
                            </div>
                        </div>

                        <div class="store__grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                            <?php if (count($danhSachSanPham) > 0): ?>
                                <?php foreach ($danhSachSanPham as $sp): ?>
                                    <?php $hinhAnh = !empty($sp['anhDaiDien']) ? $sp['anhDaiDien'] : '../assets/images/default-item.png'; ?>
                                    <article class="store__card" style="background: #fff; border: 1px solid #f4efe6; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;">
                                        <div class="store__card-media" style="position: relative; height: 240px;">
                                            <?php if($sp['laNoiBat'] == 1): ?>
                                                <span class="store__card-badge" style="position: absolute; top: 12px; left: 12px; padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 800; background: #ff9800; color: white;">Nổi bật</span>
                                            <?php endif; ?>
                                            <img src="<?= htmlspecialchars($hinhAnh) ?>" alt="<?= htmlspecialchars($sp['tenSanPham']) ?>" style="width: 100%; height: 100%; object-fit: cover;" />
                                        </div>
                                        <div class="store__card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 8px; flex: 1;">
                                            <div class="store__card-cat" style="font-size: 12px; font-weight: 700; color: #6b7280; text-transform: uppercase;"><?= htmlspecialchars($sp['thuongHieu'] ?? 'PHỤ KIỆN') ?></div>
                                            <h3 class="store__card-title" style="font-size: 16px; font-weight: 700; margin: 0; color: #0d1a1b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($sp['tenSanPham']) ?></h3>
                                            <div class="store__card-rating" style="display: flex; gap: 4px; align-items: center; font-size: 12px; color: #6b7280;">
                                                <img src="../assets/icon/CuaHangPhuKien/Icon-11.svg" alt="" width="12" />
                                                <img src="../assets/icon/CuaHangPhuKien/Icon-11.svg" alt="" width="12" />
                                                <img src="../assets/icon/CuaHangPhuKien/Icon-11.svg" alt="" width="12" />
                                                <img src="../assets/icon/CuaHangPhuKien/Icon-11.svg" alt="" width="12" />
                                                <img src="../assets/icon/CuaHangPhuKien/Icon-8.svg" alt="" width="12" />
                                                <span>(<?= $sp['soLuongDaBan'] ?>)</span>
                                            </div>
                                            <div class="store__card-meta" style="font-size: 13px; color: #6b7280;">Chất liệu: <?= htmlspecialchars($sp['chatLieu'] ?? 'Tiêu chuẩn') ?></div>
                                            <div class="store__card-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 16px;">
                                                <span class="store__card-price" style="font-size: 20px; font-weight: 800; color: #ff9800;"><?= number_format($sp['giaGoc'], 0, ',', '.') ?>đ</span>
                                                <a href="ChiTietSanPham.php?id=<?= $sp['maSanPham'] ?>" style="text-decoration: none;">
                                                    <button type="button" style="padding: 10px 20px; background-color: #0d1a1b; color: white; border: none; border-radius: 8px; font-weight: 700; font-family: inherit; cursor: pointer;">Chi tiết</button>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="grid-column: 1 / -1; text-align: center; padding: 40px 0;">Không tìm thấy phụ kiện nào phù hợp.</p>
                            <?php endif; ?>
                        </div>

                        <?php if ($totalPages > 1): ?>
                        <nav class="store__pagination" aria-label="Phân trang" style="display: flex; justify-content: center; gap: 8px; margin-top: 24px;">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <button type="button" class="store__page-btn" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 1px solid <?= $i === $page ? '#ff9800' : '#cfe5e7' ?>; border-radius: 8px; font-weight: 700; background: <?= $i === $page ? '#ff9800' : 'transparent' ?>; color: <?= $i === $page ? '#fff' : '#0d1a1b' ?>; cursor: pointer;" onclick="document.getElementById('inputPage').value=<?= $i ?>; document.getElementById('filterForm').submit();"><?= $i ?></button>
                            <?php endfor; ?>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </form>

            <?php if (count($danhSachGoiY) > 0): ?>
            <section class="suggested" style="margin-top: 64px; border-top: 1px solid #cfe5e7; padding-top: 40px;">
                <div class="suggested__header" style="margin-bottom: 24px;">
                    <h2 class="suggested__title" style="font-size: 24px; font-weight: 800; color: #0d1a1b; margin: 0;">Gợi ý mua kèm</h2>              
                </div>
                <div class="suggested__grid" style="display: flex; gap: 24px; overflow-x: auto; padding-bottom: 16px;">
                    <?php foreach ($danhSachGoiY as $gy): ?>
                    <article class="suggested__card" style="min-width: 280px; display: flex; gap: 16px; align-items: center; background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #f4efe6;">
                        <img src="<?= htmlspecialchars($gy['anhDaiDien'] ?? '../assets/images/default-item.png') ?>" alt="" style="width: 80px; height: 80px; border-radius: 8px; object-fit: cover;" />
                        <div class="suggested__info" style="display: flex; flex-direction: column; gap: 4px; flex: 1;">
                            <h4 class="suggested__name" style="font-size: 14px; font-weight: 700; margin: 0; color: #0d1a1b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;"><?= htmlspecialchars($gy['tenSanPham']) ?></h4>
                            <span class="suggested__price" style="font-size: 14px; font-weight: 700; color: #ff9800;"><?= number_format($gy['giaGoc'], 0, ',', '.') ?>đ</span>
                            <a href="ChiTietSanPham.php?id=<?= $gy['maSanPham'] ?>" style="text-decoration: none; margin-top: 4px;">
                                <button type="button" style="font-size: 10px; font-weight: 700; padding: 6px 12px; background: transparent; border: 1px solid #ff9800; color: #ff9800; border-radius: 4px; cursor: pointer; text-transform: uppercase;">Chi tiết</button>
                            </a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </section>

        <?php include '../includes/footer.php'; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryBtns = document.querySelectorAll('.filter-category');
    const inputCategory = document.getElementById('inputCategory');
    const inputPage = document.getElementById('inputPage');

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            categoryBtns.forEach(b => {
                b.classList.remove('store__filter-option--selected');
                b.style.fontWeight = '400';
                b.style.color = '#6b7280';
                b.querySelector('.store__filter-check').style.background = '#fff';
                b.querySelector('.store__filter-check').style.borderColor = '#cfe5e7';
            });
            
            this.classList.add('store__filter-option--selected');
            this.style.fontWeight = '700';
            this.style.color = '#0d1a1b';
            this.querySelector('.store__filter-check').style.background = '#ff9800';
            this.querySelector('.store__filter-check').style.borderColor = '#ff9800';
            
            inputCategory.value = this.getAttribute('data-value');
            inputPage.value = 1; 
        });
    });
});
</script>
</body>
</html>