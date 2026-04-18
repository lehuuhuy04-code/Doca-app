<?php
// 1. Gọi file kết nối
require_once 'connect.php';

// 2. Lấy ID sản phẩm từ thanh địa chỉ (URL)
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// 3. Xử lý khi người dùng bấm nút "Lưu thay đổi" (gửi form)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenSanPham = $_POST['tenSanPham'];
    $maDanhMuc  = $_POST['maDanhMuc'];
    $trangThai  = $_POST['trangThai'];
    $giaGoc     = $_POST['giaGoc'];
    
    // Câu lệnh cập nhật (Tạm thời chưa cập nhật Hình ảnh và Số lượng vì cần truy vấn bảng khác)
    $sql_update = "UPDATE sanpham SET 
                    tenSanPham = '$tenSanPham', 
                    maDanhMuc = '$maDanhMuc', 
                    trangThai = '$trangThai', 
                    giaGoc = '$giaGoc' 
                   WHERE maSanPham = $id";
    
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>
                alert('Cập nhật sản phẩm thành công!'); 
                window.location.href='QuanLySanPham.php';
              </script>";
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $conn->error . "');</script>";
    }
}

// 4. Lấy dữ liệu cũ của sản phẩm để điền vào Form
$sql_get = "SELECT * FROM sanpham WHERE maSanPham = $id";
$result_get = $conn->query($sql_get);
if ($result_get->num_rows > 0) {
    $sp = $result_get->fetch_assoc();
} else {
    die("Không tìm thấy sản phẩm!");
}

