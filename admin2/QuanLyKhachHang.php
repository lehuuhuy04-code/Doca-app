<?php
require_once 'connect.php';
session_start();

// 1. KIỂM TRA ĐĂNG NHẬP VÀ PHÂN QUYỀN
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
// requirePermission('QL_KHACHHANG'); // Mở comment nếu em có phân quyền

// 2. XỬ LÝ HÀNH ĐỘNG TẶNG VOUCHER
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_give_voucher'])) {
    $maKH = (int)$_POST['maKhachHang'];
    $maCode = $conn->real_escape_string($_POST['maVoucher']);
    
    // Kéo thông tin Voucher để lấy tên chương trình
    $vcInfo = $conn->query("SELECT tenChuongTrinh, ngayKetThuc FROM magiamgia WHERE maCode = '$maCode'")->fetch_assoc();
    
    if ($vcInfo) {
        $tieuDe = "🎁 Bạn nhận được Voucher Đặc Quyền!";
        $noiDung = "DoCa thân tặng bạn mã giảm giá: <b>" . $maCode . "</b> (" . $vcInfo['tenChuongTrinh'] . "). Hạn sử dụng đến: " . date('d/m/Y', strtotime($vcInfo['ngayKetThuc'])) . ". Hãy sử dụng ngay trong lần mua sắm tiếp theo nhé!";
        
        // Mô phỏng việc tặng Voucher bằng cách gửi Thông báo (Lưu vào bảng thongbao)
        $sql_tb = "INSERT INTO thongbao (maNguoiDung, tieuDe, noiDung, trangThai) VALUES ($maKH, '$tieuDe', '$noiDung', 0)";
        if ($conn->query($sql_tb)) {
            echo "<script>alert('Đã gửi tặng Voucher thành công cho khách hàng!'); window.location.href='QuanLyKhachHang.php';</script>";
            exit();
        } else {
            echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
        }
    }
}

// 3. TÌM KIẾM & PHÂN TRANG
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Truy vấn chỉ lấy những người dùng có vai trò là Khách hàng (Thường là vai trò số 3 hoặc 5)
// Thầy dùng subquery an toàn để tìm đúng vai trò có chữ "Khách"
$where = " WHERE n.maVaiTro IN (SELECT maVaiTro FROM vaitro WHERE tenVaiTro LIKE '%Khách%') ";
if ($search != '') {
    $where .= " AND (n.hoVaTen LIKE '%$search%' OR n.soDienThoai LIKE '%$search%' OR n.email LIKE '%$search%') ";
}

// 4. KÉO DANH SÁCH KHÁCH HÀNG (Tính toán real-time Tổng chi tiêu và Số đơn hàng)
$sql_count = "SELECT COUNT(*) as c FROM nguoidung n $where";
$total_rows = $conn->query($sql_count)->fetch_assoc()['c'];
$total_pages = ceil($total_rows / $limit);

$sql_data = "
    SELECT n.maNguoiDung, n.hoVaTen, n.email, n.soDienThoai, n.anhDaiDien, n.diemTichLuy, h.tenHang,
           (SELECT COUNT(*) FROM donhang d WHERE d.maNguoiDung = n.maNguoiDung AND d.trangThaiDonHang = 'Hoàn thành') as soDon,
           (SELECT SUM(tongTien) FROM donhang d WHERE d.maNguoiDung = n.maNguoiDung AND d.trangThaiDonHang = 'Hoàn thành') as tongChiTieu
    FROM nguoidung n
    LEFT JOIN hangthanhvien h ON n.maHang = h.maHang
    $where 
    ORDER BY n.diemTichLuy DESC, n.maNguoiDung DESC 
    LIMIT $limit OFFSET $offset
";
$result = $conn->query($sql_data);

