<?php
require_once 'connect.php'; 
session_start();

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$maBacSiHienTai = 1; // Giả lập bác sĩ Lê Quốc Minh đang đăng nhập

// Kéo danh sách khách hàng có thú cưng để làm danh sách Chat
$sql_chats = "
    SELECT kh.maNguoiDung, kh.hoVaTen, kh.anhDaiDien, tc.tenThuCung, tc.loaiThuCung 
    FROM nguoidung kh
    JOIN thucungkhachhang tc ON kh.maNguoiDung = tc.maNguoiDung
    GROUP BY kh.maNguoiDung
    LIMIT 5
";
$result_chats = $conn->query($sql_chats);
$chats = [];
if ($result_chats && $result_chats->num_rows > 0) {
    while($row = $result_chats->fetch_assoc()) {
        $chats[] = $row;
    }
}

// Kéo thông tin chi tiết của 1 bé (Giả sử đang chat với khách hàng đầu tiên)
$khachDangChat = $chats[0] ?? null;
$petInfo = null;
if ($khachDangChat) {
    $sql_pet = "SELECT * FROM thucungkhachhang WHERE maNguoiDung = " . $khachDangChat['maNguoiDung'] . " LIMIT 1";
    $petInfo = $conn->query($sql_pet)->fetch_assoc();
}

