<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] !== 'customer') { header("Location: ../admin/dashboard.php"); exit(); }

$customer_id = (int)$_SESSION['user_id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reserve') {

    $prop_type = cleanInput($conn, $_POST['prop_type']);
    $prop_id   = (int)$_POST['prop_id'];
    $valid     = true;

    if (!in_array($prop_type, ['lot', 'niche']) || !$prop_id) {
        $error = "Invalid property selected."; $valid = false;
    }

    if ($valid) {
        if ($prop_type === 'lot') {
            $prop = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT l.lot_id AS id, l.lot_code AS code, bs.price, bs.space_id, 'lot' AS burial_type
                 FROM lots l
                 JOIN burial_spaces bs ON l.space_id = bs.space_id
                 WHERE l.lot_id=$prop_id AND bs.space_type='lot' AND bs.status='available'"));
        } else {
            $prop = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT n.niche_id AS id, n.niche_code AS code, bs.price, bs.space_id, 'niche' AS burial_type
                 FROM niches n
                 JOIN burial_spaces bs ON n.space_id = bs.space_id
                 WHERE n.niche_id=$prop_id AND bs.space_type='niche' AND bs.status='available'"));
        }

        if (!$prop) {
            $error = "This property is no longer available. Please choose another.";
        } else {
            $price       = (float)$prop['price'];
            $burial_type = $prop['burial_type'];
            $space_id    = (int)$prop['space_id'];
            $txn_code    = 'HMP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            $sql = "INSERT INTO transactions
                        (bxn_code, customer_id, burial_type, space_id,
                         total_amount, amount_paid, payment_status, processed_by)
                    VALUES
                        ('$txn_code', $customer_id, '$burial_type', $space_id,
                         '$price', '0.00', 'pending', $customer_id)";

            if (mysqli_query($conn, $sql)) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='reserved' WHERE space_id=$space_id AND status='available'");
                header("Location: my-transactions.php?reserved=1&code=" . urlencode($prop['code']));
                exit();
            } else {
                $error = "Could not complete reservation: " . mysqli_error($conn);
            }
        }
    }
}

