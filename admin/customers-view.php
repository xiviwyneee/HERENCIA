<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers — Herencia Memorial Park</title>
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
            <a href="customers.php" class="nav-item active">
                <i class="fa fa-users nav-icon"></i><span>Customers</span>
            </a>
            <p class="nav-section-label">Cemetery</p>
            <a href="lots.php" class="nav-item">
                <i class="fa fa-map nav-icon"></i><span>Lots</span>
            </a>
            <a href="niches.php" class="nav-item">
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
                <h1>Customers</h1>
                <p>View and manage customer accounts</p>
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
                <span class="mini-stat-label">Total Customers</span>
            </div>
        </div>

        <div class="section-card">

            <div class="table-toolbar">
                <form method="GET" class="toolbar-form">
                    <div class="search-wrap">
                        <i class="fa fa-search search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            class="search-input"
                            placeholder="Search by name, username, email, phone..."
                            value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <button type="submit" class="btn-search">Search</button>
                    <?php if ($search): ?>
                    <a href="customers.php" class="btn-clear">Clear</a>
                    <?php endif; ?>
                </form>
                <span class="result-count"><?= count($customers) ?> customer(s) found</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="6" class="table-empty">
                                <i class="fa fa-users"></i> No customers found
                            </td>
                        </tr>

                        <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                        <tr>
                 
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="
                                        width:34px; height:34px; border-radius:50%;
                                        background:#e8f5ed; color:#2d5a3d;
                                        display:flex; align-items:center; justify-content:center;
                                        font-weight:700; font-size:0.85rem; flex-shrink:0;
                                        border:1.5px solid #c8e0d0;">
                                        <?= strtoupper(substr($c['full_name'], 0, 1)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($c['full_name']) ?></span>
                                </div>
                            </td>
                            <td class="td-code">@<?= htmlspecialchars($c['username']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
                            <td class="td-date">
                                <?= date('M j, Y', strtotime($c['created_at'])) ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                
                                    <button class="btn-edit" title="View details"
                                        onclick="openViewModal(
                                            '<?= htmlspecialchars($c['full_name'],  ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($c['username'],   ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($c['email'],      ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($c['phone'] ?? '', ENT_QUOTES) ?>',
                                            '<?= date('F j, Y', strtotime($c['created_at'])) ?>'
                                        )">
                                        <i class="fa fa-eye"></i>
                                    </button>
                              
                                    <button class="btn-delete" title="Delete customer"
                                        onclick="confirmDelete(
                                            <?= $c['user_id'] ?>,
                                            '<?= htmlspecialchars($c['full_name'], ENT_QUOTES) ?>'
                                        )">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </main>
</div>

<div class="modal-overlay" id="viewModal">
    <div class="modal-box modal-box--small">

        <div class="modal-header">
            <h3 class="modal-title">Customer Details</h3>
            <button class="modal-close" onclick="closeModal('viewModal')">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="modal-body" style="padding: 24px;">

            <div style="text-align:center; margin-bottom:20px;">
                <div id="view_avatar" style="
                    width:60px; height:60px; border-radius:50%;
                    background:#e8f5ed; color:#2d5a3d;
                    display:flex; align-items:center; justify-content:center;
                    font-size:1.5rem; font-weight:700; margin:0 auto 10px;
                    border:2px solid #c8e0d0;">
                </div>
                <p id="view_name" style="font-family:'Cormorant Garamond',serif; font-size:1.3rem; font-weight:600; margin:0;"></p>
                <p id="view_username" style="color:#888; font-size:0.85rem; margin:2px 0 0;"></p>
            </div>

            <div style="display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; gap:12px; align-items:center; padding:10px 14px; background:#f8faf9; border-radius:8px;">
                    <i class="fa fa-envelope" style="color:#3d7a52; width:16px;"></i>
                    <div>
                        <div style="font-size:0.7rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">Email</div>
                        <div id="view_email" style="font-size:0.9rem; color:#1a2a1f;"></div>
                    </div>
                </div>
                <div style="display:flex; gap:12px; align-items:center; padding:10px 14px; background:#f8faf9; border-radius:8px;">
                    <i class="fa fa-phone" style="color:#3d7a52; width:16px;"></i>
                    <div>
                        <div style="font-size:0.7rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">Phone</div>
                        <div id="view_phone" style="font-size:0.9rem; color:#1a2a1f;"></div>
                    </div>
                </div>
                <div style="display:flex; gap:12px; align-items:center; padding:10px 14px; background:#f8faf9; border-radius:8px;">
                    <i class="fa fa-calendar" style="color:#3d7a52; width:16px;"></i>
                    <div>
                        <div style="font-size:0.7rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">Registered</div>
                        <div id="view_date" style="font-size:0.9rem; color:#1a2a1f;"></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn-save" onclick="closeModal('viewModal')">Close</button>
        </div>

    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="modal-box modal-box--small">

        <div class="modal-header">
            <h3 class="modal-title modal-title--danger">Delete Customer</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="delete-icon">
                <i class="fa fa-triangle-exclamation"></i>
            </div>
            <p class="delete-msg">Delete account for <strong id="delete_name"></strong>?</p>
            <p class="delete-sub">This will permanently remove their account. This cannot be undone.</p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
            <a href="#" id="delete_confirm_link" class="btn-delete-confirm">
                <i class="fa fa-trash"></i> Delete
            </a>
        </div>

    </div>
</div>


<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/customers.js"></script>

</body>
</html>
