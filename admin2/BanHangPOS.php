<?php
require_once 'connect.php'; 

// Xử lý API Thanh toán (Nhận dữ liệu từ Javascript gửi lên để lưu vào CSDL)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['action']) && $input['action'] == 'checkout') {
        $cart = $input['cart'];
        $phone = $conn->real_escape_string($input['phone']);
        $method = $conn->real_escape_string($input['method']);
        $tongTien = 0;
        
        foreach($cart as $item) {
            $tongTien += floatval($item['price']) * intval($item['qty']);
        }
        
        $maDonCode = "POS-" . date('YmdHis');
        $maHoaDonCode = "INV-" . date('YmdHis');
        $date = date('d/m/Y H:i');
        $name = "Khách mua tại quầy";
        
        // Tạo Đơn hàng (Lưu vào bảng donhang)
        $sql_donhang = "INSERT INTO donhang (maDonCode, tongTien, phuongThucThanhToan, trangThaiThanhToan, trangThaiDonHang, tenNguoiNhan, sdtNhan) 
                        VALUES ('$maDonCode', $tongTien, '$method', 'Đã TT', 'Hoàn thành', '$name', '$phone')";
        $conn->query($sql_donhang);
        $maDonHang = $conn->insert_id;
        
        // Tạo Chi tiết Đơn hàng (Lưu các món ăn vào bảng chitietdonhang)
        foreach($cart as $item) {
            $qty = (int)$item['qty'];
            $price = (float)$item['price'];
            $id = (int)$item['id'];
            if($item['type'] == 'product') {
                $conn->query("INSERT INTO chitietdonhang (maDonHang, maSanPham, soLuong, donGia) VALUES ($maDonHang, $id, $qty, $price)");
            }
        }
        
        // Tạo Hóa đơn (Lưu vào bảng hoadon để trang Quản lý Hóa đơn đọc được)
        $sql_hoadon = "INSERT INTO hoadon (maHoaDonCode, maDonHang, tenKhachHang, soDienThoai, tongTien, phuongThucThanhToan, trangThaiThanhToan, trangThaiHoaDon) 
                       VALUES ('$maHoaDonCode', $maDonHang, '$name', '$phone', $tongTien, '$method', 'Đã TT', 'Hoàn thành')";
        $conn->query($sql_hoadon);
        
        echo json_encode(['success' => true, 'code' => $maHoaDonCode, 'name' => $name, 'total' => number_format($tongTien, 0, ',', '.') . 'đ', 'date' => $date]);
        exit;
    }
}

// Lấy dữ liệu Sản phẩm và Dịch vụ (Đổ từ CSDL ra Javascript để chọn nhanh)
$sql_sp = "SELECT maSanPham as id, tenSanPham as name, COALESCE(giaKhuyenMai, giaGoc) as price, 'product' as type, maDanhMuc as category_id, 
          (SELECT duongDanAnh FROM anhsanpham WHERE maSanPham = sanpham.maSanPham AND laAnhChinh = 1 LIMIT 1) as image 
          FROM sanpham WHERE trangThai != 'Hết hàng'";
$stmt_sp = $conn->query($sql_sp);
$products = [];
if ($stmt_sp && $stmt_sp->num_rows > 0) {
    while($row = $stmt_sp->fetch_assoc()) { $products[] = $row; }
}

$sql_dv = "SELECT maDichVu as id, tenDichVu as name, giaNiemYet as price, 'service' as type, 0 as category_id, hinhAnh as image 
          FROM dichvu WHERE trangThai = 1";
$stmt_dv = $conn->query($sql_dv);
$services = [];
if ($stmt_dv && $stmt_dv->num_rows > 0) {
    while($row = $stmt_dv->fetch_assoc()) { $services[] = $row; }
}

$all_items = array_merge($products, $services);
$items_json = json_encode($all_items);
?>

