<?php
require_once 'connect.php';

// 1. XỬ LÝ LƯU PHÂN QUYỀN KHI ADMIN BẤM NÚT "LƯU"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_save_permissions'])) {
    $role_id_post = (int)$_POST['active_role_id'];
    $chucnang_ids = $_POST['chucnang_ids'] ?? []; // Mảng chứa tất cả ID chức năng

    foreach ($chucnang_ids as $cn_id) {
        $cn_id = (int)$cn_id;
        // Bắt giá trị tick (Nếu có tick thì mảng $_POST sẽ có key đó, ngược lại là 0)
        $xem = isset($_POST['xem'][$cn_id]) ? 1 : 0;
        $them = isset($_POST['them'][$cn_id]) ? 1 : 0;
        $sua = isset($_POST['sua'][$cn_id]) ? 1 : 0;
        $xoa = isset($_POST['xoa'][$cn_id]) ? 1 : 0;

        // Câu lệnh "Thêm mới nếu chưa có, Cập nhật nếu đã có"
        $sql_upsert = "INSERT INTO phanquyen (maVaiTro, maChucNang, quyenXem, quyenThem, quyenSua, quyenXoa)
                       VALUES ($role_id_post, $cn_id, $xem, $them, $sua, $xoa)
                       ON DUPLICATE KEY UPDATE 
                       quyenXem = $xem, quyenThem = $them, quyenSua = $sua, quyenXoa = $xoa";
        $conn->query($sql_upsert);
    }
    echo "<script>alert('Lưu phân quyền thành công!'); window.location.href='PhanQuyenNhanVien.php?role_id=$role_id_post';</script>";
    exit;
}

// 2. LẤY DANH SÁCH VAI TRÒ ĐỂ HIỂN THỊ CỘT BÊN TRÁI
$sql_roles = "SELECT * FROM vaitro ORDER BY maVaiTro ASC";
$result_roles = $conn->query($sql_roles);
$roles = [];
while ($r = $result_roles->fetch_assoc()) {
    $roles[] = $r;
}

// Xác định vai trò đang được chọn (Mặc định là vai trò đầu tiên nếu không có trên URL)
$active_role_id = isset($_GET['role_id']) ? (int)$_GET['role_id'] : ($roles[0]['maVaiTro'] ?? 0);

// 3. LẤY DANH SÁCH CHỨC NĂNG KÈM THEO QUYỀN CỦA VAI TRÒ ĐANG CHỌN (LEFT JOIN)
$sql_permissions = "
    SELECT c.*, 
           IFNULL(p.quyenXem, 0) as quyenXem, 
           IFNULL(p.quyenThem, 0) as quyenThem, 
           IFNULL(p.quyenSua, 0) as quyenSua, 
           IFNULL(p.quyenXoa, 0) as quyenXoa 
    FROM chucnang c
    LEFT JOIN phanquyen p ON c.maChucNang = p.maChucNang AND p.maVaiTro = $active_role_id
    ORDER BY c.maChucNang ASC
