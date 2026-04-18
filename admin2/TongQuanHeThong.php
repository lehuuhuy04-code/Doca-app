<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DoCa - Dashboard</title>
    <link rel="stylesheet" href="TongQuanHeThong.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <!-- Header -->
        <header class="header">
          <div class="header-left">
            <h2 class="page-title">Tổng quan hệ thống</h2>
            <div class="search-box">
              <svg class="search-icon" viewBox="0 0 24.01 27.9883" fill="none">
                <path
                  d="M19.3908 5.24781L13.2684 11.3703C12.7825 10.9815 12.2237 10.6738 11.592 10.447C10.9603 10.2203 10.2881 10.1069 9.57546 10.1069C7.80999 10.1069 6.31582 10.7183 5.09295 11.9412C3.87008 13.1641 3.25864 14.6582 3.25864 16.4237C3.25864 18.1892 3.87008 19.6834 5.09295 20.9062C6.31582 22.1291 7.80999 22.7405 9.57546 22.7405C11.3409 22.7405 12.8351 22.1291 14.058 20.9062C15.2808 19.6834 15.8923 18.1892 15.8923 16.4237C15.8923 15.711 15.7789 15.0389 15.5521 14.4072C15.3254 13.7755 15.0176 13.2167 14.6289 12.7308L20.7514 6.60836L19.3908 5.24781ZM9.57546 12.0505C10.7902 12.0505 11.8228 12.4757 12.6731 13.326C13.5235 14.1764 13.9486 15.2089 13.9486 16.4237C13.9486 17.6385 13.5235 18.671 12.6731 19.5214C11.8228 20.3717 10.7902 20.7969 9.57546 20.7969C8.36068 20.7969 7.32813 20.3717 6.47779 19.5214C5.62745 18.671 5.20228 17.6385 5.20228 16.4237C5.20228 15.2089 5.62745 14.1764 6.47779 13.326C7.32813 12.4757 8.36068 12.0505 9.57546 12.0505Z"
                  fill="#94A3B8"
                />
              </svg>
            </div>
          </div>
          <div class="header-right">
            <button class="icon-button">
              <svg viewBox="0 0 24.02 28" fill="none">
                <path
                  d="M4.23222 7.19444V9.13889H6.17667V15.9444C6.17667 17.2894 6.58176 18.4844 7.39194 19.5295C8.20213 20.5747 9.25537 21.2593 10.5517 21.5833V22.2639C10.5517 22.669 10.6934 23.0133 10.977 23.2969C11.2606 23.5804 11.6049 23.7222 12.01 23.7222C12.4151 23.7222 12.7594 23.5804 13.043 23.2969C13.3266 23.0133 13.4683 22.669 13.4683 22.2639V21.5833C14.7646 21.2593 15.8179 20.5747 16.6281 19.5295C17.4382 18.4844 17.8433 17.2894 17.8433 15.9444V9.13889H19.7878V7.19444H4.23222ZM12.01 4.27778C11.4753 4.27778 11.0175 4.46817 10.6367 4.84896C10.2559 5.22975 10.0656 5.6875 10.0656 6.22222H13.9544C13.9544 5.6875 13.7641 5.22975 13.3833 4.84896C13.0025 4.46817 12.5447 4.27778 12.01 4.27778ZM8.12111 9.13889H15.8989V15.9444C15.8989 17.0139 15.5181 17.9294 14.7565 18.691C13.995 19.4525 13.0794 19.8333 12.01 19.8333C10.9406 19.8333 10.025 19.4525 9.26347 18.691C8.5019 17.9294 8.12111 17.0139 8.12111 15.9444V9.13889Z"
                  fill="#475569"
                />
              </svg>
              <span class="notification-badge"></span>
            </button>
            <a href="CaiDat.php">
              <button class="icon-button">
                <svg viewBox="0 0 24.02 28" fill="none">
                  <path
                    d="M9.33639 4.27778L8.9475 7.38889C8.73685 7.46991 8.53836 7.56713 8.35201 7.68056C8.16567 7.79398 7.98338 7.91551 7.80514 8.04514L4.91278 6.82986L2.23917 11.4479L4.74264 13.3438C4.72644 13.4572 4.71833 13.5666 4.71833 13.6719C4.71833 13.7772 4.71833 13.8866 4.71833 14C4.71833 14.1134 4.71833 14.2228 4.71833 14.3281C4.71833 14.4334 4.72644 14.5428 4.74264 14.6563L2.23917 16.5521L4.91278 21.1701L7.80514 19.9549C7.98338 20.0845 8.16972 20.206 8.36417 20.3194C8.55861 20.4329 8.75306 20.5301 8.9475 20.6111L9.33639 23.7222H14.6836L15.0725 20.6111C15.2831 20.5301 15.4816 20.4329 15.668 20.3194C15.8543 20.206 16.0366 20.0845 16.2149 19.9549L19.1072 21.1701L21.7808 16.5521L19.2774 14.6563C19.2936 14.5428 19.3017 14.4334 19.3017 14.3281C19.3017 14.2228 19.3017 14.1134 19.3017 14C19.3017 13.8866 19.3017 13.7772 19.3017 13.6719C19.3017 13.5666 19.2855 13.4572 19.2531 13.3438L21.7565 11.4479L19.0829 6.82986L16.2149 8.04514C16.0366 7.91551 15.8503 7.79398 15.6558 7.68056C15.4614 7.56713 15.2669 7.46991 15.0725 7.38889L14.6836 4.27778H9.33639ZM11.0378 6.22222H12.9579L13.2982 8.79861C13.8005 8.92824 14.2664 9.11863 14.6958 9.36979C15.1252 9.62095 15.5181 9.92477 15.8746 10.2812L18.2808 9.28472L19.2288 10.9375L17.1385 12.5174C17.2195 12.7442 17.2762 12.9832 17.3086 13.2344C17.341 13.4855 17.3572 13.7407 17.3572 14C17.3572 14.2593 17.341 14.5145 17.3086 14.7656C17.2762 15.0168 17.2195 15.2558 17.1385 15.4826L19.2288 17.0625L18.2808 18.7153L15.8746 17.6944C15.5181 18.0671 15.1252 18.3791 14.6958 18.6302C14.2664 18.8814 13.8005 19.0718 13.2982 19.2014L12.9822 21.7778H11.0621L10.7218 19.2014C10.2195 19.0718 9.75363 18.8814 9.32424 18.6302C8.89484 18.3791 8.5019 18.0752 8.14542 17.7188L5.73917 18.7153L4.79125 17.0625L6.88153 15.5069C6.80051 15.2639 6.7438 15.0208 6.71139 14.7778C6.67898 14.5347 6.66278 14.2755 6.66278 14C6.66278 13.7407 6.67898 13.4896 6.71139 13.2465C6.7438 13.0035 6.80051 12.7604 6.88153 12.5174L4.79125 10.9375L5.73917 9.28472L8.14542 10.3056C8.5019 9.93287 8.89484 9.62095 9.32424 9.36979C9.75363 9.11863 10.2195 8.92824 10.7218 8.79861L11.0378 6.22222ZM12.0586 10.5972C12.9984 10.5972 13.8005 10.9294 14.4649 11.5938C15.1292 12.2581 15.4614 13.0602 15.4614 14C15.4614 14.9398 15.1292 15.7419 14.4649 16.4063C13.8005 17.0706 12.9984 17.4028 12.0586 17.4028C11.1026 17.4028 10.2965 17.0706 9.64021 16.4063C8.98396 15.7419 8.65583 14.9398 8.65583 14C8.65583 13.0602 8.98396 12.2581 9.64021 11.5938C10.2965 10.9294 11.1026 10.5972 12.0586 10.5972Z"
                    fill="#475569"
                  />
                </svg>
              </button>
            </a>
          </div>
        </header>

        <!-- Stats Cards -->   

            <?php
            // --- DỮ LIỆU TỔNG HỢP CHO 4 TAB ---
            // 1. Tab Doanh thu (Sơ đồ cột của em)
            $doanhThuData = [
                ['label' => '01/10', 'val' => 12000000], ['label' => '05/10', 'val' => 28000000],
                ['label' => '10/10', 'val' => 35000000], ['label' => '16/10', 'val' => 52000000],
                ['label' => 'HÔM NAY', 'val' => 45000000, 'active' => true]
            ];

            // 2. Tab Đơn hàng (Sơ đồ tròn)
            $donHangData = [
                ['ten' => 'Hoàn thành', 'ty_le' => 65, 'mau' => '#10b981'],
                ['ten' => 'Đang xử lý', 'ty_le' => 20, 'mau' => '#f59e0b'],
                ['ten' => 'Đã hủy', 'ty_le' => 15, 'mau' => '#ef4444']
            ];

            // 3. Tab Dịch vụ (Thanh ngang)
            $dichVuData = [
                ['ten' => 'Tắm Spa', 'luot' => 142], ['ten' => 'Cắt tỉa', 'luot' => 98],
                ['ten' => 'Khám bệnh', 'luot' => 76], ['ten' => 'Khách sạn', 'luot' => 45]
            ];

            // 4. Tab Thú cưng (Progress)
            $thuCungData = [
                ['loai' => 'Chó', 'da_ban' => 42, 'tong' => 50],
                ['loai' => 'Mèo', 'da_ban' => 28, 'tong' => 60]
            ];

            // Hàm hỗ trợ tính toán
            $maxVal = max(array_column($doanhThuData, 'val'));
            function formatMoney($n) { return ($n >= 1000000) ? round($n/1000000, 1).'Tr' : number_format($n); }
            ?>

            <style>
                /* CSS cho hệ thống Tab */
                .stats-container { background: white; border-radius: 20px; padding: 30px; border: 1px solid #f1f5f9; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 40px; }
                .tabs-header { display: flex; gap: 12px; margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; overflow-x: auto; }
                .tab-btn { padding: 10px 20px; border-radius: 10px; border: none; background: transparent; color: #64748b; font-weight: 700; cursor: pointer; transition: all 0.3s; white-space: nowrap; font-size: 14px; }
                .tab-btn.active { background: #fff7ed; color: #f59e0b; box-shadow: 0 2px 4px rgba(245,158,11,0.1); }
                .tab-panel { display: none; animation: fadeIn 0.4s ease; }
                .tab-panel.active { display: block; }
                @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

                /* Re-style Sơ đồ cột của em */
                .bar-chart-wrap { display: flex; align-items: flex-end; height: 280px; gap: 20px; padding-top: 20px; justify-content: center; }
                .bar-item { flex: 1; max-width: 60px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
                .bar-fill { width: 100%; border-radius: 8px 8px 0 0; transition: height 1s ease; }
                .bar-val { font-weight: 800; font-size: 12px; color: #94a3b8; margin-bottom: 8px; /* Đẩy cách đỉnh cột 8px */ }
                .bar-label { margin-top: 12px; font-size: 12px; font-weight: 700; color: #64748b; }
                .active .bar-val, .active .bar-label { color: #f59e0b; }
            </style>

            <style>
                /* SaaS Pattern: KPI Cards Grid */
                .kpi-grid {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 24px;
                    margin-bottom: 30px;
                }
                
                .kpi-card {
                    background: #ffffff;
                    border-radius: 16px;
                    padding: 24px;
                    border: 1px solid #f1f5f9;
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
                    display: flex;
                    flex-direction: column;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                }
                
                .kpi-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
                }

                .kpi-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    margin-bottom: 16px;
                }

                .kpi-title {
                    font-size: 14px;
                    font-weight: 600;
                    color: #64748b;
                }

                .kpi-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .kpi-icon svg {
                    width: 24px;
                    height: 24px;
                }

                .kpi-value {
                    font-size: 28px;
                    font-weight: 800;
                    color: #0f172a;
                    margin-bottom: 8px;
                    font-family: 'Manrope', sans-serif;
                }

                .kpi-trend {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 13px;
                    font-weight: 600;
                }

                .trend-up { color: #10b981; }
                .trend-down { color: #ef4444; }
                
                .trend-bg-up { background: rgba(16, 185, 129, 0.1); padding: 2px 8px; border-radius: 12px; }
                .trend-bg-down { background: rgba(239, 68, 68, 0.1); padding: 2px 8px; border-radius: 12px; }

                /* Responsive */
                @media (max-width: 1200px) {
                    .kpi-grid { grid-template-columns: repeat(2, 1fr); }
                }
                @media (max-width: 640px) {
                    .kpi-grid { grid-template-columns: 1fr; }
                }
            </style>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-title">Doanh thu hôm nay</span>
                        <div class="kpi-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="kpi-value">12.500.000₫</div>
                    <div class="kpi-trend">
                        <span class="trend-up trend-bg-up">↑ 15%</span>
                        <span style="color: #94a3b8; font-weight: 500;">So với hôm qua</span>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-title">Đơn hàng mới</span>
                        <div class="kpi-icon" style="background: rgba(14, 165, 233, 0.1); color: #0ea5e9;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                    </div>
                    <div class="kpi-value">48</div>
                    <div class="kpi-trend">
                        <span class="trend-up trend-bg-up">↑ 8%</span>
                        <span style="color: #94a3b8; font-weight: 500;">So với hôm qua</span>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-title">Lịch hẹn chờ duyệt</span>
                        <div class="kpi-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="kpi-value">12</div>
                    <div class="kpi-trend">
                        <span class="trend-down trend-bg-down">Cần xử lý ngay</span>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-title">Khách hàng mới</span>
                        <div class="kpi-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="kpi-value">24</div>
                    <div class="kpi-trend">
                        <span class="trend-up trend-bg-up">↑ 12%</span>
                        <span style="color: #94a3b8; font-weight: 500;">Tuần này</span>
                    </div>
                </div>
            </div>
            <section class="stats-container">
                <div class="tabs-header">
                    <button class="tab-btn active" onclick="openStatTab(event, 'tab-doanh-thu')">📊 Doanh thu</button>
                    <button class="tab-btn" onclick="openStatTab(event, 'tab-don-hang')">🛒 Đơn hàng</button>
                    <button class="tab-btn" onclick="openStatTab(event, 'tab-dich-vu')">🩺 Dịch vụ</button>
                    <button class="tab-btn" onclick="openStatTab(event, 'tab-thu-cung')">🐕 Thú cưng</button>
                </div>

                <div id="tab-doanh-thu" class="tab-panel active">
                    <div style="display:flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-weight:800; color:#0f172a;">Biến động doanh thu (30 ngày)</h3>
                        <span style="font-size:12px; color:#94a3b8; font-weight:700;">Đơn vị: VNĐ</span>
                    </div>
                    <div class="bar-chart-wrap">
                        <?php foreach($doanhThuData as $d): 
                            $h = ($d['val'] / $maxVal) * 100;
                            $isAct = isset($d['active']) ? 'active' : '';
                            $bg = $isAct ? 'linear-gradient(180deg, #f59e0b 0%, #fbbf24 100%)' : 'linear-gradient(180deg, #e2e8f0 0%, #f1f5f9 100%)';
                        ?>
                        <div class="bar-item <?= $isAct ?>">
                            <span class="bar-val"><?= formatMoney($d['val']) ?></span>
                            <div class="bar-fill" style="height: <?= $h ?>%; background: <?= $bg ?>;"></div>
                            <span class="bar-label"><?= $d['label'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="tab-don-hang" class="tab-panel">
                    <h3 style="font-weight:800; margin-bottom:20px;">Trạng thái xử lý đơn hàng</h3>
                    <div style="display:flex; align-items:center; justify-content:space-around; flex-wrap:wrap; gap:30px;">
                        <svg width="180" height="180" viewBox="0 0 100 100" style="transform: rotate(-90deg)">
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#f1f5f9" stroke-width="12"/>
                            <?php $offset = 0; foreach($donHangData as $dh): $len = ($dh['ty_le']/100)*251.2; ?>
                                <circle cx="50" cy="50" r="40" fill="none" stroke="<?= $dh['mau'] ?>" stroke-width="12" 
                                        stroke-dasharray="<?= $len ?> 251.2" stroke-dashoffset="-<?= $offset ?>"/>
                            <?php $offset += $len; endforeach; ?>
                        </svg>
                        <div style="display:grid; gap:15px;">
                            <?php foreach($donHangData as $dh): ?>
                            <div style="display:flex; align-items:center; gap:10px; font-weight:700; color:#475569;">
                                <span style="width:12px; height:12px; border-radius:50%; background:<?= $dh['mau'] ?>"></span>
                                <?= $dh['ten'] ?>: <?= $dh['ty_le'] ?>%
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div id="tab-dich-vu" class="tab-panel">
                    <h3 style="font-weight:800; margin-bottom:20px;">Top dịch vụ phổ biến</h3>
                    <?php foreach($dichVuData as $dv): $p = ($dv['luot']/150)*100; ?>
                    <div style="margin-bottom:15px;">
                        <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:700; margin-bottom:6px;">
                            <span><?= $dv['ten'] ?></span><span><?= $dv['luot'] ?> lượt</span>
                        </div>
                        <div style="height:10px; background:#f1f5f9; border-radius:5px; overflow:hidden;">
                            <div style="width:<?= $p ?>%; height:100%; background:#0ea5e9;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div id="tab-thu-cung" class="tab-panel">
                    <h3 style="font-weight:800; margin-bottom:20px;">Tỉ lệ Thú cưng đã tìm được chủ</h3>
                    <?php foreach($thuCungData as $tc): $tp = ($tc['da_ban']/$tc['tong'])*100; ?>
                    <div style="background:#f8fafc; padding:20px; border-radius:12px; margin-bottom:15px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-weight:800; font-size:18px;"><?= $tc['loai'] ?></span>
                            <span style="color:#f59e0b; font-weight:800;"><?= $tc['da_ban'] ?> / <?= $tc['tong'] ?> con</span>
                        </div>
                        <div style="height:12px; background:#e2e8f0; border-radius:6px; margin-top:10px; overflow:hidden;">
                            <div style="width:<?= $tp ?>%; height:100%; background:linear-gradient(90deg, #f59e0b, #fbbf24);"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <script>
            function openStatTab(evt, tabId) {
                var i, tabcontent, tablinks;
                tabcontent = document.getElementsByClassName("tab-panel");
                for (i = 0; i < tabcontent.length; i++) { tabcontent[i].style.display = "none"; tabcontent[i].className = tabcontent[i].className.replace(" active", ""); }
                tablinks = document.getElementsByClassName("tab-btn");
                for (i = 0; i < tablinks.length; i++) { tablinks[i].className = tablinks[i].className.replace(" active", ""); }
                document.getElementById(tabId).style.display = "block";
                document.getElementById(tabId).className += " active";
                evt.currentTarget.className += " active";
            }
            </script>
                      
            <!-- Transactions Table -->
            <?php
                // Mảng mô phỏng dữ liệu gộp từ bảng Đơn Hàng (Sản phẩm) và Lịch Đặt/Hóa Đơn (Dịch vụ)
                // Lấy 5 giao dịch mới nhất
                $giaoDichMoi = [
                    [
                        'ma' => '#ORD-9921',
                        'loai' => 'DỊCH VỤ',
                        'khach_hang' => 'Lê Minh',
                        'thu_cung' => 'Chó Corgi',
                        'noi_dung' => 'Gói Spa Toàn diện & Vệ sinh tai',
                        'thoi_gian' => '24/10, 15:45',
                        'gia_tri' => 1250000,
                        'trang_thai' => 'XONG',
                        'css_loai' => 'service', // class màu cho loại
                        'css_status' => 'completed' // class màu cho trạng thái
                    ],
                    [
                        'ma' => '#ORD-9918',
                        'loai' => 'SẢN PHẨM',
                        'khach_hang' => 'Trần Hạnh',
                        'thu_cung' => 'Mèo Anh Lông Ngắn',
                        'noi_dung' => 'Hạt Royal Canin & Cát vệ sinh',
                        'thoi_gian' => '24/10, 14:10',
                        'gia_tri' => 850000,
                        'trang_thai' => 'ĐANG GIAO',
                        'css_loai' => 'product',
                        'css_status' => 'processing' // Giả sử em có class màu cam/xanh dương cho trạng thái này
                    ],
                    [
                        'ma' => '#ORD-9915',
                        'loai' => 'THÚ CƯNG',
                        'khach_hang' => 'Vương Anh',
                        'thu_cung' => 'Poodle',
                        'noi_dung' => 'Tiêm chủng dại định kỳ',
                        'thoi_gian' => '24/10, 11:30',
                        'gia_tri' => 350000,
                        'trang_thai' => 'ĐANG CHỜ',
                        'css_loai' => 'pet',
                        'css_status' => 'pending'
                    ],
                    [
                        'ma' => '#ORD-9912',
                        'loai' => 'SẢN PHẨM',
                        'khach_hang' => 'Nguyễn Ngọc',
                        'thu_cung' => 'Chó Golden',
                        'noi_dung' => 'Vòng cổ chống rận & Xương gặm',
                        'thoi_gian' => '24/10, 09:15',
                        'gia_tri' => 420000,
                        'trang_thai' => 'ĐÃ HỦY',
                        'css_loai' => 'product',
                        'css_status' => 'cancelled' // Cần CSS màu đỏ
                    ]
                ];

                // Hàm tạo Avatar chữ cái đầu (VD: Lê Minh -> LM)
                function getInitials($name) {
                    $words = explode(" ", $name);
                    $initials = "";
                    foreach ($words as $w) {
                        $initials .= mb_substr($w, 0, 1, 'UTF-8');
                    }
                    return mb_strtoupper(mb_substr($initials, 0, 2, 'UTF-8'));
                }
                ?>

                <section class="transactions-section" style="background: #fff; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 24px;">
                    <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                        <h2 class="section-title" style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;">Giao dịch mới nhất</h2>
                        
                        <div class="table-filters" id="transaction-filters" style="display: flex; gap: 8px;">
                            <button class="filter-btn active" onclick="filterTransactions('ALL', this)" style="padding: 6px 16px; border-radius: 20px; border: none; background: #0f172a; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">Tất cả</button>
                            <button class="filter-btn" onclick="filterTransactions('SẢN PHẨM', this)" style="padding: 6px 16px; border-radius: 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">Sản phẩm</button>
                            <button class="filter-btn" onclick="filterTransactions('DỊCH VỤ', this)" style="padding: 6px 16px; border-radius: 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">Dịch vụ</button>
                            <button class="filter-btn" onclick="filterTransactions('THÚ CƯNG', this)" style="padding: 6px 16px; border-radius: 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">Thú cưng</button>
                        </div>
                    </div>

                    <div class="table-container" style="overflow-x: auto;">
                        <table class="transactions-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Mã / Loại</th>
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Khách hàng</th>
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Nội dung</th>
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Thời gian</th>
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Giá trị</th>
                                    <th style="padding: 16px 8px; font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($giaoDichMoi as $gd): ?>
                                <tr class="transaction-row" data-type="<?= $gd['loai'] ?>" style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    
                                    <td style="padding: 16px 8px;">
                                        <div style="font-weight: 700; color: #0f172a; font-size: 14px; margin-bottom: 4px;"><?= $gd['ma'] ?></div>
                                        <span style="font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 4px; background: #f1f5f9; color: #64748b;"><?= $gd['loai'] ?></span>
                                    </td>
                                    
                                    <td style="padding: 16px 8px;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">
                                                <?= getInitials($gd['khach_hang']) ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: 700; color: #1e293b; font-size: 14px;"><?= $gd['khach_hang'] ?></div>
                                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;"><?= $gd['thu_cung'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td style="padding: 16px 8px;">
                                        <div style="font-size: 14px; color: #475569; font-weight: 500;"><?= $gd['noi_dung'] ?></div>
                                    </td>
                                    
                                    <td style="padding: 16px 8px;">
                                        <div style="font-size: 13px; color: #64748b; font-weight: 500;"><?= $gd['thoi_gian'] ?></div>
                                    </td>
                                    
                                    <td style="padding: 16px 8px;">
                                        <div style="font-weight: 800; color: #0f172a; font-size: 14px;"><?= number_format($gd['gia_tri'], 0, ',', '.') ?>₫</div>
                                    </td>
                                    
                                    <td style="padding: 16px 8px;">
                                        <?php 
                                            $bgStatus = '#f1f5f9'; $colorStatus = '#64748b';
                                            if ($gd['trang_thai'] == 'XONG') { $bgStatus = '#dcfce7'; $colorStatus = '#166534'; }
                                            if ($gd['trang_thai'] == 'ĐANG CHỜ') { $bgStatus = '#fef3c7'; $colorStatus = '#92400e'; }
                                            if ($gd['trang_thai'] == 'ĐANG GIAO') { $bgStatus = '#e0f2fe'; $colorStatus = '#075985'; }
                                            if ($gd['trang_thai'] == 'ĐÃ HỦY') { $bgStatus = '#fee2e2'; $colorStatus = '#991b1b'; }
                                        ?>
                                        <span style="padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: <?= $bgStatus ?>; color: <?= $colorStatus ?>;">
                                            <?= $gd['trang_thai'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div id="no-data-msg" style="display: none; text-align: center; padding: 30px; color: #64748b; font-weight: 600; font-size: 14px;">
                            Không có giao dịch nào thuộc phân loại này.
                        </div>
                    </div>

                    <div class="table-footer" style="margin-top: 20px; text-align: center;">
                        <a href="QuanLyDonHang.php" style="color: #0ea5e9; font-size: 13px; font-weight: 700; text-decoration: none;">Xem toàn bộ lịch sử giao dịch →</a>
                    </div>
                </section>

                <script>
                function filterTransactions(type, clickedBtn) {
                    // 1. Reset CSS của tất cả các nút về trạng thái chưa bấm (màu trắng)
                    const buttons = document.querySelectorAll('#transaction-filters .filter-btn');
                    buttons.forEach(btn => {
                        btn.style.background = '#fff';
                        btn.style.color = '#64748b';
                        btn.style.border = '1px solid #e2e8f0';
                        btn.classList.remove('active');
                    });

                    // 2. Highlight nút vừa được bấm (màu đen)
                    clickedBtn.style.background = '#FF9800';
                    clickedBtn.style.color = '#fff';
                    clickedBtn.style.border = 'none';
                    clickedBtn.classList.add('active');

                    // 3. Lọc các dòng trong bảng
                    const rows = document.querySelectorAll('.transaction-row');
                    let visibleCount = 0;

                    rows.forEach(row => {
                        const rowType = row.getAttribute('data-type'); // Lấy loại của dòng hiện tại
                        
                        if (type === 'ALL' || rowType === type) {
                            row.style.display = ''; // Hiện dòng
                            visibleCount++;
                        } else {
                            row.style.display = 'none'; // Ẩn dòng
                        }
                    });

                    // 4. Nếu lọc xong mà không có dòng nào, hiện thông báo
                    const noDataMsg = document.getElementById('no-data-msg');
                    if (visibleCount === 0) {
                        noDataMsg.style.display = 'block';
                    } else {
                        noDataMsg.style.display = 'none';
                    }
                }
                </script>
        </div>
      </main>
    </div>
    <script>
function switchTab(evt, tabId) {

    var panels = document.getElementsByClassName("tab-panel");
    for (var i = 0; i < panels.length; i++) {
        panels[i].classList.remove("active");
    }


    var tabs = document.getElementsByClassName("tab-item");
    for (var i = 0; i < tabs.length; i++) {
        tabs[i].classList.remove("active");
    }


    document.getElementById(tabId).classList.add("active");
    evt.currentTarget.classList.add("active");
}
</script>
  </body>
</html>
