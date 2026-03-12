<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions &#8212; Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/lots.css">
    <style>
        .data-table td, .data-table th { padding: 9px 12px; }
        .data-table td { font-size: 0.83rem; }
        .amt-cell { font-weight: 700; font-size: 0.85rem; white-space: nowrap; }
        .amt-cell small { display:block; font-weight:400; font-size:0.72rem; color:var(--text-light); }
    </style>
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
            <a href="dashboard.php" class="nav-item"><i class="fa fa-gauge-high nav-icon"></i><span>Dashboard</span></a>


            <?php if (!$is_staff): ?>
<a href="customers.php" class="nav-item"><i class="fa fa-users nav-icon"></i><span>Customers</span></a>
<?php endif; ?>
            <p class="nav-section-label">Cemetery</p>
            <a href="lots.php" class="nav-item"><i class="fa fa-map nav-icon"></i><span>Lots</span></a>
            <a href="niches.php" class="nav-item"><i class="fa fa-building-columns nav-icon"></i><span>Niches</span></a>
            <a href="deceased.php" class="nav-item"><i class="fa fa-cross nav-icon"></i><span>Deceased Records</span></a>
            <p class="nav-section-label">Finance</p>
            <a href="transactions.php" class="nav-item active"><i class="fa fa-receipt nav-icon"></i><span>Transactions</span></a>
            <a href="payments.php" class="nav-item"><i class="fa fa-credit-card nav-icon"></i><span>Payments</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-divider"></div>
            <div class="sidebar-user">
                <div class="sidebar-user-avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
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
            <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
            <div class="topbar-title">
                <h1>Transactions</h1>
                <p>Manage all cemetery transactions</p>
            </div>
            <div class="topbar-right">
                <button class="btn-add" onclick="openAddModal()">
                    <i class="fa fa-plus"></i> Add Transaction
                </button>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="alert-msg alert-success"><i class="fa fa-circle-check"></i> <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert-msg alert-error"><i class="fa fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <div class="mini-stats">
            <div class="mini-stat">
                <span class="mini-stat-number"><?= $count_total ?></span>
                <span class="mini-stat-label">Total</span>
            </div>
            <div class="mini-stat">
                <span class="mini-stat-number" style="color:#2d7a2d;"><?= $count_paid ?></span>
                <span class="mini-stat-label">Paid</span>
            </div>
            <div class="mini-stat">
                <span class="mini-stat-number" style="color:#b07d1a;"><?= $count_partial ?></span>
                <span class="mini-stat-label">Partial</span>
            </div>
            <div class="mini-stat">
                <span class="mini-stat-number" style="color:#c0392b;"><?= $count_unpaid ?></span>
                <span class="mini-stat-label">Unpaid</span>
            </div>
            <div class="mini-stat">
                <span class="mini-stat-number">&#8369;<?= number_format($total_revenue, 2) ?></span>
                <span class="mini-stat-label">Total Revenue</span>
            </div>
        </div>

        <div class="section-card">
            <div class="table-toolbar">
                <form method="GET" class="toolbar-form">
                    <div class="search-wrap">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" name="search" class="search-input"
                               placeholder="Search code, customer, property..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="unpaid"  <?= $filter==='unpaid'  ? 'selected':'' ?>>Unpaid</option>
                        <option value="partial" <?= $filter==='partial' ? 'selected':'' ?>>Partial</option>
                        <option value="paid"    <?= $filter==='paid'    ? 'selected':'' ?>>Paid</option>
                    </select>
                    <select name="type" class="filter-select" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="land"        <?= $ftype==='land'        ? 'selected':'' ?>>Land</option>
                        <option value="columbarium" <?= $ftype==='columbarium' ? 'selected':'' ?>>Columbarium</option>
                    </select>
                    <button type="submit" class="btn-search">Search</button>
                    <?php if ($search || $filter || $ftype): ?>
                    <a href="transactions.php" class="btn-clear">Clear</a>
                    <?php endif; ?>
                </form>
                <span class="result-count"><?= count($transactions) ?> record(s) found</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>TXN / Customer</th>
                            <th>Type / Property</th>
                            <th>Financials</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                        <tr><td colspan="6" class="table-empty"><i class="fa fa-receipt"></i> No transactions found</td></tr>
                        <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td>
                                <span class="td-code" style="display:block;"><?= htmlspecialchars($t['txn_code']) ?></span>
                                <small style="color:var(--text-light);">
                                    <?= $t['customer_name'] ? htmlspecialchars($t['customer_name']) : '&#8212;' ?>
                                </small>
                            </td>

                            <td>
                                <?php
                                $type_colors = [
                                    'land'        => ['#e8f5ed','#2d6e3e'],
                                    'columbarium' => ['#e8eeff','#2d3e8a'],
                                ];
                                $tc = $type_colors[$t['type']] ?? ['#f0f0f0','#555'];
                                ?>
                                <span class="status-badge" style="background:<?= $tc[0] ?>;color:<?= $tc[1] ?>;margin-bottom:4px;display:inline-block;">
                                    <?= ucfirst($t['type']) ?>
                                </span>
                                <?php if ($t['lot_code']): ?>
                                    <small style="display:block;color:var(--text-light);">
                                        <?= htmlspecialchars($t['lot_code']) ?> &middot; Sec <?= htmlspecialchars($t['section']) ?> Blk <?= htmlspecialchars($t['block']) ?>
                                    </small>
                                <?php elseif ($t['niche_code']): ?>
                                    <small style="display:block;color:var(--text-light);">
                                        <?= htmlspecialchars($t['niche_code']) ?> &middot; Bldg <?= htmlspecialchars($t['building']) ?> Lvl <?= htmlspecialchars($t['level']) ?>
                                    </small>
                                <?php else: ?>
                                    <small style="color:var(--text-light);">No property linked</small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="amt-cell">
                                    &#8369;<?= number_format($t['total_amount'], 2) ?>
                                    <small>Total</small>
                                </div>
                                <div style="display:flex;gap:10px;margin-top:2px;">
                                    <span style="font-size:0.75rem;color:#2d6e3e;font-weight:600;">
                                        &#8369;<?= number_format($t['amount_paid'], 2) ?> paid
                                    </span>
                                    <?php if ($t['balance'] > 0): ?>
                                    <span style="font-size:0.75rem;color:#c0392b;font-weight:600;">
                                        &#8369;<?= number_format($t['balance'], 2) ?> due
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <td>
                                <?php
                                $st_colors = [
                                    'paid'    => ['#e8f5ed','#2d6e3e'],
                                    'partial' => ['#fff4e0','#8a6200'],
                                    'unpaid'  => ['#fde8e8','#8a2d2d'],
                                ];
                                $sc = $st_colors[$t['payment_status']] ?? ['#f0f0f0','#555'];
                                ?>
                                <span class="status-badge" style="background:<?= $sc[0] ?>;color:<?= $sc[1] ?>;">
                                    <?= ucfirst($t['payment_status']) ?>
                                </span>
                            </td>

                            <td class="td-date"><?= date('M d, Y', strtotime($t['created_at'])) ?></td>

                            <td>
                                <div class="action-btns">
                                    <a href="payments.php?transc_id=<?= $t['transc_id'] ?>"
                                       class="btn-edit" title="View payments"
                                       style="background:#e8f0fe;color:#2d3e8a;">
                                        <i class="fa fa-credit-card"></i>
                                    </a>
                                    <button class="btn-edit" title="Edit transaction"
                                        onclick="openEditModal(
                                            <?= $t['transc_id'] ?>,
                                            '<?= htmlspecialchars($t['txn_code'],  ENT_QUOTES) ?>',
                                            '<?= $t['customer_id'] ?>',

                                            '<?= $t['type'] ?>',
                                            '<?= $t['total_amount'] ?>',
                                            '<?= $t['lot_id'] ?? '' ?>',
                                            '<?= $t['niche_id'] ?? '' ?>'
                                        )">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    <?php if (!$is_staff): ?>
                                        <button class="btn-delete" title="Delete transaction"
                                        onclick="confirmDelete(<?= $t['transc_id'] ?>, '<?= htmlspecialchars($t['txn_code'], ENT_QUOTES) ?>')">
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

    </main>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Add Transaction</h3>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">

            <div class="form-row">
                <div class="form-field">
                    <label>TXN Code <span class="required">*</span></label>
                    <input type="text" name="txn_code" placeholder="e.g. TXN-2025-001" required>
                </div>
                <div class="form-field">
                    <label>Type <span class="required">*</span></label>
                    <select name="type" required>
                        <option value="">&#8212; Select &#8212;</option>
                        <option value="land">Land</option>
                        <option value="columbarium">Columbarium</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Customer <span class="required">*</span></label>
                    <select name="customer_id" required>
                        <option value="">&#8212; Select Customer &#8212;</option>
                        <?php foreach ($customers_list as $c): ?>
                        <option value="<?= $c['user_id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label>Total Amount <span class="required">*</span></label>
                    <input type="number" name="total_amount" step="0.01" min="0" placeholder="0.00" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Linked Lot <small style="font-weight:400;color:var(--text-light);">(optional)</small></label>
                    <select name="lot_id">
                        <option value="">&#8212; None &#8212;</option>
                        <?php foreach ($lots_list as $lot): ?>
                        <option value="<?= $lot['lot_id'] ?>"><?= htmlspecialchars($lot['lot_code']) ?> (Sec <?= $lot['section'] ?> Blk <?= $lot['block'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label>Linked Niche <small style="font-weight:400;color:var(--text-light);">(optional)</small></label>
                    <select name="niche_id">
                        <option value="">&#8212; None &#8212;</option>
                        <?php foreach ($niches_list as $n): ?>
                        <option value="<?= $n['niche_id'] ?>"><?= htmlspecialchars($n['niche_code']) ?> (<?= htmlspecialchars($n['building']) ?> Lvl <?= htmlspecialchars($n['level']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-plus"></i> Add Transaction</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Transaction</h3>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action"    value="edit">
            <input type="hidden" name="transc_id" id="edit_transc_id">

            <div class="form-row">
                <div class="form-field">
                    <label>TXN Code <span class="required">*</span></label>
                    <input type="text" name="txn_code" id="edit_txn_code" required>
                </div>
                <div class="form-field">
                    <label>Type <span class="required">*</span></label>
                    <select name="type" id="edit_type" required>
                        <option value="land">Land</option>
                        <option value="columbarium">Columbarium</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Customer <span class="required">*</span></label>
                    <select name="customer_id" id="edit_customer_id" required>
                        <option value="">&#8212; Select Customer &#8212;</option>
                        <?php foreach ($customers_list as $c): ?>
                        <option value="<?= $c['user_id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label>Total Amount <span class="required">*</span></label>
                    <input type="number" name="total_amount" id="edit_total_amount" step="0.01" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Linked Lot</label>
                    <select name="lot_id" id="edit_lot_id">
                        <option value="">&#8212; None &#8212;</option>
                        <?php foreach ($lots_list as $lot): ?>
                        <option value="<?= $lot['lot_id'] ?>"><?= htmlspecialchars($lot['lot_code']) ?> (Sec <?= $lot['section'] ?> Blk <?= $lot['block'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label>Linked Niche</label>
                    <select name="niche_id" id="edit_niche_id">
                        <option value="">&#8212; None &#8212;</option>
                        <?php foreach ($niches_list as $n): ?>
                        <option value="<?= $n['niche_id'] ?>"><?= htmlspecialchars($n['niche_code']) ?> (<?= htmlspecialchars($n['building']) ?> Lvl <?= htmlspecialchars($n['level']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>


<?php if (!$is_staff): ?>

<div class="modal-overlay" id="deleteModal">
    <div class="modal-box modal-box--small">
        <div class="modal-header">
            <h3 class="modal-title modal-title--danger">Delete Transaction</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="delete-icon"><i class="fa fa-triangle-exclamation"></i></div>
            <p class="delete-msg">Delete transaction <strong id="delete_code"></strong>?</p>
            <p class="delete-sub">All linked payments will also be deleted. This cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
            <a href="#" id="delete_confirm_link" class="btn-delete-confirm">
                <i class="fa fa-trash"></i> Delete
            </a>
        </div>
    </div>
</div>
<?php endif; ?>


<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/transactions.js"></script>

</body>
</html>














