<?php
/**
 * CHECKOUT PAGE
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/checkout.css">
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
                    <li class="nav-item"><a class="nav-link" href="#" id="authLink">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── PAGE BANNER ── -->
    <div class="page-banner">
        <div class="container page-banner-content">
            <h1><i class="bi bi-bag-check" style="font-size:1.6rem; opacity:0.8;"></i> Checkout</h1>
            <p>Complete your order details below</p>
        </div>
    </div>

    <!-- ── CHECKOUT CONTENT ── -->
    <div class="container py-5">
        <div class="checkout-container">

            <!-- ── CHECKOUT FORM ── -->
            <form class="checkout-form" id="checkoutForm">

                <!-- Step 1: Delivery Info -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-number">1</div>
                        <h3 class="section-title">Delivery Information</h3>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Full Name</label>
                            <input type="text" class="form-input" name="name" placeholder="Juan dela Cruz" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-input" name="email" placeholder="you@email.com" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Phone Number</label>
                            <input type="tel" class="form-input" name="phone" placeholder="09XXXXXXXXX" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Province</label>
                            <select class="form-input" name="province" required>
                                <option value="">Select Province</option>
                                <option>Davao City</option>
                                <option>Metro Manila</option>
                                <option>Cebu</option>
                                <option>Iloilo</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row full">
                        <div class="form-group">
                            <label class="form-label required">Street Address</label>
                            <input type="text" class="form-input" name="address" placeholder="House/Unit No., Street, Barangay" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">City / Municipality</label>
                            <input type="text" class="form-input" name="city" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-input" name="postal_code">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Shipping Method -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-number">2</div>
                        <h3 class="section-title">Shipping Method</h3>
                    </div>

                    <div class="shipping-options">
                        <label class="shipping-option">
                            <input type="radio" name="shipping" value="standard" checked onchange="updateShipping(50)">
                            <div class="shipping-option-content">
                                <div>
                                    <div class="shipping-name"><i class="bi bi-box-seam"></i> Standard Delivery</div>
                                    <div class="shipping-desc">3-5 business days</div>
                                </div>
                                <div class="shipping-price">P50</div>
                            </div>
                        </label>
                        <label class="shipping-option">
                            <input type="radio" name="shipping" value="express" onchange="updateShipping(150)">
                            <div class="shipping-option-content">
                                <div>
                                    <div class="shipping-name"><i class="bi bi-lightning-charge"></i> Express Delivery</div>
                                    <div class="shipping-desc">1-2 business days</div>
                                </div>
                                <div class="shipping-price">P150</div>
                            </div>
                        </label>
                        <label class="shipping-option">
                            <input type="radio" name="shipping" value="pickup" onchange="updateShipping(0)">
                            <div class="shipping-option-content">
                                <div>
                                    <div class="shipping-name"><i class="bi bi-person-check"></i> Pickup / Meetup</div>
                                    <div class="shipping-desc">Los Amigos, Tugbok, Davao City</div>
                                </div>
                                <div class="shipping-price">FREE</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Step 3: Payment Method -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-number">3</div>
                        <h3 class="section-title">Payment Method</h3>
                    </div>

                    <div class="payment-methods">
                        <label class="payment-method-label">
                            <input type="radio" name="payment" value="gcash" checked>
                            <div class="payment-label">
                                <div class="payment-icon"><i class="bi bi-phone"></i></div>
                                <div class="payment-name">GCash</div>
                            </div>
                        </label>
                        <label class="payment-method-label">
                            <input type="radio" name="payment" value="paymaya">
                            <div class="payment-label">
                                <div class="payment-icon"><i class="bi bi-credit-card"></i></div>
                                <div class="payment-name">PayMaya</div>
                            </div>
                        </label>
                        <label class="payment-method-label">
                            <input type="radio" name="payment" value="cod">
                            <div class="payment-label">
                                <div class="payment-icon"><i class="bi bi-box"></i></div>
                                <div class="payment-name">Cash on Delivery</div>
                            </div>
                        </label>
                        <label class="payment-method-label">
                            <input type="radio" name="payment" value="bank">
                            <div class="payment-label">
                                <div class="payment-icon"><i class="bi bi-bank"></i></div>
                                <div class="payment-name">Bank Transfer</div>
                            </div>
                        </label>
                    </div>

                    <div class="form-row full">
                        <div class="form-group">
                            <label class="form-label">Order Notes <span style="font-weight:400;color:var(--text-light);">(Optional)</span></label>
                            <textarea class="form-textarea" name="notes" placeholder="Special instructions, colour preferences, or gift messages..."></textarea>
                        </div>
                    </div>
                </div>

            </form><!-- end #checkoutForm -->

            <!-- ── ORDER SUMMARY ── -->
            <div class="order-summary">
                <h4 class="summary-header">Order Summary</h4>

                <div class="summary-items" id="summaryItems">
                    <p style="color:var(--text-light);font-size:0.9rem;">Loading cart...</p>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span class="summary-value" id="coSubtotal">P0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="summary-value" id="coShipping">P50.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax (12%)</span>
                    <span class="summary-value" id="coTax">P0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="summary-value price" id="coTotal">P50.00</span>
                </div>

                <!-- Linked to form via HTML form= attribute so it works outside the <form> element -->
                <button type="submit" form="checkoutForm" class="place-order-btn">
                    <i class="bi bi-bag-check-fill"></i> Place Order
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
        const TAX_RATE = 0.12;
        let currentShipping = 50;
        let currentOrderId  = null;

        document.addEventListener('DOMContentLoaded', () => {
            loadCheckoutData();
            document.getElementById('checkoutForm').addEventListener('submit', handleCheckoutSubmit);
            // Require login to place an order
            whenAuthReady(user => {
                if (!user) showLoginModal();
            });
        });

        // Use items that were selected in the cart; fall back to all cart items
        function getCheckoutItems() {
            try {
                const stored = sessionStorage.getItem('cb_checkout_items');
                if (stored) {
                    const parsed = JSON.parse(stored);
                    if (Array.isArray(parsed) && parsed.length > 0) return parsed;
                }
            } catch(e) {}
            return cart.getItems();
        }

        function loadCheckoutData() {
            const items = getCheckoutItems();
            if (!items || items.length === 0) {
                cart.showNotification('Your cart is empty! Redirecting...', 'error');
                setTimeout(() => { window.location.href = '/crochet-bloomsv2/products'; }, 2000);
                return;
            }
            renderSummaryItems(items);
            recalcTotals(items);
        }

        function renderSummaryItems(items) {
            document.getElementById('summaryItems').innerHTML = items.map(item => `
                <div class="summary-item">
                    <span class="item-name">${item.product_name}</span>
                    <span class="item-qty">x${item.quantity}</span>
                    <span class="item-subtotal">P${(parseFloat(item.price) * item.quantity).toFixed(2)}</span>
                </div>
            `).join('');
        }

        function recalcTotals(items) {
            items = items || cart.getItems();
            const subtotal = items.reduce((s, i) => s + parseFloat(i.price) * i.quantity, 0);
            const tax      = subtotal * TAX_RATE;
            const total    = subtotal + tax + currentShipping;

            document.getElementById('coSubtotal').textContent = 'P' + subtotal.toFixed(2);
            document.getElementById('coShipping').textContent = currentShipping === 0 ? 'FREE' : 'P' + currentShipping.toFixed(2);
            document.getElementById('coTax').textContent      = 'P' + tax.toFixed(2);
            document.getElementById('coTotal').textContent    = 'P' + total.toFixed(2);
        }

        function updateShipping(cost) {
            currentShipping = cost;
            recalcTotals();
        }

        async function handleCheckoutSubmit(e) {
            e.preventDefault();

            if (!isLoggedIn()) {
                showLoginModal();
                return;
            }

            const cartItems = getCheckoutItems();
            if (!cartItems || cartItems.length === 0) {
                cart.showNotification('Cart is empty!', 'error');
                return;
            }

            const fd      = new FormData(e.target);
            const name    = fd.get('name');
            const email   = fd.get('email');
            const phone   = fd.get('phone');
            const payment = document.querySelector('input[name="payment"]:checked')?.value || 'gcash';

            const subtotal    = cartItems.reduce((s, i) => s + parseFloat(i.price) * i.quantity, 0);
            const tax         = subtotal * TAX_RATE;
            const totalAmount = subtotal + tax + currentShipping;

            const btn = document.querySelector('.place-order-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';

            try {
                const orderRes  = await fetch('/crochet-bloomsv2/api/orders.php?action=create', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        customer_name:  name,
                        customer_email: email,
                        customer_phone: phone,
                        total_amount:   totalAmount,
                        items: cartItems.map(i => ({ product_id: i.product_id, quantity: i.quantity }))
                    })
                });
                const orderText = await orderRes.text();
                let orderData;
                try { orderData = JSON.parse(orderText); }
                catch(e) { console.error('Orders API raw response:', orderText); throw new Error('Invalid server response from orders API'); }

                if (orderData.status !== 'success') {
                    cart.showNotification('Order failed: ' + orderData.message, 'error');
                    resetBtn(btn); return;
                }
                currentOrderId = orderData.data.order_id;

                const payRes  = await fetch('/crochet-bloomsv2/api/payment.php?action=process', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order_id: currentOrderId, payment_method: payment, total_amount: totalAmount })
                });
                const payText = await payRes.text();
                let payData;
                try { payData = JSON.parse(payText); }
                catch(e) { console.error('Payment API raw response:', payText); throw new Error('Invalid server response from payment API'); }

                if (payData.status !== 'success') {
                    cart.showNotification('Payment failed: ' + payData.message, 'error');
                    resetBtn(btn); return;
                }

                if (payData.data.requires_proof) {
                    resetBtn(btn);
                    showProofModal(payData.data.transaction_id, payment, currentOrderId);
                } else {
                    completeCheckout();
                }

            } catch (err) {
                console.error('Checkout error:', err);
                cart.showNotification('An error occurred: ' + err.message, 'error');
                resetBtn(btn);
            }
        }

        function resetBtn(btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-bag-check-fill"></i> Place Order';
        }

        function showProofModal(transactionId, method, orderId) {
            const modalHtml = `
                <div class="modal fade" id="proofModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background:var(--brown-dark);">
                                <h5 class="modal-title" style="color:#fff;font-family:'Playfair Display',serif;">Upload Payment Proof</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-1">Transaction ID: <strong>${transactionId}</strong></p>
                                <p class="mb-3 text-muted">Upload your <strong>${method.toUpperCase()}</strong> payment screenshot.</p>
                                <form id="proofUploadForm">
                                    <div class="mb-3">
                                        <label class="form-label">Payment Screenshot</label>
                                        <input type="file" class="form-control" name="proof" accept="image/*" required>
                                    </div>
                                    <button type="submit" class="place-order-btn" style="width:100%;">
                                        <i class="bi bi-upload"></i> Upload and Complete Order
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>`;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const bsModal = new bootstrap.Modal(document.getElementById('proofModal'));
            bsModal.show();

            document.getElementById('proofUploadForm').onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData();
                fd.append('payment_proof', e.target.querySelector('[name="proof"]').files[0]);
                fd.append('transaction_id', transactionId);
                const res  = await fetch('/crochet-bloomsv2/api/payment.php?action=upload-proof', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.status === 'success') { bsModal.hide(); completeCheckout(); }
                else cart.showNotification('Upload failed: ' + data.message, 'error');
            };
        }

        function completeCheckout() {
            // Remove only the items that were checked out
            const checkedOut = getCheckoutItems();
            checkedOut.forEach(i => cart.removeItem(i.product_id));
            sessionStorage.removeItem('cb_checkout_items');
            cart.showNotification('Order placed successfully!', 'success');
            setTimeout(() => { window.location.href = '/crochet-bloomsv2/orders'; }, 2000);
        }
    </script>
</body>
</html>
