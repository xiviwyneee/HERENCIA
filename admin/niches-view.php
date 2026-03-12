<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niches — Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/lots.css">
</head>
<body>

<div class="dashboard-wrapper">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <a href="../index.php" class="sidebar-logo-link"><img src="../assets/images/logo-horizontal.png" alt="Herencia" class="sidebar-logo-img"></a>
        </div>
        <div class="sidebar-divider"></div>
        <nav class="sidebar-nav">
            <p class="nav-section-label">Main</p>
            <a href="dashboard.php" class="nav-item">
                <i class="fa fa-gauge-high nav-icon"></i><span>Dashboard</span>
            </a>

<?php if (!$is_staff): ?>
<a href="customers.php" class="nav-item">
                <i class="fa fa-users nav-icon"></i><span>Customers</span>
            </a>
<?php endif; ?>
            <p class="nav-section-label">Cemetery</p>
            <a href="lots.php" class="nav-item">
                <i class="fa fa-map nav-icon"></i><span>Lots</span>
            </a>
            <a href="niches.php" class="nav-item active">
                <i class="fa fa-building-columns nav-icon"></i><span>Niches</span>
            </a>
            <a href="deceased.php" class="nav-item">
                <i class="fa fa-cross nav-icon"></i><span>Deceased Records</span>
            </a>
            <p class="nav-section-label">Finance</p>
            <a href="transactions.php" class="nav-item">
                <i class="fa fa-receipt nav-icon"></i><span>Transactions</span>
            </a>
            <a href="payments.php" class="nav-item">
                <i class="fa fa-credit-card nav-icon"></i><span>Payments</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-divider"></div>
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                </div>
                <div class="sidebar-user-info">
                    <span class="sidebar-user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <span class="sidebar-user-role"><?= ucfirst($_SESSION['role']) ?></span>
                </div>
            </div>
            <a href="../auth/logout.php" class="btn-logout">
                <i class="fa fa-right-from-bracket"></i><span>Log Out</span>
            </a>
        </div>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fa fa-bars"></i>
            </button>
            <div class="topbar-title">
                <h1>Niches</h1>
                <p>Manage all columbarium niche records</p>
            </div>
            <div class="topbar-right"><?php if (!$is_staff): ?>

                <button class="btn-add" onclick="openAddModal()">
                    <i class="fa fa-plus"></i> Add Niche
                </button>
<?php endif; ?>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="alert-msg alert-success">
            <i class="fa fa-circle-check"></i> <?= $success ?>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert-msg alert-error">
            <i class="fa fa-circle-exclamation"></i> <?= $error ?>
        </div>
        <?php endif; ?>

        <div class="mini-stats">
            <div class="mini-stat">
                <span class="mini-stat-number"><?= $count_total ?></span>
                <span class="mini-stat-label">Total Niches</span>
            </div>
            <div class="mini-stat mini-stat--green">
                <span class="mini-stat-number"><?= $count_available ?></span>
                <span class="mini-stat-label">Available</span>
            </div>
            <div class="mini-stat mini-stat--gold">
                <span class="mini-stat-number"><?= $count_reserved ?></span>
                <span class="mini-stat-label">Reserved</span>
            </div>
            <div class="mini-stat mini-stat--red">
                <span class="mini-stat-number"><?= $count_occupied ?></span>
                <span class="mini-stat-label">Occupied</span>
            </div>
        </div>

        <div class="view-tabs">
            <button class="view-tab active" id="tab-table" onclick="switchNicheTab('table')">
                <i class="fa fa-table"></i> Table View
            </button>
            <button class="view-tab" id="tab-map" onclick="switchNicheTab('map')">
                <i class="fa fa-building-columns"></i> Building Map
            </button>
        </div>

        <div id="view-table">
        <div class="section-card">

            <div class="table-toolbar">
                <form method="GET" class="toolbar-form">
                    <div class="search-wrap">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" name="search" class="search-input"
                               placeholder="Search by code, building, level..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="available" <?= $filter === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="reserved"  <?= $filter === 'reserved'  ? 'selected' : '' ?>>Reserved</option>
                        <option value="occupied"  <?= $filter === 'occupied'  ? 'selected' : '' ?>>Occupied</option>
                    </select>
                    <button type="submit" class="btn-search">Search</button>
                    <?php if ($search || $filter): ?>
                    <a href="niches.php" class="btn-clear">Clear</a>
                    <?php endif; ?>
                </form>
                <span class="result-count"><?= count($niches) ?> niche(s) found</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Niche Code</th>
                            <th>Building</th>
                            <th>Level</th>
                            <th>Niche No.</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($niches)): ?>
                        <tr>
                            <td colspan="8" class="table-empty">
                                <i class="fa fa-building-columns"></i> No niches found
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($niches as $n): ?>
                        <tr>
                            <td class="td-code"><?= htmlspecialchars($n['niche_code']) ?></td>
                            <td><?= htmlspecialchars($n['building']) ?></td>
                            <td><?= htmlspecialchars($n['level']) ?></td>
                            <td><?= htmlspecialchars($n['niche_number']) ?></td>
                            <td class="td-amount">&#8369;<?= number_format($n['price'], 2) ?></td>
                            <td>
                                <span class="status-badge status-<?= $n['status'] ?>">
                                    <?= ucfirst($n['status']) ?>
                                </span>
                            </td>
                            <td class="td-notes"><?= htmlspecialchars($n['notes'] ?? '—') ?></td>
                            <td>
                                <div class="action-btns">
                                    <?php if (!$is_staff): ?>
                                        <button class="btn-edit" onclick="openEditModal(
                                        '<?= $n['niche_id'] ?>',
                                        '<?= htmlspecialchars($n['niche_code'],   ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($n['building'],     ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($n['level'],        ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($n['niche_number'], ENT_QUOTES) ?>',
                                        '<?= $n['price'] ?>',
                                        '<?= $n['status'] ?>',
                                        '<?= htmlspecialchars($n['notes'] ?? '', ENT_QUOTES) ?>'
                                    )">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    <button class="btn-delete" onclick="confirmDelete(
                                        <?= $n['niche_id'] ?>,
                                        '<?= htmlspecialchars($n['niche_code'], ENT_QUOTES) ?>'
                                    )">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

        </div>

        <?php require 'niches-map.php'; ?>

    </main>
</div>

<?php if (!$is_staff) require 'niches-modals.php'; ?>

<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/niches.js"></script>

</body>
</html>










