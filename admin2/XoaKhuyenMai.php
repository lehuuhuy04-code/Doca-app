<?php
// Gọi file kết nối cơ sở dữ liệu
require_once 'connect.php';

// Kiểm tra xem có ID khuyến mãi được truyền trên URL không
if (!isset($_GET['id'])) {
    echo "<script>alert('Không có mã ID khuyến mãi!'); window.location.href='QuanLiKhuyenMai.php';</script>";
    exit();
}

$maGiamGia = $conn->real_escape_string($_GET['id']);

// 1. LẤY THÔNG TIN KHUYẾN MÃI ĐỂ HIỂN THỊ LÊN BẢNG XÁC NHẬN
$sql_select = "SELECT * FROM magiamgia WHERE maGiamGia = '$maGiamGia'";
$result = $conn->query($sql_select);

if ($result && $result->num_rows > 0) {
    $km = $result->fetch_assoc();
} else {
    echo "<script>alert('Không tìm thấy chương trình khuyến mãi trong hệ thống!'); window.location.href='QuanLiKhuyenMai.php';</script>";
    exit();
}

// 2. XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT "XÓA KHUYẾN MÃI" VÀ ĐÃ TICK XÁC NHẬN
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['confirm_delete'])) {
        $sql_delete = "DELETE FROM magiamgia WHERE maGiamGia = '$maGiamGia'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "<script>
                    alert('Đã xóa chương trình khuyến mãi thành công!');
                    window.location.href = 'QuanLiKhuyenMai.php';
                  </script>";
            exit();
        } else {
            $error_msg = "Lỗi khi xóa khuyến mãi: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận xóa khuyến mãi</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Manrope', sans-serif;
            background-color: #1a1a1a; /* Nền tối mờ giống ảnh */
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        
        .delete-modal {
            background: #ffffff;
            width: 100%;
            max-width: 460px;
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            box-sizing: border-box;
        }

        .icon-container {
            width: 48px;
            height: 48px;
            background-color: #FEE2E2; /* Nền đỏ nhạt */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }

        .icon-container svg {
            width: 20px;
            height: 20px;
            fill: #EF4444; /* Màu đỏ icon */
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 16px 0;
        }

        .modal-desc {
            font-size: 14px;
            color: #4B5563;
            line-height: 1.5;
            margin-bottom: 24px;
            text-align: left;
        }

        .modal-desc strong {
            color: #111827;
        }

        .checkbox-container {
            background-color: #F8FAFC;
            border: 1px solid #F1F5F9;
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            text-align: left;
            cursor: pointer;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #EF4444;
            cursor: pointer;
        }

        .checkbox-container label {
            font-size: 14px;
            color: #475569;
            cursor: pointer;
            user-select: none;
            width: 100%;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            font-family: inherit;
        }

        .btn-cancel {
            background-color: white;
            color: #4B5563;
            border: 1px solid #D1D5DB;
        }

        .btn-cancel:hover {
            background-color: #F3F4F6;
        }

        .btn-delete {
            background-color: #DC2626; /* Màu đỏ đậm */
            color: white;
            border: 1px solid #DC2626;
        }

        .btn-delete:hover {
            background-color: #B91C1C;
        }
        
        .error-msg {
            color: #DC2626;
            font-size: 14px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <div class="delete-modal">
        <div class="icon-container">
            <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                <path d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"/>
            </svg>
        </div>

        <h2 class="modal-title">Xóa khuyến mãi</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="error-msg"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="modal-desc">
            Bạn sắp xóa chương trình "<strong><?php echo htmlspecialchars($km['tenChuongTrinh']); ?></strong>"<br>
            <span style="color: #6B7280; font-size: 13px; display: inline-block; margin-top: 4px;">
                (Mã Voucher: <strong><?php echo htmlspecialchars($km['maCode']); ?></strong>). Hành động này không thể hoàn tác.
            </span>
        </div>

        <form method="POST" action="">
            <label class="checkbox-container">
                <input type="checkbox" name="confirm_delete" required>
                <span>Tôi xác nhận muốn xóa chương trình này</span>
            </label>

            <div class="action-buttons">
                <a href="QuanLiKhuyenMai.php" class="btn btn-cancel">Hủy</a>
                <button type="submit" class="btn btn-delete">Xóa khuyến mãi</button>
            </div>
        </form>
    </div>

</body>
</html>