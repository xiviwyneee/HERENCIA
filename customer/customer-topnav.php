<?php
$current = basename($_SERVER['PHP_SELF']);
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : '';

function nav_active($pages, $current, $tab = '') {
    if (is_array($pages)) return in_array($current, $pages) ? 'active' : '';
    return $current === $pages ? 'active' : '';
}
?>
<nav class="portal-topnav">

    <a href="../index.php" class="portal-nav-logo">
        <img src="../assets/images/logo-horizontal.png" alt="Herencia">
    </a>

    <div class="portal-nav-links">
        <a href="dashboard.php"        class="portal-nav-link <?= nav_active('dashboard.php', $current) ?>">
            <i class="fa fa-gauge-high"></i> Dashboard
        </a>
        <a href="profile.php?tab=properties" class="portal-nav-link <?= ($current==='profile.php'&&$current_tab==='properties')?'active':'' ?>">
            <i class="fa fa-map"></i> My Properties
        </a>
        <a href="browse-plans.php"     class="portal-nav-link <?= nav_active('browse-plans.php', $current) ?>">
            <i class="fa fa-search"></i> Browse Plans
        </a>
        <a href="profile.php?tab=transactions" class="portal-nav-link <?= ($current==='profile.php'&&$current_tab==='transactions')?'active':'' ?>">
            <i class="fa fa-receipt"></i> Transactions
        </a>
        <a href="profile.php?tab=payments"     class="portal-nav-link <?= ($current==='profile.php'&&$current_tab==='payments')?'active':'' ?>">
            <i class="fa fa-credit-card"></i> Payments
        </a>
        <a href="profile.php?tab=records"      class="portal-nav-link <?= ($current==='profile.php'&&$current_tab==='records')?'active':'' ?>">
            <i class="fa fa-cross"></i> Loved Ones
        </a>
        <a href="profile.php"          class="portal-nav-link <?= ($current==='profile.php'&&!$current_tab)?'active':'' ?>">
            <i class="fa fa-user"></i> Profile
        </a>
    </div>

    <div class="portal-nav-right">
        <div class="portal-user-pill">
            <div class="portal-user-avatar">
                <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
            </div>
            <div>
                <div class="portal-user-name">
                    <?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'User')[0]) ?>
                </div>
                <div class="portal-user-role">Customer</div>
            </div>
        </div>
        <a href="../auth/logout.php" class="portal-btn-logout">
            <i class="fa fa-right-from-bracket"></i> Log Out
        </a>
    </div>

    <button class="portal-hamburger" id="portalHamburger" onclick="togglePortalNav()">
        <i class="fa fa-bars"></i>
    </button>
</nav>
<div class="portal-mobile-nav" id="portalMobileNav">
    <a href="dashboard.php"                 class="<?= nav_active('dashboard.php', $current) ?>"><i class="fa fa-gauge-high"></i> Dashboard</a>
    <a href="profile.php?tab=properties"    class="<?= ($current==='profile.php'&&$current_tab==='properties')?'active':'' ?>"><i class="fa fa-map"></i> My Properties</a>
    <a href="browse-plans.php"              class="<?= nav_active('browse-plans.php', $current) ?>"><i class="fa fa-search"></i> Browse Plans</a>
    <a href="profile.php?tab=transactions"  class="<?= ($current==='profile.php'&&$current_tab==='transactions')?'active':'' ?>"><i class="fa fa-receipt"></i> Transactions</a>
    <a href="profile.php?tab=payments"      class="<?= ($current==='profile.php'&&$current_tab==='payments')?'active':'' ?>"><i class="fa fa-credit-card"></i> Payments</a>
    <a href="profile.php?tab=records"       class="<?= ($current==='profile.php'&&$current_tab==='records')?'active':'' ?>"><i class="fa fa-cross"></i> Loved Ones</a>
    <a href="profile.php"                   class="<?= ($current==='profile.php'&&!$current_tab)?'active':'' ?>"><i class="fa fa-user"></i> Profile</a>
    <a href="../auth/logout.php"            class="mobile-logout"><i class="fa fa-right-from-bracket"></i> Log Out</a>
</div>
