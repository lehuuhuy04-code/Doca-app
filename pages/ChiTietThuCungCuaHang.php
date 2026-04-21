<?php 
session_start();
require_once '../includes/db_connect.php'; 

// 1. LẤY MÃ THÚ CƯNG TỪ URL (Bắt cả 'maThuCung' và 'id' để chống lỗi)
$maThuCung = 0;
if (isset($_GET['maThuCung'])) {
    $maThuCung = (int)$_GET['maThuCung'];
} elseif (isset($_GET['id'])) {
    $maThuCung = (int)$_GET['id'];
}

if ($maThuCung == 0) {
    echo "<script>alert('Không tìm thấy bé thú cưng này!'); window.location.href='CuaHangThuCung.php';</script>";
    exit();
}

// 2. KÉO THÔNG TIN THÚ CƯNG
$stmt = $pdo->prepare("SELECT * FROM thucung WHERE maThuCung = ?");
$stmt->execute([$maThuCung]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    echo "<script>alert('Thú cưng không tồn tại hoặc đã bị bán!'); window.location.href='CuaHangThuCung.php';</script>";
    exit();
}

// 3. KÉO ẢNH THÚ CƯNG
$stmtImg = $pdo->prepare("SELECT duongDanAnh FROM anhthucung WHERE maThuCung = ? ORDER BY laAnhChinh DESC");
$stmtImg->execute([$maThuCung]);
$images = $stmtImg->fetchAll(PDO::FETCH_ASSOC);

// 4. KÉO LỊCH SỬ TIÊM PHÒNG
$stmtVac = $pdo->prepare("SELECT * FROM lichsutiemphong WHERE maThuCung = ? ORDER BY ngayTiem ASC");
$stmtVac->execute([$maThuCung]);
$vaccines = $stmtVac->fetchAll(PDO::FETCH_ASSOC);

// 5. XỬ LÝ KHI BẤM NÚT "MUA NGAY" HOẶC "THÊM VÀO GIỎ"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['add_to_cart']) || isset($_POST['buy_now']))) {
    // Chặn luồng nếu chưa đăng nhập (Bảo mật 2 lớp)
    if (!isset($_SESSION['maNguoiDung'])) {
        echo "<script>alert('Vui lòng đăng nhập để thực hiện!'); window.location.href='../Login.php';</script>";
        exit();
    }

    $idUser = $_SESSION['maNguoiDung'];

    // Lấy hoặc tạo Giỏ hàng
    $stmtGio = $pdo->prepare("SELECT maGioHang FROM giohang WHERE maNguoiDung = ?");
    $stmtGio->execute([$idUser]);
    $maGio = $stmtGio->fetchColumn();

    if (!$maGio) {
        $pdo->prepare("INSERT INTO giohang(maNguoiDung) VALUES(?)")->execute([$idUser]);
        $maGio = $pdo->lastInsertId();
    }

    // Kiểm tra xem bé thú cưng này đã trong giỏ chưa (Thú cưng chỉ mua SL 1)
    $stmtCheck = $pdo->prepare("SELECT maChiTietGio FROM chitietgiohang WHERE maGioHang = ? AND maThuCung = ?");
    $stmtCheck->execute([$maGio, $maThuCung]);
    $existItem = $stmtCheck->fetchColumn();

    $maChiTietGio = $existItem;
    if (!$existItem) {
        // Nếu chưa có thì thêm vào
        $pdo->prepare("INSERT INTO chitietgiohang(maGioHang, maThuCung, soLuong) VALUES(?, ?, 1)")->execute([$maGio, $maThuCung]);
        $maChiTietGio = $pdo->lastInsertId();
    }

    // LOGIC PHÂN NHÁNH MUA NGAY vs THÊM VÀO GIỎ
    if (isset($_POST['buy_now'])) {
        // Tự động tạo một form ngầm và submit nó sang trang Thanh Toán
        echo "<form id='checkoutForm' method='POST' action='ThanhToanDonHang.php'>
                <input type='hidden' name='selected_items' value='$maChiTietGio'>
              </form>
              <script>document.getElementById('checkoutForm').submit();</script>";
        exit();
    } else {
        echo "<script>alert('Đã đón bé vào giỏ hàng!'); window.location.href='GioHangCuaBan.php';</script>";
        exit();
    }
}

$page_title = htmlspecialchars($pet['tenGiong']) . " - DoCa";
$page_css = "../assets/css/ChiTietThuCungCuaHang.css";  
?>

