<?php
session_start();
// Xóa toàn bộ dữ liệu Session
session_unset();
session_destroy();

// Đá người dùng về trang chủ
header("Location: index.php");
exit();
?>