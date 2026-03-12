<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deceased Records — Herencia Memorial Park</title>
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
            <a href="dashboard.php" class="nav-item"><i class="fa fa-gauge-high nav-icon"></i><span>Dashboard</span></a>


            <?php if (!$is_staff): ?>
<a href="customers.php" class="nav-item"><i class="fa fa-users nav-icon"></i><span>Customers</span></a>
<?php endif; ?>
            <p class="nav-section-label">Cemetery</p>
            <a href="lots.php" class="nav-item"><i class="fa fa-map nav-icon"></i><span>Lots</span></a>
            <a href="niches.php" class="nav-item"><i class="fa fa-building-columns nav-icon"></i><span>Niches</span></a>
            <a href="deceased.php" class="nav-item active"><i class="fa fa-cross nav-icon"></i><span>Deceased Records</span></a>
            <p class="nav-section-label">Finance</p>
            <a href="transactions.php" class="nav-item"><i class="fa fa-receipt nav-icon"></i><span>Transactions</span></a>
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
                <h1>Deceased Records</h1>
                <p>Manage all deceased records</p>
            </div>
            <div class="topbar-right">
                <button class="btn-add" onclick="openAddModal()"><i class="fa fa-plus"></i> Add Record</button>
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
                <span class="mini-stat-label">Total Records</span>
            </div>
        </div>

        <div class="section-card">
            <div class="table-toolbar">
                <form method="GET" class="toolbar-form">
                    <div class="search-wrap">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" name="search" class="search-input"
                               placeholder="Search by name..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <button type="submit" class="btn-search">Search</button>
                    <?php if ($search): ?>
                    <a href="deceased.php" class="btn-clear">Clear</a>
                    <?php endif; ?>
                </form>
                <span class="result-count"><?= $count_total ?> record(s) found</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Birth Date</th>
                            <th>Death Date</th>
                            <th>Interment Date</th>
                            <th>Burial Type</th>
                            <th>Location</th>
                            <th>Customer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($deceased)): ?>
                        <tr><td colspan="8" class="table-empty"><i class="fa fa-cross"></i> No deceased records found</td></tr>
                        <?php else: ?>
                        <?php foreach ($deceased as $d): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($d['last_name']) ?></strong>,
                                <?= htmlspecialchars($d['first_name']) ?>
                                <?= $d['middle_name'] ? htmlspecialchars($d['middle_name']) : '' ?>
                            </td>
                            <td class="td-date"><?= $d['date_of_birth'] ? date('M d, Y', strtotime($d['date_of_birth'])) : '—' ?></td>
                            <td class="td-date"><?= date('M d, Y', strtotime($d['date_of_death'])) ?></td>
                            <td class="td-date"><?= date('M d, Y', strtotime($d['date_of_interment'])) ?></td>
                            <td>
                                <?php if ($d['burial_type'] === 'land'): ?>
                                <span class="status-badge" style="background:#e8f5ed;color:#2d6e3e;">
                                    <i class="fa fa-map" style="margin-right:4px;font-size:0.65rem;"></i>Land
                                </span>
                                <?php else: ?>
                                <span class="status-badge" style="background:#e8eeff;color:#2d3e8a;">
                                    <i class="fa fa-building-columns" style="margin-right:4px;font-size:0.65rem;"></i>Columbarium
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($d['burial_type'] === 'land' && $d['lot_code']): ?>
                                    <span class="td-code"><?= htmlspecialchars($d['lot_code']) ?></span>
                                    <small style="color:var(--text-light);display:block;">Sec <?= htmlspecialchars($d['section']) ?> Blk <?= htmlspecialchars($d['block']) ?></small>
                                <?php elseif ($d['burial_type'] === 'columbarium' && $d['niche_code']): ?>
                                    <span class="td-code"><?= htmlspecialchars($d['niche_code']) ?></span>
                                    <small style="color:var(--text-light);display:block;"><?= htmlspecialchars($d['building']) ?> Lvl <?= htmlspecialchars($d['level']) ?></small>
                                <?php else: ?>
                                    <span style="color:var(--text-light);">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $d['customer_name'] ? htmlspecialchars($d['customer_name']) : '—' ?></td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-edit"
                                        onclick="openEditModal(
                                            <?= $d['deceased_id'] ?>,
                                            '<?= htmlspecialchars($d['first_name'],  ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($d['last_name'],   ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($d['middle_name'] ?? '', ENT_QUOTES) ?>',
                                            '<?= $d['date_of_birth'] ?? '' ?>',
                                            '<?= $d['date_of_death'] ?>',
                                            '<?= $d['date_of_interment'] ?>',
                                            '<?= $d['burial_type'] ?>',
                                            '<?= $d['lot_id'] ?? '' ?>',
                                            '<?= $d['niche_id'] ?? '' ?>',
                                            '<?= $d['customer_id'] ?? '' ?>',
                                            '<?= htmlspecialchars($d['notes'] ?? '', ENT_QUOTES) ?>'
                                        )">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    <?php if (!$is_staff): ?>
                                    <button class="btn-delete"
                                        onclick="confirmDelete(
                                            <?= $d['deceased_id'] ?>,
                                            '<?= htmlspecialchars($d['first_name'].' '.$d['last_name'], ENT_QUOTES) ?>'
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

    </main>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Add Deceased Record</h3>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">

            <div class="form-row">
                <div class="form-field">
                    <label>First Name <span class="required">*</span></label>
                    <input type="text" name="first_name" placeholder="e.g. Juan" required>
                </div>
                <div class="form-field">
                    <label>Last Name <span class="required">*</span></label>
                    <input type="text" name="last_name" placeholder="e.g. dela Cruz" required>
                </div>
                <div class="form-field">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" placeholder="Optional">
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth">
                </div>
                <div class="form-field">
                    <label>Date of Death <span class="required">*</span></label>
                    <input type="date" name="date_of_death" required>
                </div>
                <div class="form-field">
                    <label>Date of Interment <span class="required">*</span></label>
                    <input type="date" name="date_of_interment" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Burial Type <span class="required">*</span></label>
                    <select name="burial_type" id="add_burial_type" onchange="toggleAddLocation(this.value); loadCustomerProperties('add', document.querySelector('#addModal [name=customer_id]').value)" required>
                        <option value="">— Select —</option>
                        <option value="land">Land</option>
                        <option value="columbarium">Columbarium</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Customer</label>
                    <select name="customer_id" onchange="loadCustomerProperties('add', this.value)">
                        <option value="">— None —</option>
                        <?php foreach ($customers_list as $c): ?>
                        <option value="<?= $c['user_id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-field" id="add_lot_wrap" style="display:none;">
                <label>Assign to Lot <small style="color:var(--text-light);font-weight:400;">(max <?= LOT_MAX ?> per lot)</small></label>
                <select name="lot_id" id="add_lot_select">
                    <option value="">— Select a customer first —</option>
                </select>
            </div>

            <div class="form-field" id="add_niche_wrap" style="display:none;">
                <label>Assign to Niche <small style="color:var(--text-light);font-weight:400;">(max <?= NICHE_MAX ?> per niche)</small></label>
                <select name="niche_id" id="add_niche_select">
                    <option value="">— Select a customer first —</option>
                </select>
            </div>

            <div class="form-field">
                <label>Notes</label>
                <textarea name="notes" rows="2" placeholder="Optional notes..."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-plus"></i> Add Record</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Deceased Record</h3>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="deceased_id" id="edit_deceased_id">

            <div class="form-row">
                <div class="form-field">
                    <label>First Name <span class="required">*</span></label>
                    <input type="text" name="first_name" id="edit_first_name" required>
                </div>
                <div class="form-field">
                    <label>Last Name <span class="required">*</span></label>
                    <input type="text" name="last_name" id="edit_last_name" required>
                </div>
                <div class="form-field">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" id="edit_middle_name">
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" id="edit_date_of_birth">
                </div>
                <div class="form-field">
                    <label>Date of Death <span class="required">*</span></label>
                    <input type="date" name="date_of_death" id="edit_date_of_death" required>
                </div>
                <div class="form-field">
                    <label>Date of Interment <span class="required">*</span></label>
                    <input type="date" name="date_of_interment" id="edit_date_of_interment" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Burial Type <span class="required">*</span></label>
                    <select name="burial_type" id="edit_burial_type" onchange="toggleEditLocation(this.value); loadCustomerProperties('edit', document.getElementById('edit_customer_id').value)" required>
                        <option value="land">Land</option>
                        <option value="columbarium">Columbarium</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Customer</label>
                    <select name="customer_id" id="edit_customer_id">
                        <option value="">— None —</option>
                        <?php foreach ($customers_list as $c): ?>
                        <option value="<?= $c['user_id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-field" id="edit_lot_wrap" style="display:none;">
                <label>Assign to Lot <small style="color:var(--text-light);font-weight:400;">(max <?= LOT_MAX ?> per lot)</small></label>
                <select name="lot_id" id="edit_lot_id">
                    <option value="">— No Lot —</option>
                </select>
            </div>

            <div class="form-field" id="edit_niche_wrap" style="display:none;">
                <label>Assign to Niche <small style="color:var(--text-light);font-weight:400;">(max <?= NICHE_MAX ?> per niche)</small></label>
                <select name="niche_id" id="edit_niche_id">
                    <option value="">— No Niche —</option>
                </select>
            </div>

            <div class="form-field">
                <label>Notes</label>
                <textarea name="notes" id="edit_notes" rows="2"></textarea>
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
            <h3 class="modal-title modal-title--danger">Delete Record</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="delete-icon"><i class="fa fa-triangle-exclamation"></i></div>
            <p class="delete-msg">Delete record for <strong id="delete_name"></strong>?</p>
            <p class="delete-sub">This action cannot be undone.</p>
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

<script>
window.ALL_LOTS      = <?= json_encode(array_values($js_lots)) ?>;
window.ALL_NICHES    = <?= json_encode(array_values($js_niches)) ?>;
window.CUSTOMER_LOTS   = <?= json_encode((object)$js_cust_lots) ?>;
window.CUSTOMER_NICHES = <?= json_encode((object)$js_cust_niches) ?>;
</script>
<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/deceased.js"></script>

</body>
</html>









