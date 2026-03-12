<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] !== 'customer') { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id = (int)$_SESSION['user_id'];

$my_lots = [];
$r = mysqli_query($conn, "
    SELECT l.lot_id, l.lot_code, bs.building AS section, l.block, l.lot_number,
           t.bxn_code AS txn_code,
           CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
           t.total_amount, t.balance,
           GROUP_CONCAT(CONCAT(d.first_name,' ',d.last_name) SEPARATOR ', ') AS deceased_names,
           COUNT(d.deceased_id) AS deceased_count
    FROM transactions t
    JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id
    JOIN burial_spaces bs ON l.space_id = bs.space_id
    LEFT JOIN deceased d ON d.space_id = bs.space_id AND d.burial_type='lot' AND d.customer_id = $customer_id
    WHERE t.customer_id = $customer_id AND t.burial_type='lot'
    GROUP BY l.lot_id, t.transc_id
    ORDER BY bs.building, l.block, l.lot_number ASC
");
while ($row = mysqli_fetch_assoc($r)) $my_lots[] = $row;

$my_niches = [];
$r2 = mysqli_query($conn, "
    SELECT n.niche_id, n.niche_code, bs.building, n.level, n.niche_number,
           t.bxn_code AS txn_code,
           CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
           t.total_amount, t.balance,
           GROUP_CONCAT(CONCAT(d.first_name,' ',d.last_name) SEPARATOR ', ') AS deceased_names,
           COUNT(d.deceased_id) AS deceased_count
    FROM transactions t
    JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    JOIN burial_spaces bs ON n.space_id = bs.space_id
    LEFT JOIN deceased d ON d.space_id = bs.space_id AND d.burial_type='niche' AND d.customer_id = $customer_id
    WHERE t.customer_id = $customer_id AND t.burial_type='niche'
    GROUP BY n.niche_id, t.transc_id
    ORDER BY bs.building, n.level, n.niche_number ASC
");
while ($row = mysqli_fetch_assoc($r2)) $my_niches[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Properties - Herencia Memorial Park</title>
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
                <span>My Properties</span>
            </div>
            <h1 class="portal-page-title">My Lots & Niches</h1>
            <p class="portal-page-sub">Your memorial properties at Herencia</p>
        </div>

        <div class="portal-card">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">
                        <i class="fa fa-map" style="color:var(--green-mid); margin-right:8px; font-size:1rem;"></i>
                        Land Burial Lots
                    </div>
                    <div class="portal-card-sub"><?= count($my_lots) ?> lot(s) registered to your account</div>
                </div>
                <a href="browse-plans.php" class="portal-card-header-action">
                    <i class="fa fa-store"></i> Browse Available
                </a>
            </div>

            <?php if (empty($my_lots)): ?>
            <div class="portal-empty">
                <i class="fa fa-map"></i>
                <h4>No lots yet</h4>
                <p>You don't have any land lots registered. Browse available plans to get started.</p>
                <a href="browse-plans.php" class="btn-portal-primary" style="display:inline-flex;">
                    <i class="fa fa-store"></i> Browse Plans
                </a>
            </div>
            <?php else: ?>
            <div class="property-grid">
                <?php foreach ($my_lots as $lot): ?>
                <div class="property-card">
                    <div class="property-card-top">
                        <div>
                            <div class="property-type-pill"><i class="fa fa-map"></i> Land Lot</div>
                            <span class="property-code"><?= htmlspecialchars($lot['lot_code']) ?></span>
                        </div>
                        <span class="badge badge-<?= strtolower($lot['payment_status']) ?>"><?= ucfirst($lot['payment_status']) ?></span>
                    </div>
                    <div class="property-card-body">
                        <div class="property-row">
                            <span class="property-label">Section</span>
                            <span class="property-value"><?= htmlspecialchars($lot['section']) ?></span>
                        </div>
                        <div class="property-row">
                            <span class="property-label">Block</span>
                            <span class="property-value"><?= htmlspecialchars($lot['block']) ?></span>
                        </div>
                        <div class="property-row">
                            <span class="property-label">Lot No.</span>
                            <span class="property-value"><?= htmlspecialchars($lot['lot_number']) ?></span>
                        </div>
                        <?php if ($lot['deceased_names']): ?>
                        <div class="property-row" style="margin-top:10px; padding-top:10px; border-top:1px solid var(--border);">
                            <span class="property-label"><i class="fa fa-cross"></i> Interred</span>
                            <span class="property-value" style="font-size:0.78rem; text-align:right; max-width:58%;">
                                <?= htmlspecialchars($lot['deceased_names']) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <?php if ($lot['balance'] > 0): ?>
                        <div class="property-row" style="margin-top:6px;">
                            <span class="property-label" style="color:#c03030;">Balance Due</span>
                            <span class="property-value" style="color:#c03030; font-weight:700;">PHP <?= number_format($lot['balance'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="property-card-footer">
                        <div>
                            <span class="property-price-amount">PHP <?= number_format($lot['total_amount'], 2) ?><span>total</span></span>
                        </div>
                        <a href="my-transactions.php" class="property-card-link">
                            View TXN <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="portal-card">
            <div class="portal-card-header">
                <div class="portal-card-header-left">
                    <div class="portal-card-title">
                        <i class="fa fa-building-columns" style="color:var(--gold); margin-right:8px; font-size:1rem;"></i>
                        Columbarium Niches
                    </div>
                    <div class="portal-card-sub"><?= count($my_niches) ?> niche(s) registered to your account</div>
                </div>
            </div>

            <?php if (empty($my_niches)): ?>
            <div class="portal-empty">
                <i class="fa fa-building-columns"></i>
                <h4>No niches yet</h4>
                <p>You don't have any columbarium niches registered.</p>
                <a href="browse-plans.php?tab=niches" class="btn-portal-primary" style="display:inline-flex; background:var(--gold); color:var(--green-deep);">
                    <i class="fa fa-building-columns"></i> Browse Niches
                </a>
            </div>
            <?php else: ?>
            <div class="property-grid">
                <?php foreach ($my_niches as $niche): ?>
                <div class="property-card">
                    <div class="property-card-top property-card-top--gold">
                        <div>
                            <div class="property-type-pill property-type-pill--gold"><i class="fa fa-building-columns"></i> Niche</div>
                            <span class="property-code"><?= htmlspecialchars($niche['niche_code']) ?></span>
                        </div>
                        <span class="badge badge-<?= strtolower($niche['payment_status']) ?>"><?= ucfirst($niche['payment_status']) ?></span>
                    </div>
                    <div class="property-card-body">
                        <div class="property-row">
                            <span class="property-label">Building</span>
                            <span class="property-value"><?= htmlspecialchars($niche['building']) ?></span>
                        </div>
                        <div class="property-row">
                            <span class="property-label">Level</span>
                            <span class="property-value"><?= htmlspecialchars($niche['level']) ?></span>
                        </div>
                        <div class="property-row">
                            <span class="property-label">Niche No.</span>
                            <span class="property-value"><?= htmlspecialchars($niche['niche_number']) ?></span>
                        </div>
                        <?php if ($niche['deceased_names']): ?>
                        <div class="property-row" style="margin-top:10px; padding-top:10px; border-top:1px solid var(--border);">
                            <span class="property-label"><i class="fa fa-cross"></i> Interred</span>
                            <span class="property-value" style="font-size:0.78rem; text-align:right; max-width:58%;">
                                <?= htmlspecialchars($niche['deceased_names']) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <?php if ($niche['balance'] > 0): ?>
                        <div class="property-row" style="margin-top:6px;">
                            <span class="property-label" style="color:#c03030;">Balance Due</span>
                            <span class="property-value" style="color:#c03030; font-weight:700;">PHP <?= number_format($niche['balance'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="property-card-footer">
                        <span class="property-price-amount">PHP <?= number_format($niche['total_amount'], 2) ?><span>total</span></span>
                        <a href="my-transactions.php" class="property-card-link">
                            View TXN <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<script src="../assets/js/customer.js"></script>
</body>
</html>
