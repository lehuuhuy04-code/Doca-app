<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$currentPage = basename($_SERVER['PHP_SELF']);
$trangCuaHang = ['CuaHangThuCung.php', 'CuaHangPhuKien.php', 'CuaHangDichVu.php'];

if (isset($_SESSION['user_id'])) {    
    include 'navbarLG-index.php';
} else {
    include 'navbarNLG-index.php';
}
?>