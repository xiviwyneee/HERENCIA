<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] !== 'customer') { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id   = (int)$_SESSION['user_id'];
$filter_transc = isset($_GET['transc_id']) ? (int)$_GET['transc_id'] : 0;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_payment') {
    $transc_id      = (int)$_POST['transc_id'];
    $amount         = (float)$_POST['amount'];
    $payment_method = cleanInput($conn, $_POST['payment_method']);
    $gcash_ref      = cleanInput($conn, $_POST['gcash_ref'] ?? '');
    $payment_date   = cleanInput($conn, $_POST['payment_date']);
    $card_number    = cleanInput($conn, $_POST['card_number'] ?? '');
    $card_holder    = cleanInput($conn, $_POST['card_holder'] ?? '');
    $card_expiry    = cleanInput($conn, $_POST['card_expiry'] ?? '');
    $card_cvv       = cleanInput($conn, $_POST['card_cvv'] ?? '');

    $txn = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM transactions WHERE transc_id=$transc_id AND customer_id=$customer_id"
    ));

    if (!$txn) {
        $error = "Transaction not found.";
    } elseif ($amount <= 0) {
        $error = "Payment amount must be greater than zero.";
    } elseif ($amount > (float)$txn['balance']) {
        $error = "Payment amount (&#8369;" . number_format($amount,2) . ") exceeds the remaining balance (&#8369;" . number_format($txn['balance'],2) . ").";
    } elseif ($payment_method === 'gcash' && empty($gcash_ref)) {
        $error = "GCash number is required.";
    } elseif ($payment_method === 'bank_transfer' && (empty($card_number) || empty($card_holder) || empty($card_expiry) || empty($card_cvv))) {
        $error = "All card details are required.";
    } elseif (empty($payment_date)) {
        $error = "Payment date is required.";
    } else {
        if ($payment_method === 'bank_transfer') {
            $digits_only = preg_replace('/\D/', '', $card_number);
            $gcash_ref   = 'BANK-' . substr($digits_only, -4);
        } elseif ($payment_method === 'gcash') {
            $gcash_ref = 'GCASH-' . preg_replace('/\D/', '', $gcash_ref);
        }

        $gcash_val = !empty($gcash_ref) ? "'" . addslashes($gcash_ref) . "'" : 'NULL';

        $ins = mysqli_query($conn,
            "INSERT INTO payments (transc_id, amount, payment_method, gcash_ref, payment_date, received_by)
             VALUES ($transc_id, '$amount', '$payment_method', $gcash_val, '$payment_date', $customer_id)"
        );

        if ($ins) {
            $new_paid = (float)$txn['amount_paid'] + $amount;
            if ($new_paid <= 0) {
                $new_status = 'pending';
            } elseif ($new_paid >= (float)$txn['total_amount']) {
                $new_status = 'paid';
            } else {
                $new_status = 'partial';
            }

            mysqli_query($conn,
                "UPDATE transactions SET
                    amount_paid='$new_paid', payment_status='$new_status'
                 WHERE transc_id=$transc_id"
            );

            $space_id = (int)$txn['space_id'];
            if ($space_id) {
                $ps = $new_status === 'paid' ? 'occupied' : 'reserved';
                mysqli_query($conn, "UPDATE burial_spaces SET status='$ps' WHERE space_id=$space_id");
            }

            header("Location: my-payments.php?transc_id=$transc_id&paid=1&method=" . urlencode(strtoupper($payment_method)) . "&status=$new_status");
            exit();
        } else {
            $error = "Could not record payment: " . mysqli_error($conn);
        }
    }
}

$just_paid   = isset($_GET['paid']) && $_GET['paid'] == '1';
$paid_method = htmlspecialchars($_GET['method'] ?? '');
$paid_status = htmlspecialchars($_GET['status'] ?? '');

$where = "WHERE t.customer_id = $customer_id";
if ($filter_transc) $where .= " AND p.transc_id = $filter_transc";