// 5. KÉO DANH SÁCH VOUCHER ĐANG KÍCH HOẠT (Để đổ vào form tặng)
$activeVouchers = $conn->query("SELECT maCode, tenChuongTrinh FROM magiamgia WHERE trangThai = 'Kích hoạt' AND ngayKetThuc >= CURDATE()");
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Khách hàng - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" /> <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        .tier-badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px;}
        .tier-new { background: #f1f5f9; color: #475569; }
        .tier-silver { background: #e2e8f0; color: #334155; }
        .tier-gold { background: #fef3c7; color: #d97706; }
        .tier-diamond { background: #f3e8ff; color: #7e22ce; }
        
        .btn-gift { background: #10b981; color: white; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; }
        .btn-gift:hover { background: #059669; transform: translateY(-1px); }

        /* Modal Tặng Voucher */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: 0.3s; z-index: 9999; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .gift-modal { background: white; width: 450px; border-radius: 16px; padding: 24px; transform: scale(0.95); transition: 0.3s; text-align: left; }
        .modal-overlay.show .gift-modal { transform: scale(1); }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content" style="background-color: #f8fafc; height: 100vh; overflow-y: auto;">
            <?php include '../includes/header-admin.php'; ?>

            <div class="content-area" style="padding: 32px 40px;">
                

                <form action="" method="GET" style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                    <div style="position: relative; flex: 1; max-width: 400px;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" style="position: absolute; left: 14px; top: 12px; width: 18px; pointer-events: none;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm tên khách hàng, SĐT..." style="width: 100%; padding: 11px 15px 11px 40px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 14px; outline: none;" />
                    </div>
                    <button type="submit" class="btn-add-user" style="padding: 11px 24px;">Tìm kiếm</button>
                </form>

                <div class="table-container">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>KHÁCH HÀNG</th>
                                <th>LIÊN HỆ</th>
                                <th style="text-align: right;">ĐIỂM & HẠNG</th>
                                <th style="text-align: right;">TỔNG ĐƠN</th>
                                <th style="text-align: right;">TỔNG CHI TIÊU</th>
                                <th style="text-align: center;">CHĂM SÓC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): 
                                    $img = !empty($row['anhDaiDien']) ? '../assets/images/users/'.$row['anhDaiDien'] : 'https://ui-avatars.com/api/?name='.urlencode($row['hoVaTen']).'&background=f8fafc&color=64748b';
                                    
                                    // Xử lý class màu cho Hạng thành viên
                                    $tierClass = 'tier-new';
                                    $tenHang = $row['tenHang'] ?? 'MỚI';
                                    if (stripos($tenHang, 'Bạc') !== false) $tierClass = 'tier-silver';
                                    if (stripos($tenHang, 'Vàng') !== false) $tierClass = 'tier-gold';
                                    if (stripos($tenHang, 'Kim Cương') !== false || stripos($tenHang, 'VIP') !== false) $tierClass = 'tier-diamond';
                                ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="td-user">
                                        <img src="<?= $img ?>" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 2px solid #f1f5f9;">
                                        <div>
                                            <div class="user-name" style="font-size: 15px; margin-bottom: 2px;"><?= htmlspecialchars($row['hoVaTen']) ?></div>
                                            <div style="font-size: 11px; color: #94a3b8;">ID: #CUS<?= $row['maNguoiDung'] ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 2px;"><?= htmlspecialchars($row['soDienThoai'] ?: 'Chưa cập nhật') ?></div>
                                        <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="font-weight: 800; color: #ff9800; font-size: 16px; margin-bottom: 4px;"><?= number_format($row['diemTichLuy']) ?> pts</div>
                                        <span class="tier-badge <?= $tierClass ?>">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                            <?= $tenHang ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #0f172a; font-size: 15px;">
                                        <?= (int)$row['soDon'] ?>
                                    </td>
                                    <td style="text-align: right; font-weight: 800; color: #10b981; font-size: 15px;">
                                        <?= number_format((float)$row['tongChiTieu'], 0, ',', '.') ?>đ
                                    </td>
                                    <td style="text-align: center;">
                                        <button class="btn-gift" onclick="openGiftModal(<?= $row['maNguoiDung'] ?>, '<?= htmlspecialchars(addslashes($row['hoVaTen'])) ?>')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
                                            Tặng Voucher
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8;">Không tìm thấy khách hàng nào.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($total_pages > 1): ?>
                <div class="pagination-section">
                    <div class="pagination-info">Trang <?= $page ?> / <?= $total_pages ?></div>
                    <div class="pagination">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $page == $i ? 'active' : '' ?>" style="text-decoration: none; display: flex; align-items: center; justify-content: center;"><?= $i ?></a>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </main>
    </div>

    <div id="giftModal" class="modal-overlay">
        <div class="gift-modal">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; color: #0f172a; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
                    Tặng Voucher Đặc Quyền
                </h3>
                <button onclick="closeGiftModal()" style="background: none; border: none; font-size: 24px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            
            <form action="" method="POST">
                <input type="hidden" name="action_give_voucher" value="1">
                <input type="hidden" name="maKhachHang" id="gift_maKH">
                
                <p style="font-size: 14px; color: #475569; margin-bottom: 16px;">Bạn đang tặng mã giảm giá cho khách hàng: <strong id="gift_tenKH" style="color: #0ea5e9;"></strong></p>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">CHỌN MÃ VOUCHER</label>
                    <select name="maVoucher" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 14px; outline: none; background: #f8fafc;">
                        <option value="">-- Chọn mã giảm giá đang kích hoạt --</option>
                        <?php if($activeVouchers && $activeVouchers->num_rows > 0): ?>
                            <?php while($v = $activeVouchers->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($v['maCode']) ?>"><?= htmlspecialchars($v['maCode']) ?> - <?= htmlspecialchars($v['tenChuongTrinh']) ?></option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>Không có mã giảm giá nào đang kích hoạt</option>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 15px; cursor: pointer; transition: 0.2s;">GỬI TẶNG NGAY</button>
            </form>
        </div>
    </div>

    <script>
        function openGiftModal(id, name) {
            document.getElementById('gift_maKH').value = id;
            document.getElementById('gift_tenKH').innerText = name;
            document.getElementById('giftModal').classList.add('show');
        }

        function closeGiftModal() {
            document.getElementById('giftModal').classList.remove('show');
        }

        document.getElementById('giftModal').addEventListener('click', function(e) {
            if (e.target === this) closeGiftModal();
        });
    </script>
</body>
</html>