<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Analytics — Crochet Blooms Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        /* ── Sales page specific ── */
        .sales-filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 16px 22px;
            border-bottom: 1px solid #f0e8d8;
        }
        .sales-filters select,
        .sales-filters input[type="date"] {
            height: 36px;
            padding: 0 10px;
            border: 1px solid #e0d0bb;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: #3a2a1a;
            background: #fff;
            cursor: pointer;
        }
        .sales-filters select:focus,
        .sales-filters input[type="date"]:focus {
            outline: none;
            border-color: #9B5E2A;
        }
        .date-range-inputs {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .date-range-inputs span { font-size: 12px; color: #888; }
        #customDateWrap { display: none; }
        .sales-filter-actions {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        /* Summary cards */
        .sales-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            padding: 20px 22px;
        }
        .sales-kpi {
            background: #fff;
            border: 1px solid #f0e8d8;
            border-radius: 12px;
            padding: 18px 20px;
            position: relative;
        }
        .sales-kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F5C27A, #e8a84a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #5C3317;
            margin-bottom: 12px;
        }
        .sales-kpi-value {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: #3a2a1a;
            line-height: 1.1;
        }
        .sales-kpi-label {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }
        .sales-kpi-period {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            color: #9B5E2A;
            background: #fdf0d8;
            border-radius: 6px;
            padding: 2px 7px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Charts row */
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            padding: 0 22px 20px;
        }
        @media (max-width: 900px) { .charts-row { grid-template-columns: 1fr; } }
        .chart-card {
            background: #fff;
            border: 1px solid #f0e8d8;
            border-radius: 12px;
            padding: 20px;
        }
        .chart-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-weight: 600;
            color: #3a2a1a;
            margin-bottom: 16px;
        }

        /* Insights row */
        .insights-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 0 22px 20px;
        }
        @media (max-width: 900px) { .insights-row { grid-template-columns: 1fr; } }
        .insight-card {
            background: #fff;
            border: 1px solid #f0e8d8;
            border-radius: 12px;
            padding: 20px;
        }
        .insight-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-weight: 600;
            color: #3a2a1a;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .top-product-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f8f0e4;
        }
        .top-product-row:last-child { border-bottom: none; }
        .top-product-rank {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #f5c27a44;
            color: #9B5E2A;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .top-product-thumb {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5ebd8;
            flex-shrink: 0;
        }
        .top-product-name {
            font-size: 13px;
            font-weight: 500;
            color: #3a2a1a;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .top-product-rev {
            font-size: 13px;
            font-weight: 600;
            color: #7B4A22;
            white-space: nowrap;
        }
        .top-product-units {
            font-size: 11px;
            color: #aaa;
        }
        .low-stock-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f8f0e4;
        }
        .low-stock-row:last-child { border-bottom: none; }
        .low-stock-thumb {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5ebd8;
            flex-shrink: 0;
        }
        .low-stock-name {
            font-size: 13px;
            font-weight: 500;
            color: #3a2a1a;
            flex: 1;
        }
        .low-stock-badge {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 20px;
        }
        .low-stock-badge.critical { background: #fde8e8; color: #c0392b; }
        .low-stock-badge.warning  { background: #fef3cd; color: #856404; }

        /* Sales table section */
        .sales-table-section {
            padding: 0 22px 24px;
        }
        .sales-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .sales-table-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 600;
            color: #3a2a1a;
        }
        .sales-table-controls {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .sales-search {
            height: 36px;
            padding: 0 12px;
            border: 1px solid #e0d0bb;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            width: 220px;
        }
        .sales-search:focus { outline: none; border-color: #9B5E2A; }
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0 0;
            font-size: 13px;
            color: #888;
        }
        .pagination-btns {
            display: flex;
            gap: 6px;
        }
        .page-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e0d0bb;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            font-size: 13px;
            color: #3a2a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .15s;
        }
        .page-btn:hover { border-color: #9B5E2A; color: #9B5E2A; }
        .page-btn.active { background: #9B5E2A; border-color: #9B5E2A; color: #fff; }
        .page-btn:disabled { opacity: .4; cursor: default; }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
                <i class="bi bi-list"></i>
            </button>
            <div class="admin-topbar-title">Sales Analytics</div>
            <div class="admin-topbar-right">
                <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
            </div>
        </div>

        <div class="admin-page-content">

            <!-- Filter Bar -->
            <div class="admin-card" style="margin-bottom:20px;padding:0;">
                <div class="sales-filters">
                    <select id="rangeSelect" onchange="onRangeChange(this.value)">
                        <option value="30">Last 30 Days</option>
                        <option value="today">Today</option>
                        <option value="7">Last 7 Days</option>
                        <option value="90">Last 90 Days</option>
                        <option value="custom">Custom Range</option>
                    </select>

                    <div class="date-range-inputs" id="customDateWrap">
                        <input type="date" id="dateFrom" placeholder="From">
                        <span>to</span>
                        <input type="date" id="dateTo" placeholder="To">
                    </div>

                    <select id="categoryFilter">
                        <option value="">All Categories</option>
                        <option value="bouquet">Bouquet</option>
                        <option value="keychain">Keychain</option>
                        <option value="plushie">Plushie</option>
                        <option value="accessories">Accessories</option>
                        <option value="decor">Decor</option>
                    </select>

                    <select id="payStatusFilter">
                        <option value="">All Payment</option>
                        <option value="Verified">Verified</option>
                        <option value="Pending">Pending</option>
                        <option value="Rejected">Rejected</option>
                        <option value="cod">COD</option>
                    </select>

                    <select id="ordStatusFilter">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>

                    <div class="sales-filter-actions">
                        <button class="btn-admin btn-primary" onclick="applyFilters()">
                            <i class="bi bi-funnel"></i> Apply
                        </button>
                        <button class="btn-admin btn-admin-outline" onclick="resetFilters()">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                        <button class="btn-admin btn-success" onclick="exportCSV()">
                            <i class="bi bi-download"></i> Export CSV
                        </button>
                    </div>
                </div>
            </div>

            <!-- KPI Summary Cards -->
            <div class="admin-card" style="margin-bottom:20px;padding:0;">
                <div style="padding:18px 22px 6px;">
                    <div style="font-family:'Playfair Display',serif;font-size:16px;font-weight:600;color:#3a2a1a;">Sales Summary</div>
                </div>
                <div class="sales-summary-grid" id="summaryGrid">
                    <!-- Injected by JS -->
                    <div class="sales-kpi"><div class="sales-kpi-value">—</div><div class="sales-kpi-label">Loading...</div></div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="charts-row" style="margin-bottom:20px;">
                <div class="chart-card">
                    <div class="chart-card-title">
                        <i class="bi bi-bar-chart-line" style="color:#9B5E2A;margin-right:6px;"></i>
                        Daily Revenue
                        <select id="daysSelect" onchange="loadChartDaily()" style="float:right;height:30px;padding:0 8px;border:1px solid #e0d0bb;border-radius:7px;font-size:12px;font-family:'DM Sans',sans-serif;">
                            <option value="30">Last 30 days</option>
                            <option value="7">Last 7 days</option>
                            <option value="60">Last 60 days</option>
                            <option value="90">Last 90 days</option>
                        </select>
                    </div>
                    <div style="position:relative;height:230px;">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-card-title">
                        <i class="bi bi-pie-chart" style="color:#9B5E2A;margin-right:6px;"></i>
                        Revenue by Category
                    </div>
                    <div style="position:relative;height:230px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Products + Low Stock -->
            <div class="insights-row" style="margin-bottom:20px;">
                <div class="insight-card">
                    <div class="insight-card-title">
                        <i class="bi bi-trophy" style="color:#F5C27A;"></i>
                        Top 5 Products
                    </div>
                    <div id="topProductsList">
                        <div style="text-align:center;color:#aaa;padding:20px;">Loading...</div>
                    </div>
                </div>
                <div class="insight-card">
                    <div class="insight-card-title">
                        <i class="bi bi-exclamation-triangle" style="color:#e67e22;"></i>
                        Low Stock Alerts
                    </div>
                    <div id="lowStockList">
                        <div style="text-align:center;color:#aaa;padding:20px;">Loading...</div>
                    </div>
                </div>
            </div>

            <!-- Sales Table -->
            <div class="sales-table-section">
                <div class="sales-table-header">
                    <div class="sales-table-title">
                        <i class="bi bi-table" style="color:#9B5E2A;margin-right:6px;"></i>
                        Sales Records
                    </div>
                    <div class="sales-table-controls">
                        <input type="text" class="sales-search" id="tableSearch" placeholder="Search customer or order ID…" oninput="onTableSearch()">
                    </div>
                </div>
                <div style="overflow-x:auto;border:1px solid #f0e8d8;border-radius:10px;">
                    <table class="admin-table" id="salesTable">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Products</th>
                                <th>Total</th>
                                <th>Order Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody id="salesTableBody">
                            <tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-bar">
                    <div id="tableInfo">—</div>
                    <div class="pagination-btns" id="paginationBtns"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
/* ===== Utilities ===== */
function escHtml(s) {
    return String(s ?? '')
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function phpMoney(v) {
    return '₱' + parseFloat(v || 0).toLocaleString('en-PH', { minimumFractionDigits:2, maximumFractionDigits:2 });
}
function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = 'admin-toast ' + (type || 'success');
    t.textContent = msg;
    document.body.appendChild(t);
    requestAnimationFrame(() => t.classList.add('show'));
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
}

/* ===== Filter state ===== */
function getFilters(extra = {}) {
    const range      = document.getElementById('rangeSelect').value;
    const category   = document.getElementById('categoryFilter').value;
    const payStatus  = document.getElementById('payStatusFilter').value;
    const ordStatus  = document.getElementById('ordStatusFilter').value;
    const params = { range, category, payment_status: payStatus, order_status: ordStatus, ...extra };
    if (range === 'custom') {
        params.date_from = document.getElementById('dateFrom').value;
        params.date_to   = document.getElementById('dateTo').value;
        delete params.range;
    }
    return params;
}
function buildQS(obj) {
    return Object.entries(obj).filter(([,v]) => v !== '' && v !== undefined && v !== null)
        .map(([k,v]) => encodeURIComponent(k) + '=' + encodeURIComponent(v)).join('&');
}
function onRangeChange(val) {
    document.getElementById('customDateWrap').style.display = val === 'custom' ? 'flex' : 'none';
}
function applyFilters() { loadAll(); }
function resetFilters() {
    document.getElementById('rangeSelect').value   = '30';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('payStatusFilter').value = '';
    document.getElementById('ordStatusFilter').value = '';
    document.getElementById('dateFrom').value = '';
    document.getElementById('dateTo').value   = '';
    document.getElementById('customDateWrap').style.display = 'none';
    currentPage = 1;
    tableSearch = '';
    document.getElementById('tableSearch').value = '';
    loadAll();
}

/* ===== Summary Cards ===== */
function loadSummary() {
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=summary')
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') return;
            const d = data.data;
            const grid = document.getElementById('summaryGrid');
            grid.innerHTML = `
                ${kpiCard('bi-sun', 'Today', d.today?.revenue, d.today?.orders + ' orders')}
                ${kpiCard('bi-calendar-week', 'Last 7 Days', d.week?.revenue, d.week?.orders + ' orders')}
                ${kpiCard('bi-calendar-month', 'This Month', d.month?.revenue, d.month?.orders + ' orders')}
                ${kpiCard('bi-infinity', 'All Time', d.all?.revenue, d.all?.orders + ' orders')}
                ${kpiCardCount('bi-hourglass-split', 'Pending Orders', d.pending, 'orders awaiting action', '#e67e22')}
                ${kpiCardCount('bi-check-circle', 'Delivered Orders', d.delivered, 'successfully fulfilled', '#27ae60')}
            `;
        })
        .catch(() => showToast('Failed to load summary', 'error'));
}
function kpiCard(icon, period, revenue, sub) {
    return `<div class="sales-kpi">
        <div class="sales-kpi-period">${period}</div>
        <div class="sales-kpi-icon"><i class="bi ${escHtml(icon)}"></i></div>
        <div class="sales-kpi-value">${phpMoney(revenue)}</div>
        <div class="sales-kpi-label">${escHtml(sub)}</div>
    </div>`;
}
function kpiCardCount(icon, label, count, sub, color = '#9B5E2A') {
    return `<div class="sales-kpi">
        <div class="sales-kpi-icon" style="background:${color}22;"><i class="bi ${escHtml(icon)}" style="color:${color};"></i></div>
        <div class="sales-kpi-value" style="color:${color};">${parseInt(count) || 0}</div>
        <div class="sales-kpi-label">${escHtml(label)}</div>
        <div class="sales-kpi-label" style="font-size:11px;">${escHtml(sub)}</div>
    </div>`;
}

/* ===== Daily Chart ===== */
let dailyChartInst = null;
function loadChartDaily() {
    const days = document.getElementById('daysSelect').value;
    const f    = getFilters({ days });
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=chart-daily&' + buildQS(f))
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') return;
            const rows   = data.data || [];
            const labels = rows.map(r => {
                const d = new Date(r.day);
                return d.toLocaleDateString('en-PH', { month:'short', day:'numeric' });
            });
            const revenues = rows.map(r => parseFloat(r.revenue));
            const orders   = rows.map(r => parseInt(r.orders));
            const ctx = document.getElementById('dailyChart').getContext('2d');
            if (dailyChartInst) dailyChartInst.destroy();
            dailyChartInst = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Revenue (₱)',
                            data: revenues,
                            backgroundColor: 'rgba(155,94,42,0.18)',
                            borderColor: '#9B5E2A',
                            borderWidth: 1.5,
                            borderRadius: 4,
                            yAxisID: 'yRev',
                        },
                        {
                            label: 'Orders',
                            data: orders,
                            type: 'line',
                            borderColor: '#F5C27A',
                            backgroundColor: 'transparent',
                            pointBackgroundColor: '#F5C27A',
                            pointRadius: 3,
                            tension: 0.4,
                            borderWidth: 2,
                            yAxisID: 'yOrd',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family: 'DM Sans', size: 11 }, boxWidth: 12 } },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.dataset.label === 'Revenue (₱)'
                                    ? ' ' + phpMoney(ctx.parsed.y)
                                    : ' ' + ctx.parsed.y + ' orders'
                            }
                        }
                    },
                    scales: {
                        x: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { family:'DM Sans', size:10 }, maxTicksLimit: 12 } },
                        yRev: {
                            position: 'left',
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { font: { family:'DM Sans', size:10 }, callback: v => '₱' + v.toLocaleString('en-PH') }
                        },
                        yOrd: {
                            position: 'right',
                            beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { font: { family:'DM Sans', size:10 }, stepSize: 1 }
                        }
                    }
                }
            });
        })
        .catch(() => showToast('Failed to load daily chart', 'error'));
}

