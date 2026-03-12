<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] !== 'customer') { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id = (int)$_SESSION['user_id'];
$success = ""; $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action']??'') === 'update') {
    $full_name = cleanInput($conn, $_POST['full_name']);
    $phone = cleanInput($conn, $_POST['phone']);
    if (empty($full_name)) { $error = "Full name cannot be empty."; }
    else {
        if (mysqli_query($conn, "UPDATE users SET full_name='$full_name', phone='$phone' WHERE user_id=$customer_id")) {
            $_SESSION['user_name'] = $full_name; $success = "Profile updated.";
        } else { $error = "Could not update profile."; }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action']??'') === 'password') {
    $current = $_POST['current_password']; $new_pass = $_POST['new_password']; $confirm = $_POST['confirm_password'];
    $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE user_id=$customer_id"));
    if (!password_verify($current, $u['password'])) $error = "Current password is incorrect.";
    elseif (strlen($new_pass) < 6) $error = "New password must be at least 6 characters.";
    elseif ($new_pass !== $confirm) $error = "Passwords do not match.";
    else { $hash = password_hash($new_pass, PASSWORD_BCRYPT); mysqli_query($conn, "UPDATE users SET password='$hash' WHERE user_id=$customer_id"); $success = "Password changed."; }
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id=$customer_id"));

$my_lots = [];
$r = mysqli_query($conn, "SELECT l.lot_code, bs.building AS section, l.block, l.lot_number, t.bxn_code AS txn_code, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, t.total_amount, t.balance, t.transc_id, GROUP_CONCAT(CONCAT(d.first_name,' ',d.last_name) SEPARATOR ', ') AS deceased_names FROM transactions t JOIN lots l ON t.burial_type='lot' AND t.space_id=l.space_id JOIN burial_spaces bs ON l.space_id = bs.space_id LEFT JOIN deceased d ON d.space_id=bs.space_id AND d.burial_type='lot' AND d.customer_id=$customer_id WHERE t.customer_id=$customer_id AND t.burial_type='lot' GROUP BY l.lot_id,t.transc_id ORDER BY bs.building,l.block ASC");
while ($row = mysqli_fetch_assoc($r)) $my_lots[] = $row;

$my_niches = [];
$r2 = mysqli_query($conn, "SELECT n.niche_code, bs.building, n.level, n.niche_number, t.bxn_code AS txn_code, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, t.total_amount, t.balance, t.transc_id, GROUP_CONCAT(CONCAT(d.first_name,' ',d.last_name) SEPARATOR ', ') AS deceased_names FROM transactions t JOIN niches n ON t.burial_type='niche' AND t.space_id=n.space_id JOIN burial_spaces bs ON n.space_id = bs.space_id LEFT JOIN deceased d ON d.space_id=bs.space_id AND d.burial_type='niche' AND d.customer_id=$customer_id WHERE t.customer_id=$customer_id AND t.burial_type='niche' GROUP BY n.niche_id,t.transc_id ORDER BY bs.building,n.level ASC");
while ($row = mysqli_fetch_assoc($r2)) $my_niches[] = $row;

$filter_status = isset($_GET['status']) ? cleanInput($conn, $_GET['status']) : '';
$txn_where = "WHERE t.customer_id=$customer_id";
if ($filter_status) {
    $status_db = ($filter_status === 'unpaid') ? 'pending' : $filter_status;
    $txn_where .= " AND t.payment_status='$status_db'";
}
$transactions = [];
$r3 = mysqli_query($conn, "SELECT t.*, t.bxn_code AS txn_code, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, CASE WHEN t.burial_type='lot' THEN 'land' ELSE 'columbarium' END AS type, l.lot_code, n.niche_code FROM transactions t LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id=l.space_id LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id=n.space_id $txn_where ORDER BY t.created_at DESC");
while ($row = mysqli_fetch_assoc($r3)) $transactions[] = $row;

$filter_txn = isset($_GET['transc_id']) ? (int)$_GET['transc_id'] : 0;
$pay_where = "WHERE t.customer_id=$customer_id"; if ($filter_txn) $pay_where .= " AND p.transc_id=$filter_txn";
$payments = [];
$r4 = mysqli_query($conn, "SELECT p.*,t.bxn_code AS txn_code,l.lot_code,n.niche_code,u.full_name AS received_by_name FROM payments p JOIN transactions t ON p.transc_id=t.transc_id LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id=l.space_id LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id=n.space_id LEFT JOIN users u ON p.received_by=u.user_id $pay_where ORDER BY p.payment_date DESC,p.payment_id DESC");
while ($row = mysqli_fetch_assoc($r4)) $payments[] = $row;
$total_paid_all = array_sum(array_column($payments, 'amount'));

$deceased = [];
$r5 = mysqli_query($conn, "SELECT d.*, l.lot_code, n.niche_code, CASE WHEN d.burial_type='lot' THEN 'land' ELSE 'columbarium' END AS burial_type FROM deceased d LEFT JOIN lots l ON d.burial_type='lot' AND d.space_id=l.space_id LEFT JOIN niches n ON d.burial_type='niche' AND d.space_id=n.space_id WHERE d.customer_id=$customer_id ORDER BY d.date_of_interment DESC");
while ($row = mysqli_fetch_assoc($r5)) $deceased[] = $row;

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'account';
if (!in_array($active_tab, ['account','properties','transactions','payments','records'])) $active_tab = 'account';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — Herencia Memorial Park</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/customer.css">
<style>
</style>
</head>
<body>
<div class="portal-wrapper">
<?php require 'customer-topnav.php'; ?>
<main class="portal-body">

<div class="portal-page-header">
<div class="portal-breadcrumb"><a href="dashboard.php">Dashboard</a><i class="fa fa-chevron-right"></i><span>My Profile</span></div>
<h1 class="portal-page-title">My Profile & Records</h1>
<p class="portal-page-sub">All your account details, properties, and history in one place.</p>
</div>

<?php if ($success): ?><div class="portal-alert portal-alert-success"><i class="fa fa-circle-check"></i> <?= $success ?></div><?php endif; ?>
<?php if ($error): ?><div class="portal-alert portal-alert-error"><i class="fa fa-circle-exclamation"></i> <?= $error ?></div><?php endif; ?>

<?php if ($active_tab === 'account'): ?>
<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title">Personal Information</div><div class="portal-card-sub">Update your name and contact details</div></div></div>
<form method="POST"><input type="hidden" name="action" value="update">
<div class="profile-layout">
<div class="profile-avatar-block">
<div class="profile-avatar-circle"><?= strtoupper(substr($user['full_name'],0,1)) ?></div>
<div class="profile-avatar-info"><h3><?= htmlspecialchars($user['full_name']) ?></h3><span>@<?= htmlspecialchars($user['username']) ?> &nbsp;·&nbsp; Customer since <?= date('F Y',strtotime($user['created_at'])) ?></span></div>
</div>
<div class="profile-field"><label>Full Name</label><input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required></div>
<div class="profile-field"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($user['phone']??'') ?>" placeholder="e.g. 09171234567"></div>
<div class="profile-field"><label>Username</label><input type="text" value="@<?= htmlspecialchars($user['username']) ?>" readonly></div>
<div class="profile-field"><label>Email</label><input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly></div>
<div class="profile-divider"></div>
<div class="profile-save-row"><button type="submit" class="btn-profile-save"><i class="fa fa-floppy-disk"></i> Save Changes</button></div>
</div></form>
</div>
<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title">Change Password</div><div class="portal-card-sub">Update your account password</div></div></div>
<form method="POST"><input type="hidden" name="action" value="password">
<div class="profile-layout">
<div class="profile-field" style="grid-column:1/-1;"><label>Current Password</label><input type="password" name="current_password" placeholder="Enter current password" required></div>
<div class="profile-field"><label>New Password</label><input type="password" name="new_password" placeholder="At least 6 characters" required></div>
<div class="profile-field"><label>Confirm New Password</label><input type="password" name="confirm_password" placeholder="Re-enter" required></div>
<div class="profile-divider"></div>
<div class="profile-save-row"><button type="submit" class="btn-profile-save" style="background:#2d5a9a;"><i class="fa fa-lock"></i> Change Password</button></div>
</div></form>
</div>
<?php endif; ?>

<?php if ($active_tab === 'properties'): ?>
<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title"><i class="fa fa-map" style="color:var(--green-mid);margin-right:7px;"></i>Land Lots</div><div class="portal-card-sub"><?= count($my_lots) ?> lot(s)</div></div><a href="../index.php#plans" class="portal-card-header-action"><i class="fa fa-plus"></i> Browse More</a></div>
<?php if (empty($my_lots)): ?><div class="portal-empty"><i class="fa fa-map"></i><h4>No lots yet</h4><p>Browse available plans on the homepage.</p><a href="../index.php#plans" class="btn-portal-primary" style="display:inline-flex;margin-top:4px;"><i class="fa fa-map"></i> Browse Plans</a></div>
<?php else: ?><div class="property-grid">
<?php foreach ($my_lots as $lot): ?>
<div class="property-card">
<div class="property-card-top"><div><div class="property-type-pill"><i class="fa fa-map"></i> Land Lot</div><span class="property-code"><?= htmlspecialchars($lot['lot_code']) ?></span></div><span class="badge badge-<?= strtolower($lot['payment_status']) ?>"><?= ucfirst($lot['payment_status']) ?></span></div>
<div class="property-card-body">
<div class="property-row"><span class="property-label">Section</span><span class="property-value"><?= htmlspecialchars($lot['section']) ?></span></div>
<div class="property-row"><span class="property-label">Block</span><span class="property-value"><?= htmlspecialchars($lot['block']) ?></span></div>
<div class="property-row"><span class="property-label">Lot No.</span><span class="property-value"><?= htmlspecialchars($lot['lot_number']) ?></span></div>
<?php if ($lot['deceased_names']): ?><div class="property-row" style="margin-top:8px;padding-top:8px;border-top:1px solid var(--border);"><span class="property-label"><i class="fa fa-cross"></i> Interred</span><span class="property-value" style="font-size:.78rem;text-align:right;max-width:58%;"><?= htmlspecialchars($lot['deceased_names']) ?></span></div><?php endif; ?>
<?php if ($lot['balance'] > 0): ?><div class="property-row" style="margin-top:5px;"><span class="property-label" style="color:#c03030;">Balance</span><span class="property-value" style="color:#c03030;font-weight:700;">&#8369;<?= number_format($lot['balance'],2) ?></span></div><?php endif; ?>
</div>
<div class="property-card-footer"><span class="property-price-amount">&#8369;<?= number_format($lot['total_amount'],2) ?><span>total</span></span><a href="?tab=transactions" class="property-card-link">View TXN <i class="fa fa-arrow-right"></i></a></div>
</div>
<?php endforeach; ?>
</div><?php endif; ?>
</div>

<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title"><i class="fa fa-building-columns" style="color:var(--gold);margin-right:7px;"></i>Niches</div><div class="portal-card-sub"><?= count($my_niches) ?> niche(s)</div></div></div>
<?php if (empty($my_niches)): ?><div class="portal-empty"><i class="fa fa-building-columns"></i><h4>No niches yet</h4><p>Browse available niches on the homepage.</p></div>
<?php else: ?><div class="property-grid">
<?php foreach ($my_niches as $niche): ?>
<div class="property-card">
<div class="property-card-top property-card-top--gold"><div><div class="property-type-pill property-type-pill--gold"><i class="fa fa-building-columns"></i> Niche</div><span class="property-code"><?= htmlspecialchars($niche['niche_code']) ?></span></div><span class="badge badge-<?= strtolower($niche['payment_status']) ?>"><?= ucfirst($niche['payment_status']) ?></span></div>
<div class="property-card-body">
<div class="property-row"><span class="property-label">Building</span><span class="property-value"><?= htmlspecialchars($niche['building']) ?></span></div>
<div class="property-row"><span class="property-label">Level</span><span class="property-value"><?= htmlspecialchars($niche['level']) ?></span></div>
<div class="property-row"><span class="property-label">Niche No.</span><span class="property-value"><?= htmlspecialchars($niche['niche_number']) ?></span></div>
<?php if ($niche['deceased_names']): ?><div class="property-row" style="margin-top:8px;padding-top:8px;border-top:1px solid var(--border);"><span class="property-label"><i class="fa fa-cross"></i> Interred</span><span class="property-value" style="font-size:.78rem;text-align:right;max-width:58%;"><?= htmlspecialchars($niche['deceased_names']) ?></span></div><?php endif; ?>
<?php if ($niche['balance'] > 0): ?><div class="property-row" style="margin-top:5px;"><span class="property-label" style="color:#c03030;">Balance</span><span class="property-value" style="color:#c03030;font-weight:700;">&#8369;<?= number_format($niche['balance'],2) ?></span></div><?php endif; ?>
</div>
<div class="property-card-footer"><span class="property-price-amount">&#8369;<?= number_format($niche['total_amount'],2) ?><span>total</span></span><a href="?tab=transactions" class="property-card-link">View TXN <i class="fa fa-arrow-right"></i></a></div>
</div>
<?php endforeach; ?>
</div><?php endif; ?>
</div>
<?php endif; ?>

<?php if ($active_tab === 'transactions'): ?>
<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title">All Transactions</div><div class="portal-card-sub"><?= count($transactions) ?> record(s)</div></div>
<form method="GET" style="display:flex;gap:10px;align-items:center;"><input type="hidden" name="tab" value="transactions">
<select name="status" class="portal-filter-select" onchange="this.form.submit()">
<option value="">All Status</option>
<option value="paid" <?= $filter_status==='paid'?'selected':'' ?>>Paid</option>
<option value="partial" <?= $filter_status==='partial'?'selected':'' ?>>Partial</option>
<option value="unpaid" <?= $filter_status==='unpaid'?'selected':'' ?>>Unpaid</option>
</select><?php if ($filter_status): ?><a href="?tab=transactions" style="font-size:.82rem;color:var(--text-light);">Clear</a><?php endif; ?>
</form></div>
<div class="portal-table-wrap"><table class="portal-table">
<thead><tr><th>TXN Code</th><th>Type</th><th>Property</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Date</th><th></th></tr></thead>
<tbody>
<?php if (empty($transactions)): ?><tr><td colspan="9" class="td-empty"><i class="fa fa-receipt"></i>No transactions found</td></tr>
<?php else: foreach ($transactions as $t): ?>
<tr>
<td class="td-code"><?= htmlspecialchars($t['txn_code']) ?></td>
<td style="font-size:.82rem;"><?= $t['type']==='land'?'<i class="fa fa-map" style="color:var(--green-mid);"></i> Land':'<i class="fa fa-building-columns" style="color:var(--gold);"></i> Niche' ?></td>
<td style="font-family:monospace;font-size:.82rem;font-weight:700;color:var(--green-dark);"><?= htmlspecialchars($t['lot_code']??$t['niche_code']??'—') ?></td>
<td class="td-amount">&#8369;<?= number_format($t['total_amount'],2) ?></td>
<td style="color:var(--green-mid);font-weight:600;font-size:.85rem;">&#8369;<?= number_format($t['amount_paid'],2) ?></td>
<td style="font-weight:700;font-size:.85rem;color:<?= $t['balance']>0?'#c03030':'var(--green-mid)' ?>;">&#8369;<?= number_format($t['balance'],2) ?></td>
<td><span class="badge badge-<?= strtolower($t['payment_status']) ?>"><?= ucfirst($t['payment_status']) ?></span></td>
<td class="td-date"><?= date('M j, Y',strtotime($t['created_at'])) ?></td>
<td><a href="?tab=payments&transc_id=<?= $t['transc_id'] ?>" style="font-size:.75rem;color:var(--green-mid);font-weight:600;display:flex;align-items:center;gap:4px;white-space:nowrap;"><i class="fa fa-credit-card"></i> Payments</a></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div>
</div>
<?php endif; ?>

<?php if ($active_tab === 'payments'): ?>
<?php if ($filter_txn):
  $ltxn = mysqli_fetch_assoc(mysqli_query($conn,"SELECT t.*, t.bxn_code AS txn_code, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, l.lot_code, n.niche_code FROM transactions t LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id=l.space_id LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id=n.space_id WHERE t.transc_id=$filter_txn AND t.customer_id=$customer_id"));
  if ($ltxn): ?>
<div class="txn-info-banner">
<div class="txn-info-group"><div class="txn-info-label">Transaction</div><div class="txn-info-value"><?= htmlspecialchars($ltxn['txn_code']) ?></div></div>
<div class="txn-info-group"><div class="txn-info-label">Property</div><div class="txn-info-value" style="font-family:'Jost',sans-serif;font-size:.88rem;color:var(--text-dark);"><?= htmlspecialchars($ltxn['lot_code']??$ltxn['niche_code']??'—') ?></div></div>
<div class="txn-info-group"><div class="txn-info-label">Total</div><div class="txn-info-value">&#8369;<?= number_format($ltxn['total_amount'],2) ?></div></div>
<div class="txn-info-group"><div class="txn-info-label">Paid</div><div class="txn-info-value" style="color:var(--green-mid);">&#8369;<?= number_format($ltxn['amount_paid'],2) ?></div></div>
<div class="txn-info-group"><div class="txn-info-label">Balance</div><div class="txn-info-value" style="color:<?= $ltxn['balance']>0?'#c03030':'var(--green-mid)' ?>;">&#8369;<?= number_format($ltxn['balance'],2) ?></div></div>
<div style="margin-left:auto;"><span class="badge badge-<?= strtolower($ltxn['payment_status']) ?>"><?= ucfirst($ltxn['payment_status']) ?></span></div>
</div>
<?php endif; endif; ?>

<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title">Payment Records</div><div class="portal-card-sub"><?= count($payments) ?> payment(s) · Total: &#8369;<?= number_format($total_paid_all,2) ?></div></div>
<?php if ($filter_txn): ?><a href="?tab=payments" class="portal-card-header-action"><i class="fa fa-times"></i> Clear Filter</a><?php endif; ?>
</div>
<div class="portal-table-wrap"><table class="portal-table">
<thead><tr><th>#</th><th>Transaction</th><th>Property</th><th>Amount</th><th>Method</th><th>Reference</th><th>Date</th><th>Received By</th></tr></thead>
<tbody>
<?php if (empty($payments)): ?><tr><td colspan="8" class="td-empty"><i class="fa fa-credit-card"></i>No payments found</td></tr>
<?php else: foreach ($payments as $i => $p): ?>
<tr>
<td style="color:var(--text-light);font-size:.8rem;font-weight:600;"><?= $i+1 ?></td>
<td class="td-code"><?= htmlspecialchars($p['txn_code']) ?></td>
<td style="font-family:monospace;font-size:.82rem;font-weight:700;color:var(--green-dark);"><?= htmlspecialchars($p['lot_code']??$p['niche_code']??'—') ?></td>
<td class="td-amount">&#8369;<?= number_format($p['amount'],2) ?></td>
<td><span class="method-badge method-<?= $p['payment_method'] ?>"><?= $p['payment_method']==='gcash'?'<i class="fa fa-mobile-screen"></i> GCash':($p['payment_method']==='bank_transfer'?'<i class="fa fa-credit-card"></i> Bank Transfer':'<i class="fa fa-money-bill"></i> Cash') ?></span></td>
<td style="font-size:.8rem;color:var(--text-mid);font-family:monospace;"><?= $p['gcash_ref']?htmlspecialchars($p['gcash_ref']):'—' ?></td>
<td class="td-date"><?= date('M j, Y',strtotime($p['payment_date'])) ?></td>
<td style="font-size:.82rem;color:var(--text-mid);"><?= htmlspecialchars($p['received_by_name']??'—') ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div>
</div>
<?php endif; ?>

<?php if ($active_tab === 'records'): ?>
<div class="portal-card">
<div class="portal-card-header"><div class="portal-card-header-left"><div class="portal-card-title">Interment Records</div><div class="portal-card-sub"><?= count($deceased) ?> record(s)</div></div></div>
<?php if (empty($deceased)): ?>
<div class="portal-empty"><i class="fa fa-cross"></i><h4>No records yet</h4><p>Interment records linked to your properties will appear here once registered by our staff.</p></div>
<?php else: ?>
<div class="portal-table-wrap"><table class="portal-table">
<thead><tr><th>Name</th><th>Date of Birth</th><th>Date of Death</th><th>Interment Date</th><th>Type</th><th>Property</th></tr></thead>
<tbody>
<?php foreach ($deceased as $d): ?>
<tr>
<td style="font-weight:600;color:var(--green-deep);"><?= htmlspecialchars($d['first_name'].' '.($d['middle_name']?$d['middle_name'].' ':'').$d['last_name']) ?></td>
<td class="td-date"><?= $d['date_of_birth']?date('M j, Y',strtotime($d['date_of_birth'])):'—' ?></td>
<td class="td-date"><?= $d['date_of_death']?date('M j, Y',strtotime($d['date_of_death'])):'—' ?></td>
<td class="td-date"><?= $d['date_of_interment']?date('M j, Y',strtotime($d['date_of_interment'])):'—' ?></td>
<td><?= $d['burial_type']==='land'?'<span class="badge badge-available"><i class="fa fa-map"></i> Land</span>':'<span class="badge badge-reserved"><i class="fa fa-building-columns"></i> Columbarium</span>' ?></td>
<td style="font-family:monospace;font-size:.85rem;font-weight:700;color:var(--green-dark);"><?= htmlspecialchars($d['lot_code']??$d['niche_code']??'—') ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</div>
<?php endif; ?>

</main>
</div>
<script src="../assets/js/customer.js"></script>
</body>
</html>