// 5. Lấy danh sách danh mục để đổ vào thẻ <select>
$sql_dm = "SELECT * FROM danhmucsanpham";
$result_dm = $conn->query($sql_dm);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa sản phẩm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="ChinhSuaSanPham.css" />
  </head>
  <body>
    <div class="overlay">
      <div class="drawer">
        <div class="drawer-header">
          <div class="header-content">
            <h2 class="drawer-title">Chỉnh sửa sản phẩm</h2>
            <div class="drawer-subtitle">
              <span><?= $sp['tenSanPham'] ?></span>
              <span class="badge"><?= $sp['sku'] ?></span>
            </div>
          </div>
          <a href="QuanLySanPham.php" class="close-btn" aria-label="Đóng" style="text-decoration: none;">
            <svg viewBox="0 0 24.02 28">
              <path d="M6.56556 7.19444L5.20444 8.55556L10.6489 14L5.20444 19.4444L6.56556 20.8056L12.01 15.3611L17.4544 20.8056L18.8156 19.4444L13.3711 14L18.8156 8.55556L17.4544 7.19444L12.01 12.6389L6.56556 7.19444Z" fill="#94A3B8"/>
            </svg>
          </a>
        </div>

        <form action="" method="POST">
            <div class="drawer-body">
            <div class="section">
                <div class="section-heading">
                <div class="section-icon">
                    <svg viewBox="0 0 18 22"><path d="M8.25 7.25H9.75V11.75H8.25V7.25ZM9 13.25C9.2125 13.25 9.39063 13.3219 9.53438 13.4656C9.67813 13.6094 9.75 13.7875 9.75 14C9.75 14.2125 9.67813 14.3906 9.53438 14.5344C9.39063 14.6781 9.2125 14.75 9 14.75C8.7875 14.75 8.60938 14.6781 8.46563 14.5344C8.32188 14.3906 8.25 14.2125 8.25 14C8.25 13.7875 8.32188 13.6094 8.46563 13.4656C8.60938 13.3219 8.7875 13.25 9 13.25ZM9 3.5C7.9625 3.5 6.9875 3.69687 6.075 4.09062C5.1625 4.48437 4.36875 5.01875 3.69375 5.69375C3.01875 6.36875 2.48437 7.1625 2.09062 8.075C1.69687 8.9875 1.5 9.9625 1.5 11C1.5 12.0375 1.69687 13.0125 2.09062 13.925C2.48437 14.8375 3.01875 15.6313 3.69375 16.3063C4.36875 16.9813 5.1625 17.5156 6.075 17.9094C6.9875 18.3031 7.9625 18.5 9 18.5C10.0375 18.5 11.0125 18.3031 11.925 17.9094C12.8375 17.5156 13.6313 16.9813 14.3063 16.3063C14.9813 15.6313 15.5156 14.8375 15.9094 13.925C16.3031 13.0125 16.5 12.0375 16.5 11C16.5 9.9625 16.3031 8.9875 15.9094 8.075C15.5156 7.1625 14.9813 6.36875 14.3063 5.69375C13.6313 5.01875 12.8375 4.48437 11.925 4.09062C11.0125 3.69687 10.0375 3.5 9 3.5ZM9 5C10.675 5 12.0938 5.58125 13.2563 6.74375C14.4188 7.90625 15 9.325 15 11C15 12.675 14.4188 14.0938 13.2563 15.2563C12.0938 16.4188 10.675 17 9 17C7.325 17 5.90625 16.4188 4.74375 15.2563C3.58125 14.0938 3 12.675 3 11C3 9.325 3.58125 7.90625 4.74375 6.74375C5.90625 5.58125 7.325 5 9 5Z" fill="#FF9800"/></svg>
                </div>
                <h3>THÔNG TIN CƠ BẢN</h3>
                </div>

                <div class="form-group">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="tenSanPham" class="form-input" value="<?= $sp['tenSanPham'] ?>" required />
                </div>

                <div class="form-row">
                <div class="form-group half-width">
                    <label class="form-label">Danh mục</label>
                    <div class="select-wrapper">
                    <select name="maDanhMuc" class="form-select">
                        <?php
                        if ($result_dm->num_rows > 0) {
                            while($row_dm = $result_dm->fetch_assoc()) {
                                $selected = ($sp['maDanhMuc'] == $row_dm['maDanhMuc']) ? 'selected' : '';
                                echo "<option value='" . $row_dm['maDanhMuc'] . "' $selected>" . $row_dm['tenDanhMuc'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <div class="select-arrow"><svg viewBox="0 0 21 21"><path d="M6.3 8.4L10.5 12.6L14.7 8.4" stroke="#6B7280" stroke-width="1.575" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg></div>
                    </div>
                </div>
                <div class="form-group half-width">
                    <label class="form-label">Trạng thái</label>
                    <div class="select-wrapper">
                    <select name="trangThai" class="form-select">
                        <option value="Còn hàng" <?= ($sp['trangThai'] == 'Còn hàng') ? 'selected' : '' ?>>Còn hàng</option>
                        <option value="Sắp hết" <?= ($sp['trangThai'] == 'Sắp hết') ? 'selected' : '' ?>>Sắp hết</option>
                        <option value="Hết hàng" <?= ($sp['trangThai'] == 'Hết hàng') ? 'selected' : '' ?>>Hết hàng</option>
                    </select>
                    <div class="select-arrow"><svg viewBox="0 0 21 21"><path d="M6.3 8.4L10.5 12.6L14.7 8.4" stroke="#6B7280" stroke-width="1.575" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg></div>
                    </div>
                </div>
                </div>
            </div>

            <div class="section">
                <div class="section-heading">
                <div class="section-icon">
                    <svg viewBox="0 0 18 22"><path d="M10.5 10.25C9.875 10.25 9.34375 10.4688 8.90625 10.9063C8.46875 11.3438 8.25 11.875 8.25 12.5C8.25 13.125 8.46875 13.6563 8.90625 14.0938C9.34375 14.5313 9.875 14.75 10.5 14.75C11.125 14.75 11.6563 14.5313 12.0938 14.0938C12.5313 13.6563 12.75 13.125 12.75 12.5C12.75 11.875 12.5313 11.3438 12.0938 10.9063C11.6563 10.4688 11.125 10.25 10.5 10.25ZM5.25 8C4.8375 8 4.48437 8.14688 4.19062 8.44063C3.89687 8.73438 3.75 9.0875 3.75 9.5V15.5C3.75 15.9125 3.89687 16.2656 4.19062 16.5594C4.48437 16.8531 4.8375 17 5.25 17H15.75C16.1625 17 16.5156 16.8531 16.8094 16.5594C17.1031 16.2656 17.25 15.9125 17.25 15.5V9.5C17.25 9.0875 17.1031 8.73438 16.8094 8.44063C16.5156 8.14688 16.1625 8 15.75 8H5.25ZM6.75 9.5H14.25C14.25 9.9125 14.3969 10.2656 14.6906 10.5594C14.9844 10.8531 15.3375 11 15.75 11V14C15.3375 14 14.9844 14.1469 14.6906 14.4406C14.3969 14.7344 14.25 15.0875 14.25 15.5H6.75C6.75 15.0875 6.60312 14.7344 6.30937 14.4406C6.01562 14.1469 5.6625 14 5.25 14V11C5.6625 11 6.01562 10.8531 6.30937 10.5594C6.60312 10.2656 6.75 9.9125 6.75 9.5ZM15 5H2.25C1.8375 5 1.48437 5.14687 1.19062 5.44063C0.896875 5.73438 0.75 6.0875 0.75 6.5V14.75H2.25V6.5H15V5Z" fill="#FF9800"/></svg>
                </div>
                <h3>GIÁ & TỒN KHO</h3>
                </div>

                <div class="form-group">
                <label class="form-label">Giá bán niêm yết (VNĐ)</label>
                <input type="number" name="giaGoc" class="form-input" value="<?= round($sp['giaGoc']) ?>" required />
                </div>

                <div class="form-row">
                <div class="form-group half-width">
                    <label class="form-label">Số lượng hiện có</label>
                    <input type="text" class="form-input" value="--" disabled style="background-color: #f1f5f9;" title="Chưa kết nối với bảng biến thể"/>
                </div>
                <div class="form-group half-width">
                    <label class="form-label">Ngưỡng cảnh báo</label>
                    <input type="text" class="form-input" value="--" disabled style="background-color: #f1f5f9;" />
                </div>
                </div>
            </div>

            <div class="section">
                <div class="section-heading">
                <div class="section-icon">
                    <svg viewBox="0 0 18 22"><path d="M3.75 4.25C3.3375 4.25 2.98437 4.39687 2.69062 4.69062C2.39687 4.98437 2.25 5.3375 2.25 5.75V16.25C2.25 16.6625 2.39687 17.0156 2.69062 17.3094C2.98437 17.6031 3.3375 17.75 3.75 17.75H14.25C14.6625 17.75 15.0156 17.6031 15.3094 17.3094C15.6031 17.0156 15.75 16.6625 15.75 16.25V5.75C15.75 5.3375 15.6031 4.98437 15.3094 4.69062C15.0156 4.39687 14.6625 4.25 14.25 4.25H3.75ZM3.75 5.75H14.25V16.25H3.75V5.75ZM4.5 7.25H13.5L10.6875 11L8.4375 8L6.75 10.25L4.5 7.25Z" fill="#FF9800"/></svg>
                </div>
                <h3>HÌNH ẢNH SẢN PHẨM</h3>
                </div>

                <div class="image-upload-area">
                <div class="image-preview">
                    <img src="/icon/Admin/QuanLySanPham/1.png" alt="Product Thumbnail" />
                    <div class="preview-overlay"><svg viewBox="0 0 24.02 28"><path d="..." fill="white"/></svg></div>
                </div>
                <div class="image-actions">
                    <button type="button" class="btn-action-outline"><svg viewBox="0 0 18 22" class="btn-icon"><path d="..." fill="black"/></svg>Cập nhật ảnh</button>
                    <button type="button" class="btn-action-text-red"><svg viewBox="0 0 18 22" class="btn-icon"><path d="..." fill="#EF4444"/></svg>Gỡ bỏ</button>
                    <p class="help-text">Định dạng PNG, JPG. Tối đa 2MB.</p>
                </div>
                </div>
            </div>
            </div>

            <div class="drawer-footer">
                <a href="QuanLySanPham.php" class="btn btn-secondary" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Hủy</a>
                
                <button type="submit" class="btn btn-primary" style="color: white;">Lưu thay đổi</button>
            </div>
        </form>
      </div>
    </div>
  </body>
</html>
<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa sản phẩm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="ChinhSuaSanPham.css" />
  </head>
  <body>
    <div class="overlay">
      <div class="drawer">
        <!-- Header -->
        <div class="drawer-header">
          <div class="header-content">
            <h2 class="drawer-title">Chỉnh sửa sản phẩm</h2>
            <div class="drawer-subtitle">
              <span>Vòng cổ chuông màu xanh S</span>
              <span class="badge">COL-BLU-02</span>
            </div>
          </div>
          <button class="close-btn" aria-label="Đóng">
            <svg viewBox="0 0 24.02 28">
              <path
                d="M6.56556 7.19444L5.20444 8.55556L10.6489 14L5.20444 19.4444L6.56556 20.8056L12.01 15.3611L17.4544 20.8056L18.8156 19.4444L13.3711 14L18.8156 8.55556L17.4544 7.19444L12.01 12.6389L6.56556 7.19444Z"
                fill="#94A3B8"
              />
            </svg>
          </button>
        </div>

        <div class="drawer-body">
          <!-- Section 1: Thông tin cơ bản -->
          <div class="section">
            <div class="section-heading">
              <div class="section-icon">
                <svg viewBox="0 0 18 22">
                  <path
                    d="M8.25 7.25H9.75V11.75H8.25V7.25ZM9 13.25C9.2125 13.25 9.39063 13.3219 9.53438 13.4656C9.67813 13.6094 9.75 13.7875 9.75 14C9.75 14.2125 9.67813 14.3906 9.53438 14.5344C9.39063 14.6781 9.2125 14.75 9 14.75C8.7875 14.75 8.60938 14.6781 8.46563 14.5344C8.32188 14.3906 8.25 14.2125 8.25 14C8.25 13.7875 8.32188 13.6094 8.46563 13.4656C8.60938 13.3219 8.7875 13.25 9 13.25ZM9 3.5C7.9625 3.5 6.9875 3.69687 6.075 4.09062C5.1625 4.48437 4.36875 5.01875 3.69375 5.69375C3.01875 6.36875 2.48437 7.1625 2.09062 8.075C1.69687 8.9875 1.5 9.9625 1.5 11C1.5 12.0375 1.69687 13.0125 2.09062 13.925C2.48437 14.8375 3.01875 15.6313 3.69375 16.3063C4.36875 16.9813 5.1625 17.5156 6.075 17.9094C6.9875 18.3031 7.9625 18.5 9 18.5C10.0375 18.5 11.0125 18.3031 11.925 17.9094C12.8375 17.5156 13.6313 16.9813 14.3063 16.3063C14.9813 15.6313 15.5156 14.8375 15.9094 13.925C16.3031 13.0125 16.5 12.0375 16.5 11C16.5 9.9625 16.3031 8.9875 15.9094 8.075C15.5156 7.1625 14.9813 6.36875 14.3063 5.69375C13.6313 5.01875 12.8375 4.48437 11.925 4.09062C11.0125 3.69687 10.0375 3.5 9 3.5ZM9 5C10.675 5 12.0938 5.58125 13.2563 6.74375C14.4188 7.90625 15 9.325 15 11C15 12.675 14.4188 14.0938 13.2563 15.2563C12.0938 16.4188 10.675 17 9 17C7.325 17 5.90625 16.4188 4.74375 15.2563C3.58125 14.0938 3 12.675 3 11C3 9.325 3.58125 7.90625 4.74375 6.74375C5.90625 5.58125 7.325 5 9 5Z"
                    fill="#FF9800"
                  />
                </svg>
              </div>
              <h3>THÔNG TIN CƠ BẢN</h3>
            </div>

            <div class="form-group">
              <label class="form-label">Tên sản phẩm</label>
              <input
                type="text"
                class="form-input"
                value="Vòng cổ chuông màu xanh S"
              />
            </div>

            <div class="form-row">
              <div class="form-group half-width">
                <label class="form-label">Danh mục</label>
                <div class="select-wrapper">
                  <select class="form-select">
                    <option>Phụ kiện</option>
                  </select>
                  <div class="select-arrow">
                    <svg viewBox="0 0 21 21">
                      <path
                        d="M6.3 8.4L10.5 12.6L14.7 8.4"
                        stroke="#6B7280"
                        stroke-width="1.575"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        fill="none"
                      />
                    </svg>
                  </div>
                </div>
              </div>
              <div class="form-group half-width">
                <label class="form-label">Trạng thái</label>
                <div class="select-wrapper">
                  <select class="form-select">
                    <option>Sắp hết</option>
                  </select>
                  <div class="select-arrow">
                    <svg viewBox="0 0 21 21">
                      <path
                        d="M6.3 8.4L10.5 12.6L14.7 8.4"
                        stroke="#6B7280"
                        stroke-width="1.575"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        fill="none"
                      />
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Section 2: Giá & Tồn kho -->
          <div class="section">
            <div class="section-heading">
              <div class="section-icon">
                <svg viewBox="0 0 18 22">
                  <path
                    d="M10.5 10.25C9.875 10.25 9.34375 10.4688 8.90625 10.9063C8.46875 11.3438 8.25 11.875 8.25 12.5C8.25 13.125 8.46875 13.6563 8.90625 14.0938C9.34375 14.5313 9.875 14.75 10.5 14.75C11.125 14.75 11.6563 14.5313 12.0938 14.0938C12.5313 13.6563 12.75 13.125 12.75 12.5C12.75 11.875 12.5313 11.3438 12.0938 10.9063C11.6563 10.4688 11.125 10.25 10.5 10.25ZM5.25 8C4.8375 8 4.48437 8.14688 4.19062 8.44063C3.89687 8.73438 3.75 9.0875 3.75 9.5V15.5C3.75 15.9125 3.89687 16.2656 4.19062 16.5594C4.48437 16.8531 4.8375 17 5.25 17H15.75C16.1625 17 16.5156 16.8531 16.8094 16.5594C17.1031 16.2656 17.25 15.9125 17.25 15.5V9.5C17.25 9.0875 17.1031 8.73438 16.8094 8.44063C16.5156 8.14688 16.1625 8 15.75 8H5.25ZM6.75 9.5H14.25C14.25 9.9125 14.3969 10.2656 14.6906 10.5594C14.9844 10.8531 15.3375 11 15.75 11V14C15.3375 14 14.9844 14.1469 14.6906 14.4406C14.3969 14.7344 14.25 15.0875 14.25 15.5H6.75C6.75 15.0875 6.60312 14.7344 6.30937 14.4406C6.01562 14.1469 5.6625 14 5.25 14V11C5.6625 11 6.01562 10.8531 6.30937 10.5594C6.60312 10.2656 6.75 9.9125 6.75 9.5ZM15 5H2.25C1.8375 5 1.48437 5.14687 1.19062 5.44063C0.896875 5.73438 0.75 6.0875 0.75 6.5V14.75H2.25V6.5H15V5Z"
                    fill="#FF9800"
                  />
                </svg>
              </div>
              <h3>GIÁ & TỒN KHO</h3>
            </div>

            <div class="form-group">
              <label class="form-label">Giá bán niêm yết (VNĐ)</label>
              <input type="text" class="form-input" value="85000" />
            </div>

            <div class="form-row">
              <div class="form-group half-width">
                <label class="form-label">Số lượng hiện có</label>
                <input type="text" class="form-input" value="3" />
              </div>
              <div class="form-group half-width">
                <label class="form-label">Ngưỡng cảnh báo</label>
                <input type="text" class="form-input" value="5" />
              </div>
            </div>
          </div>

          <!-- Section 3: Hình ảnh sản phẩm -->
          <div class="section">
            <div class="section-heading">
              <div class="section-icon">
                <svg viewBox="0 0 18 22">
                  <path
                    d="M3.75 4.25C3.3375 4.25 2.98437 4.39687 2.69062 4.69062C2.39687 4.98437 2.25 5.3375 2.25 5.75V16.25C2.25 16.6625 2.39687 17.0156 2.69062 17.3094C2.98437 17.6031 3.3375 17.75 3.75 17.75H14.25C14.6625 17.75 15.0156 17.6031 15.3094 17.3094C15.6031 17.0156 15.75 16.6625 15.75 16.25V5.75C15.75 5.3375 15.6031 4.98437 15.3094 4.69062C15.0156 4.39687 14.6625 4.25 14.25 4.25H3.75ZM3.75 5.75H14.25V16.25H3.75V5.75ZM4.5 7.25H13.5L10.6875 11L8.4375 8L6.75 10.25L4.5 7.25Z"
                    fill="#FF9800"
                  />
                </svg>
              </div>
              <h3>HÌNH ẢNH SẢN PHẨM</h3>
            </div>

            <div class="image-upload-area">
              <div class="image-preview">
                <img
                  src="https://images.unsplash.com/photo-1557674535-46bcc4ef6c1d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkb2clMjBjb2xsYXIlMjBibHVlJTIwcHJvZHVjdHxlbnwxfHx8fDE3NzAxMDU4NzR8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral"
                  alt="Product Thumbnail"
                />
                <div class="preview-overlay">
                  <svg viewBox="0 0 24.02 28">
                    <path
                      d="M12.01 10.1111C13.2253 10.1111 14.2583 10.5365 15.109 11.3872C15.9597 12.2378 16.385 13.2708 16.385 14.4861C16.385 15.7014 15.9597 16.7344 15.109 17.5851C14.2583 18.4358 13.2253 18.8611 12.01 18.8611C10.7947 18.8611 9.76174 18.4358 8.91104 17.5851C8.06035 16.7344 7.635 15.7014 7.635 14.4861C7.635 13.2708 8.06035 12.2378 8.91104 11.3872C9.76174 10.5365 10.7947 10.1111 12.01 10.1111ZM12.01 11.8611C11.2808 11.8611 10.661 12.1163 10.1506 12.6267C9.64021 13.1372 9.385 13.7569 9.385 14.4861C9.385 15.2153 9.64021 15.8351 10.1506 16.3455C10.661 16.8559 11.2808 17.1111 12.01 17.1111C12.7392 17.1111 13.359 16.8559 13.8694 16.3455C14.3798 15.8351 14.635 15.2153 14.635 14.4861C14.635 13.7569 14.3798 13.1372 13.8694 12.6267C13.359 12.1163 12.7392 11.8611 12.01 11.8611ZM12.01 7.19444C9.64426 7.19444 7.48917 7.85475 5.54472 9.17535C3.60028 10.4959 2.19056 12.2662 1.31556 14.4861C2.19056 16.706 3.60028 18.4763 5.54472 19.7969C7.48917 21.1175 9.64426 21.7778 12.01 21.7778C14.3757 21.7778 16.5308 21.1175 18.4753 19.7969C20.4197 18.4763 21.8294 16.706 22.7044 14.4861C21.8294 12.2662 20.4197 10.4959 18.4753 9.17535C16.5308 7.85475 14.3757 7.19444 12.01 7.19444ZM12.01 9.13889C13.841 9.13889 15.5222 9.62095 17.0534 10.5851C18.5847 11.5492 19.7554 12.8495 20.5656 14.4861C19.7554 16.1227 18.5847 17.423 17.0534 18.3872C15.5222 19.3513 13.841 19.8333 12.01 19.8333C10.179 19.8333 8.49785 19.3513 6.9666 18.3872C5.43535 17.423 4.26463 16.1227 3.45444 14.4861C4.26463 12.8495 5.43535 11.5492 6.9666 10.5851C8.49785 9.62095 10.179 9.13889 12.01 9.13889Z"
                      fill="white"
                    />
                  </svg>
                </div>
              </div>
              <div class="image-actions">
                <button class="btn-action-outline">
                  <svg viewBox="0 0 18 22" class="btn-icon">
                    <path
                      d="M8.25 8V14.1125L6.3 12.1625L5.25 13.25L9 17L12.75 13.25L11.7 12.1625L9.75 14.1125V8H8.25ZM4.5 5C4.0875 5 3.73437 5.14687 3.44062 5.44063C3.14687 5.73438 3 6.0875 3 6.5V8.75H4.5V6.5H13.5V8.75H15V6.5C15 6.0875 14.8531 5.73438 14.5594 5.44063C14.2656 5.14687 13.9125 5 13.5 5H4.5Z"
                      fill="black"
                    />
                  </svg>
                  Cập nhật ảnh
                </button>
                <button class="btn-action-text-red">
                  <svg viewBox="0 0 18 22" class="btn-icon">
                    <path
                      d="M5.25 4.25C4.8375 4.25 4.48437 4.39687 4.19062 4.69062C3.89687 4.98437 3.75 5.3375 3.75 5.75V15.5H3V17H6.75V17.75H11.25V17H15V15.5H14.25V5.75C14.25 5.3375 14.1031 4.98437 13.8094 4.69062C13.5156 4.39687 13.1625 4.25 12.75 4.25H5.25ZM12.75 15.5H5.25V5.75H12.75V15.5ZM6.75 7.25H8.25V14H6.75V7.25ZM9.75 7.25H11.25V14H9.75V7.25Z"
                      fill="#EF4444"
                    />
                  </svg>
                  Gỡ bỏ
                </button>
                <p class="help-text">Định dạng PNG, JPG. Tối đa 2MB.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="drawer-footer">
          <button class="btn btn-secondary">Hủy</button>
          <button class="btn btn-primary">
            <a
              href="QuanLySanPham.php"
              style="color: white; text-decoration: none"
              >Lưu thay đổi</a
            >
          </button>
        </div>
      </div>
    </div>
  </body>
</html>
