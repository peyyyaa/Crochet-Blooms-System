<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Customers</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">

                <!-- Search -->
                <div style="margin-bottom:16px;">
                    <input type="text" class="admin-search" id="customerSearch" placeholder="Search by name or email..." oninput="searchCustomers()" style="max-width:320px;">
                </div>

                <!-- Customers Table -->
                <div class="admin-card">
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Avatar</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="customersTbody">
                                <tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="customersPagination" style="display:flex;gap:8px;justify-content:center;padding:16px 0 4px;flex-wrap:wrap;"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- Customer Detail Modal -->
    <div class="admin-modal-overlay" id="customerModalOverlay" onclick="if(event.target===this)closeCustomerModal()">
        <div class="admin-modal admin-modal-lg" style="max-width:600px;">
            <div class="admin-modal-header">
                <span id="customerModalTitle">Customer Details</span>
                <button class="admin-modal-close" onclick="closeCustomerModal()"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="admin-modal-body" id="customerModalBody" style="max-height:75vh; overflow-y:auto;">
                <div style="text-align:center;color:#aaa;padding:40px;">Loading...</div>
            </div>
            <div class="admin-modal-footer">
                <button class="btn-admin btn-admin-outline" onclick="closeCustomerModal()">Close</button>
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

        // --- Generate initials avatar ---
        function initialsAvatar(name) {
            const parts = String(name || '?').trim().split(/\s+/);
            const initials = parts.length >= 2
                ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                : (parts[0][0] || '?').toUpperCase();
            return `<div style="width:40px;height:40px;border-radius:50%;background:var(--brown-mid,#7B4A22);color:#FDF6EE;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;font-family:'Playfair Display',serif;flex-shrink:0;">${escHtml(initials)}</div>`;
        }

        // --- State ---
        let currentPage = 1;
        let currentSearch = '';

        // --- Load Customers ---
        function loadCustomers(page, search) {
            page = page || 1;
            search = (search !== undefined) ? search : currentSearch;
            currentPage = page;
            currentSearch = search;

            const params = new URLSearchParams({ action: 'list', page: page });
            if (search) params.set('search', search);

            const tbody = document.getElementById('customersTbody');
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Loading...</td></tr>';

            fetch('/crochet-bloomsv2/admin/api/customers.php?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data.customers || data.data.customers.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">No customers found</td></tr>';
                        renderPagination(1, 1);
                        return;
                    }
                    tbody.innerHTML = data.data.customers.map(c => {
                        const name = c.Customer_Name || c.name || '—';
                        const email = c.Customer_Email || c.email || '—';
                        const phone = c.Customer_Phone || c.phone || '—';
                        const orders = c.order_count ?? c.orders_count ?? '0';
                        const spent = '₱' + parseFloat(c.total_spent ?? c.totalSpent ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const cid = parseInt(c.Customer_ID || c.id);
                        return `<tr>
                            <td>${initialsAvatar(name)}</td>
                            <td style="font-weight:500;">${escHtml(name)}</td>
                            <td style="font-size:13px;color:#555;">${escHtml(email)}</td>
                            <td style="font-size:13px;color:#555;">${escHtml(phone)}</td>
                            <td style="text-align:center;">${escHtml(String(orders))}</td>
                            <td style="font-weight:600;">${spent}</td>
                            <td>
                                <button class="btn-admin-outline" style="padding:5px 14px;font-size:12px;" onclick="viewCustomer(${cid})">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.page || 1, data.data.pages || 1);
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:32px;">Failed to load customers</td></tr>';
                    showToast('Failed to load customers', 'error');
                });
        }

        function renderPagination(page, totalPages) {
            const wrap = document.getElementById('customersPagination');
            if (totalPages <= 1) { wrap.innerHTML = ''; return; }
            let html = '';
            for (let i = 1; i <= totalPages; i++) {
                const active = i === page ? 'background:var(--brown-mid);color:#fff;border-color:var(--brown-mid);' : '';
                html += `<button class="btn-admin-outline" style="padding:5px 13px;font-size:13px;${active}" onclick="loadCustomers(${i})">${i}</button>`;
            }
            wrap.innerHTML = html;
        }

        function searchCustomers() {
            const term = document.getElementById('customerSearch').value.trim();
            loadCustomers(1, term);
        }

        // --- View Customer ---
        function viewCustomer(customerId) {
            document.getElementById('customerModalTitle').textContent = 'Customer Details';
            document.getElementById('customerModalBody').innerHTML = '<div style="text-align:center;color:#aaa;padding:40px;">Loading...</div>';
            document.getElementById('customerModalOverlay').classList.add('open');

            fetch('/crochet-bloomsv2/admin/api/customers.php?action=detail&id=' + customerId)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data) {
                        document.getElementById('customerModalBody').innerHTML = '<div style="color:#aaa;text-align:center;padding:40px;">Customer not found</div>';
                        return;
                    }
                    const c      = data.data;
                    const name   = c.Customer_Name || '—';
                    const email  = c.Customer_Email || '—';
                    const phone  = c.Customer_Phone || '—';
                    const addr   = c.Customer_Address || '—';
                    const uname  = c.Customer_Username ? '@' + c.Customer_Username : '';
                    const joined = c.Created_At ? new Date(c.Created_At).toLocaleDateString('en-PH', { month: 'long', day: 'numeric', year: 'numeric' }) : '—';
                    const spent  = '₱' + parseFloat(c.total_spent || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    const oCount = c.order_count || 0;
                    const orders = c.orders || [];

                    document.getElementById('customerModalTitle').textContent = name;

                    // Build orders rows
                    const orderRows = orders.length
                        ? orders.map(o => {
                            const d  = o.Order_Date ? new Date(o.Order_Date).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
                            const t  = '₱' + parseFloat(o.Total_Amount || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            const st = escHtml(o.Order_Status || 'Pending');
                            return `<tr>
                                <td style="font-weight:600; color:var(--brown-dark,#5C3317);">#${o.Order_ID}</td>
                                <td style="color:#666; font-size:13px;">${d}</td>
                                <td style="font-weight:600;">${t}</td>
                                <td><span class="badge-status status-${st}">${st}</span></td>
                            </tr>`;
                        }).join('')
                        : '<tr><td colspan="4" style="text-align:center;color:#aaa;padding:20px;">No orders yet</td></tr>';

                    document.getElementById('customerModalBody').innerHTML = `
                        <!-- Header: avatar + name + stats -->
                        <div style="display:flex; align-items:center; gap:18px; margin-bottom:20px;">
                            <div style="width:64px; height:64px; border-radius:50%; background:var(--brown-mid,#7B4A22); color:#FDF6EE;
                                        display:flex; align-items:center; justify-content:center;
                                        font-weight:700; font-size:22px; font-family:'Playfair Display',serif; flex-shrink:0;">
                                ${escHtml((name.trim().split(/\s+/).map(w => w[0]).slice(0,2).join('')).toUpperCase())}
                            </div>
                            <div>
                                <div style="font-size:18px; font-weight:700; color:var(--brown-dark,#5C3317);">${escHtml(name)}</div>
                                ${uname ? `<div style="font-size:13px; color:#aaa; margin-top:2px;">${escHtml(uname)}</div>` : ''}
                                <div style="font-size:12px; color:#aaa; margin-top:3px;"><i class="bi bi-calendar3" style="margin-right:4px;"></i>Member since ${joined}</div>
                            </div>
                        </div>

                        <!-- Stat pills -->
                        <div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
                            <div style="flex:1; min-width:100px; background:var(--cream,#FDF6EE); border-radius:10px; padding:12px 16px; text-align:center;">
                                <div style="font-size:20px; font-weight:700; color:var(--brown-dark,#5C3317);">${oCount}</div>
                                <div style="font-size:11px; color:#aaa; text-transform:uppercase; letter-spacing:0.4px; margin-top:2px;">Orders</div>
                            </div>
                            <div style="flex:1; min-width:100px; background:var(--cream,#FDF6EE); border-radius:10px; padding:12px 16px; text-align:center;">
                                <div style="font-size:20px; font-weight:700; color:var(--brown-dark,#5C3317);">${spent}</div>
                                <div style="font-size:11px; color:#aaa; text-transform:uppercase; letter-spacing:0.4px; margin-top:2px;">Total Spent</div>
                            </div>
                        </div>

                        <!-- Contact info -->
                        <div style="background:var(--cream,#FDF6EE); border-radius:12px; padding:16px 18px; margin-bottom:20px;">
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; font-size:13px;">
                                <div>
                                    <div style="color:#9B5E2A; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; margin-bottom:4px;">
                                        <i class="bi bi-envelope" style="margin-right:4px;"></i>Email
                                    </div>
                                    <div style="color:#333; word-break:break-all;">${escHtml(email)}</div>
                                </div>
                                <div>
                                    <div style="color:#9B5E2A; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; margin-bottom:4px;">
                                        <i class="bi bi-telephone" style="margin-right:4px;"></i>Phone
                                    </div>
                                    <div style="color:#333;">${escHtml(String(phone))}</div>
                                </div>
                                <div style="grid-column:1/-1;">
                                    <div style="color:#9B5E2A; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; margin-bottom:4px;">
                                        <i class="bi bi-geo-alt" style="margin-right:4px;"></i>Address
                                    </div>
                                    <div style="color:#333;">${escHtml(addr)}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent orders -->
                        <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:#9B5E2A; margin-bottom:10px;">
                            <i class="bi bi-bag-check" style="margin-right:5px;"></i>Recent Orders
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="admin-table">
                                <thead>
                                    <tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th></tr>
                                </thead>
                                <tbody>${orderRows}</tbody>
                            </table>
                        </div>
                    `;
                })
                .catch(() => {
                    document.getElementById('customerModalBody').innerHTML = '<div style="color:#aaa;text-align:center;padding:40px;">Failed to load customer details.</div>';
                    showToast('Failed to load customer details', 'error');
                });
        }

        function closeCustomerModal() {
            document.getElementById('customerModalOverlay').classList.remove('open');
        }

        // --- Init ---
        loadCustomers(1, '');
    </script>
</body>
</html>
