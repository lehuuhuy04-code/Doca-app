<?php
$currentPage = strtolower(basename($_SERVER['PHP_SELF']));

$storePages = ['cuahangthucung.php', 'cuahangphukien.php'];
?>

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
        <a href="../pages/CuaHangThuCung.php" class="navbar__link <?= (isset($storePages) && in_array($currentPage, $storePages)) ? 'navbar__link--active' : '' ?>">Cửa hàng</a>
        <a href="../pages/DichVu.php" class="navbar__link <?= ($currentPage == 'dichvu.php') ? 'navbar__link--active' : '' ?>">Dịch vụ</a>
        <a href="../pages/SuKien.php" class="navbar__link <?= ($currentPage == 'SuKien.php') ? 'navbar__link--active' : '' ?>">Sự kiện</a>  
        <a href="../pages/Blog.php" class="navbar__link <?= ($currentPage == 'blog.php') ? 'navbar__link--active' : '' ?>">Blog</a>
        <a href="../pages/LienHe.php" class="navbar__link <?= ($currentPage == 'lienhe.php') ? 'navbar__link--active' : '' ?>">Liên hệ</a>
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

        <div class="icon-button" onclick="checkAuthAndRedirect('GioHangCuaBan.php')" style="cursor: pointer;">
  <img
           src="../assets/icon/Header/Basket.svg"
            alt="Giỏ hàng"
            width="24"
            height="24"
            aria-hidden="true"
        />
</div>
        
        <a href="../Login.php"
        ><button type="button" class="navbar__btn-login">
            Đăng nhập
        </button></a
        >
    </div>
</header>