/* ===== Category Chart ===== */
let catChartInst = null;
function loadChartCategory() {
    const f = getFilters();
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=chart-category&' + buildQS(f))
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') return;
            const rows   = data.data || [];
            const labels = rows.map(r => r.category);
            const values = rows.map(r => parseFloat(r.revenue));
            const palette = ['#9B5E2A','#F5C27A','#C4895A','#7B4A22','#e8c99a','#d4956a','#f0ddc0','#b87333'];
            const ctx = document.getElementById('categoryChart').getContext('2d');
            if (catChartInst) catChartInst.destroy();
            if (!rows.length) {
                catChartInst = null;
                ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
                ctx.font = '13px DM Sans';
                ctx.fillStyle = '#aaa';
                ctx.textAlign = 'center';
                ctx.fillText('No data for selected filters', ctx.canvas.width / 2, ctx.canvas.height / 2);
                return;
            }
            catChartInst = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: palette.slice(0, rows.length),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family:'DM Sans', size:11 }, boxWidth: 12 } },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' ' + phpMoney(ctx.parsed)
                            }
                        }
                    }
                }
            });
        })
        .catch(() => showToast('Failed to load category chart', 'error'));
}

/* ===== Top Products ===== */
function loadTopProducts() {
    const f = getFilters();
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=top-products&' + buildQS(f))
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('topProductsList');
            if (data.status !== 'success' || !data.data.length) {
                el.innerHTML = '<div style="text-align:center;color:#aaa;padding:20px;">No products found</div>';
                return;
            }
            el.innerHTML = data.data.map((p, i) => {
                const img = p.Product_Image
                    ? `/crochet-bloomsv2/images/products/${escHtml(p.Product_Image)}`
                    : '/crochet-bloomsv2/images/products/Bloom.jpeg';
                const units = parseInt(p.units_sold) || 0;
                return `<div class="top-product-row">
                    <div class="top-product-rank">${i + 1}</div>
                    <img class="top-product-thumb" src="${img}" alt="" onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                    <div style="flex:1;min-width:0;">
                        <div class="top-product-name">${escHtml(p.Product_Name)}</div>
                        <div class="top-product-units">${units} unit${units !== 1 ? 's' : ''} sold</div>
                    </div>
                    <div class="top-product-rev">${phpMoney(p.revenue)}</div>
                </div>`;
            }).join('');
        })
        .catch(() => showToast('Failed to load top products', 'error'));
}

