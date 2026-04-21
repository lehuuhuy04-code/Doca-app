<?php
require_once 'connect.php';
require_once 'auth.php'; // 1. BỌC HỆ THỐNG PHÂN QUYỀN

// 2. YÊU CẦU QUYỀN XEM (Bảo vệ trang, đá văng người không có phận sự)
requirePermission('QL_PHANQUYEN');
// 1. XỬ LÝ LƯU PHÂN QUYỀN KHI ADMIN BẤM NÚT "LƯU"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_save_permissions'])) {
    $role_id_post = (int)$_POST['active_role_id'];
    $chucnang_ids = $_POST['chucnang_ids'] ?? []; 

    foreach ($chucnang_ids as $cn_id) {
        $cn_id = (int)$cn_id;
        $xem = isset($_POST['xem'][$cn_id]) ? 1 : 0;
        $them = isset($_POST['them'][$cn_id]) ? 1 : 0;
        $sua = isset($_POST['sua'][$cn_id]) ? 1 : 0;
        $xoa = isset($_POST['xoa'][$cn_id]) ? 1 : 0;

        // Cập nhật hoặc thêm mới quyền vào bảng phanquyen
        $sql_upsert = "INSERT INTO phanquyen (maVaiTro, maChucNang, quyenXem, quyenThem, quyenSua, quyenXoa)
                       VALUES ($role_id_post, $cn_id, $xem, $them, $sua, $xoa)
                       ON DUPLICATE KEY UPDATE 
                       quyenXem = $xem, quyenThem = $them, quyenSua = $sua, quyenXoa = $xoa";
        $conn->query($sql_upsert);
    }
    echo "<script>alert('Lưu phân quyền thành công!'); window.location.href='PhanQuyenNhanVien.php?role_id=$role_id_post';</script>";
    exit;
}

// 2. LẤY DANH SÁCH VAI TRÒ
$sql_roles = "SELECT * FROM vaitro ORDER BY maVaiTro ASC";
$result_roles = $conn->query($sql_roles);
$roles = [];
if($result_roles) {
    while ($r = $result_roles->fetch_assoc()) {
        $roles[] = $r;
    }
}

// Lấy ID vai trò đang chọn (Mặc định là cái đầu tiên)
$active_role_id = isset($_GET['role_id']) ? (int)$_GET['role_id'] : ($roles[0]['maVaiTro'] ?? 0);

