<?php
require_once 'connect.php';
session_start();

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$idUser = $_SESSION['maNguoiDung'];

// --- XỬ LÝ FORM NHẬP KHO ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action_nhap_kho'])) {
    $maSP = (int)$_POST['maSanPham'];
    $maBT = (int)$_POST['maBienThe'];
    $slNhap = (int)$_POST['soLuongNhap'];
    $giaNhap = (float)str_replace(['.', ','], '', $_POST['giaNhap']); // Xóa dấu chấm phân cách
    $ghiChu = $conn->real_escape_string($_POST['ghiChu']);

    // Sử dụng Transaction để đảm bảo tính toàn vẹn dữ liệu
    $conn->begin_transaction();
    try {
        // 1. Tạo Phiếu Nhập
        $maPhieuCode = "PN-" . date('YmdHis');
        $tongTien = $slNhap * $giaNhap;
        $conn->query("INSERT INTO phieunhap (maPhieuCode, maNguoiDung, tongTien, ghiChu) VALUES ('$maPhieuCode', $idUser, $tongTien, '$ghiChu')");
        $maPhieu = $conn->insert_id;

        // 2. Tạo Chi tiết Phiếu Nhập
        $conn->query("INSERT INTO chitietphieunhap (maPhieuNhap, maSanPham, maBienThe, soLuong, giaNhap) VALUES ($maPhieu, $maSP, $maBT, $slNhap, $giaNhap)");

        // 3. Cộng dồn số lượng vào Tồn Kho
        $conn->query("UPDATE bienthesanpham SET soLuongTonKho = soLuongTonKho + $slNhap WHERE maBienThe = $maBT");

        // 4. Nếu trước đó hết hàng thì cập nhật lại trạng thái Sản phẩm
        $conn->query("UPDATE sanpham SET trangThai = 'Còn hàng' WHERE maSanPham = $maSP AND trangThai = 'Hết hàng'");

        $conn->commit();
        echo "<script>alert('Nhập kho thành công! Đã cộng $slNhap sản phẩm vào kho.'); window.location.href='QuanLyTonKho.php';</script>";
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Lỗi nhập kho: " . $e->getMessage() . "');</script>";
    }
}

// --- TÌM KIẾM & PHÂN TRANG ---
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = " WHERE 1=1";
if ($search != '') {
    $where .= " AND (sp.tenSanPham LIKE '%$search%' OR sp.sku LIKE '%$search%')";
}

// --- THỐNG KÊ KPI KHO ---
$kpi_tong_loai = $conn->query("SELECT COUNT(*) as c FROM bienthesanpham")->fetch_assoc()['c'];
$kpi_sap_het = $conn->query("SELECT COUNT(*) as c FROM bienthesanpham WHERE soLuongTonKho > 0 AND soLuongTonKho <= 15")->fetch_assoc()['c'];
$kpi_het_hang = $conn->query("SELECT COUNT(*) as c FROM bienthesanpham WHERE soLuongTonKho = 0")->fetch_assoc()['c'];

// --- LẤY DỮ LIỆU BẢNG ---
$sql_count = "SELECT COUNT(*) as c FROM bienthesanpham bt JOIN sanpham sp ON bt.maSanPham = sp.maSanPham $where";
$total_rows = $conn->query($sql_count)->fetch_assoc()['c'];
$total_pages = ceil($total_rows / $limit);

$sql_data = "
    SELECT sp.maSanPham, sp.sku, sp.tenSanPham, bt.maBienThe, bt.kichThuoc, bt.tenMau, bt.soLuongTonKho,
           (SELECT duongDanAnh FROM anhsanpham WHERE maSanPham = sp.maSanPham AND laAnhChinh = 1 LIMIT 1) as anhHienThi
    FROM bienthesanpham bt
    JOIN sanpham sp ON bt.maSanPham = sp.maSanPham
    $where 
    ORDER BY bt.soLuongTonKho ASC, sp.maSanPham DESC 
    LIMIT $limit OFFSET $offset
