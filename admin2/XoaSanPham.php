<?php
require_once 'connect.php';

// 1. LẤY THÔNG TIN SẢN PHẨM ĐỂ HIỂN THỊ LÊN THÔNG BÁO XÓA
$maSanPham = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tenSanPham = "Sản phẩm không xác định";
$skuSanPham = "N/A";

if ($maSanPham > 0) {
    // Lấy tên và SKU sản phẩm từ DB
    $sql_get = "SELECT tenSanPham, sku FROM sanpham WHERE maSanPham = $maSanPham";
    $result = $conn->query($sql_get);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $tenSanPham = $row['tenSanPham'];
        $skuSanPham = $row['sku'];
    } else {
        echo "<script>alert('Không tìm thấy sản phẩm!'); window.location.href = 'QuanLySanPham.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Mã sản phẩm không hợp lệ!'); window.location.href = 'QuanLySanPham.php';</script>";
    exit;
}

// 2. XỬ LÝ KHI BẤM NÚT "XÓA SẢN PHẨM"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kiểm tra xem đã check vào ô xác nhận chưa
    if (!isset($_POST['xacNhanXoa'])) {
        echo "<script>alert('Vui lòng tích vào ô xác nhận trước khi xóa!');</script>";
    } else {
        $id_delete = (int)$_POST['maSanPham'];
        
        // BƯỚC QUAN TRỌNG: Cần xóa dữ liệu ở các bảng phụ (như bảng ảnh) trước để tránh lỗi khóa ngoại
        $conn->query("DELETE FROM anhsanpham WHERE maSanPham = $id_delete");
        
        // Cuối cùng mới xóa sản phẩm ở bảng chính
        $sql_delete = "DELETE FROM sanpham WHERE maSanPham = $id_delete";
        
        if ($conn->query($sql_delete) === TRUE) {
            echo "<script>alert('Đã xóa sản phẩm thành công!'); window.location.href = 'QuanLySanPham.php';</script>";
            exit;
        } else {
            echo "<script>alert('Lỗi: Không thể xóa sản phẩm này (Sản phẩm có thể đang nằm trong giỏ hàng hoặc hóa đơn của khách).');</script>";
        }
    }
}
?>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xóa sản phẩm - DoCa</title>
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
            <h2 class="modal-title">Xóa sản phẩm</h2>
          </div>

          <form action="XoaSanPham.php?id=<?php echo $maSanPham; ?>" method="POST">
            <input type="hidden" name="maSanPham" value="<?php echo $maSanPham; ?>">

            <div class="modal-body">
              <div class="modal-description">
                <p>
                  Bạn sắp xóa sản phẩm
                  <span class="highlight">"<?php echo htmlspecialchars($tenSanPham); ?>"</span>
                </p>
                <p>(SKU: <?php echo htmlspecialchars($skuSanPham); ?>). Hành động này không thể hoàn tác.</p>
              </div>

              <label class="confirmation-box" style="cursor: pointer;">
                <input type="checkbox" name="xacNhanXoa" class="custom-checkbox-input" />
                <div class="custom-checkbox-display"></div>
                <span class="label-text">Tôi xác nhận muốn xóa sản phẩm này</span>
              </label>
            </div>

            <div class="modal-actions" style="margin-top: 20px;">
              <a href="QuanLySanPham.php" class="btn btn-cancel" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Hủy</a>
              <button type="submit" class="btn btn-delete">Xóa sản phẩm</button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </body>
</html>