$lots = [];
$r = mysqli_query($conn, "
    SELECT l.lot_id, l.lot_code, bs.building AS section, l.block, l.lot_number,
           bs.price, bs.notes,
           (SELECT COUNT(*) FROM deceased d WHERE d.space_id = bs.space_id AND d.burial_type='lot') AS deceased_count
    FROM lots l
    JOIN burial_spaces bs ON l.space_id = bs.space_id
    WHERE bs.space_type = 'lot' AND bs.status = 'available'
    ORDER BY bs.building, l.block, l.lot_number ASC");
while ($row = mysqli_fetch_assoc($r)) $lots[] = $row;

$niches = [];
$r2 = mysqli_query($conn, "
    SELECT n.niche_id, n.niche_code, bs.building, n.level, n.niche_number,
           bs.price, bs.notes,
           (SELECT COUNT(*) FROM deceased d WHERE d.space_id = bs.space_id AND d.burial_type='niche') AS deceased_count
    FROM niches n
    JOIN burial_spaces bs ON n.space_id = bs.space_id
    WHERE bs.space_type = 'niche' AND bs.status = 'available'
    ORDER BY bs.building, n.level, n.niche_number ASC");
while ($row = mysqli_fetch_assoc($r2)) $niches[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Plans — Herencia Memorial Park</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/customer.css">
    <link rel="stylesheet" href="../assets/css/browse-plans.css">
    <style>
        .pay-note { display:flex; align-items:flex-start; gap:8px; background:#f0f8f3; border:1px solid #c8e8d0; border-radius:8px; padding:12px 14px; font-size:0.8rem; color:#2d5a3a; margin-top:12px; }
        .pay-steps { list-style:none; padding:0; margin:14px 0 0 0; }
        .pay-steps li { display:flex; align-items:flex-start; gap:10px; padding:8px 0; border-bottom:1px solid #eef3ee; font-size:0.82rem; color:#3a5040; }
        .pay-steps li:last-child { border-bottom:none; }
        .pay-steps .step-num { width:22px; height:22px; border-radius:50%; background:var(--green-mid,#2d6e3e); color:white; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0; margin-top:1px; }
    </style>
</head>
<body>
<div class="portal-wrapper">
    <?php require 'customer-topnav.php'; ?>
    <main class="portal-body">

        <div class="portal-page-header">
            <div class="portal-breadcrumb">
                <a href="dashboard.php">Dashboard</a>
                <i class="fa fa-chevron-right"></i>
                <span>Browse Plans</span>
            </div>
            <h1 class="portal-page-title">Browse Available Plans</h1>
            <p class="portal-page-sub">Select a lot or niche and reserve — pay in full, partial, or at the office.</p>
        </div>

        <?php if ($error): ?>
        <div class="portal-alert portal-alert-error">
            <i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <div class="plans-toggle">
            <button class="plans-toggle-btn active" id="btnTabLots" onclick="switchPlansTab('lots')">
                <i class="fa fa-map"></i> Land Lots
                <span style="font-size:0.72rem;opacity:0.6;margin-left:2px;">(<?= count($lots) ?>)</span>
            </button>
            <button class="plans-toggle-btn" id="btnTabNiches" onclick="switchPlansTab('niches')">
                <i class="fa fa-building-columns"></i> Niches
                <span style="font-size:0.72rem;opacity:0.6;margin-left:2px;">(<?= count($niches) ?>)</span>
            </button>
        </div>

        <div class="plans-toolbar">
            <div class="plans-search">
                <i class="fa fa-magnifying-glass"></i>
                <input type="text" id="planSearch" placeholder="Search by code, section, block…">
            </div>
            <div class="plans-count-badge" id="plansCount"><?= count($lots) ?> propert<?= count($lots)===1?'y':'ies' ?></div>
            <button class="btn-portal-primary" onclick="openRequestModal()" style="padding:10px 20px;font-size:0.83rem;">
                <i class="fa fa-calendar-check"></i> Reserve Selected
            </button>
        </div>

        <div id="lotsSection">
            <?php if (empty($lots)): ?>
            <div class="plans-no-results"><i class="fa fa-map"></i><p>No available lots at this time.</p></div>
            <?php else: ?>
            <div class="plans-grid" id="lotsGrid">
                <?php foreach ($lots as $lot):
                    $cap = 2; $filled = (int)$lot['deceased_count'];
                    $slots = max(0,$cap-$filled); $pct = min(100,round(($filled/$cap)*100));
                    $pd = json_encode(['id'=>$lot['lot_id'],'type'=>'lot','code'=>$lot['lot_code'],
                        'location'=>'Section '.$lot['section'].', Block '.$lot['block'],
                        'price'=>$lot['price'],'notes'=>$lot['notes']??'']);
                ?>
                <div class="plan-card" onclick="selectPlan(this,<?= htmlspecialchars($pd,ENT_QUOTES) ?>)"
                     data-searchtext="<?= strtolower(htmlspecialchars($lot['lot_code'].' '.$lot['section'].' '.$lot['block'].' '.$lot['lot_number'])) ?>">
                    <div class="plan-card-check"><i class="fa fa-check"></i></div>
                    <div class="plan-card-header plan-card-header--lot">
                        <div class="plan-type-pill"><i class="fa fa-map"></i> Land Lot</div>
                        <div class="plan-code"><?= htmlspecialchars($lot['lot_code']) ?></div>
                        <div class="plan-location">Section <?= htmlspecialchars($lot['section']) ?>, Block <?= htmlspecialchars($lot['block']) ?></div>
                    </div>
                    <div class="plan-card-body">
                        <div class="plan-detail-grid">
                            <div class="plan-detail-item"><div class="plan-detail-label">Section</div><div class="plan-detail-value"><?= htmlspecialchars($lot['section']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Block</div><div class="plan-detail-value"><?= htmlspecialchars($lot['block']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Lot No.</div><div class="plan-detail-value"><?= htmlspecialchars($lot['lot_number']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Capacity</div><div class="plan-detail-value"><?= $slots ?> of <?= $cap ?> free</div></div>
                        </div>
                        <div class="plan-price-row"><span class="plan-price-label">Price</span><span class="plan-price-amount">₱<?= number_format($lot['price'],2) ?></span></div>
                        <div class="plan-capacity-bar">
                            <div class="plan-capacity-label"><span>Capacity used</span><span><?= $filled ?>/<?= $cap ?></span></div>
                            <div class="plan-capacity-track"><div class="plan-capacity-fill" style="width:<?= $pct ?>%;"></div></div>
                        </div>
                    </div>
                    <div class="plan-card-footer">
                        <div class="plan-notes"><?= $lot['notes']?htmlspecialchars(substr($lot['notes'],0,50)).'…':'No notes' ?></div>
                        <button class="btn-plan-select" onclick="event.stopPropagation();selectPlan(this.closest('.plan-card'),<?= htmlspecialchars($pd,ENT_QUOTES) ?>)"><i class="fa fa-hand-pointer"></i> Select</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div id="nichesSection" style="display:none;">
            <?php if (empty($niches)): ?>
            <div class="plans-no-results"><i class="fa fa-building-columns"></i><p>No available niches at this time.</p></div>
            <?php else: ?>
            <div class="plans-grid" id="nichesGrid">
                <?php foreach ($niches as $niche):
                    $cap = 5; $filled = (int)$niche['deceased_count'];
                    $slots = max(0,$cap-$filled); $pct = min(100,round(($filled/$cap)*100));
                    $pd = json_encode(['id'=>$niche['niche_id'],'type'=>'niche','code'=>$niche['niche_code'],
                        'location'=>'Building '.$niche['building'].', Level '.$niche['level'],
                        'price'=>$niche['price'],'notes'=>$niche['notes']??'']);
                ?>
                <div class="plan-card" onclick="selectPlan(this,<?= htmlspecialchars($pd,ENT_QUOTES) ?>)"
                     data-searchtext="<?= strtolower(htmlspecialchars($niche['niche_code'].' '.$niche['building'].' '.$niche['level'].' '.$niche['niche_number'])) ?>">
                    <div class="plan-card-check"><i class="fa fa-check"></i></div>
                    <div class="plan-card-header plan-card-header--niche">
                        <div class="plan-type-pill plan-type-pill--niche"><i class="fa fa-building-columns"></i> Niche</div>
                        <div class="plan-code"><?= htmlspecialchars($niche['niche_code']) ?></div>
                        <div class="plan-location">Building <?= htmlspecialchars($niche['building']) ?>, Level <?= htmlspecialchars($niche['level']) ?></div>
                    </div>
                    <div class="plan-card-body">
                        <div class="plan-detail-grid">
                            <div class="plan-detail-item"><div class="plan-detail-label">Building</div><div class="plan-detail-value"><?= htmlspecialchars($niche['building']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Level</div><div class="plan-detail-value"><?= htmlspecialchars($niche['level']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Niche No.</div><div class="plan-detail-value"><?= htmlspecialchars($niche['niche_number']) ?></div></div>
                            <div class="plan-detail-item"><div class="plan-detail-label">Capacity</div><div class="plan-detail-value"><?= $slots ?> of <?= $cap ?> free</div></div>
                        </div>
                        <div class="plan-price-row plan-price-row--niche"><span class="plan-price-label">Price</span><span class="plan-price-amount plan-price-amount--niche">₱<?= number_format($niche['price'],2) ?></span></div>
                        <div class="plan-capacity-bar">
                            <div class="plan-capacity-label"><span>Capacity used</span><span><?= $filled ?>/<?= $cap ?></span></div>
                            <div class="plan-capacity-track"><div class="plan-capacity-fill" style="width:<?= $pct ?>%;background:linear-gradient(90deg,#b8962a,var(--gold-light));"></div></div>
                        </div>
                    </div>
                    <div class="plan-card-footer">
                        <div class="plan-notes"><?= $niche['notes']?htmlspecialchars(substr($niche['notes'],0,50)).'…':'No notes' ?></div>
                        <button class="btn-plan-select" onclick="event.stopPropagation();selectPlan(this.closest('.plan-card'),<?= htmlspecialchars($pd,ENT_QUOTES) ?>)"><i class="fa fa-hand-pointer"></i> Select</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div id="plansNoResults" style="display:none;" class="plans-no-results">
            <i class="fa fa-magnifying-glass"></i><p>No properties matched your search.</p>
        </div>

    </main>
</div>

<div id="planSubmitBar" style="display:none;position:fixed;bottom:0;left:0;right:0;z-index:300;
     background:var(--green-deep);border-top:2px solid var(--gold);
     padding:14px 28px;align-items:center;justify-content:space-between;gap:16px;
     box-shadow:0 -4px 24px rgba(0,0,0,.2);">
    <div style="display:flex;align-items:center;gap:12px;">
        <i class="fa fa-circle-check" style="color:var(--gold-light);font-size:1.1rem;"></i>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.8px;margin-bottom:1px;">Selected Property</div>
            <div id="submitBarLabel" style="font-weight:700;color:white;font-size:.92rem;">—</div>
        </div>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <button onclick="clearSelection()" style="padding:9px 18px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:8px;color:rgba(255,255,255,.7);font-family:Jost,sans-serif;font-size:.82rem;font-weight:600;cursor:pointer;"><i class="fa fa-xmark"></i> Clear</button>
        <button onclick="openRequestModal()" style="padding:10px 24px;background:var(--gold);border:none;border-radius:8px;color:var(--green-deep);font-family:Jost,sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;"><i class="fa fa-calendar-check"></i> Reserve Now</button>
    </div>
</div>

<div class="request-modal-overlay" id="requestModal">
    <div class="request-modal" style="max-width:440px;width:100%;">

        <div class="request-modal-header">
            <div>
                <div class="request-modal-title">Confirm Reservation</div>
                <div class="request-modal-sub">Review your selected property</div>
            </div>
            <button class="request-modal-close" onclick="closeRequestModal()"><i class="fa fa-xmark"></i></button>
        </div>

        <div class="request-modal-body">

            <div class="request-property-summary">
                <div class="request-property-icon" id="modalPropIcon"><i class="fa fa-map"></i></div>
                <div>
                    <div class="request-property-code" id="modalPropCode">—</div>
                    <div class="request-property-meta" id="modalPropMeta">—</div>
                </div>
                <div class="request-property-price" id="modalPropPrice">—</div>
            </div>

            <div class="pay-note">
                <i class="fa fa-circle-info" style="color:#2d6e3e;margin-top:2px;flex-shrink:0;"></i>
                <span>Your property will be <strong>reserved</strong> under your account. Visit our office to complete payment — full or partial.</span>
            </div>

            <ul class="pay-steps">
                <li><div class="step-num">1</div><span>Submit this reservation — property is locked for you.</span></li>
                <li><div class="step-num">2</div><span>Visit the <strong>Herencia Memorial Park office</strong> to pay.</span></li>
                <li><div class="step-num">3</div><span>Track your balance anytime in <strong>My Transactions</strong>.</span></li>
            </ul>

        </div>

        <div class="request-modal-footer">
            <button class="btn-modal-cancel" onclick="closeRequestModal()">Cancel</button>
            <button class="btn-modal-submit" id="modalSubmitBtn" onclick="submitReservation()">
                <i class="fa fa-calendar-check" id="submitIcon"></i>
                <span id="submitLabel">Confirm Reservation</span>
            </button>
        </div>
    </div>
</div>

<form id="reservationForm" method="POST" style="display:none;">
    <input type="hidden" name="action"    value="reserve">
    <input type="hidden" name="prop_type" id="hPropType">
    <input type="hidden" name="prop_id"   id="hPropId">
</form>


<script src="../assets/js/customer.js"></script>
<script>
var selectedPlan = null;

function switchPlansTab(tab) {
    document.getElementById('lotsSection').style.display   = tab==='lots' ? '' : 'none';
    document.getElementById('nichesSection').style.display = tab==='niches' ? '' : 'none';
    document.getElementById('btnTabLots').classList.toggle('active', tab==='lots');
    document.getElementById('btnTabNiches').classList.toggle('active', tab==='niches');
    clearSelection();
    filterPlans(document.getElementById('planSearch').value);
    updateCount();
}
function updateCount() {
    var lotsVisible = document.getElementById('lotsSection').style.display !== 'none';
    var grid  = document.getElementById(lotsVisible ? 'lotsGrid' : 'nichesGrid');
    var badge = document.getElementById('plansCount');
    if (!grid || !badge) return;
    var n = grid.querySelectorAll('.plan-card:not([style*="display: none"])').length;
    badge.textContent = n + ' propert' + (n===1?'y':'ies');
}
document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('planSearch').addEventListener('input', function(){ filterPlans(this.value); });
    document.getElementById('requestModal').addEventListener('click', function(e){ if(e.target===this) closeRequestModal(); });
});
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeRequestModal(); });

function filterPlans(query) {
    query = query.toLowerCase().trim();
    var lotsVisible = document.getElementById('lotsSection').style.display !== 'none';
    var grid      = document.getElementById(lotsVisible ? 'lotsGrid' : 'nichesGrid');
    var noResults = document.getElementById('plansNoResults');
    if (!grid) return;
    var showing = 0;
    grid.querySelectorAll('.plan-card').forEach(function(card){
        var match = !query || (card.getAttribute('data-searchtext')||'').indexOf(query) !== -1;
        card.style.display = match ? '' : 'none';
        if (match) showing++;
    });
    if (noResults) noResults.style.display = showing===0 ? '' : 'none';
    updateCount();
}

function selectPlan(card, data) {
    if (selectedPlan && selectedPlan.card !== card) {
        selectedPlan.card.classList.remove('selected');
        var pb = selectedPlan.card.querySelector('.btn-plan-select');
        if (pb) { pb.classList.remove('btn-plan-select--selected'); pb.innerHTML='<i class="fa fa-hand-pointer"></i> Select'; }
    }
    if (selectedPlan && selectedPlan.card === card) {
        card.classList.remove('selected');
        var btn = card.querySelector('.btn-plan-select');
        if (btn) { btn.classList.remove('btn-plan-select--selected'); btn.innerHTML='<i class="fa fa-hand-pointer"></i> Select'; }
        selectedPlan = null; updateSubmitBar(false); return;
    }
    card.classList.add('selected');
    var btn = card.querySelector('.btn-plan-select');
    if (btn) { btn.classList.add('btn-plan-select--selected'); btn.innerHTML='<i class="fa fa-check"></i> Selected'; }
    selectedPlan = { card:card, data:data };
    updateSubmitBar(true, data);
}
function clearSelection() {
    if (selectedPlan) {
        selectedPlan.card.classList.remove('selected');
        var btn = selectedPlan.card.querySelector('.btn-plan-select');
        if (btn) { btn.classList.remove('btn-plan-select--selected'); btn.innerHTML='<i class="fa fa-hand-pointer"></i> Select'; }
        selectedPlan = null;
    }
    updateSubmitBar(false);
}
function updateSubmitBar(show, data) {
    var bar = document.getElementById('planSubmitBar');
    bar.style.display = show ? 'flex' : 'none';
    if (show && data) {
        document.getElementById('submitBarLabel').textContent =
            data.code + ' — ₱' + Number(data.price).toLocaleString('en-PH',{minimumFractionDigits:2});
    }
}

function openRequestModal() {
    if (!selectedPlan) { showToast('Please select a property first.','error'); return; }
    var data = selectedPlan.data;

    document.getElementById('hPropType').value = data.type;
    document.getElementById('hPropId').value   = data.id;
    document.getElementById('modalPropIcon').innerHTML = data.type==='lot'
        ? '<i class="fa fa-map"></i>' : '<i class="fa fa-building-columns"></i>';
    document.getElementById('modalPropCode').textContent = data.code;
    document.getElementById('modalPropMeta').textContent = data.location;
    document.getElementById('modalPropPrice').textContent =
        '₱' + Number(data.price).toLocaleString('en-PH',{minimumFractionDigits:2});

    var btn = document.getElementById('modalSubmitBtn');
    btn.disabled = false;
    document.getElementById('submitLabel').textContent = 'Confirm Reservation';
    document.getElementById('submitIcon').className   = 'fa fa-calendar-check';

    document.getElementById('requestModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeRequestModal() {
    document.getElementById('requestModal').classList.remove('open');
    document.body.style.overflow = '';
}

function submitReservation() {
    var btn = document.getElementById('modalSubmitBtn');
    btn.disabled = true;
    document.getElementById('submitLabel').textContent = 'Processing…';
    document.getElementById('submitIcon').className   = 'fa fa-spinner fa-spin';
    document.getElementById('reservationForm').submit();
}

function showToast(message, type) {
    var ex = document.getElementById('browseToast');
    if (ex) ex.remove();
    var t = document.createElement('div');
    t.id = 'browseToast';
    t.style.cssText = 'position:fixed;bottom:28px;left:50%;transform:translateX(-50%);z-index:9999;'
        + 'padding:12px 24px;border-radius:10px;font-family:Jost,sans-serif;font-size:.88rem;font-weight:600;'
        + 'display:flex;align-items:center;gap:9px;box-shadow:0 8px 32px rgba(0,0,0,.18);'
        + (type==='error'
            ? 'background:#fff0f0;color:#c03030;border:1px solid #ffd5d5;'
            : 'background:#e8f5ed;color:#2d6e3e;border:1px solid #b2f5c8;');
    t.innerHTML = (type==='error'
        ? '<i class="fa fa-circle-exclamation"></i>'
        : '<i class="fa fa-circle-check"></i>') + ' ' + message;
    document.body.appendChild(t);
    setTimeout(function(){
        t.style.transition = 'opacity .3s';
        t.style.opacity = '0';
        setTimeout(function(){ t.remove(); }, 300);
    }, 3000);
}
</script>
</body>
</html>


