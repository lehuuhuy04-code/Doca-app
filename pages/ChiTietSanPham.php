<?php 
session_start();
require_once '../includes/db_connect.php';

// 1. BẮT ID SẢN PHẨM TỪ URL
$idSanPham = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idSanPham == 0) {
    echo "<script>alert('Không tìm thấy sản phẩm!'); window.location.href='CuaHangThuCung.php';</script>";
    exit();
}

// 2. KÉO DỮ LIỆU SẢN PHẨM
$stmt = $pdo->prepare("SELECT * FROM sanpham WHERE maSanPham = ?");
$stmt->execute([$idSanPham]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<script>alert('Sản phẩm không tồn tại!'); window.location.href='CuaHangThuCung.php';</script>";
    exit();
}

// 3. XỬ LÝ KHI KHÁCH BẤM "THÊM VÀO GIỎ" HOẶC "MUA NGAY"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['add_to_cart']) || isset($_POST['buy_now']))) {
    if (!isset($_SESSION['maNguoiDung'])) {
        echo "<script>alert('Vui lòng đăng nhập để mua hàng!'); window.location.href='../Login.php';</script>";
        exit();
    }
    
    $idUser = $_SESSION['maNguoiDung'];
    $soLuongMua = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    $kichThuoc = isset($_POST['selected_size']) ? trim($_POST['selected_size']) : null;
    $tenMau = isset($_POST['selected_color']) ? trim($_POST['selected_color']) : null;
    
    // Tìm mã biến thể trong CSDL (Dựa vào size và màu khách chọn)
    $maBienThe = null;
    if ($kichThuoc || $tenMau) {
        $stmtBt = $pdo->prepare("SELECT maBienThe FROM bienthesanpham WHERE maSanPham = ? AND kichThuoc = ? AND tenMau = ? LIMIT 1");
        $stmtBt->execute([$idSanPham, $kichThuoc, $tenMau]);
        $maBienThe = $stmtBt->fetchColumn() ?: null;
    }
    
    // Tìm hoặc tạo giỏ hàng cho User
    $stmtGio = $pdo->prepare("SELECT maGioHang FROM giohang WHERE maNguoiDung = ?");
    $stmtGio->execute([$idUser]);
    $maGio = $stmtGio->fetchColumn();
    
    if (!$maGio) {
        $pdo->prepare("INSERT INTO giohang(maNguoiDung) VALUES(?)")->execute([$idUser]);
        $maGio = $pdo->lastInsertId();
    }
    
    // Kiểm tra sản phẩm (cùng Size/Màu) đã có trong giỏ chưa
    $checkSql = "SELECT maChiTietGio, soLuong FROM chitietgiohang WHERE maGioHang = ? AND maSanPham = ?";
    $checkParams = [$maGio, $idSanPham];
    if ($maBienThe) {
        $checkSql .= " AND maBienThe = ?";
        $checkParams[] = $maBienThe;
    } else {
        $checkSql .= " AND maBienThe IS NULL";
    }
    
    $stmtCheckCart = $pdo->prepare($checkSql);
    $stmtCheckCart->execute($checkParams);
    $existItem = $stmtCheckCart->fetch(PDO::FETCH_ASSOC);
    
    $maChiTietGio = null;
    if ($existItem) {
        // Nếu có rồi thì cộng dồn số lượng
        $newQty = $existItem['soLuong'] + $soLuongMua;
        $pdo->prepare("UPDATE chitietgiohang SET soLuong = ? WHERE maChiTietGio = ?")->execute([$newQty, $existItem['maChiTietGio']]);
        $maChiTietGio = $existItem['maChiTietGio'];
    } else {
        // Chưa có thì thêm mới
        $pdo->prepare("INSERT INTO chitietgiohang(maGioHang, maSanPham, maBienThe, soLuong) VALUES(?, ?, ?, ?)")->execute([$maGio, $idSanPham, $maBienThe, $soLuongMua]);
        $maChiTietGio = $pdo->lastInsertId();
    }
    
    // LOGIC PHÂN NHÁNH: Mua Ngay vs Thêm Giỏ Hàng
    if (isset($_POST['buy_now'])) {
        echo "<form id='checkoutForm' method='POST' action='ThanhToanDonHang.php'>
                <input type='hidden' name='selected_items' value='$maChiTietGio'>
              </form>
              <script>document.getElementById('checkoutForm').submit();</script>";
        exit();
    } else {
        echo "<script>alert('Đã thêm sản phẩm vào giỏ hàng!'); window.location.href='GioHangCuaBan.php';</script>";
        exit();
    }
}

