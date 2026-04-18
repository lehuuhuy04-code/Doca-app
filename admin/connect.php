<?php
$servername = "localhost";
$username = "root"; // Tài khoản mặc định của XAMPP
$password = "";     // Mật khẩu mặc định của XAMPP là rỗng
$dbname = "doca";   // Tên database của bạn theo file SQL

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
  die("Kết nối database thất bại: " . $conn->connect_error);
}

// Set charset để không bị lỗi font tiếng Việt khi in ra web
$conn->set_charset("utf8mb4");
?>