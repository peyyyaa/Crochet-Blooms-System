<?php
/**
 * PRODUCTS LISTING PAGE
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
    <title>Shop Collection - Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/shared.css">
    <link rel="stylesheet" href="/crochet-bloomsv2/css/products.css">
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
                    <li class="nav-item"><a class="nav-link" href="#" id="wishlistLink">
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
            <h1><i class="bi bi-flower1" style="font-size:1.6rem; opacity:0.8;"></i> Our Collection</h1>
            <p>Discover our beautiful handcrafted crochet flowers</p>
        </div>
    </div>

    <!-- ── MAIN CONTENT ── -->
    <div class="container py-4">

        <!-- Category Pills -->
        <div class="category-pills">
            <button class="pill active" onclick="filterCategory('', this)">All</button>
            <button class="pill" onclick="filterCategory('Bouquets', this)">Bouquets</button>
            <button class="pill" onclick="filterCategory('Flower', this)">Flowers</button>
            <button class="pill" onclick="filterCategory('Keychains', this)">Keychains</button>
            <button class="pill" onclick="filterCategory('Custom', this)">Custom</button>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-item">
                <label class="filter-label"><i class="bi bi-sort-down-alt"></i> Sort</label>
                <select id="sortSelect" class="filter-select" onchange="applyFilters()">
                    <option value="latest">Latest</option>
                    <option value="price-low">Price: Low → High</option>
                    <option value="price-high">Price: High → Low</option>
                </select>
            </div>
            <div class="filter-divider"></div>
            <div class="filter-item">
                <label class="filter-label"><i class="bi bi-tag"></i> Price Range</label>
                <div class="price-inputs">
                    <input type="number" id="priceMin" class="price-input" placeholder="Min ₱" min="0" oninput="applyFilters()">
                    <span class="price-dash">–</span>
                    <input type="number" id="priceMax" class="price-input" placeholder="Max ₱" min="0" oninput="applyFilters()">
                </div>
            </div>
            <div class="filter-divider"></div>
            <div class="filter-item">
                <label class="filter-label"><i class="bi bi-box-seam"></i> Availability</label>
                <select id="availSelect" class="filter-select" onchange="applyFilters()">
                    <option value="all">All Items</option>
                    <option value="in-stock">In Stock</option>
                    <option value="low-stock">Low Stock</option>
                </select>
            </div>
            <div class="filter-count" id="resultsCount"></div>
        </div>

        <!-- Products Grid -->
        <div class="products-grid" id="productsList">
            <div class="products-loading">
                <i class="bi bi-hourglass-split"></i>
                <p>Loading products…</p>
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
        const productImages = <?php echo json_encode($productImages); ?>;
        let allProducts    = [];
        let activeCategory = '';

        function filterCategory(cat, btn) {
            activeCategory = cat;
            document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            loadProducts();
        }

        function applyFilters() {
            const sort  = document.getElementById('sortSelect').value;
            const min   = parseFloat(document.getElementById('priceMin').value) || 0;
            const max   = parseFloat(document.getElementById('priceMax').value) || Infinity;
            const avail = document.getElementById('availSelect').value;

            let filtered = allProducts.filter(p => {
                if (p.Base_Price < min || p.Base_Price > max) return false;
                if (avail === 'in-stock'  && p.Stock <= 5) return false;
                if (avail === 'low-stock' && p.Stock  > 5) return false;
                return true;
            });

            if (sort === 'price-low')  filtered.sort((a, b) => a.Base_Price - b.Base_Price);
            if (sort === 'price-high') filtered.sort((a, b) => b.Base_Price - a.Base_Price);

            renderProducts(filtered);
            const el = document.getElementById('resultsCount');
            if (el) el.textContent = filtered.length + ' item' + (filtered.length !== 1 ? 's' : '');
        }

        function addItemToCart(btn) {
            requireAuth(() => {
                const id    = btn.dataset.id;
                const name  = btn.dataset.name;
                const price = parseFloat(btn.dataset.price);
                const img   = btn.dataset.image || '';
                cart.addItem(id, name, price, 1, img);
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Added!';
                btn.disabled = true;
                setTimeout(() => {
                    btn.innerHTML = '<i class="bi bi-cart-plus"></i> Add to Cart';
                    btn.disabled = false;
                }, 1500);
            });
        }

        function renderProducts(products) {
            if (!products || products.length === 0) {
                document.getElementById('productsList').innerHTML =
                    '<div class="no-products"><i class="bi bi-search" style="font-size:2rem;opacity:.4;"></i><p>No products found.</p></div>';
                return;
            }
            const html = products.map(p => {
                const img = (p.Product_Image ? '/crochet-bloomsv2/images/products/' + p.Product_Image : null)
                          || productImages[p.Product_ID]
                          || '/crochet-bloomsv2/images/products/Bloom.jpeg';
                const inStock = p.Stock > 0;
                const liked   = isInWishlist(p.Product_ID);
                return `
                    <div class="product-card" data-price="${p.Base_Price}" data-stock="${p.Stock}"
                         onclick="window.location.href='/crochet-bloomsv2/product?id=${p.Product_ID}'" style="cursor:pointer;">
                        <div class="product-image-container">
                            <img src="${img}" alt="${p.Product_Name}">
                            <div class="product-badge">NEW</div>
                            <button class="heart-btn" data-product-id="${p.Product_ID}"
                                onclick="event.stopPropagation(); toggleWishlist(${p.Product_ID}, '${p.Product_Name.replace(/'/g,"\\'")}', ${p.Base_Price}, '${img}')">
                                <i class="bi ${liked ? 'bi-heart-fill' : 'bi-heart'}"></i>
                            </button>
                        </div>
                        <div class="product-info">
                            <h5 class="product-name">${p.Product_Name}</h5>
                            <p class="product-description">${p.Description ? p.Description.substring(0, 65) + '…' : ''}</p>
                            <div class="product-footer">
                                <p class="product-price">₱${parseFloat(p.Base_Price).toFixed(2)}</p>
                                <button class="view-button" onclick="event.stopPropagation(); window.location.href='/crochet-bloomsv2/product?id=${p.Product_ID}'">View</button>
                            </div>
                            <p class="product-stock ${inStock ? (p.Stock <= 5 ? 'low' : '') : 'out'}">${inStock ? 'In Stock (' + p.Stock + ')' : 'Out of Stock'}</p>
                            <button class="add-cart-btn" ${!inStock ? 'disabled' : ''}
                                data-id="${p.Product_ID}"
                                data-name="${p.Product_Name.replace(/"/g, '&quot;')}"
                                data-price="${p.Base_Price}"
                                data-image="${img}"
                                onclick="event.stopPropagation(); addItemToCart(this)">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>`;
            }).join('');
            document.getElementById('productsList').innerHTML = html;
        }

        function loadProducts() {
            const params = new URLSearchParams({ action: 'list', page: 1, limit: 50 });
            if (activeCategory) params.set('category', activeCategory);
            fetch('/crochet-bloomsv2/api/products.php?' + params.toString())
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        allProducts = data.data.products;
                        applyFilters();
                    } else {
                        document.getElementById('productsList').innerHTML =
                            '<div class="no-products"><p>Could not load products.</p></div>';
                    }
                })
                .catch(() => {
                    document.getElementById('productsList').innerHTML =
                        '<div class="no-products"><p>Could not connect to server.</p></div>';
                });
        }

        loadProducts();
    </script>
</body>
</html>
