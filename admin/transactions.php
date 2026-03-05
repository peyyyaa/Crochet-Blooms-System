<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions — Crochet Blooms Admin</title>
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
                <div class="admin-topbar-title">Transactions</div>
                <div class="admin-topbar-right">
                    <span class="text-muted" style="font-size:13px;"><?php echo date('F j, Y'); ?></span>
                </div>
            </div>
            <div class="admin-page-content">
                <div class="admin-card">
                    <div class="admin-card-title">Payment Transactions</div>

                    <div class="admin-filters">
                        <div class="filter-btn-group" id="statusFilterGroup">
                            <button class="btn-admin-sm active" data-status="" onclick="setStatusFilter(this, '')">All</button>
                            <button class="btn-admin-outline btn-admin-sm" data-status="Pending" onclick="setStatusFilter(this, 'Pending')">Pending</button>
                            <button class="btn-admin-outline btn-admin-sm" data-status="Verified" onclick="setStatusFilter(this, 'Verified')">Verified</button>
                            <button class="btn-admin-outline btn-admin-sm" data-status="Rejected" onclick="setStatusFilter(this, 'Rejected')">Rejected</button>
                        </div>
                        <input type="text" class="admin-search" id="txSearch" placeholder="Search by customer or order #..." oninput="debounceSearch()">
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table" id="txTable">
                            <thead>
                                <tr>
                                    <th>TX #</th>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount (₱)</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="txTableBody">
                                <tr><td colspan="8" style="text-align:center; padding:32px; color:#999;">Loading transactions...</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="admin-pagination" id="txPagination"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Detail Modal -->
    <div class="admin-modal-overlay" id="txModalOverlay" onclick="closeTxModal(event)">
        <div class="admin-modal" id="txModal">
            <div class="admin-modal-header">
                <span id="txModalTitle">Transaction Details</span>
                <button class="admin-modal-close" onclick="closeTxModalDirect()">&times;</button>
            </div>
            <div class="admin-modal-body" id="txModalBody">
                <div style="text-align:center; padding:32px; color:#999;">Loading...</div>
            </div>
            <div class="admin-modal-footer" id="txModalFooter"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API = '/crochet-bloomsv2/admin/api/transactions.php';
        let currentPage = 1;
        let currentStatus = '';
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

        function setStatusFilter(btn, status) {
            document.querySelectorAll('#statusFilterGroup button').forEach(b => {
                b.className = 'btn-admin-outline btn-admin-sm';
            });
            btn.className = 'btn-admin-sm active';
            currentStatus = status;
            currentPage = 1;
            loadTransactions(currentPage, currentStatus, currentSearch);
        }

        function debounceSearch() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                currentSearch = document.getElementById('txSearch').value.trim();
                currentPage = 1;
                loadTransactions(currentPage, currentStatus, currentSearch);
            }, 350);
        }

        function loadTransactions(page, status, search) {
            const tbody = document.getElementById('txTableBody');
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:32px; color:#999;">Loading...</td></tr>';

            let url = `${API}?action=list&page=${page}`;
            if (status) url += `&status=${encodeURIComponent(status)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success') {
                        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:32px; color:#c00;">${data.message || 'Failed to load transactions.'}</td></tr>`;
                        return;
                    }
                    const rows = data.data.transactions;
                    if (!rows || rows.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:32px; color:#999;">No transactions found.</td></tr>';
                        renderPagination(0, page, 20);
                        return;
                    }
                    tbody.innerHTML = rows.map(tx => {
                        const isPending = tx.Payment_Status === 'Pending';
                        const actionBtns = isPending
                            ? `<button class="btn-admin-sm" style="background:#2e7d32; color:#fff; border:none; margin-right:4px;" onclick="updateTxStatus(${tx.Transaction_ID}, 'Verified')"><i class="bi bi-check-lg"></i> Verify</button>
                               <button class="btn-danger-sm" onclick="updateTxStatus(${tx.Transaction_ID}, 'Rejected')"><i class="bi bi-x-lg"></i> Reject</button>`
                            : `<button class="btn-admin-outline btn-admin-sm" onclick="viewTransaction(${tx.Transaction_ID})"><i class="bi bi-eye"></i> View</button>`;
                        return `<tr>
                            <td>#${tx.Transaction_ID}</td>
                            <td><a href="#" onclick="viewTransaction(${tx.Transaction_ID}); return false;" style="color:var(--brown-warm); text-decoration:none; font-weight:500;">#${tx.Order_ID}</a></td>
                            <td>${escHtml(tx.Customer_Name || '—')}</td>
                            <td>${formatDate(tx.Transaction_Date)}</td>
                            <td style="font-weight:600;">₱${parseFloat(tx.Total_Amount).toFixed(2)}</td>
                            <td>${escHtml(tx.Payment_Method || '—')}</td>
                            <td><span class="badge-status status-${tx.Payment_Status}">${tx.Payment_Status}</span></td>
                            <td>
                                ${isPending ? `<button class="btn-admin-outline btn-admin-sm" onclick="viewTransaction(${tx.Transaction_ID})" style="margin-right:4px;"><i class="bi bi-eye"></i> View</button>` : ''}
                                ${actionBtns}
                            </td>
                        </tr>`;
                    }).join('');
                    renderPagination(data.data.total || rows.length, page, 20);
                })
                .catch(err => {
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:32px; color:#c00;">Error loading transactions.</td></tr>`;
                    console.error(err);
                });
        }

        function renderPagination(total, page, perPage) {
            const container = document.getElementById('txPagination');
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
            loadTransactions(currentPage, currentStatus, currentSearch);
        }

        function viewTransaction(txId) {
            const overlay = document.getElementById('txModalOverlay');
            const body = document.getElementById('txModalBody');
            const footer = document.getElementById('txModalFooter');
            body.innerHTML = '<div style="text-align:center; padding:32px; color:#999;">Loading...</div>';
            footer.innerHTML = '';
            overlay.style.display = 'flex';

            fetch(`${API}?action=detail&id=${txId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.status !== 'success' || !data.data) {
                        body.innerHTML = '<div style="color:#c00; padding:16px;">Failed to load transaction details.</div>';
                        return;
                    }
                    const tx = data.data;
                    const proofUrl = tx.Payment_Proof
                        ? `/crochet-bloomsv2/uploads/payments/${escHtml(tx.Payment_Proof)}`
                        : null;
                    const proofHtml = proofUrl
                        ? `<div style="margin-top:8px;">
                               <img src="${proofUrl}" alt="Payment Proof"
                                   style="max-width:100%; max-height:220px; object-fit:contain; border-radius:8px; border:1.5px solid var(--cream-dark); cursor:zoom-in; display:block;"
                                   onclick="viewProofFullSize('${proofUrl}')"
                                   onerror="this.outerHTML='<span style=\'color:#c00;font-size:13px;\'>Image could not be loaded</span>'">
                               <div style="font-size:11px; color:#aaa; margin-top:5px;"><i class="bi bi-zoom-in" style="margin-right:3px;"></i>Click to view full size</div>
                           </div>`
                        : '<span style="color:#999; font-style:italic;">No proof uploaded</span>';

                    body.innerHTML = `
                        <div class="tx-detail-grid">
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Transaction ID</span>
                                <span class="tx-detail-value">#${tx.Transaction_ID}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Order ID</span>
                                <span class="tx-detail-value">#${tx.Order_ID}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Date</span>
                                <span class="tx-detail-value">${formatDate(tx.Transaction_Date)}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Customer</span>
                                <span class="tx-detail-value">${escHtml(tx.Customer_Name || '—')}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Email</span>
                                <span class="tx-detail-value">${escHtml(tx.Customer_Email || '—')}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Amount</span>
                                <span class="tx-detail-value" style="font-weight:700; color:var(--brown-warm);">₱${parseFloat(tx.Total_Amount).toFixed(2)}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Payment Method</span>
                                <span class="tx-detail-value">${escHtml(tx.Payment_Method || '—')}</span>
                            </div>
                            <div class="tx-detail-row">
                                <span class="tx-detail-label">Status</span>
                                <span class="tx-detail-value"><span class="badge-status status-${tx.Payment_Status}">${tx.Payment_Status}</span></span>
                            </div>
                            <div class="tx-detail-row" style="flex-direction:column; align-items:flex-start;">
                                <span class="tx-detail-label">Payment Proof</span>
                                <div style="margin-top:8px; width:100%;">${proofHtml}</div>
                            </div>
                        </div>
                    `;

                    if (tx.Payment_Status === 'Pending') {
                        footer.innerHTML = `
                            <button class="btn-admin" style="background:#2e7d32; border-color:#2e7d32;" onclick="updateTxStatus(${tx.Transaction_ID}, 'Verified')">
                                <i class="bi bi-check-lg"></i> Verify Payment
                            </button>
                            <button class="btn-danger-sm" style="padding:8px 18px; font-size:14px;" onclick="updateTxStatus(${tx.Transaction_ID}, 'Rejected')">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                        `;
                    } else {
                        footer.innerHTML = `<button class="btn-admin-outline" onclick="closeTxModalDirect()">Close</button>`;
                    }
                })
                .catch(err => {
                    body.innerHTML = '<div style="color:#c00; padding:16px;">Error loading details.</div>';
                    console.error(err);
                });
        }

        function updateTxStatus(txId, status) {
            const label = status === 'Verified' ? 'verify' : 'reject';
            if (!confirm(`Are you sure you want to ${label} this transaction?`)) return;

            fetch(`${API}?action=update-status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ transaction_id: txId, status: status })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(`Transaction ${status.toLowerCase()} successfully.`, 'success');
                    closeTxModalDirect();
                    loadTransactions(currentPage, currentStatus, currentSearch);
                } else {
                    showToast(data.message || 'Update failed.', 'error');
                }
            })
            .catch(err => {
                showToast('Network error. Please try again.', 'error');
                console.error(err);
            });
        }

        function viewProofFullSize(url) {
            let lb = document.getElementById('proofLightbox');
            if (!lb) {
                lb = document.createElement('div');
                lb.id = 'proofLightbox';
                lb.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.88);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:zoom-out;padding:20px;';
                lb.onclick = () => lb.remove();
                lb.innerHTML = `
                    <div style="position:relative;max-width:90vw;max-height:90vh;">
                        <img id="proofLightboxImg" src="" alt="Payment Proof"
                            style="max-width:90vw;max-height:90vh;object-fit:contain;border-radius:10px;box-shadow:0 8px 40px rgba(0,0,0,0.6);">
                        <button onclick="document.getElementById('proofLightbox').remove()"
                            style="position:absolute;top:-14px;right:-14px;width:32px;height:32px;border-radius:50%;background:#fff;border:none;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.3);">
                            &times;
                        </button>
                    </div>`;
                document.body.appendChild(lb);
            }
            document.getElementById('proofLightboxImg').src = url;
            lb.style.display = 'flex';
        }

        function closeTxModal(event) {
            if (event.target === document.getElementById('txModalOverlay')) {
                closeTxModalDirect();
            }
        }

        function closeTxModalDirect() {
            document.getElementById('txModalOverlay').style.display = 'none';
        }

        function formatDate(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
        }

        function escHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        // Init
        loadTransactions(1, '', '');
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
        .tx-detail-grid {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .tx-detail-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0e8de;
        }
        .tx-detail-row:last-child {
            border-bottom: none;
        }
        .tx-detail-label {
            min-width: 140px;
            font-size: 13px;
            color: #888;
            font-weight: 500;
        }
        .tx-detail-value {
            font-size: 14px;
            color: #333;
        }
        .admin-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .admin-modal-close {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #666;
            line-height: 1;
        }
        .admin-modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
    </style>
</body>
</html>
