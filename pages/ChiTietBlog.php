<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// Hàm hỗ trợ format lượt xem
function formatViews($views) {
    if ($views >= 1000) {
        return round($views / 1000, 1) . 'k';
    }
    return $views;
}

// 1. BẮT ID BÀI VIẾT VÀ KIỂM TRA
$idBaiViet = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sqlPost = "SELECT b.*, c.tenChuyenMuc 
            FROM baiviet b 
            LEFT JOIN chuyenMucBlog c ON b.maChuyenMuc = c.maChuyenMuc 
            WHERE b.maBaiViet = :id LIMIT 1";
$stmtPost = $pdo->prepare($sqlPost);
$stmtPost->execute(['id' => $idBaiViet]);
$post = $stmtPost->fetch(PDO::FETCH_ASSOC);

// Nếu không tìm thấy bài viết, đá về trang Blog
if (!$post) {
    header("Location: Blog.php");
    exit();
}

// TỰ ĐỘNG TĂNG LƯỢT XEM LÊN 1
$sqlUpdateView = "UPDATE baiviet SET luotXem = luotXem + 1 WHERE maBaiViet = :id";
$stmtUpdate = $pdo->prepare($sqlUpdateView);
$stmtUpdate->execute(['id' => $idBaiViet]);
$post['luotXem'] += 1; // Cập nhật biến hiện tại để hiển thị luôn

// 2. LẤY 3 BÀI VIẾT XEM NHIỀU NHẤT CHO SIDEBAR
$stmtPop = $pdo->query("SELECT * FROM baiviet ORDER BY luotXem DESC LIMIT 3");
$popularPosts = $stmtPop->fetchAll(PDO::FETCH_ASSOC);

$page_title = $post['tieuDe'] . " - DoCa Blog";
$page_css = "../assets/css/Blog.css"; // Tận dụng lại 100% CSS của trang Blog
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style> 
        a { text-decoration: none !important; } 
        /* CSS bổ sung riêng cho phần nội dung bài đọc để text đẹp hơn */
        .article-header { margin-bottom: 24px; }
        .article-category { display: inline-block; padding: 6px 16px; background: rgba(255, 152, 0, 0.1); color: #ff9800; border-radius: 20px; font-weight: 700; font-size: 14px; margin-bottom: 16px; }
        .article-title { font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 36px; color: #0f172a; line-height: 1.3; margin-bottom: 16px; }
        .article-meta { display: flex; gap: 24px; color: #64748b; font-size: 14px; margin-bottom: 32px; border-bottom: 1px solid #e2e8f0; padding-bottom: 24px; }
        .article-meta-item { display: flex; align-items: center; gap: 6px; }
        .article-cover { width: 100%; height: 450px; object-fit: cover; border-radius: 16px; margin-bottom: 40px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .article-body { font-family: 'Inter', sans-serif; font-size: 18px; line-height: 1.8; color: #334155; }
        .article-body p { margin-bottom: 24px; }
        .article-body h3 { font-family: 'Manrope', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a; margin: 40px 0 16px; }
        .article-body img { max-width: 100%; border-radius: 12px; margin: 24px 0; }
        .article-body blockquote { border-left: 4px solid #ff9800; padding-left: 20px; font-style: italic; color: #475569; margin: 32px 0; background: #fff7ed; padding: 24px; border-radius: 0 12px 12px 0; }
    </style>
    <link rel="stylesheet" href="<?= $page_css ?>">
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <main class="main-content" style="margin-top: 100px;">
      <div class="container">
        
        <nav style="font-size: 14px; margin-bottom: 32px; color: #64748b;">
            <a href="../index.php" style="color: inherit;">Trang chủ</a>
            <span style="margin: 0 8px;">/</span>
            <a href="Blog.php" style="color: inherit;">Blog</a>
            <span style="margin: 0 8px;">/</span>
            <span style="color: #ff9800; font-weight: 600;"><?= htmlspecialchars($post['tenChuyenMuc'] ?? 'Bài viết') ?></span>
        </nav>

        <div class="content-grid">
          <div class="blog-column">
            <article class="article-container">
                <header class="article-header">
                    <span class="article-category"><?= htmlspecialchars($post['tenChuyenMuc'] ?? 'Tin tức') ?></span>
                    <h1 class="article-title"><?= htmlspecialchars($post['tieuDe']) ?></h1>
                    
                    <div class="article-meta">
                        <div class="article-meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <?= date('d/m/Y', strtotime($post['ngayDang'])) ?>
                        </div>
                        <div class="article-meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <?= formatViews($post['luotXem']) ?> lượt xem
                        </div>
                    </div>
                </header>

                <img src="<?= htmlspecialchars($post['hinhAnh'] ?: '../assets/images/default-blog.png') ?>" alt="<?= htmlspecialchars($post['tieuDe']) ?>" class="article-cover" />

                <div class="article-body">
                    <p style="font-weight: 600; font-size: 20px; color: #0f172a;">
                        <?= nl2br(htmlspecialchars($post['tomTat'])) ?>
                    </p>
                    
                    <p>
                        <?= nl2br(htmlspecialchars($post['noiDung'])) ?>
                    </p>

                    <blockquote>
                        "Chăm sóc thú cưng không chỉ là cho ăn, mà còn là sự kiên nhẫn, thấu hiểu và gắn kết tình cảm mỗi ngày." - DoCa Pet Shop
                    </blockquote>
                </div>
            </article>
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
                      <a href="ChiTietBlog.php?id=<?= $pop['maBaiViet'] ?>" style="color: inherit;">
                        <?= htmlspecialchars(mb_strimwidth($pop['tieuDe'], 0, 55, "...")) ?>
                      </a>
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