<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Activity Logs</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">
                <div class="admin-card">
                    <div class="admin-card-title">Activity Logs</div>

                    <div class="admin-filters">
                        <div class="filter-section">
                            <span class="filter-label">Action Type</span>
                            <div class="filter-btn-group" id="typeFilterGroup">
                                <button class="btn-admin-sm active" data-type="" onclick="setTypeFilter(this, '')">All</button>
                                <button class="btn-admin-outline btn-admin-sm" data-type="CREATE" onclick="setTypeFilter(this, 'CREATE')">CREATE</button>
                                <button class="btn-admin-outline btn-admin-sm" data-type="UPDATE" onclick="setTypeFilter(this, 'UPDATE')">UPDATE</button>
                                <button class="btn-admin-outline btn-admin-sm" data-type="DELETE" onclick="setTypeFilter(this, 'DELETE')">DELETE</button>
                            </div>
                        </div>
                        <div class="filter-section">
                            <span class="filter-label">Table</span>
                            <div class="filter-btn-group" id="tableFilterGroup">
                                <button class="btn-admin-sm active" data-table="" onclick="setTableFilter(this, '')">All</button>
                                <button class="btn-admin-outline btn-admin-sm" data-table="Product" onclick="setTableFilter(this, 'Product')">Product</button>
                                <button class="btn-admin-outline btn-admin-sm" data-table="Orders" onclick="setTableFilter(this, 'Orders')">Orders</button>
                                <button class="btn-admin-outline btn-admin-sm" data-table="Transaction" onclick="setTableFilter(this, 'Transaction')">Transaction</button>
                                <button class="btn-admin-outline btn-admin-sm" data-table="Review" onclick="setTableFilter(this, 'Review')">Review</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table" id="logsTable">
                            <thead>
                                <tr>
                                    <th>Log #</th>
                                    <th>Action</th>
                                    <th>Table</th>
                                    <th>Record ID</th>
                                    <th>Details</th>
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody id="logsTableBody">
                                <tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">Loading logs...</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="admin-pagination" id="logsPagination"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API = '/crochet-bloomsv2/admin/api/logs.php';
        let currentPage = 1;
        let currentType = '';
        let currentTable = '';

        function showToast(msg, type = 'success') {
            const t = document.createElement('div');
            t.className = `admin-toast ${type}`;
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(() => t.classList.add('show'), 10);
            setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
        }

        function setTypeFilter(btn, type) {
            document.querySelectorAll('#typeFilterGroup button').forEach(b => {
                b.className = 'btn-admin-outline btn-admin-sm';
            });
            btn.className = 'btn-admin-sm active';
            currentType = type;
            currentPage = 1;
            loadLogs(currentPage, currentType, currentTable);
        }

        function setTableFilter(btn, table) {
            document.querySelectorAll('#tableFilterGroup button').forEach(b => {
                b.className = 'btn-admin-outline btn-admin-sm';
            });
            btn.className = 'btn-admin-sm active';
            currentTable = table;
            currentPage = 1;
            loadLogs(currentPage, currentType, currentTable);
        }

        function renderActionBadge(action) {
            const colorMap = {
                'CREATE': { bg: '#e8f5e9', color: '#2e7d32', border: '#a5d6a7' },
                'UPDATE': { bg: '#e3f2fd', color: '#1565c0', border: '#90caf9' },
                'DELETE': { bg: '#ffebee', color: '#c62828', border: '#ef9a9a' }
            };
            const style = colorMap[action] || { bg: '#f5f5f5', color: '#555', border: '#ddd' };
            return `<span style="display:inline-block; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:600; letter-spacing:0.5px; background:${style.bg}; color:${style.color}; border:1px solid ${style.border};">${escHtml(action)}</span>`;
        }

        function loadLogs(page, type, table) {
            const tbody = document.getElementById('logsTableBody');
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">Loading...</td></tr>';

            let url = `${API}?action=list&page=${page}`;
            if (type) url += `&type=${encodeURIComponent(type)}`;
            if (table) url += `&table=${encodeURIComponent(table)}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') {
                        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:32px; color:#c00;">${data.message || 'Failed to load logs.'}</td></tr>`;
                        return;
                    }
                    const rows = data.data.logs;
                    if (!rows || rows.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#999;">No logs found.</td></tr>';
                        renderPagination(0, page, 30);
                        return;
                    }
                    tbody.innerHTML = rows.map(log => {
                        return `<tr>
                            <td style="color:#999; font-size:13px;">#${log.Log_ID}</td>
                            <td>${renderActionBadge(log.Action_Type)}</td>
                            <td style="font-weight:500; color:#555;">${escHtml(log.Table_Name || '—')}</td>
                            <td style="color:#888; font-size:13px;">${log.Record_ID || '—'}</td>
                            <td style="color:#444; font-size:13px; max-width:280px; word-break:break-word;">${escHtml(log.Action_Details || '—')}</td>
                            <td style="color:#888; font-size:12px; white-space:nowrap;">${formatTimestamp(log.Action_Time)}</td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.total || rows.length, page, 30);
                })
                .catch(err => {
                    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:32px; color:#c00;">Error loading logs.</td></tr>`;
                    console.error(err);
                });
        }

        function renderPagination(total, page, perPage) {
            const container = document.getElementById('logsPagination');
            const totalPages = Math.ceil(total / perPage);
            if (totalPages <= 1) { container.innerHTML = ''; return; }

            let html = '';
            if (page > 1) {
                html += `<button class="btn-admin-outline btn-admin-sm" onclick="goToPage(${page - 1})"><i class="bi bi-chevron-left"></i></button>`;
            }

            let start = Math.max(1, page - 2);
            let end = Math.min(totalPages, page + 2);
            if (start > 1) html += `<button class="btn-admin-outline btn-admin-sm" onclick="goToPage(1)">1</button>${start > 2 ? '<span style="padding:0 4px; color:#999;">…</span>' : ''}`;
            for (let i = start; i <= end; i++) {
                html += `<button class="btn-admin-sm ${i === page ? 'active' : 'btn-admin-outline'}" onclick="goToPage(${i})">${i}</button>`;
            }
            if (end < totalPages) html += `${end < totalPages - 1 ? '<span style="padding:0 4px; color:#999;">…</span>' : ''}<button class="btn-admin-outline btn-admin-sm" onclick="goToPage(${totalPages})">${totalPages}</button>`;
            if (page < totalPages) {
                html += `<button class="btn-admin-outline btn-admin-sm" onclick="goToPage(${page + 1})"><i class="bi bi-chevron-right"></i></button>`;
            }

            container.innerHTML = html;
        }

        function goToPage(page) {
            currentPage = page;
            loadLogs(currentPage, currentType, currentTable);
        }

        function formatTimestamp(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' })
                + ' ' + d.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        // Init
        loadLogs(1, '', '');
    </script>

    <style>
        .admin-filters {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        .filter-section {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 80px;
        }
        .filter-btn-group {
            display: flex;
            gap: 6px;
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
            align-items: center;
        }
    </style>
</body>
</html>
