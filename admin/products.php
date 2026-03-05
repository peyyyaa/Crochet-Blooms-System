<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Crochet Blooms Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="admin-main">
            <div class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
                    <i class="bi bi-list"></i>
                </button>
                <div class="admin-topbar-title">Products</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">

                <!-- Page Header -->
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                    <div class="admin-card-title" style="font-size:22px;">All Products</div>
                    <button class="btn-admin" onclick="openModal(null)">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </button>
                </div>

                <!-- Search + Category Filters -->
                <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:16px;">
                    <input type="text" class="admin-search" id="productSearch" placeholder="Search products..." oninput="searchProducts()" style="max-width:280px;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <button class="btn-admin-outline cat-pill active" onclick="filterByCategory('',this)" style="padding:6px 14px;font-size:13px;">All</button>
                        <button class="btn-admin-outline cat-pill" onclick="filterByCategory('bouquets',this)" style="padding:6px 14px;font-size:13px;">Bouquets</button>
                        <button class="btn-admin-outline cat-pill" onclick="filterByCategory('flower',this)" style="padding:6px 14px;font-size:13px;">Flower</button>
                        <button class="btn-admin-outline cat-pill" onclick="filterByCategory('keychain',this)" style="padding:6px 14px;font-size:13px;">Keychains</button>
                        <button class="btn-admin-outline cat-pill" onclick="filterByCategory('custom',this)" style="padding:6px 14px;font-size:13px;">Custom</button>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="admin-card">
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Thumbnail</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Colors</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTbody">
                                <tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div id="productsPagination" style="display:flex;gap:8px;justify-content:center;padding:16px 0 4px;flex-wrap:wrap;"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div class="admin-modal-overlay" id="productModalOverlay" onclick="if(event.target===this)closeModal()">
        <div class="admin-modal" style="max-width:560px;width:100%;">
            <div class="admin-modal-header">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                    <div class="admin-card-title" id="modalTitle">Add Product</div>
                    <button onclick="closeModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#7B4A22;line-height:1;">&times;</button>
                </div>
            </div>
            <div class="admin-modal-body">
                <!-- Product Name -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Product Name</label>
                    <input type="text" id="fieldName" class="admin-search" style="width:100%;box-sizing:border-box;" placeholder="e.g. Amigurumi Bear">
                </div>

                <!-- Price -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Price (₱)</label>
                    <input type="number" id="fieldPrice" class="admin-search" style="width:100%;box-sizing:border-box;" placeholder="0.00" step="0.01" min="0">
                </div>

                <!-- Description -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Description</label>
                    <textarea id="fieldDesc" class="admin-search" style="width:100%;box-sizing:border-box;height:90px;resize:vertical;" placeholder="Product description..."></textarea>
                </div>

                <!-- Stock -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Stock</label>
                    <input type="number" id="fieldStock" class="admin-search" style="width:100%;box-sizing:border-box;" placeholder="0" min="0">
                </div>

                <!-- Category -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Category</label>
                    <select id="fieldCategory" class="admin-search" style="width:100%;box-sizing:border-box;">
                        <option value="">— Select a category —</option>
                        <option value="bouquets">Bouquets</option>
                        <option value="flower">Flower</option>
                        <option value="keychain">Keychains</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Product Image</label>
                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('imageFileInput').click()" ondragover="handleImageDragOver(event)" ondrop="handleImageDrop(event)">
                        <div id="uploadPlaceholder">
                            <i class="bi bi-cloud-upload" style="font-size:28px;color:#C4895A;display:block;margin-bottom:8px;"></i>
                            <div style="font-size:13px;color:#7B4A22;">Click to upload or drag &amp; drop an image</div>
                            <div style="font-size:11px;color:#aaa;margin-top:4px;">JPG, PNG, WEBP — max 5MB</div>
                        </div>
                        <img id="imagePreview" src="" alt="Preview" style="display:none;max-height:140px;max-width:100%;border-radius:8px;object-fit:contain;">
                    </div>
                    <input type="file" id="imageFileInput" accept="image/*" style="display:none;" onchange="handleImageSelect(event)">
                </div>

                <!-- Colors -->
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#5C3317;">Colors</label>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;" id="colorSuggestions">
                        <?php foreach (['Cream','Rose','Lavender','Sage','Gold','Dusty Blue','White','Brown'] as $c): ?>
                        <span onclick="addColorChip('<?= htmlspecialchars($c) ?>')" style="cursor:pointer;font-size:12px;padding:3px 10px;border-radius:20px;background:#F5EBD8;color:#5C3317;border:1px solid #C4895A;transition:background .15s;" onmouseover="this.style.background='#F5C27A'" onmouseout="this.style.background='#F5EBD8'"><?= htmlspecialchars($c) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <input type="text" id="colorInput" class="admin-search" style="flex:1;" placeholder="Type a color name...">
                        <button class="btn-admin-outline" onclick="addColorChip(document.getElementById('colorInput').value)">Add</button>
                    </div>
                    <div class="color-chips-wrap" id="colorChipsWrap" style="margin-top:8px;"></div>
                </div>

                <!-- Save -->
                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
                    <button class="btn-admin-outline" onclick="closeModal()">Cancel</button>
                    <button class="btn-admin" onclick="saveProduct()">
                        <i class="bi bi-check-lg"></i> Save Product
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // --- Toast ---
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = 'admin-toast ' + (type || 'success');
            toast.textContent = message;
            document.body.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function escHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        // --- State ---
        let currentPage = 1;
        let currentSearch = '';
        let currentCategory = '';
        let currentColors = [];
        let editingProductId = null;
        let pendingImageFilename = null;

        // --- Category Filter ---
        function filterByCategory(cat, btn) {
            currentCategory = cat;
            document.querySelectorAll('.cat-pill').forEach(p => {
                p.classList.remove('active');
                p.style.background = '';
                p.style.color = '';
            });
            btn.classList.add('active');
            btn.style.background = 'var(--brown-mid)';
            btn.style.color = '#fff';
            loadProducts(1);
        }

        // --- Load Products ---
        function loadProducts(page, search) {
            page = page || 1;
            search = (search !== undefined) ? search : currentSearch;
            currentPage = page;
            currentSearch = search;

            const params = new URLSearchParams({ action: 'list', page: page });
            if (search) params.set('search', search);
            if (currentCategory) params.set('category', currentCategory);

            const tbody = document.getElementById('productsTbody');
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>';

            fetch('/crochet-bloomsv2/admin/api/products.php?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data.products || data.data.products.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">No products found</td></tr>';
                        renderPagination(1, 1);
                        return;
                    }
                    tbody.innerHTML = data.data.products.map(p => {
                        const imgSrc = p.Product_Image
                            ? `/crochet-bloomsv2/images/products/${escHtml(p.Product_Image)}`
                            : null;
                        const thumbHtml = imgSrc
                            ? `<img src="${imgSrc}" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:8px;display:block;">`
                            : `<div style="width:60px;height:60px;border-radius:8px;background:#E8D5BB;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="font-size:22px;color:#C4895A;"></i></div>`;
                        const stock = parseInt(p.Stock ?? p.stock ?? 0);
                        const stockBadge = stock > 0
                            ? `<span style="background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">${stock} in stock</span>`
                            : `<span style="background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Out of stock</span>`;
                        let colorArr = [];
                        try { colorArr = p.Product_Colors ? JSON.parse(p.Product_Colors) : []; } catch(e) { colorArr = []; }
                        const chipsHtml = colorArr.map(c => `<span class="color-chip">${escHtml(c)}</span>`).join('');
                        const catLabels = { bouquets: 'Bouquets', flower: 'Flower', keychain: 'Keychains', custom: 'Custom' };
                        const catLabel  = catLabels[p.Product_Category] || p.Product_Category || '—';
                        const catBadge  = p.Product_Category
                            ? `<span style="background:#F5EBD8;color:#5C3317;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">${escHtml(catLabel)}</span>`
                            : `<span style="color:#aaa;font-size:12px;">—</span>`;
                        return `<tr>
                            <td>${thumbHtml}</td>
                            <td style="font-weight:500;">${escHtml(p.Product_Name || p.name || '')}</td>
                            <td>${catBadge}</td>
                            <td>₱${parseFloat(p.Base_Price || p.price || 0).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2})}</td>
                            <td>${stockBadge}</td>
                            <td><div class="color-chips-wrap">${chipsHtml || '<span style="color:#aaa;font-size:12px;">—</span>'}</div></td>
                            <td style="white-space:nowrap;">
                                <button class="btn-admin-outline" style="padding:5px 12px;font-size:12px;margin-right:4px;" onclick="openModal(${JSON.stringify(p).replace(/"/g,'&quot;')})">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn-admin-outline" style="padding:5px 12px;font-size:12px;border-color:#e06060;color:#c0392b;" onclick="deleteProduct(${parseInt(p.Product_ID || p.id)})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.page || 1, data.data.pages || 1);
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#aaa;padding:32px;">Failed to load products</td></tr>';
                    showToast('Failed to load products', 'error');
                });
        }

        function renderPagination(page, totalPages) {
            const wrap = document.getElementById('productsPagination');
            if (totalPages <= 1) { wrap.innerHTML = ''; return; }
            let html = '';
            for (let i = 1; i <= totalPages; i++) {
                const active = i === page ? 'background:var(--brown-mid);color:#fff;border-color:var(--brown-mid);' : '';
                html += `<button class="btn-admin-outline" style="padding:5px 13px;font-size:13px;${active}" onclick="loadProducts(${i})">${i}</button>`;
            }
            wrap.innerHTML = html;
        }

        function searchProducts() {
            const term = document.getElementById('productSearch').value.trim();
            loadProducts(1, term);
        }

        // --- Modal ---
        function openModal(productData) {
            editingProductId = null;
            currentColors = [];
            pendingImageFilename = null;

            document.getElementById('fieldName').value = '';
            document.getElementById('fieldPrice').value = '';
            document.getElementById('fieldDesc').value = '';
            document.getElementById('fieldStock').value = '';
            document.getElementById('fieldCategory').value = '';
            document.getElementById('colorInput').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('uploadPlaceholder').style.display = '';
            renderColorChips();

            if (productData) {
                editingProductId = productData.Product_ID || productData.id;
                document.getElementById('modalTitle').textContent = 'Edit Product';
                document.getElementById('fieldName').value = productData.Product_Name || productData.name || '';
                document.getElementById('fieldPrice').value = productData.Base_Price || productData.price || '';
                document.getElementById('fieldDesc').value = productData.Description || productData.description || '';
                document.getElementById('fieldStock').value = productData.Stock ?? productData.stock ?? '';
                document.getElementById('fieldCategory').value = productData.Product_Category || '';
                try { currentColors = productData.Product_Colors ? JSON.parse(productData.Product_Colors) : []; } catch(e) { currentColors = []; }
                renderColorChips();
                if (productData.Product_Image) {
                    pendingImageFilename = productData.Product_Image;
                    const prev = document.getElementById('imagePreview');
                    prev.src = `/crochet-bloomsv2/images/products/${productData.Product_Image}`;
                    prev.style.display = 'block';
                    document.getElementById('uploadPlaceholder').style.display = 'none';
                }
            } else {
                document.getElementById('modalTitle').textContent = 'Add Product';
            }

            document.getElementById('productModalOverlay').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('productModalOverlay').style.display = 'none';
        }

        // --- Color Chips ---
        function addColorChip(colorName) {
            colorName = (colorName || '').trim();
            if (!colorName) return;
            if (currentColors.includes(colorName)) return;
            currentColors.push(colorName);
            document.getElementById('colorInput').value = '';
            renderColorChips();
        }

        function removeColorChip(index) {
            currentColors.splice(index, 1);
            renderColorChips();
        }

        function renderColorChips() {
            const wrap = document.getElementById('colorChipsWrap');
            wrap.innerHTML = currentColors.map((c, i) => `
                <span class="color-chip">
                    ${escHtml(c)}
                    <span onclick="removeColorChip(${i})" style="margin-left:5px;cursor:pointer;font-weight:700;color:#9B5E2A;">&times;</span>
                </span>`).join('');
        }

        // --- Image Upload ---
        function handleImageDragOver(e) {
            e.preventDefault();
            document.getElementById('uploadZone').style.borderColor = '#9B5E2A';
        }

        function handleImageDrop(e) {
            e.preventDefault();
            document.getElementById('uploadZone').style.borderColor = '';
            const file = e.dataTransfer.files[0];
            if (file) uploadImageFile(file);
        }

        function handleImageSelect(e) {
            const file = e.target.files[0];
            if (file) uploadImageFile(file);
        }

        function uploadImageFile(file) {
            const formData = new FormData();
            formData.append('image', file);
            showToast('Uploading image...', 'success');
            fetch('/crochet-bloomsv2/admin/api/products.php?action=upload-image', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        pendingImageFilename = data.data.filename;
                        const prev = document.getElementById('imagePreview');
                        prev.src = `/crochet-bloomsv2/images/products/${data.data.filename}`;
                        prev.style.display = 'block';
                        document.getElementById('uploadPlaceholder').style.display = 'none';
                        showToast('Image uploaded', 'success');
                    } else {
                        showToast(data.message || 'Image upload failed', 'error');
                    }
                })
                .catch(() => showToast('Image upload failed', 'error'));
        }

        // --- Save Product ---
        function saveProduct() {
            const name = document.getElementById('fieldName').value.trim();
            const price = document.getElementById('fieldPrice').value.trim();
            const desc = document.getElementById('fieldDesc').value.trim();
            const stock = document.getElementById('fieldStock').value.trim();

            if (!name) { showToast('Product name is required', 'error'); return; }
            if (!price || isNaN(price)) { showToast('Valid price is required', 'error'); return; }

            const category = document.getElementById('fieldCategory').value;
            const payload = {
                name: name,
                price: parseFloat(price),
                description: desc,
                stock: parseInt(stock) || 0,
                colors: currentColors,
                image: pendingImageFilename || null,
                category: category
            };

            const isEdit = !!editingProductId;
            if (isEdit) payload.id = editingProductId;

            const action = isEdit ? 'update' : 'create';
            fetch(`/crochet-bloomsv2/admin/api/products.php?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast(isEdit ? 'Product updated!' : 'Product created!', 'success');
                        closeModal();
                        loadProducts(currentPage, currentSearch);
                    } else {
                        showToast(data.message || 'Save failed', 'error');
                    }
                })
                .catch(() => showToast('Failed to save product', 'error'));
        }

        // --- Delete Product ---
        function deleteProduct(id) {
            if (!confirm('Delete this product? This cannot be undone.')) return;
            fetch(`/crochet-bloomsv2/admin/api/products.php?action=delete&id=${id}`)
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('Product deleted', 'success');
                        loadProducts(currentPage, currentSearch);
                    } else {
                        showToast(data.message || 'Delete failed', 'error');
                    }
                })
                .catch(() => showToast('Failed to delete product', 'error'));
        }

        // --- Init ---
        loadProducts(1, '');
    </script>
</body>
</html>
