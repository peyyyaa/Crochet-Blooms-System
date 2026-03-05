<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Dashboard</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">

                <!-- Stat Cards -->
                <div class="stat-cards-row" id="statCardsRow">
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-cart-check"></i></div>
                        <div class="stat-card-value" id="statOrdersVal">—</div>
                        <div class="stat-card-label">Total Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-cash-coin"></i></div>
                        <div class="stat-card-value" id="statRevenueVal">—</div>
                        <div class="stat-card-label">Total Revenue</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-box-seam"></i></div>
                        <div class="stat-card-value" id="statProductsVal">—</div>
                        <div class="stat-card-label">Total Products</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-card-value" id="statPendingVal">—</div>
                        <div class="stat-card-label">Pending Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon"><i class="bi bi-people"></i></div>
                        <div class="stat-card-value" id="statCustomersVal">—</div>
                        <div class="stat-card-label">Total Customers</div>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="admin-card" style="margin-bottom:24px;">
                    <div class="admin-card-title" style="margin-bottom:16px;">Revenue — Last 30 Days</div>
                    <div style="position:relative;height:260px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Quick Links -->
                <div style="display:flex;gap:12px;margin-bottom:28px;flex-wrap:wrap;">
                    <a href="/crochet-bloomsv2/admin/products.php" class="btn-admin-outline" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <i class="bi bi-box-seam"></i> Products
                    </a>
                    <a href="/crochet-bloomsv2/admin/orders.php" class="btn-admin-outline" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <i class="bi bi-receipt"></i> Orders
                    </a>
                    <a href="/crochet-bloomsv2/admin/customers.php" class="btn-admin-outline" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <i class="bi bi-people"></i> Customers
                    </a>
                    <a href="/crochet-bloomsv2/admin/transactions.php" class="btn-admin-outline" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <i class="bi bi-credit-card"></i> Transactions
                    </a>
                </div>

                <!-- Recent Orders -->
                <div class="admin-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                        <div class="admin-card-title">Recent Orders</div>
                        <a href="/crochet-bloomsv2/admin/orders.php" class="btn-admin-outline" style="font-size:13px;text-decoration:none;">View All</a>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="recentOrdersTbody">
                                <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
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

        function loadStats() {
            fetch('/crochet-bloomsv2/admin/api/orders.php?action=stats')
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        const s = data.data;
                        document.getElementById('statOrdersVal').textContent = s.total_orders ?? '0';
                        const rev = parseFloat(s.total_revenue ?? 0);
                        document.getElementById('statRevenueVal').textContent = '₱' + rev.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        document.getElementById('statProductsVal').textContent = s.total_products ?? '0';
                        document.getElementById('statPendingVal').textContent = s.orders_by_status?.Pending ?? s.orders_by_status?.['Pending'] ?? '0';
                        document.getElementById('statCustomersVal').textContent = s.total_customers ?? '0';
                    } else {
                        showToast('Failed to load statistics', 'error');
                    }
                })
                .catch(() => showToast('Failed to load statistics', 'error'));
        }

        let revenueChartInstance = null;
        function loadChart() {
            fetch('/crochet-bloomsv2/admin/api/orders.php?action=sales-chart')
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') return;
                    const labels = (data.data.rows || []).map(d => d.day);
                    const values = (data.data.rows || []).map(d => parseFloat(d.revenue));
                    const ctx = document.getElementById('revenueChart').getContext('2d');
                    if (revenueChartInstance) revenueChartInstance.destroy();
                    revenueChartInstance = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Revenue (₱)',
                                data: values,
                                borderColor: '#9B5E2A',
                                backgroundColor: 'rgba(245,194,122,0.15)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#7B4A22',
                                pointRadius: 3,
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: ctx => '₱' + ctx.parsed.y.toLocaleString('en-PH', { minimumFractionDigits: 2 })
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { color: 'rgba(0,0,0,0.04)' },
                                    ticks: { font: { family: 'DM Sans', size: 11 }, maxTicksLimit: 10 }
                                },
                                y: {
                                    grid: { color: 'rgba(0,0,0,0.04)' },
                                    ticks: {
                                        font: { family: 'DM Sans', size: 11 },
                                        callback: v => '₱' + v.toLocaleString('en-PH')
                                    },
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                })
                .catch(() => showToast('Failed to load chart data', 'error'));
        }

        function loadRecentOrders() {
            fetch('/crochet-bloomsv2/admin/api/orders.php?action=stats')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('recentOrdersTbody');
                    if (data.status !== 'success' || !data.data.recent_orders || data.data.recent_orders.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">No recent orders</td></tr>';
                        return;
                    }
                    tbody.innerHTML = data.data.recent_orders.map(o => {
                        const rawDate = o.Order_Date || '';
                        const date = rawDate ? new Date(rawDate).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—';
                        const amount = '₱' + parseFloat(o.Total_Amount ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const status = escHtml(o.Order_Status || 'Pending');
                        return `<tr>
                            <td style="font-weight:600;">#${escHtml(String(o.Order_ID || ''))}</td>
                            <td>${escHtml(o.Customer_Name || '—')}</td>
                            <td>${date}</td>
                            <td>${amount}</td>
                            <td><span class="badge-status status-${status}">${status}</span></td>
                        </tr>`;
                    }).join('');
                })
                .catch(() => {
                    document.getElementById('recentOrdersTbody').innerHTML = '<tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">Failed to load orders</td></tr>';
                });
        }

        loadStats();
        loadChart();
        loadRecentOrders();
    </script>
</body>
</html>