$payments = [];
$r = mysqli_query($conn, "
    SELECT p.payment_id, p.amount, p.payment_method, p.gcash_ref, p.payment_date, p.created_at,\n           t.bxn_code AS txn_code, t.total_amount, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, t.transc_id,\n           l.lot_code, n.niche_code, u.full_name AS received_by_name\n    FROM payments p\n    JOIN transactions t ON p.transc_id=t.transc_id\n    LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id\n    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id\n    LEFT JOIN users u ON p.received_by=u.user_id
    $where
    ORDER BY p.payment_date DESC, p.payment_id DESC
");
while ($row = mysqli_fetch_assoc($r)) $payments[] = $row;

$total_paid_all = array_sum(array_column($payments, 'amount'));

$linked_txn = null;
if ($filter_transc) {
    $linked_txn = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT t.*, t.bxn_code AS txn_code, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status, l.lot_code, n.niche_code\n        FROM transactions t\n        LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id\n        LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
        WHERE t.transc_id=$filter_transc AND t.customer_id=$customer_id
    "));
}

$open_txns = [];
$ro = mysqli_query($conn, "
    SELECT t.transc_id, t.bxn_code AS txn_code, t.balance, CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,\n           l.lot_code, n.niche_code\n    FROM transactions t\n    LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id\n    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    WHERE t.customer_id=$customer_id AND t.payment_status != 'paid' AND t.balance > 0
    ORDER BY t.created_at DESC
");
while ($row = mysqli_fetch_assoc($ro)) $open_txns[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payments â€” Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <style>
        .pay-method-tabs { display:flex; gap:8px; margin-bottom:4px; }
        .pay-method-tab {
            flex:1; padding:10px 8px;
            border:2px solid #ddeae2; border-radius:10px;
            background:white; cursor:pointer;
            font-family:Jost,sans-serif; font-size:0.78rem; font-weight:600;
            color:var(--text-mid); text-align:center; transition:all .18s;
            display:flex; flex-direction:column; align-items:center; gap:5px;
            outline:none;
        }
        .pay-method-tab .tab-icon {
            width:34px; height:34px; border-radius:8px;
            background:#f3f7f4;
            display:flex; align-items:center; justify-content:center;
            font-size:1rem; transition:background .18s;
        }
        .pay-method-tab:hover { border-color:var(--green-mid); }
        .pay-method-tab.active              { border-color:var(--green-deep); background:#f0f8f3; color:var(--green-deep); }
        .pay-method-tab.active .tab-icon    { background:var(--green-deep); color:white; }
        .pay-method-tab.active.gcash-tab    { border-color:#0070e0; background:#f0f5ff; color:#0050b0; }
        .pay-method-tab.active.gcash-tab .tab-icon { background:#0070e0; }
        .pay-method-tab.active.card-tab     { border-color:#8a4200; background:#fff8f0; color:#8a4200; }
        .pay-method-tab.active.card-tab .tab-icon  { background:#8a4200; }

        .card-preview {
            background:linear-gradient(135deg,#1a3a2a 0%,#2d6e3e 60%,#3d8a52 100%);
            border-radius:14px; padding:18px 20px; color:white;
            font-family:'Courier New',monospace; position:relative;
            overflow:hidden; margin-bottom:14px;
        }
        .card-preview::before { content:''; position:absolute; top:-30px; right:-30px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.07); }
        .card-chip { width:28px; height:20px; background:linear-gradient(135deg,#d4a843,#f0c860); border-radius:4px; margin-bottom:4px; position:relative; }
        .card-chip::after { content:''; position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:18px; height:12px; border:1.5px solid rgba(0,0,0,.25); border-radius:2px; }
        .card-preview-number { font-size:1.05rem; letter-spacing:3px; margin:8px 0 12px; opacity:.9; }
        .card-preview-row { display:flex; justify-content:space-between; font-size:0.68rem; text-transform:uppercase; letter-spacing:1px; opacity:.7; }
        .card-preview-value { font-size:0.82rem; font-weight:700; letter-spacing:1px; opacity:.95; margin-top:2px; }
        .pay-field label { display:block; font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.7px; color:var(--text-light); margin-bottom:6px; }
        .pay-field input, .pay-field select { width:100%; padding:11px 14px; border:1.5px solid #ddeae2; border-radius:8px; font-family:Jost,sans-serif; font-size:.875rem; color:var(--text-dark); background:white; outline:none; box-sizing:border-box; transition:border-color .15s; }
        .pay-field input:focus, .pay-field select:focus { border-color:var(--green-mid); }
        .pay-field-row { display:flex; gap:10px; }
        .pay-field-row .pay-field { flex:1; }
        .status-pill { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
        .status-pill.paid    { background:#e8f5ed; color:#2d6e3e; }
        .status-pill.partial { background:#fff4e0; color:#8a6200; }
        .status-pill.unpaid  { background:#fde8e8; color:#8a2d2d; }
        .method-pill { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; }
        .method-pill.cash  { background:#e8f5ed; color:#2d6e3e; }
        .method-pill.gcash { background:#e8eeff; color:#2d3e8a; }
        .method-pill.bank_transfer  { background:#fdf0e8; color:#8a4200; }
        .success-banner { display:flex; align-items:center; gap:14px; padding:14px 20px; background:#e8f5ed; border:1.5px solid #a3d9b5; border-radius:10px; margin-bottom:20px; }
        .success-banner-icon { width:42px; height:42px; border-radius:10px; background:#2d6e3e; color:white; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
        .txn-select-box { display:flex; align-items:center; gap:10px; background:#f8faf8; border:1.5px solid #ddeae2; border-radius:10px; padding:10px 14px; }
        .txn-select-box select { flex:1; border:none; background:transparent; font-family:Jost,sans-serif; font-size:.875rem; font-weight:600; color:var(--text-dark); outline:none; cursor:pointer; }
    </style>
</head>
<body>
<div class="portal-wrapper">
    <?php require 'customer-topnav.php'; ?>
    <main class="portal-body">

        <div class="portal-page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <div class="portal-breadcrumb">
                    <a href="dashboard.php">Dashboard</a>
                    <i class="fa fa-chevron-right"></i>
                    <?php if ($linked_txn): ?>
                    <a href="my-transactions.php">Transactions</a>
                    <i class="fa fa-chevron-right"></i>
                    <?php endif; ?>
                    <span>Payments</span>
                </div>
                <h1 class="portal-page-title">Payments</h1>
                <p class="portal-page-sub">
                    <?= $linked_txn
                        ? 'Showing payments for <strong>' . htmlspecialchars($linked_txn['txn_code']) . '</strong>'
                        : 'Your complete payment history' ?>
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:12px;padding-top:8px;flex-wrap:wrap;">
                <?php if ($filter_transc): ?>
                <a href="my-payments.php" style="font-size:0.82rem;color:var(--text-mid);border:1.5px solid var(--border);padding:8px 16px;border-radius:var(--radius-sm);font-weight:500;">
                    <i class="fa fa-times"></i> Clear Filter
                </a>
                <?php endif; ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px 18px;background:white;border:1px solid var(--border);border-radius:var(--radius-md);">
                    <div style="width:36px;height:36px;border-radius:var(--radius-sm);background:var(--green-pale);color:var(--green-mid);display:flex;align-items:center;justify-content:center;">
                        <i class="fa fa-peso-sign"></i>
                    </div>
                    <div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:600;color:var(--green-deep);line-height:1;">
                            &#8369;<?= number_format($total_paid_all,2) ?>
                        </div>
                        <div style="font-size:0.68rem;color:var(--text-light);text-transform:uppercase;letter-spacing:0.5px;font-weight:600;">
                            <?= count($payments) ?> payment<?= count($payments)!==1?'s':'' ?>
                        </div>
                    </div>
                </div>
                <?php if (!empty($open_txns)): ?>
                <button onclick="openPayModal(<?= $filter_transc ?: '' ?>)"
                        style="padding:10px 20px;background:var(--green-deep);border:none;border-radius:8px;font-family:Jost,sans-serif;font-size:.85rem;font-weight:700;color:white;cursor:pointer;display:flex;align-items:center;gap:8px;">
                    <i class="fa fa-plus"></i> Make a Payment
                </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($linked_txn): ?>
        <div class="txn-info-banner">
            <div class="txn-info-group">
                <div class="txn-info-label">Transaction</div>
                <div class="txn-info-value"><?= htmlspecialchars($linked_txn['txn_code']) ?></div>
            </div>
            <div class="txn-info-group">
                <div class="txn-info-label">Property</div>
                <div class="txn-info-value"><?= htmlspecialchars($linked_txn['lot_code'] ?? $linked_txn['niche_code'] ?? 'â€”') ?></div>
            </div>
            <div class="txn-info-group">
                <div class="txn-info-label">Total</div>
                <div class="txn-info-value">&#8369;<?= number_format($linked_txn['total_amount'],2) ?></div>
            </div>
            <div class="txn-info-group">
                <div class="txn-info-label">Amount Paid</div>
                <div class="txn-info-value" style="color:var(--green-mid);">&#8369;<?= number_format($linked_txn['amount_paid'],2) ?></div>
            </div>
            <div class="txn-info-group">
                <div class="txn-info-label">Balance</div>
                <div class="txn-info-value" style="color:<?= $linked_txn['balance']>0?'#c03030':'var(--green-mid)' ?>;">
                    &#8369;<?= number_format($linked_txn['balance'],2) ?>
                </div>
            </div>
            <div style="margin-left:auto;display:flex;align-items:center;gap:12px;">
                <?php $ps = $linked_txn['payment_status']; ?>
                <span class="status-pill <?= $ps ?>">
                    <?= $ps==='paid'?'<i class="fa fa-check-circle"></i>':($ps==='partial'?'<i class="fa fa-clock"></i>':'<i class="fa fa-circle-xmark"></i>') ?>
                    <?= ucfirst($ps) ?>
                </span>
                <?php if ((float)$linked_txn['balance'] > 0): ?>
                <button onclick="openPayModal(<?= $linked_txn['transc_id'] ?>)"
                        style="padding:8px 18px;background:var(--green-deep);color:white;border:none;border-radius:8px;font-family:Jost,sans-serif;font-size:0.82rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <i class="fa fa-plus"></i> Make a Payment
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($just_paid): ?>
        <div class="success-banner">
            <div class="success-banner-icon"><i class="fa fa-circle-check"></i></div>
            <div style="flex:1;">
                <div style="font-weight:700;color:#1a3a2a;font-size:.95rem;">Payment recorded successfully!</div>
                <div style="font-size:.78rem;color:#4a6355;margin-top:2px;">
                    <?php if ($paid_method): ?>Paid via <strong><?= htmlspecialchars($paid_method) ?></strong>.<?php endif; ?>
                    <?php if ($paid_status==='paid'): ?>
                        ðŸŽ‰ Transaction is now <strong>fully paid</strong>.
                    <?php elseif ($paid_status==='partial'): ?>
                        Transaction is now <strong>partially paid</strong>. You can make another payment for the remaining balance.
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="portal-alert portal-alert-error" style="margin-bottom:16px;">
            <i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <div class="portal-card">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">Payment Records</div>
                    <div class="portal-card-sub"><?= count($payments) ?> payment(s) found</div>
                </div>
            </div>
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Transaction</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Received By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                        <tr><td colspan="8" class="td-empty">
                            <i class="fa fa-credit-card"></i> No payments found
                        </td></tr>
                        <?php else: ?>
                        <?php foreach ($payments as $i => $p):
                            $m = $p['payment_method'];
                            $icons  = ['cash'=>'fa-money-bill','gcash'=>'fa-mobile-screen','bank_transfer'=>'fa-credit-card'];
                            $labels = ['cash'=>'Cash','gcash'=>'GCash','bank_transfer'=>'Bank Transfer'];
                        ?>
                        <tr>
                            <td style="color:var(--text-light);font-size:0.8rem;font-weight:600;"><?= $i+1 ?></td>
                            <td class="td-code"><?= htmlspecialchars($p['txn_code']) ?></td>
                            <td style="font-family:monospace;font-size:0.82rem;font-weight:700;color:var(--green-dark);">
                                <?= htmlspecialchars($p['lot_code'] ?? $p['niche_code'] ?? 'â€”') ?>
                            </td>
                            <td class="td-amount">&#8369;<?= number_format($p['amount'],2) ?></td>
                            <td>
                                <span class="method-pill <?= $m ?>">
                                    <i class="fa <?= $icons[$m] ?? 'fa-circle' ?>"></i>
                                    <?= $labels[$m] ?? ucfirst($m) ?>
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-mid);font-family:monospace;">
                                <?= $p['gcash_ref'] ? htmlspecialchars($p['gcash_ref']) : 'â€”' ?>
                            </td>
                            <td class="td-date"><?= date('M j, Y', strtotime($p['payment_date'])) ?></td>
                            <td style="font-size:0.82rem;color:var(--text-mid);">
                                <?= htmlspecialchars($p['received_by_name'] ?? 'â€”') ?>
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

<?php if (!empty($open_txns)): ?>
<div id="payModal" style="display:none;position:fixed;inset:0;z-index:500;background:rgba(0,0,0,.5);align-items:center;justify-content:center;padding:20px;">
    <div style="background:white;border-radius:18px;width:100%;max-width:500px;box-shadow:0 24px 70px rgba(0,0,0,.28);overflow:hidden;max-height:92vh;display:flex;flex-direction:column;">

        <div style="background:var(--green-deep);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:600;color:white;">Make a Payment</div>
                <div style="font-size:0.75rem;color:rgba(255,255,255,.6);margin-top:2px;" id="modalSubtitle">Select a transaction below</div>
            </div>
            <button onclick="closePayModal()" style="width:34px;height:34px;border-radius:8px;background:rgba(255,255,255,.15);border:none;color:white;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                <i class="fa fa-xmark"></i>
            </button>
        </div>

        <div style="overflow-y:auto;flex:1;">
        <form method="POST" id="payForm" onsubmit="return validatePayForm()">
            <input type="hidden" name="action"         value="add_payment">
            <input type="hidden" name="transc_id"      id="modalTranscId" value="">
            <input type="hidden" name="payment_method" id="hiddenMethod"   value="cash">

            <div style="padding:22px 24px;display:flex;flex-direction:column;gap:18px;">

                <div class="pay-field">
                    <label>Transaction <span style="color:#c03030;">*</span></label>
                    <div class="txn-select-box">
                        <i class="fa fa-receipt" style="color:var(--green-mid);flex-shrink:0;"></i>
                        <select id="txnSelector" onchange="onTxnChange(this.value)">
                            <option value="">â€” Select a transaction â€”</option>
                            <?php foreach ($open_txns as $ot):
                                $prop = htmlspecialchars($ot['lot_code'] ?? $ot['niche_code'] ?? '?');
                                $sel  = ($filter_transc && $filter_transc == $ot['transc_id']) ? 'selected' : '';
                            ?>
                            <option value="<?= $ot['transc_id'] ?>"
                                    data-balance="<?= $ot['balance'] ?>"
                                    data-code="<?= htmlspecialchars($ot['txn_code']) ?>"
                                    data-prop="<?= $prop ?>"
                                    <?= $sel ?>>
                                <?= htmlspecialchars($ot['txn_code']) ?> â€” <?= $prop ?> â€” Balance: &#8369;<?= number_format($ot['balance'],2) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div id="balanceDisplay" style="display:none;background:#fff4f4;border:1.5px solid #f5c6c6;border-radius:10px;padding:12px 16px;">
                    <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#8a2d2d;margin-bottom:4px;">Remaining Balance</div>
                    <div style="font-family:'Cormorant Garamond',serif;font-size:1.7rem;font-weight:600;color:#c03030;" id="balanceAmt">&#8369;0.00</div>
                </div>

                <div class="pay-field" id="amountWrap" style="display:none;">
                    <label>Payment Amount (&#8369;) <span style="color:#c03030;">*</span></label>
                    <input type="number" name="amount" id="payAmount" min="1" step="0.01" placeholder="0.00">
                    <div style="font-size:0.72rem;color:var(--text-light);margin-top:5px;display:flex;gap:10px;align-items:center;">
                        <span id="maxLabel">Max: &#8369;0.00</span>
                        <a href="#" onclick="payInFull();return false;" style="color:var(--green-mid);font-weight:700;font-size:0.72rem;">Pay in full</a>
                    </div>
                </div>

                <div id="methodWrap" style="display:none;">
                    <label style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-light);margin-bottom:8px;">
                        Payment Method <span style="color:#c03030;">*</span>
                    </label>
                    <div class="pay-method-tabs">
                        <button type="button" class="pay-method-tab active" id="tab-cash" onclick="selectMethod('cash')">
                            <div class="tab-icon"><i class="fa fa-money-bill-wave"></i></div>
                            Cash
                        </button>
                        <button type="button" class="pay-method-tab gcash-tab" id="tab-gcash" onclick="selectMethod('gcash')">
                            <div class="tab-icon"><i class="fa fa-mobile-screen"></i></div>
                            GCash
                        </button>
                        <button type="button" class="pay-method-tab card-tab" id="tab-card" onclick="selectMethod('bank_transfer')">
                            <div class="tab-icon"><i class="fa fa-credit-card"></i></div>
                            Card
                        </button>
                    </div>
                </div>

                <div id="gcashFields" style="display:none;">
                    <div class="pay-field">
                        <label>GCash Mobile Number <span style="color:#c03030;">*</span></label>
                        <input type="text" name="gcash_ref" id="payGcashRef"
                               placeholder="09XXXXXXXXX" maxlength="11"
                               oninput="this.value=this.value.replace(/\D/g,'').substring(0,11)"
                               style="letter-spacing:2px;font-size:1rem;font-weight:600;">
                        <div style="font-size:0.7rem;color:var(--text-light);margin-top:4px;">
                            <i class="fa fa-info-circle"></i> Enter your registered GCash mobile number.
                        </div>
                    </div>
                </div>

                <div id="cardFields" style="display:none;">
                    <div class="card-preview">
                        <div class="card-chip"></div>
                        <div class="card-preview-number" id="previewNumber">â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢</div>
                        <div class="card-preview-row">
                            <div>
                                <div>Card Holder</div>
                                <div class="card-preview-value" id="previewHolder">YOUR NAME</div>
                            </div>
                            <div style="text-align:right;">
                                <div>Expires</div>
                                <div class="card-preview-value" id="previewExpiry">MM/YY</div>
                            </div>
                        </div>
                    </div>

                    <div class="pay-field" style="margin-bottom:10px;">
                        <label>Card Number <span style="color:#c03030;">*</span></label>
                        <input type="text" name="card_number" id="cardNumber"
                               placeholder="1234 5678 9012 3456" maxlength="19"
                               oninput="formatCardNumber(this);updateCardPreview()">
                    </div>
                    <div class="pay-field" style="margin-bottom:10px;">
                        <label>Card Holder Name <span style="color:#c03030;">*</span></label>
                        <input type="text" name="card_holder" id="cardHolder"
                               placeholder="Name as on card"
                               oninput="updateCardPreview()">
                    </div>
                    <div class="pay-field-row" style="margin-bottom:6px;">
                        <div class="pay-field">
                            <label>Expiry <span style="color:#c03030;">*</span></label>
                            <input type="text" name="card_expiry" id="cardExpiry"
                                   placeholder="MM/YY" maxlength="5"
                                   oninput="formatExpiry(this);updateCardPreview()">
                        </div>
                        <div class="pay-field">
                            <label>CVV <span style="color:#c03030;">*</span></label>
                            <input type="password" name="card_cvv" id="cardCVV"
                                   placeholder="â€¢â€¢â€¢" maxlength="4">
                        </div>
                    </div>
                    <div style="font-size:0.7rem;color:var(--text-light);margin-top:4px;">
                        <i class="fa fa-lock"></i> Your card details are secure and never stored in full.
                    </div>
                </div>

                <div class="pay-field" id="dateWrap" style="display:none;">
                    <label>Payment Date <span style="color:#c03030;">*</span></label>
                    <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>">
                </div>

            </div>

            <div style="padding:16px 24px;background:#f8faf8;border-top:1px solid #eef2ee;display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" onclick="closePayModal()"
                        style="padding:10px 20px;background:white;border:1.5px solid #ddeae2;border-radius:8px;font-family:Jost,sans-serif;font-size:.85rem;font-weight:600;color:var(--text-mid);cursor:pointer;">
                    Cancel
                </button>
                <button type="submit" id="submitPayBtn" disabled
                        style="padding:10px 24px;background:#bbb;border:none;border-radius:8px;font-family:Jost,sans-serif;font-size:.85rem;font-weight:700;color:white;cursor:not-allowed;display:flex;align-items:center;gap:7px;transition:all .2s;">
                    <i class="fa fa-lock"></i> <span id="submitLabel">Select a Transaction</span>
                </button>
            </div>
        </form>
        </div>
    </div>
</div>

<?php endif; ?>

<script>
var currentBalance = 0;

function openPayModal(transcId) {
    document.getElementById('payModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';

    selectMethod('cash');
    document.getElementById('payAmount').value   = '';
    document.getElementById('payGcashRef').value = '';
    document.getElementById('cardNumber').value  = '';
    document.getElementById('cardHolder').value  = '';
    document.getElementById('cardExpiry').value  = '';
    document.getElementById('cardCVV').value     = '';
    resetCardPreview();

    var sel = document.getElementById('txnSelector');

    if (transcId) {
        sel.value = transcId;
        onTxnChange(transcId);
    } else if (sel.options.length === 2) {
        sel.selectedIndex = 1;
        onTxnChange(sel.value);
    } else {
        sel.selectedIndex = 0;
        onTxnChange('');
    }
}
function closePayModal() {
    document.getElementById('payModal').style.display = 'none';
    document.body.style.overflow = '';
}
document.getElementById('payModal').addEventListener('click', function(e){
    if (e.target === this) closePayModal();
});

function onTxnChange(val) {
    var show  = !!val;
    document.getElementById('balanceDisplay').style.display = show ? '' : 'none';
    document.getElementById('amountWrap').style.display     = show ? '' : 'none';
    document.getElementById('methodWrap').style.display     = show ? '' : 'none';
    document.getElementById('dateWrap').style.display       = show ? '' : 'none';

    var submitBtn = document.getElementById('submitPayBtn');
    document.getElementById('modalTranscId').value = val;

    if (!val) {
        submitBtn.disabled = true;
        submitBtn.style.background = '#bbb';
        submitBtn.style.cursor = 'not-allowed';
        document.getElementById('submitLabel').textContent = 'Select a Transaction';
        document.getElementById('modalSubtitle').textContent = 'Select a transaction below';
        currentBalance = 0;
        return;
    }

    var sel = document.getElementById('txnSelector');
    var opt = sel.options[sel.selectedIndex];
    currentBalance = parseFloat(opt.getAttribute('data-balance')) || 0;
    var code = opt.getAttribute('data-code') || '';
    var prop = opt.getAttribute('data-prop') || '';

    document.getElementById('balanceAmt').textContent =
        '&#8369;' + currentBalance.toLocaleString('en-PH',{minimumFractionDigits:2});
    document.getElementById('maxLabel').textContent =
        'Max: &#8369;' + currentBalance.toLocaleString('en-PH',{minimumFractionDigits:2});
    document.getElementById('payAmount').max = currentBalance;
    document.getElementById('modalSubtitle').textContent =
        code + ' â€” ' + prop + ' â€” Balance: &#8369;' + currentBalance.toLocaleString('en-PH',{minimumFractionDigits:2});

    submitBtn.disabled = false;
    submitBtn.style.background = 'var(--green-deep)';
    submitBtn.style.cursor = 'pointer';
    document.getElementById('submitLabel').textContent = 'Record Payment';
}

function payInFull() {
    if (currentBalance > 0)
        document.getElementById('payAmount').value = currentBalance.toFixed(2);
}

function selectMethod(method) {
    document.getElementById('hiddenMethod').value = method;
    ['cash','gcash','card'].forEach(function(m){
        var key = (m === 'card') ? 'bank_transfer' : m;
        document.getElementById('tab-'+m).classList.toggle('active', key===method);
    });
    document.getElementById('gcashFields').style.display = method==='gcash' ? '' : 'none';
    document.getElementById('cardFields').style.display  = method==='bank_transfer'  ? '' : 'none';
    var labels = {cash:'Record Payment', gcash:'Confirm GCash Payment', bank_transfer:'Confirm Bank Transfer'};
    if (!document.getElementById('submitPayBtn').disabled)
        document.getElementById('submitLabel').textContent = labels[method];
}

function formatCardNumber(input) {
    var val = input.value.replace(/\D/g,'').substring(0,16);
    input.value = val.replace(/(.{4})/g,'$1 ').trim();
}
function formatExpiry(input) {
    var val = input.value.replace(/\D/g,'').substring(0,4);
    if (val.length >= 3) val = val.substring(0,2)+'/'+val.substring(2);
    input.value = val;
}
function updateCardPreview() {
    var num    = document.getElementById('cardNumber').value || '';
    var holder = document.getElementById('cardHolder').value || '';
    var expiry = document.getElementById('cardExpiry').value || '';
    var masked = num.replace(/\d(?=.{5})/g,'â€¢') || 'â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢';
    document.getElementById('previewNumber').textContent = masked;
    document.getElementById('previewHolder').textContent = holder.toUpperCase() || 'YOUR NAME';
    document.getElementById('previewExpiry').textContent = expiry || 'MM/YY';
}
function resetCardPreview() {
    document.getElementById('previewNumber').textContent = 'â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢ â€¢â€¢â€¢â€¢';
    document.getElementById('previewHolder').textContent = 'YOUR NAME';
    document.getElementById('previewExpiry').textContent = 'MM/YY';
}

function validatePayForm() {
    var method = document.getElementById('hiddenMethod').value;
    var amount = parseFloat(document.getElementById('payAmount').value);

    if (!document.getElementById('modalTranscId').value) {
        alert('Please select a transaction.'); return false;
    }
    if (!amount || amount <= 0) {
        alert('Please enter a valid payment amount.'); return false;
    }
    if (amount > currentBalance) {
        alert('Amount exceeds the remaining balance of &#8369;' + currentBalance.toFixed(2) + '.'); return false;
    }
    if (method === 'gcash') {
        var ref = document.getElementById('payGcashRef').value.trim();
        if (ref.length !== 11 || ref.substring(0,2) !== '09') {
            alert('Please enter a valid GCash number (09XXXXXXXXX, 11 digits).'); return false;
        }
    }
    if (method === 'bank_transfer') {
        var num    = document.getElementById('cardNumber').value.replace(/\s/g,'');
        var holder = document.getElementById('cardHolder').value.trim();
        var expiry = document.getElementById('cardExpiry').value.trim();
        var cvv    = document.getElementById('cardCVV').value.trim();
        if (num.length < 16)   { alert('Please enter a valid 16-digit card number.'); return false; }
        if (!holder)            { alert('Card holder name is required.'); return false; }
        if (expiry.length < 5) { alert('Please enter a valid expiry date (MM/YY).'); return false; }
        if (cvv.length < 3)    { alert('Please enter a valid CVV.'); return false; }
        var parts = expiry.split('/');
        var exp   = new Date(2000+parseInt(parts[1]), parseInt(parts[0])-1, 1);
        if (exp < new Date())  { alert('This card has expired.'); return false; }
    }
    return true;
}

<?php if ($error && isset($_POST['action']) && $_POST['action'] === 'add_payment'): ?>
window.addEventListener('DOMContentLoaded', function(){
    openPayModal(<?= (int)($_POST['transc_id'] ?? 0) ?>);
    selectMethod('<?= htmlspecialchars($_POST['payment_method'] ?? 'cash', ENT_QUOTES) ?>');
});
<?php elseif ($filter_transc && !empty($open_txns)): ?>
window.addEventListener('DOMContentLoaded', function(){

    onTxnChange('<?= $filter_transc ?>');
});
<?php endif; ?>
</script>

<script src="../assets/js/customer.js"></script>
</body>
</html>
