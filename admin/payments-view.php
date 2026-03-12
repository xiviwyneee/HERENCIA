<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments &#8212; Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/lots.css">
    <style>
        .method-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 0.75rem; font-weight: 600;
        }
        .method-badge.cash  { background:#e8f5ed; color:#2d6e3e; }
        .method-badge.gcash { background:#e8eeff; color:#2d3e8a; }        .method-badge.bank_transfer { background:#fdf0e8; color:#8a4200; }
        .pm-tabs { display:flex; gap:8px; margin-top:4px; }
        .pm-tab {
            flex:1; padding:10px 6px;
            border:1.5px solid #dde8dd; border-radius:10px;
            background:white; cursor:pointer;
            font-family:Jost,sans-serif; font-size:0.75rem; font-weight:600;
            color:var(--text-mid); text-align:center;
            transition:all .15s; display:flex; flex-direction:column;
            align-items:center; gap:5px;
        }
        .pm-tab i { font-size:1rem; }
        .pm-tab:hover  { border-color:var(--green-mid); }
        .pm-tab.active { border-color:var(--green-deep); background:#f0f8f3; color:var(--green-deep); }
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
            <a href="transactions.php" class="nav-item"><i class="fa fa-receipt nav-icon"></i><span>Transactions</span></a>
            <a href="payments.php" class="nav-item active"><i class="fa fa-credit-card nav-icon"></i><span>Payments</span></a>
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
                <h1>Payments</h1>
                <p><?= $linked_txn ? 'Payments for ' . htmlspecialchars($linked_txn['txn_code']) : 'All payment records' ?></p>
            </div>
            <div class="topbar-right">
                <?php if ($filter_transc): ?>
                <a href="transactions.php" class="btn-cancel" style="margin-right:8px;">
                    <i class="fa fa-arrow-left"></i> Back to Transactions
                </a>
                <?php endif; ?>
                <button class="btn-add" onclick="openAddModal()">
                    <i class="fa fa-plus"></i> Record Payment
                </button>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="alert-msg alert-success"><i class="fa fa-circle-check"></i> <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert-msg alert-error"><i class="fa fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <?php if ($linked_txn): ?>
        <div style="background:#f0f4ff;border:1.5px solid #c8d0ee;border-radius:10px;padding:14px 20px;margin:0 0 16px;display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Transaction</div>
                <div style="font-weight:700;color:var(--green-deep);"><?= htmlspecialchars($linked_txn['txn_code']) ?></div>
            </div>
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Customer</div>
                <div><?= htmlspecialchars($linked_txn['customer_name'] ?? '&#8212;') ?></div>
            </div>
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Total Amount</div>
                <div style="font-weight:700;">&#8369;<?= number_format($linked_txn['total_amount'], 2) ?></div>
            </div>
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Total Paid</div>
                <div style="font-weight:700;color:#2d6e3e;">&#8369;<?= number_format($linked_txn['amount_paid'], 2) ?></div>
            </div>
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Balance</div>
                <div style="font-weight:700;color:<?= $linked_txn['balance'] > 0 ? '#c0392b' : '#2d6e3e' ?>;">
                    &#8369;<?= number_format($linked_txn['balance'], 2) ?>
                </div>
            </div>
            <div>
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#5568a0;font-weight:600;">Status</div>
                <?php
                $sc = ['paid'=>['#e8f5ed','#2d6e3e'],'partial'=>['#fff4e0','#8a6200'],'unpaid'=>['#fde8e8','#8a2d2d']];
                $c  = $sc[$linked_txn['payment_status']] ?? ['#f0f0f0','#555'];
                ?>
                <span class="status-badge" style="background:<?= $c[0] ?>;color:<?= $c[1] ?>;">
                    <?= ucfirst($linked_txn['payment_status']) ?>
                </span>
            </div>
        </div>
        <?php else: ?>
        <div class="mini-stats">
            <div class="mini-stat">
                <span class="mini-stat-number"><?= $count_total ?></span>
                <span class="mini-stat-label">Total Entries</span>
            </div>
            <div class="mini-stat">
                <span class="mini-stat-number" style="color:#2d7a2d;">&#8369;<?= number_format($total_collected, 2) ?></span>
                <span class="mini-stat-label">Total Collected</span>
            </div>
        </div>
        <?php endif; ?>

        <div class="section-card">
            <div class="table-toolbar">
                <form method="GET" class="toolbar-form">
                    <?php if ($filter_transc): ?>
                    <input type="hidden" name="transc_id" value="<?= $filter_transc ?>">
                    <?php endif; ?>
                    <div class="search-wrap">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" name="search" class="search-input"
                               placeholder="Search by TXN code or customer..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <select name="method" class="filter-select" onchange="this.form.submit()">
                        <option value="">All Methods</option>
                        <option value="cash"  <?= $filter_method==='cash'  ? 'selected':'' ?>>Cash</option>
                        <option value="gcash" <?= $filter_method==='gcash' ? 'selected':'' ?>>GCash</option>
                        <option value="bank_transfer" <?= $filter_method==='bank_transfer' ? 'selected':'' ?>>Bank Transfer</option>
                    </select>
                    <button type="submit" class="btn-search">Search</button>
                    <?php if ($search || $filter_method): ?>
                    <a href="payments.php<?= $filter_transc ? '?transc_id='.$filter_transc : '' ?>" class="btn-clear">Clear</a>
                    <?php endif; ?>
                </form>
                <span class="result-count"><?= $count_total ?> record(s) found</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>TXN / Customer</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Method / Ref</th>
                            <th>Date</th>
                            <th>Received By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                        <tr><td colspan="7" class="table-empty"><i class="fa fa-credit-card"></i> No payment records found</td></tr>
                        <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                        <tr>
                            <td>
                                <a href="payments.php?transc_id=<?= $p['transc_id'] ?>"
                                   style="color:var(--green-deep);font-weight:700;text-decoration:none;display:block;">
                                    <?= htmlspecialchars($p['txn_code']) ?>
                                </a>
                                <small style="color:var(--text-light);">
                                    <?= $p['customer_name'] ? htmlspecialchars($p['customer_name']) : '&#8212;' ?>
                                </small>
                            </td>
                            <td>
                                <?php if (!empty($p['lot_code'])): ?>
                                    <span class="td-code"><?= htmlspecialchars($p['lot_code']) ?></span>
                                    <small style="color:var(--text-light);display:block;">Sec <?= htmlspecialchars($p['section']) ?>, Blk <?= htmlspecialchars($p['block']) ?></small>
                                <?php elseif (!empty($p['niche_code'])): ?>
                                    <span class="td-code"><?= htmlspecialchars($p['niche_code']) ?></span>
                                    <small style="color:var(--text-light);display:block;">Bldg <?= htmlspecialchars($p['building']) ?>, Lvl <?= htmlspecialchars($p['level']) ?></small>
                                <?php else: ?>
                                    <span style="color:var(--text-light);">&#8212;</span>
                                <?php endif; ?>
                            </td>
                            <td><strong style="color:#2d6e3e;">&#8369;<?= number_format($p['amount'], 2) ?></strong></td>
                            <td>
                                <?php
                                $m = $p['payment_method'];
                                $mi = [
                                    'cash'  => ['fa-money-bill-wave',      '#2d6e3e'],
                                    'gcash' => ['fa-mobile-screen-button', '#2d3e8a'],
                                    'bank_transfer' => ['fa-credit-card', '#8a4200'],
                                ];
                                $icon = $mi[$m] ?? ['fa-ellipsis', '#555'];
                                ?>
                                <span class="method-badge <?= htmlspecialchars($m) ?>">
                                    <i class="fa <?= $icon[0] ?>" style="color:<?= $icon[1] ?>"></i>
                                    <?= $m === 'gcash' ? 'GCash' : ($m === 'bank_transfer' ? 'Bank Transfer' : ucwords($m)) ?>
                                </span>
                                <?php if ($m === 'gcash' && !empty($p['gcash_ref'])): ?>
                                    <small style="display:block;color:var(--text-light);font-family:monospace;margin-top:2px;">
                                        <?= htmlspecialchars($p['gcash_ref']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td class="td-date"><?= date('M d, Y', strtotime($p['payment_date'])) ?></td>
                            <td style="font-size:0.82rem;">
                                <?= $p['received_by_name'] ? htmlspecialchars($p['received_by_name']) : '&#8212;' ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-edit" title="Edit payment"
                                        onclick="openEditModal(
                                            <?= $p['payment_id'] ?>,
                                            <?= $p['transc_id'] ?>,
                                            '<?= $p['amount'] ?>',
                                            '<?= $p['payment_method'] ?>',
                                            '<?= htmlspecialchars($p['gcash_ref'] ?? '', ENT_QUOTES) ?>',
                                            '<?= $p['payment_date'] ?>'
                                        )">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    <?php if (!$is_staff): ?>
                                        <button class="btn-delete" title="Delete payment"
                                        onclick="confirmDelete(<?= $p['payment_id'] ?>, '<?= htmlspecialchars($p['txn_code'], ENT_QUOTES) ?>', <?= $filter_transc ?>)">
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
            <h3 class="modal-title">Record Payment</h3>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="payment_method" id="add_method_hidden" value="cash">

            <div class="form-field">
                <label>Transaction <span class="required">*</span></label>
                <select name="transc_id" id="add_transc_id" required>
                    <option value="">&#8212; Select Transaction &#8212;</option>
                    <?php foreach ($transactions_list as $tx): ?>
                    <option value="<?= $tx['transc_id'] ?>"
                        <?= ($preselect_transc == $tx['transc_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tx['txn_code']) ?>
                        &#8212; <?= htmlspecialchars($tx['full_name'] ?? '&#8212;') ?>
                        (&#8369;<?= number_format($tx['total_amount'], 2) ?>
                        &middot; Balance: &#8369;<?= number_format($tx['balance'], 2) ?>
                        &middot; <?= ucfirst($tx['payment_status']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <small style="color:var(--text-light);font-size:0.75rem;">Only unpaid/partial transactions shown.</small>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Amount <span class="required">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
                <div class="form-field">
                    <label>Payment Date <span class="required">*</span></label>
                    <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="form-field">
                <label>Payment Method <span class="required">*</span></label>
                <div class="pm-tabs">
                    <button type="button" class="pm-tab active" id="add-tab-cash" onclick="adminSelectMethod('add','cash')">
                        <i class="fa fa-money-bill-wave"></i> Cash
                    </button>
                    <button type="button" class="pm-tab" id="add-tab-gcash" onclick="adminSelectMethod('add','gcash')">
                        <i class="fa fa-mobile-screen"></i> GCash
                    </button>
                </div>
            </div>

            <div class="form-field" id="add_gcash_ref_wrap" style="display:none;">
                <label>GCash Reference No. <span class="required">*</span></label>
                <input type="text" name="gcash_ref" id="add_gcash_ref" placeholder="e.g. 1234567890">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-plus"></i> Record Payment</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Payment</h3>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action"     value="edit">
            <input type="hidden" name="payment_id" id="edit_payment_id">
            <input type="hidden" name="transc_id"  id="edit_transc_id">
            <input type="hidden" name="payment_method" id="edit_method_hidden" value="cash">

            <div class="form-row">
                <div class="form-field">
                    <label>Amount <span class="required">*</span></label>
                    <input type="number" name="amount" id="edit_amount" step="0.01" min="0.01" required>
                </div>
                <div class="form-field">
                    <label>Payment Date <span class="required">*</span></label>
                    <input type="date" name="payment_date" id="edit_payment_date" required>
                </div>
            </div>

            <div class="form-field">
                <label>Payment Method <span class="required">*</span></label>
                <div class="pm-tabs">
                    <button type="button" class="pm-tab active" id="edit-tab-cash" onclick="adminSelectMethod('edit','cash')">
                        <i class="fa fa-money-bill-wave"></i> Cash
                    </button>
                    <button type="button" class="pm-tab" id="edit-tab-gcash" onclick="adminSelectMethod('edit','gcash')">
                        <i class="fa fa-mobile-screen"></i> GCash
                    </button>
                </div>
            </div>

            <div class="form-field" id="edit_gcash_ref_wrap" style="display:none;">
                <label>GCash Reference No. <span class="required">*</span></label>
                <input type="text" name="gcash_ref" id="edit_gcash_ref" placeholder="e.g. 1234567890">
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
            <h3 class="modal-title modal-title--danger">Delete Payment</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="delete-icon"><i class="fa fa-triangle-exclamation"></i></div>
            <p class="delete-msg">Delete this payment for <strong id="delete_txn"></strong>?</p>
            <p class="delete-sub">The transaction balance and status will be recalculated automatically.</p>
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
<script src="../assets/js/payments.js?v=2"></script>

</body>
</html>



















