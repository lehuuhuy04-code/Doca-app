<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

$page_title = "Blog Kiến thức";
$page_css = "../assets/css/Blog.css";  

// Hàm hỗ trợ format lượt xem (VD: 5400 -> 5.4k)
function formatViews($views) {
    if ($views >= 1000) {
        return round($views / 1000, 1) . 'k';
    }
    return $views;
}

// 1. Lấy danh sách Chuyên mục cho Filter
$stmtCat = $pdo->query("SELECT * FROM chuyenMucBlog");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

// Bắt ID chuyên mục từ URL (nếu có lọc)
$currentCat = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// 2. Lấy danh sách Bài viết (Có lọc nếu click vào filter)
$sqlPosts = "SELECT b.*, c.tenChuyenMuc 
             FROM baiviet b 
             LEFT JOIN chuyenMucBlog c ON b.maChuyenMuc = c.maChuyenMuc ";
if ($currentCat > 0) {
    $sqlPosts .= " WHERE b.maChuyenMuc = :catId ";
}
$sqlPosts .= " ORDER BY b.ngayDang DESC";

$stmtPosts = $pdo->prepare($sqlPosts);
if ($currentCat > 0) {
    $stmtPosts->execute(['catId' => $currentCat]);
} else {
    $stmtPosts->execute();
}
$allPosts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

// Chia tách: Bài đầu tiên làm Nổi bật, phần còn lại làm Mới nhất
$featuredPost = null;
$latestPosts = [];
if (count($allPosts) > 0) {
    $featuredPost = $allPosts[0]; // Lấy bài mới nhất làm Featured
    $latestPosts = array_slice($allPosts, 1); // Cắt mảng lấy phần còn lại
}