";
$result = $conn->query($sql_data);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Tồn kho - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  </head>
  <body>
    <div class="admin-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content" style="background-color: #f8fafc; height: 100vh; overflow-y: auto;">
        <?php include '../includes/header-admin.php'; ?>

        <div class="content-area" style="padding: 32px 40px; box-sizing: border-box;">
            
            <!-- <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px;">
              <div>
                <h2 style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Quản lý Tồn kho</h2>
                <p style="color: #64748b; margin: 0; font-size: 15px;">Theo dõi số lượng hàng hóa và tạo phiếu nhập kho</p>
              </div>            
            </div> -->

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">
              <div style="background: #eff6ff; padding: 24px; border-radius: 12px; border: 1px solid #dbeafe;">
                <div style="color: #2563eb; font-weight: 700; font-size: 13px; margin-bottom: 12px;">TỔNG MẶT HÀNG (PHÂN LOẠI)</div>
                <div style="font-size: 32px; font-weight: 800; color: #0f172a;"><?= $kpi_tong_loai ?></div>
              </div>
              <div style="background: #fff7ed; padding: 24px; border-radius: 12px; border: 1px solid #ffedd5;">
                <div style="color: #ea580c; font-weight: 700; font-size: 13px; margin-bottom: 12px;">SẮP HẾT HÀNG (DƯỚI 15)</div>
                <div style="font-size: 32px; font-weight: 800; color: #ea580c;"><?= $kpi_sap_het ?></div>
              </div>
              <div style="background: #fef2f2; padding: 24px; border-radius: 12px; border: 1px solid #fecaca;">
                <div style="color: #dc2626; font-weight: 700; font-size: 13px; margin-bottom: 12px;">ĐÃ HẾT HÀNG (CẦN NHẬP GẤP)</div>
                <div style="font-size: 32px; font-weight: 800; color: #ef4444;"><?= $kpi_het_hang ?></div>
              </div>
            </div>

            <form action="" method="GET" style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                <div style="position: relative; flex: 1; max-width: 400px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" style="position: absolute; left: 14px; top: 12px; width: 18px; pointer-events: none;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm tên sản phẩm, mã SKU..." style="width: 100%; padding: 11px 15px 11px 40px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 14px; outline: none;" />
                </div>
                <button type="submit" class="btn-add-user" style="padding: 11px 24px;">Tìm kiếm</button>
            </form>

            <div class="table-container">
              <table class="users-table">
                <thead>
                  <tr>
                    <th>MÃ SKU</th>
                    <th>SẢN PHẨM</th>
                    <th>PHÂN LOẠI</th>
                    <th style="text-align: center;">TỒN KHO</th>
                    <th style="text-align: center;">TRẠNG THÁI</th>
                    <th style="text-align: center;">THAO TÁC</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        $img = !empty($row['anhHienThi']) ? '../assets/images/'.$row['anhHienThi'] : '../assets/images/default.png';
                        if(strpos($img, '../assets/images/../') !== false) $img = str_replace('../assets/images/../', '../', $img);
                        
                        $qty = (int)$row['soLuongTonKho'];
                        $statusClass = 'badge-blue'; $statusText = 'Còn hàng';
                        if ($qty == 0) { $statusClass = 'badge-purple'; $statusText = 'Hết hàng'; } // Purple là đỏ bên CSS cũ của em
                        elseif ($qty <= 15) { $statusClass = 'badge-orange'; $statusText = 'Sắp hết'; }
                    ?>
                    <tr>
                      <td class="td-id"><?= htmlspecialchars($row['sku']) ?></td>
                      <td class="td-user">
                        <img src="<?= $img ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">
                        <span class="user-name"><?= htmlspecialchars($row['tenSanPham']) ?></span>
                      </td>
                      <td style="color: #475569; font-size: 14px;">
                         <?= htmlspecialchars($row['kichThuoc']) ?> / <?= htmlspecialchars($row['tenMau']) ?>
                      </td>
                      <td style="text-align: center;">
                        <strong style="font-size: 18px; color: <?= $qty == 0 ? '#ef4444' : '#0f172a' ?>;"><?= $qty ?></strong>
                      </td>
                      <td style="text-align: center;">
                        <span class="role-badge <?= $qty == 0 ? 'role-customer' : ($qty <= 15 ? 'role-staff' : 'role-admin') ?>"><?= $statusText ?></span>
                      </td>
                      <td class="td-actions" style="justify-content: center;">
                        <button class="btn-add-user" style="padding: 6px 12px; font-size: 12px;" 
                                onclick="openImportModal(<?= $row['maSanPham'] ?>, <?= $row['maBienThe'] ?>, '<?= htmlspecialchars(addslashes($row['tenSanPham'])) ?>', '<?= htmlspecialchars(addslashes($row['kichThuoc'])) ?> / <?= htmlspecialchars(addslashes($row['tenMau'])) ?>', <?= $qty ?>)">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            Nhập kho
                        </button>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8;">Không có dữ liệu tồn kho.</td></tr>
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

    <div id="importModal" class="profile-modal-overlay">
      <div class="profile-card" style="width: 450px; text-align: left;">
        <button class="close-card-btn" onclick="closeImportModal()">&times;</button>
        <div class="profile-card-header" style="height: 80px;"></div>
        <div class="profile-card-body" style="margin-top: -30px; padding: 0 24px 24px;">
            <div style="background: white; width: 60px; height: 60px; border-radius: 12px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            </div>
            <h3 style="font-size: 18px; color: #0f172a; margin-bottom: 4px;">Tạo Phiếu Nhập Kho</h3>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Sản phẩm: <strong id="modal_tenSP" style="color: #0f172a;"></strong> (<span id="modal_phanLoai"></span>)</p>

            <form action="" method="POST">
                <input type="hidden" name="action_nhap_kho" value="1">
                <input type="hidden" name="maSanPham" id="modal_maSP">
                <input type="hidden" name="maBienThe" id="modal_maBT">
                
                <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                    <div style="flex: 1; text-align: left;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">TỒN KHO HIỆN TẠI</label>
                        <input type="text" id="modal_tonKho" disabled style="width: 100%; padding: 10px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 700; color: #94a3b8; text-align: center;">
                    </div>
                    <div style="flex: 1; text-align: left;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #0ea5e9; margin-bottom: 6px;">SỐ LƯỢNG NHẬP (+)</label>
                        <input type="number" name="soLuongNhap" min="1" required style="width: 100%; padding: 10px; border: 1px solid #0ea5e9; border-radius: 8px; font-weight: 700; color: #0ea5e9; text-align: center; outline: none;">
                    </div>
                </div>

                <div style="text-align: left; margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">GIÁ NHẬP / 1 SẢN PHẨM (VND)</label>
                    <input type="text" name="giaNhap" placeholder="VD: 150000" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 14px; outline: none;">
                </div>

                <div style="text-align: left; margin-bottom: 24px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">GHI CHÚ PHIẾU NHẬP</label>
                    <textarea name="ghiChu" rows="2" placeholder="Tên nhà cung cấp, lô hàng..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 14px; outline: none; resize: vertical; box-sizing: border-box;"></textarea>
                </div>

                <button type="submit" style="width: 100%; padding: 12px; background: #ff9800; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer;">XÁC NHẬN NHẬP KHO</button>
            </form>
        </div>
      </div>
    </div>

    <script>
        function openImportModal(maSP, maBT, tenSP, phanLoai, tonKho) {
            document.getElementById('modal_maSP').value = maSP;
            document.getElementById('modal_maBT').value = maBT;
            document.getElementById('modal_tenSP').innerText = tenSP;
            document.getElementById('modal_phanLoai').innerText = phanLoai;
            document.getElementById('modal_tonKho').value = tonKho;
            
            document.getElementById('importModal').classList.add('show');
        }

        function closeImportModal() {
            document.getElementById('importModal').classList.remove('show');
        }

        // Bấm ra ngoài bóng mờ thì đóng Modal
        document.getElementById('importModal').addEventListener('click', function(e) {
            if (e.target === this) closeImportModal();
        });
    </script>
  </body>
</html>