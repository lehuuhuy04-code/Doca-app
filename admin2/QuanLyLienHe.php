<?php
require_once 'connect.php';
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}
// requirePermission('QL_LIENHE'); // Mở comment nếu em có phân quyền

// Xử lý Cập nhật trạng thái (Đánh dấu đã xử lý)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_update_status'])) {
    $maLienHe = (int)$_POST['maLienHe'];
    $sql_update = "UPDATE lienhe SET trangThai = 1 WHERE maLienHe = $maLienHe";
    if ($conn->query($sql_update)) {
        echo "<script>alert('Đã đánh dấu xử lý thành công!'); window.location.href='QuanLyLienHe.php';</script>";
        exit();
    } else {
        echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
    }
}

// Xử lý Xóa lời nhắn
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_delete'])) {
    $maLienHe = (int)$_POST['maLienHe'];
    $sql_delete = "DELETE FROM lienhe WHERE maLienHe = $maLienHe";
    if ($conn->query($sql_delete)) {
        echo "<script>alert('Đã xóa lời nhắn!'); window.location.href='QuanLyLienHe.php';</script>";
        exit();
    }
}

// Tìm kiếm & Phân trang
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = " WHERE 1=1 ";
if ($search != '') {
    $where .= " AND (hoVaTen LIKE '%$search%' OR soDienThoai LIKE '%$search%') ";
}

// Lấy tổng số & KPI
$sql_count = "SELECT COUNT(*) as c FROM lienhe $where";
$total_rows = $conn->query($sql_count)->fetch_assoc()['c'] ?? 0;
$total_pages = ceil($total_rows / $limit);

$kpi_tong = $conn->query("SELECT COUNT(*) as c FROM lienhe")->fetch_assoc()['c'] ?? 0;
$kpi_chuaxuly = $conn->query("SELECT COUNT(*) as c FROM lienhe WHERE trangThai = 0")->fetch_assoc()['c'] ?? 0;

