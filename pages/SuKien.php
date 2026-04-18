<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// Bắt giá trị filter từ URL (Nếu không có thì mặc định là rỗng -> Lấy tất cả)
$currentFilter = $_GET['filter'] ?? '';

// Xây dựng câu truy vấn SQL
$sql = "SELECT * FROM suKien WHERE trangThai = 'Hiển thị'";
$params = [];

if ($currentFilter !== '') {
    $sql .= " AND chuDe = :filter";
    $params['filter'] = $currentFilter;
}

$sql .= " ORDER BY maSuKien DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$danhSachSuKien = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Sự kiện & Khuyến mãi";
$page_css = "../assets/css/Event.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <style> a { text-decoration: none !important; } </style>
    <link rel="stylesheet" href="<?= $page_css ?>">
    
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <main class="main-content">
      <section class="hero-section">
        <div class="hero-text">
          <h1>Sự kiện & Khuyến mãi Đặc biệt</h1>
          <p class="hero-description">
            Khám phá các chương trình ưu đãi độc quyền và các sự kiện cộng đồng
            dành riêng<br />cho bạn và những người bạn bốn chân.
          </p>
        </div>
      </section>

      <div class="filter-buttons">
        <a href="SuKien.php" class="filter-btn <?= $currentFilter === '' ? 'active' : '' ?>">Tất cả</a>
        
        <a href="SuKien.php?filter=Nhận nuôi" class="filter-btn <?= $currentFilter === 'Nhận nuôi' ? 'active' : '' ?>">
          <svg class="filter-icon" viewBox="0 0 14 16" fill="none"><path d="M9.22564 7.43913L6.92173 9.68753C6.63489 9.96511 6.39201 10.2728 6.19308 10.6105C5.99415 10.9482 5.89468 11.316 5.89468 11.7139C5.89468 12.2228 6.07279 12.6553 6.42902 13.0115C6.78525 13.3678 7.21781 13.5459 7.72671 13.5459C8.02279 13.5459 8.30037 13.4834 8.55945 13.3585C8.81852 13.2336 9.04058 13.0647 9.22564 12.8519C9.41069 13.0647 9.63275 13.2336 9.89183 13.3585C10.1509 13.4834 10.4285 13.5459 10.7246 13.5459C11.2335 13.5459 11.666 13.3678 12.0223 13.0115C12.3785 12.6553 12.5566 12.2228 12.5566 11.7139C12.5566 11.316 12.4594 10.9482 12.2651 10.6105C12.0708 10.2728 11.8303 9.96511 11.5434 9.68753L9.22564 7.43913ZM9.22564 8.99358L10.7384 10.4786C10.9142 10.6544 11.0762 10.8418 11.2242 11.0407C11.3723 11.2397 11.4463 11.464 11.4463 11.7139C11.4463 11.9174 11.3769 12.0886 11.2381 12.2274C11.0993 12.3662 10.9281 12.4356 10.7246 12.4356C10.595 12.4356 10.4724 12.4101 10.3568 12.3592C10.2411 12.3083 10.1417 12.232 10.0584 12.1302L9.22564 11.1309L8.3929 12.1302C8.30962 12.232 8.21016 12.3083 8.0945 12.3592C7.97884 12.4101 7.85624 12.4356 7.72671 12.4356C7.52315 12.4356 7.35197 12.3662 7.21318 12.2274C7.07439 12.0886 7.005 11.9174 7.005 11.7139C7.005 11.464 7.07902 11.2397 7.22706 11.0407C7.37511 10.8418 7.53703 10.6544 7.71283 10.4786L9.22564 8.99358ZM4.2292 4.38576L8.08756 3.33096L11.3908 4.358C11.3445 4.44127 11.2774 4.51298 11.1895 4.57312C11.1016 4.63327 11.0021 4.66334 10.8911 4.66334H8.08756C7.83774 4.66334 7.63881 4.67259 7.49076 4.6911C7.34272 4.7096 7.19005 4.74661 7.03276 4.80213L5.74201 5.23238L6.04735 6.31494L7.17155 5.9402C7.32884 5.89394 7.5139 5.85693 7.72671 5.82917C7.93952 5.80141 8.25411 5.78291 8.67048 5.77366C8.67048 5.87544 8.64041 5.97259 8.58026 6.06511C8.52012 6.15764 8.44841 6.21778 8.36514 6.24554L5.11746 7.43913H4.2292V4.38576ZM0.898248 2.4427V8.54945H5.11746C5.18223 8.54945 5.247 8.54251 5.31176 8.52863C5.37653 8.51476 5.43667 8.49856 5.49219 8.48006L8.75375 7.27259C9.05909 7.16155 9.3066 6.96725 9.49628 6.68967C9.68596 6.41209 9.7808 6.10675 9.7808 5.77366H10.8911C11.3537 5.77366 11.747 5.62099 12.0708 5.31565C12.3947 5.01031 12.5566 4.60782 12.5566 4.10818V3.55302L8.11532 2.16512L4.2292 3.24768V2.4427H0.898248ZM2.00857 3.55302H3.11888V7.43913H2.00857V3.55302Z" fill="currentColor"/>
          </svg>
          <span>Nhận nuôi</span>
        </a>
        
        <a href="SuKien.php?filter=Sức khỏe" class="filter-btn <?= $currentFilter === 'Sức khỏe' ? 'active' : '' ?>">
          <svg class="filter-icon" viewBox="0 0 14 16" fill="none"><path d="M2.56556 2.44444C2.26 2.44444 1.99843 2.55324 1.78083 2.77083C1.56324 2.98843 1.45444 3.25 1.45444 3.55556V10.2222C1.45444 10.5278 1.56324 10.7894 1.78083 11.0069C1.99843 11.2245 2.26 11.3333 2.56556 11.3333H4.78778V12.4444C4.78778 12.75 4.89657 13.0116 5.11417 13.2292C5.33176 13.4468 5.59333 13.5556 5.89889 13.5556H8.12111C8.42667 13.5556 8.68824 13.4468 8.90583 13.2292C9.12343 13.0116 9.23222 12.75 9.23222 12.4444V11.3333H11.4544C11.76 11.3333 12.0216 11.2245 12.2392 11.0069C12.4568 10.7894 12.5656 10.5278 12.5656 10.2222V3.55556C12.5656 3.25 12.4568 2.98843 12.2392 2.77083C12.0216 2.55324 11.76 2.44444 11.4544 2.44444H2.56556ZM2.56556 3.55556H11.4544V10.2222H2.56556V3.55556ZM5.89889 11.3333H8.12111V12.4444H5.89889V11.3333ZM6.45444 6.33333V4.66667H7.56556V6.33333H9.23222V7.44444H7.56556V9.11111H6.45444V7.44444H4.78778V6.33333H6.45444Z" fill="currentColor"/></svg>
          <span>Sức khỏe</span>
        </a>
        
        <a href="SuKien.php?filter=Lễ hội" class="filter-btn <?= $currentFilter === 'Lễ hội' ? 'active' : '' ?>">
          <svg class="filter-icon" viewBox="0 0 14 16" fill="none"><path d="M1.45341 2.4427L4.2292 10.2149L9.22564 5.2185L1.45341 2.4427ZM3.28543 4.27473L7.19931 5.66263L4.67333 8.1886L3.28543 4.27473ZM8.42066 7.68896L7.83774 8.27187L10.9466 11.3808C11.2427 11.6769 11.5989 11.8249 12.0153 11.8249C12.4317 11.8249 12.7879 11.6769 13.084 11.3808L13.4171 11.0477L12.8342 10.4648L12.5011 10.7978C12.3715 10.9274 12.2096 10.9922 12.0153 10.9922C11.821 10.9922 11.6591 10.9274 11.5295 10.7978L8.42066 7.68896ZM6.20002 9.90959L5.6171 10.4925L5.9502 10.8256C6.07973 10.9551 6.1445 11.1124 6.1445 11.2975C6.1445 11.4825 6.07973 11.6398 5.9502 11.7694L5.58934 12.1302L6.17226 12.7131L6.53311 12.3523C6.8292 12.0562 6.97724 11.7046 6.97724 11.2975C6.97724 10.8904 6.8292 10.5388 6.53311 10.2427L6.20002 9.90959ZM7.31034 8.79928L6.72742 9.38219L8.72599 11.3808C8.85553 11.5103 8.9203 11.6722 8.9203 11.8665C8.9203 12.0608 8.85553 12.2228 8.72599 12.3523L7.83774 13.2405L8.42066 13.8235L9.30891 12.9352C9.605 12.6391 9.75304 12.2829 9.75304 11.8665C9.75304 11.4502 9.605 11.0939 9.30891 10.7978L7.31034 8.79928ZM9.53097 6.57864L8.94806 7.16156L9.83631 8.04981C10.1324 8.3459 10.4886 8.49394 10.905 8.49394C11.3214 8.49394 11.6776 8.3459 11.9737 8.04981L12.8619 7.16156L12.279 6.57864L11.3908 7.46689C11.2612 7.59643 11.0993 7.6612 10.905 7.6612C10.7107 7.6612 10.5488 7.59643 10.4192 7.46689L9.53097 6.57864Z" fill="currentColor"/></svg>
          <span>Lễ hội</span>
        </a>
        
        <a href="SuKien.php?filter=Khuyến mãi" class="filter-btn <?= $currentFilter === 'Khuyến mãi' ? 'active' : '' ?>">
          <svg class="filter-icon" viewBox="0 0 14 16" fill="none"><path d="M12.2322 6.75L8.26 2.77778C8.14889 2.66667 8.02389 2.58333 7.885 2.52778C7.74611 2.47222 7.60722 2.44444 7.46833 2.44444C7.32944 2.44444 7.19056 2.47222 7.05167 2.52778C6.91278 2.58333 6.78778 2.66667 6.67667 2.77778L1.77389 7.68056C1.67204 7.78241 1.59333 7.90046 1.53778 8.03472C1.48222 8.16898 1.45444 8.31019 1.45444 8.45833V12.4444C1.45444 12.75 1.56324 13.0116 1.78083 13.2292C1.99843 13.4468 2.26 13.5556 2.56556 13.5556H6.55167C6.69981 13.5556 6.84333 13.5255 6.98222 13.4653C7.12111 13.4051 7.24148 13.3241 7.34333 13.2222L12.2322 8.31944C12.3433 8.20833 12.4244 8.08333 12.4753 7.94444C12.5262 7.80556 12.5517 7.66667 12.5517 7.52778C12.5517 7.38889 12.5262 7.25232 12.4753 7.11806C12.4244 6.9838 12.3433 6.86111 12.2322 6.75ZM7.46833 3.55556L11.4406 7.52778L6.53778 12.4444H2.56556V8.47222L7.46833 3.55556ZM3.95444 10.2222C4.18593 10.2222 4.38269 10.3032 4.54472 10.4653C4.70676 10.6273 4.78778 10.8241 4.78778 11.0556C4.78778 11.287 4.70676 11.4838 4.54472 11.6458C4.38269 11.8079 4.18593 11.8889 3.95444 11.8889C3.72296 11.8889 3.5262 11.8079 3.36417 11.6458C3.20213 11.4838 3.12111 11.287 3.12111 11.0556C3.12111 10.8241 3.20213 10.6273 3.36417 10.4653C3.5262 10.3032 3.72296 10.2222 3.95444 10.2222Z" fill="currentColor"/></svg>
          <span>Khuyến mãi</span>
        </a>
      </div>


      

      <div class="events-grid">
        <?php if (count($danhSachSuKien) > 0): ?>
            <?php foreach ($danhSachSuKien as $index => $sk): ?>
                <?php 
                    $styleType = $index % 4; 
                    $bgStyle = !empty($sk['hinhAnh']) ? 'style="background-image: url(\''.htmlspecialchars($sk['hinhAnh']).'\');"' : '';
                    $tieuDe = htmlspecialchars($sk['tieuDe']);
                    $tomTat = htmlspecialchars(mb_strimwidth($sk['tomTat'] ?? '', 0, 80, '...'));
                    $badge = htmlspecialchars($sk['theBadge'] ?? 'SỰ KIỆN');
                    $link = "ChiTietSuKien.php?id=" . $sk['maSuKien'];
                ?>

                <?php if ($styleType == 0): ?>
                <div class="event-card">
                  <div class="card-image card-image-1" <?= $bgStyle ?>>
                    <div class="card-badge badge-orange"><?= $badge ?></div>
                    <div class="card-content">
                      <h3><?= $tieuDe ?></h3>
                      <p class="card-subtitle"><?= $tomTat ?></p>
                      <a href="<?= $link ?>" style="text-decoration:none;"><button class="card-btn btn-white">Tham gia ngay</button></a>
                    </div>
                  </div>
                </div>

                <?php elseif ($styleType == 1): ?>
                <div class="event-card">
                  <div class="card-image card-image-2" <?= $bgStyle ?>>
                    <div class="card-badge badge-teal"><?= $badge ?></div>
                    <div class="card-content">
                      <h3><?= $tieuDe ?></h3>
                      <p class="card-subtitle-bold"><?= $tomTat ?></p>
                      <a href="<?= $link ?>" style="text-decoration:none;"><button class="card-btn btn-white">Đặt lịch ngay</button></a>
                    </div>
                  </div>
                </div>

                <?php elseif ($styleType == 2): ?>
                <div class="event-card">
                  <div class="card-image card-image-3" <?= $bgStyle ?>>
                    <div class="card-badge badge-red"><?= $badge ?></div>
                    <div class="card-content">
                      <h3><?= $tieuDe ?></h3>
                      <p class="card-subtitle"><?= $tomTat ?></p>
                      <div class="card-footer">
                        <a href="<?= $link ?>" style="text-decoration:none;"><button class="card-btn btn-orange">Xem chi tiết</button></a>
                        <div class="card-date">
                          <span><?= !empty($sk['ngayToChuc']) ? date('d/m/Y', strtotime($sk['ngayToChuc'])) : 'Đang diễn ra' ?></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <?php elseif ($styleType == 3): ?>
                <div class="event-card">
                  <div class="card-image card-image-4" <?= $bgStyle ?>>
                    <div class="card-badge badge-yellow"><?= $badge ?></div>
                    <div class="card-content card-content-center">
                      <h2 class="sale-title" style="font-size: 32px; font-weight: 900; margin: 10px 0;"><?= $tieuDe ?></h2>
                      <p class="sale-description"><?= $tomTat ?></p>
                      <a href="<?= $link ?>" style="text-decoration:none;"><button class="card-btn btn-orange-large">MUA SẮM NGAY</button></a>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1/-1; text-align:center; padding: 50px;">Không tìm thấy sự kiện nào cho danh mục này.</p>
        <?php endif; ?>
      </div>

    </main>
    <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>