<div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>
    <!-- Main Content -->
    <main class="main-content">
      

      <!-- Product Section -->
      <section class="product-section">
        <div class="product-gallery">
          <div class="main-image">
            <?php 
              $mainImg = !empty($images) ? $images[0]['duongDanAnh'] : 'assets/images/default-pet.png';
              $mainImgSrc = (strpos($mainImg, '../') === 0 || strpos($mainImg, 'http') === 0) ? $mainImg : '../' . $mainImg;
            ?>
            <img src="<?= htmlspecialchars($mainImgSrc) ?>" alt="<?= htmlspecialchars($pet['tenGiong']) ?>" />
          </div>
          <div class="thumbnail-list">
            <?php foreach($images as $index => $img): if($index > 3) break; 
                $src = (strpos($img['duongDanAnh'], '../') === 0 || strpos($img['duongDanAnh'], 'http') === 0) ? $img['duongDanAnh'] : '../' . $img['duongDanAnh'];
            ?>
            <div class="thumbnail <?= $index == 0 ? 'active' : '' ?>">
              <img src="<?= htmlspecialchars($src) ?>" alt="Thumbnail <?= $index ?>" />
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="product-info">
          <div class="product-header">
            <h1 class="product-title">
              <?= htmlspecialchars($pet['tenGiong']) ?>
            </h1>
            <p class="product-sku">Mã định danh: <span><?= htmlspecialchars($pet['sku']) ?></span></p>
          </div>

          <div class="product-rating">
            <div class="stars">
              <span class="star filled">★</span><span class="star filled">★</span><span class="star filled">★</span><span class="star filled">★</span><span class="star filled">★</span>
            </div>
            <span class="rating-count">5.0 (<?= $pet['luotYeuThich'] ?> lượt thích)</span>
          </div>

          <div class="product-price">
            <span class="current-price"><?= number_format($pet['giaGoc'], 0, ',', '.') ?>₫</span>
            <?php if (!empty($pet['giaCu']) && $pet['giaCu'] > $pet['giaGoc']): ?>
                <span class="original-price"><?= number_format($pet['giaCu'], 0, ',', '.') ?>₫</span>
                <p class="savings">Tiết kiệm <?= number_format($pet['giaCu'] - $pet['giaGoc'], 0, ',', '.') ?>₫ (Ưu đãi tháng này)</p>
            <?php endif; ?>
          </div>

          <form method="POST" action="">
              <div class="product-actions">
                <?php if(isset($_SESSION['maNguoiDung'])): ?>
                    <button type="submit" name="buy_now" class="btn-buy">
                      <img src="../assets/icon/ChiTietThuCung/Icon-5.svg" alt=""> Mua ngay
                    </button>
                    <button type="submit" name="add_to_cart" class="btn-cart">
                      <img src="../assets/icon/Header/Basket.svg" alt=""> Giỏ hàng
                    </button>
                <?php else: ?>
                    <button type="button" onclick="alert('Vui lòng đăng nhập để đón bé!'); window.location.href='../Login.php';" class="btn-buy">
                      <img src="../assets/icon/ChiTietThuCung/Icon-5.svg" alt=""> Mua ngay
                    </button>
                    <button type="button" onclick="alert('Vui lòng đăng nhập để đón bé!'); window.location.href='../Login.php';" class="btn-cart">
                      <img src="../assets/icon/Header/Basket.svg" alt=""> Giỏ hàng
                    </button>
                <?php endif; ?>
              </div>
          </form>

          <div class="additional-info">
            <div class="warranty-info">
              <svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M9.125 9.04167L13.8333 13.75L12.6458 14.9375L9.125 11.4167L7.375 13.1667L6.1875 11.9792L9.125 9.04167ZM10 3.66667C8.06944 4.15278 6.47569 5.26042 5.21875 6.98958C3.96181 8.71875 3.33333 10.6389 3.33333 12.75V17.8333L10 20.3333L16.6667 17.8333V12.75C16.6667 10.6389 16.0382 8.71875 14.7813 6.98958C13.5243 5.26042 11.9306 4.15278 10 3.66667ZM10 5.41667C11.4444 5.875 12.6389 6.79167 13.5833 8.16667C14.5278 9.54167 15 11.0694 15 12.75V16.6875L10 18.5625L5 16.6875V12.75C5 11.0694 5.47222 9.54167 6.41667 8.16667C7.36111 6.79167 8.55556 5.875 10 5.41667Z" fill="#1193D4" /></svg>
              <div class="warranty-text">
                <h3>Bảo hành sức khỏe 365 ngày</h3>
                <p>Cam kết thuần chủng 100%, bảo hành 2 bệnh nguy hiểm (Care, Parvo) và lỗi di truyền.</p>
              </div>
            </div>
            <div class="document-actions">
              <button class="btn-download">
                <svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="..." fill="#475569"/></svg>
                Tải hồ sơ PDF
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Pet Information -->
      <div class="pet-info-section">
        <div class="info-cards">
          <div class="info-card">
            <div class="info-icon"><svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M3.33333 3.66667C3.09722 3.66667 2.89931 3.74653 2.73958 3.90625C2.57986 4.06597 2.5 4.26389 2.5 4.5V8.66667C2.5 9.125 2.66319 9.51736 2.98958 9.84375C3.31597 10.1701 3.70833 10.3333 4.16667 10.3333V13.6667C4.16667 14.125 4.32986 14.5174 4.65625 14.8438C4.98264 15.1701 5.375 15.3333 5.83333 15.3333H9.16667V16.5417C8.91667 16.7083 8.71528 16.9097 8.5625 17.1458C8.40972 17.3819 8.33333 17.6667 8.33333 18C8.33333 18.2083 8.375 18.4132 8.45833 18.6146C8.54167 18.816 8.66667 19 8.83333 19.1667L10 20.3333L11.1667 19.1667C11.3333 19 11.4583 18.816 11.5417 18.6146C11.625 18.4132 11.6667 18.2083 11.6667 18C11.6667 17.6667 11.5903 17.3819 11.4375 17.1458C11.2847 16.9097 11.0833 16.7083 10.8333 16.5417V15.3333H14.1667C14.625 15.3333 15.0174 15.1701 15.3438 14.8438C15.6701 14.5174 15.8333 14.125 15.8333 13.6667V10.3333C16.2917 10.3333 16.684 10.1701 17.0104 9.84375C17.3368 9.51736 17.5 9.125 17.5 8.66667V4.5C17.5 4.26389 17.4201 4.06597 17.2604 3.90625C17.1007 3.74653 16.9028 3.66667 16.6667 3.66667H3.33333ZM5.83333 10.3333H14.1667V13.6667H5.83333V10.3333ZM4.16667 5.33333H15.8333V8.66667H4.16667V5.33333Z" fill="#ff9800" /></svg></div>
            <div class="info-content">
              <p class="info-label">Ngày sinh</p>
              <p class="info-value"><?= date('d/m/Y', strtotime($pet['ngaySinh'])) ?></p>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon"><svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M5.83333 3.66667V11.2917C5.125 11.4861 4.53125 11.875 4.05208 12.4583C3.57292 13.0417 3.33333 13.7222 3.33333 14.5V20.3333H5V14.5H5.83333V20.3333H7.5V14.5H8.33333V20.3333H10V14.5C10 13.7222 9.76042 13.0417 9.28125 12.4583C8.80208 11.875 8.20833 11.4861 7.5 11.2917V3.66667H5.83333ZM14.1667 3.66667V10.3333H11.6667V16.1667C11.6667 17.3194 12.0729 18.3021 12.8854 19.1146C13.6979 19.9271 14.6806 20.3333 15.8333 20.3333V3.66667H14.1667Z" fill="#ff9800" /></svg></div>
            <div class="info-content">
              <p class="info-label">Cân nặng</p>
              <p class="info-value"><?= htmlspecialchars($pet['canNang']) ?> kg</p>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon"><svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M4.16667 4.5V18.6667H11.6667L12 17H16.6667V8.66667H10.8333L10.5 10.3333H5.83333V4.5H4.16667ZM12.2083 10.3333H15V15.3333H10.625L10.2917 17H5.83333V12H11.875L12.2083 10.3333Z" fill="#ff9800" /></svg></div>
            <div class="info-content">
              <p class="info-label">Nguồn gốc</p>
              <p class="info-value"><?= htmlspecialchars($pet['nguonGoc']) ?></p>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon"><svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M9 4.25L7.9125 5.225C6.65 6.3625 5.60625 7.34375 4.78125 8.16875C3.95625 8.99375 3.3 9.73437 2.8125 10.3906C2.325 11.0469 1.98437 11.65 1.79062 12.2C1.59687 12.75 1.5 13.3125 1.5 13.8875C1.5 15.0625 1.89375 16.0437 2.68125 16.8313C3.46875 17.6188 4.45 18.0125 5.625 18.0125C6.275 18.0125 6.89375 17.875 7.48125 17.6C8.06875 17.325 8.575 16.9375 9 16.4375C9.425 16.9375 9.93125 17.325 10.5188 17.6C11.1063 17.875 11.725 18.0125 12.375 18.0125C13.55 18.0125 14.5313 17.6188 15.3188 16.8313C16.1063 16.0437 16.5 15.0625 16.5 13.8875C16.5 13.3125 16.4031 12.75 16.2094 12.2C16.0156 11.65 15.675 11.0469 15.1875 10.3906C14.7 9.73437 14.0438 8.99375 13.2188 8.16875C12.3938 7.34375 11.35 6.3625 10.0875 5.225L9 4.25Z" fill="#ff9800" /></svg></div>
            <div class="info-content">
              <p class="info-label">Tính cách</p>
              <p class="info-value"><?= htmlspecialchars($pet['tinhCach']) ?></p>
            </div>
          </div>
        </div>
      </div>

      <section class="product-details">
        <div class="tabs">
          <button class="tab active">Thông tin chi tiết</button>
        </div>

        <div class="tab-content">
          <h3>Mô tả</h3>
          <p><?= nl2br(htmlspecialchars($pet['moTa'])) ?></p>

          <h4>Đặc điểm nổi bật:</h4>
          <ul>
            <li>Giống loài thuần chủng, được tiêm phòng kỹ lưỡng.</li>
            <li>Tính cách <?= mb_strtolower($pet['tinhCach'], 'UTF-8') ?>, phù hợp với nhiều môi trường sống.</li>
            <li>Nguồn gốc từ <?= htmlspecialchars($pet['nguonGoc']) ?>.</li>
            <li>Sức khỏe tốt, bảo hành sức khỏe 365 ngày.</li>
          </ul>

          <h4>Bảng giá tiêm phòng:</h4>
          <?php if(empty($vaccines)): ?>
             <p>Chưa có dữ liệu tiêm phòng cho bé này.</p>
          <?php else: ?>
          <table class="info-table">
            <thead>
              <tr>
                <th>Ngày tiêm</th>
                <th>Vaccine</th>
                <th>Ghi chú</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($vaccines as $vac): ?>
              <tr>
                <td><?= date('d/m/Y', strtotime($vac['ngayTiem'])) ?></td>
                <td><?= htmlspecialchars($vac['tenVacXin']) ?></td>
                <td><?= htmlspecialchars($vac['ghiChu']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </section>

      <!-- Related Products -->
       <?php
          // Lấy 4 thú cưng cùng loại (Chó/Mèo), trừ bé hiện tại ra
          $stmtRelated = $pdo->prepare("
              SELECT tc.maThuCung, tc.tenGiong, tc.giaGoc, tc.loai, tc.laNoiBat,
                     (SELECT duongDanAnh FROM anhthucung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
              FROM thucung tc
              WHERE tc.loai = ? AND tc.maThuCung != ? AND tc.trangThai = 'Sẵn sàng'
              ORDER BY tc.maThuCung DESC
              LIMIT 4
          ");
          $stmtRelated->execute([$pet['loai'], $maThuCung]);
          $relatedPets = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);

          // Nếu cùng loại không đủ 4 bé, lấy thêm các bé khác đắp vào
          if (count($relatedPets) < 4) {
              $limitExtra = 4 - count($relatedPets);
              $excludeIds = [$maThuCung];
              foreach ($relatedPets as $rp) $excludeIds[] = $rp['maThuCung'];
              $inClause = implode(',', $excludeIds);
              
              $stmtExtra = $pdo->prepare("
                  SELECT tc.maThuCung, tc.tenGiong, tc.giaGoc, tc.loai, tc.laNoiBat,
                         (SELECT duongDanAnh FROM anhthucung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
                  FROM thucung tc
                  WHERE tc.maThuCung NOT IN ($inClause) AND tc.trangThai = 'Sẵn sàng'
                  ORDER BY tc.maThuCung DESC
                  LIMIT $limitExtra
              ");
              $stmtExtra->execute();
              $extraPets = $stmtExtra->fetchAll(PDO::FETCH_ASSOC);
              $relatedPets = array_merge($relatedPets, $extraPets);
          }
        ?>
      <section class="related-products">
          <h2 class="section-title">Thú cưng tương tự</h2>

          <div class="products-grid">
            <?php foreach ($relatedPets as $rp): 
                // Xử lý ảnh: Nếu CSDL trống ảnh, dùng ảnh mặc định.
                $anh = '../assets/images/default-pet.png'; 
                if (!empty($rp['anhDaiDien'])) {
                    $anh = $rp['anhDaiDien'];
                    // Chỉnh lại đường dẫn tương đối nếu cần
                    if (strpos($anh, '../') !== 0 && strpos($anh, 'http') !== 0) {
                        $anh = '../' . $anh;
                    }
                }
            ?>
            <div class="product-card" onclick="window.location.href='ChiTietThuCungCuaHang.php?maThuCung=<?= $rp['maThuCung'] ?>'" style="cursor: pointer; transition: transform 0.2s;">
              <div class="product-image">
                <img
                  src="<?= htmlspecialchars($anh) ?>"
                  alt="<?= htmlspecialchars($rp['tenGiong']) ?>"
                  style="width: 100%; height: 100%; object-fit: cover;"
                />
                <?php if ($rp['laNoiBat'] == 1): ?>
                    <span class="badge">HOT</span>
                <?php endif; ?>
              </div>
              <div class="product-card-info">
                <span class="product-category"><?= htmlspecialchars($rp['loai'] ?? 'Thú cưng') ?></span>
                <h3 class="product-name" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 42px;">
                    <?= htmlspecialchars($rp['tenGiong']) ?>
                </h3>
                <div class="product-price-tag">
                  <span class="price"><?= number_format($rp['giaGoc'], 0, ',', '.') ?>₫</span>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </section>

      <!-- Reviews Section -->
      <section class="reviews-section">
        <div class="reviews-header">
          <h2>Đánh giá & Nhận xét</h2>
          <button class="btn-review">Viết đánh giá</button>
        </div>

        <div class="reviews-summary">
          <div class="rating-overview">
            <div class="rating-score">4.9</div>
            <div class="rating-stars">
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star filled">★</span>
              <span class="star half">★</span>
            </div>
            <p class="rating-text">Dựa trên 127 đánh giá</p>
          </div>

          <div class="rating-breakdown">
            <div class="rating-bar-item">
              <span class="rating-label">5 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 85%"></div>
              </div>
              <span class="rating-percent">85%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">4 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 10%"></div>
              </div>
              <span class="rating-percent">10%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">3 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 3%"></div>
              </div>
              <span class="rating-percent">3%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">2 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 1%"></div>
              </div>
              <span class="rating-percent">1%</span>
            </div>
            <div class="rating-bar-item">
              <span class="rating-label">1 sao</span>
              <div class="rating-bar">
                <div class="rating-fill" style="width: 1%"></div>
              </div>
              <span class="rating-percent">1%</span>
            </div>
          </div>
        </div>

        <div class="reviews-list">
          <div class="review-item">
            <div class="review-header">
              <div class="reviewer-avatar">
                <img src="https://i.pravatar.cc/60?img=1" alt="Reviewer" />
              </div>
              <div class="reviewer-info">
                <h4 class="reviewer-name">Lê Minh Tân</h4>
                <div class="review-meta">
                  <div class="review-stars">
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                  </div>
                  <span class="review-date">2 tuần trước</span>
                </div>
              </div>
            </div>
            <div class="review-content">
              <p class="review-text">
                Bé cún rất đáng yêu, tính tình dễ thương. Shop tư vấn rất nhiệt
                tình, hỗ trợ chu đáo. Giấy tờ đầy đủ, rõ ràng. Sẽ giới thiệu cho
                bạn bè.
              </p>
              <div class="review-images">
                <img
                  src="https://images.unsplash.com/photo-1633722715463-d30f4f325e24?w=150&h=150&fit=crop"
                  alt="Review image 1"
                />
                <img
                  src="https://images.unsplash.com/photo-1625316708582-7c38734be31d?w=150&h=150&fit=crop"
                  alt="Review image 2"
                />
              </div>
            </div>
            <div class="review-footer">
              <button class="review-helpful">Hữu ích (24)</button>
            </div>
          </div>

          <div class="review-item">
            <div class="review-header">
              <div class="reviewer-avatar">
                <img src="https://i.pravatar.cc/60?img=5" alt="Reviewer" />
              </div>
              <div class="reviewer-info">
                <h4 class="reviewer-name">Nguyễn Thúy Uyên</h4>
                <div class="review-meta">
                  <div class="review-stars">
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                    <span class="star filled">★</span>
                  </div>
                  <span class="review-date">3 tuần trước</span>
                </div>
              </div>
            </div>
            <div class="review-content">
              <p class="review-text">
                Chó khỏe mạnh, đúng như mô tả. Đã về nhà được 2 tuần, ăn uống
                tốt, chơi vui vẻ. Cảm ơn DoCa đã tư vấn nhiệt tình.
              </p>
            </div>
            <div class="review-footer">
              <button class="review-helpful">Hữu ích (18)</button>
            </div>
          </div>
        </div>

        <button class="btn-load-more">Xem thêm 125 đánh giá khác</button>
      </section>
    </main>

    <?php include '../includes/footer.php'; ?>
  </body>
</html>
