<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] !== 'customer') { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id = (int)$_SESSION['user_id'];

$reserved_code = (isset($_GET['reserved']) && $_GET['reserved'] == '1' && !empty($_GET['code']))
    ? htmlspecialchars(urldecode($_GET['code']))
    : '';
$paid_online = false;
$paid_method = '';
$paid_ptype  = 'full';

$filter = isset($_GET['status']) ? cleanInput($conn, $_GET['status']) : '';

$where = "WHERE t.customer_id = $customer_id";
if (!empty($filter)) {
    $status_db = ($filter === 'unpaid') ? 'pending' : $filter;
    $where .= " AND t.payment_status = '$status_db'";
}

$transactions = [];
$r = mysqli_query($conn, "
    SELECT t.transc_id, t.bxn_code AS txn_code, t.burial_type, t.total_amount,
           t.amount_paid, t.balance, t.payment_status, t.created_at,
           l.lot_code, n.niche_code
    FROM transactions t
    LEFT JOIN lots l   ON t.burial_type='lot'   AND t.space_id = l.space_id
    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    $where
    ORDER BY t.created_at DESC
");
while ($row = mysqli_fetch_assoc($r)) $transactions[] = $row;

$r2 = mysqli_query($conn, "
    SELECT payment_status, COUNT(*) AS c, SUM(total_amount) AS tot, SUM(balance) AS bal
    FROM transactions
    WHERE customer_id=$customer_id
    GROUP BY payment_status");
$stats = ['paid'=>['c'=>0,'tot'=>0,'bal'=>0],'partial'=>['c'=>0,'tot'=>0,'bal'=>0],'unpaid'=>['c'=>0,'tot'=>0,'bal'=>0]];
while ($row = mysqli_fetch_assoc($r2)) {
    $key = $row['payment_status'] === 'pending' ? 'unpaid' : $row['payment_status'];
    $stats[$key] = $row;
}

$total_outstanding = array_sum(array_column($transactions, 'balance'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Transactions — Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>

<div class="portal-wrapper">
    <?php require 'customer-topnav.php'; ?>

    <main class="portal-body">

        <div class="portal-page-header">
            <div class="portal-breadcrumb">
                <a href="dashboard.php">Dashboard</a>
                <i class="fa fa-chevron-right"></i>
                <span>Transactions</span>
            </div>
            <h1 class="portal-page-title">My Transactions</h1>
            <p class="portal-page-sub">Your memorial property transaction history</p>
        </div>

        <?php if ($reserved_code): ?>
        <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;
             background:#fff8e8;border:1.5px solid #e8cc80;
             border-radius:10px;margin-bottom:20px;">
            <div style="width:38px;height:38px;border-radius:9px;
                 background:#c9a84c;color:white;
                 display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa fa-calendar-check"></i>
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;color:#1a2a1f;font-size:.95rem;">
                    Property <span style="font-family:monospace;"><?= $reserved_code ?></span> has been reserved!
                </div>
                <div style="font-size:.78rem;color:#4a5a40;margin-top:2px;">
                    Transaction created as <strong>Unpaid</strong>. Please visit our office to complete your payment.
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="portal-stats">
            <div class="portal-stat portal-stat--green">
                <div class="portal-stat-icon portal-stat-icon--green"><i class="fa fa-circle-check"></i></div>
                <div class="portal-stat-info">
                    <span class="portal-stat-num"><?= $stats['paid']['c'] ?></span>
                    <span class="portal-stat-label">Fully Paid</span>
                </div>
            </div>
            <div class="portal-stat portal-stat--gold">
                <div class="portal-stat-icon portal-stat-icon--gold"><i class="fa fa-clock"></i></div>
                <div class="portal-stat-info">
                    <span class="portal-stat-num"><?= $stats['partial']['c'] ?></span>
                    <span class="portal-stat-label">Partial</span>
                </div>
            </div>
            <div class="portal-stat" style="--bar-color:#c03030;">
                <div class="portal-stat-icon" style="background:#fff0f0; color:#c03030;"><i class="fa fa-circle-xmark"></i></div>
                <div class="portal-stat-info">
                    <span class="portal-stat-num"><?= $stats['unpaid']['c'] ?></span>
                    <span class="portal-stat-label">Unpaid</span>
                </div>
            </div>
            <div class="portal-stat portal-stat--warm">
                <div class="portal-stat-icon portal-stat-icon--warm"><i class="fa fa-peso-sign"></i></div>
                <div class="portal-stat-info">
                    <span class="portal-stat-num" style="font-size:1.3rem;">&#8369;<?= number_format($total_outstanding, 0) ?></span>
                    <span class="portal-stat-label">Outstanding</span>
                </div>
            </div>
        </div>
        
        <div class="portal-card" style="margin-top:22px;">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">All Transactions</div>
                    <div class="portal-card-sub"><?= count($transactions) ?> record(s) found</div>
                </div>
                <form method="GET" style="display:flex; gap:10px; align-items:center;">
                    <select name="status" class="portal-filter-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="paid"    <?= $filter==='paid'    ? 'selected':'' ?>>Paid</option>
                        <option value="partial" <?= $filter==='partial' ? 'selected':'' ?>>Partial</option>
                        <option value="unpaid"  <?= $filter==='unpaid'  ? 'selected':'' ?>>Unpaid</option>
                    </select>
                    <?php if ($filter): ?>
                    <a href="my-transactions.php" style="font-size:0.82rem; color:var(--text-light);">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead>
                        <tr>
                            <th>TXN Code</th>
                            <th>Type</th>
                            <th>Property</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                        <tr><td colspan="9" class="td-empty">
                            <i class="fa fa-receipt"></i>
                            No transactions found
                        </td></tr>
                        <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td class="td-code"><?= htmlspecialchars($t['txn_code']) ?></td>
                            <td style="font-size:0.82rem;">
                                <?= $t['burial_type']==='lot'
                                    ? '<i class="fa fa-map" style="color:var(--green-mid);"></i> Land'
                                    : '<i class="fa fa-building-columns" style="color:var(--gold);"></i> Niche' ?>
                            </td>
                            <td style="font-family:monospace; font-size:0.85rem; font-weight:700; color:var(--green-dark);">
                                <?= htmlspecialchars($t['lot_code'] ?? $t['niche_code'] ?? '—') ?>
                            </td>
                            <td class="td-amount">&#8369;<?= number_format($t['total_amount'],2) ?></td>
                            <td style="color:var(--green-mid); font-weight:600; font-size:0.85rem;">&#8369;<?= number_format($t['amount_paid'],2) ?></td>
                            <td style="font-weight:700; font-size:0.85rem; color:<?= $t['balance']>0 ? '#c03030' : 'var(--green-mid)' ?>">
                                &#8369;<?= number_format($t['balance'],2) ?>
                            </td>
                            <td><span class="badge badge-<?= strtolower($t['payment_status']==='pending'?'unpaid':$t['payment_status']) ?>"><?= ucfirst($t['payment_status']==='pending'?'unpaid':$t['payment_status']) ?></span></td>
                            <td class="td-date"><?= date('M j, Y', strtotime($t['created_at'])) ?></td>
                            <td>
                                <a href="my-payments.php?transc_id=<?= $t['transc_id'] ?>"
                                   style="font-size:0.75rem; color:var(--green-mid); font-weight:600; display:flex; align-items:center; gap:4px; white-space:nowrap;">
                                    <i class="fa fa-credit-card"></i> Payments
                                </a>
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

<script src="../assets/js/customer.js"></script>
</body>
</html>



