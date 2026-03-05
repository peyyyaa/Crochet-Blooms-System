<?php
// Determine active page for sidebar highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$adminName   = $_SESSION['admin_name'] ?? 'Admin';
$adminAvatar = $_SESSION['admin_avatar'] ?? null;
$avatarUrl   = $adminAvatar ? '/crochet-bloomsv2/images/avatars/' . $adminAvatar : null;

$navItems = [
    'index'        => ['icon' => 'bi-speedometer2',  'label' => 'Dashboard'],
    'products'     => ['icon' => 'bi-box-seam',       'label' => 'Products'],
    'inventory'    => ['icon' => 'bi-archive',         'label' => 'Inventory'],
    'orders'       => ['icon' => 'bi-cart-check',     'label' => 'Orders'],
    'customers'    => ['icon' => 'bi-people',          'label' => 'Customers'],
    'transactions' => ['icon' => 'bi-credit-card',    'label' => 'Transactions'],
    'sales'        => ['icon' => 'bi-graph-up',        'label' => 'Sales'],
    'reviews'      => ['icon' => 'bi-star-half',      'label' => 'Reviews'],
    'logs'         => ['icon' => 'bi-journal-text',   'label' => 'Activity Logs'],
    'profile'      => ['icon' => 'bi-person-gear',    'label' => 'My Profile'],
];
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <i class="bi bi-flower1"></i>
        <span class="brand-text">Crochet Blooms<span class="brand-sub">Admin Panel</span></span>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($navItems as $page => $item): ?>
        <a href="/crochet-bloomsv2/admin/<?= $page === 'index' ? '' : $page . '.php' ?>"
           class="sidebar-link<?= $currentPage === $page ? ' active' : '' ?>">
            <i class="bi <?= $item['icon'] ?>"></i>
            <span><?= $item['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-admin-info">
            <?php if ($avatarUrl): ?>
            <div class="sidebar-avatar"><img src="<?= htmlspecialchars($avatarUrl) ?>" alt="avatar"></div>
            <?php else: ?>
            <div class="sidebar-avatar">
                <?= strtoupper(mb_substr($adminName, 0, 1)) ?>
            </div>
            <?php endif; ?>
            <div>
                <div class="sidebar-admin-name"><?= htmlspecialchars($adminName) ?></div>
                <div class="sidebar-admin-role">Administrator</div>
            </div>
        </div>
        <a class="sidebar-logout-btn" href="/crochet-bloomsv2/" target="_blank" style="text-decoration:none;margin-bottom:6px;">
            <i class="bi bi-shop"></i>
            <span>View Shop</span>
        </a>
        <button class="sidebar-logout-btn" onclick="adminLogout(event)">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </button>
    </div>
</aside>

<script>
function adminLogout(e) {
    e.preventDefault();
    fetch('/crochet-bloomsv2/admin/api/auth.php?action=logout', { method: 'GET' })
        .then(() => window.location.href = '/crochet-bloomsv2/admin/login.php');
}
</script>