// 3. Lấy 3 bài viết Xem nhiều nhất cho Sidebar
$stmtPop = $pdo->query("SELECT * FROM baiviet ORDER BY luotXem DESC LIMIT 3");
$popularPosts = $stmtPop->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style> a { text-decoration: none !important; } </style>
    <link rel="stylesheet" href="<?= $page_css ?>
    
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <main class="main-content" style="margin-top: 100px;">
      <div class="container">
        
        <section class="hero">
          <h2 class="hero-title">Blog Kiến thức</h2>
          <p class="hero-subtitle">
            Chia sẻ kinh nghiệm chăm sóc thú cưng từ các chuyên gia hàng đầu
          </p>
        </section>

        <div class="filter-buttons">
          <a href="Blog.php" class="filter-btn <?= $currentCat === 0 ? 'active' : '' ?>">Tất cả</a>
          <?php foreach ($categories as $cat): ?>
              <a href="Blog.php?category=<?= $cat['maChuyenMuc'] ?>" class="filter-btn <?= $currentCat == $cat['maChuyenMuc'] ? 'active' : '' ?>">
                  <?= htmlspecialchars($cat['tenChuyenMuc']) ?>
              </a>
          <?php endforeach; ?>
        </div>

        <div class="content-grid">
          <div class="blog-column">
            
            <?php if ($featuredPost): ?>
            <section class="section-featured">
              <h3 class="section-title">
                <span class="title-accent"></span> Bài viết mới & Nổi bật
              </h3>

              <article class="featured-card">
                <div class="featured-image">
                  <img src="<?= htmlspecialchars($featuredPost['hinhAnh'] ?: '../assets/images/default-blog.png') ?>" alt="<?= htmlspecialchars($featuredPost['tieuDe']) ?>" style="object-fit: cover;" />
                  <span class="featured-badge"><?= htmlspecialchars($featuredPost['tenChuyenMuc'] ?? 'Sự kiện') ?></span>
                </div>
                <div class="featured-content">
                  <div class="post-meta">
                    <span class="meta-item">
                      <svg width="18" height="22" viewBox="0 0 18 22" fill="none"><path d="M3.75 3.5C3.3375 3.5 2.98437 3.64687 2.69062 3.94062C2.39687 4.23437 2.25 4.5875 2.25 5V15.5C2.25 15.9125 2.39687 16.2656 2.69062 16.5594C2.98437 16.8531 3.3375 17 3.75 17H4.5V18.5H6V17H12V18.5H13.5V17H14.25C14.6625 17 15.0156 16.8531 15.3094 16.5594C15.6031 16.2656 15.75 15.9125 15.75 15.5V5C15.75 4.5875 15.6031 4.23437 15.3094 3.94062C15.0156 3.64687 14.6625 3.5 14.25 3.5H3.75ZM3.75 5H14.25V12.5H3.75V5ZM3.75 14H14.25V15.5H3.75V14Z" fill="#6B7280"/></svg>
                      <?= date('d \T\h\á\n\g m, Y', strtotime($featuredPost['ngayDang'])) ?>
                    </span>
                    <span class="meta-item">
                      <svg width="18" height="22" viewBox="0 0 18 22" fill="none"><path d="M9 8C9.9375 8 10.7344 8.32813 11.3906 8.98438C12.0469 9.64063 12.375 10.4375 12.375 11.375C12.375 12.3125 12.0469 13.1094 11.3906 13.7656C10.7344 14.4219 9.9375 14.75 9 14.75C8.0625 14.75 7.26562 14.4219 6.60937 13.7656C5.95312 13.1094 5.625 12.3125 5.625 11.375C5.625 10.4375 5.95312 9.64063 6.60937 8.98438C7.26562 8.32813 8.0625 8 9 8ZM9 9.35C8.4375 9.35 7.95937 9.54688 7.56562 9.94063C7.17187 10.3344 6.975 10.8125 6.975 11.375C6.975 11.9375 7.17187 12.4156 7.56562 12.8094C7.95937 13.2031 8.4375 13.4 9 13.4C9.5625 13.4 10.0406 13.2031 10.4344 12.8094C10.8281 12.4156 11.025 11.9375 11.025 11.375C11.025 10.8125 10.8281 10.3344 10.4344 9.94063C10.0406 9.54688 9.5625 9.35 9 9.35ZM9 5.75C7.175 5.75 5.5125 6.25938 4.0125 7.27813C2.5125 8.29688 1.425 9.6625 0.75 11.375C1.425 13.0875 2.5125 14.4531 4.0125 15.4719C5.5125 16.4906 7.175 17 9 17C10.825 17 12.4875 16.4906 13.9875 15.4719C15.4875 14.4531 16.575 13.0875 17.25 11.375C16.575 9.6625 15.4875 8.29688 13.9875 7.27813C12.4875 6.25938 10.825 5.75 9 5.75Z" fill="#6B7280"/></svg>
                      <?= formatViews($featuredPost['luotXem']) ?> lượt xem
                    </span>
                  </div>
                  <h4 class="featured-title"><?= htmlspecialchars($featuredPost['tieuDe']) ?></h4>
                  <p class="featured-excerpt">
                    <?= htmlspecialchars(mb_strimwidth($featuredPost['tomTat'], 0, 150, "...")) ?>
                  </p>
                  <a href="ChiTietBlog.php?id=<?= $post['maBaiViet'] ?>" class="btn-read-more" style="display:inline-flex;">
                    Đọc thêm
                    <svg width="20" height="24" viewBox="0 0 20 24" fill="none"><path d="M13.4792 11.1667H3.33333V12.8333H13.4792L8.8125 17.5L10 18.6667L16.6667 12L10 5.33333L8.8125 6.5L13.4792 11.1667Z" fill="white"/></svg>
                  </a>
                </div>
              </article>
            </section>
            <?php else: ?>
               <p style="text-align: center; color: #64748b; padding: 40px;">Chưa có bài viết nào trong chuyên mục này.</p>
            <?php endif; ?>

            <?php if (count($latestPosts) > 0): ?>
            <section class="section-latest">
              <h3 class="section-title">
                <span class="title-accent"></span> Danh sách bài viết
              </h3>

              <div class="latest-posts">
                <?php foreach ($latestPosts as $post): ?>
                <article class="latest-card">
                  <div class="latest-image">
                    <img src="<?= htmlspecialchars($post['hinhAnh'] ?: '../assets/images/default-blog.png') ?>" alt="<?= htmlspecialchars($post['tieuDe']) ?>" style="object-fit: cover;" />
                  </div>
                  <div class="latest-content">
                    <span class="latest-category"><?= htmlspecialchars($post['tenChuyenMuc'] ?? 'Sự kiện') ?></span>
                    <h4 class="latest-title"><?= htmlspecialchars($post['tieuDe']) ?></h4>
                    <p class="latest-excerpt">
                      <?= htmlspecialchars(mb_strimwidth($post['tomTat'], 0, 100, "...")) ?>
                    </p>
                    <div class="latest-footer">
                      <span class="latest-time">
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none"><path d="M10.2 6.86667L11.1333 7.8L8.66667 10.2667V13.3333H7.33333V9.73333L10.2 6.86667ZM8 3.33333C7.07778 3.33333 6.21111 3.50833 5.4 3.85833C4.58889 4.20833 3.88333 4.68333 3.28333 5.28333C2.68333 5.88333 2.20833 6.58889 1.85833 7.4C1.50833 8.21111 1.33333 9.07778 1.33333 10C1.33333 10.9222 1.50833 11.7889 1.85833 12.6C2.20833 13.4111 2.68333 14.1167 3.28333 14.7167C3.88333 15.3167 4.58889 15.7917 5.4 16.1417C6.21111 16.4917 7.07778 16.6667 8 16.6667C8.92222 16.6667 9.78889 16.4917 10.6 16.1417C11.4111 15.7917 12.1167 15.3167 12.7167 14.7167C13.3167 14.1167 13.7917 13.4111 14.1417 12.6C14.4917 11.7889 14.6667 10.9222 14.6667 10C14.6667 9.07778 14.4917 8.21111 14.1417 7.4C13.7917 6.58889 13.3167 5.88333 12.7167 5.28333C12.1167 4.68333 11.4111 4.20833 10.6 3.85833C9.78889 3.50833 8.92222 3.33333 8 3.33333Z" fill="#94A3B8"/></svg>
                        <?= date('d/m/Y', strtotime($post['ngayDang'])) ?>
                      </span>
                      <a href="ChiTietBlog.php?id=<?= $post['maBaiViet'] ?>" class="latest-link">
                        Xem thêm
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none"><path d="M8.4 10L5.33333 13.0667L6.26667 14L10.2667 10L6.26667 6L5.33333 6.93333L8.4 10Z" fill="#FF9800"/></svg>
                      </a>
                    </div>
                  </div>
                </article>
                <?php endforeach; ?>
              </div>
            </section>
            
            <div class="pagination" style="margin-top: 32px;">
              <button class="pagination-btn active">1</button>
            </div>
            <?php endif; ?>
          </div>

          <aside class="sidebar">
            
            <div class="newsletter-card">
              <h3 class="newsletter-title">Đăng ký nhận tin</h3>
              <p class="newsletter-text">
                Nhận những kiến thức chăm sóc thú cưng mới nhất và các ưu đãi đặc quyền hàng tuần.
              </p>
              <form class="newsletter-form" onsubmit="alert('Đăng ký thành công! DoCa sẽ gửi thông tin mới nhất qua email của bạn.'); return false;">
                <input type="email" class="newsletter-input" placeholder="Email của bạn" required />
                <button type="submit" class="btn-newsletter">Đăng ký ngay</button>
              </form>
              <p class="newsletter-privacy">Chúng tôi cam kết bảo mật thông tin của bạn.</p>
              <div class="newsletter-icon">
                 <svg width="180" height="216" viewBox="0 0 180 216" fill="none"><path d="M30 48C25.875 48 22.3438 49.4687 19.4062 52.4062C16.4687 55.3438 15 58.875 15 63V153C15 157.125 16.4687 160.656 19.4062 163.594C22.3438 166.531 25.875 168 30 168H150C154.125 168 157.656 166.531 160.594 163.594C163.531 160.656 165 157.125 165 153V63C165 58.875 163.531 55.3438 160.594 52.4062C157.656 49.4687 154.125 48 150 48H30ZM90 100.5L30 138V63H150V138L90 100.5ZM90 115.5L150 153H30L90 115.5Z" fill="white"/></svg>
              </div>
            </div>

            <div class="popular-posts">
              <div class="popular-header">
                <h3 class="popular-title">Bài viết xem nhiều</h3>
                <span class="popular-label">Nổi bật</span>
              </div>

              <div class="popular-list">
                <?php foreach ($popularPosts as $pop): ?>
                <article class="popular-item">
                  <div class="popular-image">
                    <img src="<?= htmlspecialchars($pop['hinhAnh'] ?: '../assets/images/default-blog.png') ?>" alt="Post" style="object-fit: cover;" />
                  </div>
                  <div class="popular-content">
                    <h4 class="popular-item-title">
                      <?= htmlspecialchars(mb_strimwidth($pop['tieuDe'], 0, 55, "...")) ?>
                    </h4>
                    <span class="popular-views"><?= formatViews($pop['luotXem']) ?> lượt xem</span>
                  </div>
                </article>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="help-card">
              <div class="help-icon">
                <svg width="36" height="37" viewBox="0 0 36 37" fill="none"><path d="M6 7C5.175 7 4.46875 7.29375 3.88125 7.88125C3.29375 8.46875 3 9.175 3 10V28C3 28.825 3.29375 29.5313 3.88125 30.1188C4.46875 30.7063 5.175 31 6 31H12V34C12 34.825 12.2937 35.5313 12.8812 36.1188C13.4687 36.7063 14.175 37 15 37H21C21.825 37 22.5313 36.7063 23.1188 36.1188C23.7063 35.5313 24 34.825 24 34V31H30C30.825 31 31.5313 30.7063 32.1188 30.1188C32.7063 29.5313 33 28.825 33 28V10C33 9.175 32.7063 8.46875 32.1188 7.88125C31.5313 7.29375 30.825 7 30 7H6ZM6 10H30V28H6V10ZM15 31H21V34H15V31ZM16.5 17.5V13H19.5V17.5H24V20.5H19.5V25H16.5V20.5H12V17.5H16.5Z" fill="#FF9800"/></svg>
              </div>
              <h4 class="help-title">Cần tư vấn thêm?</h4>
              <p class="help-text">Kết nối với đội ngũ chăm sóc thú cưng tận tâm của chúng tôi.</p>
              
              <button type="button" class="btn-help" onclick="window.location.href='TuVan.php'">Chat với bác sĩ</button>
            </div>
            
          </aside>
        </div>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>