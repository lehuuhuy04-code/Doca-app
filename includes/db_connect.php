<?php
$host = '127.0.0.1'; // Hoặc 'localhost'
$db   = 'doca';      // Tên database trong phpMyAdmin
$user = 'root';      // XAMPP mặc định user là root
$pass = '';          // XAMPP mặc định pass để trống
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Tạo ra biến $pdo kết nối thành công tới CSDL
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Lỗi kết nối CSDL (Hãy kiểm tra lại XAMPP): " . $e->getMessage());
}
?>