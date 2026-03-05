<?php
/**
 * PROFILE PAGE
 * Customer profile: edit info, view orders, view favorites
 */

if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/profile.css">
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
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/wishlist" id="wishlistLink">
                        <i class="bi bi-heart"></i> Wishlist <span class="nav-wishlist-badge" data-wishlist-count></span>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="/crochet-bloomsv2/orders">Orders</a></li>
                    <li class="nav-item"><a class="nav-link active-link" href="/crochet-bloomsv2/profile" id="authLink">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── PAGE BANNER ── -->
    <div class="page-banner">
        <div class="page-banner-content">
            <h1 class="page-banner-title"><i class="bi bi-person-circle"></i> My Profile</h1>
            <p class="page-banner-sub">Manage your account, orders, and favorites</p>
        </div>
    </div>

    <!-- ── NOT LOGGED IN STATE ── -->
    <div id="notLoggedIn" style="display:none; text-align:center; padding:60px 20px;">
        <i class="bi bi-lock" style="font-size:3rem; color:var(--brown-light); display:block; margin-bottom:16px;"></i>
        <h3 style="color:var(--brown-dark); font-family:'Playfair Display',serif;">Please log in to view your profile</h3>
        <p style="color:var(--text-light); margin-bottom:24px;">Access your orders, favorites, and account settings.</p>
        <button class="profile-save-btn" onclick="showLoginModal()">Sign In</button>
    </div>

    <!-- ── PROFILE LAYOUT ── -->
    <div class="container" id="profileLayout" style="display:none;">
        <div class="profile-layout">

            <!-- LEFT SIDEBAR -->
            <aside class="profile-sidebar">
                <div class="profile-avatar-wrap" onclick="document.getElementById('avatarInput').click()" title="Change photo">
                    <div class="profile-avatar" id="sidebarAvatar">?</div>
                    <div class="avatar-edit-overlay"><i class="bi bi-camera-fill"></i></div>
                </div>
                <input type="file" id="avatarInput" accept="image/*" onchange="uploadAvatar(this)">
                <p class="profile-sidebar-name" id="sidebarName">Loading…</p>
                <p class="profile-sidebar-email" id="sidebarEmail"></p>

                <nav class="profile-nav">
                    <button class="profile-nav-btn active" onclick="switchTab('tabProfile', this)">
                        <i class="bi bi-person"></i> My Profile
                    </button>
                    <button class="profile-nav-btn" onclick="switchTab('tabOrders', this)">
                        <i class="bi bi-bag"></i> My Orders
                    </button>
                    <button class="profile-nav-btn" onclick="switchTab('tabFavorites', this)">
                        <i class="bi bi-heart"></i> My Favorites
                    </button>
                </nav>
            </aside>

            <!-- RIGHT CONTENT -->
            <main class="profile-content">

                <!-- TAB: MY PROFILE -->
                <div class="profile-tab-panel active" id="tabProfile">
                    <div class="profile-card">
                        <h2 class="profile-card-title"><i class="bi bi-person-lines-fill"></i> Account Information</h2>
                        <form class="profile-form" id="profileForm" onsubmit="saveProfile(event)">
                            <div class="form-row">
                                <div>
                                    <label>Full Name</label>
                                    <input type="text" id="fieldName" name="name" placeholder="Your full name" required>
                                </div>
                                <div>
                                    <label>Display Name / Username</label>
                                    <input type="text" id="fieldUsername" name="username" placeholder="e.g. crochet_lover">
                                </div>
                            </div>
                            <div class="form-row">
                                <div>
                                    <label>Email Address</label>
                                    <input type="email" id="fieldEmail" name="email" readonly>
                                </div>
                                <div>
                                    <label>Phone Number</label>
                                    <input type="tel" id="fieldPhone" name="phone" placeholder="+63 9XX XXX XXXX">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-full">
                                    <label>Delivery Address</label>
                                    <textarea id="fieldAddress" name="address" placeholder="Street, Barangay, City"></textarea>
                                </div>
                            </div>
                            <button type="submit" class="profile-save-btn" id="saveInfoBtn">
                                <i class="bi bi-check-circle"></i> Save Changes
                            </button>
                            <div class="profile-form-msg" id="profileMsg"></div>
                        </form>
                    </div>

                    <!-- Avatar hint card -->
                    <div class="profile-card" style="padding:18px 24px;">
                        <p style="margin:0; font-size:0.88rem; color:var(--text-light);">
                            <i class="bi bi-camera" style="color:var(--brown-warm);"></i>
                            To change your profile photo, click on your avatar image on the left.
                            Accepted formats: JPG, PNG, GIF, WEBP (max 2 MB).
                        </p>
                    </div>
                </div>

                <!-- TAB: MY ORDERS -->
                <div class="profile-tab-panel" id="tabOrders">
                    <div class="profile-card">
                        <h2 class="profile-card-title"><i class="bi bi-bag-check"></i> Order History</h2>
                        <div id="ordersLoading" style="text-align:center; padding:30px; color:var(--text-light);">
                            <div class="spinner-border spinner-border-sm" role="status"></div> Loading orders…
                        </div>
                        <div class="prof-order-list" id="ordersList" style="display:none;"></div>
                    </div>
                </div>

                <!-- TAB: MY FAVORITES -->
                <div class="profile-tab-panel" id="tabFavorites">
                    <div class="profile-card">
                        <h2 class="profile-card-title"><i class="bi bi-heart-fill"></i> My Favorites</h2>
                        <div class="prof-fav-grid" id="favGrid"></div>
                    </div>
                </div>

            </main>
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
                    <a href="/crochet-bloomsv2/orders">My Orders</a>
                    <a href="/crochet-bloomsv2/profile">My Profile</a>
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
                <p>&copy; 2026 Crochet Blooms. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/crochet-bloomsv2/js/cart.js"></script>
    <script src="/crochet-bloomsv2/js/script.js"></script>
    <script src="/crochet-bloomsv2/js/chatbot.js"></script>
    <script>
        const API = '/crochet-bloomsv2/api';

        const PRODUCT_IMAGES = {
            1: '/crochet-bloomsv2/images/products/Bloom.jpeg',
            2: '/crochet-bloomsv2/images/products/Rosa.jpg',
            3: '/crochet-bloomsv2/images/products/Sunny.jpeg',
            4: '/crochet-bloomsv2/images/products/Bloom2.jpg',
            5: '/crochet-bloomsv2/images/products/MyMelody.jpg',
            6: '/crochet-bloomsv2/images/products/Meadow.jpg',
            7: '/crochet-bloomsv2/images/products/Peony.jpg',
            8: '/crochet-bloomsv2/images/products/Golden.jpg'
        };

        // ── AUTH GATE ─────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            whenAuthReady(user => {
                if (!user) {
                    document.getElementById('notLoggedIn').style.display = 'block';
                } else {
                    document.getElementById('profileLayout').style.display = 'block';
                    loadProfile();
                }
            });
        });

        // ── TAB SWITCHING ─────────────────────────────────────────────
        function switchTab(tabId, btn) {
            document.querySelectorAll('.profile-tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.profile-nav-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            btn.classList.add('active');

            if (tabId === 'tabOrders') loadOrders();
            if (tabId === 'tabFavorites') renderFavorites();
        }

        // ── LOAD PROFILE ──────────────────────────────────────────────
        function loadProfile() {
            fetch(`${API}/profile.php?action=get`)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') return;
                    const d = data.data;

                    // Sidebar
                    document.getElementById('sidebarName').textContent  = d.name;
                    document.getElementById('sidebarEmail').textContent = d.email;

                    // Avatar
                    updateAvatarDisplay(d.avatar);

                    // Form fields
                    document.getElementById('fieldName').value     = d.name     || '';
                    document.getElementById('fieldUsername').value = d.username || '';
                    document.getElementById('fieldEmail').value    = d.email    || '';
                    document.getElementById('fieldPhone').value    = d.phone    || '';
                    document.getElementById('fieldAddress').value  = d.address  || '';
                });
        }

        function updateAvatarDisplay(avatarUrl) {
            const wrap = document.getElementById('sidebarAvatar');
            if (avatarUrl) {
                wrap.outerHTML = `<img src="${avatarUrl}" class="profile-avatar-img" id="sidebarAvatar" alt="Profile photo" onclick="document.getElementById('avatarInput').click()">`;
            } else {
                const user = getAuthUser();
                const ini  = user ? (user.customer_name || '?').trim().split(/\s+/).map(w=>w[0]).join('').toUpperCase().slice(0,2) : '?';
                const existing = document.getElementById('sidebarAvatar');
                if (existing) existing.textContent = ini;
            }
        }

        // ── SAVE PROFILE ──────────────────────────────────────────────
        function saveProfile(e) {
            e.preventDefault();
            const btn = document.getElementById('saveInfoBtn');
            const msg = document.getElementById('profileMsg');
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving…';
            msg.className = 'profile-form-msg';

            const fd = new FormData(e.target);
            fetch(`${API}/profile.php?action=update-info`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name:     fd.get('name'),
                    username: fd.get('username'),
                    phone:    fd.get('phone'),
                    address:  fd.get('address'),
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    msg.textContent = 'Profile updated successfully!';
                    msg.className   = 'profile-form-msg success';
                    document.getElementById('sidebarName').textContent = data.data.name;
                    cart.showNotification('Profile updated!', 'success');
                } else {
                    msg.textContent = data.message || 'Update failed.';
                    msg.className   = 'profile-form-msg error';
                }
            })
            .catch(() => {
                msg.textContent = 'Network error. Please try again.';
                msg.className   = 'profile-form-msg error';
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
                setTimeout(() => { msg.className = 'profile-form-msg'; }, 4000);
            });
        }

        // ── UPLOAD AVATAR ─────────────────────────────────────────────
        function uploadAvatar(input) {
            if (!input.files || !input.files[0]) return;
            const wrap = document.getElementById('sidebarAvatar') || document.querySelector('.profile-avatar-img');
            if (wrap) wrap.classList.add('avatar-uploading');

            const fd = new FormData();
            fd.append('avatar', input.files[0]);

            fetch(`${API}/profile.php?action=upload-avatar`, { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        updateAvatarDisplay(data.data.avatar);
                        // Update navbar avatar immediately
                        const navImg = document.querySelector('.nav-avatar-img');
                        if (navImg) navImg.src = data.data.avatar;
                        const npmImg = document.querySelector('.npm-avatar-img');
                        if (npmImg) npmImg.src = data.data.avatar;
                        cart.showNotification('Profile photo updated!', 'success');
                    } else {
                        cart.showNotification(data.message || 'Upload failed.', 'error');
                    }
                })
                .catch(() => cart.showNotification('Upload failed. Try again.', 'error'))
                .finally(() => {
                    const w = document.getElementById('sidebarAvatar') || document.querySelector('.profile-avatar-img');
                    if (w) w.classList.remove('avatar-uploading');
                    input.value = '';
                });
        }

        // ── LOAD ORDERS ───────────────────────────────────────────────
        function loadOrders() {
            const list    = document.getElementById('ordersList');
            const loading = document.getElementById('ordersLoading');
            if (list.dataset.loaded) return;

            fetch(`${API}/orders.php?action=list`)
                .then(r => r.json())
                .then(data => {
                    loading.style.display = 'none';
                    list.style.display = 'flex';
                    list.dataset.loaded = '1';

                    if (data.status !== 'success' || !data.data || data.data.length === 0) {
                        list.innerHTML = `
                            <div class="prof-orders-empty">
                                <i class="bi bi-bag-x"></i>
                                <p>No orders yet. <a href="/crochet-bloomsv2/products" style="color:var(--brown-warm);">Start shopping!</a></p>
                            </div>`;
                        return;
                    }

                    list.innerHTML = data.data.map(o => `
                        <div class="prof-order-card">
                            <div class="prof-order-icon"><i class="bi bi-bag"></i></div>
                            <div class="prof-order-info">
                                <h6>Order #${o.Order_ID}</h6>
                                <p>${formatOrderDate(o.Order_Date)} &middot; ${o.Quantity} item${o.Quantity != 1 ? 's' : ''}</p>
                            </div>
                            <div class="prof-order-right">
                                <div class="prof-order-amount">₱${parseFloat(o.Total_Amount).toFixed(2)}</div>
                                <span class="order-status-badge status-${o.Order_Status}">${o.Order_Status}</span>
                            </div>
                        </div>
                    `).join('');
                })
                .catch(() => {
                    loading.style.display = 'none';
                    list.style.display = 'flex';
                    list.innerHTML = `<div class="prof-orders-empty"><i class="bi bi-exclamation-circle"></i><p>Could not load orders.</p></div>`;
                });
        }

        function formatOrderDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            return d.toLocaleDateString('en-PH', { year:'numeric', month:'short', day:'numeric' });
        }

        // ── RENDER FAVORITES ──────────────────────────────────────────
        function renderFavorites() {
            const grid = document.getElementById('favGrid');
            if (grid.dataset.loaded) return;
            grid.dataset.loaded = '1';

            const items = getWishlist();
            if (items.length === 0) {
                grid.innerHTML = `
                    <div class="prof-fav-empty">
                        <i class="bi bi-heart"></i>
                        <p>No favorites yet. <a href="/crochet-bloomsv2/products" style="color:var(--brown-warm);">Browse the shop!</a></p>
                    </div>`;
                return;
            }

            grid.innerHTML = items.map(item => {
                const img = item.imageUrl || PRODUCT_IMAGES[item.product_id] || '/crochet-bloomsv2/images/products/Bloom.jpeg';
                return `
                    <div class="prof-fav-card" onclick="window.location='/crochet-bloomsv2/product?id=${item.product_id}'">
                        <img src="${img}" alt="${item.product_name}" class="prof-fav-img" onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                        <div class="prof-fav-body">
                            <p class="prof-fav-name">${item.product_name}</p>
                            <p class="prof-fav-price">₱${parseFloat(item.price).toFixed(2)}</p>
                            <div class="prof-fav-actions">
                                <button class="prof-fav-cart-btn" onclick="event.stopPropagation(); addFavToCart(${item.product_id}, '${item.product_name.replace(/'/g,"\\'")}', ${item.price}, '${item.imageUrl||''}')">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                                <button class="prof-fav-rm-btn" onclick="event.stopPropagation(); removeFavorite(${item.product_id}, this)" title="Remove">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>`;
            }).join('');
        }

        function addFavToCart(id, name, price, imgUrl) {
            cart.addItem(id, name, price, 1, imgUrl || '');
        }

        function removeFavorite(productId, btn) {
            // Remove from wishlist via toggleWishlist (it reads and saves)
            const wishlist = getWishlist();
            const idx = wishlist.findIndex(i => i.product_id == productId);
            if (idx !== -1) {
                wishlist.splice(idx, 1);
                _saveWishlist(wishlist);
            }
            // Remove card from DOM
            const card = btn.closest('.prof-fav-card');
            if (card) card.remove();

            // Show empty state if no more items
            if (getWishlist().length === 0) {
                document.getElementById('favGrid').innerHTML = `
                    <div class="prof-fav-empty">
                        <i class="bi bi-heart"></i>
                        <p>No favorites yet. <a href="/crochet-bloomsv2/products" style="color:var(--brown-warm);">Browse the shop!</a></p>
                    </div>`;
            }
            cart.showNotification('Removed from favorites', 'info');
        }
    </script>
</body>
</html>
