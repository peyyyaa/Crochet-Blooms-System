<?php
/**
 * SINGLE PRODUCT DETAIL PAGE
 */
$productImages = [
    1 => '/crochet-bloomsv2/images/products/Bloom.jpeg',
    2 => '/crochet-bloomsv2/images/products/Rosa.jpg',
    3 => '/crochet-bloomsv2/images/products/Sunny.jpeg',
    4 => '/crochet-bloomsv2/images/products/Bloom2.jpg',
    5 => '/crochet-bloomsv2/images/products/MyMelody.jpg',
    6 => '/crochet-bloomsv2/images/products/Meadow.jpg',
    7 => '/crochet-bloomsv2/images/products/Peony.jpg',
    8 => '/crochet-bloomsv2/images/products/Golden.jpg',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/product-detail.css">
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
                    <li class="nav-item"><a class="nav-link active-link" href="/crochet-bloomsv2/products">Shop</a></li>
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

    <!-- ── BREADCRUMB ── -->
    <div class="product-detail-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="/crochet-bloomsv2/" style="color:var(--brown-warm); text-decoration:none;">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="/crochet-bloomsv2/products" style="color:var(--brown-warm); text-decoration:none;">Shop</a>
                    </li>
                    <li class="breadcrumb-item active" id="breadcrumbName">Product</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- ── PRODUCT DETAIL ── -->
    <div class="container py-4">
        <div class="product-detail-container" id="productDetail">
            <div style="text-align:center; padding:4rem; color:var(--text-light);">
                <i class="bi bi-hourglass-split" style="font-size:2rem;"></i>
                <p style="margin-top:.5rem;">Loading product...</p>
            </div>
        </div>

        <!-- Customer Reviews -->
        <div class="reviews-section" id="reviewsSection"></div>

        <!-- Related Products -->
        <div class="related-products" id="relatedSection" style="display:none;">
            <h2 class="related-title">You Might Also Like</h2>
            <div class="related-grid" id="relatedProducts"></div>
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
        const productImages = <?php echo json_encode($productImages); ?>;

        const productId = new URLSearchParams(window.location.search).get('id');

        // Yarn color options (decorative — contact for custom colors)
        const colorOptions = [
            { name: 'Cream',      hex: '#F5EBD8' },
            { name: 'Rose',       hex: '#E8A0B0' },
            { name: 'Lavender',   hex: '#C4A8D4' },
            { name: 'Sage',       hex: '#9BB89B' },
            { name: 'Gold',       hex: '#F5C27A' },
            { name: 'Dusty Blue', hex: '#A0B8D4' },
        ];


        if (productId) {
            fetch(`/crochet-bloomsv2/api/products.php?action=detail&id=${productId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        renderProduct(data.data);
                        loadRelated(productId);
                    loadReviews(productId);
                    } else {
                        document.getElementById('productDetail').innerHTML =
                            '<div style="text-align:center;padding:3rem;color:var(--text-light);">Product not found.</div>';
                    }
                });
        } else {
            window.location.href = '/crochet-bloomsv2/products';
        }

        function renderProduct(p) {
            const img      = p.Product_Image
                ? `/crochet-bloomsv2/images/products/${p.Product_Image}`
                : (productImages[p.Product_ID] || '/crochet-bloomsv2/images/products/Bloom.jpeg');
            const inStock  = p.Stock > 0;
            const lowStock = p.Stock > 0 && p.Stock <= 5;
            const liked    = isInWishlist(p.Product_ID);

            document.title = p.Product_Name + ' - Crochet Blooms';
            document.getElementById('breadcrumbName').textContent = p.Product_Name;

            // Color swatches: use DB colors if set, otherwise fall back to default palette
            let swatchColors = colorOptions;
            try {
                const dbColors = p.Product_Colors ? JSON.parse(p.Product_Colors) : [];
                if (dbColors.length > 0) {
                    swatchColors = dbColors.map(name => {
                        const match = colorOptions.find(c => c.name.toLowerCase() === name.toLowerCase());
                        return match || { name, hex: '#C4895A' };
                    });
                }
            } catch(e) {}
            const colorsHtml = swatchColors.map((c, i) => `
                <button class="color-swatch ${i === 0 ? 'selected' : ''}"
                    style="background:${c.hex};" title="${c.name}"
                    onclick="selectColor(this, '${c.name}')"></button>
            `).join('');

            // Stars helper
            const stars = r => Array.from({length:5}, (_,i) =>
                `<i class="bi bi-star${i < Math.floor(r) ? '-fill' : (i < r ? '-half' : '')}" style="color:#F5C27A;font-size:.85rem;"></i>`
            ).join('');


            document.getElementById('productDetail').innerHTML = `
                <div class="product-gallery">
                    <div class="main-image">
                        <img src="${img}" alt="${p.Product_Name}" id="mainImage">
                    </div>
                </div>

                <div class="product-details">
                    <h1 class="detail-title">${p.Product_Name}</h1>

                    <div class="detail-rating" id="detailRating">
                        ${stars(4.5)}
                        <span class="rating-text" id="ratingText">Loading reviews...</span>
                    </div>

                    <div class="detail-price">₱${parseFloat(p.Base_Price).toFixed(2)}</div>

                    <div class="stock-status ${inStock ? (lowStock ? 'low-stock' : 'in-stock') : 'out-of-stock'}">
                        <span class="status-dot"></span>
                        <span>${inStock ? (lowStock ? 'Low Stock — only ' + p.Stock + ' left!' : 'In Stock') : 'Out of Stock'}</span>
                    </div>

                    <p class="detail-description">${p.Description || 'No description available.'}</p>

                    <!-- Colors -->
                    <div class="detail-section">
                        <label class="section-label">Yarn Color <span id="selectedColorName" style="color:var(--brown-warm);font-weight:400;">— Cream</span></label>
                        <div class="color-swatches">${colorsHtml}</div>
                        <p style="font-size:.78rem;color:var(--text-light);margin-top:6px;">
                            <i class="bi bi-info-circle"></i> Message us on Facebook for custom color requests!
                        </p>
                    </div>

                    <!-- Quantity -->
                    <div class="detail-section">
                        <label class="section-label">Quantity</label>
                        <div class="quantity-selector">
                            <button class="qty-button" type="button" onclick="decreaseQty()"><i class="bi bi-dash"></i></button>
                            <input type="number" id="quantity" class="qty-input" value="1" min="1" max="${p.Stock}">
                            <button class="qty-button" type="button" onclick="increaseQty(${p.Stock})"><i class="bi bi-plus"></i></button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="action-buttons">
                        <button class="add-to-cart-btn" ${!inStock ? 'disabled' : ''}
                            onclick="addToCartDetail(${p.Product_ID}, '${p.Product_Name.replace(/'/g, "\\'")}', ${p.Base_Price}, '${img}')">
                            ${inStock ? '<i class="bi bi-cart3"></i> Add to Cart' : '<i class="bi bi-x-circle"></i> Out of Stock'}
                        </button>
                        <button class="wishlist-btn heart-btn ${liked ? 'liked' : ''}" data-product-id="${p.Product_ID}"
                            onclick="toggleWishlist(${p.Product_ID}, '${p.Product_Name.replace(/'/g,"\\'")}', ${p.Base_Price}, '${img}')"
                            title="Save to Wishlist">
                            <i class="bi ${liked ? 'bi-heart-fill' : 'bi-heart'}"></i>
                        </button>
                    </div>

                    <div style="margin-top:1.5rem; padding:1rem; background:var(--cream-dark); border-radius:10px; font-size:.85rem; color:var(--text-mid);">
                        <i class="bi bi-info-circle" style="margin-right:6px;"></i>
                        Orders are handcrafted and may take 3–7 days to prepare. For custom orders, message us on Facebook!
                    </div>
                </div>
            `;

            // Reviews section placeholder — real data loaded by loadReviews()
            document.getElementById('reviewsSection').innerHTML = `
                <h3 class="reviews-title">Customer Reviews</h3>
                <div id="reviewsSummary" style="color:var(--text-light);font-size:.9rem;margin-bottom:1rem;">Loading reviews...</div>
                <div class="reviews-list" id="realReviewsList"></div>
                <div id="reviewFormWrap"></div>
            `;
        }

        function selectColor(btn, colorName) {
            document.querySelectorAll('.color-swatch').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('selectedColorName').textContent = '— ' + colorName;
        }

        function increaseQty(max) {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) < max) qty.value = parseInt(qty.value) + 1;
        }

        function decreaseQty() {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) > 1) qty.value = parseInt(qty.value) - 1;
        }

        function addToCartDetail(id, name, price, imgUrl) {
            requireAuth(() => {
                const qty = parseInt(document.getElementById('quantity').value) || 1;
                cart.addItem(id, name, price, qty, imgUrl || '');
                document.getElementById('quantity').value = 1;
            });
        }

        function loadReviews(pid) {
            fetch(`/crochet-bloomsv2/api/reviews.php?action=list&product_id=${pid}`)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') return;
                    const { reviews, avg_rating, total } = data.data;

                    // Stars helper (reuse outer stars function)
                    const starsHtml = avg => Array.from({length:5}, (_,i) =>
                        `<i class="bi bi-star${i < Math.floor(avg) ? '-fill' : (i < avg ? '-half' : '')}" style="color:#F5C27A;font-size:.85rem;"></i>`
                    ).join('');

                    // Update rating header
                    const ratingEl = document.getElementById('ratingText');
                    if (ratingEl) ratingEl.textContent = `(${total} review${total !== 1 ? 's' : ''})`;
                    const ratingWrap = document.getElementById('detailRating');
                    if (ratingWrap && total > 0) {
                        ratingWrap.innerHTML = starsHtml(avg_rating) +
                            `<span class="rating-text">${avg_rating} (${total} review${total !== 1 ? 's' : ''})</span>`;
                    }

                    // Summary
                    const summaryEl = document.getElementById('reviewsSummary');
                    if (summaryEl) {
                        if (total === 0) {
                            summaryEl.innerHTML = '<span style="color:var(--text-light);">No reviews yet. Be the first to leave one!</span>';
                        } else {
                            summaryEl.innerHTML = `
                                <div class="reviews-summary">
                                    <div class="reviews-score">${avg_rating}</div>
                                    <div>
                                        <div style="display:flex;gap:2px;margin-bottom:4px;">${starsHtml(avg_rating)}</div>
                                        <div style="font-size:.83rem;color:var(--text-light);">Based on ${total} review${total !== 1 ? 's' : ''}</div>
                                    </div>
                                </div>`;
                        }
                    }

                    // Review list
                    const listEl = document.getElementById('realReviewsList');
                    if (listEl) {
                        listEl.innerHTML = reviews.map(r => {
                            const initials = r.Customer_Name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
                            const avatarHTML = r.avatar_url
                                ? `<img src="${r.avatar_url}" class="reviewer-avatar" style="object-fit:cover;" alt="">`
                                : `<div class="reviewer-avatar">${initials}</div>`;
                            const date = new Date(r.Created_At).toLocaleDateString('en-PH', {month:'short', year:'numeric'});
                            return `
                                <div class="review-item">
                                    <div class="review-header">
                                        ${avatarHTML}
                                        <div>
                                            <div class="reviewer-name">${r.Customer_Name}</div>
                                            <div class="reviewer-meta">${starsHtml(r.Rating)}
                                                <span style="color:var(--text-light);font-size:.8rem;margin-left:6px;">${date}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="review-text">${r.Comment || ''}</p>
                                </div>`;
                        }).join('');
                    }

                    // Review form (only for logged-in users)
                    const formWrap = document.getElementById('reviewFormWrap');
                    if (!formWrap) return;
                    whenAuthReady(user => {
                        if (!user) {
                            formWrap.innerHTML = `
                                <div style="margin-top:1.5rem;padding:1rem;background:var(--cream);border-radius:12px;text-align:center;font-size:.9rem;color:var(--text-light);">
                                    <i class="bi bi-star" style="font-size:1.4rem;display:block;margin-bottom:.5rem;"></i>
                                    <a href="#" onclick="showLoginModal();return false;" style="color:var(--brown-warm);font-weight:600;">Sign in</a> to leave a review.
                                </div>`;
                        } else {
                            formWrap.innerHTML = `
                                <div style="margin-top:2rem;background:#fff;border:1.5px solid var(--cream-dark);border-radius:14px;padding:22px 24px;">
                                    <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--brown-dark);margin:0 0 14px;">Write a Review</h4>
                                    <div style="margin-bottom:12px;">
                                        <label style="font-size:.82rem;font-weight:600;color:var(--brown-mid);display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:.03em;">Your Rating</label>
                                        <div id="starPicker" style="display:flex;gap:6px;font-size:1.6rem;">
                                            ${[1,2,3,4,5].map(n => `<i class="bi bi-star" data-val="${n}" style="color:var(--gold);cursor:pointer;" onmouseover="hoverStars(${n})" onmouseout="resetStars()" onclick="pickStar(${n})"></i>`).join('')}
                                        </div>
                                        <input type="hidden" id="reviewRating" value="0">
                                    </div>
                                    <div style="margin-bottom:12px;">
                                        <label style="font-size:.82rem;font-weight:600;color:var(--brown-mid);display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:.03em;">Your Review</label>
                                        <textarea id="reviewComment" rows="3" placeholder="Share your experience with this product..."
                                            style="width:100%;border:1.5px solid var(--cream-dark);border-radius:8px;padding:10px 14px;font-size:.9rem;font-family:'DM Sans',sans-serif;resize:vertical;outline:none;"></textarea>
                                    </div>
                                    <button onclick="submitReview(${pid})"
                                        style="background:linear-gradient(135deg,var(--brown-mid),var(--brown-warm));color:#fff;border:none;border-radius:10px;padding:10px 24px;font-size:.9rem;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;">
                                        <i class="bi bi-send"></i> Submit Review
                                    </button>
                                    <div id="reviewMsg" style="margin-top:8px;font-size:.85rem;display:none;"></div>
                                </div>`;
                        }
                    });
                })
                .catch(() => {});
        }

        function hoverStars(n) {
            document.querySelectorAll('#starPicker i').forEach((el, i) => {
                el.classList.toggle('bi-star-fill', i < n);
                el.classList.toggle('bi-star', i >= n);
            });
        }
        function resetStars() {
            const picked = parseInt(document.getElementById('reviewRating')?.value || 0);
            hoverStars(picked);
        }
        function pickStar(n) {
            document.getElementById('reviewRating').value = n;
            hoverStars(n);
        }

        function submitReview(pid) {
            const rating  = parseInt(document.getElementById('reviewRating').value);
            const comment = document.getElementById('reviewComment').value.trim();
            const msgEl   = document.getElementById('reviewMsg');
            if (!rating) { msgEl.style.cssText='display:block;color:#721c24;'; msgEl.textContent='Please select a rating.'; return; }

            fetch('/crochet-bloomsv2/api/reviews.php?action=submit', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ product_id: pid, rating, comment })
            }).then(r => r.json()).then(data => {
                if (data.status === 'success') {
                    msgEl.style.cssText='display:block;color:#155724;background:#d4edda;padding:8px 12px;border-radius:8px;';
                    msgEl.textContent = 'Review submitted! Thank you.';
                    setTimeout(() => loadReviews(pid), 800);
                } else {
                    msgEl.style.cssText='display:block;color:#721c24;';
                    msgEl.textContent = data.message || 'Failed to submit.';
                }
            });
        }

        function loadRelated(currentId) {
            fetch('/crochet-bloomsv2/api/products.php?action=list&page=1')
                .then(res => res.json())
                .then(data => {
                    if (data.status !== 'success') return;
                    const related = data.data.products.filter(p => p.Product_ID != currentId).slice(0, 4);
                    if (related.length === 0) return;

                    document.getElementById('relatedSection').style.display = '';
                    document.getElementById('relatedProducts').innerHTML = related.map(p => {
                        const img = p.Product_Image
                            ? `/crochet-bloomsv2/images/products/${p.Product_Image}`
                            : (productImages[p.Product_ID] || '/crochet-bloomsv2/images/products/Bloom.jpeg');
                        return `
                            <div class="related-card" onclick="window.location.href='/crochet-bloomsv2/product?id=${p.Product_ID}'" style="cursor:pointer;">
                                <div class="related-img-wrap">
                                    <img src="${img}" alt="${p.Product_Name}">
                                </div>
                                <div class="related-info">
                                    <div class="related-name">${p.Product_Name}</div>
                                    <div class="related-price">₱${parseFloat(p.Base_Price).toFixed(2)}</div>
                                </div>
                            </div>`;
                    }).join('');
                });
        }
    </script>
</body>
</html>