/* ===== Low Stock ===== */
function loadLowStock() {
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=low-stock')
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('lowStockList');
            if (data.status !== 'success' || !data.data.length) {
                el.innerHTML = '<div style="text-align:center;color:#27ae60;padding:20px;"><i class="bi bi-check-circle"></i> All products well-stocked!</div>';
                return;
            }
            el.innerHTML = data.data.map(p => {
                const img = p.Product_Image
                    ? `/crochet-bloomsv2/images/products/${escHtml(p.Product_Image)}`
                    : '/crochet-bloomsv2/images/products/Bloom.jpeg';
                const stock   = parseInt(p.Stock);
                const badgeCls = stock === 0 ? 'critical' : 'warning';
                const badgeTxt = stock === 0 ? 'Out of Stock' : stock + ' left';
                return `<div class="low-stock-row">
                    <img class="low-stock-thumb" src="${img}" alt="" onerror="this.src='/crochet-bloomsv2/images/products/Bloom.jpeg'">
                    <div class="low-stock-name">${escHtml(p.Product_Name)}</div>
                    <span class="low-stock-badge ${badgeCls}">${badgeTxt}</span>
                </div>`;
            }).join('');
        })
        .catch(() => showToast('Failed to load low stock', 'error'));
}

/* ===== Sales Table ===== */
let currentPage = 1;
let tableSearch = '';
let searchTimer = null;

