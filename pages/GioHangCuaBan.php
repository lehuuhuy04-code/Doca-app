<?php 
session_start();
require_once '../includes/db_connect.php'; 

if (!isset($_SESSION['maNguoiDung'])) {
    header("Location: ../Login.php");
    exit();
}

$idUser = $_SESSION['maNguoiDung'];

// 1. Lấy ID Giỏ hàng của User này (Nếu chưa có thì tạo mới)
$stmtGio = $pdo->prepare("SELECT maGioHang FROM giohang WHERE maNguoiDung = ?");
$stmtGio->execute([$idUser]);
$maGio = $stmtGio->fetchColumn();

if (!$maGio) {
    $pdo->prepare("INSERT INTO giohang(maNguoiDung) VALUES(?)")->execute([$idUser]);
    $maGio = $pdo->lastInsertId();
}

// 2. Kéo chi tiết giỏ hàng (Gộp cả Sản phẩm và Thú cưng)
// Lưu ý: Thầy dùng UNION để gộp 2 bảng lại. Cột ảnh thầy tạm để rỗng hoặc mốc tạm vì trong bảng em gửi chưa có.
$sql_cart = "
    SELECT c.maChiTietGio, c.soLuong, 
           s.tenSanPham AS ten, 
           COALESCE(s.giaKhuyenMai, s.giaGoc) AS giaBan, 
           'SẢN PHẨM' AS phanLoai
    FROM chitietgiohang c
    JOIN sanpham s ON c.maSanPham = s.maSanPham
    WHERE c.maGioHang = ?
    
    UNION ALL
    
    SELECT c.maChiTietGio, c.soLuong, 
           t.tenGiong AS ten, 
           COALESCE(t.giaGoc, t.giaCu) AS giaBan, 
           'THÚ CƯNG' AS phanLoai
    FROM chitietgiohang c
    JOIN thucung t ON c.maThuCung = t.maThuCung
    WHERE c.maGioHang = ?
";

