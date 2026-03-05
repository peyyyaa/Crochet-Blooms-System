<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Orders</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">

                <!-- Filter Row -->
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
                    <button class="btn-admin" id="filterAll" onclick="setFilter('')">All</button>
                    <button class="btn-admin-outline" id="filterPending" onclick="setFilter('Pending')">Pending</button>
                    <button class="btn-admin-outline" id="filterProcessing" onclick="setFilter('Processing')">Processing</button>
                    <button class="btn-admin-outline" id="filterShipped" onclick="setFilter('Shipped')">Shipped</button>
                    <button class="btn-admin-outline" id="filterDelivered" onclick="setFilter('Delivered')">Delivered</button>
                    <button class="btn-admin-outline" id="filterCancelled" onclick="setFilter('Cancelled')">Cancelled</button>
                    <input type="text" class="admin-search" id="orderSearch" placeholder="Search by order # or customer..." oninput="searchOrders()" style="max-width:280px;margin-left:auto;">
                </div>

                <!-- Orders Table -->
                <div class="admin-card">
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="ordersTbody">
                                <tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="ordersPagination" style="display:flex;gap:8px;justify-content:center;padding:16px 0 4px;flex-wrap:wrap;"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- Order Detail Side Panel -->
    <div id="panelOverlay" onclick="closePanel()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.35);z-index:900;"></div>
    <div id="orderPanel" style="display:none;position:fixed;top:0;right:0;bottom:0;width:420px;max-width:100vw;background:#fff;box-shadow:-4px 0 24px rgba(0,0,0,0.13);z-index:901;overflow-y:auto;flex-direction:column;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 22px 14px;border-bottom:1px solid #F5EBD8;position:sticky;top:0;background:#fff;z-index:2;">
            <div class="admin-card-title" id="panelOrderTitle">Order Details</div>
            <button onclick="closePanel()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#7B4A22;line-height:1;">&times;</button>
        </div>
        <div id="panelBody" style="padding:20px 22px;flex:1;">
            <div style="text-align:center;color:#aaa;padding:40px 0;">Loading...</div>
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
        let currentStatus = '';
        let currentSearch = '';
        let panelOrderId = null;

        // --- Filter Buttons ---
        const filterIds = ['All','Pending','Processing','Shipped','Delivered','Cancelled'];
        function setFilter(status) {
            currentStatus = status;
            filterIds.forEach(f => {
                const btn = document.getElementById('filter' + (f === '' ? 'All' : f));
                if (btn) {
                    btn.className = (f === '' ? status === '' : status === f) ? 'btn-admin' : 'btn-admin-outline';
                }
            });
            loadOrders(1, status, currentSearch);
        }

        function searchOrders() {
            const term = document.getElementById('orderSearch').value.trim();
            currentSearch = term;
            loadOrders(1, currentStatus, term);
        }

        // --- Load Orders ---
        function loadOrders(page, status, search) {
            page = page || 1;
            status = (status !== undefined) ? status : currentStatus;
            search = (search !== undefined) ? search : currentSearch;
            currentPage = page;

            const params = new URLSearchParams({ action: 'list', page: page });
            if (status) params.set('status', status);
            if (search) params.set('search', search);

            const tbody = document.getElementById('ordersTbody');
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>';

            fetch('/crochet-bloomsv2/admin/api/orders.php?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data.orders || data.data.orders.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">No orders found</td></tr>';
                        renderPagination(1, 1);
                        return;
                    }
                    tbody.innerHTML = data.data.orders.map(o => {
                        const rawDate = o.Order_Date || o.created_at || '';
                        const date = rawDate ? new Date(rawDate).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
                        const total = '₱' + parseFloat(o.Total_Amount ?? o.total ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const status = escHtml(o.Status || o.Order_Status || o.status || 'Pending');
                        const itemCount = o.item_count ?? o.items_count ?? '—';
                        const orderId = parseInt(o.Order_ID || o.id);
                        return `<tr>
                            <td style="font-weight:600;">#${orderId}</td>
                            <td>${escHtml(o.customer_name || o.Customer_Name || '—')}</td>
                            <td>${date}</td>
                            <td>${itemCount !== '—' ? itemCount + ' item' + (parseInt(itemCount) !== 1 ? 's' : '') : '—'}</td>
                            <td>${total}</td>
                            <td><span class="badge-status status-${status}">${status}</span></td>
                            <td><button class="btn-admin-outline" style="padding:5px 14px;font-size:12px;" onclick="viewOrder(${orderId})"><i class="bi bi-eye"></i> View</button></td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.page || 1, data.data.pages || 1);
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Failed to load orders</td></tr>';
                    showToast('Failed to load orders', 'error');
                });
        }

        function renderPagination(page, totalPages) {
            const wrap = document.getElementById('ordersPagination');
            if (totalPages <= 1) { wrap.innerHTML = ''; return; }
            let html = '';
            for (let i = 1; i <= totalPages; i++) {
                const active = i === page ? 'background:var(--brown-mid);color:#fff;border-color:var(--brown-mid);' : '';
                html += `<button class="btn-admin-outline" style="padding:5px 13px;font-size:13px;${active}" onclick="loadOrders(${i})">${i}</button>`;
            }
            wrap.innerHTML = html;
        }

        // --- Status Timeline ---
        const STATUS_STEPS = ['Pending', 'Processing', 'Shipped', 'Delivered'];
        function buildTimeline(currentStatus) {
            if (currentStatus === 'Cancelled') {
                return `<div class="order-timeline">
                    <div class="timeline-step done"><div class="timeline-dot"><i class="bi bi-x-lg"></i></div><div class="timeline-label">Cancelled</div></div>
                </div>`;
            }
            const idx = STATUS_STEPS.indexOf(currentStatus);
            const steps = STATUS_STEPS.map((step, i) => {
                const done = i <= idx;
                return `<div class="timeline-step${done ? ' done' : ''}">
                    <div class="timeline-dot"><i class="bi bi-check-lg"></i></div>
                    <div class="timeline-label">${step}</div>
                </div>`;
            }).join('');
            return `<div class="order-timeline">${steps}</div>`;
        }

        // --- View Order ---
        function viewOrder(orderId) {
            panelOrderId = orderId;
            document.getElementById('panelOrderTitle').textContent = 'Order #' + orderId;
            document.getElementById('panelBody').innerHTML = '<div style="text-align:center;color:#aaa;padding:40px 0;">Loading...</div>';
            document.getElementById('orderPanel').style.display = 'flex';
            document.getElementById('panelOverlay').style.display = 'block';

            fetch('/crochet-bloomsv2/admin/api/orders.php?action=detail&id=' + orderId)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data) {
                        document.getElementById('panelBody').innerHTML = '<div style="color:#aaa;text-align:center;padding:32px;">Order not found</div>';
                        return;
                    }
                    const o = data.data;
                    const rawDate = o.Order_Date || o.created_at || '';
                    const date = rawDate ? new Date(rawDate).toLocaleDateString('en-PH', { month: 'long', day: 'numeric', year: 'numeric' }) : '—';
                    const status = o.Status || o.Order_Status || o.status || 'Pending';
                    const items = o.items || o.Items || [];
                    const payMethod = escHtml(o.Payment_Method || o.payment_method || '—');
                    const payStatus = escHtml(o.Payment_Status || o.payment_status || '—');
                    const itemsHtml = items.length > 0
                        ? items.map(it => {
                            const lineTotal = parseFloat(it.Price || it.Base_Price || it.price || 0) * parseInt(it.Quantity || it.quantity || 1);
                            return `<div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #F5EBD8;">
                                <div>
                                    <div style="font-weight:500;font-size:14px;">${escHtml(it.Product_Name || it.name || '—')}</div>
                                    <div style="font-size:12px;color:#888;">Qty: ${escHtml(String(it.Quantity || it.quantity || 1))}</div>
                                </div>
                                <div style="font-weight:600;font-size:14px;">₱${lineTotal.toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2})}</div>
                            </div>`;
                        }).join('')
                        : '<div style="color:#aaa;font-size:13px;">No items found</div>';

                    const total = '₱' + parseFloat(o.Total_Amount ?? o.total ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                    document.getElementById('panelBody').innerHTML = `
                        <div style="font-size:12px;color:#aaa;margin-bottom:16px;">${date}</div>

                        <div style="margin-bottom:18px;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#9B5E2A;font-weight:600;margin-bottom:8px;">Customer</div>
                            <div style="font-weight:600;font-size:15px;">${escHtml(o.customer_name || o.Customer_Name || '—')}</div>
                            <div style="font-size:13px;color:#666;margin-top:3px;">${escHtml(o.customer_email || o.Customer_Email || '—')}</div>
                            <div style="font-size:13px;color:#666;margin-top:2px;">${escHtml(o.customer_phone || o.Customer_Phone || '—')}</div>
                            <div style="font-size:13px;color:#666;margin-top:2px;">${escHtml(o.shipping_address || o.Shipping_Address || o.Address || '—')}</div>
                        </div>

                        <div style="margin-bottom:18px;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#9B5E2A;font-weight:600;margin-bottom:8px;">Items</div>
                            ${itemsHtml}
                            <div style="display:flex;justify-content:space-between;padding:10px 0 0;font-weight:700;font-size:15px;">
                                <span>Total</span><span>${total}</span>
                            </div>
                        </div>

                        <div style="margin-bottom:18px;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#9B5E2A;font-weight:600;margin-bottom:8px;">Payment</div>
                            <div style="font-size:13px;">Method: <strong>${payMethod}</strong></div>
                            <div style="font-size:13px;margin-top:4px;">Status: <span class="badge-status status-${payStatus}">${payStatus}</span></div>
                        </div>

                        <div style="margin-bottom:18px;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#9B5E2A;font-weight:600;margin-bottom:10px;">Order Progress</div>
                            ${buildTimeline(status)}
                        </div>

                        <div style="margin-bottom:8px;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#9B5E2A;font-weight:600;margin-bottom:8px;">Update Status</div>
                            <div style="display:flex;gap:8px;align-items:center;">
                                <select id="panelStatusSelect" style="flex:1;padding:8px 10px;border:1.5px solid #C4895A;border-radius:8px;font-family:DM Sans,sans-serif;font-size:13px;color:#5C3317;background:#fff;outline:none;">
                                    <option value="Pending"${status==='Pending'?' selected':''}>Pending</option>
                                    <option value="Processing"${status==='Processing'?' selected':''}>Processing</option>
                                    <option value="Shipped"${status==='Shipped'?' selected':''}>Shipped</option>
                                    <option value="Delivered"${status==='Delivered'?' selected':''}>Delivered</option>
                                    <option value="Cancelled"${status==='Cancelled'?' selected':''}>Cancelled</option>
                                </select>
                                <button class="btn-admin" style="white-space:nowrap;" onclick="updateOrderStatus(${parseInt(o.Order_ID || o.id)}, document.getElementById('panelStatusSelect').value)">
                                    <i class="bi bi-check-lg"></i> Update
                                </button>
                            </div>
                        </div>
                    `;
                })
                .catch(() => {
                    document.getElementById('panelBody').innerHTML = '<div style="color:#aaa;text-align:center;padding:32px;">Failed to load order</div>';
                    showToast('Failed to load order details', 'error');
                });
        }

        function closePanel() {
            document.getElementById('orderPanel').style.display = 'none';
            document.getElementById('panelOverlay').style.display = 'none';
            panelOrderId = null;
        }

        function updateOrderStatus(orderId, newStatus) {
            fetch('/crochet-bloomsv2/admin/api/orders.php?action=update-status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: orderId, status: newStatus })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('Order status updated to ' + newStatus, 'success');
                        closePanel();
                        loadOrders(currentPage, currentStatus, currentSearch);
                    } else {
                        showToast(data.message || 'Update failed', 'error');
                    }
                })
                .catch(() => showToast('Failed to update status', 'error'));
        }

        // --- Init ---
        loadOrders(1, '', '');
    </script>
</body>
</html>
