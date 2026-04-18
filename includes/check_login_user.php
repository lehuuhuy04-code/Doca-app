<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['maNguoiDung']) || empty($_SESSION['maNguoiDung'])) {
    
    $current_url = $_SERVER['REQUEST_URI'];
    
    
    header("Location: ../Login.php?redirect=" . urlencode($current_url));
    exit();
}
?>