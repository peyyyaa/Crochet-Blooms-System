<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Reviews</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">
                <div class="admin-card">
                    <div class="admin-card-title">Customer Reviews</div>

                    <div class="admin-filters">
                        <div class="filter-btn-group" id="ratingFilterGroup">
                            <button class="btn-admin-sm active" data-rating="" onclick="setRatingFilter(this, '')">All</button>
                            <button class="btn-admin-outline btn-admin-sm" data-rating="5" onclick="setRatingFilter(this, '5')">5&#9733;</button>
                            <button class="btn-admin-outline btn-admin-sm" data-rating="4" onclick="setRatingFilter(this, '4')">4&#9733;</button>
                            <button class="btn-admin-outline btn-admin-sm" data-rating="3" onclick="setRatingFilter(this, '3')">3&#9733;</button>
                            <button class="btn-admin-outline btn-admin-sm" data-rating="2" onclick="setRatingFilter(this, '2')">2&#9733;</button>
                            <button class="btn-admin-outline btn-admin-sm" data-rating="1" onclick="setRatingFilter(this, '1')">1&#9733;</button>
                        </div>
                        <input type="text" class="admin-search" id="reviewSearch" placeholder="Search by product name..." oninput="debounceSearch()">
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table" id="reviewsTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Customer</th>
                                    <th>Rating</th>
                                    <th>Comment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="reviewsTableBody">
                                <tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">Loading reviews...</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="admin-pagination" id="reviewsPagination"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API = '/crochet-bloomsv2/admin/api/reviews.php';
        let currentPage = 1;
        let currentRating = '';
        let currentSearch = '';
        let searchTimer = null;

        function showToast(msg, type = 'success') {
            const t = document.createElement('div');
            t.className = `admin-toast ${type}`;
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(() => t.classList.add('show'), 10);
            setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
        }

        function renderStars(rating) {
            const r = parseInt(rating) || 0;
            return '<span class="stars-filled">' + '★'.repeat(r) + '</span>' +
                   '<span class="stars-empty">' + '☆'.repeat(5 - r) + '</span>';
        }

        function setRatingFilter(btn, rating) {
            document.querySelectorAll('#ratingFilterGroup button').forEach(b => {
                b.className = 'btn-admin-outline btn-admin-sm';
            });
            btn.className = 'btn-admin-sm active';
            currentRating = rating;
            currentPage = 1;
            loadReviews(currentPage, currentRating, currentSearch);
        }

        function debounceSearch() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                currentSearch = document.getElementById('reviewSearch').value.trim();
                currentPage = 1;
                loadReviews(currentPage, currentRating, currentSearch);
            }, 350);
        }

        function loadReviews(page, rating, search) {
            const tbody = document.getElementById('reviewsTableBody');
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">Loading...</td></tr>';

            let url = `${API}?action=list&page=${page}`;
            if (rating) url += `&rating=${encodeURIComponent(rating)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') {
                        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:32px; color:#c00;">${data.message || 'Failed to load reviews.'}</td></tr>`;
                        return;
                    }
                    const rows = data.data.reviews;
                    if (!rows || rows.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">No reviews found.</td></tr>';
                        renderPagination(0, page, 20);
                        return;
                    }
                    tbody.innerHTML = rows.map(rv => {
                        const comment = rv.Comment ? (rv.Comment.length > 80 ? rv.Comment.substring(0, 80) + '…' : rv.Comment) : '—';
                        const imgSrc = rv.Product_Image
                            ? `/crochet-bloomsv2/images/products/${escHtml(rv.Product_Image)}`
                            : '/crochet-bloomsv2/images/placeholder.jpg';
                        return `<tr id="review-row-${rv.Review_ID}">
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <img src="${imgSrc}" alt="${escHtml(rv.Product_Name)}"
                                         style="width:48px; height:48px; object-fit:cover; border-radius:6px; flex-shrink:0;"
                                         onerror="this.src='/crochet-bloomsv2/images/placeholder.jpg'">
                                    <span style="font-weight:500; color:#333;">${escHtml(rv.Product_Name || '—')}</span>
                                </div>
                            </td>
                            <td>${escHtml(rv.Customer_Name || '—')}</td>
                            <td>
                                <span class="review-stars" title="${rv.Rating} out of 5">${renderStars(rv.Rating)}</span>
                            </td>
                            <td style="color:#555; font-size:13px;">${escHtml(comment)}</td>
                            <td style="font-size:13px; color:#888;">${formatDate(rv.Created_At)}</td>
                            <td>
                                <button class="btn-danger-sm" onclick="deleteReview(${rv.Review_ID}, document.getElementById('review-row-${rv.Review_ID}'))">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.total || rows.length, page, 20);
                })
                .catch(err => {
                    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:32px; color:#c00;">Error loading reviews.</td></tr>`;
                    console.error(err);
                });
        }

        function deleteReview(reviewId, rowEl) {
            if (!confirm('Are you sure you want to delete this review? This action cannot be undone.')) return;

            fetch(`${API}?action=delete&id=${reviewId}`, { method: 'DELETE' })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('Review deleted successfully.', 'success');
                        if (rowEl) {
                            rowEl.style.transition = 'opacity 0.3s';
                            rowEl.style.opacity = '0';
                            setTimeout(() => rowEl.remove(), 300);
                        }
                    } else {
                        showToast(data.message || 'Failed to delete review.', 'error');
                    }
                })
                .catch(err => {
                    showToast('Network error. Please try again.', 'error');
                    console.error(err);
                });
        }

        function renderPagination(total, page, perPage) {
            const container = document.getElementById('reviewsPagination');
            const totalPages = Math.ceil(total / perPage);
            if (totalPages <= 1) { container.innerHTML = ''; return; }
            let html = '';
            for (let i = 1; i <= totalPages; i++) {
                html += `<button class="btn-admin-sm ${i === page ? 'active' : 'btn-admin-outline'}" onclick="goToPage(${i})">${i}</button>`;
            }
            container.innerHTML = html;
        }

        function goToPage(page) {
            currentPage = page;
            loadReviews(currentPage, currentRating, currentSearch);
        }

        function formatDate(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        // Init
        loadReviews(1, '', '');
    </script>

    <style>
        .filter-btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .admin-pagination {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--cream-dark, #F5EBD8);
        }
        .review-stars {
            font-size: 16px;
            letter-spacing: 1px;
        }
        .stars-filled {
            color: #f5a623;
        }
        .stars-empty {
            color: #ccc;
        }
    </style>
</body>
</html>
