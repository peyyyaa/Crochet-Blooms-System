<?php
/**
 * HOME PAGE - Redesigned to match mobile app aesthetic
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crochet Blooms - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <style>
        :root {
            --brown-dark: #5C3317;
            --brown-mid: #7B4A22;
            --brown-warm: #9B5E2A;
            --brown-light: #C4895A;
            --cream: #FDF6EE;
            --cream-dark: #F5EBD8;
            --text-dark: #2C1A0E;
            --text-mid: #5C3317;
            --text-light: #9B7355;
            --white: #FFFFFF;
            --card-shadow: 0 4px 20px rgba(92, 51, 23, 0.12);
            --card-hover-shadow: 0 8px 32px rgba(92, 51, 23, 0.2);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background-color: var(--brown-dark);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 16px rgba(92,51,23,0.3);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--white) !important;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
        }

        .navbar-brand i {
            font-size: 1.4rem;
            color: #F5C27A;
        }

        .navbar .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-size: 0.92rem;
            font-weight: 500;
            padding: 6px 14px !important;
            border-radius: 20px;
            transition: all 0.2s;
        }

        .navbar .nav-link:hover {
            color: var(--white) !important;
            background: rgba(255,255,255,0.12);
        }

        .nav-cart-badge {
            background: #F5C27A;
            color: var(--brown-dark);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 10px;
            margin-left: 3px;
            vertical-align: middle;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2C255%2C255%2C0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ── HERO BANNER ── */
        .hero-banner {
            background: linear-gradient(135deg, var(--brown-dark) 0%, var(--brown-warm) 60%, #C4895A 100%);
            position: relative;
            
            overflow: hidden;
            min-height: 420px;
            display: flex;
            align-items: center;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            
            background-size: 120px 120px;
        }

        .hero-left {
            position: relative;
            z-index: 2;
            padding: 60px 50px;
        }

        .hero-tagline {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #F5C27A;
            margin-bottom: 14px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 4vw, 3.4rem);
            font-weight: 700;
            color: var(--white);
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .hero-subtitle {
            font-size: 1rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 32px;
            max-width: 380px;
            line-height: 1.6;
        }

        .hero-info-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 8px;
            margin-right: 8px;
        }

        .hero-btns {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: #F5C27A;
            color: var(--brown-dark);
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero-primary:hover {
            background: var(--white);
            color: var(--brown-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .btn-hero-outline {
            background: transparent;
            color: var(--white);
            border: 2px solid rgba(255,255,255,0.5);
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero-outline:hover {
            border-color: var(--white);
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        /* Hero image area */
        .hero-right {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 40px 40px 0;
        }

        .hero-image-frame {
            width: 100%;
            max-width: 500px;
            height: 500px;
            aspect-ratio: 4/3;
            border-radius: 100%;
            overflow: hidden;
            box-shadow: 0 16px 48px rgba(0,0,0,0.35);
            background: rgba(255,255,255,0.1);

            /* ── PUT YOUR HERO BANNER IMAGE HERE ──
               Replace the placeholder below with an <img> tag:
               <img src="images/hero-banner.jpg" alt="Crochet Blooms Banner" style="width:100%;height:100%;object-fit:cover;">
               Recommended: Use your actual banner/bouquet photo (like the one shown in the mobile design)
            */
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: rgba(255,255,255,0.5);
            font-size: 0.85rem;
            text-align: center;
            gap: 8px;
        }

        .hero-image-frame i {
            font-size: 2.5rem;
            opacity: 0.4;
        }

        .hero-brand-badge {
            position: absolute;
            bottom: 60px;
            right: 60px;
            background: var(--white);
            border-radius: 14px;
            padding: 12px 18px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            font-size: 0.78rem;
            color: var(--brown-dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── SEARCH BAR ── */
        .search-section {
            background: var(--brown-dark);
            padding-top: 24px;
            padding-bottom: 24px;
        }

        .search-wrapper {
            max-width: 640px;
            margin: 0 auto;
            position: relative;
            padding: 0 20px;
        }

        .search-input {
            width: 100%;
            padding: 14px 20px 14px 48px;
            border-radius: 40px;
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            background: var(--white);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            outline: none;
            color: var(--text-dark);
        }

        .search-input::placeholder { color: #aaa; }

        .search-icon {
            position: absolute;
            left: 36px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 1.1rem;
        }

        /* ── MAIN CONTENT LAYOUT ── */
        .main-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* ── USER GREETING (top of content) ── */
        .greeting-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .greeting-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--brown-light);
            overflow: hidden;
            border: 2px solid var(--brown-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.2rem;
            /* ── PUT USER PROFILE PHOTO HERE if logged in ──
               Replace icon with: <img src="user-photo.jpg" style="width:100%;height:100%;object-fit:cover;">
            */
        }

        .greeting-text h6 {
            font-size: 0.78rem;
            color: var(--text-light);
            font-weight: 400;
            margin-bottom: 2px;
        }

        .greeting-text h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .notif-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid var(--cream-dark);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brown-dark);
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: var(--card-shadow);
        }

        .notif-btn:hover {
            background: var(--brown-dark);
            color: var(--white);
        }

        /* ── SECTION HEADERS ── */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .see-all-link {
            color: var(--brown-warm);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s;
        }

        .see-all-link:hover { color: var(--brown-dark); }

        /* ── CATEGORY FILTER PILLS ── */
        .category-pills {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .pill {
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }

        .pill.active {
            background: var(--brown-dark);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(92,51,23,0.3);
        }

        .pill:not(.active) {
            background: var(--white);
            color: var(--text-mid);
            border: 1.5px solid var(--cream-dark);
        }

        .pill:not(.active):hover {
            border-color: var(--brown-light);
            color: var(--brown-dark);
        }

        /* ── PRODUCT GRID ── */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }

        .product-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-hover-shadow);
        }

        .product-img-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: var(--cream-dark);
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-img-wrap img {
            transform: scale(1.06);
        }

        /* ── IMAGE PLACEHOLDER (remove once real images are added) ── */
        .img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--brown-light);
            gap: 8px;
            font-size: 0.8rem;
            text-align: center;
            padding: 16px;
        }

        .img-placeholder i { font-size: 2.5rem; opacity: 0.5; }

        .heart-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--white);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.2s;
            z-index: 2;
        }

        .heart-btn i { color: #ccc; font-size: 0.95rem; transition: color 0.2s; }

        .heart-btn:hover i,
        .heart-btn.liked i { color: #e05c72; }

        .product-info {
            padding: 16px 18px 18px;
        }

        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .product-price {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--brown-warm);
            margin-bottom: 10px;
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sold-count {
            font-size: 0.78rem;
            color: var(--text-light);
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .rating i { color: #F5C27A; font-size: 0.85rem; }

        .add-to-cart-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--brown-dark);
            border: none;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .add-to-cart-btn:hover {
            background: var(--brown-warm);
            transform: scale(1.1);
        }

        /* ── WHY US SECTION ── */
        .why-section {
            background: var(--brown-dark);
            border-radius: 24px;
            padding: 48px 40px;
            margin-bottom: 48px;
            position: relative;
            overflow: hidden;
        }

        .why-section::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        .why-section::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -30px;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
        }

        .why-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 32px;
            position: relative; z-index: 1;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            position: relative; z-index: 1;
        }

        .feature-card {
            text-align: center;
            padding: 24px 16px;
            background: rgba(255,255,255,0.07);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: background 0.2s;
        }

        .feature-card:hover { background: rgba(255,255,255,0.12); }

        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: #F5C27A;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }

        .feature-icon i { font-size: 1.4rem; color: var(--brown-dark); }

        .feature-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 8px;
        }

        .feature-text {
            font-size: 0.83rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.6;
        }

        /* ── CTA BANNER ── */
        .cta-banner {
            background: linear-gradient(135deg, #F5C27A, #E8A855);
            border-radius: 20px;
            padding: 40px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .cta-banner-text h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 6px;
        }

        .cta-banner-text p {
            font-size: 0.9rem;
            color: var(--brown-mid);
        }

        .btn-cta {
            background: var(--brown-dark);
            color: var(--white);
            border: none;
            padding: 13px 30px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-cta:hover {
            background: var(--text-dark);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* ── FOOTER ── */
        footer {
            background: var(--brown-dark);
            color: rgba(255,255,255,0.8);
            padding: 50px 0 24px;
        }

        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--white);
            margin-bottom: 16px;
            font-size: 1.05rem;
        }

        footer p { font-size: 0.88rem; line-height: 1.7; }

        footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.88rem;
            display: block;
            margin-bottom: 6px;
            transition: color 0.2s;
        }

        footer a:hover { color: #F5C27A; }

        footer hr { border-color: rgba(255,255,255,0.1); margin: 24px 0 16px; }

        footer .footer-bottom {
            text-align: center;
            color: rgba(255,255,255,0.45);
            font-size: 0.8rem;
        }

        footer .brand-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        footer .brand-footer i { color: #F5C27A; font-size: 1.2rem; }

        /* ── RESPONSIVENESS ── */
        @media (max-width: 768px) {
            .hero-right { display: none; }
            .hero-left { padding: 40px 24px; }
            .main-content { padding: 28px 16px; }
            .why-section { padding: 32px 20px; }
            .cta-banner { padding: 28px 20px; }
        }
    </style>
</head>
<body>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-flower1"></i> Crochet Blooms
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/products">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/cart">
                        <i class="bi bi-cart3"></i> Cart <span class="nav-cart-badge" data-cart-count>0</span>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/wishlist" id="wishlistLink">
                        <i class="bi bi-heart"></i> Wishlist <span class="nav-wishlist-badge" data-wishlist-count></span>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/orders">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" id="authLink">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── HERO SECTION ── -->
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-6 hero-left">
                    <div class="hero-tagline">🌸 100% Handmade · Made to Order</div>
                    <h1 class="hero-title">Handcrafted<br>Crochet Flowers<br>for Every Occasion</h1>
                    <p class="hero-subtitle">Los Amigos, Tugbok, Davao City, Philippines. Send us a message to place your order!</p>
                    <div>
                        <span class="hero-info-pill"><i class="bi bi-box-seam"></i> MOP · Pickup · Meetup</span>
                        <span class="hero-info-pill"><i class="bi bi-truck"></i> Delivery Pro-Bloom</span>
                    </div>
                    <div class="hero-btns">
                        <a href="/crochet-bloomsv2/products" class="btn-hero-primary">Shop Collection</a>
                        <a href="#explore" class="btn-hero-outline">Explore More</a>
                    </div>
                </div>
                <div class="col-lg-6 hero-right">
                    
                    <div class="hero-image-frame">
                        <img src="/crochet-bloomsv2/images/bannerimages/hero-banner.jpg" alt="Crochet Blooms Banner" style="width:100%;height:800px;object-fit:cover;">
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── SEARCH BAR ── -->
    <div class="search-section">
        <div class="search-wrapper">
            <i class="bi bi-search search-icon"></i>
            <input type="text" id="homeSearchInput" class="search-input" placeholder="Search for flowers, bouquets, keychains..." oninput="searchHomeProducts(this.value)">
        </div>
    </div>

    <!-- ── MAIN CONTENT ── -->
    <div class="main-content" id="explore">

        <!-- Greeting bar -->
        <div class="greeting-bar">
            <div class="greeting-left">
                <div class="user-avatar" id="userAvatar">
                    <img src="/crochet-bloomsv2/images/bannerimages/hero-banner.jpg" alt="Crochet Blooms Banner" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="greeting-text">
                    <h6>Welcome back</h6>
                    <h4 id="greetingName">Guest</h4>
                </div>
            </div>
            <button class="notif-btn">
                <i class="bi bi-bell"></i>
            </button>
        </div>

        <!-- Section header -->
        <div class="section-header">
            <h2 class="section-title">Explore more Blooms</h2>
            <a href="/crochet-bloomsv2/products" class="see-all-link">See All <i class="bi bi-chevron-right"></i></a>
        </div>

        <!-- Category Pills -->
        <div class="category-pills">
            <button class="pill active" onclick="filterProducts('all', this)">All</button>
            <button class="pill" onclick="filterProducts('bouquets', this)">Bouquets</button>
            <button class="pill" onclick="filterProducts('flower', this)">Flower</button>
            <button class="pill" onclick="filterProducts('keychain', this)">Keychains</button>
            <button class="pill" onclick="filterProducts('custom', this)">Custom</button>
        </div>

        <!-- Products Grid -->
        <div class="products-grid" id="productsGrid">
            <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);">
                <i class="bi bi-flower1" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.4;"></i>
                Loading blooms...
            </div>
        </div>

        <!-- ── WHY CHOOSE US ── -->
        <div class="why-section">
            <h2 class="why-title">Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-palette"></i></div>
                    <div class="feature-title">Handcrafted</div>
                    <p class="feature-text">Each flower is meticulously crafted by hand with attention to detail and love.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-leaf"></i></div>
                    <div class="feature-title">Premium Materials</div>
                    <p class="feature-text">We use only the finest quality yarns and materials for our creations.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <div class="feature-title">Fast Delivery</div>
                    <p class="feature-text">We ship your orders quickly and securely to your doorstep.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-gift"></i></div>
                    <div class="feature-title">Perfect Gift</div>
                    <p class="feature-text">Beautiful packaging makes every order special and gift-ready.</p>
                </div>
            </div>
        </div>

        <!-- ── CTA BANNER ── -->
        <div class="cta-banner">
            <div class="cta-banner-text">
                <h3>Ready to Brighten Someone's Day? 🌸</h3>
                <p>Explore our full collection of handcrafted crochet flowers today!</p>
            </div>
            <a href="/crochet-bloomsv2/products" class="btn-cta">Browse Collection</a>
        </div>

    </div><!-- end .main-content -->

    <!-- ── FOOTER ── -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="brand-footer">
                        <i class="bi bi-flower1"></i>
                        <h5 style="margin:0;">Crochet Blooms</h5>
                    </div>
                    <p>Handcrafted crochet flowers for every occasion. Making happiness one flower at a time.</p>
                    <div style="display:flex; gap:12px; margin-top:14px;">
                        <a href="#" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.7);">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.7);">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <a href="/crochet-bloomsv2/products">Shop</a>
                    <a href="#explore">Browse Blooms</a>
                    <a href="/crochet-bloomsv2/orders">My Orders</a>
                    <a href="#">About Us</a>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-envelope" style="margin-right:6px;"></i> vani.hp@gmail.com</p>
                    <p><i class="bi bi-telephone" style="margin-right:6px;"></i> +63 999 123 4567</p>
                    <p><i class="bi bi-geo-alt" style="margin-right:6px;"></i> Los Amigos, Tugbok, Davao City</p>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p id="copyrightText" style="cursor:default;user-select:none;">&copy; 2026 Crochet Blooms. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/crochet-bloomsv2/js/cart.js"></script>
    <script src="/crochet-bloomsv2/js/script.js"></script>
    <script src="/crochet-bloomsv2/js/chatbot.js"></script>
    <script>
        function safeHtml(str) {
            return String(str || '')
                .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
                .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
        }

        // Navigate to product detail page
        function cardClick(e, productId) {
            if (e.target.closest('.heart-btn') || e.target.closest('.add-to-cart-btn')) return;
            window.location.href = `/crochet-bloomsv2/product?id=${productId}`;
        }

        // Auth-gated add-to-cart from home cards
        function homeAddToCart(name, price, productId, imgUrl) {
            requireAuth(() => {
                cart.addItem(productId, name, price, 1, imgUrl || '');
            });
        }

        // Load products from API and render them
        function loadHomepageProducts(category) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);"><i class="bi bi-flower1" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.4;"></i>Loading blooms...</div>';

            const params = new URLSearchParams({ action: 'list', limit: 8 });
            if (category) params.set('category', category);

            fetch('/crochet-bloomsv2/api/products.php?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data.products?.length) {
                        grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);">No products found in this category.</div>';
                        return;
                    }
                    grid.innerHTML = data.data.products.map(p => {
                        const img   = p.Product_Image
                            ? `/crochet-bloomsv2/images/products/${p.Product_Image}`
                            : `/crochet-bloomsv2/images/products/Bloom.jpeg`;
                        const name  = p.Product_Name || '';
                        const price = parseFloat(p.Base_Price || 0);
                        const id    = p.Product_ID;
                        return `
                        <div class="product-card" onclick="cardClick(event,${id})">
                            <div class="product-img-wrap">
                                <img src="${safeHtml(img)}" alt="${safeHtml(name)}" style="width:100%;height:100%;object-fit:cover;">
                                <button class="heart-btn" data-product-id="${id}"
                                    onclick="event.stopPropagation(); toggleWishlist(${id},'${safeHtml(name)}',${price},'${safeHtml(img)}')">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                            <div class="product-info">
                                <div class="product-name">${safeHtml(name)}</div>
                                <div class="product-price">₱${price.toLocaleString('en-PH',{minimumFractionDigits:2})}</div>
                                <div class="product-meta">
                                    <span class="sold-count"></span>
                                    <div class="rating"><i class="bi bi-star-fill"></i> 5.0</div>
                                    <button class="add-to-cart-btn" title="Add to cart"
                                        onclick="event.stopPropagation(); homeAddToCart('${safeHtml(name)}',${price},${id},'${img}')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>`;
                    }).join('');
                    if (typeof initHeartButtons === 'function') initHeartButtons();
                })
                .catch(() => {
                    grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);">Could not load products.</div>';
                });
        }

        // Search products
        let _searchTimer;
        function searchHomeProducts(query) {
            clearTimeout(_searchTimer);
            _searchTimer = setTimeout(() => {
                const q = query.trim();
                if (!q) { loadHomepageProducts(''); return; }
                const grid = document.getElementById('productsGrid');
                grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);"><i class="bi bi-search" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.4;"></i>Searching...</div>';
                fetch('/crochet-bloomsv2/api/products.php?action=search&q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        if (data.status !== 'success' || !data.data.products?.length) {
                            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);">No products found.</div>';
                            return;
                        }
                        grid.innerHTML = data.data.products.map(p => {
                            const img   = p.Product_Image
                                ? `/crochet-bloomsv2/images/products/${p.Product_Image}`
                                : `/crochet-bloomsv2/images/products/Bloom.jpeg`;
                            const name  = p.Product_Name || '';
                            const price = parseFloat(p.Base_Price || 0);
                            const id    = p.Product_ID;
                            return `
                            <div class="product-card" onclick="cardClick(event,${id})">
                                <div class="product-img-wrap">
                                    <img src="${safeHtml(img)}" alt="${safeHtml(name)}" style="width:100%;height:100%;object-fit:cover;">
                                    <button class="heart-btn" data-product-id="${id}"
                                        onclick="event.stopPropagation(); toggleWishlist(${id},'${safeHtml(name)}',${price},'${safeHtml(img)}')">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>
                                <div class="product-info">
                                    <div class="product-name">${safeHtml(name)}</div>
                                    <div class="product-price">₱${price.toLocaleString('en-PH',{minimumFractionDigits:2})}</div>
                                    <div class="product-meta">
                                        <span class="sold-count"></span>
                                        <div class="rating"><i class="bi bi-star-fill"></i> 5.0</div>
                                        <button class="add-to-cart-btn" title="Add to cart"
                                            onclick="event.stopPropagation(); homeAddToCart('${safeHtml(name)}',${price},${id},'${img}')">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>`;
                        }).join('');
                        if (typeof initHeartButtons === 'function') initHeartButtons();
                    })
                    .catch(() => {
                        grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--brown-light);">Search failed.</div>';
                    });
            }, 350);
        }

        // Category filter — now calls API
        function filterProducts(category, btn) {
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            loadHomepageProducts(category === 'all' ? '' : category);
        }

        // Update home greeting from auth state
        document.addEventListener('DOMContentLoaded', () => {
            const stored = localStorage.getItem('cb_username');
            if (stored) document.getElementById('greetingName').textContent = stored;
            loadHomepageProducts('');
        });

        // Hidden admin login — triple-click the copyright text
        (function() {
            let _clicks = 0, _timer;
            document.getElementById('copyrightText').addEventListener('click', () => {
                _clicks++;
                if (_clicks === 1) _timer = setTimeout(() => _clicks = 0, 2000);
                if (_clicks >= 3) {
                    clearTimeout(_timer);
                    _clicks = 0;
                    window.location.href = '/crochet-bloomsv2/admin/login.php';
                }
            });
        })();
    </script>
</body>
</html>