// Kéo dữ liệu bảng
$sql_data = "SELECT * FROM lienhe $where ORDER BY maLienHe DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql_data);
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Liên hệ - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" /> <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        .msg-truncate { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #475569; font-size: 13px; }
        
        /* Modal Chi tiết */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: 0.3s; z-index: 9999; }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .view-modal { background: white; width: 500px; border-radius: 16px; padding: 24px; transform: scale(0.95); transition: 0.3s; text-align: left; }
        .modal-overlay.show .view-modal { transform: scale(1); }
        
        .info-row { display: flex; margin-bottom: 12px; font-size: 14px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 8px;}
        .info-row span:first-child { width: 120px; color: #64748b; font-weight: 600; }
        .info-row span:last-child { flex: 1; color: #0f172a; font-weight: 500; }
        .msg-box { background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; color: #334155; font-size: 14px; line-height: 1.6; margin-top: 16px; min-height: 100px; white-space: pre-wrap; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content" style="background-color: #f8fafc; height: 100vh; overflow-y: auto;">
            <?php include '../includes/header-admin.php'; ?>

            <div class="content-area" style="padding: 32px 40px;">
                <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px;">
                    <div>
                        <h2 style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Yêu cầu Liên hệ</h2>
                        <p style="color: #64748b; margin: 0; font-size: 15px;">Quản lý và phản hồi tin nhắn từ khách hàng</p>
                    </div>            
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 32px; max-width: 600px;">
                    <div style="background: #eff6ff; padding: 20px; border-radius: 12px; border: 1px solid #dbeafe;">
                        <div style="color: #2563eb; font-weight: 700; font-size: 13px; margin-bottom: 8px;">TỔNG LỜI NHẮN</div>
                        <div style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= $kpi_tong ?></div>
                    </div>
                    <div style="background: #fff7ed; padding: 20px; border-radius: 12px; border: 1px solid #ffedd5;">
                        <div style="color: #ea580c; font-weight: 700; font-size: 13px; margin-bottom: 8px;">CẦN PHẢN HỒI</div>
                        <div style="font-size: 32px; font-weight: 800; color: #ef4444;"><?= $kpi_chuaxuly ?></div>
                    </div>
                </div>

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
                                <th>NGÀY GỬI</th>
                                <th>KHÁCH HÀNG</th>
                                <th>SỐ ĐIỆN THOẠI</th>
                                <th>NỘI DUNG</th>
                                <th style="text-align: center;">TRẠNG THÁI</th>
                                <th style="text-align: center;">THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): 
                                    $ngayGui = isset($row['ngayGui']) ? date('d/m/Y H:i', strtotime($row['ngayGui'])) : 'Không rõ';
                                    $isDone = isset($row['trangThai']) && $row['trangThai'] == 1;
                                ?>
                                <tr style="border-bottom: 1px solid #f1f5f9; <?= !$isDone ? 'background: #f8fafc;' : '' ?>">
                                    <td style="font-size: 13px; color: #475569; font-weight: 500;"><?= $ngayGui ?></td>
                                    <td>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 14px;"><?= htmlspecialchars($row['hoVaTen']) ?></div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #0ea5e9; font-size: 14px;"><?= htmlspecialchars($row['soDienThoai']) ?></div>
                                    </td>
                                    <td>
                                        <div class="msg-truncate"><?= htmlspecialchars($row['noiDung']) ?></div>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if($isDone): ?>
                                            <span class="role-badge" style="background: #dcfce7; color: #166534;">Đã xử lý</span>
                                        <?php else: ?>
                                            <span class="role-badge" style="background: #fef2f2; color: #dc2626;">Chưa xử lý</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: flex; gap: 8px; justify-content: center;">
                                            <button class="action-btn" style="border:none; background:none; cursor:pointer;" title="Xem nội dung"
                                                    onclick="openViewModal(<?= $row['maLienHe'] ?>, '<?= htmlspecialchars(addslashes($row['hoVaTen'])) ?>', '<?= htmlspecialchars($row['soDienThoai']) ?>', '<?= $ngayGui ?>', `<?= htmlspecialchars(addslashes($row['noiDung'])) ?>`, <?= $isDone ? 1 : 0 ?>)">
                                                <svg viewBox="0 0 24 24" fill="none" style="width: 20px; height: 20px;"><path d="M15 12c0 1.654-1.346 3-3 3s-3-1.346-3-3 1.346-3 3-3 3 1.346 3 3z" stroke="#0ea5e9" stroke-width="2"/><path d="M2.458 12C3.732 7.943 7.522 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke="#0ea5e9" stroke-width="2"/></svg>
                                            </button>

                                            <form action="" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin nhắn này không?');">
                                                <input type="hidden" name="action_delete" value="1">
                                                <input type="hidden" name="maLienHe" value="<?= $row['maLienHe'] ?>">
                                                <button type="submit" class="action-btn" style="border:none; background:none; cursor:pointer;" title="Xóa">
                                                    <svg viewBox="0 0 20 24" fill="none" style="width: 18px; height: 18px;"><path d="M14.1667 19.5C14.625 19.5 15.0174 19.3368 15.3438 19.0104C15.6701 18.684 15.8333 18.2917 15.8333 17.8333V7H16.6667V5.33333H12.5V4.5H7.5V5.33333H3.33333V7H4.16667V17.8333C4.16667 18.2917 4.32986 18.684 4.65625 19.0104C4.98264 19.3368 5.375 19.5 5.83333 19.5H14.1667ZM5.83333 7H14.1667V17.8333H5.83333V7ZM12.5 16.1667H10.8333V8.66667H12.5V16.1667ZM9.16667 16.1667H7.5V8.66667H9.16667V16.1667Z" fill="#ef4444"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8;">Không có lời nhắn nào.</td></tr>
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

    <div id="viewModal" class="modal-overlay">
        <div class="view-modal">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; color: #0f172a; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    Nội dung lời nhắn
                </h3>
                <button onclick="closeViewModal()" style="background: none; border: none; font-size: 24px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            
            <div class="info-row"><span>Khách hàng:</span><span id="modal_name"></span></div>
            <div class="info-row"><span>Số điện thoại:</span><span id="modal_phone" style="color: #0ea5e9; font-weight: 700;"></span></div>
            <div class="info-row"><span>Thời gian gửi:</span><span id="modal_date"></span></div>
            
            <div class="msg-box" id="modal_msg"></div>

            <form action="" method="POST" id="form_update" style="margin-top: 24px; text-align: right;">
                <input type="hidden" name="action_update_status" value="1">
                <input type="hidden" name="maLienHe" id="modal_id">
                <button type="button" onclick="closeViewModal()" style="padding: 10px 16px; background: white; border: 1px solid #cbd5e1; color: #475569; border-radius: 8px; font-weight: 600; cursor: pointer; margin-right: 8px;">Đóng</button>
                <button type="submit" id="btn_mark_done" style="padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Đánh dấu đã phản hồi</button>
            </form>
        </div>
    </div>

    <script>
        function openViewModal(id, name, phone, date, msg, isDone) {
            document.getElementById('modal_id').value = id;
            document.getElementById('modal_name').innerText = name;
            document.getElementById('modal_phone').innerText = phone;
            document.getElementById('modal_date').innerText = date;
            document.getElementById('modal_msg').innerText = msg;
            
            // Ẩn nút Đánh dấu xử lý nếu đã xử lý rồi
            if(isDone == 1) {
                document.getElementById('btn_mark_done').style.display = 'none';
            } else {
                document.getElementById('btn_mark_done').style.display = 'inline-block';
            }

            document.getElementById('viewModal').classList.add('show');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.remove('show');
        }

        document.getElementById('viewModal').addEventListener('click', function(e) {
            if (e.target === this) closeViewModal();
        });
    </script>
</body>
</html>