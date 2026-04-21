
  <?php 
  require_once 'includes/db_connect.php';
  $page_title = "DoCa - Trang chủ";
  $page_css = "assets/css/index.css";  
  ?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include 'includes/header-index.php'; ?> 
      <?php include 'includes/navbar-index.php'; ?>

      <div class="container">
        <main class="main">          

          <!-- Hero -->
          <section class="hero" aria-labelledby="hero-title">
            <div class="hero__inner">
              <span class="hero__tag"
                ><span class="hero__tag-text">Chất lượng cao cấp</span></span
              >
              <h1 id="hero-title" class="hero__title">
                Thú cưng thuần chủng<br />Khỏe mạnh - Đã tiêm
              </h1>
              <p class="hero__desc">
                Cam kết sức khỏe 100% với chế độ bảo hành dài hạn và đội ngũ bác
                sĩ thú y tận tâm chăm sóc.
              </p>
              <div class="hero__buttons">
                <a
                  href="pages/CuaHangThuCung.php"
                  class="hero__btn hero__btn--primary"
                  >Mua ngay</a
                >
                <a href="pages/DichVu.php" class="hero__btn hero__btn--secondary"
                  >Xem dịch vụ</a
                >
              </div>
            </div>
          </section>

          <!-- Quick categories -->
          <section
            class="section section--quick-categories"
            aria-labelledby="categories-title"
          >
            <div class="section__header">
              <span class="section__accent" aria-hidden="true"></span>
              <h2 id="categories-title" class="section__title">
                Danh mục nhanh
              </h2>
            </div>
            <div class="categories-grid">
              <a href="pages/CuaHangThuCung.php" class="category-card">
                <img class="category-card__icon" src="assets/icon/TrangChu/Icon (2).svg" alt="" width="56" height="72" />
                <span class="category-card__name">Thú cưng</span>
              </a>
              <a href="pages/CuaHangPhuKien.php" class="category-card">
                <img class="category-card__icon" src="assets/icon/TrangChu/Icon-18.svg" alt="" width="56" height="72" />
                <span class="category-card__name">Phụ kiện</span>
              </a>
              <a href="pages/CuaHangPhuKien.php" class="category-card">
                <img class="category-card__icon" src="assets/icon/TrangChu/Icon-16.svg" alt="" width="56" height="72" />
                <span class="category-card__name">Thức ăn</span>
              </a>
              <a href="pages/DichVu.php" class="category-card">
                <img class="category-card__icon" src="assets/icon/TrangChu/Icon-15.svg" alt="" width="56" height="72" />
                <span class="category-card__name">Y tế</span>
              </a>
              <a href="pages/LichChamSoc.php" class="category-card">
                <img class="category-card__icon" src="assets/icon/TrangChu/Icon-11.svg" alt="" width="56" height="72" />
                <span class="category-card__name">Đặt lịch</span>
              </a>
            </div>
          </section>
          


          <?php          
          $sqlThucung = "
              SELECT tc.maThuCung, tc.tenGiong, tc.ngaySinh, tc.moTa, tc.giaGoc,
                    (SELECT COUNT(*) FROM lichSuTiemPhong lstp WHERE lstp.maThuCung = tc.maThuCung) AS soMuiTiem,
                    (SELECT duongDanAnh FROM anhThuCung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS hinhAnh
              FROM thuCung tc
              WHERE tc.laNoiBat = 1 AND tc.trangThai = 'Sẵn sàng'
              LIMIT 4
          ";
          $stmt = $pdo->query($sqlThucung);
          $danhSachThuCung = $stmt->fetchAll(PDO::FETCH_ASSOC);

          $sqlDichVu = "SELECT * FROM dichVu WHERE trangThai = 1 AND laNoiBat = 1 LIMIT 3";
          $stmtDV = $pdo->query($sqlDichVu);
          $danhSachDichVu = $stmtDV->fetchAll(PDO::FETCH_ASSOC);

          $sqlSuKien = "SELECT * FROM suKien WHERE trangThai = 'Hiển thị' LIMIT 4";
          $stmtSK = $pdo->query($sqlSuKien);
          $danhSachSuKien = $stmtSK->fetchAll(PDO::FETCH_ASSOC);

          $sqlYeuThich = "
              SELECT tc.maThuCung, tc.tenGiong, tc.giaGoc,
                      (SELECT duongDanAnh FROM anhThuCung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
              FROM thuCung tc 
              ORDER BY tc.luotYeuThich DESC 
              LIMIT 4
          ";
          $stmtYT = $pdo->query($sqlYeuThich);
          $thuCungYeuThich = $stmtYT->fetchAll(PDO::FETCH_ASSOC);

          $sqlBanChay = "
              SELECT tc.maThuCung, tc.tenGiong, tc.giaGoc,
                      (SELECT duongDanAnh FROM anhThuCung atc WHERE atc.maThuCung = tc.maThuCung AND atc.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
              FROM thuCung tc 
              ORDER BY tc.luotMua DESC 
              LIMIT 4
          ";
          $stmtBC = $pdo->query($sqlBanChay);
          $thuCungBanChay = $stmtBC->fetchAll(PDO::FETCH_ASSOC);

          $sqlSanPham = "
              SELECT sp.maSanPham, sp.tenSanPham, sp.giaGoc,
                    (SELECT duongDanAnh FROM anhSanPham asp WHERE asp.maSanPham = sp.maSanPham AND asp.laAnhChinh = 1 LIMIT 1) AS anhDaiDien
              FROM sanPham sp
              WHERE sp.trangThai = 'Còn hàng'
              LIMIT 4
          ";
          $stmtSP = $pdo->query($sqlSanPham);
          $danhSachSanPham = $stmtSP->fetchAll(PDO::FETCH_ASSOC);
          ?>



          <!-- Featured pets -->
          <section
            class="section section--featured"
            aria-labelledby="featured-title"
          >
            <div class="featured-header">
              <div class="featured-header__left">
                <div class="section__header">
                  <span class="section__accent" aria-hidden="true"></span>
                  <h2 id="featured-title" class="section__title">
                    Thú cưng nổi bật
                  </h2>
                </div>
                <p class="featured-header__sub">
                  Những bé cưng thuần chủng đang chờ về nhà mới
                </p>
              </div>
              <a href="pages/CuaHangThuCung.php" class="featured-header__link">Xem tất cả →</a>
            </div>

            
            <div class="pets-grid">
                <?php if (isset($danhSachThuCung) && count($danhSachThuCung) > 0): ?>
                    <?php foreach ($danhSachThuCung as $pet): ?>
                        <?php 
                            // Tính toán tháng tuổi từ ngày sinh
                            $ngaySinh = new DateTime($pet['ngaySinh']);
                            $hienTai = new DateTime();
                            $thangTuoi = ($hienTai->diff($ngaySinh)->y * 12) + $hienTai->diff($ngaySinh)->m;
                            
                            // Hiển thị ảnh (nếu không có thì dùng ảnh mặc định)
                            $hinhAnh = !empty($pet['hinhAnh']) ? $pet['hinhAnh'] : 'assets/images/default-pet.png';
                        ?>
                        <article class="pet-card">
                            <div class="pet-card__media-wrap">
                                <span class="pet-card__badge">Đã tiêm <?= $pet['soMuiTiem'] ?> mũi</span>
                                <img
                                    class="pet-card__media"
                                    src="<?= htmlspecialchars($hinhAnh) ?>"
                                    alt="<?= htmlspecialchars($pet['tenGiong']) ?>"
                                    width="260"
                                    height="224"
                                />
                            </div>
                            <div class="pet-card__body">
                                <h3 class="pet-card__title"><?= htmlspecialchars($pet['tenGiong']) ?></h3>
                                
                                <p class="pet-card__meta">
                                    <?= $thangTuoi ?> tháng tuổi • <?= htmlspecialchars(mb_strimwidth($pet['moTa'], 0, 25, "...")) ?>
                                </p>
                                
                                <div class="pet-card__footer">
                                    <span class="pet-card__price"><?= number_format($pet['giaGoc'], 0, ',', '.') ?>đ</span>
                                    <a href="pages/ChiTietThuCungCuaHang.php?maThuCung=<?= $pet['maThuCung'] ?>" class="pet-card__add" aria-label="Xem chi tiết"
                                        type="button"
                                        class="pet-card__add"
                                        aria-label="Thêm vào giỏ"
                                    >
                                        <img
                                            src="assets/icon/TrangChu/Icon (3).svg"
                                            alt="Xem"
                                            width="20"
                                            height="20"
                                        />
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Hiện tại chưa có thú cưng nổi bật nào.</p>
                <?php endif; ?>
            </div>

            <section class="section section--featured">
    <div class="featured-header">
        <div class="featured-header__left">
            <div class="section__header">
                <span class="section__accent" aria-hidden="true"></span>
                <h2 class="section__title">Thú cưng được yêu thích nhất</h2>
            </div>
            <p class="featured-header__sub">Những bé cưng thuần chủng đang chờ về nhà mới</p>
        </div>
        <a href="pages/CuaHangThuCung.php" class="featured-header__link">Xem tất cả →</a>
    </div>
    <div class="pets-grid">
        <?php foreach ($thuCungYeuThich as $pet): ?>
            <article class="pet-card">
                <div class="pet-card__media-wrap">
                    <img
                        class="pet-card__media"
                        src="<?= htmlspecialchars($pet['anhDaiDien'] ?? 'assets/images/default-pet.png') ?>"
                        alt="<?= htmlspecialchars($pet['tenGiong']) ?>"
                        width="260"
                        height="224"
                    />
                </div>
                <div class="pet-card__body">
                    <h3 class="pet-card__title"><?= htmlspecialchars($pet['tenGiong']) ?></h3>
                    <div class="pet-card__footer" style="margin-top: 16px;">
                        <span class="pet-card__price"><?= number_format($pet['giaGoc'], 0, ',', '.') ?>đ</span>
                        <a href="pages/ChiTietThuCungCuaHang.php?maThuCung=<?= $pet['maThuCung'] ?>" class="pet-card__add" aria-label="Xem chi tiết">
                            <img src="assets/icon/TrangChu/Icon (3).svg" alt="Xem" width="20" height="20" />
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--featured">
    <div class="featured-header">
        <div class="featured-header__left">
            <div class="section__header">
                <span class="section__accent" aria-hidden="true"></span>
                <h2 class="section__title">Thú cưng bán chạy nhất</h2>
            </div>
            <p class="featured-header__sub">Những bé cưng thuần chủng đang chờ về nhà mới</p>
        </div>
        <a href="pages/CuaHangThuCung.php" class="featured-header__link">Xem tất cả →</a>
    </div>
    <div class="pets-grid">
        <?php foreach ($thuCungBanChay as $pet): ?>
            <article class="pet-card">
                <div class="pet-card__media-wrap">
                    <img
                        class="pet-card__media"
                        src="<?= htmlspecialchars($pet['anhDaiDien'] ?? 'assets/images/default-pet.png') ?>"
                        alt="<?= htmlspecialchars($pet['tenGiong']) ?>"
                        width="260"
                        height="224"
                    />
                </div>
                <div class="pet-card__body">
                    <h3 class="pet-card__title"><?= htmlspecialchars($pet['tenGiong']) ?></h3>
                    <div class="pet-card__footer" style="margin-top: 16px;">
                        <span class="pet-card__price"><?= number_format($pet['giaGoc'], 0, ',', '.') ?>đ</span>
                        <a href="pages/ChiTietThuCungCuaHang.php?maThuCung=<?= $pet['maThuCung'] ?>" class="pet-card__add" aria-label="Xem chi tiết">
                            <img src="assets/icon/TrangChu/Icon (3).svg" alt="Xem" width="20" height="20" />
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--featured">
    <div class="featured-header">
        <div class="featured-header__left">
            <div class="section__header">
                <span class="section__accent" aria-hidden="true"></span>
                <h2 class="section__title">Phụ kiện và đồ dùng cao cấp</h2>
            </div>
            <p class="featured-header__sub">Sản phẩm chất lượng nhất dành cho thú cưng của bạn</p>
        </div>
        <a href="pages/CuaHangPhuKien.php" class="featured-header__link">Xem tất cả →</a>
    </div>
    <div class="pets-grid">
        <?php foreach ($danhSachSanPham as $sp): ?>
            <article class="pet-card">
                <div class="pet-card__media-wrap">
                    <img src="<?= htmlspecialchars($sp['anhDaiDien'] ?? 'assets/images/default-item.png') ?>" alt="" class="pet-card__media" width="260" height="224" />
                </div>
                <div class="pet-card__body">
                    <h3 class="pet-card__title"><?= htmlspecialchars($sp['tenSanPham']) ?></h3>
                    <div class="pet-card__footer" style="margin-top: 16px;">
                        <span class="pet-card__price"><?= number_format($sp['giaGoc'], 0, ',', '.') ?>đ</span>
                        <a href="ChiTietSanPham.php?id=<?= $sp['maSanPham'] ?>" class="pet-card__add">
                            <img src="assets/icon/TrangChu/Icon (3).svg" width="20" height="20" />
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

            <!-- <div class="pets-grid">
              <article class="pet-card">
                <div class="pet-card__media-wrap">
                  <span class="pet-card__badge">Đã tiêm 2 mũi</span>
                  <img
                    class="pet-card__media"
                    src="assets/images/TrangChu/1.png"
                    alt="Golden Retriever 2 tháng tuổi"
                    width="260"
                    height="224"
                  />
                </div>
                <div class="pet-card__body">
                  <h3 class="pet-card__title">Golden Retriever</h3>
                  <p class="pet-card__meta">2 tháng tuổi • Thuần chủng</p>
                  <div class="pet-card__footer">
                    <span class="pet-card__price">12.500.000đ</span>
                    <button
                      type="button"
                      class="pet-card__add"
                      aria-label="Thêm vào giỏ"
                    >
                      <img
                        src="assets/icon/TrangChu/Icon (3).svg"
                        alt="Xem"
                        width="20"
                        height="20"
                      />
                    </button>
                  </div>
                </div>
              </article> -->
              <!-- <article class="pet-card">
                <div class="pet-card__media-wrap">
                  <span class="pet-card__badge">Đã tiêm 1 mũi</span>
                  <img
                    class="pet-card__media"
                    src="assets/images/TrangChu/2.png"
                    alt="Mèo Anh Lông Ngắn 3 tháng tuổi"
                    width="260"
                    height="224"
                  />
                </div>
                <div class="pet-card__body">
                  <h3 class="pet-card__title">Mèo Anh Lông Ngắn</h3>
                  <p class="pet-card__meta">3 tháng tuổi • Xám xanh</p>
                  <div class="pet-card__footer">
                    <span class="pet-card__price">8.900.000đ</span>
                    <button
                      type="button"
                      class="pet-card__add"
                      aria-label="Thêm vào giỏ"
                    >
                      <img
                        src="assets/icon/TrangChu/Icon (3).svg"
                        alt="Xem"
                        width="20"
                        height="20"
                      />
                    </button>
                  </div>
                </div>
              </article>
              <article class="pet-card">
                <div class="pet-card__media-wrap">
                  <span class="pet-card__badge">Đã tiêm 3 mũi</span>
                  <img
                    class="pet-card__media"
                    src="assets/images/TrangChu/3.png"
                    alt="Poodle Tiny 2.5 tháng tuổi"
                    width="260"
                    height="224"
                  />
                </div>
                <div class="pet-card__body">
                  <h3 class="pet-card__title">Poodle Tiny</h3>
                  <p class="pet-card__meta">2.5 tháng tuổi • Trắng</p>
                  <div class="pet-card__footer">
                    <span class="pet-card__price">6.500.000đ</span>
                    <button
                      type="button"
                      class="pet-card__add"
                      aria-label="Thêm vào giỏ"
                    >
                      <img
                        src="assets/icon/TrangChu/Icon (3).svg"
                        alt="Xem"
                        width="20"
                        height="20"
                      />
                    </button>
                  </div>
                </div>
              </article>
              <article class="pet-card">
                <div class="pet-card__media-wrap">
                  <span class="pet-card__badge">Đã tiêm 2 mũi</span>
                  <img
                    class="pet-card__media"
                    src="assets/images/TrangChu/4.png"
                    alt="Siberian Husky 4 tháng tuổi"
                    width="260"
                    height="224"
                  />
                </div>
                <div class="pet-card__body">
                  <h3 class="pet-card__title">Siberian Husky</h3>
                  <p class="pet-card__meta">4 tháng tuổi • Màu xám đen</p>
                  <div class="pet-card__footer">
                    <span class="pet-card__price">15.000.000đ</span>
                    <button
                      type="button"
                      class="pet-card__add"
                      aria-label="Thêm vào giỏ"
                    >
                      <img
                        src="assets/icon/TrangChu/Icon (3).svg"
                        alt="Xem"
                        width="20"
                        height="20"
                      />
                    </button>
                  </div>
                </div>
              </article> 
            </div>-->
          </section>


          <div class="services-grid">
  <?php foreach ($danhSachDichVu as $dv): ?>
    <article class="service-card <?= ($dv === $danhSachDichVu[0]) ? 'service-card--featured' : 'service-card--plain' ?>">
      <div class="service-card__icon-wrap">
        <img src="assets/icon/TrangChu/Icon-8.svg" alt="Icon" width="24" height="24" />
      </div>
      <h3 class="service-card__title"><?= htmlspecialchars($dv['tenDichVu']) ?></h3>
      <p class="service-card__desc">
        <?= htmlspecialchars($dv['moTa']) ?>
      </p>
      <a href="pages/DatLichChamsoc.php?service_id=<?= $dv['maDichVu'] ?>" class="service-card__btn">Đặt lịch ngay →</a>
    </article><?php endforeach; ?>
</div>
          <!-- Services -->
          <!-- <section
            class="section section--services"
            aria-labelledby="services-title"
          >
            <div class="section__header">
              <span class="section__accent" aria-hidden="true"></span>
              <h2 id="services-title" class="section__title">
                Dịch vụ chuyên nghiệp
              </h2>
            </div>
            <div class="services-grid">
              <article class="service-card service-card--featured">
                <div class="service-card__icon-wrap">
                  <img
                    src="assets/icon/TrangChu/Icon-8.svg"
                    alt="Spa & Grooming"
                    width="24"
                    height="24"
                  />
                </div>
                <h3 class="service-card__title">Spa & Grooming</h3>
                <p class="service-card__desc">
                  Chăm sóc sắc đẹp, tắm sấy và cắt tỉa lông chuyên nghiệp bởi
                  các chuyên gia.
                </p>
                <a href="/dat-lich" class="service-card__btn"
                  >Đặt lịch ngay →</a
                >
              </article>
              <article class="service-card service-card--plain">
                <div class="service-card__icon-wrap">
                  <img
                    src="assets/icon/TrangChu/Icon-7.svg"
                    alt="Spa & Grooming"
                    width="24"
                    height="24"
                  />
                </div>
                <h3 class="service-card__title">Tiêm phòng định kỳ</h3>
                <p class="service-card__desc">
                  Hệ thống nhắc lịch tiêm chủng và sổ khám sức khỏe điện tử tiện
                  lợi.
                </p>
                <a href="/dat-lich" class="service-card__btn"
                  >Đặt lịch ngay →</a
                >
              </article>
              <article class="service-card service-card--plain">
                <div class="service-card__icon-wrap">
                  <img
                    src="assets/icon/TrangChu/Icon-3.svg"
                    alt="Spa & Grooming"
                    width="24"
                    height="24"
                  />
                </div>
                <h3 class="service-card__title">Tư vấn Online</h3>
                <p class="service-card__desc">
                  Kết nối nhanh chóng với bác sĩ thú y để nhận lời khuyên sức
                  khỏe tại nhà.
                </p>
                <a href="/lien-he" class="service-card__btn"
                  >Liên hệ bác sĩ →</a
                >
              </article>
            </div>
          </section> -->

          <!-- Events & promotions -->
          <div class="events-grid">
  <?php foreach ($danhSachSuKien as $sk): ?>
    <article class="event-card">
      <span class="event-card__date"><?= htmlspecialchars($sk['theBadge']) ?></span>
      <h3 class="event-card__title"><?= htmlspecialchars($sk['tieuDe']) ?></h3>
      <p class="event-card__desc">
        <?= htmlspecialchars($sk['tomTat']) ?>
      </p>
      <a href="ChiTietSuKien.php?id=<?= $sk['maSuKien'] ?>" class="event-card__link">Chi tiết</a>
    </article>
  <?php endforeach; ?>
</div>
          <!-- <section
            class="section section--events"
            aria-labelledby="events-title"
          >
            <div class="section__header">
              <span class="section__accent" aria-hidden="true"></span>
              <h2 id="events-title" class="section__title">Sự kiện & Ưu đãi</h2>
            </div>
            <div class="events-grid">
              <article class="event-card">
                <span class="event-card__date">15 THÁNG 12</span>
                <h3 class="event-card__title">Ngày hội nhận nuôi</h3>
                <p class="event-card__desc">
                  Cùng chung tay tìm mái ấm cho các bé cưng cơ nhỡ.
                </p>
                <a href="/su-kien/ngay-hoi-nhan-nuoi" class="event-card__link"
                  >Chi tiết</a
                >
              </article>
              <article class="event-card">
                <span class="event-card__date">HÀNG TUẦN</span>
                <h3 class="event-card__title">Tuần lễ sức khỏe</h3>
                <p class="event-card__desc">
                  Miễn phí khám tổng quát và tư vấn dinh dưỡng cho mèo.
                </p>
                <a href="/su-kien/tuan-le-suc-khoe" class="event-card__link"
                  >Chi tiết</a
                >
              </article>
              <article class="event-card">
                <span class="event-card__date">ƯU ĐÃI</span>
                <h3 class="event-card__title event-card__title--lg">
                  Pet Birthday
                </h3>
                <p class="event-card__desc">
                  Giảm ngay 20% cho tất cả dịch vụ Spa vào tháng sinh nhật.
                </p>
                <a href="/su-kien/pet-birthday" class="event-card__link"
                  >Chi tiết</a
                >
              </article>
              <article class="event-card">
                <span class="event-card__date">HOT</span>
                <h3 class="event-card__title">Weekend Sale</h3>
                <p class="event-card__desc">
                  Sale up to 50% cho phụ kiện và đồ chơi vào mỗi cuối tuần.
                </p>
                <a href="/su-kien/weekend-sale" class="event-card__link"
                  >Săn ngay</a
                >
              </article>
            </div>
          </section> -->

          <!-- Testimonials -->
          <section
            class="section section--testimonials"
            aria-labelledby="testimonials-title"
          >
            <header class="section__header section__header--center">
              <h2 id="testimonials-title" class="section__title">
                Khách hàng nói gì về chúng tôi?
              </h2>
            </header>
            <div class="testimonials-grid">
              <article class="testimonial-card">
                <div class="testimonial-card__avatar-wrap">
                  <img
                    class="testimonial-card__avatar"
                    src="assets/images/TrangChu/User1.png"
                    alt=""
                    width="64"
                    height="64"
                  />
                </div>
                <img
                  src="assets/icon/TrangChu/Icon-2.svg"
                  alt="quote"
                  width="20"
                  height="20"
                  class="testimonial-card__quote-icon"
                />
                <p class="testimonial-card__quote">
                  "Dịch vụ rất chuyên nghiệp, bé cưng của mình rất khỏe mạnh và
                  nhanh nhẹn sau khi được chăm sóc tại đây."
                </p>
                <h4 class="testimonial-card__name">Chị Lan Anh</h4>
                <p class="testimonial-card__role">Khách hàng thân thiết</p>
              </article>
              <article class="testimonial-card">
                <div class="testimonial-card__avatar-wrap">
                  <img
                    class="testimonial-card__avatar"
                    src="assets/images/TrangChu/User3.png"
                    alt=""
                    width="64"
                    height="64"
                  />
                </div>
                <img
                  src="assets/icon/TrangChu/Icon-2.svg"
                  alt="quote"
                  width="20"
                  height="20"
                  class="testimonial-card__quote-icon"
                />
                <p class="testimonial-card__quote">
                  "Mình rất yên tâm khi mua thú cưng ở Petshop Pro vì có đầy đủ
                  giấy tờ tiêm phòng và bảo hành sức khỏe rõ ràng."
                </p>
                <h4 class="testimonial-card__name">Anh Minh Tuấn</h4>
                <p class="testimonial-card__role">Khách hàng mới</p>
              </article>
              <article class="testimonial-card">
                <div class="testimonial-card__avatar-wrap">
                  <img
                    class="testimonial-card__avatar"
                    src="assets/images/TrangChu/User2.png"
                    alt=""
                    width="64"
                    height="64"
                  />
                </div>
                <img
                  src="assets/icon/TrangChu/Icon-2.svg"
                  alt="quote"
                  width="20"
                  height="20"
                  class="testimonial-card__quote-icon"
                />
                <p class="testimonial-card__quote">
                  "Cửa hàng sạch sẽ, bác sĩ tư vấn rất nhiệt tình. Các loại thức
                  ăn ở đây cũng rất chất lượng."
                </p>
                <h4 class="testimonial-card__name">Chị Thu Thủy</h4>
                <p class="testimonial-card__role">Khách hàng Platinum</p>
              </article>
            </div>
          </section>
        </main>

        <!-- Footer -->
        <?php include 'includes/footer-index.php'; ?>
      </div>
    </div>
    <script>
  function checkAuthAndRedirect(url) {
      <?php if (isset($_SESSION['maNguoiDung'])): ?>
          // Nếu đã đăng nhập -> Chuyển hướng bình thường
          window.location.href = url;
      <?php else: ?>
          // Nếu chưa đăng nhập -> Cảnh báo và đá về trang Login
          alert('Vui lòng đăng nhập để sử dụng tính năng này!');
          window.location.href = 'Login.php';
      <?php endif; ?>
  }
</script>
  </body>
</html>
