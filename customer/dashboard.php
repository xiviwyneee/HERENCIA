<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id']))           { header("Location: ../auth/login.php");     exit(); }
if ($_SESSION['role'] !== 'customer')       { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id = (int)$_SESSION['user_id'];

$stat_lots   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE customer_id=$customer_id AND burial_type='lot'"))[0];
$stat_niches = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE customer_id=$customer_id AND burial_type='niche'"))[0];
$stat_txns   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE customer_id=$customer_id"))[0];
$stat_bal    = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(balance),0) FROM transactions WHERE customer_id=$customer_id AND payment_status != 'paid'"))[0];
$stat_deceased = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM deceased WHERE customer_id=$customer_id"))[0];

$recent_txns = [];
$r = mysqli_query($conn, "
    SELECT t.bxn_code AS txn_code, t.total_amount, t.balance, t.payment_status, t.created_at,
           l.lot_code, n.niche_code
    FROM transactions t
    LEFT JOIN lots   l ON t.burial_type='lot' AND t.space_id = l.space_id
    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    WHERE t.customer_id=$customer_id
    ORDER BY t.created_at DESC
    LIMIT 5");
while ($row = mysqli_fetch_assoc($r)) $recent_txns[] = $row;

$recent_payments = [];
$r2 = mysqli_query($conn, "
    SELECT p.*, t.bxn_code AS txn_code, l.lot_code, n.niche_code
    FROM payments p
    JOIN transactions t ON p.transc_id=t.transc_id
    LEFT JOIN lots   l ON t.burial_type='lot' AND t.space_id = l.space_id
    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    WHERE t.customer_id=$customer_id
    ORDER BY p.payment_date DESC, p.payment_id DESC
    LIMIT 5");
while ($row = mysqli_fetch_assoc($r2)) $recent_payments[] = $row;

$first_name = explode(' ', $_SESSION['user_name'] ?? 'there')[0];
$hour = (int)date('H');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Herencia Memorial Park</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<div class="portal-wrapper">
    <?php require 'customer-topnav.php'; ?>

    <main class="portal-body">

        <div class="portal-welcome">
            <div class="portal-welcome-text">
                <h2><?= $greeting ?>, <em><?= htmlspecialchars($first_name) ?></em>.</h2>
                <p>Welcome back to your memorial account. Here's a summary of your properties and payments.</p>
            </div>
            <div class="portal-welcome-badge">
                <i class="fa fa-user-shield"></i>
                <span><?= htmlspecialchars($_SESSION['user_name']) ?> &nbsp;·&nbsp; Customer</span>
            </div>
        </div>

        <div class="portal-stats">
            <div class="portal-stat portal-stat--green">
                <div class="portal-stat-icon"><i class="fa fa-map"></i></div>
                <div>
                    <div class="portal-stat-num"><?= $stat_lots ?></div>
                    <div class="portal-stat-label">Land Lots</div>
                </div>
            </div>
            <div class="portal-stat portal-stat--gold">
                <div class="portal-stat-icon"><i class="fa fa-building-columns"></i></div>
                <div>
                    <div class="portal-stat-num"><?= $stat_niches ?></div>
                    <div class="portal-stat-label">Niches</div>
                </div>
            </div>
            <div class="portal-stat portal-stat--teal">
                <div class="portal-stat-icon"><i class="fa fa-receipt"></i></div>
                <div>
                    <div class="portal-stat-num"><?= $stat_txns ?></div>
                    <div class="portal-stat-label">Transactions</div>
                </div>
            </div>
            <div class="portal-stat portal-stat--warm">
                <div class="portal-stat-icon"><i class="fa fa-peso-sign"></i></div>
                <div>
                    <div class="portal-stat-num">&#8369;<?= number_format((float)$stat_bal, 0) ?></div>
                    <div class="portal-stat-label">Outstanding Balance</div>
                </div>
            </div>
        </div>

        <div class="portal-card">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">Recent Transactions</div>
                    <div class="portal-card-sub">Your latest 5 transactions</div>
                </div>
                <a href="profile.php?tab=transactions" class="portal-card-header-action">View All <i class="fa fa-arrow-right"></i></a>
            </div>
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr>
                        <th>TXN Code</th><th>Property</th><th>Total</th>
                        <th>Balance</th><th>Status</th><th>Date</th>
                    </tr></thead>
                    <tbody>
                    <?php if (empty($recent_txns)): ?>
                        <tr><td colspan="6" class="td-empty"><i class="fa fa-receipt"></i>No transactions yet</td></tr>
                    <?php else: foreach ($recent_txns as $t): ?>
                    <tr>
                        <td class="td-code"><?= htmlspecialchars($t['txn_code']) ?></td>
                        <td style="font-family:monospace;font-size:.82rem;font-weight:700;color:var(--green-dark);"><?= htmlspecialchars($t['lot_code']??$t['niche_code']??'—') ?></td>
                        <td class="td-amount">&#8369;<?= number_format($t['total_amount'],2) ?></td>
                        <td style="font-weight:700;color:<?= $t['balance']>0?'#c03030':'var(--green-mid)' ?>;">&#8369;<?= number_format($t['balance'],2) ?></td>
                        <td><span class="badge badge-<?= strtolower($t['payment_status']) ?>"><?= ucfirst($t['payment_status']) ?></span></td>
                        <td class="td-date"><?= date('M j, Y',strtotime($t['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="portal-card">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">Recent Payments</div>
                    <div class="portal-card-sub">Your latest 5 payments</div>
                </div>
                <a href="profile.php?tab=payments" class="portal-card-header-action">View All <i class="fa fa-arrow-right"></i></a>
            </div>
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr>
                        <th>Transaction</th><th>Property</th><th>Amount</th>
                        <th>Method</th><th>Date</th>
                    </tr></thead>
                    <tbody>
                    <?php if (empty($recent_payments)): ?>
                        <tr><td colspan="5" class="td-empty"><i class="fa fa-credit-card"></i>No payments yet</td></tr>
                    <?php else: foreach ($recent_payments as $p): ?>
                    <tr>
                        <td class="td-code"><?= htmlspecialchars($p['txn_code']) ?></td>
                        <td style="font-family:monospace;font-size:.82rem;font-weight:700;color:var(--green-dark);"><?= htmlspecialchars($p['lot_code']??$p['niche_code']??'—') ?></td>
                        <td class="td-amount">&#8369;<?= number_format($p['amount'],2) ?></td>
                        <td><span class="method-badge method-<?= $p['payment_method'] ?>"><?= $p['payment_method']==='gcash'?'<i class="fa fa-mobile-screen"></i> GCash':($p['payment_method']==='bank_transfer'?'<i class="fa fa-credit-card"></i> Bank Transfer':'<i class="fa fa-money-bill"></i> Cash') ?></span></td>
                        <td class="td-date"><?= date('M j, Y',strtotime($p['payment_date'])) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script src="../assets/js/customer.js"></script>
</body>
</html>



