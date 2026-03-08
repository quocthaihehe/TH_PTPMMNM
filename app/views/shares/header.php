<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechZone - Điện Tử Chính Hãng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>const BASE_URL = '<?= BASE_URL ?>';</script>
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0a58ca;
            --accent: #ff6b35;
            --dark-bg: #0f172a;
            --card-shadow: 0 2px 8px rgba(0,0,0,0.06);
            --card-hover-shadow: 0 8px 20px rgba(0,0,0,0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        * { font-family: 'Inter', sans-serif; }
        
        /* ===== CONTAINER (BOXED LAYOUT) ===== */
        .container {
            max-width: 1320px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        @media (max-width: 1200px) {
            .container {
                max-width: 1140px !important;
            }
        }
        @media (max-width: 992px) {
            .container {
                max-width: 960px !important;
            }
        }
        @media (max-width: 768px) {
            .container {
                max-width: 720px !important;
                padding-left: 16px !important;
                padding-right: 16px !important;
            }
        }
        @media (max-width: 576px) {
            .container {
                max-width: 100% !important;
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
        }
        
        body {
            background: #f0f4f8;
            margin: 0;
        }
        main {
            position: relative;
            z-index: 1;
        }

        /* ===== NAVBAR ===== */
        .navbar-main {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 0;
            padding-left: 48px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            position: relative;
            z-index: 100;
            width: 100%;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        /* ===== HEADER ===== */
        header {
            position: sticky;
            top: 0;
            z-index: 50;
        }
        header.sticky-top {
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .navbar-top a { color: rgba(255,255,255,0.6); text-decoration: none; transition: color 0.2s; }
        .navbar-top a:hover { color: var(--accent); }
        .brand-logo {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff !important;
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        .brand-logo span { color: var(--accent); }
        .navbar-brand-wrapper {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .search-wrapper { 
            position: relative; 
            flex: 0 1 480px;
            min-width: 200px;
        }
        @media (max-width: 992px) {
            .search-wrapper {
                flex: 0 1 380px;
            }
        }
        @media (max-width: 768px) {
            .search-wrapper {
                flex: 0 1 280px;
                max-width: 350px;
            }
        }
        .search-input {
            border: none;
            border-radius: 10px 0 0 10px;
            padding: 11px 20px;
            font-size: 14px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            outline: none;
            width: 100%;
        }
        .search-input::placeholder { color: rgba(255,255,255,0.4); }
        .search-input:focus { background: rgba(255,255,255,0.15); }
        .search-btn {
            border: none;
            border-radius: 0 10px 10px 0;
            background: var(--accent);
            color: #fff;
            padding: 11px 18px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-btn:hover { background: #e55a26; }
        .nav-icons .nav-icon-btn {
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 11px;
            gap: 2px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: var(--transition);
            position: relative;
        }
        .nav-icons .nav-icon-btn i { font-size: 20px; }
        .nav-icons .nav-icon-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .cart-badge {
            position: absolute;
            top: 4px; right: 6px;
            background: var(--accent);
            color: #fff;
            border-radius: 50%;
            width: 18px; height: 18px;
            font-size: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }

        /* ===== BOTTOM NAV ===== */
        .navbar-bottom { 
            background: none; 
            border: none;
            padding: 0;
            margin: 0;
        }
        .bottom-nav-link {
            color: rgba(255,255,255,0.7) !important;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px !important;
            display: flex; align-items: center; gap: 6px;
            text-decoration: none !important;
            transition: var(--transition);
            border: none;
            white-space: nowrap;
        }
        .bottom-nav-link:hover, .bottom-nav-link.active {
            color: #fff !important;
        }

        /* ===== PRODUCT CARDS ===== */
        .product-card {
            border: none;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover-shadow);
        }
        .product-img-wrapper {
            overflow: hidden;
            position: relative;
            background: #f8faff;
            height: 220px;
            display: flex; align-items: center; justify-content: center;
        }
        .product-img-wrapper img {
            width: 100%; height: 100%;
            object-fit: contain;
            padding: 10px;
            transition: transform 0.4s ease;
        }
        .product-card:hover .product-img-wrapper img { transform: scale(1.08); }
        .product-badge {
            position: absolute; top: 12px; left: 12px;
            background: var(--accent); color: #fff;
            font-size: 11px; font-weight: 700;
            padding: 4px 12px; border-radius: 6px;
        }
        .product-overlay {
            position: absolute; top: 10px; right: 10px;
            display: flex; flex-direction: column; gap: 6px;
            opacity: 0; transition: opacity 0.3s;
        }
        .product-card:hover .product-overlay { opacity: 1; }
        .overlay-btn {
            width: 34px; height: 34px;
            border-radius: 50%; border: none;
            background: #fff; color: #333;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            transition: all 0.2s; text-decoration: none;
        }
        .overlay-btn:hover { background: var(--accent); color: #fff; }
        .card-body-custom {
            padding: 14px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .product-category-tag {
            font-size: 11px; color: #6c757d;
            text-transform: uppercase; letter-spacing: 0.8px;
            font-weight: 600; margin-bottom: 5px;
        }
        .product-name {
            font-size: 15px; font-weight: 700;
            color: #1e293b; margin-bottom: 6px;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
            line-height: 1.4;
            min-height: 2.8em;
        }
        .product-desc {
            font-size: 12.5px; color: #94a3b8;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
            margin-bottom: 0; line-height: 1.5;
            flex-shrink: 0;
            min-height: 3.2em;
        }
        .product-price {
            font-size: 18px; font-weight: 800;
            color: var(--accent); margin-bottom: 12px;
            flex-shrink: 0;
        }
        .product-actions {
            margin-top: auto;
            padding-top: 12px;
        }
        .btn-cart {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; color: #fff;
            border-radius: 6px; font-weight: 600;
            font-size: 13px; padding: 8px 14px;
            transition: var(--transition); width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13,110,253,0.3);
            color: #fff;
        }
        .btn-view {
            background: transparent;
            border: 1.5px solid #dee2e6;
            color: #495057; border-radius: 6px;
            font-weight: 500; font-size: 13px;
            padding: 8px 10px;
            transition: var(--transition);
            display: flex; align-items: center; justify-content: center; gap: 4px;
        }
        .btn-view:hover { border-color: var(--primary); color: var(--primary); background: rgba(13,110,253,0.05); }
        .placeholder-img {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            color: #cbd5e1; font-size: 13px;
        }
        .placeholder-img i { font-size: 48px; margin-bottom: 8px; color: #e2e8f0; }
        body { background: #f0f4f8; margin: 0; }

        /* ===== CAROUSEL ===== */
        .hero-carousel-wrapper {
            width: 100%;
            margin: 0;
            position: relative;
            overflow: hidden;
        }
        
        .carousel {
            position: relative;
            width: 100%;
        }
        .carousel-control-prev,
        .carousel-control-next {
            position: absolute !important;
            width: 44px !important;
            height: 44px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            background: rgba(255,255,255,0.15) !important;
            border: 1.5px solid rgba(255,255,255,0.3) !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            opacity: 1 !important;
            transition: all 0.3s ease !important;
            margin: 0 !important;
            padding: 0 !important;
            z-index: 2 !important;
        }
        .carousel-control-prev {
            left: 20px !important;
            right: auto !important;
        }
        .carousel-control-next {
            right: 20px !important;
            left: auto !important;
        }
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(255,255,255,0.25) !important;
            border-color: #fff !important;
            transform: translateY(-50%) scale(1.08) !important;
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-image: none !important;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
        }
        .carousel-control-prev-icon::before {
            content: "‹";
            font-size: 28px;
            font-weight: bold;
        }
        .carousel-control-next-icon::before {
            content: "›";
            font-size: 28px;
            font-weight: bold;
        }

        /* ===== CAROUSEL INDICATORS ===== */
        .carousel-indicators {
            position: absolute !important;
            bottom: 20px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            z-index: 1 !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 6px !important;
            width: auto !important;
            white-space: nowrap !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .carousel-indicators button {
            width: 12px !important;
            height: 12px !important;
            border-radius: 50% !important;
            background-color: rgba(255,255,255,0.5) !important;
            border: none !important;
            margin: 0 !important;
            opacity: 0.7 !important;
            transition: all 0.3s ease !important;
            padding: 0 !important;
            flex-shrink: 0 !important;
            cursor: pointer !important;
            min-width: 12px !important;
            min-height: 12px !important;
        }
        .carousel-indicators button.active {
            background-color: rgba(255,255,255,0.95) !important;
            opacity: 1 !important;
            width: 28px !important;
            border-radius: 6px !important;
            transition: all 0.3s ease !important;
        }
        .carousel-indicators button:hover {
            opacity: 1 !important;
            background-color: rgba(255,255,255,0.7) !important;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            left: -280px;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e3a5f 100%);
            box-shadow: 4px 0 30px rgba(0,0,0,0.5);
            transition: left 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 9999;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar.show {
            left: 0;
            box-shadow: 4px 0 40px rgba(0,0,0,0.7);
        }
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }
        .sidebar-header {
            padding: 24px 20px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        .sidebar-close {
            background: none;
            border: none;
            color: rgba(255,255,255,0.7);
            font-size: 24px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .sidebar-close:hover {
            color: #fff;
        }
        .sidebar-brand {
            color: #fff;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        .sidebar-brand span {
            color: var(--accent);
        }
        .sidebar-menu {
            list-style: none;
            padding: 12px 0;
            margin: 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }
        .sidebar-menu-item {
            margin: 0;
            flex-shrink: 0;
        }
        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.2px;
        }
        .sidebar-menu-link:hover,
        .sidebar-menu-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-left-color: var(--accent);
        }
        .sidebar-menu-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.12);
            margin: 0;
            flex-shrink: 0;
            padding: 0;
            border: none;
        }
        .sidebar-divider[style] {
            margin: 16px 0 !important;
        }
        .sidebar-user-section {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.12);
            background: rgba(0,0,0,0.3);
            margin-top: auto;
            width: 100%;
            box-sizing: border-box;
            flex-shrink: 0;
        }
        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            padding: 0;
            border-bottom: none;
        }
        .sidebar-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            flex-shrink: 0;
        }
        .sidebar-user-name {
            flex: 1;
            min-width: 0;
        }
        .sidebar-user-name p {
            margin: 0 0 2px 0;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }
        .sidebar-user-name span {
            display: block;
            color: rgba(255,255,255,0.65);
            font-size: 11px;
            margin-top: 1px;
        }
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 9998;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        .sidebar-toggle {
            background: none;
            border: none;
            color: rgba(255,255,255,0.75);
            font-size: 22px;
            cursor: pointer;
            padding: 8px 6px 8px 0;
            margin-left: -8px;
            border-radius: 8px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-toggle:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .navbar-brand-wrapper {
            flex-wrap: wrap;
        }
        @media (max-width: 576px) {
            .navbar-brand-wrapper {
                gap: 10px;
            }
            .search-wrapper {
                order: 3;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>

<!-- ===== STICKY HEADER ===== -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>/Home" class="sidebar-brand text-nowrap">
            <i class="bi bi-lightning-charge-fill me-1" style="color:var(--accent)"></i>Tech<span>Zone</span>
        </a>
        <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Home" class="sidebar-menu-link active">
                <i class="bi bi-house-door-fill"></i>
                <span>Trang chủ</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Product" class="sidebar-menu-link">
                <i class="bi bi-grid-fill"></i>
                <span>Sản phẩm</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Category" class="sidebar-menu-link">
                <i class="bi bi-tag-fill"></i>
                <span>Danh mục</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/News" class="sidebar-menu-link">
                <i class="bi bi-newspaper"></i>
                <span>Tin tức</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Contact" class="sidebar-menu-link">
                <i class="bi bi-chat-dots"></i>
                <span>Liên hệ</span>
            </a>
        </li>

        <li class="sidebar-divider" style="margin: 16px 0;"></li>

        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Settings" class="sidebar-menu-link">
                <i class="bi bi-gear-fill"></i>
                <span>Cài đặt</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?= BASE_URL ?>/Logout" class="sidebar-menu-link">
                <i class="bi bi-box-arrow-left"></i>
                <span>Đăng xuất</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-user-section">
        <div class="sidebar-user-info">
            <div class="sidebar-user-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="sidebar-user-name">
                <p>Quản trị viên</p>
                <span>Admin</span>
            </div>
        </div>
    </div>
</aside>

<header class="sticky-top">
    <!-- Main navbar -->
    <nav class="navbar-main">
        <!-- Brand, toggle and bottom nav outside container -->
        <div style="display:flex;align-items:center;gap:8px;padding-left:0;padding-right:12px;padding-top:8px;padding-bottom:8px;flex-shrink:0;">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open sidebar">
                <i class="bi bi-list"></i>
            </button>
            <a href="<?= BASE_URL ?>/Home" class="brand-logo text-nowrap">
                <i class="bi bi-lightning-charge-fill me-1" style="color:var(--accent)"></i>Tech<span>Zone</span>
            </a>
            <!-- Bottom nav - chỉ 3 mục -->
            <div class="navbar-bottom" style="background:none;border:none;padding:0;margin-left:16px;display:flex;align-items:center;gap:0;">
                <a href="<?= BASE_URL ?>/Home" class="bottom-nav-link">
                    <i class="bi bi-house-door-fill"></i> Trang chủ
                </a>
                <a href="<?= BASE_URL ?>/Product" class="bottom-nav-link">
                    <i class="bi bi-grid-fill"></i> Sản phẩm
                </a>
                <a href="<?= BASE_URL ?>/Category" class="bottom-nav-link">
                    <i class="bi bi-tag-fill"></i> Danh mục
                </a>
            </div>
        </div>
        
        <!-- Container with search and icons -->
        <div class="container d-flex align-items-center justify-content-between gap-3 py-2" style="flex:1;margin-left:auto;margin-right:auto;">
            <div class="search-wrapper d-none d-md-flex" style="flex:0 1 480px;">
                <input type="text" class="search-input" placeholder="Tìm kiếm sản phẩm...">
                <button class="search-btn"><i class="bi bi-search"></i></button>
            </div>
            <div class="nav-icons d-flex align-items-center" style="margin-right: 32px;">
                <a href="#" class="nav-icon-btn">
                    <i class="bi bi-heart"></i>
                    <span class="d-none d-lg-block">Yêu thích</span>
                </a>
                <a href="<?= BASE_URL ?>/Cart" class="nav-icon-btn">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-badge"><?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0 ?></span>
                    <span class="d-none d-lg-block">Giỏ hàng</span>
                </a>
                <a href="#" class="nav-icon-btn">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-lg-block">Tài khoản</span>
                </a>
            </div>
        </div>
    </nav>
</header>

<script>
    // Sidebar toggle functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarLinks = document.querySelectorAll('.sidebar-menu-link');

    // Toggle sidebar on button click
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        });
    }

    // Close sidebar
    const closeSidebar = () => {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = '';
    };

    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // Close sidebar when a link is clicked
    sidebarLinks.forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    // Close sidebar on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });

    // Set active menu item based on current URL
    document.addEventListener('DOMContentLoaded', () => {
        const currentPath = window.location.pathname.toLowerCase();
        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href').toLowerCase();
            if (href === currentPath || 
                (href === '/home' && currentPath === '/') ||
                (currentPath.includes(href.substring(1)))) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    });
</script>

<main>
