<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// Gọi danh sách Bác sĩ từ bảng 'bacsi' (Ưu tiên những người có đánh giá cao)
$sqlBS = "SELECT * FROM bacsi ORDER BY danhGiaTrungBinh DESC LIMIT 5";
$stmtBS = $pdo->query($sqlBS);
$danhSachBacSi = $stmtBS->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Tư vấn trực tuyến - DoCa";
$page_css = "../assets/css/TuVan.css";  
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <style> a { text-decoration: none !important; } </style>
    <link rel="stylesheet" href="<?= $page_css ?>">
</head>
<body>
    <div class="page">
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <main class="main-content" style="margin-top: 100px;">
      <aside class="sidebar-left">
        <div class="sidebar-header">
          <h2 class="sidebar-title">Trung tâm Tư vấn</h2>
          <p class="sidebar-subtitle">Hỗ trợ từ chuyên gia 24/7</p>
        </div>

        <div class="sidebar-section">
          <div class="section-header">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="3" width="6" height="6" rx="1" fill="#F97316" /><rect x="11" y="3" width="6" height="6" rx="1" fill="#F97316" /><rect x="3" y="11" width="6" height="6" rx="1" fill="#F97316" /><rect x="11" y="11" width="6" height="6" rx="1" fill="#F97316" /></svg>
            <span class="section-title active-chats">Đang tư vấn</span>
          </div>
        </div>

        <div class="sidebar-section">
          <div class="section-header">
            <span class="section-title">Bác sĩ đang trực</span>
          </div>
        </div>

        <div class="sidebar-section specialists-section">
          <h3 class="specialists-title">CHUYÊN GIA TRỰC TUYẾN</h3>

          <?php if (count($danhSachBacSi) > 0): ?>
            <?php foreach ($danhSachBacSi as $bs): ?>
              <div class="doctor-card">
                <img
                  src="<?= htmlspecialchars($bs['hinhAnh'] ?: 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop') ?>"
                  alt="<?= htmlspecialchars($bs['tenBacSi']) ?>"
                  class="doctor-avatar"
                  style="object-fit: cover;"
                />
                <div class="doctor-info">
                  <h4 class="doctor-name"><?= htmlspecialchars($bs['tenBacSi']) ?></h4>
                  <p class="doctor-specialty"><?= htmlspecialchars($bs['chuyenKhoa']) ?></p>
                  <div class="doctor-rating">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 0L8.5 5H13.5L9.5 8L11 13L7 10L3 13L4.5 8L0.5 5H5.5L7 0Z" fill="#FF9800"/></svg>
                    <span><?= number_format($bs['danhGiaTrungBinh'], 1) ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="font-size: 14px; color: #64748b;">Hiện chưa có bác sĩ nào trực tuyến.</p>
          <?php endif; ?>
        </div>

        <button class="book-appointment-btn" onclick="window.location.href='DatLichChamsoc.php'">Đặt lịch khám mới</button>
      </aside>

      <section class="chat-area">
        <div class="chat-header">
          <div class="chat-user-info">
            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop" alt="Tư vấn thú cưng" class="chat-avatar" />
            <div>
              <h3 class="chat-title">Tư vấn thú cưng 24/7 🐾</h3>
              <p class="chat-status">
                <span class="status-dot"></span>
                <?= count($danhSachBacSi) > 0 ? htmlspecialchars($danhSachBacSi[0]['tenBacSi']) : 'Bác sĩ DoCa' ?> đang trực tuyến
              </p>
            </div>
          </div>
          <div class="chat-actions">
            <span class="hide-key">HÔM NAY</span>
            <button class="icon-btn"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M3 5H21V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V5Z" stroke="#64748B" stroke-width="2" fill="none"/><path d="M8 3V7M16 3V7M3 9H21" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></button>
            <button class="icon-btn"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M6 4H18C19.1 4 20 4.9 20 6V18C20 19.1 19.1 20 18 20H6C4.9 20 4 19.1 4 18V6C4 4.9 4.9 4 6 4Z" stroke="#64748B" stroke-width="2" fill="none"/><path d="M8 2V6M16 2V6M4 10H20" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></button>
          </div>
        </div>

        <div class="messages-container">
          <div class="date-badge">HÔM NAY</div>

          <div class="message-group doctor-message">
            <img src="<?= htmlspecialchars($danhSachBacSi[0]['hinhAnh'] ?? 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop') ?>" alt="Doctor" class="message-avatar" style="object-fit: cover;" />
            <div class="message-bubble doctor">
              <p>Chào bạn! Tôi là <?= htmlspecialchars($danhSachBacSi[0]['tenBacSi'] ?? 'bác sĩ').'. ' ?> Tôi có thể giúp gì cho bé cưng của bạn hôm nay? Đừng ngần ngại chia sẻ các triệu chứng nhé.</p>
              <span class="message-time">14:30 PM</span>
            </div>
          </div>

          <div class="message-group user-message">
            <div class="message-bubble user">
              <p>Chào bác sĩ, bé mèo nhà em tự nhiên bỏ ăn từ sáng đến giờ. Bình thường bé rất háu ăn ạ.</p>
              <span class="message-time">14:32 PM</span>
            </div>
          </div>

          <div class="message-group doctor-message">
            <img src="<?= htmlspecialchars($danhSachBacSi[0]['hinhAnh'] ?? 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop') ?>" alt="Doctor" class="message-avatar" style="object-fit: cover;" />
            <div class="message-bubble doctor">
              <p>Bạn vui lòng kiểm tra xem nướu của bé có bị đỏ hay bé có dấu hiệu nôn trớ không? Bạn có thể gửi ảnh chụp bé để tôi quan sát kỹ hơn được không?</p>
              <span class="message-time">14:35 PM</span>
            </div>
          </div>
        </div>

        <div class="message-input-area">
          <button class="attach-btn"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="3" width="14" height="14" rx="2" stroke="#64748B" stroke-width="2" fill="none"/><circle cx="7" cy="7" r="2" fill="#64748B" /><path d="M3 15L8 10L12 14L15 11L17 13" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></button>
          <button class="attach-btn"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 4V16M4 10H16" stroke="#64748B" stroke-width="2" stroke-linecap="round"/><circle cx="10" cy="10" r="8" stroke="#64748B" stroke-width="2" fill="none"/></svg></button>
          <input type="text" class="message-input" placeholder="Nhập tin nhắn..." />
          <button class="send-btn" onclick="alert('Tính năng chat thời gian thực đang được bảo trì!');"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="9" fill="#EA580C" /><path d="M7 10L9 12L13 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          <div class="input-footer">
            <span class="input-note">Mọi nội dung khi bấm gửi sẽ được nhận theo thời gian thực</span>
            <a href="#" class="video-call-link"><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" fill="#EA580C" /><path d="M6 5L11 8L6 11V5Z" fill="white" /></svg>Gọi Video</a>
          </div>
        </div>
      </section>

      <aside class="sidebar-right">
        <div class="appointment-section">
          <h3 class="section-title-right">Đặt lịch ngay</h3>

          <form action="DatLichChamsoc.php" method="GET">
              <div class="form-group">
                <label>NGÀY HẸN</label>
                <input type="date" name="ngayHen" class="date-input" required />
              </div>

              <div class="form-group">
                <label>THỜI GIAN</label>
                <select name="gioHen" class="time-select">
                  <option value="09:00:00">09:00 AM</option>
                  <option value="10:00:00">10:00 AM</option>
                  <option value="11:00:00">11:00 AM</option>
                  <option value="14:00:00">02:00 PM</option>
                  <option value="15:00:00">03:00 PM</option>
                  <option value="16:00:00">04:00 PM</option>
                </select>
              </div>

              <div class="form-group">
                <label>BÁC SĨ</label>
                <select name="bacSi" class="doctor-select">
                  <?php foreach ($danhSachBacSi as $bs): ?>
                      <option value="<?= $bs['maBacSi'] ?>"><?= htmlspecialchars($bs['tenBacSi']) ?> - <?= htmlspecialchars($bs['chuyenKhoa']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <button type="submit" class="confirm-btn">Tiếp tục đặt lịch</button>
          </form>
        </div>

        <div class="faq-section">
          <h3 class="section-title-right">Câu hỏi thường gặp</h3>
          <div class="faq-item"><div class="faq-question"><span>Chó bị biếng ăn mệt mỏi?</span><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></div></div>
          <div class="faq-item"><div class="faq-question"><span>Mèo rụng lông nhiều bất thường?</span><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></div></div>
          <div class="faq-item"><div class="faq-question"><span>Lịch tiêm phòng cơ bản?</span><svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="#64748B" stroke-width="2" stroke-linecap="round"/></svg></div></div>
          <a href="Blog.php" class="view-all-link">Xem tất cả cẩm nang<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="#EA580C" stroke-width="2" stroke-linecap="round"/></svg></a>
        </div>
      </aside>
    </main>

    <div class="emergency-popup" style="cursor: pointer;" onclick="alert('Đang gọi cho đường dây nóng cấp cứu DoCa: 1900 1234...');">
      <div class="popup-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#DC2626" /><path d="M12 7V13M12 16V17" stroke="white" stroke-width="2" stroke-linecap="round"/></svg></div>
      <div class="popup-content"><h4>Trường hợp khẩn cấp?</h4><p>Gọi ngay Hotline DoCa</p></div>
    </div>
    </div>
</body>
</html>