<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bán hàng tại quầy (POS) - DoCa Admin</title>
    <link rel="stylesheet" href="QuanLyNguoiDung&TaiKhoan.css" /> 
    <link rel="stylesheet" href="BanHangPOS.css" /> 
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  </head>
  <body>
    <div class="admin-container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="main-content" style="background-color: #f8fafc; display: flex; flex-direction: column; height: 100vh; overflow: hidden;">
        <?php include '../includes/header-admin.php'; ?>

        <div class="content-area pos-workspace">
            
            <div class="pos-left">
                <div class="pos-header-actions">
                    <div class="search-bar">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input type="text" id="searchInput" placeholder="Tìm tên sản phẩm, dịch vụ hoặc quét mã vạch..." onkeyup="filterItems()">
                    </div>
                    <div class="pos-tabs">
                        <button class="pos-tab active" onclick="filterCategory('all', this)">Tất cả</button>
                        <button class="pos-tab" onclick="filterCategory('product', this)">Sản phẩm</button>
                        <button class="pos-tab" onclick="filterCategory('service', this)">Dịch vụ (Spa/Khám)</button>
                    </div>
                </div>

                <div class="pos-items-grid" id="itemsGrid"></div>
            </div>

            <div class="pos-right">
                <div class="cart-header">
                    <h2>Đơn hàng mới tại quầy</h2>
                </div>

                <div class="customer-select">
                    <input type="text" id="customerPhone" placeholder="Tìm SĐT khách hàng (Bỏ qua nếu khách lẻ)">
                </div>

                <div class="cart-items-list" id="cartList">
                    <div class="empty-cart" id="emptyCart">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <p>Chưa có sản phẩm nào</p>
                    </div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span class="summary-label">Tổng tiền hàng</span>
                        <strong id="subTotal">0đ</strong>
                    </div>
                    <div class="summary-row total-row">
                        <span class="summary-label">KHÁCH CẦN TRẢ</span>
                        <strong id="grandTotal" class="grand-total-value">0đ</strong>
                    </div>
                    
                    <div class="payment-methods">
                        <label class="pay-method active"><input type="radio" name="pay" value="Tiền mặt" checked> Tiền mặt</label>
                        <label class="pay-method"><input type="radio" name="pay" value="Chuyển khoản"> Chuyển khoản</label>
                        <label class="pay-method"><input type="radio" name="pay" value="Quẹt thẻ"> Quẹt thẻ</label>
                    </div>

                    <button class="btn-checkout" onclick="processCheckout()">
                        THANH TOÁN & IN HÓA ĐƠN
                    </button>
                </div>
            </div>

        </div>
      </main>
    </div>

    <script>
        const allItems = <?= $items_json ?>;
        let currentFilter = 'all';
        let cart = [];

        // Định dạng tiền tệ (Thêm dấu chấm vào số tiền)
        const formatMoney = (amount) => {
            return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
        }

        // Render Lưới Sản Phẩm (Tạo thẻ HTML cho từng sản phẩm)
        function renderItems(items) {
            const grid = document.getElementById('itemsGrid');
            grid.innerHTML = '';

            items.forEach((item, index) => {
                let imgSrc = item.image ? '../assets/images/' + item.image : '../assets/images/default.png';
                if(imgSrc.includes('../assets/images/../')) imgSrc = imgSrc.replace('../assets/images/../', '../');

                const card = document.createElement('div');
                card.className = 'item-card';
                card.onclick = () => addToCart(item);

                card.innerHTML = `
                    <div class="item-img">
                        <img src="${imgSrc}" alt="${item.name}">
                        <span class="item-badge ${item.type === 'service' ? 'bg-purple' : 'bg-orange'}">${item.type === 'service' ? 'Dịch vụ' : 'Sản phẩm'}</span>
                    </div>
                    <div class="item-info">
                        <div class="item-name" title="${item.name}">${item.name}</div>
                        <div class="item-price">${formatMoney(item.price)}</div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        // Tìm kiếm (Lọc sản phẩm theo chữ gõ vào ô Search)
        function filterItems() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const filtered = allItems.filter(item => {
                const matchKeyword = item.name.toLowerCase().includes(keyword);
                const matchCategory = currentFilter === 'all' || item.type === currentFilter;
                return matchKeyword && matchCategory;
            });
            renderItems(filtered);
        }

        // Lọc danh mục (Chuyển tab Tất cả / Sản phẩm / Dịch vụ)
        function filterCategory(type, btnElement) {
            currentFilter = type;
            document.querySelectorAll('.pos-tab').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');
            filterItems();
        }

        // Thêm vào giỏ hàng (Kiểm tra trùng thì cộng dồn số lượng)
        function addToCart(item) {
            const existingItem = cart.find(cartItem => cartItem.id === item.id && cartItem.type === item.type);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({ ...item, qty: 1 });
            }
            renderCart();
        }

        // Cập nhật số lượng (Tăng giảm hoặc xóa nếu về 0)
        function updateQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            renderCart();
        }

        // Xóa món (Xóa hẳn một sản phẩm khỏi giỏ)
        function removeCartItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        // Cập nhật giao diện giỏ hàng (Tính tổng tiền và in ra)
        function renderCart() {
            const cartList = document.getElementById('cartList');
            const emptyCart = document.getElementById('emptyCart');
            const subTotalEl = document.getElementById('subTotal');
            const grandTotalEl = document.getElementById('grandTotal');

            if (cart.length === 0) {
                cartList.innerHTML = '';
                cartList.appendChild(emptyCart);
                emptyCart.style.display = 'flex';
                subTotalEl.innerText = '0 ₫';
                grandTotalEl.innerText = '0 ₫';
                return;
            }

            emptyCart.style.display = 'none';
            cartList.innerHTML = '';
            let total = 0;

            cart.forEach((item, index) => {
                const itemTotal = parseFloat(item.price) * parseInt(item.qty);
                total += itemTotal;

                const cartRow = document.createElement('div');
                cartRow.className = 'cart-item';
                cartRow.innerHTML = `
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">${formatMoney(item.price)}</div>
                    </div>
                    <div class="cart-qty-controls">
                        <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                        <span class="qty-val">${item.qty}</span>
                        <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                    </div>
                    <div class="cart-item-total">${formatMoney(itemTotal)}</div>
                    <button class="del-btn" onclick="removeCartItem(${index})">✕</button>
                `;
                cartList.appendChild(cartRow);
            });

            subTotalEl.innerText = formatMoney(total);
            grandTotalEl.innerText = formatMoney(total);
            cartList.scrollTop = cartList.scrollHeight;
        }

        // In Biên Lai (Mở tab phụ và gọi lệnh máy in nhiệt)
        function printInvoice(code, name, phone, total, date) {
            let printWindow = window.open('', '', 'height=600,width=400');
            printWindow.document.write('<html><head><title>In Biên Lai - ' + code + '</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('body { font-family: "Courier New", Courier, monospace; color: #000; padding: 20px; font-size: 14px;}');
            printWindow.document.write('.receipt { border: 1px solid #000; padding: 20px; width: 300px; margin: 0 auto;}');
            printWindow.document.write('.center { text-align: center; }');
            printWindow.document.write('.line { border-bottom: 1px dashed #000; margin: 10px 0; }');
            printWindow.document.write('</style></head><body>');
            
            printWindow.document.write('<div class="receipt">');
            printWindow.document.write('<h2 class="center" style="margin:0 0 5px 0;">DOCA PETSHOP</h2>');
            printWindow.document.write('<div class="center" style="font-size:12px;">Hotline: 1900 6868</div>');
            printWindow.document.write('<div class="line"></div>');
            
            printWindow.document.write('<div><strong>Mã HĐ:</strong> ' + code + '</div>');
            printWindow.document.write('<div><strong>Ngày:</strong> ' + date + '</div>');
            printWindow.document.write('<div><strong>Khách:</strong> ' + name + '</div>');
            if(phone) printWindow.document.write('<div><strong>SĐT:</strong> ' + phone + '</div>');
            
            printWindow.document.write('<div class="line"></div>');
            printWindow.document.write('<div style="font-size: 18px; font-weight: bold; display: flex; justify-content: space-between;"><span>TỔNG:</span> <span>' + total + '</span></div>');
            printWindow.document.write('<div class="line"></div>');
            printWindow.document.write('<div class="center" style="margin-top: 15px;">Cảm ơn quý khách!<br>Hẹn gặp lại.</div>');
            
            printWindow.document.write('</div></body></html>');
            printWindow.document.close();
            printWindow.focus();
            
            setTimeout(function() {
                printWindow.print();
                printWindow.close();
            }, 250);
        }

        // Thanh toán (Gửi dữ liệu lên PHP và gọi hàm In Bill)
        async function processCheckout() {
            if (cart.length === 0) {
                alert('Giỏ hàng trống. Vui lòng chọn sản phẩm!');
                return;
            }

            const phone = document.getElementById('customerPhone').value;
            const payMethod = document.querySelector('input[name="pay"]:checked').value;

            try {
                const res = await fetch('BanHangPOS.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'checkout', cart: cart, phone: phone, method: payMethod })
                });
                const result = await res.json();
                
                if(result.success) {
                    printInvoice(result.code, result.name, phone, result.total, result.date);
                    cart = []; // Làm trống giỏ hàng sau khi xong
                    document.getElementById('customerPhone').value = '';
                    renderCart();
                } else {
                    alert('Lỗi lưu đơn hàng!');
                }
            } catch(e) {
                alert('Có lỗi xảy ra khi kết nối máy chủ!');
            }
        }

        renderItems(allItems);
    </script>
  </body>
</html>