$stmtCart = $pdo->prepare($sql_cart);
$stmtCart->execute([$maGio, $maGio]);
$cartItems = $stmtCart->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Giỏ hàng của bạn - DoCa";
$page_css = "../assets/css/GioHangCuaBan.css";  
?>
    <div class="page">
      <!-- Navbar (Global) -->
      <?php include '../includes/header.php'; ?> 
      <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
      <div class="content-container">
        <!-- Cart Section -->
        <section class="cart-section">
          <div class="cart-header">
            <h1 class="cart-title">Giỏ hàng của bạn</h1>
            <button class="btn-continue-shopping">
              <img src="../assets/icon/GioHangCuaBan/ClockCounterClockwise.svg" alt="" />
              Lịch sử đơn hàng
            </button>
          </div>

          <!-- Cart Table -->
          <div class="cart-table">
            <div class="table-header">
              <div><input type="checkbox" id="checkAll" class="item-checkbox"></div>
              <div>THÚ CƯNG / SẢN PHẨM / DỊCH VỤ</div>
              <div>ĐƠN GIÁ</div>
              <div>SỐ LƯỢNG</div>
              <div>THÀNH TIỀN</div>
              <div></div> </div>

            <?php if(empty($cartItems)): ?>
                <div style="padding: 40px; text-align: center; color: #94a3b8;">
                    <p>Giỏ hàng của bạn đang trống.</p>
                </div>
            <?php else: foreach($cartItems as $item): 
                $thanhTien = $item['giaBan'] * $item['soLuong'];
            ?>
            <div class="cart-item">
              <div>
                  <input type="checkbox" class="item-checkbox row-checkbox" 
                         data-price="<?= $thanhTien ?>" 
                         data-id="<?= $item['maChiTietGio'] ?>"
                         onchange="calculateTotal()">
              </div>
              
              <div class="col-product">
                <div class="user-avatar" style="width: 60px; height: 60px; border-radius: 8px; background: #eee;">
                  <img src="../assets/Icon/GioHangCuaBan/Day.png" style="width: 100%; height: 100%; object-fit: cover" />
                </div>
                <div class="product-info">
                  <span class="product-category" style="color: #ff9800; font-size: 10px; font-weight: 700;"><?= $item['phanLoai'] ?></span>
                  <h3 class="product-name" style="font-size: 14px; margin: 4px 0;"><?= htmlspecialchars($item['ten']) ?></h3>
                </div>
              </div>

              <div style="font-size: 14px; color: #475569;">
                  <?= number_format($item['giaBan'], 0, ',', '.') ?>đ
              </div>

              <div class="col-quantity">
                <div class="quantity-selector" style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 2px 6px;">
                  <button class="qty-btn" style="font-size: 14px;">-</button>
                  <input type="number" value="<?= $item['soLuong'] ?>" class="qty-input" style="width: 30px;" readonly />
                  <button class="qty-btn" style="font-size: 14px;">+</button>
                </div>
              </div>

              <div class="col-price">
                <span class="price" style="color: #ea580c; font-weight: 600;"><?= number_format($thanhTien, 0, ',', '.') ?>đ</span>
              </div>

              <div class="col-actions">
                <button class="btn-remove" title="Xóa sản phẩm">
                  <svg viewBox="0 0 24 24" width="20" height="20" stroke="#94a3b8" stroke-width="2" fill="none">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                  </svg>
                </button>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>

          <!-- Recommendations -->
          <div class="recommendations">
            <div class="recommendations-header">
              <img src="../assets/icon/GioHangCuaBan/Icon-1.svg" alt="" />
              <h2 class="recommendations-title">Gợi ý mua kèm tốt nhất</h2>
            </div>

            <div class="recommendations-grid">
              <!-- Product Card 1 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/Day.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Dây dắt cao cấp Leather</h4>
                <p class="product-card-price">250.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 2 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/BatAn.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Bát ăn inox chống trượt</h4>
                <p class="product-card-price">120.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 3 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/Khan.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Khăn tắm siêu thấm hút</h4>
                <p class="product-card-price">180.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>

              <!-- Product Card 4 -->
              <div class="product-card">
                <div
                  class="user-avatar"
                  style="
                    width: 178px;
                    height: 178px;
                    border-radius: 10%;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #eee;
                  "
                >
                  <img
                    src="../assets/Icon/GioHangCuaBan/ThucAn.png"
                    alt="Avatar"
                    style="width: 100%; height: 100%; object-fit: cover"
                  />
                </div>
                <h4 class="product-card-name">Xương gặm sạch răng</h4>
                <p class="product-card-price">85.000đ</p>
                <button class="btn-add-to-cart">Thêm ngay</button>
              </div>
            </div>
          </div>
        </section>

        <!-- Order Summary Sidebar -->
        <aside class="order-summary" id="summary-block">
          <h2 class="summary-title">Tóm tắt đơn hàng</h2>

          <div class="summary-row">
            <span class="summary-label">Đã chọn (<span id="count-selected">0</span> mặt hàng)</span>
            <span class="summary-value" id="sum-subtotal">0đ</span>
          </div>

          <div class="summary-row">
            <span class="summary-label">Phí vận chuyển</span>
            <span class="summary-value" id="sum-shipping">0đ</span>
          </div>

          <div class="summary-divider"></div>

          <div class="summary-total">
            <span class="total-label">Tổng cộng</span>
            <div class="total-amount">
              <span class="total-price" id="sum-total">0đ</span>
            </div>
          </div>

          <form method="POST" action="ThanhToanDonHang.php" id="checkout-form">
              <input type="hidden" name="selected_items" id="hidden_selected_items" value="">
              
              <button type="submit" class="btn-checkout" id="btn-checkout" disabled style="opacity: 0.5; cursor: not-allowed;">
                <svg viewBox="0 0 20 20" fill="none">
                  <path d="M16 10H4M4 10L8 6M4 10L8 14" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Tiếp tục thanh toán
              </button>
          </form>
        </aside>
      </div>
    </main>
    <?php include '../includes/footer.php'; ?>
    <script>
    // Xử lý nút Chọn tất cả
    const checkAll = document.getElementById('checkAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            rowCheckboxes.forEach(cb => {
                cb.checked = checkAll.checked;
            });
            calculateTotal();
        });
    }

    // Hàm tính toán tự động
    function calculateTotal() {
        let subTotal = 0;
        let count = 0;
        let selectedIds = [];

        // Quét qua các ô được tick
        rowCheckboxes.forEach(cb => {
            if (cb.checked) {
                subTotal += parseInt(cb.getAttribute('data-price'));
                selectedIds.push(cb.getAttribute('data-id'));
                count++;
            }
        });

        // Phí ship (giả lập nếu có mua hàng thì 30k)
        let shipping = (count > 0) ? 30000 : 0;
        let finalTotal = subTotal + shipping;

        // Định dạng tiền tệ
        const formatMoney = (num) => new Intl.NumberFormat('vi-VN').format(num) + 'đ';

        // Đổ dữ liệu ra DOM
        document.getElementById('count-selected').innerText = count;
        document.getElementById('sum-subtotal').innerText = formatMoney(subTotal);
        document.getElementById('sum-shipping').innerText = formatMoney(shipping);
        document.getElementById('sum-total').innerText = formatMoney(finalTotal);

        // Lưu danh sách ID để đẩy qua trang Thanh toán
        document.getElementById('hidden_selected_items').value = selectedIds.join(',');

        // Mở khóa/Khóa nút thanh toán
        const btnCheckout = document.getElementById('btn-checkout');
        if (count > 0) {
            btnCheckout.disabled = false;
            btnCheckout.style.opacity = "1";
            btnCheckout.style.cursor = "pointer";
        } else {
            btnCheckout.disabled = true;
            btnCheckout.style.opacity = "0.5";
            btnCheckout.style.cursor = "not-allowed";
        }

        // Bỏ check "Chọn tất cả" nếu có 1 ô bị bỏ check
        if (checkAll) {
            checkAll.checked = (count === rowCheckboxes.length && rowCheckboxes.length > 0);
        }
    }
</script>
  </body>
</html>