";
$result_permissions = $conn->query($sql_permissions);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Phân quyền Nhân viên</title>
    <link rel="stylesheet\" href="PhanQuyenNhanVien.css\" />
    <link rel="preconnect\" href="https://fonts.googleapis.com\" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap\" rel=\"stylesheet\" />
    <style>
      body { font-family: 'Inter', sans-serif; background-color: #f8fafc; margin: 0; }
      .rbac-container { display: flex; gap: 24px; padding: 24px 40px; }
      
      /* Cột Danh sách chức vụ bên trái */
      .role-list { width: 280px; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; height: fit-content; }
      .role-list-header { padding: 16px 20px; background: #f1f5f9; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a; }
      .role-item { display: block; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: #475569; font-weight: 500; transition: 0.2s; }
      .role-item:hover { background: #f8fafc; color: #0ea5e9; }
      .role-item.active { background: #f0f9ff; color: #0ea5e9; border-left: 4px solid #0ea5e9; font-weight: 700; }
      
      /* Cột Ma trận phân quyền bên phải */
      .permission-matrix { flex: 1; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; }
      .matrix-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
      .matrix-title { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0; }
      
      .perm-table { width: 100%; border-collapse: collapse; }
      .perm-table th { background: #f8fafc; padding: 14px 16px; text-align: center; color: #475569; font-size: 13px; font-weight: 700; border-bottom: 2px solid #e2e8f0; }
      .perm-table th:first-child { text-align: left; }
      .perm-table td { padding: 16px; border-bottom: 1px solid #f1f5f9; text-align: center; }
      .perm-table td:first-child { text-align: left; font-weight: 600; color: #334155; font-size: 14px; }
      .perm-desc { display: block; font-size: 12px; color: #64748b; font-weight: 400; margin-top: 4px; }
      
      /* Checkbox Custom */
      .checkbox-custom { width: 20px; height: 20px; cursor: pointer; accent-color: #f59e0b; }
      
      .btn-save { background: #f59e0b; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; }
      .btn-save:hover { background: #d97706; }
    </style>
  </head>
  <body>
    <div class="app-container\">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content\">
        <header class="header\" style="padding: 20px 40px; background: white; border-bottom: 1px solid #e2e8f0;">
          <h2 class="page-title\" style="margin:0; font-size: 24px; font-weight: 800; color: #0f172a;">Phân Quyền Nhân Sự</h2>
        </header>

        <div class="rbac-container">
            <div class="role-list">
                <div class="role-list-header">CÁC CHỨC VỤ HỆ THỐNG</div>
                <?php foreach($roles as $r): ?>
                    <a href="?role_id=<?= $r['maVaiTro'] ?>" class="role-item <?= ($r['maVaiTro'] == $active_role_id) ? 'active' : '' ?>">
                        <?= htmlspecialchars($r['tenVaiTro']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="permission-matrix">
                <?php 
                // Lấy tên vai trò đang chọn để in ra tiêu đề
                $active_role_name = "Chưa chọn";
                foreach($roles as $r) {
                    if($r['maVaiTro'] == $active_role_id) $active_role_name = $r['tenVaiTro'];
                }
                ?>
                
                <form action="" method="POST">
                    <input type="hidden" name="action_save_permissions" value="1">
                    <input type="hidden" name="active_role_id" value="<?= $active_role_id ?>">
                    
                    <div class="matrix-header">
                        <div>
                            <h3 class="matrix-title">Thiết lập quyền: <span style="color: #0ea5e9;"><?= htmlspecialchars($active_role_name) ?></span></h3>
                            <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Tích chọn các chức năng mà chức vụ này được phép thao tác</p>
                        </div>
                        <button type="submit" class="btn-save">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 6px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            Lưu Phân Quyền
                        </button>
                    </div>

                    <table class="perm-table">
                        <thead>
                            <tr>
                                <th>CHỨC NĂNG HỆ THỐNG</th>
                                <th>XEM (Truy cập)</th>
                                <th>THÊM MỚI</th>
                                <th>CHỈNH SỬA</th>
                                <th>XÓA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result_permissions && $result_permissions->num_rows > 0): ?>
                                <?php while($p = $result_permissions->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="chucnang_ids[]" value="<?= $p['maChucNang'] ?>">
                                        <?= htmlspecialchars($p['tenChucNang']) ?>
                                        <span class="perm-desc"><?= htmlspecialchars($p['moTa']) ?></span>
                                    </td>
                                    <td><input type="checkbox" class="checkbox-custom" name="xem[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenXem'] ? 'checked' : '' ?>></td>
                                    <td><input type="checkbox" class="checkbox-custom" name="them[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenThem'] ? 'checked' : '' ?>></td>
                                    <td><input type="checkbox" class="checkbox-custom" name="sua[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenSua'] ? 'checked' : '' ?>></td>
                                    <td><input type="checkbox" class="checkbox-custom" name="xoa[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenXoa'] ? 'checked' : '' ?>></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 24px; padding: 16px; background: #eff6ff; border-radius: 8px; border: 1px dashed #bfdbfe; display: flex; gap: 12px; align-items: flex-start;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" style="width: 24px; height: 24px; flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        <p style="margin: 0; color: #1e3a8a; font-size: 13px; line-height: 1.5;">
                            <strong>Lưu ý quan trọng:</strong> Nếu không cấp quyền "XEM", nhân viên sẽ không thể nhìn thấy chức năng đó trên Menu (Sidebar). Để áp dụng thay đổi, người dùng thuộc chức vụ này cần phải đăng xuất và đăng nhập lại.
                        </p>
                    </div>
                </form>
            </div>
        </div>
      </main>
    </div>
  </body>
</html>