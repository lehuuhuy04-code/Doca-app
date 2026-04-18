<?php
require_once 'connect.php';

// 1. LẤY THÔNG TIN NGƯỜI DÙNG ĐỂ HIỂN THỊ
$maNguoiDung = isset($_GET['id']) ? $_GET['id'] : '';
$hoVaTen = "Người dùng không xác định";

if ($maNguoiDung != '') {
    $sql_get = "SELECT hoVaTen FROM nguoidung WHERE maNguoiDungCode = '$maNguoiDung'";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hoVaTen = $row['hoVaTen'];
    } else {
        echo "<script>alert('Không tìm thấy người dùng!'); window.location.href = 'QuanLyNguoiDung&TaiKhoan.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã người dùng không hợp lệ!'); window.location.href = 'QuanLyNguoiDung&TaiKhoan.php';</script>";
    exit;
}

// 2. XỬ LÝ KHI BẤM NÚT "XÓA TÀI KHOẢN" (SUBMIT FORM)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kiểm tra xem người dùng đã tích vào ô xác nhận chưa
    if (!isset($_POST['xacNhanXoa'])) {
        echo "<script>alert('Vui lòng tích vào ô xác nhận trước khi xóa!');</script>";
    } else {
        $id_delete = $_POST['maNguoiDungCode'];
        $sql_delete = "DELETE FROM nguoidung WHERE maNguoiDungCode = '$id_delete'";
        
        if ($conn->query($sql_delete) === TRUE) {
            echo "<script>alert('Xóa tài khoản thành công!'); window.location.href = 'QuanLyNguoiDung&TaiKhoan.php';</script>";
            exit;
        } else {
            echo "<script>alert('Lỗi khi xóa: " . $conn->error . "');</script>";
        }
    }
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xóa tài khoản</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="XoaSanPham.css" /> 
  </head>
  <body>
    <div class="overlay">
      <div class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="icon-circle">
              <svg viewBox="0 0 24.02 28" class="delete-icon">
                <path
                  d="M9.48222 9.625L12.01 12.1528L14.5378 9.625L15.8989 10.9861L13.3711 13.5139L15.8989 16.0417L14.5378 17.4028L12.01 14.875L9.48222 17.4028L8.12111 16.0417L10.6489 13.5139L8.12111 10.9861L9.48222 9.625ZM7.14889 5.25C6.61417 5.25 6.15641 5.44039 5.77562 5.82118C5.39484 6.20197 5.20444 6.65972 5.20444 7.19444V19.8333H4.23222V21.7778H9.09333V22.75H14.9267V21.7778H19.7878V19.8333H18.8156V7.19444C18.8156 6.65972 18.6252 6.20197 18.2444 5.82118C17.8636 5.44039 17.4058 5.25 16.8711 5.25H7.14889ZM16.8711 19.8333H7.14889V7.19444H16.8711V19.8333Z"
                  fill="#DC2626"
                />
              </svg>
            </div>
            <h2 class="modal-title">Xóa tài khoản</h2>
          </div>

          <form action="XoaNguoiDung.php?id=<?php echo $maNguoiDung; ?>" method="POST">
            <input type="hidden" name="maNguoiDungCode" value="<?php echo htmlspecialchars($maNguoiDung); ?>">
            
            <div class="modal-body">
              <div class="modal-description">
                <p>
                  Bạn sắp xóa tài khoản người dùng
                  <span class="highlight">"<?php echo htmlspecialchars($hoVaTen); ?>"</span>
                </p>
                <p>(ID: <?php echo htmlspecialchars($maNguoiDung); ?>). Hành động này không thể hoàn tác.</p>
              </div>

              <label class="confirmation-box" style="cursor: pointer;">
                <input type="checkbox" name="xacNhanXoa" class="custom-checkbox-input" />
                <div class="custom-checkbox-display"></div>
                <span class="label-text">Tôi xác nhận muốn xóa tài khoản này</span>
              </label>
            </div>

            <div class="modal-actions" style="margin-top: 20px;">
              <a href="QuanLyNguoiDung&TaiKhoan.php" class="btn btn-cancel" style="text-decoration: none; display: inline-block; text-align: center;">Hủy</a>
              <button type="submit" class="btn btn-delete">Xóa tài khoản</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </body>
</html>