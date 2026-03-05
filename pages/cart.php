<?php
/**
 * SHOPPING CART PAGE
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/cart.css">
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
                    <li class="nav-item"><a class="nav-link active-link" href="/crochet-bloomsv2/cart">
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

    <!-- ── PAGE BANNER ── -->
    <div class="page-banner">
        <div class="container page-banner-content">
            <h1><i class="bi bi-cart3" style="font-size:1.6rem; opacity:0.8;"></i> Shopping Cart</h1>
            <p>Review your selected items before checkout</p>
        </div>
    </div>

    <!-- ── CART CONTENT ── -->
    <div class="container py-5">
        <div class="cart-container">

            <!-- Cart Items -->
            <div class="cart-items-section">
                <div class="cart-select-bar" id="cartSelectBar" style="display:none;">
                    <label>
                        <input type="checkbox" class="cart-item-checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this.checked)">
                        Select All
                    </label>
                    <span id="selectedCount" style="margin-left:auto; color:var(--brown-warm,#9B5E2A); font-weight:600;"></span>
                </div>
                <div id="cartItems">
                    <div class="empty-cart">
                        <div class="empty-icon"><i class="bi bi-cart3"></i></div>
                        <p class="empty-text">Your cart is empty</p>
                        <a href="/crochet-bloomsv2/products" class="continue-shopping">Continue Shopping</a>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <h4 class="summary-title">Order Summary</h4>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span class="summary-value" id="subtotal">₱0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="summary-value">₱50.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax (12%)</span>
                    <span class="summary-value" id="tax">₱0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="summary-value price" id="total">₱50.00</span>
                </div>

                <button class="checkout-btn" onclick="goToCheckout()">
                    <i class="bi bi-lock-fill"></i> Proceed to Checkout
                </button>
                <button class="continue-btn" onclick="window.location.href='/crochet-bloomsv2/products'">
                    <i class="bi bi-arrow-left"></i> Continue Shopping
                </button>
            </div>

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
        const SHIPPING_COST = 50;
        const TAX_RATE = 0.12;

        // Track which product IDs are selected for checkout
        let selectedIds = new Set();
        let cartInitialized = false;

        function goToCheckout() {
            const selected = cart.getItems().filter(i => selectedIds.has(String(i.product_id)));
            if (!selected || selected.length === 0) {
                cart.showNotification('Select at least one item to checkout!', 'error');
                return;
            }
            // Store selected items for checkout page
            sessionStorage.setItem('cb_checkout_items', JSON.stringify(selected));
            window.location.href = '/crochet-bloomsv2/checkout';
        }

        // Map product ID → image filename (fallback for older products)
        const legacyImages = {
            1: 'Bloom.jpeg', 2: 'Rosa.jpg',    3: 'Sunny.jpeg',
            4: 'Bloom2.jpg', 5: 'MyMelody.jpg', 6: 'Meadow.jpg',
            7: 'Peony.jpg',  8: 'Golden.jpg'
        };

        function getProductImage(item) {
            if (item.image_url) return item.image_url;
            const file = legacyImages[item.product_id] || 'Bloom.jpeg';
            return '/crochet-bloomsv2/images/products/' + file;
        }

        function toggleSelectAll(checked) {
            const items = cart.getItems();
            items.forEach(i => {
                const id = String(i.product_id);
                if (checked) selectedIds.add(id); else selectedIds.delete(id);
            });
            document.querySelectorAll('.cart-item-cb').forEach(cb => { cb.checked = checked; });
            document.querySelectorAll('.cart-item').forEach(row => row.classList.toggle('deselected', !checked));
            syncSelectAllState();
            updateSelectionUI();
        }

        function toggleItemSelection(id, checked) {
            const sid = String(id);
            if (checked) selectedIds.add(sid); else selectedIds.delete(sid);
            const row = document.querySelector(`.cart-item[data-product-id="${id}"]`);
            if (row) row.classList.toggle('deselected', !checked);
            syncSelectAllState();
            updateSelectionUI();
        }

        function syncSelectAllState() {
            const items = cart.getItems();
            const allSelected = items.length > 0 && items.every(i => selectedIds.has(String(i.product_id)));
            const someSelected = items.some(i => selectedIds.has(String(i.product_id)));
            const cb = document.getElementById('selectAllCheckbox');
            cb.checked = allSelected;
            cb.indeterminate = !allSelected && someSelected;
        }

        function updateSelectionUI() {
            const items = cart.getItems();
            const selCount = items.filter(i => selectedIds.has(String(i.product_id)));
            document.getElementById('selectedCount').textContent =
                selCount.length + ' of ' + items.length + ' selected';
            updateCartSummary(selCount);
        }

        // Render all cart items
        function renderCartItems() {
            const items = cart.getItems();
            const container = document.getElementById('cartItems');
            const selectBar = document.getElementById('cartSelectBar');

            if (!items || items.length === 0) {
                selectBar.style.display = 'none';
                selectedIds.clear();
                container.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-icon"><i class="bi bi-cart3"></i></div>
                        <p class="empty-text">Your cart is empty</p>
                        <a href="/crochet-bloomsv2/products" class="continue-shopping">Continue Shopping</a>
                    </div>`;
                updateCartSummary([]);
                return;
            }

            selectBar.style.display = 'flex';

            if (!cartInitialized) {
                // First render: select all items by default
                items.forEach(i => selectedIds.add(String(i.product_id)));
                cartInitialized = true;
            } else {
                // Re-render: remove IDs that are no longer in cart, preserve user selections
                const currentIds = new Set(items.map(i => String(i.product_id)));
                for (const id of [...selectedIds]) {
                    if (!currentIds.has(id)) selectedIds.delete(id);
                }
            }

            container.innerHTML = items.map(item => {
                const sid = String(item.product_id);
                const checked = selectedIds.has(sid);
                return `
                <div class="cart-item${checked ? '' : ' deselected'}" data-product-id="${item.product_id}">
                    <input type="checkbox" class="cart-item-checkbox cart-item-cb"
                           ${checked ? 'checked' : ''}
                           onchange="toggleItemSelection(${item.product_id}, this.checked)">
                    <div class="item-thumbnail">
                        <img src="${getProductImage(item)}" alt="${item.product_name}" onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                    </div>
                    <div class="item-details">
                        <div class="item-name">${item.product_name}</div>
                        <div class="item-price">₱${parseFloat(item.price).toFixed(2)}</div>
                    </div>
                    <div class="item-quantity">
                        <button class="qty-btn" onclick="decrementQty(${item.product_id})">−</button>
                        <input type="number" class="qty-input" value="${item.quantity}" min="1"
                               data-product-id="${item.product_id}"
                               onchange="updateQtyInput(${item.product_id}, this.value)">
                        <button class="qty-btn" onclick="incrementQty(${item.product_id})">+</button>
                    </div>
                    <div class="item-subtotal">
                        ₱${(parseFloat(item.price) * item.quantity).toFixed(2)}
                    </div>
                    <button class="remove-btn" onclick="removeItem(${item.product_id})" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>`;
            }).join('');

            syncSelectAllState();
            updateSelectionUI();
        }

        // Update the summary totals (pass only selected items)
        function updateCartSummary(items) {
            const subtotal = (items || []).reduce((s, i) => s + parseFloat(i.price) * i.quantity, 0);
            const tax      = subtotal * TAX_RATE;
            const total    = subtotal + tax + SHIPPING_COST;

            document.getElementById('subtotal').textContent = '₱' + subtotal.toFixed(2);
            document.getElementById('tax').textContent      = '₱' + tax.toFixed(2);
            document.getElementById('total').textContent    = '₱' + total.toFixed(2);
        }

        // Quantity controls
        function incrementQty(id) {
            const qty = parseInt(document.querySelector(`.cart-item[data-product-id="${id}"] .qty-input`).value) || 0;
            cart.updateQuantity(id, qty + 1);
            renderCartItems();
        }

        function decrementQty(id) {
            const qty = parseInt(document.querySelector(`.cart-item[data-product-id="${id}"] .qty-input`).value) || 0;
            if (qty > 1) { cart.updateQuantity(id, qty - 1); renderCartItems(); }
        }

        function updateQtyInput(id, val) {
            const n = parseInt(val) || 1;
            if (n >= 1) { cart.updateQuantity(id, n); renderCartItems(); }
        }

        function removeItem(id) {
            selectedIds.delete(String(id));
            cart.removeItem(id);
            renderCartItems();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderCartItems();
            window.addEventListener('cartUpdated', renderCartItems);
        });
    </script>
</body>
</html>
