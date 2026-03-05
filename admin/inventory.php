<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /crochet-bloomsv2/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory — Crochet Blooms Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        /* ── Inventory-specific styles ── */
        .inv-search-wrap { position:relative; }
        .inv-search-wrap i { position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px; pointer-events:none; }
        .inv-search-wrap input { padding:7px 12px 7px 32px; border:1px solid #e0d4c8; border-radius:8px; font-size:13px; font-family:inherit; outline:none; width:210px; transition:border-color 0.2s; }
        .inv-search-wrap input:focus { border-color:var(--brown-light, #C4895A); }

        /* Status filter pills */
        .status-pills { display:flex; gap:6px; }
        .status-pill { padding:5px 14px; border-radius:20px; font-size:12px; font-weight:500; cursor:pointer; border:1.5px solid #e0d4c8; background:#fff; color:#777; transition:all 0.15s; }
        .status-pill.active { background:var(--brown-dark,#5C3317); color:#fff; border-color:var(--brown-dark,#5C3317); }

        /* Stock cell */
        .stock-cell { display:flex; flex-direction:column; gap:3px; }
        .stock-qty { font-size:16px; font-weight:700; line-height:1; }
        .stock-qty.ok     { color:#2e7d32; }
        .stock-qty.low    { color:#e65100; }
        .stock-qty.out    { color:#c62828; }
        .stock-min { font-size:11px; color:#aaa; }

        /* Price cells */
        .price-cell { font-size:13px; }
        .price-cell .label { font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:0.4px; }

        /* Action buttons row */
        .row-actions { display:flex; gap:5px; flex-wrap:wrap; }

        /* ── Edit modal sections ── */
        .modal-section { margin-bottom:4px; }
        .modal-section-header {
            display:flex; align-items:center; gap:8px;
            font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px;
            color:var(--brown-mid, #7B4A22); margin-bottom:12px; padding-bottom:7px;
            border-bottom:1px solid var(--cream-dark, #F5EBD8);
        }
        .modal-section-header i { font-size:14px; }
        .field-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .field-group { margin-bottom:14px; }
        .field-group:last-child { margin-bottom:0; }
        .field-label { display:block; font-size:12px; font-weight:600; color:#666; margin-bottom:5px; }
        .field-input {
            width:100%; padding:9px 12px; border:1.5px solid #e0d4c8; border-radius:8px;
            font-size:13px; font-family:inherit; outline:none; transition:border-color 0.2s;
            background:#fff; color:#333;
        }
        .field-input:focus { border-color:var(--brown-light, #C4895A); }
        .field-input-prefix { position:relative; }
        .field-input-prefix span { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px; font-weight:500; }
        .field-input-prefix .field-input { padding-left:24px; }

        /* Status toggle */
        .status-toggle { display:flex; border:1.5px solid #e0d4c8; border-radius:8px; overflow:hidden; }
        .status-toggle button {
            flex:1; padding:8px 10px; border:none; cursor:pointer; font-size:13px; font-weight:500;
            font-family:inherit; background:#f9f5f1; color:#999; transition:all 0.15s;
        }
        .status-toggle button.active-btn { background:var(--brown-dark,#5C3317); color:#fff; }
        .status-toggle button:first-child { border-right:1px solid #e0d4c8; }

        /* ── Adjust Stock modal ── */
        .adjust-type-toggle { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:18px; }
        .adjust-type-btn {
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            gap:6px; padding:16px 10px; border-radius:12px; border:2px solid #e0d4c8;
            cursor:pointer; background:#fff; font-family:inherit; transition:all 0.18s;
        }
        .adjust-type-btn i { font-size:22px; }
        .adjust-type-btn span { font-size:13px; font-weight:600; }
        .adjust-type-btn small { font-size:11px; color:#aaa; }
        .adjust-type-btn.selected-add    { border-color:#2e7d32; background:#e8f5e9; }
        .adjust-type-btn.selected-add i  { color:#2e7d32; }
        .adjust-type-btn.selected-add span { color:#2e7d32; }
        .adjust-type-btn.selected-remove  { border-color:#c62828; background:#ffebee; }
        .adjust-type-btn.selected-remove i  { color:#c62828; }
        .adjust-type-btn.selected-remove span { color:#c62828; }
        .adjust-material-info {
            display:flex; align-items:center; gap:10px; padding:12px 14px;
            background:var(--cream, #FDF6EE); border-radius:10px; margin-bottom:18px;
        }
        .adjust-material-info .mat-name { font-weight:600; font-size:14px; color:var(--brown-dark,#5C3317); }
        .adjust-material-info .mat-stock { font-size:12px; color:#888; }

        /* History log in side panel */
        .log-entry { display:flex; gap:12px; padding:10px 0; border-bottom:1px solid var(--cream-dark,#F5EBD8); }
        .log-entry:last-child { border-bottom:none; }
        .log-dot { width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:13px; }
        .log-dot.add { background:#e8f5e9; color:#2e7d32; }
        .log-dot.remove { background:#ffebee; color:#c62828; }
        .log-info { flex:1; }
        .log-info .log-title { font-size:13px; font-weight:500; color:#333; }
        .log-info .log-sub { font-size:11px; color:#aaa; margin-top:2px; }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="admin-main">
        <div class="admin-topbar">
            <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
                <i class="bi bi-list"></i>
            </button>
            <div class="admin-topbar-title">Inventory</div>
            <div class="admin-topbar-right">
                <span style="font-size:13px; color:#aaa;"><?php echo date('F j, Y'); ?></span>
            </div>
        </div>

        <div class="admin-page-content">

            <!-- Summary cards -->
            <div class="stat-cards-row" id="summaryCards"></div>

            <div class="admin-card" style="margin-top:16px;">
                <!-- Toolbar -->
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <div class="inv-search-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" id="searchInput" placeholder="Search materials…" oninput="debounceSearch()">
                        </div>
                        <div class="status-pills">
                            <button class="status-pill active" onclick="setStatusFilter('', this)">All</button>
                            <button class="status-pill" onclick="setStatusFilter('Active', this)">Active</button>
                            <button class="status-pill" onclick="setStatusFilter('Inactive', this)">Inactive</button>
                        </div>
                    </div>
                    <button class="btn-admin btn-primary" onclick="openEditModal()">
                        <i class="bi bi-plus-lg"></i> Add Material
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Material Name</th>
                                <th>Unit</th>
                                <th>Stock</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryBody">
                            <tr><td colspan="8" style="text-align:center; padding:36px; color:#aaa;">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="resultsCount" style="font-size:12px; color:#aaa; margin-top:10px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- ══ EDIT / ADD MODAL ══ -->
<div class="admin-modal-overlay" id="editModal" onclick="if(event.target===this) closeEditModal()">
    <div class="admin-modal" style="max-width:520px;">
        <div class="admin-modal-header">
            <span id="editModalTitle">Add Material</span>
            <button class="admin-modal-close" onclick="closeEditModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="admin-modal-body" style="max-height:70vh; overflow-y:auto;">

            <!-- Section: Material Info -->
            <div class="modal-section">
                <div class="modal-section-header">
                    <i class="bi bi-tag"></i> Material Info
                </div>
                <div class="field-group">
                    <label class="field-label">Material Name <span style="color:#c00;">*</span></label>
                    <input type="text" id="fName" class="field-input" placeholder="e.g. Red Milk Cotton Yarn">
                </div>
                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Unit</label>
                        <select id="fUnit" class="field-input">
                            <option value="pcs">pcs</option>
                            <option value="skeins">skeins</option>
                            <option value="meters">meters</option>
                            <option value="rolls">rolls</option>
                            <option value="sheets">sheets</option>
                            <option value="sets">sets</option>
                            <option value="bags">bags</option>
                            <option value="boxes">boxes</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Status</label>
                        <div class="status-toggle">
                            <button id="btnActive" class="active-btn" onclick="setStatus('Active')">
                                <i class="bi bi-check-circle"></i> Active
                            </button>
                            <button id="btnInactive" onclick="setStatus('Inactive')">
                                <i class="bi bi-pause-circle"></i> Inactive
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Stock -->
            <div class="modal-section">
                <div class="modal-section-header">
                    <i class="bi bi-boxes"></i> Stock
                </div>
                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Current Stock</label>
                        <input type="number" id="fQty" class="field-input" min="0" placeholder="0">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Min Stock Alert</label>
                        <input type="number" id="fMinStock" class="field-input" min="0" placeholder="0"
                            title="Get a warning when stock falls at or below this number">
                    </div>
                </div>
            </div>

            <!-- Section: Pricing -->
            <div class="modal-section">
                <div class="modal-section-header">
                    <i class="bi bi-coin"></i> Pricing
                </div>
                <div class="field-row">
                    <div class="field-group">
                        <label class="field-label">Cost Price (₱)</label>
                        <div class="field-input-prefix">
                            <span>₱</span>
                            <input type="number" id="fCostPrice" class="field-input" min="0" step="0.01" placeholder="0.00">
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Selling Price (₱)</label>
                        <div class="field-input-prefix">
                            <span>₱</span>
                            <input type="number" id="fSellingPrice" class="field-input" min="0" step="0.01" placeholder="0.00">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="admin-modal-footer">
            <button class="btn-admin btn-admin-outline" onclick="closeEditModal()">Cancel</button>
            <button class="btn-admin btn-primary" id="saveBtn" onclick="saveMaterial()">
                <i class="bi bi-check-lg"></i> Save
            </button>
        </div>
    </div>
</div>

<!-- ══ ADJUST STOCK MODAL ══ -->
<div class="admin-modal-overlay" id="adjustModal" onclick="if(event.target===this) closeAdjustModal()">
    <div class="admin-modal" style="max-width:440px;">
        <div class="admin-modal-header">
            <span>Adjust Stock</span>
            <button class="admin-modal-close" onclick="closeAdjustModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="admin-modal-body">
            <div class="adjust-material-info">
                <i class="bi bi-archive" style="font-size:22px; color:var(--brown-light,#C4895A);"></i>
                <div>
                    <div class="mat-name" id="adjustMatName">—</div>
                    <div class="mat-stock">Current stock: <strong id="adjustMatStock">—</strong></div>
                </div>
            </div>

            <div class="adjust-type-toggle">
                <button class="adjust-type-btn selected-add" id="btnAddType" onclick="setAdjustType('add')">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Add Stock</span>
                    <small>Restocked / received</small>
                </button>
                <button class="adjust-type-btn" id="btnRemoveType" onclick="setAdjustType('remove')">
                    <i class="bi bi-dash-circle-fill"></i>
                    <span>Remove Stock</span>
                    <small>Used / damaged / sold</small>
                </button>
            </div>

            <div class="field-group">
                <label class="field-label">Quantity <span style="color:#c00;">*</span></label>
                <input type="number" id="adjQty" class="field-input" min="1" placeholder="Enter quantity">
            </div>
            <div class="field-group">
                <label class="field-label">Reason <span style="color:#c00;">*</span></label>
                <select id="adjReason" class="field-input">
                    <option value="">— Select reason —</option>
                    <option value="Restocked">Restocked</option>
                    <option value="Custom Order">Custom Order</option>
                    <option value="Sold">Sold</option>
                    <option value="Damaged">Damaged</option>
                    <option value="Lost">Lost</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="field-group">
                <label class="field-label">Notes <span style="font-weight:400; color:#aaa;">(optional)</span></label>
                <textarea id="adjNotes" class="field-input" rows="2" placeholder="Any additional details…" style="resize:vertical;"></textarea>
            </div>
        </div>
        <div class="admin-modal-footer">
            <button class="btn-admin btn-admin-outline" onclick="closeAdjustModal()">Cancel</button>
            <button class="btn-admin btn-primary" id="adjustBtn" onclick="submitAdjustment()">
                <i class="bi bi-check-lg"></i> Confirm
            </button>
        </div>
    </div>
</div>

<!-- ══ HISTORY SIDE PANEL ══ -->
<div class="side-panel-overlay" id="historyOverlay" style="display:none;" onclick="closeHistory()"></div>
<div class="side-panel" id="historyPanel" style="display:none;">
    <div style="display:flex; align-items:center; justify-content:space-between; padding:18px 20px; border-bottom:1px solid var(--cream-dark,#F5EBD8);">
        <div>
            <div style="font-weight:700; font-size:15px;" id="historyTitle">Adjustment History</div>
            <div style="font-size:12px; color:#aaa;" id="historySubtitle"></div>
        </div>
        <button onclick="closeHistory()" style="background:none; border:none; font-size:18px; cursor:pointer; color:#aaa;"><i class="bi bi-x-lg"></i></button>
    </div>
    <div id="historyBody" style="padding:16px 20px; overflow-y:auto; flex:1;">
        <div style="text-align:center; padding:32px; color:#aaa;">Loading…</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const API      = '/crochet-bloomsv2/admin/api/inventory.php';
let editingId   = null;
let adjustingId = null;
let adjustType  = 'add';
let currentStatus = '';
let selectedStatus = 'Active';
let searchTimer = null;

/* ─── Utilities ─── */
function showToast(msg, type = 'success') {
    const t = document.createElement('div');
    t.className = `admin-toast ${type}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3200);
}
function esc(s) {
    if (s == null) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function peso(v) { return '₱' + parseFloat(v || 0).toFixed(2); }
function debounceSearch() { clearTimeout(searchTimer); searchTimer = setTimeout(loadInventory, 350); }

function setStatusFilter(status, btn) {
    currentStatus = status;
    document.querySelectorAll('.status-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    loadInventory();
}

/* ─── Load & render ─── */
function loadInventory() {
    const search = document.getElementById('searchInput').value.trim();
    let url = `${API}?action=list`;
    if (search) url += '&search=' + encodeURIComponent(search);
    if (currentStatus) url += '&status=' + encodeURIComponent(currentStatus);

    fetch(url).then(r => r.json()).then(data => {
        if (data.status !== 'success') {
            document.getElementById('inventoryBody').innerHTML =
                `<tr><td colspan="8" style="text-align:center;padding:36px;color:#c00;">${esc(data.message)}</td></tr>`;
            return;
        }
        renderSummary(data.data.items);
        renderTable(data.data.items);
        document.getElementById('resultsCount').textContent =
            data.data.items.length + ' material' + (data.data.items.length !== 1 ? 's' : '');
    }).catch(() => {
        document.getElementById('inventoryBody').innerHTML =
            '<tr><td colspan="8" style="text-align:center;padding:36px;color:#c00;">Failed to load inventory.</td></tr>';
    });
}

function renderSummary(items) {
    const total    = items.length;
    const outOf    = items.filter(i => parseInt(i.Quantity_Available) === 0).length;
    const low      = items.filter(i => parseInt(i.Quantity_Available) > 0 && parseInt(i.Quantity_Available) <= parseInt(i.Min_Stock || 0)).length;
    const totalVal = items.reduce((s, i) => s + parseFloat(i.Quantity_Available) * parseFloat(i.Cost_Price || 0), 0);

    document.getElementById('summaryCards').innerHTML = `
        <div class="stat-card">
            <div class="stat-icon" style="background:#e3f2fd;color:#1565c0;"><i class="bi bi-archive"></i></div>
            <div><div class="stat-value">${total}</div><div class="stat-label">Total Materials</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff8e1;color:#f57f17;"><i class="bi bi-exclamation-triangle"></i></div>
            <div><div class="stat-value">${low}</div><div class="stat-label">Low / At Risk</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#ffebee;color:#c62828;"><i class="bi bi-x-circle"></i></div>
            <div><div class="stat-value">${outOf}</div><div class="stat-label">Out of Stock</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f5e9;color:#2e7d32;"><i class="bi bi-coin"></i></div>
            <div><div class="stat-value">₱${totalVal.toFixed(2)}</div><div class="stat-label">Total Stock Value</div></div>
        </div>`;
}

function stockClass(qty, min) {
    qty = parseInt(qty); min = parseInt(min || 0);
    if (qty === 0) return 'out';
    if (qty <= min) return 'low';
    return 'ok';
}

function statusBadge(status) {
    if (status === 'Inactive')
        return '<span class="badge-status status-Cancelled">Inactive</span>';
    return '<span class="badge-status status-Delivered">Active</span>';
}

function renderTable(items) {
    if (!items || items.length === 0) {
        document.getElementById('inventoryBody').innerHTML =
            '<tr><td colspan="8" style="text-align:center;padding:36px;color:#aaa;">No materials found.</td></tr>';
        return;
    }
    document.getElementById('inventoryBody').innerHTML = items.map(item => {
        const sc     = stockClass(item.Quantity_Available, item.Min_Stock);
        const hasMin = parseInt(item.Min_Stock) > 0;
        const nameSafe = esc(item.Material_Name).replace(/'/g, "\\'");
        return `<tr>
            <td style="font-weight:500;">${esc(item.Material_Name)}</td>
            <td style="color:#888; font-size:13px;">${esc(item.Unit || 'pcs')}</td>
            <td>
                <div class="stock-cell">
                    <span class="stock-qty ${sc}">${item.Quantity_Available}</span>
                    ${hasMin ? `<span class="stock-min">min: ${item.Min_Stock}</span>` : ''}
                </div>
            </td>
            <td>
                <div class="price-cell">
                    <div class="label">Cost</div>
                    ${item.Cost_Price > 0 ? peso(item.Cost_Price) : '<span style="color:#ccc;">—</span>'}
                </div>
            </td>
            <td>
                <div class="price-cell">
                    <div class="label">Selling</div>
                    ${item.Selling_Price > 0 ? peso(item.Selling_Price) : '<span style="color:#ccc;">—</span>'}
                </div>
            </td>
            <td>${statusBadge(item.Status)}</td>
            <td style="color:#aaa; font-size:12px;">${esc(item.Last_Updated) || '—'}</td>
            <td>
                <div class="row-actions">
                    <button class="btn-admin btn-success btn-admin-sm" title="Adjust Stock"
                        onclick="openAdjustModal(${item.Inventory_ID}, '${nameSafe}', ${item.Quantity_Available})">
                        <i class="bi bi-plus-slash-minus"></i>
                    </button>
                    <button class="btn-admin btn-admin-outline btn-admin-sm" title="Edit"
                        onclick="openEditModal(${item.Inventory_ID})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-admin btn-admin-outline btn-admin-sm" title="History"
                        onclick="openHistory(${item.Inventory_ID}, '${nameSafe}')">
                        <i class="bi bi-clock-history"></i>
                    </button>
                    <button class="btn-admin btn-danger btn-admin-sm" title="Delete"
                        onclick="deleteMaterial(${item.Inventory_ID}, '${nameSafe}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

/* ─── Edit Modal ─── */
function openEditModal(id = null) {
    editingId = id;
    document.getElementById('editModalTitle').textContent = id ? 'Edit Material' : 'Add Material';

    if (id) {
        // Fetch current data
        fetch(`${API}?action=list`).then(r => r.json()).then(data => {
            const item = data.data.items.find(i => i.Inventory_ID == id);
            if (!item) return;
            document.getElementById('fName').value         = item.Material_Name || '';
            document.getElementById('fUnit').value         = item.Unit || 'pcs';
            document.getElementById('fQty').value          = item.Quantity_Available ?? '';
            document.getElementById('fMinStock').value     = item.Min_Stock ?? '';
            document.getElementById('fCostPrice').value    = item.Cost_Price > 0 ? item.Cost_Price : '';
            document.getElementById('fSellingPrice').value = item.Selling_Price > 0 ? item.Selling_Price : '';
            setStatus(item.Status || 'Active');
        });
    } else {
        document.getElementById('fName').value         = '';
        document.getElementById('fUnit').value         = 'pcs';
        document.getElementById('fQty').value          = '';
        document.getElementById('fMinStock').value     = '';
        document.getElementById('fCostPrice').value    = '';
        document.getElementById('fSellingPrice').value = '';
        setStatus('Active');
    }

    document.getElementById('editModal').classList.add('open');
    setTimeout(() => document.getElementById('fName').focus(), 100);
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
    editingId = null;
}
function setStatus(val) {
    selectedStatus = val;
    document.getElementById('btnActive').classList.toggle('active-btn', val === 'Active');
    document.getElementById('btnInactive').classList.toggle('active-btn', val === 'Inactive');
}
function saveMaterial() {
    const name = document.getElementById('fName').value.trim();
    const qty  = document.getElementById('fQty').value;
    if (!name) { showToast('Material name is required.', 'error'); return; }
    if (qty === '' || parseInt(qty) < 0) { showToast('Enter a valid quantity (0 or more).', 'error'); return; }

    const btn = document.getElementById('saveBtn');
    btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving…';

    const payload = {
        name,
        quantity:      parseInt(qty),
        min_stock:     parseInt(document.getElementById('fMinStock').value || 0),
        unit:          document.getElementById('fUnit').value,
        cost_price:    parseFloat(document.getElementById('fCostPrice').value || 0),
        selling_price: parseFloat(document.getElementById('fSellingPrice').value || 0),
        status:        selectedStatus,
    };
    if (editingId) payload.id = editingId;

    fetch(`${API}?action=${editingId ? 'update' : 'create'}`, {
        method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload)
    }).then(r => r.json()).then(data => {
        if (data.status === 'success') {
            showToast(editingId ? 'Material updated.' : 'Material added.', 'success');
            closeEditModal(); loadInventory();
        } else { showToast(data.message || 'Save failed.', 'error'); }
    }).catch(() => showToast('Connection error.', 'error'))
    .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-lg"></i> Save'; });
}

/* ─── Adjust Stock Modal ─── */
function openAdjustModal(id, name, currentQty) {
    adjustingId = id;
    document.getElementById('adjustMatName').textContent  = name;
    document.getElementById('adjustMatStock').textContent = currentQty;
    document.getElementById('adjQty').value    = '';
    document.getElementById('adjReason').value = '';
    document.getElementById('adjNotes').value  = '';
    setAdjustType('add');
    document.getElementById('adjustModal').classList.add('open');
    setTimeout(() => document.getElementById('adjQty').focus(), 100);
}
function closeAdjustModal() {
    document.getElementById('adjustModal').classList.remove('open');
    adjustingId = null;
}
function setAdjustType(type) {
    adjustType = type;
    const addBtn    = document.getElementById('btnAddType');
    const removeBtn = document.getElementById('btnRemoveType');
    addBtn.className    = 'adjust-type-btn' + (type === 'add'    ? ' selected-add'    : '');
    removeBtn.className = 'adjust-type-btn' + (type === 'remove' ? ' selected-remove' : '');

    // Update reason options based on type
    const reasonSel = document.getElementById('adjReason');
    const addReasons    = ['Restocked','Custom Order','Other'];
    const removeReasons = ['Sold','Used','Damaged','Lost','Custom Order','Other'];
    const reasons = type === 'add' ? addReasons : removeReasons;
    reasonSel.innerHTML = '<option value="">— Select reason —</option>' +
        reasons.map(r => `<option value="${r}">${r}</option>`).join('');
}
function submitAdjustment() {
    const qty    = parseInt(document.getElementById('adjQty').value);
    const reason = document.getElementById('adjReason').value;
    if (!qty || qty <= 0) { showToast('Enter a valid quantity.', 'error'); return; }
    if (!reason) { showToast('Please select a reason.', 'error'); return; }

    const btn = document.getElementById('adjustBtn');
    btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Confirming…';

    fetch(`${API}?action=adjust-stock`, {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            inventory_id: adjustingId, type: adjustType, quantity: qty, reason,
            notes: document.getElementById('adjNotes').value.trim()
        })
    }).then(r => r.json()).then(data => {
        if (data.status === 'success') {
            const verb = adjustType === 'add' ? 'added to' : 'removed from';
            showToast(`${qty} ${verb} stock. New total: ${data.data.new_quantity}`, 'success');
            closeAdjustModal(); loadInventory();
        } else { showToast(data.message || 'Adjustment failed.', 'error'); }
    }).catch(() => showToast('Connection error.', 'error'))
    .finally(() => { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-lg"></i> Confirm'; });
}

/* ─── History Panel ─── */
function openHistory(id, name) {
    document.getElementById('historyTitle').textContent    = 'Adjustment History';
    document.getElementById('historySubtitle').textContent = name;
    document.getElementById('historyOverlay').style.display = 'block';
    document.getElementById('historyPanel').style.display   = 'flex';
    loadHistory(id);
}
function closeHistory() {
    document.getElementById('historyOverlay').style.display = 'none';
    document.getElementById('historyPanel').style.display   = 'none';
}
function loadHistory(id) {
    document.getElementById('historyBody').innerHTML = '<div style="text-align:center;padding:32px;color:#aaa;">Loading…</div>';
    fetch(`${API}?action=get-log&id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success' || !data.data.logs.length) {
                document.getElementById('historyBody').innerHTML =
                    '<div style="text-align:center;padding:32px;color:#aaa;">No adjustment history yet.</div>';
                return;
            }
            document.getElementById('historyBody').innerHTML = data.data.logs.map(log => {
                const isAdd = log.Adjustment_Type === 'add';
                const date  = log.Adjusted_At ? new Date(log.Adjusted_At).toLocaleString('en-PH', {month:'short',day:'numeric',year:'numeric',hour:'2-digit',minute:'2-digit'}) : '—';
                return `<div class="log-entry">
                    <div class="log-dot ${isAdd ? 'add' : 'remove'}">
                        <i class="bi bi-${isAdd ? 'plus' : 'dash'}-lg"></i>
                    </div>
                    <div class="log-info">
                        <div class="log-title">
                            ${isAdd ? '+' : '-'}${log.Quantity} — ${esc(log.Reason || 'No reason')}
                        </div>
                        ${log.Notes ? `<div class="log-sub" style="color:#888;">${esc(log.Notes)}</div>` : ''}
                        <div class="log-sub">${date}</div>
                    </div>
                </div>`;
            }).join('');
        });
}

/* ─── Delete ─── */
function deleteMaterial(id, name) {
    if (!confirm(`Delete "${name}"?\nThis will also erase all adjustment history for this material.`)) return;
    fetch(`${API}?action=delete&id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') { showToast('Material deleted.', 'success'); loadInventory(); }
            else showToast(data.message || 'Delete failed.', 'error');
        }).catch(() => showToast('Connection error.', 'error'));
}

loadInventory();
</script>
</body>
</html>