function onTableSearch() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        currentPage = 1;
        tableSearch = document.getElementById('tableSearch').value;
        loadTable();
    }, 350);
}

function loadTable(page = currentPage) {
    currentPage = page;
    const f = getFilters({ page, search: tableSearch });
    const tbody = document.getElementById('salesTableBody');
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Loading...</td></tr>';
    fetch('/crochet-bloomsv2/admin/api/sales.php?action=table&' + buildQS(f))
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Failed to load</td></tr>';
                return;
            }
            const { rows, total, pages } = data.data;
            if (!rows || !rows.length) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">No records found</td></tr>';
                document.getElementById('tableInfo').textContent = '0 records';
                document.getElementById('paginationBtns').innerHTML = '';
                return;
            }
            const offset = (currentPage - 1) * data.data.limit;
            tbody.innerHTML = rows.map(r => {
                const date   = r.Order_Date ? new Date(r.Order_Date).toLocaleDateString('en-PH', { month:'short', day:'numeric', year:'numeric' }) : '—';
                const ordSt  = escHtml(r.Order_Status || '');
                const paySt  = escHtml(r.Payment_Status || '—');
                const payMth = escHtml(r.Payment_Method || '—');
                const products = escHtml(r.products || '—');
                return `<tr>
                    <td style="font-weight:600;">#${escHtml(String(r.Order_ID))}</td>
                    <td>${date}</td>
                    <td>${escHtml(r.Customer_Name || '—')}</td>
                    <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${products}">${products}</td>
                    <td style="font-weight:600;">${phpMoney(r.Total_Amount)}</td>
                    <td><span class="badge-status status-${ordSt}">${ordSt}</span></td>
                    <td>
                        <span class="badge-status status-${paySt}">${paySt}</span>
                        <div style="font-size:11px;color:#888;margin-top:2px;">${payMth.toUpperCase()}</div>
                    </td>
                </tr>`;
            }).join('');

            // Info
            const start = offset + 1;
            const end   = Math.min(offset + rows.length, total);
            document.getElementById('tableInfo').textContent = `Showing ${start}–${end} of ${total} records`;

            // Pagination
            renderPagination(pages);
        })
        .catch(() => {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Error loading table</td></tr>';
        });
}

function renderPagination(pages) {
    const bar = document.getElementById('paginationBtns');
    if (pages <= 1) { bar.innerHTML = ''; return; }
    let html = `<button class="page-btn" onclick="loadTable(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}><i class="bi bi-chevron-left"></i></button>`;
    for (let p = Math.max(1, currentPage - 2); p <= Math.min(pages, currentPage + 2); p++) {
        html += `<button class="page-btn${p === currentPage ? ' active' : ''}" onclick="loadTable(${p})">${p}</button>`;
    }
    html += `<button class="page-btn" onclick="loadTable(${currentPage + 1})" ${currentPage === pages ? 'disabled' : ''}><i class="bi bi-chevron-right"></i></button>`;
    bar.innerHTML = html;
}

/* ===== CSV Export ===== */
function exportCSV() {
    const f   = getFilters({ search: tableSearch });
    const qs  = buildQS(f);
    window.open('/crochet-bloomsv2/admin/api/sales.php?action=export&' + qs, '_blank');
}

/* ===== Load All ===== */
function loadAll() {
    loadSummary();
    loadChartDaily();
    loadChartCategory();
    loadTopProducts();
    loadLowStock();
    loadTable(1);
}

loadAll();
</script>
</body>
</html>
