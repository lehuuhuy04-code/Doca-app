<?php
require_once 'connect.php'; 
session_start();

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

// 1. BẮT ID THÚ CƯNG KHÁCH HÀNG TỪ URL
$maThuCungKhach = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($maThuCungKhach <= 0) {
    echo "<script>alert('Không tìm thấy hồ sơ thú cưng!'); window.location.href='LichHenBacSi.php';</script>";
    exit();
}

// 2. XỬ LÝ FORM: THÊM BỆNH ÁN HOẶC TIÊM PHÒNG
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ngayHienTai = date('Y-m-d');
    
    // A. Xử lý Thêm Bệnh Án (Sổ theo dõi sức khỏe)
    if (isset($_POST['action_add_medical'])) {
        $canNang = !empty($_POST['canNang']) ? (float)$_POST['canNang'] : 0;
        $tinhTrang = $conn->real_escape_string($_POST['tinhTrang']);
        $diemSucKhoe = (int)$_POST['diemSucKhoe'];
        $ghiChu = $conn->real_escape_string($_POST['ghiChu']);

        // Insert vào sổ theo dõi sức khỏe
        $sql_insert = "INSERT INTO sotheodoisuckhoe (maThuCungKhach, ngayGhiNhan, canNang, diemSucKhoe, tinhTrang, ghiChu) 
                       VALUES ($maThuCungKhach, '$ngayHienTai', $canNang, $diemSucKhoe, '$tinhTrang', '$ghiChu')";
        
        // Cập nhật lại Cân nặng và Tình trạng mới nhất vào bảng thucungkhachhang
        $sql_update_pet = "UPDATE thucungkhachhang SET canNang = $canNang, tinhTrangSucKhoe = '$tinhTrang' WHERE maThuCungKhach = $maThuCungKhach";
        
        if ($conn->query($sql_insert) && $conn->query($sql_update_pet)) {
            echo "<script>alert('Lưu bệnh án thành công!'); window.location.href='HoSoYTeBacSi.php?id=$maThuCungKhach';</script>";
            exit();
        } else {
            echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
        }
    }
    
    // B. Xử lý Thêm Lịch sử Tiêm phòng
    if (isset($_POST['action_add_vaccine'])) {
        $tenVacXin = $conn->real_escape_string($_POST['tenVacXin']);
        $ghiChuTiem = $conn->real_escape_string($_POST['ghiChuTiem']);
        $ngayTiemTiepTheo = !empty($_POST['ngayTiemTiepTheo']) ? $conn->real_escape_string($_POST['ngayTiemTiepTheo']) : 'NULL';

        // Insert vào lịch sử tiêm phòng (Dùng maThuCung = maThuCungKhach tạm thời)
        $sql_insert_vac = "INSERT INTO lichsutiemphong (maThuCung, ngayTiem, tenVacXin, ghiChu) 
                           VALUES ($maThuCungKhach, '$ngayHienTai', '$tenVacXin', '$ghiChuTiem')";
        
        // Cập nhật ngày tiêm tiếp theo vào hồ sơ gốc
        $sql_update_vac_date = "UPDATE thucungkhachhang SET ngayTiemTiepTheo = '$ngayTiemTiepTheo' WHERE maThuCungKhach = $maThuCungKhach";
        
        if ($conn->query($sql_insert_vac) && $conn->query($sql_update_vac_date)) {
            echo "<script>alert('Lưu lịch sử tiêm phòng thành công!'); window.location.href='HoSoYTeBacSi.php?id=$maThuCungKhach';</script>";
            exit();
        } else {
            echo "<script>alert('Lỗi Khóa ngoại (Vui lòng xem ghi chú của thầy): " . $conn->error . "');</script>";
        }
    }
}

// 3. KÉO DỮ LIỆU HIỂN THỊ
// Thông tin Thú cưng + Chủ nuôi
$sql_pet = "SELECT tc.*, kh.hoVaTen, kh.soDienThoai 
            FROM thucungkhachhang tc 
            JOIN nguoidung kh ON tc.maNguoiDung = kh.maNguoiDung 
            WHERE tc.maThuCungKhach = $maThuCungKhach";
