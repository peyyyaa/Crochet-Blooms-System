<?php
/**
 * WISHLIST PAGE - Requires login
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/wishlist.css">
</head>
<body>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/crochet-bloomsv2/">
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
                    <li class="nav-item"><a class="nav-link active-link" href="/crochet-bloomsv2/wishlist" id="wishlistLink">
                        <i class="bi bi-heart"></i> Wishlist <span class="nav-wishlist-badge" data-wishlist-count></span>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/orders">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" id="authLink">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── PAGE BANNER ── -->
    <div class="page-banner">
        <div class="container page-banner-content">
            <h1><i class="bi bi-heart" style="font-size:1.6rem; opacity:0.8;"></i> My Wishlist</h1>
            <p>Your saved crochet favorites</p>
        </div>
    </div>

    <!-- ── CONTENT ── -->
    <div class="container py-5" id="wishlistContent">
        <!-- Filled by JS -->
        <div style="text-align:center; padding:3rem; color:var(--text-light);">
            <i class="bi bi-hourglass-split" style="font-size:2rem;"></i>
            <p style="margin-top:.5rem;">Loading…</p>
        </div>
    </div>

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
                        <a href="https://www.facebook.com/profile.php?id=100094785639159" class="footer-social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/crochetbloomsbyvani" class="footer-social-btn"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <a href="/crochet-bloomsv2/">Home</a>
                    <a href="/crochet-bloomsv2/products">Shop</a>
                    <a href="/crochet-bloomsv2/orders">My Orders</a>
                    <a href="#">About Us</a>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-envelope" style="margin-right:6px;"></i> hello@crochetblooms.ph</p>
                    <p><i class="bi bi-telephone" style="margin-right:6px;"></i> +63 999 123 4567</p>
                    <p><i class="bi bi-geo-alt" style="margin-right:6px;"></i> Los Amigos, Tugbok, Davao City</p>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2026 Crochet Blooms. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/crochet-bloomsv2/js/cart.js"></script>
    <script src="/crochet-bloomsv2/js/script.js"></script>
    <script src="/crochet-bloomsv2/js/chatbot.js"></script>
    <script>
        // Product images map (matches the DB)
        const productImages = {
            1: '../images/products/Bloom.jpeg',
            2: '../images/products/Rosa.jpg',
            3: '../images/products/Sunny.jpeg',
            4: '../images/products/Bloom2.jpg',
            5: '../images/products/MyMelody.jpg',
            6: '../images/products/Meadow.jpg',
            7: '../images/products/Peony.jpg',
            8: '../images/products/Golden.jpg'
        };

        function renderWishlist() {
            const container = document.getElementById('wishlistContent');
            const items = getWishlist();

            if (items.length === 0) {
                container.innerHTML = `
                    <div class="empty-wishlist">
                        <div class="empty-wishlist-icon"><i class="bi bi-heart"></i></div>
                        <h3>Your wishlist is empty</h3>
                        <p>Browse our collection and tap the heart icon to save your favorites!</p>
                        <a href="/crochet-bloomsv2/products" class="btn-browse">
                            <i class="bi bi-shop"></i> Browse Collection
                        </a>
                    </div>`;
                return;
            }

            const cards = items.map(item => {
                const img = item.image || productImages[item.product_id] || '../images/products/Bloom.jpeg';
                return `
                <div class="wishlist-card" id="wcard-${item.product_id}">
                    <div class="wishlist-card-img" onclick="goToProduct(${item.product_id})">
                        <img src="${img}" alt="${item.product_name}">
                        <button class="wishlist-remove-btn" onclick="removeFromWishlist(event, ${item.product_id}, '${item.product_name.replace(/'/g,"\\'")}')">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div class="wishlist-card-info">
                        <div class="wishlist-card-name" onclick="goToProduct(${item.product_id})">${item.product_name}</div>
                        <div class="wishlist-card-price">₱${parseFloat(item.price).toFixed(2)}</div>
                        <button class="wishlist-add-cart-btn"
                            onclick="moveToCart(${item.product_id}, '${item.product_name.replace(/'/g,"\\'")}', ${item.price}, '${item.imageUrl||''}')">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>`;
            }).join('');

            container.innerHTML = `
                <div class="wishlist-header-row">
                    <h4 style="font-family:'Playfair Display',serif; color:var(--text-dark); margin:0;">
                        Saved Items
                    </h4>
                    <span class="wishlist-count">${items.length} item${items.length !== 1 ? 's' : ''}</span>
                </div>
                <div class="wishlist-grid">${cards}</div>`;
        }

        function goToProduct(id) {
            window.location.href = `/crochet-bloomsv2/product?id=${id}`;
        }

        function removeFromWishlist(e, productId, productName) {
            e.stopPropagation();
            requireAuth(() => {
                const wishlist = getWishlist().filter(i => i.product_id != productId);
                localStorage.setItem('cb_wishlist', JSON.stringify(wishlist));
                updateWishlistBadge();
                cart.showNotification(`${productName} removed from wishlist`, 'info');
                renderWishlist();
            });
        }

        function moveToCart(productId, productName, price, imgUrl) {
            cart.addItem(productId, productName, price, 1, imgUrl || '');
        }

        // Show login prompt for guests, wishlist for logged-in users
        whenAuthReady(user => {
            const container = document.getElementById('wishlistContent');
            if (!user) {
                container.innerHTML = `
                    <div class="wishlist-login-prompt">
                        <div class="wishlist-login-icon"><i class="bi bi-heart"></i></div>
                        <h3>Sign in to view your wishlist</h3>
                        <p>Save your favorite crochet blooms and shop them anytime.</p>
                        <button class="btn-login-prompt" onclick="showLoginModal(renderWishlist)">
                            <i class="bi bi-person-circle"></i> Sign In
                        </button>
                    </div>`;
            } else {
                renderWishlist();
            }
        });
    </script>
</body>
</html>
