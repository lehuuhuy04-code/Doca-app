<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$trangCuaHang = ['CuaHangThuCung.php', 'CuaHangPhuKien.php', 'CuaHangThucAn.php', 'ChiTietThuCungCuaHang.php', 'ChiTietSanPham.php'];

if (isset($_SESSION['user_id']) || isset($_SESSION['maNguoiDung'])) {    
    include 'navbarLG.php';
} else {
    include 'navbarNLG.php';
}
?>