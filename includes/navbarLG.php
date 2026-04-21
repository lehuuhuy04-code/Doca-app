<header class="navbar" role="banner">
    <a href="/" class="navbar__logo" aria-label="DoCa – Trang chủ">
      <img
        class="navbar__logo-icon"
        src="../assets/icon/Header/Logo.png"
        alt=""
        width="48"
        height="48"
      />
      <span class="navbar__logo-text">DoCa</span>
    </a>
    <nav class="navbar__nav" aria-label="Chính">
      <a href="../index.php" class="navbar__link <?= ($currentPage == 'index.php') ? 'navbar__link--active' : '' ?>">Trang chủ</a>
      <a href="CuaHangThuCung.php" class="navbar__link <?= (in_array($currentPage, $trangCuaHang)) ? 'navbar__link--active' : '' ?>">Cửa hàng</a>
      <a href="DichVu.php" class="navbar__link <?= ($currentPage == 'DichVu.php' || $currentPage == 'DatLich.php') ? 'navbar__link--active' : '' ?>">Dịch vụ</a>
      <a href="SuKien.php" class="navbar__link <?= ($currentPage == 'SuKien.php' || $currentPage == 'ChiTietSuKien.php') ? 'navbar__link--active' : '' ?>">Sự kiện</a>
      <a href="Blog.php" class="navbar__link <?= ($currentPage == 'Blog.php' || $currentPage == 'ChiTietBlog.php') ? 'navbar__link--active' : '' ?>">Blog</a>
      <a href="LienHe.php" class="navbar__link <?= ($currentPage == 'LienHe.php') ? 'navbar__link--active' : '' ?>">Liên hệ</a>
    </nav>
    <div class="navbar__actions">
      <div class="navbar__search-wrap">
        <svg
          class="navbar__search-icon"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          aria-hidden="true"
        >
          <path
            d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"
            fill="currentColor"
          />
        </svg>
        <input
          type="search"
          class="navbar__search"
          placeholder="Tìm kiếm"
          aria-label="Tìm kiếm"
        />
      </div>
      <a href="GioHangCuaBan.php">
        <button type="button" class="navbar__cart" aria-label="Giỏ hàng">
          <img
            src="../assets/icon/Header/Basket.svg"
            alt="Giỏ hàng"
            width="24"
            height="24"
            aria-hidden="true"
          />
        </button>
      </a>
      <a href="ThongBao.php">
        <div class="notification-bell">
          <svg viewBox="0 0 24 24" fill="none">
            <path
              d="M12 22C12.6193 22.0008 13.2235 21.8086 13.7285 21.4502C14.2335 21.0917 14.6143 20.5849 14.818 20H9.182C9.38566 20.5849 9.76648 21.0917 10.2715 21.4502C10.7765 21.8086 11.3807 22.0008 12 22ZM19 14.586V10C19 6.783 16.815 4.073 13.855 3.258C13.562 2.52 12.846 2 12 2C11.154 2 10.438 2.52 10.145 3.258C7.185 4.074 5 6.783 5 10V14.586L3.293 16.293C3.10545 16.4805 3.00006 16.7348 3 17V18C3 18.2652 3.10536 18.5196 3.29289 18.7071C3.48043 18.8946 3.73478 19 4 19H20C20.2652 19 20.5196 18.8946 20.7071 18.7071C20.8946 18.5196 21 18.2652 21 18V17C20.9999 16.7348 20.8946 16.4805 20.707 16.293L19 14.586Z"
              fill="#FBC02D"
            />
          </svg>
        </div>
      </a>

      <?php if (isset($_SESSION['maNguoiDung'])): ?>
      <div class="user-dropdown-container" style="position: relative; margin-left: 16px;">
        <div class="user-dropdown" onclick="toggleUserDropdown()" style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
          <div class="avatar-small" style="width: 32px; height: 32px; background-color: #ff9800; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-family: sans-serif;">
            <?= mb_substr($_SESSION['hoVaTen'], 0, 1, "UTF-8") ?>
          </div>
          <svg class="dropdown-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M6 9L12 15L18 9" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>

        <div id="userDropdownMenu" class="dropdown-menu-content" style="position: absolute; top: 120%; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); width: 220px; display: none; flex-direction: column; overflow: hidden; z-index: 1000;">
            <div style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                <span style="display: block; font-size: 14px; font-weight: 700; color: #0f172a;"><?= htmlspecialchars($_SESSION['hoVaTen']) ?></span>
                <span style="display: block; font-size: 12px; color: #64748b;"><?= htmlspecialchars($_SESSION['email']) ?></span>
            </div>
            
            <a href="ThongTinCaNhan.php" style="padding: 12px 16px; text-decoration: none; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">Thông tin cá nhân</a>
            <a href="ThuCungCuaToi.php" style="padding: 12px 16px; text-decoration: none; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">Thú cưng của tôi</a>
            <a href="LichSuDonHang.php" style="padding: 12px 16px; text-decoration: none; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">Đơn hàng của tôi</a>
            <a href="LichChamSoc.php" style="padding: 12px 16px; text-decoration: none; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">Lịch chăm sóc</a>
            <a href="Membership.php" style="padding: 12px 16px; text-decoration: none; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">Membership</a>
            <a href="Logout.php" style="padding: 12px 16px; text-decoration: none; color: #ef4444; font-size: 14px; font-weight: 600; transition: background 0.2s;">Đăng xuất</a>
        </div>

        <style>
            /* Đã xóa lệnh :hover cũ. Thêm class show-dropdown cho JS */
            .dropdown-menu-content a:hover { background-color: #f8fafc; }
            .show-dropdown { display: flex !important; }
        </style>
      </div>

      <script>
        // Hàm bật/tắt menu
        function toggleUserDropdown() {
            const menu = document.getElementById('userDropdownMenu');
            menu.classList.toggle('show-dropdown');
        }

        // Tự động đóng menu nếu người dùng click ra ngoài khoảng trống
        window.addEventListener('click', function(event) {
            if (!event.target.closest('.user-dropdown-container')) {
                const dropdown = document.getElementById('userDropdownMenu');
                if (dropdown && dropdown.classList.contains('show-dropdown')) {
                    dropdown.classList.remove('show-dropdown');
                }
            }
        });
      </script>
      
      <?php else: ?>
      <a href="Login.php" style="margin-left: 16px; text-decoration: none;">
        <button style="padding: 10px 20px; background-color: #ff9800; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s;">
            Đăng nhập
        </button>
      </a>
      <?php endif; ?>
    </div>
  </header>