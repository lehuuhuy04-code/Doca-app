<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['maVaiTro'])) {
    header("Location: ../Login.php"); // Sửa đường dẫn cho đúng vị trí file Login của em
    exit();
}

// Hàm kiểm tra quyền hạn (Trả về true / false)
function hasPermission($maChucNang, $quyenCanKiemTra) {
    global $conn;
    $maVaiTro = $_SESSION['maVaiTro'];
    
    // Nếu là Admin (maVaiTro = 1) thì auto có mọi quyền
    if ($maVaiTro == 1) {
        return true; 
    }

    $quyenColumn = "";
    switch ($quyenCanKiemTra) {
        case 'xem': $quyenColumn = 'quyenXem'; break;
        case 'them': $quyenColumn = 'quyenThem'; break;
        case 'sua': $quyenColumn = 'quyenSua'; break;
        case 'xoa': $quyenColumn = 'quyenXoa'; break;
        default: return false;
    }

    $sql = "SELECT $quyenColumn FROM phanquyen WHERE maVaiTro = $maVaiTro AND maChucNang = (SELECT maChucNang FROM chucnang WHERE maCode = '$maChucNang') LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row[$quyenColumn] == 1;
    }
    return false;
}

// Hàm chặn truy cập trang (Đá văng ra nếu không có quyền Xem)
function requirePermission($maChucNang) {
    if (!hasPermission($maChucNang, 'xem')) {
        die("<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>
                <h1 style='color: #ef4444;'>🚫 Truy cập bị từ chối</h1>
                <p>Tài khoản của bạn không có quyền xem trang này.</p>
                <button onclick='history.back()' style='padding: 10px 20px; background: #0f172a; color: white; border: none; border-radius: 8px; cursor: pointer;'>Quay lại</button>
             </div>");
    }
}
?>