$page_title = "Tư vấn trực tuyến - DoCa Vet";
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" /> <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        /* Khóa cuộn trang tổng, chỉ cuộn khu vực chat */
        html, body { overscroll-behavior-y: none; margin: 0; padding: 0; height: 100vh; overflow: hidden; }
        
        /* CHAT WORKSPACE TÙY CHỈNH CHO ADMIN */
        .chat-workspace {
            display: flex;
            height: calc(100vh - 80px); /* Trừ đi top header */
            background: white;
            border-top: 1px solid #e2e8f0;
        }

        /* 1. CỘT TRÁI - DANH SÁCH CHAT */
        .chat-sidebar-left { width: 320px; border-right: 1px solid #e2e8f0; background: #f8fafc; display: flex; flex-direction: column; }
        .chat-sidebar-header { padding: 20px; border-bottom: 1px solid #e2e8f0; }
        .chat-sidebar-header h2 { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0; }
        .chat-search { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 13px; outline: none; }
        
        .chat-list { flex: 1; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 4px; }
        .chat-item { display: flex; gap: 12px; padding: 12px; border-radius: 12px; cursor: pointer; transition: 0.2s; align-items: center; }
        .chat-item:hover { background: #f1f5f9; }
        .chat-item.active { background: #e0f2fe; }
        .chat-item-avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .chat-item-info { flex: 1; overflow: hidden; }
        .chat-item-name { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-item-preview { font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-item-time { font-size: 11px; color: #94a3b8; font-weight: 500; }

        /* 2. CỘT GIỮA - KHUNG CHAT CHÍNH */
        .chat-main { flex: 1; display: flex; flex-direction: column; background: #ffffff; position: relative; }
        
        .chat-main-header { padding: 16px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.95); backdrop-filter: blur(4px); z-index: 10; }
        .active-user-info { display: flex; align-items: center; gap: 12px; }
        .active-user-info h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
        .active-user-info p { margin: 0; font-size: 12px; color: #10b981; font-weight: 500; display: flex; align-items: center; gap: 4px; }
        .status-dot { width: 8px; height: 8px; background: #10b981; border-radius: 50%; }

        .chat-messages { flex: 1; overflow-y: auto; padding: 24px; background-image: url('data:image/svg+xml,<svg width="67" height="100" xmlns="http://www.w3.org/2000/svg"><rect fill="%23f8fafc" width="67" height="100"/><circle cx="10" cy="10" r="1" fill="%23e2e8f0"/></svg>'); display: flex; flex-direction: column; gap: 16px; }
        
        .msg-row { display: flex; width: 100%; }
        .msg-row.them { justify-content: flex-start; }
        .msg-row.me { justify-content: flex-end; }
        
        .msg-bubble { max-width: 60%; padding: 12px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .msg-row.them .msg-bubble { background: #ffffff; border: 1px solid #e2e8f0; border-bottom-left-radius: 4px; color: #0f172a; }
        .msg-row.me .msg-bubble { background: #0ea5e9; color: white; border-bottom-right-radius: 4px; }
        
        .msg-time { font-size: 10px; margin-top: 4px; display: block; text-align: right; opacity: 0.7; }

        .chat-input-area { padding: 16px 24px; border-top: 1px solid #e2e8f0; background: white; display: flex; gap: 12px; align-items: center; }
        .btn-attach { width: 40px; height: 40px; border-radius: 50%; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; transition: 0.2s; display: flex; align-items: center; justify-content: center; }
        .btn-attach:hover { background: #e2e8f0; color: #0ea5e9; }
        .chat-input { flex: 1; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 20px; font-family: 'Inter'; font-size: 14px; outline: none; background: #f8fafc; transition: 0.2s; }
        .chat-input:focus { background: white; border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14,165,233,0.1); }
        .btn-send { width: 40px; height: 40px; border-radius: 50%; border: none; background: #0ea5e9; color: white; cursor: pointer; transition: 0.2s; display: flex; align-items: center; justify-content: center; }
        .btn-send:hover { background: #0284c7; transform: scale(1.05); }

        /* 3. CỘT PHẢI - HỒ SƠ THÚ CƯNG MINI */
        .chat-sidebar-right { width: 320px; border-left: 1px solid #e2e8f0; background: #ffffff; padding: 24px; overflow-y: auto; }
        .mini-profile-header { text-align: center; padding-bottom: 20px; border-bottom: 1px dashed #e2e8f0; margin-bottom: 20px; }
        .mini-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin: 0 auto 12px; border: 3px solid #f8fafc; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .mini-name { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0; }
        .mini-breed { font-size: 13px; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 20px; display: inline-block; font-weight: 600; }
        
        .info-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 16px; }
        .info-card h4 { font-size: 13px; color: #0f172a; font-weight: 700; margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; }
        .info-row span:first-child { color: #64748b; }
        .info-row span:last-child { color: #0f172a; font-weight: 600; }

        .btn-full-profile { width: 100%; padding: 12px; border: 1px solid #0ea5e9; background: white; color: #0ea5e9; font-weight: 700; border-radius: 8px; cursor: pointer; transition: 0.2s; font-size: 13px; }
        .btn-full-profile:hover { background: #f0f9ff; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content" style="display: flex; flex-direction: column; height: 100vh;">
            <?php include '../includes/header-admin.php'; ?>

            <div class="chat-workspace">
                
                <div class="chat-sidebar-left">
                    <div class="chat-sidebar-header">
                        <h2>Tư vấn trực tuyến</h2>
                        <input type="text" class="chat-search" placeholder="Tìm kiếm bệnh nhân...">
                    </div>
                    <div class="chat-list">
                        <?php if(!empty($chats)): ?>
                            <?php foreach($chats as $index => $c): 
                                $avatar = !empty($c['anhDaiDien']) ? '../assets/images/users/'.$c['anhDaiDien'] : 'https://ui-avatars.com/api/?name='.urlencode($c['hoVaTen']).'&background=f1f5f9&color=64748b';
                            ?>
                            <div class="chat-item <?= $index == 0 ? 'active' : '' ?>">
                                <img src="<?= $avatar ?>" alt="Avatar" class="chat-item-avatar">
                                <div class="chat-item-info">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span class="chat-item-name"><?= htmlspecialchars($c['hoVaTen']) ?></span>
                                        <span class="chat-item-time">14:32</span>
                                    </div>
                                    <div class="chat-item-preview">Hỗ trợ cho bé <?= htmlspecialchars($c['tenThuCung']) ?>...</div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="chat-main">
                    <div class="chat-main-header">
                        <div class="active-user-info">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($khachDangChat['hoVaTen'] ?? 'Khách') ?>&background=f1f5f9&color=64748b" style="width: 40px; height: 40px; border-radius: 50%;">
                            <div>
                                <h3><?= htmlspecialchars($khachDangChat['hoVaTen'] ?? 'Đang tải...') ?></h3>
                                <p><span class="status-dot"></span> Đang hoạt động</p>
                            </div>
                        </div>
                        <button class="btn-attach" title="Video Call"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg></button>
                    </div>

                    <div class="chat-messages">
                        <div style="text-align: center; margin: 10px 0;"><span style="background: #f1f5f9; padding: 4px 12px; border-radius: 12px; font-size: 11px; color: #64748b; font-weight: 600;">HÔM NAY</span></div>

                        <div class="msg-row me">
                            <div class="msg-bubble">
                                Chào bạn! Tôi là Bác sĩ DoCa. Tôi có thể giúp gì cho bé <?= htmlspecialchars($petInfo['tenThuCung'] ?? 'cưng') ?> của bạn hôm nay?
                                <span class="msg-time">14:30</span>
                            </div>
                        </div>

                        <div class="msg-row them">
                            <div class="msg-bubble">
                                Chào bác sĩ, bé nhà em tự nhiên bỏ ăn từ sáng đến giờ, nằm bẹp một chỗ không chịu chơi ạ. Bình thường bé rất háu ăn.
                                <span class="msg-time">14:32</span>
                            </div>
                        </div>

                        <div class="msg-row me">
                            <div class="msg-bubble">
                                Bạn vui lòng kiểm tra xem nướu của bé có bị nhạt màu không? Bé có dấu hiệu nôn trớ hay tiêu chảy gì không bạn nhé. Bạn có thể chụp cho tôi xem tình trạng phân của bé (nếu có).
                                <span class="msg-time">14:35</span>
                            </div>
                        </div>
                    </div>

                    <div class="chat-input-area">
                        <button class="btn-attach"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg></button>
                        <button class="btn-attach"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg></button>
                        <input type="text" class="chat-input" placeholder="Gõ câu trả lời của bác sĩ...">
                        <button class="btn-send"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></button>
                    </div>
                </div>

                <div class="chat-sidebar-right">
                    <?php if($petInfo): 
                        $anhPet = !empty($petInfo['anhThuCung']) ? '../assets/images/pets/'.$petInfo['anhThuCung'] : '../assets/images/default-pet.png';
                        // Tính tuổi nhanh
                        $tuoi = 'Chưa rõ';
                        if(!empty($petInfo['ngaySinh'])){
                            $diff = date_diff(date_create($petInfo['ngaySinh']), date_create('today'));
                            $tuoi = ($diff->y > 0 ? $diff->y.' tuổi ' : '') . ($diff->m > 0 ? $diff->m.' tháng' : '');
                        }
                    ?>
                    <div class="mini-profile-header">
                        <img src="<?= $anhPet ?>" alt="Pet" class="mini-avatar">
                        <h2 class="mini-name"><?= htmlspecialchars($petInfo['tenThuCung']) ?></h2>
                        <span class="mini-breed"><?= htmlspecialchars($petInfo['loaiThuCung']) ?> - <?= htmlspecialchars($petInfo['giong']) ?></span>
                    </div>

                    <div class="info-card">
                        <h4>Thông tin thú cưng</h4>
                        <div class="info-row"><span>Tuổi:</span><span><?= $tuoi ?></span></div>
                        <div class="info-row"><span>Giới tính:</span><span><?= htmlspecialchars($petInfo['gioiTinh']) ?></span></div>
                        <div class="info-row"><span>Cân nặng:</span><span><?= $petInfo['canNang'] ?> kg</span></div>
                    </div>

                    <div class="info-card">
                        <h4>Tình trạng sức khỏe</h4>
                        <div class="info-row">
                            <span>Hiện tại:</span>
                            <span style="color: <?= $petInfo['tinhTrangSucKhoe'] == 'Khỏe mạnh' ? '#10b981' : '#ef4444' ?>">
                                <?= htmlspecialchars($petInfo['tinhTrangSucKhoe'] ?: 'Bình thường') ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span>Lưu ý:</span>
                            <span style="text-align: right; max-width: 60%; line-height: 1.4; font-weight: 400;">
                                <?= htmlspecialchars($petInfo['ghiChu'] ?: 'Không có tiền sử bệnh lý') ?>
                            </span>
                        </div>
                    </div>

                    <button class="btn-full-profile" onclick="window.location.href='HoSoYTeBacSi.php?id=<?= $petInfo['maThuCungKhach'] ?>'">Mở Bệnh Án Chi Tiết</button>
                    <?php else: ?>
                        <div style="text-align: center; color: #94a3b8; margin-top: 50px;">Khách hàng chưa cập nhật hồ sơ thú cưng.</div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>