// 3. LẤY CHỨC NĂNG & QUYỀN CỦA VAI TRÒ ĐANG CHỌN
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
    <title>DoCa - Phân quyền</title>
    <link rel="stylesheet" href="PhanQuyenNhanVien.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
          /* Cập nhật lại rbac-wrapper: Bật thanh cuộn dọc và cho chiếm hết chiều cao còn lại */
          .rbac-wrapper { 
              display: flex; 
              gap: 24px; 
              padding: 24px 40px; 
              flex: 1; 
              overflow-y: auto; 
          }
          
          /* Giữ cố định cột danh sách vai trò bên trái khi cuộn bảng bên phải (Tùy chọn cho đẹp) */
          .rbac-role-list { 
              width: 280px; 
              background: #fff; 
              border-radius: 12px; 
              border: 1px solid #e2e8f0; 
              height: fit-content; 
              box-shadow: 0 1px 3px rgba(0,0,0,0.05); 
              position: sticky; 
              top: 0; 
          }
          
          .rbac-role-header { padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a; font-size: 15px; border-radius: 12px 12px 0 0;}
          .rbac-role-item { display: block; padding: 14px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: #475569; font-weight: 500; transition: 0.2s; font-size: 14px; }
          .rbac-role-item:last-child { border-bottom: none; border-radius: 0 0 12px 12px; }
          .rbac-role-item:hover { background: #f8fafc; color: #ff9800; }
          .rbac-role-item.active { background: #f0f9ff; color: #ff9800; border-left: 4px solid #ff9800; font-weight: 700; }
          
          .rbac-matrix { flex: 1; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
          .rbac-matrix-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
          .rbac-table { width: 100%; border-collapse: collapse; }
          .rbac-table th { background: #f8fafc; padding: 14px 16px; text-align: center; color: #475569; font-size: 13px; font-weight: 700; border-bottom: 2px solid #e2e8f0; }
          .rbac-table th:first-child { text-align: left; }
          .rbac-table td { padding: 16px; border-bottom: 1px solid #f1f5f9; text-align: center; }
          .rbac-table td:first-child { text-align: left; font-weight: 600; color: #0f172a; font-size: 14px; }
          .rbac-desc { display: block; font-size: 12px; color: #64748b; font-weight: 400; margin-top: 4px; }
          
          .rbac-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #f59e0b; }
          .rbac-btn-save { background: #f59e0b; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; font-family: 'Inter', sans-serif; font-size: 14px;}
          .rbac-btn-save:hover { background: #d97706; }
        </style>
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <?php include '../includes/header-admin.php'; ?>

        <style>
          /* CSS riêng biệt chỉ áp dụng cho khối Phân quyền, không làm hỏng Header */
          .rbac-wrapper { display: flex; gap: 24px; padding: 24px 40px; }
          .rbac-role-list { width: 280px; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; height: fit-content; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
          .rbac-role-header { padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #0f172a; font-size: 15px; border-radius: 12px 12px 0 0;}
          .rbac-role-item { display: block; padding: 14px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: #475569; font-weight: 500; transition: 0.2s; font-size: 14px; }
          .rbac-role-item:last-child { border-bottom: none; border-radius: 0 0 12px 12px; }
          .rbac-role-item:hover { background: #f8fafc; color: #ff9800; }
          .rbac-role-item.active { background: #f0f9ff; color: #ff9800; border-left: 4px solid #ff9800; font-weight: 700; }
          
          .rbac-matrix { flex: 1; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
          .rbac-matrix-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
          .rbac-table { width: 100%; border-collapse: collapse; }
          .rbac-table th { background: #f8fafc; padding: 14px 16px; text-align: center; color: #475569; font-size: 13px; font-weight: 700; border-bottom: 2px solid #e2e8f0; }
          .rbac-table th:first-child { text-align: left; }
          .rbac-table td { padding: 16px; border-bottom: 1px solid #f1f5f9; text-align: center; }
          .rbac-table td:first-child { text-align: left; font-weight: 600; color: #0f172a; font-size: 14px; }
          .rbac-desc { display: block; font-size: 12px; color: #64748b; font-weight: 400; margin-top: 4px; }
          
          .rbac-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #f59e0b; }
          .rbac-btn-save { background: #f59e0b; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; font-family: 'Inter', sans-serif; font-size: 14px;}
          .rbac-btn-save:hover { background: #d97706; }
        </style>

        <div class="rbac-wrapper">
            <div class="rbac-role-list">
                <div class="rbac-role-header">CÁC CHỨC VỤ HỆ THỐNG</div>
                <?php foreach($roles as $r): ?>
                    <a href="?role_id=<?= $r['maVaiTro'] ?>" class="rbac-role-item <?= ($r['maVaiTro'] == $active_role_id) ? 'active' : '' ?>">
                        <?= htmlspecialchars($r['tenVaiTro']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="rbac-matrix">
                <?php 
                $active_role_name = "Chưa chọn";
                foreach($roles as $r) {
                    if($r['maVaiTro'] == $active_role_id) $active_role_name = $r['tenVaiTro'];
                }
                ?>
                
                <form action="" method="POST">
                    <input type="hidden" name="action_save_permissions" value="1">
                    <input type="hidden" name="active_role_id" value="<?= $active_role_id ?>">
                    
                    <div class="rbac-matrix-header">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">Thiết lập quyền: <span style="color: #ff9800;"><?= htmlspecialchars($active_role_name) ?></span></h3>
                            <p style="color: #64748b; font-size: 14px; margin: 6px 0 0 0;">Đánh dấu tích để cấp quyền thao tác trên hệ thống</p>
                        </div>
                        
                        <?php if (hasPermission('QL_PHANQUYEN', 'sua')): ?>
                        <button type="submit" class="rbac-btn-save">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            Lưu Phân Quyền
                        </button>
                        <?php endif; ?>

                    </div>

                    <table class="rbac-table">
                        <thead>
                            <tr>
                                <th>CHỨC NĂNG HỆ THỐNG</th>
                                <th>XEM</th>
                                <th>THÊM</th>
                                <th>SỬA</th>
                                <th>XÓA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Kiểm tra quyền sửa một lần để dùng cho các ô checkbox
                            $isReadOnly = !hasPermission('QL_PHANQUYEN', 'sua');
                            $disabledAttr = $isReadOnly ? 'disabled' : '';
                            ?>
                            
                            <?php if($result_permissions && $result_permissions->num_rows > 0): ?>
                                <?php while($p = $result_permissions->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="chucnang_ids[]" value="<?= $p['maChucNang'] ?>">
                                        <?= htmlspecialchars($p['tenChucNang']) ?>
                                        <span class="rbac-desc"><?= htmlspecialchars($p['moTa']) ?></span>
                                    </td>
                                    <td><input type="checkbox" class="rbac-checkbox" name="xem[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenXem'] ? 'checked' : '' ?> <?= $disabledAttr ?>></td>
                                    <td><input type="checkbox" class="rbac-checkbox" name="them[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenThem'] ? 'checked' : '' ?> <?= $disabledAttr ?>></td>
                                    <td><input type="checkbox" class="rbac-checkbox" name="sua[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenSua'] ? 'checked' : '' ?> <?= $disabledAttr ?>></td>
                                    <td><input type="checkbox" class="rbac-checkbox" name="xoa[<?= $p['maChucNang'] ?>]" value="1" <?= $p['quyenXoa'] ? 'checked' : '' ?> <?= $disabledAttr ?>></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="padding: 30px; text-align: center; color: #94a3b8;">Chưa có dữ liệu chức năng trong CSDL.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 24px; padding: 16px; background: #eff6ff; border-radius: 8px; border: 1px dashed #bfdbfe; display: flex; gap: 12px; align-items: flex-start;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" style="width: 24px; height: 24px; flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        <p style="margin: 0; color: #1e3a8a; font-size: 13px; line-height: 1.5;">
                            <strong>Lưu ý:</strong> Cần đánh dấu tích vào ô <b>"XEM"</b> thì nhân viên mới có thể thấy menu chức năng này trên Sidebar.
                        </p>
                    </div>
                </form>
            </div>
        </div>
      </main>
    </div>
  </body>
</html>