$page_title = htmlspecialchars($product['tenSanPham']) . " - DoCa";
$page_css = "../assets/css/ChiTietSanPham.css";  

// --- XỬ LÝ DỮ LIỆU ĐÁNH GIÁ SẢN PHẨM ---
$stmtDanhGia = $pdo->prepare("SELECT soSao FROM danhgia WHERE maSanPham = ?");
$stmtDanhGia->execute([$idSanPham]);
$allRatings = $stmtDanhGia->fetchAll(PDO::FETCH_COLUMN);

$totalReviews = count($allRatings);
$avgRating = 0;
$starCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

if ($totalReviews > 0) {
    $avgRating = round(array_sum($allRatings) / $totalReviews, 1);
    foreach ($allRatings as $sao) {
        if (isset($starCounts[$sao])) {
            $starCounts[$sao]++;
        }
    }
}

// Lấy danh sách bình luận chi tiết có bắt lỗi thông minh
$reviewList = [];
try {
    // Giả sử bảng tên là nguoidung và cột hoVaTen
    $stmtList = $pdo->prepare("
        SELECT d.*, n.hoVaTen 
        FROM danhgia d 
        LEFT JOIN nguoidung n ON d.maNguoiDung = n.maNguoiDung 
        WHERE d.maSanPham = ? 
        ORDER BY d.ngayTao DESC LIMIT 10
    ");
    $stmtList->execute([$idSanPham]);
    $reviewList = $stmtList->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Nếu bảng người dùng tên khác, tự động rớt xuống phương án 2: Chỉ lấy đánh giá
    $stmtFallback = $pdo->prepare("SELECT * FROM danhgia WHERE maSanPham = ? ORDER BY ngayTao DESC LIMIT 10");
    $stmtFallback->execute([$idSanPham]);
    $reviewList = $stmtFallback->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Breadcrumb -->
    <div class="container">
      <div class="breadcrumb">
        <a href="#" class="breadcrumb-link">Trang chủ</a>
        <span class="breadcrumb-separator">/</span>
        <a href="#" class="breadcrumb-link">Cửa hàng</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current"
          >Dây dắt Thú Cưng Professional Teal/Navy Edition</span
        >
      </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <div class="container">
        <div class="product-section">
          <!-- Product Images -->
          <div class="product-images">
            <div class="main-image">
              <span class="badge badge-new">Mới về</span>
              <img
                src="../assets/icon/ChiTietSanPham/1.png"
                alt="Product main image"
                class="img-fluid"
              />
            </div>
            <div class="thumbnail-images">
              <div class="thumbnail active">
                <img src="../assets/icon/ChiTietSanPham/2.png" alt="Thumbnail 1" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietSanPham/3.png" alt="Thumbnail 2" />
              </div>
              <div class="thumbnail">
                <img src="../assets/icon/ChiTietSanPham/4.png" alt="Thumbnail 3" />
              </div>
              <div class="thumbnail">
                <div class="thumbnail-overlay">+3</div>
                <img src="../assets/icon/ChiTietSanPham/5.png" alt="Thumbnail 4" />
              </div>
            </div>
          </div>

          <!-- Product Details -->
          <div class="product-info">
            <div class="flex items-center mb-2">
              <span class="status-badge"><?= mb_strtoupper($product['trangThai'], 'UTF-8') ?></span>
              <div class="rating-stars text-sm">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
              </div>
              <span class="text-sm text-gray ml-2">(124 đánh giá)</span>
            </div>

            <h1 class="text-3xl mb-2 font-bold">
              <?= htmlspecialchars($product['tenSanPham']) ?>
            </h1>
            <p class="text-sm text-gray mb-6">
              Mã SP: <?= htmlspecialchars($product['sku']) ?> | Đã bán <?= number_format($product['soLuongDaBan']) ?> sản phẩm
            </p>

            <div class="price-box mb-6">
              <?php if (!empty($product['giaKhuyenMai']) && $product['giaKhuyenMai'] > 0): ?>
                  <span class="price-current"><?= number_format($product['giaKhuyenMai'], 0, ',', '.') ?>đ</span>
                  <span class="price-old"><?= number_format($product['giaGoc'], 0, ',', '.') ?>đ</span>
                  <span class="discount-tag">-<?= round((($product['giaGoc'] - $product['giaKhuyenMai']) / $product['giaGoc']) * 100) ?>%</span>
              <?php else: ?>
                  <span class="price-current"><?= number_format($product['giaGoc'], 0, ',', '.') ?>đ</span>
              <?php endif; ?>
            </div>

            <form method="POST" action="" id="productForm">
                <input type="hidden" name="selected_size" id="input_size" value="S">
                <input type="hidden" name="selected_color" id="input_color" value="Teal">

                <div class="options-group">
                  <span class="option-label">Kích thước</span>
                  <div class="flex gap-3" id="size-options">
                    <button type="button" class="size-btn active" data-size="S">S</button>
                    <button type="button" class="size-btn" data-size="M">M</button>
                    <button type="button" class="size-btn" data-size="L">L</button>
                  </div>
                </div>

                <div class="options-group">
                  <span class="option-label">Màu sắc</span>
                  <div class="flex gap-3" id="color-options">
                    <button type="button" class="color-btn active" data-color="Teal"><div class="color-circle" style="background-color: #0d9488"></div></button>
                    <button type="button" class="color-btn" data-color="Navy"><div class="color-circle" style="background-color: #1e293b"></div></button>
                    <button type="button" class="color-btn" data-color="Red"><div class="color-circle" style="background-color: #ef4444"></div></button>
                  </div>
                </div>

                <div class="action-buttons">
                  <div class="qty-selector">
                    <button type="button" class="qty-btn" onclick="let q=document.getElementById('qty'); if(q.value>1) q.value--;">-</button>
                    <input type="text" name="qty" id="qty" value="1" class="qty-input" readonly />
                    <button type="button" class="qty-btn" onclick="document.getElementById('qty').value++;">+</button>
                  </div>
                  
                  <?php if(isset($_SESSION['maNguoiDung'])): ?>
                      <button type="submit" name="buy_now" class="btn-primary">Mua ngay</button>
                      <button type="submit" name="add_to_cart" class="btn-secondary">
                        <img src="../assets/icon/ChiTietSanPham/Icon.svg" alt="" />
                        <span>Thêm vào giỏ</span>
                      </button>
                  <?php else: ?>
                      <button type="button" onclick="alert('Vui lòng đăng nhập để mua hàng!'); window.location.href='../Login.php';" class="btn-primary">Mua ngay</button>
                      <button type="button" onclick="alert('Vui lòng đăng nhập để mua hàng!'); window.location.href='../Login.php';" class="btn-secondary">
                        <img src="../assets/icon/ChiTietSanPham/Icon.svg" alt="" />
                        <span>Thêm vào giỏ</span>
                      </button>
                  <?php endif; ?>
                </div>
            </form>
            
            <div class="shipping-box">
              <div class="shipping-item">
                <div class="shipping-icon"><img src="../assets/icon/ChiTietSanPham/Icon (1).svg" alt="" /></div>
                <div class="shipping-content">
                  <div class="font-bold text-sm">Vận chuyển siêu tốc</div>
                  <div class="text-xs text-gray">Giao nhanh 24h tại TP.HCM & Hà Nội</div>
                </div>
              </div>
              <div class="shipping-item">
                <div class="shipping-icon"><img src="../assets/icon/ChiTietSanPham/Icon (2).svg" alt="" /></div>
                <div class="shipping-content">
                  <div class="font-bold text-sm">7 ngày đổi trả</div>
                  <div class="text-xs text-gray">Đổi trả miễn phí nếu sản phẩm lỗi từ NSX</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Information Tabs -->
        <section class="product-info-section">
          <div class="info-card">
            <h2 class="section-title">
                Thông tin cơ bản
            </h2>
            <div class="info-grid">
              <div class="info-row">
                <span class="info-label">Thương hiệu</span>
                <span class="info-value"><?= htmlspecialchars($product['thuongHieu'] ?? 'DoCa') ?></span>
              </div>
              <div class="info-row">
                <span class="info-label">Xuất xứ</span>
                <span class="info-value"><?= htmlspecialchars($product['xuatXu'] ?? 'Đang cập nhật') ?></span>
              </div>
              <div class="info-row">
                <span class="info-label">Chất liệu</span>
                <span class="info-value"><?= htmlspecialchars($product['chatLieu'] ?? 'Đang cập nhật') ?></span>
              </div>
              <div class="info-row">
                <span class="info-label">Bảo hành</span>
                <span class="info-value"><?= htmlspecialchars($product['thoiGianBaoHanh'] ?? 'Theo chính sách NSX') ?></span>
              </div>
            </div>
          </div>
        </section>

        <!-- Product Description -->
        <section class="product-description">
          <h2 class="section-title-large">Mô tả chi tiết</h2>
          <div class="description-content">
            <p>
              Dây dắt chuyên nghiệp PawGear Pro được thiết kế đặc biệt cho các
              hoạt động ngoài trời cường độ cao. Với chất liệu Nylon 1000D siêu
              bền và tay cầm lót đệm neoprene êm ái, sản phẩm giúp bạn kiểm soát
              thú cưng tốt hơn mà không gây đau tay.
            </p>
            <p><strong>Đặc điểm nổi bật:</strong></p>
            <ul class="feature-list">
              <li>
                Hệ thống khóa chốt thép không gỉ chịu lực kéo lên đến 150kg.
              </li>
              <li>Dải phản quang ban đêm giúp bảo vệ an toàn tối đa.</li>
              <li>Thiết kế công thái học giảm áp lực lên cổ thú cưng.</li>
            </ul>
          </div>
        </section>
          <?php
          // Lấy 4 sản phẩm cùng danh mục, trừ sản phẩm hiện tại ra
          $stmtRelated = $pdo->prepare("
              SELECT sp.maSanPham, sp.tenSanPham, sp.giaGoc, sp.giaKhuyenMai,
                     (SELECT duongDanAnh FROM anhsanpham asp WHERE asp.maSanPham = sp.maSanPham AND asp.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
              FROM sanpham sp
              WHERE sp.maDanhMuc = ? AND sp.maSanPham != ? AND sp.trangThai != 'Hết hàng'
              ORDER BY sp.maSanPham DESC
              LIMIT 4
          ");
          $stmtRelated->execute([$product['maDanhMuc'], $idSanPham]);
          $relatedProducts = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);

          // Nếu cùng danh mục không đủ 4 cái, lấy thêm các sản phẩm khác đắp vào cho đẹp layout
          if (count($relatedProducts) < 4) {
              $limitExtra = 4 - count($relatedProducts);
              $excludeIds = [$idSanPham];
              foreach ($relatedProducts as $rp) $excludeIds[] = $rp['maSanPham'];
              $inClause = implode(',', $excludeIds);
              
              $stmtExtra = $pdo->prepare("
                  SELECT sp.maSanPham, sp.tenSanPham, sp.giaGoc, sp.giaKhuyenMai,
                         (SELECT duongDanAnh FROM anhsanpham asp WHERE asp.maSanPham = sp.maSanPham AND asp.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
                  FROM sanpham sp
                  WHERE sp.maSanPham NOT IN ($inClause) AND sp.trangThai != 'Hết hàng'
                  ORDER BY sp.maSanPham DESC
                  LIMIT $limitExtra
              ");
              $stmtExtra->execute();
              $extraProducts = $stmtExtra->fetchAll(PDO::FETCH_ASSOC);
              $relatedProducts = array_merge($relatedProducts, $extraProducts);
          }
        ?>

        <section class="related-products">
          <div class="section-header">
            <h2 class="section-title-large">Sản phẩm liên quan</h2>
            <div class="navigation-arrows">
              <button class="arrow-btn">←</button>
              <button class="arrow-btn">→</button>
            </div>
          </div>
          <div class="products-grid">
            <?php foreach ($relatedProducts as $rp): 
                // Fix lỗi ảnh: Do CSDL các sản phẩm 1,2,3,4,5 chưa có ảnh, ta dùng 5.png làm mặc định
                $anh = '../assets/icon/ChiTietSanPham/5.png'; 
                if (!empty($rp['anhDaiDien'])) {
                    // Nếu DB có ảnh (ví dụ 1.png), ghép đúng đường dẫn của em
                    $anh = '../assets/icon/ChiTietSanPham/' . $rp['anhDaiDien'];
                }
            ?>
            <div class="product-card" onclick="window.location.href='ChiTietSanPham.php?id=<?= $rp['maSanPham'] ?>'" style="cursor: pointer;">
              <img
                src="<?= htmlspecialchars($anh) ?>"
                alt="<?= htmlspecialchars($rp['tenSanPham']) ?>"
                class="product-img"
              />
              <div class="product-info-mini">
                <?php if (!empty($rp['giaKhuyenMai']) && $rp['giaKhuyenMai'] > 0 && $rp['giaKhuyenMai'] < $rp['giaGoc']): ?>
                    <span class="product-price-mini"><?= number_format($rp['giaKhuyenMai'], 0, ',', '.') ?>đ</span>
                    <p class="product-name-mini"><?= htmlspecialchars($rp['tenSanPham']) ?></p>
                    <span class="product-price-old-mini"><?= number_format($rp['giaGoc'], 0, ',', '.') ?>đ</span>
                <?php else: ?>
                    <span class="product-price-mini"><?= number_format($rp['giaGoc'], 0, ',', '.') ?>đ</span>
                    <p class="product-name-mini"><?= htmlspecialchars($rp['tenSanPham']) ?></p>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </section>
        <!-- Reviews Section -->
        <section class="reviews-section">
          <h2 class="section-title-large">Đánh giá & Nhận xét</h2>
          <div class="reviews-summary">
            <div class="rating-overview">
              <div class="rating-score"><?= $totalReviews > 0 ? number_format($avgRating, 1) : '0.0' ?></div>
              <div class="rating-details">
                <div class="stars-large">
                  <?php 
                    $fullStars = floor($avgRating);
                    $hasHalf = ($avgRating - $fullStars) >= 0.5;
                    for($i=1; $i<=5; $i++) {
                        if($i <= $fullStars) echo '<span class="star filled">★</span>';
                        elseif($i == $fullStars + 1 && $hasHalf) echo '<span class="star half">★</span>';
                        else echo '<span class="star">★</span>';
                    }
                  ?>
                </div>
                <p class="rating-text">Trên cơ sở <?= $totalReviews ?> đánh giá</p>
              </div>
            </div>
            
            <div class="rating-bars">
              <?php for($i = 5; $i >= 1; $i--): 
                  $percent = $totalReviews > 0 ? round(($starCounts[$i] / $totalReviews) * 100) : 0;
              ?>
              <div class="rating-bar-item">
                <span class="rating-bar-label"><?= $i ?></span>
                <div class="rating-bar">
                  <div class="rating-bar-fill" style="width: <?= $percent ?>%"></div>
                </div>
                <span class="rating-bar-percent"><?= $percent ?>%</span>
              </div>
              <?php endfor; ?>
            </div>
          </div>

          <div class="review-filters">
            <button class="filter-btn active">Tất cả</button>
            <button class="filter-btn">Mới nhất</button>
            <button class="filter-btn">5 sao</button>
            <button class="filter-btn">4 sao</button>
          </div>

          <div class="reviews-list">
            <?php if (empty($reviewList)): ?>
                <div class="review-item" style="border: none; justify-content: center; color: #64748b;">
                    Chưa có đánh giá nào cho sản phẩm này.
                </div>
            <?php else: foreach ($reviewList as $rev): 
                $tenKhach = !empty($rev['hoVaTen']) ? $rev['hoVaTen'] : 'Khách hàng';
                $chuCaiDau = mb_substr($tenKhach, 0, 1, "UTF-8");
            ?>
            <div class="review-item">
              <div class="review-avatar" style="background: #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px;">
                 <?= htmlspecialchars($chuCaiDau) ?>
              </div>
              <div class="review-content">
                <div class="review-header">
                  <h4 class="review-author"><?= htmlspecialchars($tenKhach) ?></h4>
                  <span class="review-date"><?= date('d/m/Y', strtotime($rev['ngayTao'])) ?></span>
                </div>
                <div class="review-rating">
                  <?php for($i=1; $i<=5; $i++): ?>
                      <span class="star <?= ($i <= $rev['soSao']) ? 'filled' : '' ?>">★</span>
                  <?php endfor; ?>
                </div>
                <p class="review-text">
                  <?= nl2br(htmlspecialchars($rev['binhLuan'])) ?>
                </p>
                <div class="review-footer">
                  <button class="review-action">
                    <span class="icon">👍</span> Hữu ích (<?= $rev['luotHuuIch'] ?? 0 ?>)
                  </button>
                  <button class="review-action">Trả lời</button>
                </div>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>

          <?php if ($totalReviews > 10): ?>
            <button class="btn-load-more">Hiển thị thêm <?= $totalReviews - 10 ?> đánh giá</button>
          <?php endif; ?>
        </section>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
    <script>
      // Xử lý khi khách click chọn Size
      const sizeBtns = document.querySelectorAll('.size-btn');
      const sizeInput = document.getElementById('input_size');
      
      sizeBtns.forEach(btn => {
          btn.addEventListener('click', () => {
              // Bỏ class active ở tất cả nút
              sizeBtns.forEach(b => b.classList.remove('active'));
              // Sáng nút được chọn
              btn.classList.add('active');
              // Lưu value vào form ẩn
              sizeInput.value = btn.getAttribute('data-size');
          });
      });

      // Xử lý khi khách click chọn Màu sắc
      const colorBtns = document.querySelectorAll('.color-btn');
      const colorInput = document.getElementById('input_color');
      
      colorBtns.forEach(btn => {
          btn.addEventListener('click', () => {
              colorBtns.forEach(b => b.classList.remove('active'));
              btn.classList.add('active');
              colorInput.value = btn.getAttribute('data-color');
          });
      });
    </script>
  </body>
</html>
