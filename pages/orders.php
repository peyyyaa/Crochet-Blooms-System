<?php
/**
 * CUSTOMER ORDERS PAGE
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/orders.css">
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
                    <li class="nav-item"><a class="nav-link active-link" href="/crochet-bloomsv2/orders">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" id="authLink">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── PAGE BANNER ── -->
    <div class="page-banner">
        <div class="container page-banner-content">
            <h1><i class="bi bi-bag" style="font-size:1.6rem; opacity:0.8;"></i> My Orders</h1>
            <p>Track and manage all your Crochet Blooms orders</p>
        </div>
    </div>

    <!-- ── ORDERS CONTENT ── -->
    <div class="container py-5">

        <!-- Status Filter -->
        <div class="orders-filters">
            <div class="filter-group">
                <label class="filter-label"><i class="bi bi-funnel"></i> Filter by Status:</label>
                <select class="filter-select" id="statusFilter" onchange="filterOrders(this.value)">
                    <option value="">All Orders</option>
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <!-- Orders List -->
        <div class="orders-list" id="ordersList">
            <div style="text-align:center; padding:3rem;">
                <i class="bi bi-hourglass-split" style="font-size:2rem; color:var(--text-light);"></i>
                <p style="color:var(--text-light); margin-top:0.5rem;">Loading orders...</p>
            </div>
        </div>

    </div>

    <!-- ── ORDER DETAIL MODAL ── -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background:var(--brown-dark);">
                    <h5 class="modal-title" style="color:#fff; font-family:'Playfair Display',serif;">Order Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetailBody">Loading...</div>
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
                        <a href="#" class="footer-social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="footer-social-btn"><i class="bi bi-instagram"></i></a>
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
        let allOrders = [];

        function escHtml(s) {
            return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function getStatusClass(status) {
            const map = {
                'Pending':    'status-pending',
                'Processing': 'status-processing',
                'Shipped':    'status-shipped',
                'Delivered':  'status-delivered',
                'Cancelled':  'status-cancelled'
            };
            return map[status] || 'status-pending';
        }

        function renderOrders(orders) {
            const container = document.getElementById('ordersList');
            if (!orders || orders.length === 0) {
                container.innerHTML = `
                    <div class="no-orders">
                        <div class="no-orders-icon"><i class="bi bi-box-seam"></i></div>
                        <p class="no-orders-text">No orders found</p>
                        <a href="/crochet-bloomsv2/products" class="shop-now-btn">Start Shopping</a>
                    </div>`;
                return;
            }

            container.innerHTML = orders.map(o => {
                const items = o.items || [];
                const previewItems = items.slice(0, 3);
                const extra = items.length - 3;
                const thumbs = previewItems.map(item => {
                    const img = item.product_image
                        ? `/crochet-bloomsv2/images/products/${item.product_image}`
                        : `/crochet-bloomsv2/images/products/Bloom.jpeg`;
                    return `<img src="${escHtml(img)}" alt="${escHtml(item.product_name)}"
                        style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.12);"
                        onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">`;
                }).join('');
                const extraBadge = extra > 0
                    ? `<div style="width:52px;height:52px;border-radius:8px;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:var(--brown-warm);">+${extra}</div>`
                    : '';
                const itemLabel = items.length === 1
                    ? escHtml(items[0].product_name)
                    : `${items.length} items`;

                return `
                <div class="order-card" data-status="${o.Order_Status}" onclick="viewOrderDetails(${o.Order_ID})" style="cursor:pointer;">
                    <div class="order-header">
                        <div class="order-info">
                            <div class="order-label">Order ID</div>
                            <div class="order-value order-id">#${o.Order_ID}</div>
                        </div>
                        <div class="order-info">
                            <div class="order-label">Date</div>
                            <div class="order-value">${new Date(o.Order_Date).toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'})}</div>
                        </div>
                        <div class="order-info">
                            <div class="order-label">Status</div>
                            <div class="order-status-badge ${getStatusClass(o.Order_Status)}">${o.Order_Status}</div>
                        </div>
                        <div class="order-info">
                            <div class="order-label">Total</div>
                            <div class="order-value">₱${parseFloat(o.Total_Amount).toFixed(2)}</div>
                        </div>
                    </div>

                    <div class="order-items">
                        <div class="items-title">${items.length} item${items.length !== 1 ? 's' : ''}</div>
                        <div style="display:flex;align-items:center;gap:8px;margin-top:8px;flex-wrap:wrap;">
                            ${thumbs}${extraBadge}
                            <div style="font-size:13px;color:var(--text-light);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:180px;">${itemLabel}</div>
                        </div>
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            <span class="total-label">Order Total</span>
                            <span class="total-amount">₱${parseFloat(o.Total_Amount).toFixed(2)}</span>
                        </div>
                        <div class="order-actions">
                            <button class="action-btn view-details-btn" onclick="event.stopPropagation(); viewOrderDetails(${o.Order_ID})">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                            ${o.Order_Status === 'Delivered'
                                ? `<button class="action-btn reorder-btn" onclick="event.stopPropagation(); reorder(${o.Order_ID})"><i class="bi bi-arrow-repeat"></i> Reorder</button>`
                                : ''}
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        function loadOrders() {
            fetch('/crochet-bloomsv2/api/orders.php?action=list')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        allOrders = data.data;
                        renderOrders(allOrders);
                    } else {
                        document.getElementById('ordersList').innerHTML = `
                            <div class="no-orders">
                                <div class="no-orders-icon"><i class="bi bi-lock"></i></div>
                                <p class="no-orders-text">Please login to view your orders</p>
                                <button class="shop-now-btn" onclick="showLoginModal()">Login</button>
                            </div>`;
                    }
                })
                .catch(() => {
                    document.getElementById('ordersList').innerHTML = `
                        <div class="no-orders">
                            <div class="no-orders-icon"><i class="bi bi-wifi-off"></i></div>
                            <p class="no-orders-text">Could not connect to server</p>
                        </div>`;
                });
        }

        function filterOrders(status) {
            const filtered = status ? allOrders.filter(o => o.Order_Status === status) : allOrders;
            renderOrders(filtered);
        }

        // Tracks picked star rating per product: { productId: 0-5 }
        const orderReviewRatings = {};

        function renderOrderStars(pid, picked) {
            const wrap = document.getElementById('orderStars-' + pid);
            if (!wrap) return;
            wrap.querySelectorAll('i').forEach((el, i) => {
                el.className = 'bi ' + (i < picked ? 'bi-star-fill' : 'bi-star');
            });
        }
        function hoverOrderStars(pid, n) {
            const wrap = document.getElementById('orderStars-' + pid);
            if (!wrap) return;
            wrap.querySelectorAll('i').forEach((el, i) => {
                el.className = 'bi ' + (i < n ? 'bi-star-fill' : 'bi-star');
            });
        }
        function resetOrderStars(pid) {
            renderOrderStars(pid, orderReviewRatings[pid] || 0);
        }
        function pickOrderStar(pid, n) {
            orderReviewRatings[pid] = n;
            renderOrderStars(pid, n);
        }

        function submitOrderReview(pid) {
            const rating  = orderReviewRatings[pid] || 0;
            const comment = (document.getElementById('orderComment-' + pid)?.value || '').trim();
            const msgEl   = document.getElementById('orderReviewMsg-' + pid);
            const btn     = document.getElementById('orderReviewBtn-' + pid);

            if (!rating) {
                msgEl.style.cssText = 'display:block;color:#721c24;font-size:.82rem;margin-top:6px;';
                msgEl.textContent = 'Please select a star rating first.';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting…';

            fetch('/crochet-bloomsv2/api/reviews.php?action=submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: pid, rating, comment })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Submitted';
                    btn.style.background = '#27ae60';
                    btn.disabled = true;
                    msgEl.style.display = 'none';
                    // Check if every pending form in this modal is now submitted
                    const allBtns = document.querySelectorAll('#orderDetailBody [id^="orderReviewBtn-"]');
                    const allDone = [...allBtns].every(b => b.disabled && b.style.background === 'rgb(39, 174, 96)');
                    if (allDone) {
                        const wrap = document.getElementById('reviewSectionWrap');
                        if (wrap) {
                            wrap.innerHTML = `
                                <div style="text-align:center;padding:1.25rem;background:#f0fdf4;border-radius:12px;">
                                    <i class="bi bi-check-circle-fill" style="font-size:1.8rem;color:#27ae60;display:block;margin-bottom:.4rem;"></i>
                                    <div style="font-weight:600;color:#1a6b3c;font-size:.95rem;">Thank you for your reviews!</div>
                                </div>`;
                        }
                    }
                } else {
                    msgEl.style.cssText = 'display:block;color:#721c24;font-size:.82rem;margin-top:6px;';
                    msgEl.textContent = data.message || 'Failed to submit review.';
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-send"></i> Submit Review';
                }
            })
            .catch(() => {
                msgEl.style.cssText = 'display:block;color:#721c24;font-size:.82rem;margin-top:6px;';
                msgEl.textContent = 'Network error. Please try again.';
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send"></i> Submit Review';
            });
        }

        function viewOrderDetails(orderId) {
            const body = document.getElementById('orderDetailBody');
            body.innerHTML = '<div style="text-align:center;padding:2.5rem;color:var(--text-light);"><i class="bi bi-hourglass-split" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>Loading...</div>';
            new bootstrap.Modal(document.getElementById('orderDetailModal')).show();

            fetch('/crochet-bloomsv2/api/orders.php?action=detail&id=' + orderId)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data) {
                        body.innerHTML = '<div style="color:#c00;padding:1rem;">Could not load order details.</div>';
                        return;
                    }
                    const o = data.data;
                    const products = o.products || [];
                    const status = o.Order_Status;
                    // If delivered, also check which products are already reviewed
                    if (status === 'Delivered' && products.length) {
                        const ids = products.map(p => p.Product_ID).join(',');
                        return fetch('/crochet-bloomsv2/api/reviews.php?action=check&product_ids=' + ids)
                            .then(r => r.json())
                            .then(rv => ({ o, reviewed: (rv.data?.reviewed || []).map(Number) }))
                            .catch(() => ({ o, reviewed: [] }));
                    }
                    return { o, reviewed: [] };
                })
                .then(payload => {
                    if (!payload) return;
                    const { o, reviewed } = payload;
                    const products = o.products || [];
                    const status = o.Order_Status;
                    const steps  = ['Pending', 'Processing', 'Shipped', 'Delivered'];
                    const icons  = ['bi-clock', 'bi-gear-fill', 'bi-truck', 'bi-check-circle-fill'];
                    const curIdx = steps.indexOf(status);

                    const timeline = status === 'Cancelled'
                        ? `<span class="order-status-badge status-cancelled">Order Cancelled</span>`
                        : `<div style="display:flex;gap:0;padding:4px 0;">${
                            steps.map((step, i) => {
                                const done = i < curIdx, active = i === curIdx;
                                return `<div style="flex:1;text-align:center;position:relative;padding:0 2px;">
                                    <div style="width:34px;height:34px;border-radius:50%;background:${(done||active)?'var(--brown-warm)':'#eee'};color:${(done||active)?'#fff':'#bbb'};display:flex;align-items:center;justify-content:center;margin:0 auto 4px;font-size:15px;">
                                        <i class="bi ${done?'bi-check-lg':icons[i]}"></i>
                                    </div>
                                    <div style="font-size:11px;font-weight:${active?700:400};color:${active?'var(--brown-dark)':'#999'};">${step}</div>
                                    ${i < steps.length-1 ? `<div style="position:absolute;top:17px;left:60%;width:80%;height:2px;background:${done?'var(--brown-warm)':'#eee'};"></div>` : ''}
                                </div>`;
                            }).join('')
                          }</div>`;

                    const itemsHtml = products.length
                        ? products.map(p => {
                            const img = p.Product_Image
                                ? `/crochet-bloomsv2/images/products/${p.Product_Image}`
                                : `/crochet-bloomsv2/images/products/Bloom.jpeg`;
                            const qty = p.Base_Price > 0 ? Math.round(p.Quantity_Price / p.Base_Price) : 1;
                            return `<div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--cream-dark);">
                                <img src="${escHtml(img)}" alt="${escHtml(p.Product_Name)}"
                                    style="width:60px;height:60px;object-fit:cover;border-radius:10px;flex-shrink:0;"
                                    onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                                <div style="flex:1;">
                                    <div style="font-weight:600;color:var(--brown-dark);">${escHtml(p.Product_Name)}</div>
                                    <div style="font-size:13px;color:var(--text-light);margin-top:2px;">Qty: ${qty}</div>
                                </div>
                                <div style="font-weight:700;color:var(--brown-warm);white-space:nowrap;">₱${parseFloat(p.Quantity_Price).toFixed(2)}</div>
                            </div>`;
                        }).join('')
                        : '<p style="color:var(--text-light);font-size:.9rem;padding:8px 0;">No items found.</p>';

                    const total = parseFloat(o.total_amount || o.Total_Amount || 0);

                    // Review forms — only for Delivered orders with products
                    let reviewSection = '';
                    if (status === 'Delivered' && products.length) {
                        const allReviewed = products.every(p => reviewed.includes(p.Product_ID));

                        if (allReviewed) {
                            reviewSection = `
                                <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:2px solid var(--cream-dark);">
                                    <div id="reviewSectionWrap">
                                        <div style="text-align:center;padding:1.25rem;background:#f0fdf4;border-radius:12px;">
                                            <i class="bi bi-check-circle-fill" style="font-size:1.8rem;color:#27ae60;display:block;margin-bottom:.4rem;"></i>
                                            <div style="font-weight:600;color:#1a6b3c;font-size:.95rem;">Thank you for your reviews!</div>
                                        </div>
                                    </div>
                                </div>`;
                        } else {
                            const reviewForms = products.map(p => {
                                const pid = p.Product_ID;
                                const img = p.Product_Image
                                    ? `/crochet-bloomsv2/images/products/${escHtml(p.Product_Image)}`
                                    : '/crochet-bloomsv2/images/products/Bloom.jpeg';

                                if (reviewed.includes(pid)) {
                                    // Already reviewed — show locked state
                                    return `<div style="border:1px solid #bbf7d0;border-radius:12px;padding:12px 16px;margin-bottom:10px;background:#f0fdf4;display:flex;align-items:center;gap:10px;">
                                        <img src="${img}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                                            onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                                        <div style="flex:1;font-weight:600;font-size:.88rem;color:#1a6b3c;">${escHtml(p.Product_Name)}</div>
                                        <span style="font-size:.82rem;color:#27ae60;font-weight:600;white-space:nowrap;">
                                            <i class="bi bi-check-circle-fill"></i> Reviewed
                                        </span>
                                    </div>`;
                                }

                                // Not yet reviewed — show form
                                orderReviewRatings[pid] = 0;
                                const stars = [1,2,3,4,5].map(n =>
                                    `<i class="bi bi-star" data-n="${n}"
                                        style="font-size:1.5rem;color:var(--gold);cursor:pointer;"
                                        onmouseover="hoverOrderStars(${pid},${n})"
                                        onmouseout="resetOrderStars(${pid})"
                                        onclick="pickOrderStar(${pid},${n})"></i>`
                                ).join('');
                                return `<div style="border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;margin-bottom:10px;">
                                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                                        <img src="${img}" style="width:44px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                                            onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                                        <div style="font-weight:600;font-size:.9rem;color:var(--brown-dark);">${escHtml(p.Product_Name)}</div>
                                    </div>
                                    <div style="margin-bottom:8px;">
                                        <div style="font-size:.75rem;font-weight:600;color:var(--text-light);text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">Your Rating</div>
                                        <div id="orderStars-${pid}" style="display:flex;gap:3px;">${stars}</div>
                                    </div>
                                    <textarea id="orderComment-${pid}" rows="2"
                                        placeholder="Share your thoughts about this product (optional)…"
                                        style="width:100%;padding:8px 10px;border:1px solid var(--cream-dark);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:.85rem;resize:vertical;margin-bottom:8px;"></textarea>
                                    <button id="orderReviewBtn-${pid}" onclick="submitOrderReview(${pid})"
                                        style="background:var(--brown-warm);color:#fff;border:none;border-radius:8px;padding:7px 18px;font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;">
                                        <i class="bi bi-send"></i> Submit Review
                                    </button>
                                    <div id="orderReviewMsg-${pid}" style="display:none;"></div>
                                </div>`;
                            }).join('');

                            reviewSection = `
                                <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:2px solid var(--cream-dark);">
                                    <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.8rem;">
                                        <i class="bi bi-star-fill" style="color:#F5C27A;"></i> Rate Your Purchase
                                    </div>
                                    <div id="reviewSectionWrap">${reviewForms}</div>
                                </div>`;
                        }
                    }

                    body.innerHTML = `
                        <div style="padding:.25rem 0;">
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.25rem;">
                                <div>
                                    <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Order ID</div>
                                    <div style="font-size:1.2rem;font-weight:700;color:var(--brown-dark);">#${o.Order_ID}</div>
                                </div>
                                <div>
                                    <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Date Placed</div>
                                    <div style="font-weight:600;">${new Date(o.Order_Date).toLocaleDateString('en-PH',{year:'numeric',month:'long',day:'numeric'})}</div>
                                </div>
                                <div>
                                    <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Status</div>
                                    <span class="order-status-badge ${getStatusClass(status)}">${status}</span>
                                </div>
                                <div>
                                    <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Total</div>
                                    <div style="font-size:1.2rem;font-weight:700;color:var(--brown-warm);">₱${total.toFixed(2)}</div>
                                </div>
                            </div>

                            <div style="margin-bottom:1.25rem;">
                                <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.6rem;">Order Progress</div>
                                ${timeline}
                            </div>

                            <div>
                                <div style="font-size:.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.4rem;">Items Ordered</div>
                                ${itemsHtml}
                                <div style="text-align:right;margin-top:10px;font-weight:700;color:var(--brown-dark);">
                                    Order Total: ₱${total.toFixed(2)}
                                </div>
                            </div>

                            ${reviewSection}
                        </div>`;
                })
                .catch(() => {
                    body.innerHTML = '<div style="color:#c00;padding:1rem;">Error loading order details.</div>';
                });
        }

        function reorder(orderId) {
            cart.showNotification('Reorder feature coming soon!', 'info');
        }

        loadOrders();
    </script>
</body>
</html>
