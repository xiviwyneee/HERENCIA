<?php

session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SESSION['role'] === 'customer') {
    header("Location: ../customer/dashboard.php");
    exit();
}
$is_staff = ($_SESSION['role'] === 'staff');

$total_lots = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM burial_spaces WHERE space_type='lot'");
if ($row = mysqli_fetch_assoc($result)) {
    $total_lots = $row['total'];
}

$total_niches = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM burial_spaces WHERE space_type='niche'");
if ($row = mysqli_fetch_assoc($result)) {
    $total_niches = $row['total'];
}

$total_customers = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'");
if ($row = mysqli_fetch_assoc($result)) {
    $total_customers = $row['total'];
}

$total_transactions = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions");
if ($row = mysqli_fetch_assoc($result)) {
    $total_transactions = $row['total'];
}

$recent_transactions = [];
$result = mysqli_query($conn, "
    SELECT t.transc_id, t.bxn_code AS txn_code, t.burial_type, t.total_amount, t.payment_status, t.created_at,
           u.full_name AS customer_name
    FROM transactions t
    LEFT JOIN users u ON t.customer_id = u.user_id
    ORDER BY t.created_at DESC
    LIMIT 8
");
while ($row = mysqli_fetch_assoc($result)) {
    $recent_transactions[] = $row;
}

$revenue_rows = [];
$rr = mysqli_query($conn, "
    SELECT DATE_FORMAT(payment_date, '%Y-%m') AS ym, SUM(amount) AS total
    FROM payments
    WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY ym
    ORDER BY ym ASC
");
while ($row = mysqli_fetch_assoc($rr)) { $revenue_rows[$row['ym']] = (float)$row['total']; }

$months = [];
$values = [];
for ($i = 5; $i >= 0; $i--) {
    $ym = date('Y-m', strtotime("-{$i} month"));
    $months[] = date('M Y', strtotime($ym . '-01'));
    $values[] = $revenue_rows[$ym] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Herencia Cemetery Park</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="../assets/images/logo-horizontal.png" alt="Herencia" class="sidebar-logo-img">
        </div>
        <div class="sidebar-divider"></div>
        <nav class="sidebar-nav">
            <p class="nav-section-label">Main</p>
            <a href="dashboard.php" class="nav-item active">
                <i class="fa fa-gauge-high nav-icon"></i>
                <span>Dashboard</span>
            </a>

<?php if (!$is_staff): ?>
<a href="customers.php" class="nav-item">
                <i class="fa fa-users nav-icon"></i>
                <span>Customers</span>
            </a>
<?php endif; ?>

            <p class="nav-section-label">Cemetery</p>
            <a href="lots.php" class="nav-item">
                <i class="fa fa-map nav-icon"></i>
                <span>Lots</span>
            </a>
            <a href="niches.php" class="nav-item">
                <i class="fa fa-building-columns nav-icon"></i>
                <span>Niches</span>
            </a>
            <a href="deceased.php" class="nav-item">
                <i class="fa fa-cross nav-icon"></i>
                <span>Deceased Records</span>
            </a>

            <p class="nav-section-label">Finance</p>
            <a href="transactions.php" class="nav-item">
                <i class="fa fa-receipt nav-icon"></i>
                <span>Transactions</span>
            </a>
            <a href="payments.php" class="nav-item">
                <i class="fa fa-credit-card nav-icon"></i>
                <span>Payments</span>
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
                <i class="fa fa-right-from-bracket"></i>
                <span>Log Out</span>
            </a>
        </div>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fa fa-bars"></i>
            </button>
            <div class="topbar-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
            </div>
            <div class="topbar-right">
                <span class="topbar-date">
                    <i class="fa fa-calendar-days"></i>
                    <?= date('F j, Y') ?>
                </span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon--green">
                    <i class="fa fa-map"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number"><?= number_format($total_lots) ?></span>
                    <span class="stat-label">Total Lots</span>
                </div>
                <div class="stat-decoration"></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon--gold">
                    <i class="fa fa-building-columns"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number"><?= number_format($total_niches) ?></span>
                    <span class="stat-label">Total Niches</span>
                </div>
                <div class="stat-decoration"></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon--teal">
                    <i class="fa fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number"><?= number_format($total_customers) ?></span>
                    <span class="stat-label">Total Customers</span>
                </div>
                <div class="stat-decoration"></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon--warm">
                    <i class="fa fa-receipt"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number"><?= number_format($total_transactions) ?></span>
                    <span class="stat-label">Transactions</span>
                </div>
                <div class="stat-decoration"></div>
            </div>
        </div>

        <div class="section-card" style="margin-top:18px;">
            <div class="section-header" style="margin-bottom:10px;">
                <div>
                    <h2 class="section-title">Sales Overview</h2>
                    <p class="section-sub">Revenue from payments (last 6 months)</p>
                </div>
            </div>
            <canvas id="salesChart" height="120"></canvas>
        </div>

        <div class="section-card">

            <div class="section-header">
                <div>
                    <h2 class="section-title">Recent Transactions</h2>
                    <p class="section-sub">Latest 8 transactions across all customers</p>
                </div>
                <a href="transactions.php" class="btn-view-all">
                    View All <i class="fa fa-arrow-right"></i>
                </a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_transactions)): ?>
                        <tr>
                            <td colspan="6" class="table-empty">
                                <i class="fa fa-inbox"></i>
                                No transactions yet
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($recent_transactions as $t): ?>
                        <tr>
                            <td class="td-id">#<?= $t['transc_id'] ?></td>
                            <td><?= htmlspecialchars($t['customer_name'] ?? '-') ?></td>
                            <td><?= $t['burial_type'] === 'lot' ? 'Land' : 'Columbarium' ?></td>
                            <td class="td-amount">PHP <?= number_format($t['total_amount'], 2) ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($t['payment_status']) ?>">
                                    <?= ucfirst($t['payment_status']) ?>
                                </span>
                            </td>
                            <td class="td-date"><?= date('M j, Y', strtotime($t['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartLabels = <?= json_encode($months) ?>;
const chartData   = <?= json_encode($values) ?>;
const ctx = document.getElementById('salesChart');
if (ctx) {
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: chartLabels,
      datasets: [{
        label: 'Revenue',
        data: chartData,
        borderColor: '#2d6e3e',
        backgroundColor: 'rgba(45,110,62,0.12)',
        fill: true,
        tension: 0.35,
        pointRadius: 3,
        pointBackgroundColor: '#2d6e3e'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { ticks: { callback: (v) => '\u20B1' + v.toLocaleString() } },
        x: { grid: { display: false } }
      }
    }
  });
}
</script>
<script src="../assets/js/dashboard.js"></script>

</body>
</html>