$pet = $conn->query($sql_pet)->fetch_assoc();

// Lịch sử khám bệnh
$medical_history = $conn->query("SELECT * FROM sotheodoisuckhoe WHERE maThuCungKhach = $maThuCungKhach ORDER BY ngayGhiNhan DESC");

// Lịch sử tiêm phòng
$vaccine_history = $conn->query("SELECT * FROM lichsutiemphong WHERE maThuCung = $maThuCungKhach ORDER BY ngayTiem DESC");

// Tính tuổi
$tuoiStr = 'Chưa rõ';
if (!empty($pet['ngaySinh'])) {
    $diff = date_diff(date_create($pet['ngaySinh']), date_create('today'));
    $tuoiStr = ($diff->y > 0 ? $diff->y . ' tuổi ' : '') . ($diff->m > 0 ? $diff->m . ' tháng' : '');
    if ($tuoiStr == '') $tuoiStr = $diff->d . ' ngày';
}
$anhPet = !empty($pet['anhThuCung']) ? '../assets/images/pets/' . $pet['anhThuCung'] : '../assets/images/default-pet.png';
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hồ sơ Y tế - <?= htmlspecialchars($pet['tenThuCung']) ?></title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        /* CHỐNG TRÀN LAYOUT */
        html, body { overscroll-behavior-y: none; margin: 0; padding: 0; height: 100vh; overflow: hidden;}
        
        /* HEADER HỒ SƠ Y TẾ */
        .medical-header { background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; display: flex; gap: 24px; align-items: center; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .pet-avatar-lg { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid #f1f5f9; }
        .pet-basic-info h1 { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; }
        .pet-tags { display: flex; gap: 8px; margin-bottom: 12px; }
        .badge { padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; }
        .badge-blue { background: #e0f2fe; color: #0284c7; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-orange { background: #fef3c7; color: #d97706; }
        .owner-info { font-size: 14px; color: #475569; display: flex; gap: 16px; }
        .owner-info strong { color: #0f172a; }

        /* GRID 2 CỘT: FORM NHẬP LỆU & LỊCH SỬ */
        .medical-grid { display: flex; gap: 24px; align-items: flex-start; }
        .column-form { flex: 4; }
        .column-history { flex: 5; }

        /* CARD TẠO HỒ SƠ */
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .tabs { display: flex; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        .tab-btn { flex: 1; padding: 16px; border: none; background: transparent; font-weight: 700; font-size: 14px; color: #64748b; cursor: pointer; border-bottom: 2px solid transparent; transition: 0.2s; font-family: 'Inter'; }
        .tab-btn.active { color: #0ea5e9; border-bottom-color: #0ea5e9; background: white; }
        
        .form-body { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 14px; outline: none; transition: 0.2s; box-sizing: border-box; }
        .form-control:focus { border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1); }
        .btn-submit { width: 100%; padding: 12px; background: #0ea5e9; color: white; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; transition: 0.2s; }
        .btn-submit:hover { background: #0284c7; }
        .btn-submit.vaccine { background: #10b981; }
        .btn-submit.vaccine:hover { background: #059669; }

        /* TIMELINE LỊCH SỬ */
        .history-header { padding: 20px 24px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        .history-header h2 { font-size: 16px; font-weight: 700; color: #0f172a; margin: 0; }
        .history-list { padding: 24px; display: flex; flex-direction: column; gap: 20px; max-height: 500px; overflow-y: auto; }
        
        .history-item { display: flex; gap: 16px; }
        .h-date { width: 80px; flex-shrink: 0; text-align: right; }
        .h-date strong { display: block; font-size: 14px; color: #0f172a; }
        .h-date span { font-size: 12px; color: #64748b; }
        .h-divider { position: relative; width: 2px; background: #e2e8f0; }
        .h-dot { position: absolute; top: 0; left: -5px; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; }
        .dot-medical { background: #0ea5e9; }
        .dot-vaccine { background: #10b981; }
        
        .h-content { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px; }
        .h-content h4 { margin: 0 0 8px 0; font-size: 14px; color: #0f172a; display: flex; justify-content: space-between; }
        .h-content p { margin: 0; font-size: 13px; color: #475569; line-height: 1.5; }
        .h-stats { display: flex; gap: 16px; margin-top: 12px; padding-top: 12px; border-top: 1px dashed #cbd5e1; }
        .h-stat-item { font-size: 12px; font-weight: 600; color: #334155; }
        .h-stat-item span { color: #0ea5e9; }

        /* TAB CONTROL */
        .tab-content { display: none; animation: fadeIn 0.3s; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content" style="background-color: #f1f5f9; display: flex; flex-direction: column; height: 100vh; overflow: hidden;">
            <?php include '../includes/header-admin.php'; ?>

            <div style="flex: 1; overflow-y: auto; padding: 24px 40px;">
                
                <a href="LichHenBacSi.php" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-weight: 600; text-decoration: none; margin-bottom: 20px; font-size: 14px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    Quay lại Lịch khám
                </a>

                <div class="medical-header">
                    <img src="<?= $anhPet ?>" alt="Pet" class="pet-avatar-lg">
                    <div class="pet-basic-info">
                        <h1><?= htmlspecialchars($pet['tenThuCung']) ?></h1>
                        <div class="pet-tags">
                            <span class="badge badge-blue"><?= htmlspecialchars($pet['loaiThuCung']) ?> - <?= htmlspecialchars($pet['giong']) ?></span>
                            <span class="badge badge-green"><?= $tuoiStr ?></span>
                            <span class="badge badge-orange"><?= htmlspecialchars($pet['gioiTinh']) ?></span>
                            <span class="badge badge-blue"><?= $pet['canNang'] ?> kg</span>
                        </div>
                        <div class="owner-info">
                            <span>Chủ nuôi: <strong><?= htmlspecialchars($pet['hoVaTen']) ?></strong></span>
                            <span>•</span>
                            <span>Số điện thoại: <strong><?= htmlspecialchars($pet['soDienThoai']) ?></strong></span>
                            <span>•</span>
                            <span>Tình trạng hiện tại: <strong style="color: #ef4444;"><?= htmlspecialchars($pet['tinhTrangSucKhoe'] ?: 'Khỏe mạnh') ?></strong></span>
                        </div>
                    </div>
                </div>

                <div class="medical-grid">
                    
                    <div class="column-form">
                        <div class="card">
                            <div class="tabs">
                                <button class="tab-btn active" onclick="switchTab('medical')">Ghi Bệnh Án</button>
                                <button class="tab-btn" onclick="switchTab('vaccine')">Sổ Tiêm Phòng</button>
                            </div>

                            <div id="tab-medical" class="tab-content active form-body">
                                <form action="" method="POST">
                                    <input type="hidden" name="action_add_medical" value="1">
                                    <div style="display: flex; gap: 16px;">
                                        <div class="form-group" style="flex: 1;">
                                            <label>Cân nặng (kg)</label>
                                            <input type="number" step="0.1" name="canNang" class="form-control" value="<?= $pet['canNang'] ?>" required>
                                        </div>
                                        <div class="form-group" style="flex: 1;">
                                            <label>Đánh giá sức khỏe (1-100)</label>
                                            <input type="number" min="1" max="100" name="diemSucKhoe" class="form-control" value="90" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Trạng thái chung</label>
                                        <select name="tinhTrang" class="form-control">
                                            <option value="Khỏe mạnh" <?= $pet['tinhTrangSucKhoe'] == 'Khỏe mạnh' ? 'selected' : '' ?>>Khỏe mạnh</option>
                                            <option value="Cần theo dõi" <?= $pet['tinhTrangSucKhoe'] == 'Cần theo dõi' ? 'selected' : '' ?>>Cần theo dõi</option>
                                            <option value="Đang bệnh" <?= $pet['tinhTrangSucKhoe'] == 'Đang bệnh' ? 'selected' : '' ?>>Đang bệnh</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Chẩn đoán / Ghi chú lâm sàng</label>
                                        <textarea name="ghiChu" class="form-control" rows="4" placeholder="Nhập chẩn đoán, đơn thuốc hoặc lưu ý cho chủ nuôi..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn-submit">LƯU BỆNH ÁN</button>
                                </form>
                            </div>

                            <div id="tab-vaccine" class="tab-content form-body">
                                <form action="" method="POST">
                                    <input type="hidden" name="action_add_vaccine" value="1">
                                    <div class="form-group">
                                        <label>Tên Vắc xin / Loại thuốc</label>
                                        <input type="text" name="tenVacXin" class="form-control" placeholder="Vd: Vắc xin 7 bệnh, Mũi dại..." required>
                                    </div>
                                    <div class="form-group">
                                        <label>Ghi chú tiêm</label>
                                        <input type="text" name="ghiChuTiem" class="form-control" placeholder="Phản ứng phụ (nếu có), Tên hãng thuốc...">
                                    </div>
                                    <div class="form-group">
                                        <label>Hẹn lịch tiêm mũi tiếp theo (Tùy chọn)</label>
                                        <input type="date" name="ngayTiemTiepTheo" class="form-control">
                                    </div>
                                    <button type="submit" class="btn-submit vaccine">CẬP NHẬT SỔ TIÊM</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="column-history">
                        <div class="card">
                            <div class="history-header">
                                <h2>Lịch sử Y tế & Tiêm phòng</h2>
                            </div>
                            <div class="history-list">
                                <?php 
                                // Trộn 2 mảng lịch sử lại để hiển thị Timeline theo ngày tháng
                                $all_history = [];
                                if ($medical_history) while($r = $medical_history->fetch_assoc()) {
                                    $all_history[] = ['type' => 'medical', 'date' => $r['ngayGhiNhan'], 'data' => $r];
                                }
                                if ($vaccine_history) while($r = $vaccine_history->fetch_assoc()) {
                                    $all_history[] = ['type' => 'vaccine', 'date' => $r['ngayTiem'], 'data' => $r];
                                }
                                // Sắp xếp giảm dần theo ngày
                                usort($all_history, function($a, $b) {
                                    return strtotime($b['date']) - strtotime($a['date']);
                                });
                                ?>

                                <?php if (empty($all_history)): ?>
                                    <div style="text-align: center; color: #94a3b8; padding: 20px;">Bé chưa có lịch sử khám bệnh nào.</div>
                                <?php else: ?>
                                    <?php foreach ($all_history as $item): ?>
                                        <div class="history-item">
                                            <div class="h-date">
                                                <strong><?= date('d/m', strtotime($item['date'])) ?></strong>
                                                <span><?= date('Y', strtotime($item['date'])) ?></span>
                                            </div>
                                            <div class="h-divider">
                                                <div class="h-dot <?= $item['type'] == 'medical' ? 'dot-medical' : 'dot-vaccine' ?>"></div>
                                            </div>
                                            <div class="h-content">
                                                <?php if ($item['type'] == 'medical'): $d = $item['data']; ?>
                                                    <h4><span style="color:#0ea5e9;">📋 Khám bệnh lâm sàng</span></h4>
                                                    <p><?= nl2br(htmlspecialchars($d['ghiChu'])) ?></p>
                                                    <div class="h-stats">
                                                        <div class="h-stat-item">Cân nặng: <span><?= $d['canNang'] ?> kg</span></div>
                                                        <div class="h-stat-item">Điểm SK: <span><?= $d['diemSucKhoe'] ?>/100</span></div>
                                                        <div class="h-stat-item">Trạng thái: <span style="color:<?= $d['tinhTrang']=='Khỏe mạnh'?'#10b981':'#ef4444' ?>"><?= $d['tinhTrang'] ?></span></div>
                                                    </div>
                                                <?php else: $d = $item['data']; ?>
                                                    <h4><span style="color:#10b981;">💉 Sổ tiêm phòng</span></h4>
                                                    <p><strong>Loại vắc xin:</strong> <?= htmlspecialchars($d['tenVacXin']) ?></p>
                                                    <?php if(!empty($d['ghiChu'])): ?>
                                                        <p style="margin-top: 4px; font-size: 12px; color: #64748b;">Lưu ý: <?= htmlspecialchars($d['ghiChu']) ?></p>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        // Script chuyển đổi qua lại giữa Form Bệnh án và Form Vắc xin
        function switchTab(tabId) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById('tab-' + tabId).classList.add('active');
        }
    </script>
</body>
</html>