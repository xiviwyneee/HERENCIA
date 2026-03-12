<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="customer-sidebar" id="customerSidebar">

    <div class="cust-sidebar-logo">
        <img src="../assets/images/logo-horizontal.png" alt="Herencia Memorial Park">
    </div>

    <div class="cust-sidebar-divider"></div>

    <nav class="cust-sidebar-nav">
        <p class="cust-nav-label">Overview</p>

        <a href="dashboard.php" class="cust-nav-item <?= $current === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa fa-gauge-high cust-nav-icon"></i>
            <span>Dashboard</span>
        </a>

        <p class="cust-nav-label">My Properties</p>

        <a href="my-lots.php" class="cust-nav-item <?= $current === 'my-lots.php' ? 'active' : '' ?>">
            <i class="fa fa-map cust-nav-icon"></i>
            <span>My Lots & Niches</span>
        </a>

        <p class="cust-nav-label">Finance</p>

        <a href="my-transactions.php" class="cust-nav-item <?= $current === 'my-transactions.php' ? 'active' : '' ?>">
            <i class="fa fa-receipt cust-nav-icon"></i>
            <span>Transactions</span>
        </a>

        <a href="my-payments.php" class="cust-nav-item <?= $current === 'my-payments.php' ? 'active' : '' ?>">
            <i class="fa fa-credit-card cust-nav-icon"></i>
            <span>Payments</span>
        </a>

        <p class="cust-nav-label">Account</p>

        <a href="profile.php" class="cust-nav-item <?= $current === 'profile.php' ? 'active' : '' ?>">
            <i class="fa fa-user cust-nav-icon"></i>
            <span>My Profile</span>
        </a>

        <a href="../index.php" class="cust-nav-item">
            <i class="fa fa-house cust-nav-icon"></i>
            <span>Back to Home</span>
        </a>
    </nav>

    <div class="cust-sidebar-footer">
        <div class="cust-sidebar-divider" style="margin:0 0 8px;"></div>
        <div class="cust-user-row">
            <div class="cust-user-avatar">
                <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
            </div>
            <div class="cust-user-info">
                <span class="cust-user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <span class="cust-user-role">Customer</span>
            </div>
        </div>
        <a href="../auth/logout.php" class="cust-btn-logout">
            <i class="fa fa-right-from-bracket"></i>
            <span>Log Out</span>
        </a>
    </div>

</aside>